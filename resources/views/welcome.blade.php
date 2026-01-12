<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.title') }} - Setup Check</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-xl shadow-lg text-center max-w-md w-full">
        <h1 class="text-3xl font-bold text-blue-600 mb-2">
            Setup Berhasil! 🚀
        </h1>
        <p class="text-red-500 mb-6">
            Laravel + Tailwind + Alpine.js sudah siap tempur.
        </p>

        <div x-data="{ count: 0 }" class="border border-dashed border-gray-300 p-4 rounded-lg">
            <p class="mb-2 text-sm font-semibold">Test Alpine.js:</p>
            
            <button 
                @click="count++" 
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-300">
                Klik Saya: <span x-text="count">0</span>
            </button>
        </div>

        <div class="mt-6 text-xs text-gray-400">
            {{ config('app.title') }} v1.0
        </div>
    </div>

</body>
</html>