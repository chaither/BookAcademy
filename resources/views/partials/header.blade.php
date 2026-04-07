<header class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-100 shadow-sm">
    <div class="container mx-auto px-6  flex items-center justify-between gap-8">
        <!-- Logo & Menu -->
        <div class="flex items-center gap-6 shrink-0">
            <a href="{{ url('/') }}" class="flex items-center group cursor-pointer">
                <img src="{{ asset('images/books.png.png') }}" alt="Books Academy Logo" class="h-[150px] w-auto object-contain" loading="eager" fetchpriority="high">
            </a>
        </div>

        <!-- Search Bar -->
        <div class="flex-1 max-w-2xl hidden md:flex items-center">
            <div class="flex w-full group">
                <input type="text" placeholder="Type Title, Author, Keyword or ISBN" class="w-full bg-[#F3F4F6] border-none py-3 px-6 rounded-l-xl focus:ring-2 focus:ring-[#E67E22]/20 text-sm outline-none transition-all">
                <button class="bg-[#E67E22] text-white px-8 py-3 rounded-r-xl font-bold text-sm hover:bg-[#D35400] transition-colors shadow-lg shadow-orange-500/20">Search</button>
            </div>
        </div>

        <!-- Contact & User -->
        <div class="flex items-center gap-8 shrink-0">
            <div class="hidden xl:flex items-center gap-3">
                <div class="h-10 w-10 bg-orange-50 text-[#E67E22] rounded-full flex items-center justify-center">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                </div>
                <div class="flex flex-col">
                    <span class="text-[12px] font-bold text-gray-400 uppercase tracking-widest leading-none">Hotline</span>
                    <span class="text-m font-bold text-primary-dark">(254) 800 1189</span>
                </div>
            </div>

            <div class="flex items-center gap-5">
                <button class="relative hover:text-[#E67E22] transition-colors">
                    <svg class="h-10 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                    <span class="absolute -top-1 -right-1 h-4 w-4 bg-[#E67E22] text-[10px] text-white flex items-center justify-center font-bold rounded-full">0</span>
                </button>
                <button id="login-trigger" class="flex items-center gap-2 text-sm font-bold text-primary-dark hover:text-[#E67E22] transition-colors group">
                    <div class="h-8 w-8 bg-gray-50 rounded-lg flex items-center justify-center group-hover:bg-orange-50 group-hover:text-[#E67E22] transition-all">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    </div>
                    Log in
                </button>
            </div>
        </div>
    </div>

    <!-- Categories Nav -->
    <div class="bg-gray-50/50 border-t border-gray-100 hidden lg:block -mt-2 relative z-10">
        <div class="container mx-auto px-6 py-3">
            <ul class="flex items-center gap-10 text-lx font-bold text-gray-600">
                <li><a href="{{ url('/') }}" class="{{ Request::is('/') ? 'text-[#E67E22]' : 'hover:text-[#E67E22] transition-colors' }}">Home</a></li>
                <li><a href="{{ route('about') }}" class="{{ Request::routeIs('about') ? 'text-[#E67E22]' : 'hover:text-[#E67E22] transition-colors' }}">About Us</a></li>
                <li class="relative group">
                    <a href="#" class="flex items-center gap-1 hover:text-[#E67E22] transition-colors transition-all">Publishing <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg></a>
                </li>
                <li><a href="{{ route('marketing') }}" class="{{ Request::routeIs('marketing') ? 'text-[#E67E22]' : 'hover:text-[#E67E22] transition-colors' }}">Marketing</a></li>
                <li><a href="{{ route('addons') }}" class="{{ Request::routeIs('addons') ? 'text-[#E67E22]' : 'hover:text-[#E67E22] transition-colors' }}">Add Ons</a></li>
                <li><a href="{{ route('bookstore') }}" class="{{ Request::routeIs('bookstore') ? 'text-[#E67E22]' : 'hover:text-[#E67E22] transition-colors' }}">Bookstore</a></li>
                <li><a href="#" class="hover:text-[#E67E22] transition-colors">Blog</a></li>
                <li><a href="{{ url('/') }}#contact" class="hover:text-[#E67E22] transition-colors">Contact Us</a></li>
            </ul>
        </div>
    </div>
</header>
@include('partials.login-modal')
