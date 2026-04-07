<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') | Books Academy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'primary-dark': '#1A1A1A',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Outfit', sans-serif; transition: background-color 0.3s ease; }
        .dark body { background-color: #0F172A; }
    </style>
</head>

<body class="flex min-h-screen bg-[#F9FAFB] dark:bg-slate-900 transition-colors duration-300">

    <!-- Sidebar -->
    <aside class="w-72 bg-white dark:bg-slate-800 border-r border-gray-100 dark:border-slate-700 flex flex-col pt-10 pb-8 px-6 transition-colors">
        <div class="mb-12 flex items-center gap-3 px-2">
            <div class="h-10 w-10 bg-[#E67E22] rounded-xl flex items-center justify-center text-white shadow-lg shadow-orange-500/20">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.247 18.477 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <span class="text-xl font-bold text-gray-900 dark:text-white tracking-tight transition-colors">Admin<span class="text-[#E67E22]">Panel</span></span>
        </div>

        <nav class="flex-1 space-y-2">
            <a href="{{ route('admin.index') }}" class="flex items-center gap-4 px-4 py-3 {{ Request::routeIs('admin.index') ? 'bg-orange-50 dark:bg-[#E67E22]/10 text-[#E67E22]' : 'text-gray-400 dark:text-slate-400' }} rounded-2xl font-bold text-sm transition-all group">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                Dashboard
            </a>
           
            <a href="{{ route('admin.features.index') }}" class="flex items-center gap-4 px-4 py-3 {{ Request::routeIs('admin.features.*') ? 'bg-orange-50 dark:bg-[#E67E22]/10 text-[#E67E22]' : 'text-gray-400 dark:text-slate-400' }} hover:bg-gray-50 dark:hover:bg-slate-700/50 hover:text-gray-900 dark:hover:text-white rounded-2xl font-bold text-sm transition-all">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4a2 2 0 114 0v1a2 2 0 01-2 2 2 2 0 01-2-2V4zm-2 2a2 2 0 114 0v1a2 2 0 01-2 2 2 2 0 01-2-2V6zm-2 2a2 2 0 114 0v1a2 2 0 01-2 2 2 2 0 01-2-2V8z" /></svg>
                Why Us Features
            </a>
        </nav>

        <div class="mt-auto border-t border-gray-50 dark:border-slate-700 pt-8 px-2">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-4 text-red-500 hover:text-red-600 font-bold text-sm transition-all">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto p-12 transition-colors">
        <header class="flex items-center justify-between mb-12">
            <div class="flex items-center gap-6 ml-auto">
                <!-- Theme Toggle -->
                <button id="theme-toggle" class="h-12 w-12 bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 rounded-2xl flex items-center justify-center text-gray-400 dark:text-slate-400 shadow-sm hover:shadow-md transition-all group overflow-hidden relative">
                    <svg id="sun-icon" class="h-6 w-6 transition-all duration-500 absolute rotate-90 scale-0 dark:rotate-0 dark:scale-100 text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l.707.707M6.343 6.343l.707-.707M14.5 12a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" /></svg>
                    <svg id="moon-icon" class="h-6 w-6 transition-all duration-500 absolute rotate-0 scale-100 dark:-rotate-90 dark:scale-0 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
                </button>

                <!-- Profile & Logout -->
                <div class="flex items-center gap-4 bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 p-1.5 pr-6 rounded-2xl shadow-sm">
                    <div class="h-10 w-10 bg-orange-100 rounded-xl overflow-hidden border-2 border-white shadow-sm">
                        <img src="https://ui-avatars.com/api/?name=Admin&background=E67E22&color=fff" alt="Avatar" class="h-full w-full object-cover">
                    </div>
                    <div class="flex flex-col mr-4">
                        <span class="text-sm font-bold text-gray-900 dark:text-white leading-none">Admin</span>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">Superuser</span>
                    </div>
                </div>
            </div>
        </header>

        @yield('content')
    </main>

    <script>
        // Theme Management
        const themeToggle = document.getElementById('theme-toggle');
        const html = document.documentElement;

        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            html.classList.add('dark');
        } else {
            html.classList.remove('dark');
        }

        themeToggle.addEventListener('click', () => {
            html.classList.toggle('dark');
            if (html.classList.contains('dark')) {
                localStorage.setItem('theme', 'dark');
            } else {
                localStorage.setItem('theme', 'light');
            }
        });
    </script>
</body>
</html>
