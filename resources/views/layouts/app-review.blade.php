<!DOCTYPE html>
<html lang="vi" class="scroll-smooth theme-blue">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ScaleAds - Nền tảng Đánh giá & Xếp hạng Công nghệ Uy tín</title>
    
    <!-- Google Fonts Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col justify-between selection:bg-brand-600 selection:text-white"
      x-data>
    
    @include('layouts.partials.app-review-nav')

    <main class="flex-grow">
        {{ $slot }}
    </main>

    @include('layouts.partials.app-review-footer')
</body>
</html>