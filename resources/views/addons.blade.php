<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Ons Services - Books Academy</title>
    <meta name="description"
        content="Enhance your publishing experience with Books Academy Add-On Services. SUPPLEMENTARY offerings designed to complement our core publishing services.">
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
                        <div class="inline-flex items-center gap-2 bg-orange-50 px-4 py-2 rounded-full">
                            <svg class="h-4 w-4 text-[#E67E22]" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span class="text-[#E67E22] font-black text-[10px] tracking-widest uppercase">Supplementary
                                Offerings</span>
                        </div>

                        <div class="space-y-4">
                            <h1 class="text-8xl font-black text-primary-dark tracking-tight leading-[0.9]">
                                Add Ons <br />
                                <span class="text-[#E67E22] italic">Services</span>
                            </h1>
                        </div>

                        <p class="text-xl text-gray-500 font-medium leading-relaxed max-w-xl">
                            Enhance your publishing experience with Books Academy Add-On Services. These supplementary
                            offerings are designed to complement our core publishing services and provide authors with
                            additional support and opportunities for success.
                        </p>

                        <div class="pt-4">
                            <button
                                class="bg-[#1A1A1A] text-white px-10 py-5 rounded-2xl font-bold text-xs tracking-widest flex items-center gap-4 hover:bg-black hover:scale-105 transition-all shadow-2xl group">
                                EXPLORE SERVICES
                                <svg class="h-5 w-5 transition-transform group-hover:translate-x-1" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="relative animate-fade-in-right">
                        <div
                            class="relative bg-white p-6 rounded-[5rem] shadow-[0_80px_150px_-30px_rgba(0,0,0,0.15)] overflow-hidden">
                            <img src="{{ asset('images/addons_hero.png') }}" alt="Writing"
                                class="w-full aspect-[4/3] object-cover rounded-[4.5rem] brightness-95">
                            <div
                                class="absolute inset-0 bg-gradient-to-tr from-orange-500/10 via-transparent to-transparent pointer-events-none">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section class="py-32 bg-[#FCFBFA] relative overflow-hidden">
            <div class="container mx-auto px-6">
                <div class="text-center space-y-6 mb-24 max-w-2xl mx-auto">
                    <h2 class="text-5xl font-black text-primary-dark uppercase">
                        Our Add Ons <span class="text-[#E67E22]">Services</span> include
                    </h2>
                    <p class="text-gray-400 font-medium leading-relaxed">
                        Discover the perfect additions to make your book truly stand out in the competitive literary
                        market.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                    @php
                        $addons = [
                            [
                                'title' => 'Illustration',
                                'desc' => 'Elevate your storytelling with our Illustration Service, which integrates distinctive artworks into your story to deepen your readers\' immersion in the narrative.',
                                'icon' => 'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z',
                                'color' => 'bg-gray-50 text-gray-700'
                            ],
                            [
                                'title' => 'Data Entry',
                                'desc' => 'Seize the opportunity to streamline your independent publishing journey with our data entry service. Let us handle the typing and conversion of your manuscript into digital format.',
                                'icon' => 'M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4',
                                'color' => 'bg-orange-100 text-orange-600'
                            ],
                            [
                                'title' => 'Pre-Assigned Control Number (PCN) Program',
                                'desc' => 'Securing a PCN for your book facilitates readers in tracing its records with literary organizations. Books Academy PCN Program ensures your work is appropriately linked.',
                                'icon' => 'M7 20l4-16m2 16l4-16M6 9h14M4 15h14',
                                'color' => 'bg-blue-50 text-blue-600'
                            ],
                            [
                                'title' => 'Copyediting',
                                'desc' => 'Our Copyediting service assists you in refining and polishing your work with professionalism, ensuring your manuscript is error-free and ready for publication.',
                                'icon' => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z',
                                'color' => 'bg-rose-50 text-rose-600'
                            ],
                            [
                                'title' => 'Indexing',
                                'desc' => 'Enable your readers to access your work effortlessly and quickly by incorporating your book into a proficient and high-quality index.',
                                'icon' => 'M4 6h16M4 12h16m-7 6h7',
                                'color' => 'bg-indigo-50 text-indigo-600'
                            ],
                            [
                                'title' => 'Extensive Editorial',
                                'desc' => 'These editing styles will surpass basic proofreading of your work and aid you in developing your story to its fullest potential.',
                                'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                                'color' => 'bg-emerald-50 text-emerald-600'
                            ]
                        ];
                    @endphp

                    @foreach($addons as $index => $item)
                        <div class="bg-white p-12 rounded-[3rem] shadow-[0_20px_50px_-15px_rgba(0,0,0,0.03)] border border-gray-50 flex flex-col space-y-8 hover:shadow-[0_40px_80px_-20px_rgba(0,0,0,0.08)] transition-all duration-500 group animate-on-scroll"
                            style="--reveal-delay: {{ ($index % 3) * 150 }}ms">
                            <div
                                class="h-14 w-14 {{ $item['color'] }} rounded-2xl flex items-center justify-center transition-all duration-500 group-hover:scale-110 group-hover:rotate-3 shadow-sm">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="{{ $item['icon'] }}" />
                                </svg>
                            </div>
                            <div class="space-y-4">
                                <h3
                                    class="text-2xl font-bold text-primary-dark group-hover:text-[#E67E22] transition-colors uppercase leading-tight">
                                    {{ $item['title'] }}</h3>
                                <p class="text-gray-400 font-medium leading-relaxed text-sm">
                                    {{ $item['desc'] }}
                                </p>
                            </div>
                            <div class="pt-4 mt-auto">
                                <button
                                    class="bg-[#1A1A1A] text-white w-full py-4 rounded-xl font-bold text-[10px] tracking-[0.2em] uppercase hover:bg-black hover:scale-[1.02] transition-all shadow-xl">
                                    GET A PRICE QUOTE
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Experts CTA Section -->
        <section class="py-20 bg-white">
            <div class="container mx-auto px-6">
                <div
                    class="bg-[#F5F6F7] rounded-3xl px-10 py-10 shadow-md flex flex-col lg:flex-row items-center justify-between gap-10">

                    <!-- LEFT CONTENT -->
                    <div class="max-w-xl">
                        <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 leading-snug">
                            Need help choosing the right add-ons?
                        </h2>

                        <p class="mt-4 text-gray-500 text-sm leading-relaxed">
                            Our experts are here to guide you through every step of your publishing journey.
                            Let's make your book a masterpiece together.
                        </p>

                        <button
                            class="mt-6 bg-[#E67E22] hover:bg-[#d96c0f] text-white px-6 py-3 rounded-xl text-sm font-semibold shadow-md transition">
                            Talk to an Expert
                        </button>
                    </div>

                    <!-- RIGHT IMAGE -->
                    <div class="relative z-10 w-full lg:w-100 shrink-0 mx-auto lg:mx-0 group overflow-visible">
                        <div class="relative bg-white p-2 rounded-[0.5rem] shadow-2xl transition-transform duration-700">
                             <img src="{{ asset('images/publishing_guide.png') }}" alt="Guide"
                                class="w-full h-auto rounded-[0.25rem] object-cover">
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
        @keyframes fade-in-left {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fade-in-right {
            from {
                opacity: 0;
                transform: translateX(30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-fade-in-left {
            animation: fade-in-left 1.2s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .animate-fade-in-right {
            animation: fade-in-right 1.2s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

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