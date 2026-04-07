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
        @include('partials.header')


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
                                @foreach($features->take(4) as $feature)
                                <div class="space-y-4 group">
                                    <div class="h-14 w-14 {{ $feature->bg_color }} {{ $feature->text_color }} rounded-2xl flex items-center justify-center border border-current/10 group-hover:bg-opacity-80 transition-colors bg-opacity-50 transition-all">
                                        {!! $feature->icon_svg !!}
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-primary-dark dark:text-white transition-colors">{{ $feature->title }}</h3>
                                        <p class="text-gray-400 dark:text-slate-500 text-sm leading-relaxed mt-2 group-hover:text-gray-600 dark:group-hover:text-slate-300 transition-colors line-clamp-2">
                                            {{ $feature->description }}
                                        </p>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            @if($features->count() > 4)
                            <div class="mt-16 text-left">
                                <button onclick="toggleModal('features-modal')" class="bg-[#E67E22] text-white px-12 py-5 rounded-2xl font-bold text-lg flex items-center gap-3 transition-all hover:bg-[#D35400] hover:scale-105 active:scale-95 shadow-2xl shadow-orange-500/30 group">
                                    SEE MORE
                                    <svg class="h-5 w-5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                </button>
                            </div>
                            @endif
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

            @php
                $testimonials = [
                    [
                        'quote' => 'Working with Books Academy was an absolute pleasure! Their team provided exceptional support throughout the entire publishing process, from editing to marketing. Thanks to their expertise, my book reached a wider audience than I ever imagined. I highly recommend Books Academy to any author looking to bring their vision to life!',
                        'author' => 'Emily Johnson',
                        'role' => 'Published Author',
                        'image' => asset('images/testimonial.png')
                    ],
                    [
                        'quote' => 'As a reader, I\'ve always been impressed by the diverse selection of books available at Books Academy. Whether I\'m looking for a gripping mystery or a heartwarming romance, I know I can find it in their collection. Plus, their customer service is top-notch – friendly, helpful always willing to go the extra mile. Books Academy has become my go-to destination for all my literary needs!',
                        'author' => 'Sarah Thompson',
                        'role' => 'Literary Enthusiast',
                        'image' => asset('images/testimonial.png')
                    ],
                    [
                        'quote' => 'I\'ve had the pleasure of partnering with Books Academy for several book launches I can\'t say enough good things about them! Their team is incredibly professional, responsive dedicated to helping authors succeed. Thanks to their marketing expertise, my books have consistently reached bestseller status on multiple platforms. If you\'re serious about taking your writing career to the next level, look no further than Books Academy!',
                        'author' => 'Mark Stevens',
                        'role' => 'Best-selling Author',
                        'image' => asset('images/testimonial.png')
                    ],
                    [
                        'quote' => 'Books Academy exceeded all my expectations! Not only did they help me publish my book, but they also provided valuable guidance and resources to help me navigate the world of self-publishing. Their dedication to quality and customer satisfaction is unmatched. I couldn\'t be happier with the results!',
                        'author' => 'David Smith',
                        'role' => 'Published Author',
                        'image' => asset('images/testimonial.png')
                    ]
                ];

                $newsItems = [
                    [
                        'date' => '19 Dec',
                        'category' => 'UNCATEGORIZED / BOOKS ACADEMY',
                        'title' => 'Add "What Happens When We Put Our Faith and Trust in God..."',
                        'excerpt' => 'What Happens When We Put Our Faith and Trust in God (Latest Edition) by Paul Askew is a heartfelt, encouraging addition to your TBR list...',
                        'image' => asset('images/news_train_tracks_fog.png')
                    ],
                    [
                        'date' => '19 Dec',
                        'category' => 'UNCATEGORIZED / BOOKS ACADEMY',
                        'title' => 'Add "Falling Shadows" by Bonnie Pope to your TBR list',
                        'excerpt' => 'Falling Shadows by Bonnie Pope is a gripping choice for your TBR list if you enjoy stories that blend romance, mystery and a touch of the...',
                        'image' => asset('images/news_aerial_ocean.png')
                    ],
                    [
                        'date' => '19 Dec',
                        'category' => 'UNCATEGORIZED / BOOKS ACADEMY',
                        'title' => 'Add "Three Faces of the Devil: A Memoir of Courage and..."',
                        'excerpt' => 'Three Faces of the Devil: A Memoir of Courage and Hope by Marly Bergerud is a powerful, deeply personal choice for your TBR list if you...',
                        'image' => asset('images/news_sunny_grass.png')
                    ],
                ];
            @endphp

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

                            <div class="space-y-8 relative min-h-[300px]">
                                <h2 class="text-6xl font-header font-bold text-primary-dark leading-tight">
                                    What Our <span class="text-primary-gold">Authors</span> <br/>
                                    Are Saying
                                </h2>

                                <!-- Quote Symbol -->
                                <div class="absolute -top-10 -left-6 text-[180px] font-header text-primary-gold/5 pointer-events-none select-none">“</div>

                                <div id="testimonial-container" class="grid grid-cols-1 grid-rows-1 relative">
                                    @foreach($testimonials as $index => $testimonial)
                                        <div class="testimonial-slide col-start-1 row-start-1 transition-all duration-1000 ease-[cubic-bezier(0.23,1,0.32,1)] {{ $index === 0 ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8 blur-sm pointer-events-none' }}" data-index="{{ $index }}">
                                            <p class="text-2xl italic font-header text-gray-600 leading-relaxed max-w-xl">
                                                "{{ $testimonial['quote'] }}"
                                            </p>
                                            
                                            <div class="flex items-center justify-between mt-12">
                                                <div class="space-y-1">
                                                    <h4 class="text-xl font-bold text-primary-dark transition-colors duration-500">{{ $testimonial['author'] }}</h4>
                                                    <p class="text-orange-500 font-bold text-sm">{{ $testimonial['role'] }}</p>
                                                </div>
                                                
                                                <!-- Stars -->
                                                <div class="flex gap-1 text-primary-gold">
                                                    @for($i=0; $i<5; $i++)
                                                        <svg class="h-5 w-5 hover:scale-110 transition-transform cursor-default" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.719c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                                    @endfor
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Slider Controls -->
                            <div class="flex items-center gap-10 pt-4">
                                <div id="testimonial-dots" class="flex gap-2">
                                    @foreach($testimonials as $index => $testimonial)
                                        <button class="testimonial-dot w-2.5 h-2.5 rounded-full transition-all duration-300 {{ $index === 0 ? 'bg-orange-500 w-8' : 'bg-gray-200' }}" data-index="{{ $index }}"></button>
                                    @endforeach
                                </div>
                                <div class="flex gap-4">
                                    <button id="prev-testimonial" class="h-14 w-14 border border-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:border-primary-gold hover:text-primary-gold transition-all hover:scale-110 active:scale-95">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                                    </button>
                                    <button id="next-testimonial" class="h-14 w-14 border border-gray-100 rounded-full flex items-center justify-center text-gray-400 hover:border-primary-gold hover:text-primary-gold transition-all hover:scale-110 active:scale-95">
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
                                <div id="testimonial-images">
                                    @foreach($testimonials as $index => $testimonial)
                                        <img src="{{ $testimonial['image'] }}" alt="{{ $testimonial['author'] }}" class="testimonial-img absolute inset-0 w-full h-full object-cover transition-all duration-1000 {{ $index === 0 ? 'opacity-100 scale-100' : 'opacity-0 scale-110' }} brightness-95 group-hover:brightness-100" data-index="{{ $index }}">
                                    @endforeach
                                </div>
                                <div class="absolute inset-0 bg-gradient-to-l from-white/20 via-transparent to-transparent"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </sectio            <!-- Contact Section (Requested Design) -->
            <section id="contact" class="py-32 bg-white relative overflow-hidden">
                <!-- Background Gradient Accents -->
            <!-- Refined Contact Section -->
            <section id="contact" class="py-32 bg-white relative overflow-hidden">
                <!-- Soft Ambient Backgrounds -->
                <div class="absolute top-0 left-0 w-full h-full bg-[#FCFBFA]/50 -z-20"></div>
                <div class="absolute top-1/4 -left-[10%] w-[600px] h-[600px] bg-orange-50/40 rounded-full blur-[140px] -z-10 animate-pulse-slow"></div>
                <div class="absolute bottom-1/4 -right-[10%] w-[500px] h-[500px] bg-blue-50/30 rounded-full blur-[120px] -z-10"></div>

                <div class="container mx-auto px-6">
                    <!-- Elegant Header -->
                    <div class="text-center space-y-8 mb-28 scroll-reveal">
                        <div class="inline-flex items-center gap-3 bg-white border border-gray-100 px-6 py-2 rounded-full shadow-sm">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#E67E22]"></span>
                            <span class="text-[#E67E22] font-black text-[9px] tracking-[0.4em] uppercase">GET IN TOUCH</span>
                        </div>
                        
                        <div class="space-y-4">
                            <h2 class="text-6xl font-bold text-primary-dark tracking-tight leading-tight">
                                Let's Start a <span class="text-[#E67E22] font-header italic">Conversation</span>
                            </h2>
                            <p class="text-gray-400 font-medium text-base max-w-xl mx-auto leading-relaxed">
                                Our team is here to help you with anything you need. Reach out today and let's bring your vision to life.
                            </p>
                        </div>
                    </div>

                    <!-- Layout Grid -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                        
                        <!-- CLEANER CONTACT FORM -->
                        <div class="lg:col-span-5 bg-white p-10 rounded-[2.5rem] shadow-[0_30px_70px_-15px_rgba(0,0,0,0.08)] border border-gray-100/50 scroll-reveal" style="--reveal-delay: 200ms">
                            <div class="space-y-8">
                                <div class="space-y-2">
                                    <h3 class="text-2xl font-bold text-primary-dark tracking-tight">Send us a Message</h3>
                                    <p class="text-xs text-gray-400 font-medium tracking-wide">We typically respond within a few hours.</p>
                                </div>
                                
                                <form class="space-y-6">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="space-y-2">
                                            <label class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em] ml-1">FULL NAME</label>
                                            <input type="text" placeholder="Your name" class="w-full bg-[#F9FAFB] border border-gray-50 py-3.5 px-6 rounded-xl text-sm font-semibold focus:bg-white focus:ring-2 focus:ring-[#E67E22]/10 focus:border-[#E67E22]/20 outline-none transition-all duration-300">
                                        </div>
                                        <div class="space-y-2">
                                            <label class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em] ml-1">EMAIL ADDRESS</label>
                                            <input type="email" placeholder="example@mail.com" class="w-full bg-[#F9FAFB] border border-gray-50 py-3.5 px-6 rounded-xl text-sm font-semibold focus:bg-white focus:ring-2 focus:ring-[#E67E22]/10 focus:border-[#E67E22]/20 outline-none transition-all duration-300">
                                        </div>
                                    </div>

                                    <div class="space-y-2">
                                        <label class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em] ml-1">SUBJECT</label>
                                        <input type="text" placeholder="What is this about?" class="w-full bg-[#F9FAFB] border border-gray-50 py-3.5 px-6 rounded-xl text-sm font-semibold focus:bg-white focus:ring-2 focus:ring-[#E67E22]/10 focus:border-[#E67E22]/20 outline-none transition-all duration-300">
                                    </div>

                                    <div class="space-y-2">
                                        <label class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em] ml-1">MESSAGE</label>
                                        <textarea rows="4" placeholder="Your message here..." class="w-full bg-[#F9FAFB] border border-gray-50 py-3.5 px-6 rounded-xl text-sm font-semibold focus:bg-white focus:ring-2 focus:ring-[#E67E22]/10 focus:border-[#E67E22]/20 outline-none transition-all duration-300 resize-none"></textarea>
                                    </div>

                                    <button class="w-full bg-[#1A1A1A] text-white p-4 rounded-xl font-bold text-[11px] tracking-[0.25em] uppercase shadow-lg shadow-black/5 flex items-center justify-center gap-3 hover:bg-[#E67E22] hover:shadow-orange-500/20 hover:scale-[1.01] active:scale-[0.99] transition-all transform duration-500 group">
                                        <svg class="h-4 w-4 transition-transform group-hover:translate-x-1 group-hover:-translate-y-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                        </svg>
                                        SEND MESSAGE
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- SMALLER & CLEANER INFO BOXES -->
                        <div class="lg:col-span-7 space-y-8 scroll-reveal" style="--reveal-delay: 400ms">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Call Us Plate -->
                                <div class="bg-white p-8 rounded-[2rem] border border-gray-100 flex items-center gap-6 hover:shadow-xl hover:shadow-blue-500/5 transition-all duration-500 group">
                                    <div class="h-12 w-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center shrink-0 shadow-sm transition-transform group-hover:rotate-6">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-black text-gray-300 uppercase tracking-widest mb-1">CALL US</p>
                                        <h4 class="text-lg font-bold text-primary-dark">+1 (555) 000-0000</h4>
                                    </div>
                                </div>

                                <!-- Email Us Plate -->
                                <div class="bg-white p-8 rounded-[2rem] border border-gray-100 flex items-center gap-6 hover:shadow-xl hover:shadow-orange-500/5 transition-all duration-500 group">
                                    <div class="h-12 w-12 bg-orange-50 text-[#E67E22] rounded-2xl flex items-center justify-center shrink-0 shadow-sm transition-transform group-hover:rotate-6">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-black text-gray-300 uppercase tracking-widest mb-1">EMAIL US</p>
                                        <h4 class="text-lg font-bold text-primary-dark">hello@bookstore.com</h4>
                                    </div>
                                </div>
                            </div>

                            <!-- Map Module Refined -->
                            <div class="relative bg-white p-2 rounded-[2.5rem] shadow-[0_20px_50px_-10px_rgba(0,0,0,0.05)] border border-gray-100/50 group overflow-hidden">
                                <div class="aspect-[16/8] w-full rounded-[2rem] overflow-hidden grayscale opacity-80 hover:grayscale-0 hover:opacity-100 transition-all duration-700">
                                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d100914.50202867086!2d-122.507640204439!3d37.75781498305786!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80859a6d00690021%3A0x4a501367f076adff!2sSan%20Francisco%2C%20CA!5e0!3m2!1sen!2sus!4v1712412345678!5m2!1sen!2sus" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                                </div>
                                <!-- Floating Address Minimized -->
                                <div class="absolute bottom-6 left-6 right-6 bg-white/95 backdrop-blur-md p-5 rounded-2xl shadow-xl flex items-center gap-4 border border-white/50">
                                    <div class="h-10 w-10 bg-[#E67E22] rounded-xl flex items-center justify-center text-white shrink-0 shadow-sm">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    </div>
                                    <div>
                                        <p class="text-[9px] font-black text-gray-300 uppercase tracking-widest">VISIT US</p>
                                        <p class="text-xs font-bold text-gray-600">123 Bibliophile Way, San Francisco, CA 94103</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Minimal Footer Stats -->
                            <div class="flex items-center gap-10 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-8 w-8 bg-orange-50 text-[#E67E22] rounded-lg flex items-center justify-center">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    </div>
                                    <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">9:00 AM - 6:00 PM</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="h-8 w-8 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" /></svg>
                                    </div>
                                    <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Worldwide 24/7 Support</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    <!-- Features Modal -->
    <div id="features-modal" class="fixed inset-0 z-[100] hidden overflow-y-auto overflow-x-hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Backdrop Overlay -->
        <div onclick="toggleModal('features-modal')" class="fixed inset-0 bg-primary-dark/80 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>

        <div class="flex items-center justify-center min-h-screen p-4">
            <!-- Modal Box -->
            <div class="relative bg-white w-full max-w-4xl rounded-[2.5rem] shadow-2xl transform transition-all overflow-hidden">
                
                <!-- Custom Close Button (Top Corner) -->
                <button onclick="toggleModal('features-modal')" class="absolute top-8 right-8 z-[110] p-2 bg-gray-100 hover:bg-red-50 text-gray-500 hover:text-red-600 rounded-xl transition-all active:scale-90 shadow-sm">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <!-- Header Content -->
                <div class="px-10 pt-10 pb-8 border-b border-gray-100">
                    <h3 class="text-4xl font-header font-bold text-black mb-2" id="modal-title">
                        Why Choose <span class="text-[#E67E22]">Books Academy</span>?
                    </h3>
                    <p class="text-gray-500 text-lg font-medium">Exceptional service tailored for your publishing success.</p>
                </div>
                
                <!-- Main Grid Content -->
                <div class="px-10 py-10 max-h-[60vh] overflow-y-auto scrollbar-thin scrollbar-thumb-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @foreach($features as $feature)
                        <div class="p-8 rounded-[2rem] bg-gray-50 border border-gray-100 hover:border-orange-200 hover:bg-white hover:shadow-xl transition-all duration-300 group">
                            <div class="flex items-start gap-6">
                                <div class="h-16 w-16 flex-shrink-0 {{ $feature->bg_color }} {{ $feature->text_color }} rounded-2xl flex items-center justify-center bg-opacity-20 border border-current/20 group-hover:scale-110 transition-transform">
                                    <div class="w-8 h-8">
                                        {!! str_replace('<svg', '<svg class="w-full h-full"', $feature->icon_svg) !!}
                                    </div>
                                </div>
                                <div class="space-y-3">
                                    <h4 class="text-xl font-extrabold text-black group-hover:text-[#E67E22] transition-colors uppercase tracking-tight">
                                        {{ $feature->title }}
                                    </h4>
                                    <p class="text-gray-600 leading-relaxed font-medium">
                                        {{ $feature->description }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Footer Bar -->
                <div class="px-10 py-8 bg-gray-50 border-t border-gray-100 text-center">
                    <p class="text-gray-500 font-bold uppercase tracking-widest text-xs opacity-60">Empowering Excellence in Publishing</p>
                </div>
            </div>
        </div>
    </div>

    @include('partials.footer')




        <!-- Back to Top -->
        <button id="back-to-top" class="fixed bottom-10 right-10 h-14 w-14 bg-black text-white rounded-full flex items-center justify-center shadow-2xl opacity-0 translate-y-10 pointer-events-none transition-all duration-500 hover:bg-[#E67E22] hover:-translate-y-2 z-[100]">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7" /></svg>
        </button>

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

            // Testimonial Slider Logic
            let currentTestimonial = 0;
            const testimonials = document.querySelectorAll('.testimonial-slide');
            const testimonialImages = document.querySelectorAll('.testimonial-img');
            const dots = document.querySelectorAll('.testimonial-dot');
            const totalTestimonials = testimonials.length;

            function showTestimonial(index) {
                testimonials.forEach((slide, i) => {
                    if (i === index) {
                        slide.classList.remove('opacity-0', 'translate-y-8', 'blur-sm', 'pointer-events-none');
                        slide.classList.add('opacity-100', 'translate-y-0');
                    } else {
                        slide.classList.add('opacity-0', 'translate-y-8', 'blur-sm', 'pointer-events-none');
                        slide.classList.remove('opacity-100', 'translate-y-0');
                    }
                });

                testimonialImages.forEach((img, i) => {
                    if (i === index) {
                        img.classList.remove('opacity-0', 'scale-110', 'blur-[10px]');
                        img.classList.add('opacity-100', 'scale-100');
                    } else {
                        img.classList.add('opacity-0', 'scale-110', 'blur-[10px]');
                        img.classList.remove('opacity-100', 'scale-100');
                    }
                });

                dots.forEach((dot, i) => {
                    if (i === index) {
                        dot.classList.add('bg-orange-500', 'w-8', 'shadow-lg', 'shadow-orange-500/30');
                        dot.classList.remove('bg-gray-200');
                    } else {
                        dot.classList.remove('bg-orange-500', 'w-8', 'shadow-lg', 'shadow-orange-500/30');
                        dot.classList.add('bg-gray-200');
                    }
                });

                currentTestimonial = index;
            }

            document.getElementById('next-testimonial')?.addEventListener('click', () => {
                showTestimonial((currentTestimonial + 1) % totalTestimonials);
            });

            document.getElementById('prev-testimonial')?.addEventListener('click', () => {
                showTestimonial((currentTestimonial - 1 + totalTestimonials) % totalTestimonials);
            });

            dots.forEach((dot, i) => {
                dot.addEventListener('click', () => showTestimonial(i));
            });

            // Auto-advance testimonials
            setInterval(() => {
                showTestimonial((currentTestimonial + 1) % totalTestimonials);
            }, 8000);

            // Modal Logic
            window.toggleModal = function(modalId) {
                const modal = document.getElementById(modalId);
                if (modal.classList.contains('hidden')) {
                    modal.classList.remove('hidden');
                    document.body.style.overflow = 'hidden';
                } else {
                    modal.classList.add('hidden');
                    document.body.style.overflow = 'auto';
                }
            };

            // Close on ESC
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    const modal = document.getElementById('features-modal');
                    if (modal && !modal.classList.contains('hidden')) {
                        toggleModal('features-modal');
                    }
                }
            });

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

            // Back to Top Button Logic
            const backToTop = document.getElementById('back-to-top');
            window.addEventListener('scroll', () => {
                if (window.pageYOffset > 500) {
                    backToTop?.classList.remove('opacity-0', 'translate-y-10', 'pointer-events-none');
                    backToTop?.classList.add('opacity-100', 'translate-y-0');
                } else {
                    backToTop?.classList.add('opacity-0', 'translate-y-10', 'pointer-events-none');
                    backToTop?.classList.remove('opacity-100', 'translate-y-0');
                }
            });
            backToTop?.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        </script>
    </body>
</html>
