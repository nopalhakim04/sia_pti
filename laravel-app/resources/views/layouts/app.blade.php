<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SIA ITI')</title>
    <style>
        body { background: #f3f5f9; color: #172033; font: 16px/1.5 system-ui, sans-serif; margin: 0; }
        main { background: white; border-radius: 12px; box-shadow: 0 8px 32px #17203312; margin: 8vh auto; max-width: 440px; padding: 2rem; }
        h1 { font-size: 1.5rem; margin-top: 0; }
        label { display: block; font-weight: 600; margin: 1rem 0 .35rem; }
        input { border: 1px solid #cbd2df; border-radius: 6px; box-sizing: border-box; font: inherit; padding: .7rem; width: 100%; }
        button { background: #174ea6; border: 0; border-radius: 6px; color: white; cursor: pointer; font: inherit; margin-top: 1.2rem; padding: .7rem 1rem; }
        .error { color: #b42318; }
        .muted { color: #596579; }
    </style>
</head>
<body>
<main>
    @yield('content')
</main>
</body>
</html>
