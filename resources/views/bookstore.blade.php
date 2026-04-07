<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Bookstore - Books Academy</title>
        <meta name="description" content="Discover your next masterpiece at Books Academy Bookstore. Browse through thousands of titles across hundreds of categories.">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-[#1A1A1A] overscroll-none selection:bg-[#E67E22]/30 bg-white">
        <!-- Premium Sidebar Filter Modal (Matches Reference Image) -->
        <div id="sidebar-filter" class="fixed inset-y-0 right-0 w-[420px] max-w-full bg-white shadow-[-20px_0_60px_-15px_rgba(0,0,0,0.1)] z-[100] transition-all duration-700 ease-[cubic-bezier(0.16,1,0.3,1)] overflow-y-auto">
            <div class="px-10 py-12 min-h-full flex flex-col">
                <!-- Header -->
                <div class="flex items-center justify-between mb-10">
                    <div class="flex items-center gap-4">
                        <div class="text-[#E67E22]">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                            </svg>
                        </div>
                        <h2 class="text-[28px] font-black text-[#1A1A1A] tracking-[-0.03em]">All Categories</h2>
                    </div>
                    <button onclick="toggleFilter()" class="h-10 w-10 flex items-center justify-center text-gray-400 hover:text-red-500 hover:rotate-90 transition-all duration-300">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <div class="space-y-8 flex-1">
                    <!-- Search Input - Icon on Left -->
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 transition-colors group-focus-within:text-[#E67E22]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        </div>
                        <input type="text" placeholder="Search categories..." class="w-full bg-[#F8F9FA] border-none py-4.5 pl-14 pr-6 rounded-2xl text-[15px] font-medium placeholder:text-gray-400 focus:ring-2 focus:ring-[#E67E22]/15 outline-none transition-all duration-300">
                    </div>

                    <!-- Featured All Books Button -->
                    <button class="w-full bg-gradient-to-r from-[#E67E22] to-[#F39C12] text-white p-5 rounded-2xl font-black text-[13px] tracking-widest uppercase shadow-[0_15px_30px_-5px_rgba(230,126,34,0.4)] flex items-center justify-between group hover:scale-[1.02] active:scale-[0.98] transition-all duration-300">
                        <span>All Books</span>
                        <svg class="h-4 w-4 transition-transform group-hover:translate-x-1 whitespace-nowrap" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                    </button>

                    <!-- Hierarchical Categories List -->
                    <div class="space-y-10 py-4 custom-scrollbar">
                        <!-- Group A -->
                        <div>
                            <span class="text-[12px] font-black text-[#E67E22]/60 uppercase tracking-[0.4em] block mb-5">A</span>
                            <div class="grid gap-3">
                                @php
                                    $groupA = ['Academic Books', 'Adventure', 'Alternative Medicine', 'Art Books', 'Artistic Fiction', 'Autobiography'];
                                @endphp
                                @foreach($groupA as $item)
                                <a href="#" class="block py-4 px-6 bg-[#F8F9FA] rounded-2xl text-[15px] font-bold text-gray-600 hover:text-[#E67E22] hover:bg-orange-50/50 hover:shadow-sm transition-all duration-300">{{ $item }}</a>
                                @endforeach
                            </div>
                        </div>

                        <!-- Group B -->
                        <div>
                            <span class="text-[12px] font-black text-[#E67E22]/60 uppercase tracking-[0.4em] block mb-5">B</span>
                            <div class="grid gap-3">
                                @php
                                    $groupB = ['Bedtime Stories', 'Bible', 'Biblical Studies', 'Biography'];
                                @endphp
                                @foreach($groupB as $item)
                                <a href="#" class="block py-4 px-6 bg-[#F8F9FA] rounded-2xl text-[15px] font-bold text-gray-600 hover:text-[#E67E22] hover:bg-orange-50/50 hover:shadow-sm transition-all duration-300">{{ $item }}</a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="filter-overlay" onclick="toggleFilter()" class="fixed inset-0 bg-black/20 backdrop-blur-sm z-[90] transition-all duration-500"></div>

        @include('partials.header')


        <main class="pt-[180px] pb-32">
            <!-- Hero & Categories -->
            <section class="py-16 relative overflow-hidden">
                <!-- Background Accent -->
                <div class="absolute top-0 right-0 w-[800px] h-[600px] bg-gray-50 opacity-50 -z-10 rounded-bl-[20rem]"></div>
                
                <div class="container mx-auto px-6">
                    <div class="flex flex-col lg:flex-row items-end justify-between gap-12 mb-20">
                        <div class="space-y-6 flex-1">
                            <div class="inline-flex items-center gap-2 bg-orange-100/50 border border-orange-100 px-4 py-2 rounded-full">
                                <svg class="h-4 w-4 text-[#E67E22]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                                <span class="text-[#E67E22] font-black text-[10px] tracking-widest uppercase">Curated Collection</span>
                            </div>
                            <h1 class="text-7xl lg:text-8xl font-header font-bold text-[#1A1A1A] leading-[1] tracking-tight">
                                Discover Your <br/>
                                Next <span class="text-[#E67E22]">Masterpiece</span>
                            </h1>
                            <p class="text-lg text-gray-500 font-medium max-w-xl leading-relaxed">
                                Browse through thousands of titles across hundreds of categories. From academic resources to artistic fiction, find the perfect book for your journey.
                            </p>
                        </div>

                        <div class="flex items-center gap-4 w-full lg:w-auto">
                            <div class="flex-1 lg:w-96 relative group">
                                <input type="text" placeholder="Search by title or author..." class="w-full bg-white shadow-[0_15px_40px_-10px_rgba(0,0,0,0.08)] border border-gray-100 py-5 px-10 rounded-2xl text-sm focus:ring-4 focus:ring-[#E67E22]/10 focus:border-[#E67E22]/30 transition-all outline-none placeholder:text-gray-400 font-medium">
                                <div class="absolute right-6 top-1/2 -translate-y-1/2 flex items-center gap-3">
                                    <div class="h-8 w-px bg-gray-100"></div>
                                    <svg class="h-6 w-6 text-gray-300 group-focus-within:text-[#E67E22] transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                </div>
                            </div>
                            <button onclick="toggleFilter()" class="bg-[#1A1A1A] text-white px-8 py-5 rounded-2xl font-black text-[11px] tracking-[0.2em] flex items-center gap-3 hover:bg-black transition-all shadow-[0_20px_40px_-10px_rgba(0,0,0,0.2)] active:scale-95 group">
                                <svg class="h-5 w-5 transition-transform group-hover:rotate-180 duration-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" /></svg>
                                FILTERS
                            </button>
                        </div>
                    </div>

                    <!-- Category Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8" style="animation-delay: 200ms">
                        @php
                            $categories = [
                                ['name' => 'Fiction', 'count' => '1.2K BOOKS', 'bg' => 'bg-[#EFF6FF]', 'text' => 'text-blue-600', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
                                ['name' => 'Technology', 'count' => '850 BOOKS', 'bg' => 'bg-[#FFF7ED]', 'text' => 'text-orange-600', 'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                                ['name' => 'Biography', 'count' => '420 BOOKS', 'bg' => 'bg-[#F5F3FF]', 'text' => 'text-purple-600', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                                ['name' => 'Children\'s Books', 'count' => '930 BOOKS', 'bg' => 'bg-[#F0FDF4]', 'text' => 'text-emerald-600', 'icon' => 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01']
                            ];
                        @endphp
                        @foreach($categories as $cat)
                        <div class="{{ $cat['bg'] }} p-10 rounded-[2.5rem] transition-all duration-500 hover:scale-[1.02] hover:shadow-2xl hover:shadow-gray-200/50 cursor-pointer group">
                            <div class="h-14 w-14 bg-white/60 backdrop-blur-md rounded-2xl flex items-center justify-center mb-8 transition-transform duration-500 group-hover:rotate-6">
                                <svg class="h-7 w-7 {{ $cat['text'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $cat['icon'] }}" /></svg>
                            </div>
                            <h3 class="text-2xl font-black text-gray-900 mb-1 group-hover:text-[#E67E22] transition-colors tracking-tight">{{ $cat['name'] }}</h3>
                            <span class="text-[10px] font-black text-gray-400 tracking-[0.2em] uppercase">{{ $cat['count'] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- Book Grid Header -->
            <section class="py-10 bg-white sticky top-[180px] z-30 border-b border-gray-50/50 backdrop-blur-md">
                <div class="container mx-auto px-6">
                    <div class="flex flex-wrap items-center justify-between gap-6">
                        <div class="flex items-center gap-8">
                            <div class="bg-[#F3F4F6] px-6 py-3 rounded-2xl flex items-center gap-3">
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Category:</span>
                                <span class="text-sm font-black text-[#1A1A1A]">All</span>
                            </div>
                            <span class="text-sm font-bold text-gray-400"><span class="text-[#1A1A1A] font-black">8</span> results</span>
                        </div>
                        
                        <div class="flex items-center gap-10">
                            <div class="flex items-center gap-4">
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Sort:</span>
                                <div class="relative group">
                                    <button class="flex items-center gap-3 font-black text-sm text-[#1A1A1A]">
                                        Latest Arrivals
                                        <svg class="h-4 w-4 text-[#E67E22]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" /></svg>
                                    </button>
                                </div>
                            </div>
                            <div class="h-6 w-px bg-gray-100"></div>
                            <div class="flex items-center gap-2">
                                <button class="h-10 w-10 bg-[#E67E22]/10 text-[#E67E22] rounded-xl flex items-center justify-center transition-colors">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                                </button>
                                <button class="h-10 w-10 text-gray-300 hover:text-gray-900 rounded-xl flex items-center justify-center transition-colors">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" /></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Product Grid -->
            <section class="py-16 bg-white overflow-hidden">
                <div class="container mx-auto px-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-16">
                        @php
                            $books = [
                                ['title' => 'Focused Faith: Keeping Your Faith I...', 'author' => 'Frankie Miller', 'price' => '$3.99 – $8.99', 'rating' => 5],
                                ['title' => 'Rumbo al Pacifico Salvaje: La Bitácora...', 'author' => 'Robert R. Tisch', 'price' => '$3.99 – $28.99', 'rating' => 4],
                                ['title' => 'Chasing Fate: A Snowdragon\'s...', 'author' => 'Gordon Lazarus', 'price' => '$3.99 – $18.99', 'rating' => 5],
                                ['title' => 'The Genesis Project: A Journey Into The...', 'author' => 'Napoleon Esteban', 'price' => '$3.99 – $15.99', 'rating' => 4],
                                ['title' => 'Lessons for Leaders: Leadership Is A...', 'author' => 'Marly Bergerud', 'price' => '$3.99 – $13.99', 'rating' => 5],
                                ['title' => 'The Three Faces of the Devil: A Memoir...', 'author' => 'Marly Bergerud', 'price' => '$3.99 – $12.99', 'rating' => 3],
                                ['title' => 'The Awakening: All That Lives Was Born...', 'author' => 'Napoleon Esteban', 'price' => '$3.99 – $14.99', 'rating' => 5],
                                ['title' => 'The Art of Creative Thinking', 'author' => 'Rod Judkins', 'price' => '$5.99 – $19.99', 'rating' => 5],
                            ];
                        @endphp
                        @foreach($books as $index => $book)
                        <div class="group">
                            <div class="relative mb-8 rounded-[2.5rem] overflow-hidden bg-gray-50 aspect-[4/5] shadow-sm group-hover:shadow-2xl transition-all duration-700">
                                <img src="{{ asset('images/books_placeholder_'.(($index % 4) + 1).'.png') }}" alt="{{ $book['title'] }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 brightness-[0.98] group-hover:brightness-100">
                                
                                @if(isset($book['badge']))
                                <div class="absolute top-5 left-5">
                                    <span class="bg-white/90 backdrop-blur-md text-[#E67E22] text-[10px] font-black px-4 py-1.5 rounded-full shadow-sm tracking-widest uppercase">{{ $book['badge'] }}</span>
                                </div>
                                @endif

                                <div class="absolute inset-x-0 bottom-8 px-6 flex items-center justify-center gap-3 translate-y-20 group-hover:translate-y-0 transition-transform duration-700 delay-100">
                                    <button class="bg-[#E67E22] text-white font-black text-[10px] tracking-widest uppercase px-6 py-4 rounded-2xl shadow-2xl hover:bg-[#D35400] transition-all transform hover:scale-105 active:scale-95 flex items-center gap-2">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                                        Add to Cart
                                    </button>
                                    <button class="bg-white/20 backdrop-blur-md text-white p-4 rounded-2xl shadow-2xl hover:bg-white hover:text-[#1A1A1A] transition-all transform hover:scale-105">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="space-y-4 px-3">
                                <div class="flex items-center justify-between">
                                    <div class="flex gap-0.5">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="h-3 w-3 {{ $i <= $book['rating'] ? 'text-orange-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                        @endfor
                                    </div>
                                    <button class="text-gray-300 hover:text-red-500 transition-colors">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                                    </button>
                                </div>
                                <div class="space-y-1.5">
                                    <h3 class="font-bold text-lg text-primary-dark line-clamp-1 leading-tight group-hover:text-[#E67E22] transition-colors cursor-pointer tracking-tight">{{ $book['title'] }}</h3>
                                    <p class="text-[11px] font-black text-[#E67E22]/60 tracking-widest uppercase">{{ $book['author'] }}</p>
                                </div>
                                <div class="flex items-center justify-between pt-1">
                                    <span class="text-xl font-black text-[#1A1A1A]">{{ $book['price'] }}</span>
                                    <div class="h-8 w-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-[#E67E22]/10 group-hover:text-[#E67E22] transition-all cursor-pointer">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-24 flex items-center justify-center gap-3">
                        <button class="w-12 h-12 rounded-xl flex items-center justify-center text-gray-400 border border-gray-100 hover:border-[#E67E22] transition-all">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" /></svg>
                        </button>
                        <button class="w-12 h-12 rounded-xl flex items-center justify-center text-sm font-black border border-gray-100 hover:border-[#E67E22] transition-all">1</button>
                        <button class="w-12 h-12 rounded-xl flex items-center justify-center text-sm font-black bg-[#E67E22] text-white shadow-lg shadow-orange-500/30">2</button>
                        <button class="w-12 h-12 rounded-xl flex items-center justify-center text-sm font-black border border-gray-100 hover:border-[#E67E22] transition-all">3</button>
                        <span class="text-gray-300 px-2 tracking-widest">...</span>
                        <button class="w-12 h-12 rounded-xl flex items-center justify-center text-sm font-black border border-gray-100 hover:border-[#E67E22] transition-all">12</button>
                        <button class="w-12 h-12 rounded-xl flex items-center justify-center text-gray-400 border border-gray-100 hover:border-[#E67E22] transition-all">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" /></svg>
                        </button>
                    </div>
                </div>
            </section>
        </main>
        @include('partials.footer')


        <style>
            @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap');

            body { font-family: 'Outfit', sans-serif; }
            .font-header { font-family: 'Playfair Display', serif; }

            .perspective-1000 { perspective: 1000px; }
            .rotate-y-12 { transform: rotateY(12deg); }

            /* Default hidden states */
            #sidebar-filter { 
                transform: translateX(100%); 
                visibility: hidden; 
            }
            #filter-overlay { 
                display: none; 
                opacity: 0; 
                pointer-events: none; 
            }

            /* Open states */
            #sidebar-filter.open { 
                transform: translateX(0); 
                visibility: visible; 
            }
            #filter-overlay.open { 
                display: block; 
                opacity: 1; 
                pointer-events: auto; 
            }

            .custom-scrollbar::-webkit-scrollbar {
                width: 6px;
            }
            .custom-scrollbar::-webkit-scrollbar-track {
                background: transparent;
            }
            .custom-scrollbar::-webkit-scrollbar-thumb {
                background: #E67E22;
                border-radius: 10px;
            }

            .line-clamp-1 {
                display: -webkit-box;
                -webkit-line-clamp: 1;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
        </style>

        <script>
            function toggleFilter() {
                const sidebar = document.getElementById('sidebar-filter');
                const overlay = document.getElementById('filter-overlay');
                sidebar.classList.toggle('open');
                overlay.classList.toggle('open');
                
                if (sidebar.classList.contains('open')) {
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = '';
                }
            }

        </script>
    </body>
</html>
