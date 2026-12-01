<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <Title>Donocean</Title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f5f2ed] text-[#242321] antialiased">
<x-nav></x-nav>
<main>
    {{ $slot }}
</main>

</body>
</html>


