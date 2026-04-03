<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Books Academy - Master Your Intellectual Potential</title>

        <!-- SEO -->
        <meta name="description" content="Access a world-class library and expert-led masterclasses at Books Academy.">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-primary-dark overscroll-none selection:bg-primary-gold/30">
        <!-- Top Header -->
        <header class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-100 shadow-sm">
            <div class="container mx-auto px-6  flex items-center justify-between gap-8">
                <!-- Logo & Menu -->
                <div class="flex items-center gap-6 shrink-0">
                    
                    <div class="flex items-center group cursor-pointer">
                        <img src="{{ asset('images/books.png.png') }}" alt="Books Academy Logo" class="h-[150px] w-auto object-contain transition-all duration-500 group-hover:scale-105 group-hover:brightness-110">
                    </div>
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
                        <a href="#" class="flex items-center gap-2 text-sm font-bold text-primary-dark hover:text-[#E67E22] transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            Log in
                        </a>
                    </div>
                </div>
            </div>

            <!-- Categories Nav -->
            <div class="bg-gray-50/50 border-t border-gray-100 hidden lg:block -mt-2 relative z-10">
                <div class="container mx-auto px-6 py-3">
                    <ul class="flex items-center gap-10 text-sm font-bold text-gray-600">
                        <li><a href="#" class="text-[#E67E22]">Home</a></li>
                        <li><a href="#" class="hover:text-[#E67E22] transition-colors">About Us</a></li>
                        <li class="relative group">
                            <a href="#" class="flex items-center gap-1 hover:text-[#E67E22] transition-colors transition-all">Publishing <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg></a>
                        </li>
                        <li><a href="#" class="hover:text-[#E67E22] transition-colors">Marketing</a></li>
                        <li><a href="#" class="hover:text-[#E67E22] transition-colors">Add Ons</a></li>
                        <li><a href="#" class="hover:text-[#E67E22] transition-colors">Bookstore</a></li>
                        <li><a href="#" class="hover:text-[#E67E22] transition-colors">Blog</a></li>
                        <li><a href="#" class="hover:text-[#E67E22] transition-colors">Contact Us</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="pt-[140px]">
            <!-- Hero Section Redesign -->
            <section class="relative min-h-[calc(100vh-140px)] flex items-center overflow-hidden py-20 bg-white">
                <div class="container mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                    
                    <!-- Left Column -->
                    <div class="max-w-xl space-y-10 animate-fade-in-left">
                        <div class="flex items-center gap-2 text-[#E67E22] font-black text-xs tracking-[0.3em]">
                            <span class="flex gap-1"><span class="h-1.5 w-1.5 rounded-full bg-[#E67E22]"></span><span class="h-1.5 w-1.5 rounded-full bg-[#E67E22]/30"></span></span>
                            WELCOME TO
                        </div>

                        <h1 class="text-8xl font-black text-primary-dark tracking-tight leading-none uppercase">
                            Books <span class="text-[#E67E22]">Academy</span>
                        </h1>

                        <p class="text-lg text-gray-500 font-medium leading-relaxed">
                            We believe in the transformative power of literature. Our mission is to foster a love for reading and learning, providing a platform where knowledge knows no bounds.
                        </p>

                        <div class="flex flex-wrap items-center gap-6 pt-2">
                            <button class="bg-[#1A1A1A] text-white px-10 py-5 rounded-xl font-bold text-sm tracking-widest flex items-center gap-4 hover:bg-black hover:scale-105 transition-all shadow-2xl">
                                READ MORE
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </button>
                            <button class="bg-white border border-gray-100 text-primary-dark px-10 py-5 rounded-xl font-bold text-sm tracking-widest flex items-center gap-4 hover:shadow-xl transition-all group">
                                <div class="h-8 w-8 bg-orange-50 text-[#E67E22] rounded-full flex items-center justify-center group-hover:bg-[#E67E22] group-hover:text-white transition-colors">
                                    <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.333-5.89a1.5 1.5 0 000-2.538L6.3 2.84z" /></svg>
                                </div>
                                WATCH VIDEO
                            </button>
                        </div>

                        <!-- 10k Readers Social Proof -->
                        <div class="flex items-center gap-6 pt-10 border-t border-gray-50">
                            <div class="flex -space-x-4">
                                <img src="{{ asset('images/avatars.png') }}" alt="Avatars" class="h-16 w-32 object-cover rounded-2xl ring-4 ring-white">
                            </div>
                            <div>
                                <p class="text-sm font-black text-primary-dark uppercase tracking-widest">10k+ Active Readers</p>
                                <p class="text-xs text-gray-400 font-bold mt-1">Join our growing community today</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column (Media) -->
                    <div class="relative animate-fade-in-right">
                        <!-- Redesigned Image Container -->
                        <div class="relative bg-white p-6 rounded-[4rem] shadow-[0_80px_150px_-30px_rgba(0,0,0,0.15)] overflow-hidden">
                            <img src="{{ asset('images/testimonial.png') }}" alt="Academy" class="w-full aspect-square object-cover rounded-[3.5rem] brightness-90">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent pointer-events-none"></div>
                        </div>

                        <!-- Floating Card: New Arrivals -->
                        <div class="absolute -right-8 -bottom-10 bg-white p-8 rounded-[2.5rem] shadow-[0_40px_80px_-20px_rgba(0,0,0,0.2)] max-w-xs space-y-6 animate-float-slow">
                            <div class="flex items-center justify-between gap-6">
                                <div class="bg-primary-gold/10 text-primary-gold h-14 w-14 rounded-2xl flex items-center justify-center shrink-0">
                                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                </div>
                                <p class="text-base font-black text-primary-dark leading-tight">New Arrivals <br/>Weekly</p>
                            </div>
                            <div class="space-y-4">
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest cursor-pointer hover:text-primary-gold transition-colors">Explore over 6,000+ <br/> curated titles</p>
                            </div>
                        </div>
                    </div>

                </div>
            </section>

            <!-- Why Work with Us Section -->
            <section id="why-us" class="py-32 bg-white relative overflow-hidden">
                <div class="container mx-auto px-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-24 items-center">
                        
                        <!-- Left: Parallax Image Container -->
                        <div class="relative group h-[750px] overflow-hidden rounded-[3.5rem] shadow-[0_50px_100px_-30px_rgba(0,0,0,0.2)] scroll-trigger">
                            <img src="{{ asset('images/work_with_us.png') }}" alt="Collaborative Environment" class="parallax-target absolute inset-0 w-full h-[120%] object-cover scale-110 brightness-95 group-hover:brightness-100 transition-all duration-700">
                            
                            <!-- Overlay Highlight -->
                            <div class="absolute inset-0 bg-gradient-to-tr from-black/10 via-transparent to-white/5 pointer-events-none"></div>
                        </div>

                        <!-- Right: Content -->
                        <div class="space-y-16 animate-on-scroll">
                            <div class="space-y-6">
                                <h2 class="text-6xl font-header font-bold text-primary-dark leading-tight">
                                    Why Work with <br/>
                                    <span class="text-primary-gold relative">
                                        Books Academy
                                        <svg class="absolute -bottom-2 left-0 w-full h-2 text-primary-gold" viewBox="0 0 200 8" fill="none" preserveAspectRatio="none"><path d="M1 5.89286C34.3333 3.56548 111.9 -0.669643 199 5.89286" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                                    </span>
                                </h2>
                                <p class="text-xl text-gray-500 leading-relaxed max-w-xl font-medium">
                                    At Books Academy, we understand the importance of finding the right partner on your publishing journey. Here are a few reasons why authors, publishers, and readers choose to work with us:
                                </p>
                            </div>

                            <!-- Features Grid -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-12">
                                <!-- Feat 1 -->
                                <div class="space-y-4 group">
                                    <div class="h-14 w-14 bg-orange-50 text-[#E67E22] rounded-2xl flex items-center justify-center border border-orange-100/50 group-hover:bg-orange-100 transition-colors">
                                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-primary-dark">Comprehensive Support</h3>
                                        <p class="text-gray-400 text-sm leading-relaxed mt-2 group-hover:text-gray-600 transition-colors">
                                            From manuscript editing and cover design to marketing and distribution, we provide comprehensive support to bring your book to life.
                                        </p>
                                    </div>
                                </div>

                                <!-- Feat 2 -->
                                <div class="space-y-4 group">
                                    <div class="h-14 w-14 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center border border-blue-100/50 group-hover:bg-blue-100 transition-colors">
                                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" /></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-primary-dark">Quality and Excellence</h3>
                                        <p class="text-gray-400 text-sm leading-relaxed mt-2 group-hover:text-gray-600 transition-colors">
                                            We strive to exceed expectations by upholding the highest standards of quality and excellence in everything we do.
                                        </p>
                                    </div>
                                </div>

                                <!-- Feat 3 -->
                                <div class="space-y-4 group">
                                    <div class="h-14 w-14 bg-amber-50 text-amber-500 rounded-2xl flex items-center justify-center border border-amber-100/50 group-hover:bg-amber-100 transition-colors">
                                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-primary-dark">Diverse Selection</h3>
                                        <p class="text-gray-400 text-sm leading-relaxed mt-2 group-hover:text-gray-600 transition-colors">
                                            With a wide selection of books across various genres, we cater to readers of all interests and reading preferences.
                                        </p>
                                    </div>
                                </div>

                                <!-- Feat 4 -->
                                <div class="space-y-4 group">
                                    <div class="h-14 w-14 bg-purple-50 text-purple-500 rounded-2xl flex items-center justify-center border border-purple-100/50 group-hover:bg-purple-100 transition-colors">
                                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-primary-dark">Community and Connection</h3>
                                        <p class="text-gray-400 text-sm leading-relaxed mt-2 group-hover:text-gray-600 transition-colors">
                                            Being more than just a bookstore, we are a community that helps connect like-minded individuals who share a passion.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <button class="bg-[#E67E22] text-white px-12 py-5 rounded-2xl font-bold text-lg flex items-center gap-3 transition-all hover:bg-[#D35400] hover:scale-105 active:scale-95 shadow-2xl shadow-orange-500/30 group">
                                SEE MORE
                                <svg class="h-5 w-5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Publication Process Section -->
            <section id="process" class="py-32 bg-[#FCFBFA] relative overflow-hidden">
                <div class="container mx-auto px-6">
                    <!-- Title & Header -->
                    <div class="text-center space-y-6 mb-24 max-w-3xl mx-auto scroll-reveal">
                        <div class="inline-flex items-center bg-[#FEF3C7] text-[#D97706] px-5 py-1.5 rounded-full text-xs font-bold tracking-widest uppercase animate-pulse">
                            Step-by-Step Guide
                        </div>
                        <h2 class="text-6xl font-header font-bold text-primary-dark">
                            Our <span class="text-primary-gold">Publication Process</span>
                        </h2>
                        <p class="text-lg text-gray-500 font-medium leading-relaxed">
                            We've refined our journey into ten clear milestones, ensuring your manuscript receives the professional care it deserves from start to finish.
                        </p>
                    </div>

                    <!-- Process Timeline Grid -->
                    <div class="relative space-y-32">
                        <!-- Connecting Line (Desktop) -->
                        <div class="absolute top-1/2 left-0 w-full h-1 bg-gradient-to-r from-transparent via-gray-100 to-transparent -translate-y-1/2 hidden xl:block overflow-hidden">
                            <div class="absolute inset-0 bg-primary-gold/20 animate-slide-infinite"></div>
                        </div>

                        @php
                            $steps = [
                                ['id' => 1, 'title' => 'Author Consultation', 'desc' => 'Initial meeting to discuss your vision and publishing goals.', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                                ['id' => 2, 'title' => 'Services Agreement', 'desc' => 'Formalizing our partnership and defining the scope of work.', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                                ['id' => 3, 'title' => 'Payment Settlement', 'desc' => 'Secure processing of service fees to begin the project.', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
                                ['id' => 4, 'title' => 'Materials Submission', 'desc' => 'Uploading your manuscript and any supporting assets.', 'icon' => 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12'],
                                ['id' => 5, 'title' => 'Content Evaluation/Editing', 'desc' => 'Professional review and refinement of your book\'s content.', 'icon' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'],
                                ['id' => 6, 'title' => 'Registrations', 'desc' => 'Handling US Copyright, LCCN, and ISBN registrations.', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                                ['id' => 7, 'title' => 'Interior Lay-out and Design', 'desc' => 'Crafting a beautiful and readable interior for your book.', 'icon' => 'M4 5a1 1 0 011-1h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm3 3h10v10H7V8z'],
                                ['id' => 8, 'title' => 'Galley Approval', 'desc' => 'Final review and sign-off on the print-ready version.', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                                ['id' => 9, 'title' => 'Book Live', 'desc' => 'Your book is published and available for worldwide distribution.', 'icon' => 'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9'],
                                ['id' => 10, 'title' => 'Marketing and Advertising', 'desc' => 'Strategic promotion to reach your target audience.', 'icon' => 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z'],
                            ];
                        @endphp

                        <!-- Steps Implementation -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-12 relative z-10">
                            @foreach(array_slice($steps, 0, 5) as $index => $step)
                                <div class="group flex flex-col items-center text-center space-y-6 scroll-reveal" style="--reveal-delay: {{ $index * 150 }}ms">
                                    <div class="relative">
                                        <!-- Step Icon Card -->
                                        <div class="h-20 w-20 bg-white rounded-[1.5rem] shadow-[0_15px_35px_-5px_rgba(0,0,0,0.05)] border border-gray-50 flex items-center justify-center transition-all duration-500 group-hover:bg-[#E67E22] group-hover:-translate-y-4 group-hover:rotate-6 group-hover:shadow-[0_25px_50px_-12px_rgba(230,126,34,0.4)]">
                                            <svg class="h-8 w-8 text-[#E67E22] transition-colors duration-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $step['icon'] }}" />
                                            </svg>
                                        </div>
                                        <!-- Step Number Badge -->
                                        <div class="absolute -top-3 -right-3 h-9 w-9 bg-[#E67E22] rounded-full border-4 border-white text-white text-xs font-black flex items-center justify-center shadow-lg transition-all duration-500 group-hover:scale-125 group-hover:bg-[#1A1A1A]">
                                            {{ $step['id'] }}
                                        </div>
                                    </div>
                                    <div class="space-y-3 transition-transform duration-500 group-hover:scale-105">
                                        <h3 class="text-xl font-bold text-primary-dark group-hover:text-[#E67E22] transition-colors">{{ $step['title'] }}</h3>
                                        <p class="text-sm text-gray-400 font-medium leading-relaxed max-w-[180px] group-hover:text-gray-500 transition-colors">{{ $step['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-12 relative z-10">
                            @foreach(array_slice($steps, 5, 5) as $index => $step)
                                <div class="group flex flex-col items-center text-center space-y-6 scroll-reveal" style="--reveal-delay: {{ ($index + 5) * 150 }}ms">
                                    <div class="relative">
                                        <!-- Step Icon Card -->
                                        <div class="h-20 w-20 bg-white rounded-[1.5rem] shadow-[0_15px_35px_-5px_rgba(0,0,0,0.05)] border border-gray-50 flex items-center justify-center transition-all duration-500 group-hover:bg-[#E67E22] group-hover:-translate-y-4 group-hover:-rotate-6 group-hover:shadow-[0_25px_50px_-12px_rgba(230,126,34,0.4)]">
                                            <svg class="h-8 w-8 text-[#E67E22] transition-colors duration-300 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $step['icon'] }}" />
                                            </svg>
                                        </div>
                                        <!-- Step Number Badge -->
                                        <div class="absolute -top-3 -right-3 h-9 w-9 bg-[#E67E22] rounded-full border-4 border-white text-white text-xs font-black flex items-center justify-center shadow-lg transition-all duration-500 group-hover:scale-125 group-hover:bg-[#1A1A1A]">
                                            {{ $step['id'] }}
                                        </div>
                                    </div>
                                    <div class="space-y-3 transition-transform duration-500 group-hover:scale-105">
                                        <h3 class="text-xl font-bold text-primary-dark group-hover:text-[#E67E22] transition-colors">{{ $step['title'] }}</h3>
                                        <p class="text-sm text-gray-400 font-medium leading-relaxed max-w-[180px] group-hover:text-gray-500 transition-colors">{{ $step['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <!-- Background Decoration (Parallax) -->
                <div class="absolute top-1/4 -right-20 w-[30rem] h-[30rem] bg-primary-gold/10 rounded-full blur-[100px] parallax-layer animate-pulse-slow" data-speed="0.1"></div>
                <div class="absolute bottom-1/4 -left-20 w-[30rem] h-[30rem] bg-orange-500/10 rounded-full blur-[100px] parallax-layer animate-pulse-slow" data-speed="-0.1"></div>
            </section>

            <!-- Testimonials Section -->
            <section id="testimonials" class="py-32 bg-white relative overflow-hidden">
                <div class="container mx-auto px-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-24 items-center">
                        
                        <!-- Left Pillar: Content -->
                        <div class="space-y-12 animate-on-scroll">
                            <div class="flex items-center gap-3 text-orange-500 font-bold tracking-[0.25em] text-xs uppercase">
                                <span class="w-10 h-0.5 bg-orange-500"></span>
                                Testimonials
                            </div>

                            <div class="space-y-8 relative">
                                <h2 class="text-6xl font-header font-bold text-primary-dark leading-tight">
                                    What Our <span class="text-primary-gold">Authors</span> <br/>
                                    Are Saying
                                </h2>

                                <!-- Quote Symbol -->
                                <div class="absolute -top-10 -left-6 text-[180px] font-header text-primary-gold/5 pointer-events-none select-none">“</div>

                                <p class="text-2xl italic font-header text-gray-600 leading-relaxed max-w-xl">
                                    "Books Academy exceeded all my expectations! Not only did they help me publish my book, but they also provided valuable guidance and resources to help me navigate the world of self-publishing. Their dedication to quality and customer satisfaction is unmatched. I couldn't be happier with the results!"
                                </p>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="space-y-1">
                                    <h4 class="text-xl font-bold text-primary-dark">David Smith</h4>
                                    <p class="text-orange-500 font-bold text-sm">Published Author</p>
                                </div>
                                
                                <!-- Stars -->
                                <div class="flex gap-1 text-primary-gold">
                                    @for($i=0; $i<5; $i++)
                                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.719c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                    @endfor
                                </div>
                            </div>

                            <!-- Slider Controls -->
                            <div class="flex items-center gap-10 pt-4">
                                <div class="flex gap-2">
                                    <span class="w-8 h-2.5 bg-orange-500 rounded-full"></span>
                                    <span class="w-2.5 h-2.5 bg-gray-200 rounded-full"></span>
                                    <span class="w-2.5 h-2.5 bg-gray-200 rounded-full"></span>
                                </div>
                                <div class="flex gap-4">
                                    <button class="h-14 w-14 border border-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:border-primary-gold hover:text-primary-gold transition-all hover:scale-110 active:scale-95">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                                    </button>
                                    <button class="h-14 w-14 border border-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:border-primary-gold hover:text-primary-gold transition-all hover:scale-110 active:scale-95">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Right Pillar: Media -->
                        <div class="relative py-20 px-10 flex justify-center scroll-trigger">
                            <!-- Geometric Brackets (Parallax) -->
                            <div class="absolute top-0 right-0 w-32 h-32 border-t-2 border-r-2 border-primary-gold/30 rounded-tr-[5rem] parallax-layer mix-blend-multiply" data-speed="0.25"></div>
                            <div class="absolute bottom-0 left-0 w-48 h-48 border-b-2 border-l-2 border-orange-500/30 rounded-bl-[5rem] parallax-layer mix-blend-multiply" data-speed="-0.15"></div>

                            <!-- Main Media Container -->
                            <div class="relative z-10 w-full aspect-square bg-[#FDFBF9] shadow-[0_60px_100px_-20px_rgba(0,0,0,0.15)] rounded-[4rem] overflow-hidden group">
                                <img src="{{ asset('images/testimonial.png') }}" alt="Testimonial Media" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110 brightness-95 group-hover:brightness-100">
                                <div class="absolute inset-0 bg-gradient-to-l from-white/20 via-transparent to-transparent"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </main>

        <style>
            @keyframes slide-infinite {
                from { transform: translateX(-100%); }
                to { transform: translateX(100%); }
            }
            .animate-slide-infinite { animation: slide-infinite 3s linear infinite; }
            
            @keyframes pulse-slow {
                0%, 100% { opacity: 0.3; transform: scale(1); }
                50% { opacity: 0.6; transform: scale(1.1); }
            }
            .animate-pulse-slow { animation: pulse-slow 8s ease-in-out infinite; }

            .scroll-reveal {
                opacity: 0;
                transform: translateY(30px);
                transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
                transition-delay: var(--reveal-delay, 0ms);
            }
            .scroll-reveal.active {
                opacity: 1;
                transform: translateY(0);
            }

            @keyframes animate-on-scroll {
                from { opacity: 0; transform: translateY(50px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .parallax-target {
                will-change: transform;
                transform: translateY(0);
            }
            @keyframes fade-in-left {
                from { opacity: 0; transform: translateX(-30px); }
                to { opacity: 1; transform: translateX(0); }
            }
            @keyframes fade-in-right {
                from { opacity: 0; transform: translateX(30px); }
                to { opacity: 1; transform: translateX(0); }
            }
            @keyframes float {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-15px); }
            }
            .animate-fade-in-left { animation: fade-in-left 1s cubic-bezier(0.16, 1, 0.3, 1) both; }
            .animate-fade-in-right { animation: fade-in-right 1s cubic-bezier(0.16, 1, 0.3, 1) both; }
            .animate-float-slow { animation: float 6s ease-in-out infinite; }
            .animate-float-medium { animation: float 4s ease-in-out infinite; }
        </style>

        <script>
            // Intersection Observer for Scroll Reveal
            const observerOptions = {
                threshold: 0.2
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.scroll-reveal').forEach(el => observer.observe(el));

            document.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const parallaxTargets = document.querySelectorAll('.parallax-target, .parallax-layer');
                
                parallaxTargets.forEach(target => {
                    const speed = target.dataset.speed || 0.15;
                    const rect = target.parentElement.getBoundingClientRect();
                    const viewHeight = window.innerHeight;
                    
                    if (rect.top < viewHeight && rect.bottom > 0) {
                        const shift = (rect.top - viewHeight / 2) * speed;
                        target.style.transform = `translateY(${shift}px)`;
                        if (target.classList.contains('parallax-target')) {
                            target.style.transform += ' scale(1.1)';
                        }
                    }
                });
            });
        </script>
    </body>
</html>
