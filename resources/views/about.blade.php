<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us - Books Academy</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-primary-dark overscroll-none selection:bg-primary-gold/30">
    @include('partials.header')


    <main class="pt-[140px]">
        <!-- Hero Header -->
        <section class="relative h-[400px] flex items-center justify-center text-center overflow-hidden">
            <img src="{{ asset('images/about_header.png') }}" alt="Library"
                class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/60"></div>
            <div class="relative z-10 container mx-auto px-6 space-y-4">
                <h1 class="text-6xl font-black text-white uppercase tracking-tight">
                    Welcome to <span class="text-[#E67E22]">Books Academy</span>
                </h1>
                <p class="text-lg text-gray-200 max-w-2xl mx-auto font-medium">
                    We believe in the transformative power of literature. Our mission is to foster a love for reading
                    and learning, providing a platform where knowledge knows no bounds.
                </p>
            </div>
        </section>

        <!-- Story Section -->
        <section class="py-24 bg-white overflow-hidden">
            <div class="container mx-auto px-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                    <div class="space-y-8 animate-fade-in-left">
                        <h2 class="text-4xl font-black text-primary-dark tracking-tight leading-none uppercase">
                            Our Story <span class="text-[#E67E22]">&</span> Vision
                        </h2>
                        <div class="space-y-6 text-gray-500 font-medium leading-relaxed">
                            <p>
                                Founded with a passion for education and a commitment to excellence, Books Academy
                                strives to be a beacon of enlightenment in the realm of literature. We offer a diverse
                                selection of books across various genres, catering to readers of all ages and interests.
                            </p>
                            <p>
                                Our team is comprised of dedicated individuals who share a common goal: to inspire minds
                                and ignite imaginations through the written word. With a focus on quality, relevance,
                                and accessibility, we curate our collection to ensure that every book we offer enriches
                                the lives of our readers.
                            </p>
                            <p>
                                In addition to our extensive book selection, Books Academy also provides comprehensive
                                marketing and publishing services. Whether you're an aspiring author seeking guidance on
                                your publishing journey or an established writer looking to expand your reach, our team
                                is here to support you every step of the way.
                            </p>
                        </div>
                    </div>
                    <div class="relative animate-fade-in-right">
                        <div class="relative rounded-[3rem] overflow-hidden shadow-2xl">
                            <img src="{{ asset('images/about_story.png') }}" alt="Library"
                                class="w-full aspect-square object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                            <!-- Badge -->
                            <div class="absolute -left-4 bottom-10 bg-[#E67E22] p-6 rounded-2xl shadow-xl text-white">
                                <p class="text-3xl font-black">10+</p>
                                <p class="text-[10px] font-bold uppercase tracking-widest leading-tight">Years
                                    of<br />Excellence</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Feature Cards -->
        <section class="py-20 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Card 1 -->
                    <div class="bg-white p-10 rounded-[2rem] shadow-sm hover:shadow-xl transition-all group">
                        <div
                            class="h-12 w-12 bg-orange-50 text-[#E67E22] rounded-xl flex items-center justify-center mb-6 group-hover:bg-[#E67E22] group-hover:text-white transition-colors">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <h3
                            class="text-xl font-black text-primary-dark mb-4 group-hover:text-[#E67E22] transition-colors">
                            Quality Literature</h3>
                        <p class="text-sm text-gray-400 font-medium leading-relaxed">
                            We curate our collection to ensure every book enriches the lives of our readers.
                        </p>
                    </div>
                    <!-- Card 2 -->
                    <div class="bg-white p-10 rounded-[2rem] shadow-sm hover:shadow-xl transition-all group">
                        <div
                            class="h-12 w-12 bg-orange-50 text-[#E67E22] rounded-xl flex items-center justify-center mb-6 group-hover:bg-[#E67E22] group-hover:text-white transition-colors">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3
                            class="text-xl font-black text-primary-dark mb-4 group-hover:text-[#E67E22] transition-colors">
                            Community Focused</h3>
                        <p class="text-sm text-gray-400 font-medium leading-relaxed">
                            Fostering a love for reading and learning within a growing global community.
                        </p>
                    </div>
                    <!-- Card 3 -->
                    <div class="bg-white p-10 rounded-[2rem] shadow-sm hover:shadow-xl transition-all group">
                        <div
                            class="h-12 w-12 bg-orange-50 text-[#E67E22] rounded-xl flex items-center justify-center mb-6 group-hover:bg-[#E67E22] group-hover:text-white transition-colors">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                            </svg>
                        </div>
                        <h3
                            class="text-xl font-black text-primary-dark mb-4 group-hover:text-[#E67E22] transition-colors">
                            Our Mission</h3>
                        <p class="text-sm text-gray-400 font-medium leading-relaxed">
                            Providing a platform where knowledge knows no bounds for readers of all ages.
                        </p>
                    </div>
                    <!-- Card 4 -->
                    <div class="bg-white p-10 rounded-[2rem] shadow-sm hover:shadow-xl transition-all group">
                        <div
                            class="h-12 w-12 bg-orange-50 text-[#E67E22] rounded-xl flex items-center justify-center mb-6 group-hover:bg-[#E67E22] group-hover:text-white transition-colors">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3
                            class="text-xl font-black text-primary-dark mb-4 group-hover:text-[#E67E22] transition-colors">
                            Excellence</h3>
                        <p class="text-sm text-gray-400 font-medium leading-relaxed">
                            Striving to be a beacon of enlightenment with a commitment to excellence.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-white">
            <div class="container mx-auto px-6">
                <div
                    class="bg-[#E67E22] rounded-[3rem] p-16 text-center text-white space-y-8 shadow-2xl relative overflow-hidden group">
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity">
                    </div>
                    <h2 class="text-5xl font-black uppercase tracking-tight">Ready to start your literary journey?</h2>
                    <p class="text-lg opacity-90 max-w-2xl mx-auto font-medium">
                        Whether you're a seasoned bibliophile or just beginning your literary journey, Books Academy
                        welcomes you to explore, discover and experience the wonders of the written word.
                    </p>
                    <button
                        class="bg-white text-[#E67E22] px-12 py-5 rounded-2xl font-black text-sm uppercase tracking-[0.2em] hover:scale-105 transition-all shadow-xl">
                        Join Us Today
                    </button>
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
            animation: fade-in-left 1s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .animate-fade-in-right {
            animation: fade-in-right 1s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
    </style>
</body>

</html>