<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TikTok Lookup</title>
    @livewireStyles
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #f5f5f5; font-family: sans-serif; color: #222; }
        .container { max-width: 900px; margin: 0 auto; padding: 2rem 1rem; }
    </style>
</head>
<body>
    {{ $slot }}
    @livewireScripts
</body>
</html>
