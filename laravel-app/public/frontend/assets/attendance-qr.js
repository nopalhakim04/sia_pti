(function () {
    "use strict";

    var VERSION = 5;
    var SIZE = VERSION * 4 + 17;
    var DATA_CODEWORDS = 108;
    var ECC_CODEWORDS = 26;

    function multiply(a, b) {
        var product = 0;
        for (var i = 7; i >= 0; i -= 1) {
            product = (product << 1) ^ ((product >>> 7) * 0x11D);
            product ^= ((b >>> i) & 1) * a;
        }
        return product;
    }

    function reedSolomon(data) {
        var generator = [1];
        var root = 1;
        for (var i = 0; i < ECC_CODEWORDS; i += 1) {
            var next = new Array(generator.length + 1).fill(0);
            for (var j = 0; j < generator.length; j += 1) {
                next[j] ^= generator[j];
                next[j + 1] ^= multiply(generator[j], root);
            }
            generator = next;
            root = multiply(root, 2);
        }

        var remainder = new Array(ECC_CODEWORDS).fill(0);
        data.forEach(function (value) {
            var factor = value ^ remainder.shift();
            remainder.push(0);
            for (var index = 0; index < ECC_CODEWORDS; index += 1) {
                remainder[index] ^= multiply(generator[index + 1], factor);
            }
        });
        return remainder;
    }

    function makeCodewords(text) {
        var encoded = unescape(encodeURIComponent(text));
        var bytes = [];
        for (var i = 0; i < encoded.length; i += 1) {
            bytes.push(encoded.charCodeAt(i));
        }
        if (bytes.length > 106) {
            throw new Error("Informasi sesi terlalu panjang untuk kode QR.");
        }

        var bits = [];
        function appendBits(value, count) {
            for (var bit = count - 1; bit >= 0; bit -= 1) {
                bits.push((value >>> bit) & 1);
            }
        }
        appendBits(4, 4);
        appendBits(bytes.length, 8);
        bytes.forEach(function (value) { appendBits(value, 8); });
        var capacity = DATA_CODEWORDS * 8;
        for (var terminator = 0; terminator < 4 && bits.length < capacity; terminator += 1) {
            bits.push(0);
        }
        while (bits.length % 8 !== 0) {
            bits.push(0);
        }
        var data = [];
        for (var bitIndex = 0; bitIndex < bits.length; bitIndex += 8) {
            var value = 0;
            for (var offset = 0; offset < 8; offset += 1) {
                value = (value << 1) | bits[bitIndex + offset];
            }
            data.push(value);
        }
        var padBytes = [0xEC, 0x11];
        for (var pad = 0; data.length < DATA_CODEWORDS; pad += 1) {
            data.push(padBytes[pad % 2]);
        }
        return data.concat(reedSolomon(data));
    }

    function makeMatrix(text) {
        var modules = Array.from({ length: SIZE }, function () { return new Array(SIZE).fill(false); });
        var functionModules = Array.from({ length: SIZE }, function () { return new Array(SIZE).fill(false); });
        function setFunction(row, col, value) {
            if (row >= 0 && row < SIZE && col >= 0 && col < SIZE) {
                modules[row][col] = value;
                functionModules[row][col] = true;
            }
        }
        function drawFinder(centerRow, centerCol) {
            for (var dy = -4; dy <= 4; dy += 1) {
                for (var dx = -4; dx <= 4; dx += 1) {
                    var distance = Math.max(Math.abs(dx), Math.abs(dy));
                    setFunction(centerRow + dy, centerCol + dx, distance !== 2 && distance !== 4);
                }
            }
        }
        drawFinder(3, 3);
        drawFinder(3, SIZE - 4);
        drawFinder(SIZE - 4, 3);

        [6, 30].forEach(function (row) {
            [6, 30].forEach(function (col) {
                if (!functionModules[row][col]) {
                    for (var dy = -2; dy <= 2; dy += 1) {
                        for (var dx = -2; dx <= 2; dx += 1) {
                            setFunction(row + dy, col + dx, Math.max(Math.abs(dx), Math.abs(dy)) !== 1);
                        }
                    }
                }
            });
        });
        for (var timing = 8; timing < SIZE - 8; timing += 1) {
            setFunction(6, timing, timing % 2 === 0);
            setFunction(timing, 6, timing % 2 === 0);
        }

        var formatCoordinatesA = [];
        var formatCoordinatesB = [];
        for (var formatIndex = 0; formatIndex < 15; formatIndex += 1) {
            var first;
            if (formatIndex < 6) {
                first = [8, formatIndex];
            } else if (formatIndex < 8) {
                first = [8, formatIndex + 1];
            } else if (formatIndex === 8) {
                first = [7, 8];
            } else {
                first = [14 - formatIndex, 8];
            }
            formatCoordinatesA.push(first);
            var second = formatIndex < 7
                ? [SIZE - 1 - formatIndex, 8]
                : [8, SIZE - 15 + formatIndex];
            formatCoordinatesB.push(second);
            setFunction(first[0], first[1], false);
            setFunction(second[0], second[1], false);
        }
        setFunction(SIZE - 8, 8, true);

        var codewords = makeCodewords(text);
        var bitPosition = 0;
        var upward = true;
        for (var right = SIZE - 1; right >= 1; right -= 2) {
            if (right === 6) {
                right = 5;
            }
            for (var vertical = 0; vertical < SIZE; vertical += 1) {
                var row = upward ? SIZE - 1 - vertical : vertical;
                for (var side = 0; side < 2; side += 1) {
                    var col = right - side;
                    if (!functionModules[row][col]) {
                        var dataBit = bitPosition < codewords.length * 8
                            ? (codewords[bitPosition >>> 3] >>> (7 - (bitPosition & 7))) & 1
                            : 0;
                        modules[row][col] = Boolean(dataBit ^ ((row + col) % 2 === 0 ? 1 : 0));
                        bitPosition += 1;
                    }
                }
            }
            upward = !upward;
        }

        var formatData = (1 << 3);
        var formatRemainder = formatData << 10;
        var formatGenerator = 0x537;
        for (var shift = 14; shift >= 10; shift -= 1) {
            if (((formatRemainder >>> shift) & 1) !== 0) {
                formatRemainder ^= formatGenerator << (shift - 10);
            }
        }
        var formatBits = ((formatData << 10) | formatRemainder) ^ 0x5412;
        for (var bit = 0; bit < 15; bit += 1) {
            var formatValue = ((formatBits >>> (14 - bit)) & 1) !== 0;
            modules[formatCoordinatesA[bit][0]][formatCoordinatesA[bit][1]] = formatValue;
            modules[formatCoordinatesB[bit][0]][formatCoordinatesB[bit][1]] = formatValue;
        }
        modules[SIZE - 8][8] = true;
        return modules;
    }

    function encode(text) {
        return makeMatrix(text);
    }

    function render(canvas, text) {
        var modules = makeMatrix(text);
        var context = canvas.getContext("2d");
        var quietZone = 4;
        var moduleCount = SIZE + quietZone * 2;
        var scale = canvas.width / moduleCount;
        context.fillStyle = "#fff";
        context.fillRect(0, 0, canvas.width, canvas.height);
        context.fillStyle = "#111";
        for (var row = 0; row < SIZE; row += 1) {
            for (var col = 0; col < SIZE; col += 1) {
                if (modules[row][col]) {
                    var x = Math.floor((col + quietZone) * scale);
                    var y = Math.floor((row + quietZone) * scale);
                    var right = Math.ceil((col + quietZone + 1) * scale);
                    var bottom = Math.ceil((row + quietZone + 1) * scale);
                    context.fillRect(x, y, right - x, bottom - y);
                }
            }
        }
    }

    window.SiaAttendanceQr = { encode: encode, render: render };
}());
