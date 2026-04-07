<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Marketing Services - Books Academy</title>
        <meta name="description" content="Explore our comprehensive marketing services designed to help authors reach their target audience and maximize the success of their books.">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-primary-dark overscroll-none selection:bg-primary-gold/30">
    @include('partials.header')


        <main class="pt-[140px]">
            <!-- Hero Section -->
            <section class="py-24 bg-white relative overflow-hidden">
                <div class="container mx-auto px-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                        <div class="space-y-10 animate-fade-in-left">
                            <div class="flex items-center gap-3">
                                <span class="w-12 h-[2px] bg-[#E67E22]"></span>
                                <span class="text-[#E67E22] font-black text-xs tracking-[0.3em] uppercase">Our Services</span>
                            </div>

                            <div class="space-y-4">
                                <h1 class="text-7xl font-black text-primary-dark tracking-tight leading-[1.1]">
                                    Marketing <br/>
                                    <span class="text-[#E67E22]">SERVICES</span>
                                </h1>
                            </div>

                            <p class="text-lg text-gray-500 font-medium leading-relaxed max-w-xl">
                                At Books Academy, we understand that marketing plays a crucial role in helping authors reach their target audience and maximize the success of their books. Our Marketing Services are designed to provide authors with the tools, strategies and support they need.
                            </p>

                            <div class="pt-4">
                                <button class="bg-[#1A1A1A] text-white px-10 py-5 rounded-2xl font-bold text-sm tracking-widest flex items-center gap-4 hover:bg-black hover:scale-105 transition-all shadow-2xl group">
                                    GET A PRICE QUOTE
                                    <svg class="h-5 w-5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                </button>
                            </div>
                        </div>

                        <div class="relative animate-fade-in-right">
                            <div class="relative bg-white p-6 rounded-[4rem] shadow-[0_80px_150px_-30px_rgba(0,0,0,0.15)] overflow-hidden">
                                <img src="{{ asset('images/marketing_hero.png') }}" alt="Marketing Analytics" class="w-full aspect-[4/3] object-cover rounded-[3.5rem] brightness-95">
                                <div class="absolute inset-0 bg-gradient-to-tr from-orange-500/10 via-transparent to-transparent pointer-events-none"></div>
                            </div>
                            
                            <!-- Floating Card -->
                            <div class="absolute -left-10 -bottom-10 bg-white p-8 rounded-[2.5rem] shadow-2xl max-w-xs space-y-4 animate-float-slow border border-gray-50">
                                <div class="flex items-center gap-4">
                                    <div class="h-12 w-12 bg-orange-50 text-[#E67E22] rounded-xl flex items-center justify-center">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                                    </div>
                                    <p class="font-bold text-primary-dark">Strategic Growth</p>
                                </div>
                                <p class="text-xs text-gray-400 font-medium">Maximize your book's potential with data-driven marketing strategies.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Services Section -->
            <section class="py-32 bg-[#FCFBFA] relative overflow-hidden">
                <div class="container mx-auto px-6">
                    <div class="text-center space-y-4 mb-24">
                        <h2 class="text-5xl font-black text-primary-dark">
                            Our Marketing <span class="text-[#E67E22]">Services</span> include
                        </h2>
                        <div class="w-24 h-1.5 bg-[#E67E22] mx-auto rounded-full"></div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                        @php
                            $marketingServices = [
                                [
                                    'title' => 'Web Design',
                                    'desc' => 'Having your own website makes it possible. With your own website, reaching out to your readers and vice versa becomes easier.',
                                    'icon' => 'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9'
                                ],
                                [
                                    'title' => 'Web TV Interview',
                                    'desc' => 'Showcase Your Work on the Digital Stage! After completing your book, it\'s time to spread the word. Harness the power of the Internet.',
                                    'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'
                                ],
                                [
                                    'title' => 'Book Exhibit',
                                    'desc' => 'Enhance Your Marketing Strategies! A great way to begin is by finding and joining networks and connecting with individuals.',
                                    'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'
                                ],
                                [
                                    'title' => 'Radio Interview',
                                    'desc' => 'Seize the Opportunity to be Interviewed by a Seasoned Broadcaster. Ric Bratton, with vast experience in both radio and television.',
                                    'icon' => 'M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z'
                                ],
                                [
                                    'title' => 'Bookmarks Magazine',
                                    'desc' => 'Reach thousands of readers and book lovers by choosing our Bookmarks Magazine service. Targeted exposure is an absolute way.',
                                    'icon' => 'M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z'
                                ],
                                [
                                    'title' => 'Book-to-Screen',
                                    'desc' => 'Have you ever considered elevating your book to the level of fame that movie producers bring to select individuals?',
                                    'icon' => 'M7 4V20M17 4V20M3 8H7M17 8H21M3 12H21M3 16H7M17 16H21M4 20H20C20.5523 20 21 19.5523 21 19V5C21 4.44772 20.5523 4 20 4H4C3.44772 4 3 4.44772 3 5V19C3 19.5523 3.44772 20 4 20Z'
                                ],
                                [
                                    'title' => 'Retailer Preview Program',
                                    'desc' => 'Now you can have your book previewed on your favorite online booksellers, driving more book sales and attracting more book buyers.',
                                    'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'
                                ],
                                [
                                    'title' => 'Author Video Interview',
                                    'desc' => 'The Spotlight\'s on YOU! Reach your readers further by engaging with them in the most genuine and personal way. A video interview.',
                                    'icon' => 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z'
                                ],
                                [
                                    'title' => 'International Book Rights',
                                    'desc' => 'Transform your book into a global phenomenon! We\'ll assist you in selling your book rights to foreign publishers.',
                                    'icon' => 'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9'
                                ],
                                [
                                    'title' => 'Flip-A-Page Widget',
                                    'desc' => 'Books Academy Flip-A-Widget offers you the opportunity to create a realistic page-flipping animation of an excerpt from your story.',
                                    'icon' => 'M4 5a1 1 0 011-1h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm3 3h10v10H7V8z'
                                ],
                                [
                                    'title' => 'Big Screen Advertising',
                                    'desc' => 'This type of advertising guarantees full audience reception because there are no distractions in the cinema setting.',
                                    'icon' => 'M7 4h10l2 2v12l-2 2H7l-2-2V6l2-2z M9 9h6v6H9z'
                                ],
                                [
                                    'title' => 'TV Advertising',
                                    'desc' => 'The Books Academy TV Ad Teaser will help you build and skyrocket your brand to fame. Promote your book on a massive scale.',
                                    'icon' => 'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9'
                                ],
                                [
                                    'title' => 'New York Times Media Blast',
                                    'desc' => 'Feature your book in a single-slot advertisement in the publication, along with a one-page press release distributed to 1000 media outlets.',
                                    'icon' => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2z M7 8h5M7 12h10M7 16h10'
                                ],
                                [
                                    'title' => 'LA Times Media Blast',
                                    'desc' => 'Showcase your book with a half-page advertisement in the Los Angeles Times Sunday Art & Book Section, as well as a full-page ad in the Uncaged eMagazine.',
                                    'icon' => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2z M7 8h5M7 12h10M7 16h10'
                                ],
                                [
                                    'title' => 'Integrated Book Trade',
                                    'desc' => 'Showcase and sell your book at four international Book Fairs. These major events will introduce your book to a larger market.',
                                    'icon' => 'M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z'
                                ]
                            ];
                        @endphp

                        @foreach($marketingServices as $index => $service)
                            <div class="bg-white p-10 rounded-[2.5rem] shadow-[0_15px_40px_-10px_rgba(0,0,0,0.05)] border border-gray-50 flex flex-col items-center text-center space-y-6 hover:shadow-[0_30px_70px_-15px_rgba(0,0,0,0.1)] transition-all duration-500 group animate-on-scroll" style="--reveal-delay: {{ ($index % 3) * 150 }}ms">
                                <div class="h-16 w-16 bg-orange-50 text-[#E67E22] rounded-2xl flex items-center justify-center transition-all duration-500 group-hover:bg-[#E67E22] group-hover:text-white group-hover:-translate-y-2 group-hover:rotate-6">
                                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $service['icon'] }}" />
                                    </svg>
                                </div>
                                <div class="space-y-4">
                                    <h3 class="text-2xl font-bold text-primary-dark group-hover:text-[#E67E22] transition-colors uppercase">{{ $service['title'] }}</h3>
                                    <p class="text-sm text-gray-500 font-medium leading-relaxed">
                                        {{ $service['desc'] }}
                                    </p>
                                </div>
                                <div class="pt-2 mt-auto">
                                    <a href="#" class="text-[#E67E22] font-black text-xs tracking-widest border-b-2 border-transparent hover:border-[#E67E22] transition-all py-1 uppercase">
                                        GET A PRICE QUOTE
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- Guide CTA Section -->
            <section class="py-20 bg-white">
                <div class="container mx-auto px-6 max-w-9xl">
                    <div class="bg-[#1A1A1A] rounded-[3rem] p-10 lg:p-16 shadow-2xl relative overflow-hidden flex flex-col lg:flex-row items-center gap-12 border border-white/5 text-center lg:text-left">
                        
                        <!-- Sophisticated Background Accents -->
                        <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-[#E67E22] opacity-[0.08] rounded-full blur-[100px] -mr-48 -mt-48 animate-pulse"></div>
                        <div class="absolute bottom-0 left-0 w-[300px] h-[300px] bg-white opacity-[0.03] rounded-full blur-[80px] -ml-20 -mb-20"></div>
                        <div class="absolute inset-0 opacity-[0.02] pointer-events-none" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 30px 30px;"></div>

                        <div class="flex-1 space-y-8 relative z-10">
                            <!-- Free Badge -->
                            <div class="inline-flex items-center gap-2 bg-white/5 border border-white/10 px-4 py-2 rounded-full backdrop-blur-sm mx-auto lg:mx-0">
                                <span class="h-2 w-2 bg-[#E67E22] rounded-full animate-ping"></span>
                                <span class="text-[10px] font-black tracking-[0.2em] text-[#E67E22] uppercase">Free Access</span>
                            </div>

                            <div class="space-y-4">
                                <h2 class="text-4xl lg:text-5xl font-black text-white leading-[1.1] tracking-tight uppercase">
                                    Master Your <br/>
                                    <span class="text-[#E67E22] italic">Publishing</span> Journey
                                </h2>
                                <p class="text-base text-gray-400 font-medium leading-relaxed max-w-md mx-auto lg:mx-0">
                                    Get our comprehensive guide today and unlock expert strategies for author success.
                                </p>
                            </div>

                            <!-- Value Props for Convenience -->
                            <div class="grid grid-cols-1 sm:grid-cols-1 md:grid-cols-2 gap-4 max-w-lg mx-auto lg:mx-0">
                                <div class="flex items-center justify-center lg:justify-start gap-3 text-xs font-bold text-gray-300 uppercase tracking-widest">
                                    <svg class="h-5 w-5 text-[#E67E22]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    Marketing Strategies
                                </div>
                                <div class="flex items-center justify-center lg:justify-start gap-3 text-xs font-bold text-gray-300 uppercase tracking-widest">
                                    <svg class="h-5 w-5 text-[#E67E22]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    Editing Checklist
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 lg:gap-6 pt-2">
                                <div class="flex flex-col gap-3">
                                    <button class="bg-[#E67E22] text-white px-10 py-4 rounded-xl font-black text-xs tracking-widest hover:bg-[#D35400] hover:scale-105 transition-all shadow-xl shadow-orange-500/20 flex items-center gap-3 uppercase group">
                                        Download Guide
                                        <svg class="h-4 w-4 transition-transform group-hover:translate-y-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    </button>
                                    <span class="text-[9px] text-gray-500 font-bold tracking-[0.2em] uppercase">Instant PDF Delivery</span>
                                </div>
                                
                                <button class="bg-white/5 border border-white/10 text-white px-10 py-4 rounded-xl font-black text-xs tracking-widest hover:bg-white/10 hover:scale-105 transition-all flex items-center gap-3 uppercase group">
                                    Live Support
                                    <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Image Container (Size strictly preserved as per lg:w-100) -->
                        <div class="relative z-10 w-full lg:w-100 shrink-0 mx-auto lg:mx-0 group overflow-visible">
                            <div class="relative bg-white p-2 rounded-[0.5rem] shadow-2xl transition-transform duration-700">
                                <img src="{{ asset('images/publishing_guide.png') }}" alt="Guide" class="w-full h-auto rounded-[0.25rem] object-cover">
                                <div id="verfication-tag" class="hidden">v3</div>
                                <div class="absolute inset-0 bg-gradient-to-t from-black/5 via-transparent to-transparent pointer-events-none"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
        @include('partials.footer')


        <style>
            @keyframes fade-in-left { from { opacity: 0; transform: translateX(-30px); } to { opacity: 1; transform: translateX(0); } }
            @keyframes fade-in-right { from { opacity: 0; transform: translateX(30px); } to { opacity: 1; transform: translateX(0); } }
            .animate-fade-in-left { animation: fade-in-left 1.2s cubic-bezier(0.16, 1, 0.3, 1) both; }
            .animate-fade-in-right { animation: fade-in-right 1.2s cubic-bezier(0.16, 1, 0.3, 1) both; }
            
            @keyframes float {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-15px); }
            }
            .animate-float-slow { animation: float 6s ease-in-out infinite; }

            .animate-on-scroll {
                opacity: 0;
                transform: translateY(30px);
                transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
                transition-delay: var(--reveal-delay, 0ms);
            }
            .animate-on-scroll.active {
                opacity: 1;
                transform: translateY(0);
            }
        </style>

        <script>
            const observerOptions = { threshold: 0.1 };
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.animate-on-scroll').forEach(el => observer.observe(el));
        </script>
    </body>
</html>
