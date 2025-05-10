<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', "Jay's Pass-Thru")</title>
    
    <!-- Premium Font & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <!-- Top Navigation Bar -->
    <nav class="bg-white/80 backdrop-blur-md border-b border-slate-100 sticky top-0 z-50 px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-amber-500 rounded-xl flex items-center justify-center text-white font-black text-sm shadow-sm shadow-amber-500/20">
                J
            </div>
            <span class="font-bold text-slate-900 text-lg tracking-tight">Jay's Pass-Thru</span>
        </div>
        
        <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-xl">
            <a href="/" class="flex items-center gap-2 text-xs font-semibold px-4 py-2 rounded-lg transition {{ Request::is('/') ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                <i class="fa-solid fa-utensils text-[11px]"></i>
                Menu
            </a>
            <a href="/admin" class="flex items-center gap-2 text-xs font-semibold px-4 py-2 rounded-lg transition {{ Request::is('admin*') ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                <i class="fa-solid fa-user-gear text-[11px]"></i>
                Admin
            </a>
        </div>
    </nav>

    <!-- Main View Panel -->
    <main class="w-full">
        @yield('content')
    </main>

</body>
</html>