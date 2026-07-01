<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'HemEats') }} - Masuk / Daftar</title>

        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            body { font-family: 'Inter', sans-serif; }
            .hero-gradient { background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%); }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased hero-gradient min-h-screen flex flex-col items-center">
        
        <div class="w-full sm:max-w-md my-auto py-10 px-4">
            
            <div>
                <a href="/" class="flex items-center justify-center mb-6 transition hover:scale-105 duration-300">
                <!--   
                <div class="bg-blue-600 p-2 rounded-lg mr-3 shadow-lg shadow-blue-200">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                -->
                    <span class="text-3xl font-extrabold text-gray-900 tracking-tight">Hem<span class="text-blue-600">Eats</span></span>
                </a>
            </div>

            <div class="w-full px-8 py-10 bg-white shadow-2xl overflow-hidden sm:rounded-3xl border border-gray-100">
                {{ $slot }}
            </div>

        </div>

    </body>
</html>