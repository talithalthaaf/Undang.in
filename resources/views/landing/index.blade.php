<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undang.in</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('landing.sections.navbar')
    @include('landing.sections.hero')
    @include('landing.sections.features')
    @include('landing.sections.cta')
</body>
</html>