<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel + Vue</title>

    @vite(['resources/css/app.css', 'resources/js/app.ts'])
</head>
<body>
<div id="app" class="h-screen"></div>  <!-- Vue mounts here -->

<!-- Or mount in a specific section -->
<!-- <div id="app"> ... content ... </div> -->
</body>
</html>
