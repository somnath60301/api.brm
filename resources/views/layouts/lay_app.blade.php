<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Report Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">

<nav class="bg-red-700 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 flex justify-between h-16 items-center">
        <a href="{{ route('home') }}" class="text-white font-bold text-xl">🩸 Blood Report Manager</a>
    </div>
</nav>

<div class="max-w-7xl mx-auto px-4 mt-4">
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 mb-4">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 mb-4">❌ {{ session('error') }}</div>
    @endif
</div>

<main class="max-w-7xl mx-auto px-4 py-6">@yield('content')</main>

<footer class="text-center text-gray-400 text-sm py-6 mt-8 border-t border-gray-100">
    ⚕️ For informational purposes only. Always consult a qualified doctor.
</footer>
</body>
</html>
