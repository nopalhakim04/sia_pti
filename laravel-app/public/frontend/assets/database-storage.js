(function () {
    "use strict";

    var bootstrap = window.SiaDatabaseBootstrap || {};
    var serverValues = bootstrap.values || {};
    var role = bootstrap.role || "";
    var userId = String(bootstrap.userId || "");
    var storagePrefix = "sia-";
    var studentStorageKeys = ["sia-student-krs", "sia-student-krs-history"];
    var nativeSetItem = Storage.prototype.setItem;
    var nativeGetItem = Storage.prototype.getItem;
    var nativeRemoveItem = Storage.prototype.removeItem;
    var nativeClear = Storage.prototype.clear;
    var pendingWrite = Promise.resolve();
    var statusBanner = null;

    function logicalKey(key) {
        var value = String(key);
        var scopedKey = /^(sia-student-krs(?:-history)?)-user-(\d+)$/.exec(value);
        if (role === "mahasiswa" && scopedKey && scopedKey[2] === userId) {
            return scopedKey[1];
        }
        return value;
    }

    function localKey(key) {
        var value = String(key);
        var logical = logicalKey(value);
        if (role === "mahasiswa" && userId && studentStorageKeys.includes(logical)) {
            return logical + "-user-" + userId;
        }
        return value;
    }

    function canWriteKey(key) {
        if (role === "admin") {
            return true;
        }
        if (key === "sia-academic-prototype-v1") {
            return true;
        }
        if (key === "sia-admin-classes") {
            return false;
        }
        if (key === "sia-student-krs" || key === "sia-student-krs-history") {
            return role === "mahasiswa";
        }
        if (key === "sia-lecturer-materials" || key.indexOf("sia-lecturer-session-") === 0) {
            return role === "dosen";
        }
        return false;
    }

    function showStorageError(message) {
        if (!statusBanner) {
            statusBanner = document.createElement("div");
            statusBanner.className = "database-status-banner";
            statusBanner.setAttribute("role", "alert");
            document.body.insertBefore(statusBanner, document.body.firstChild);
        }
        statusBanner.textContent = message;
    }

    function sendChange(change) {
        return fetch(bootstrap.endpoint || "backend/api/storage.php", {
            method: "POST",
            credentials: "same-origin",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": bootstrap.csrf || ""
            },
            body: JSON.stringify(change)
        }).then(function (response) {
            return response.json().then(function (result) {
                if (!response.ok) {
                    throw new Error(result.error || "PostgreSQL tidak dapat menyimpan data.");
                }
                return result;
            });
        });
    }

    function queueChange(change) {
        var currentWrite = pendingWrite.catch(function () {}).then(function () {
            return sendChange(change);
        });
        pendingWrite = currentWrite;
        currentWrite.catch(function (error) {
            showStorageError(error.message || "Data belum tersimpan ke PostgreSQL.");
        });
        return currentWrite;
    }

    Object.keys(serverValues).forEach(function (key) {
        if (key.indexOf(storagePrefix) === 0 && typeof serverValues[key] === "string") {
            nativeSetItem.call(localStorage, localKey(key), serverValues[key]);
        }
    });

    Storage.prototype.getItem = function (key) {
        return nativeGetItem.call(this, this === localStorage ? localKey(key) : key);
    };

    Storage.prototype.setItem = function (key, value) {
        var requestedKey = String(key);
        var storageKey = this === localStorage ? localKey(requestedKey) : requestedKey;
        var keyForServer = this === localStorage ? logicalKey(requestedKey) : requestedKey;
        nativeSetItem.call(this, storageKey, value);
        if (this === localStorage && keyForServer.indexOf(storagePrefix) === 0) {
            if (canWriteKey(keyForServer)) {
                queueChange({ action: "set", key: keyForServer, value: String(value) });
            } else {
                showStorageError("Akun ini tidak memiliki izin untuk menyimpan data tersebut.");
            }
        }
    };

    Storage.prototype.removeItem = function (key) {
        var requestedKey = String(key);
        var storageKey = this === localStorage ? localKey(requestedKey) : requestedKey;
        var keyForServer = this === localStorage ? logicalKey(requestedKey) : requestedKey;
        nativeRemoveItem.call(this, storageKey);
        if (this === localStorage && keyForServer.indexOf(storagePrefix) === 0) {
            if (canWriteKey(keyForServer)) {
                queueChange({ action: "delete", key: keyForServer });
            }
        }
    };

    Storage.prototype.clear = function () {
        if (this !== localStorage) {
            nativeClear.call(this);
            return;
        }
        var keys = [];
        for (var index = 0; index < localStorage.length; index += 1) {
            var key = localStorage.key(index);
            var keyForServer = key ? logicalKey(key) : "";
            if (key && keyForServer.indexOf(storagePrefix) === 0 && canWriteKey(keyForServer)) {
                keys.push({ local: key, server: keyForServer });
            }
        }
        keys.forEach(function (key) {
            nativeRemoveItem.call(localStorage, key.local);
            queueChange({ action: "delete", key: key.server });
        });
    };

    window.SiaDatabaseStorage = {
        flush: function () { return pendingWrite; }
    };

    if (bootstrap.error) {
        showStorageError(bootstrap.error);
    } else {
        Object.keys(localStorage).forEach(function (key) {
            var keyForServer = logicalKey(key);
            if (
                keyForServer.indexOf(storagePrefix) === 0
                && canWriteKey(keyForServer)
                && !Object.prototype.hasOwnProperty.call(serverValues, keyForServer)
            ) {
                queueChange({ action: "seed", key: keyForServer, value: nativeGetItem.call(localStorage, key) });
            }
        });
    }
}());
