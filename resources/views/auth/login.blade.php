<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex items-center justify-center h-screen bg-gray-100">
    <form action="" method="POST" class="bg-white p-8 rounded-xl shadow-md w-full max-w-sm">
        @csrf
        <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>
        @if($errors->any())
            <div class="mb-4 text-red-500">{{ $errors->first() }}</div>
        @endif
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" class="w-full border rounded px-3 py-2 focus:ring focus:ring-indigo-200" required>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" class="w-full border rounded px-3 py-2 focus:ring focus:ring-indigo-200" required>
        </div>
        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 transition">Login</button>
    </form>
</body>
</html>
