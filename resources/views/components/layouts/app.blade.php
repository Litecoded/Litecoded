@props(['title' => 'QgasApp'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-gray-900">
    <x-header />

    <main class="max-w-6xl mx-auto px-4 py-8">
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
