<footer class="bg-white pt-20 border-t border-gray-100">
    <div class="container mx-auto px-6">
        <!-- Newsletter Section -->
        <div class="relative -mt-40 mb-20 bg-white rounded-[2.5rem] shadow-[0_40px_100px_-20px_rgba(0,0,0,0.08)] border border-gray-50 p-12 md:p-16 flex flex-col md:flex-row items-center justify-between gap-8 scroll-reveal">
            <div class="space-y-4 max-w-xl">
                <h3 class="text-4xl font-bold text-primary-dark tracking-tight">Newsletter</h3>
                <p class="text-gray-400 font-medium leading-relaxed">
                    Subscribe to get information about the latest book releases and promotions.
                </p>
            </div>
            
            <div class="w-full md:w-auto flex flex-1 max-w-lg">
                <input type="email" placeholder="Email Address" class="w-full bg-[#F8F9FA] border-none py-5 px-8 rounded-l-2xl outline-none focus:ring-2 focus:ring-[#E67E22]/10 transition-all text-sm font-semibold">
                <button class="bg-[#E67E22] text-white px-10 py-5 rounded-r-2xl font-black text-xs tracking-widest uppercase hover:bg-[#D35400] transition-all shadow-lg shadow-orange-500/20">
                    SUBSCRIBE
                </button>
            </div>
        </div>

        <!-- Main Footer Content -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-16 py-20 border-b border-gray-100">
            <!-- Quick Menu -->
            <div class="space-y-8">
                <h4 class="text-xl font-bold text-primary-dark">Quick Menu</h4>
                <ul class="flex flex-col gap-4 text-sm font-bold text-gray-400">
                    <li><a href="{{ url('/') }}" class="hover:text-[#E67E22] transition-colors">Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-[#E67E22] transition-colors">About Us</a></li>
                    <li><a href="#" class="hover:text-[#E67E22] transition-colors">Children's Book</a></li>
                    <li><a href="#" class="hover:text-[#E67E22] transition-colors">Black & White</a></li>
                    <li><a href="#" class="hover:text-[#E67E22] transition-colors">Full Color</a></li>
                    <li><a href="{{ route('marketing') }}" class="hover:text-[#E67E22] transition-colors">Marketing</a></li>
                    <li><a href="{{ route('addons') }}" class="hover:text-[#E67E22] transition-colors">Add Ons</a></li>
                    <li><a href="{{ route('bookstore') }}" class="hover:text-[#E67E22] transition-colors">Bookstore</a></li>
                    <li><a href="#" class="hover:text-[#E67E22] transition-colors">Blog</a></li>
                    <li><a href="{{ url('/') }}#contact" class="hover:text-[#E67E22] transition-colors">Contact Us</a></li>
                </ul>
            </div>

            <!-- My Account -->
            <div class="space-y-8">
                <h4 class="text-xl font-bold text-primary-dark">My Account</h4>
                <ul class="flex flex-col gap-4 text-sm font-bold text-gray-400">
                    <li><a href="#" class="hover:text-[#E67E22] transition-colors">My Account</a></li>
                    <li><a href="#" class="hover:text-[#E67E22] transition-colors">Order Tracking</a></li>
                    <li><a href="#" class="hover:text-[#E67E22] transition-colors">Checkout</a></li>
                    <li><a href="#" class="hover:text-[#E67E22] transition-colors">Cart</a></li>
                </ul>
            </div>

            <!-- Company -->
            <div class="space-y-8">
                <h4 class="text-xl font-bold text-primary-dark">Company</h4>
                <ul class="flex flex-col gap-4 text-sm font-bold text-gray-400">
                    <li><a href="#" class="hover:text-[#E67E22] transition-colors">Terms and Conditions</a></li>
                    <li><a href="#" class="hover:text-[#E67E22] transition-colors">Refund and Returns Policy</a></li>
                    <li><a href="#" class="hover:text-[#E67E22] transition-colors">Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-[#E67E22] transition-colors">FAQs</a></li>
                </ul>
            </div>

            <!-- Contact Us -->
            <div class="space-y-10">
                <h4 class="text-xl font-bold text-primary-dark">Contact Us</h4>
                <div class="space-y-6">
                    <div class="space-y-2">
                        <p class="text-[9px] font-black text-gray-300 uppercase tracking-widest">CALL US</p>
                        <p class="text-2xl font-black text-[#E67E22] leading-none">(254) 800 1189</p>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="h-10 w-10 bg-gray-50 rounded-xl flex items-center justify-center shrink-0 text-gray-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        </div>
                        <p class="text-sm font-bold text-gray-400 leading-relaxed pt-1">
                            112 SW H K Dodgen Loop, Temple,<br/>TX 76504
                        </p>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="h-10 w-10 bg-gray-50 rounded-xl flex items-center justify-center shrink-0 text-gray-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        </div>
                        <p class="text-sm font-bold text-gray-400">Support@booksacademy.org</p>
                    </div>

                    <!-- Social Icons -->
                    <div class="flex items-center gap-4 pt-4">
                        <a href="#" class="h-10 w-10 rounded-full border border-gray-100 flex items-center justify-center text-gray-400 hover:bg-[#E67E22] hover:text-white hover:border-[#E67E22] transition-all">
                            <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="h-10 w-10 rounded-full border border-gray-100 flex items-center justify-center text-gray-400 hover:bg-[#E67E22] hover:text-white hover:border-[#E67E22] transition-all">
                            <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.84 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        </a>
                        <a href="#" class="h-10 w-10 rounded-full border border-gray-100 flex items-center justify-center text-gray-400 hover:bg-[#E67E22] hover:text-white hover:border-[#E67E22] transition-all">
                            <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 4-8 4z"/></svg>
                        </a>
                        <a href="#" class="h-10 w-10 rounded-full border border-gray-100 flex items-center justify-center text-gray-400 hover:bg-[#E67E22] hover:text-white hover:border-[#E67E22] transition-all">
                            <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Copyright Bar -->
        <div class="py-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <p class="text-[11px] font-black text-gray-300 uppercase tracking-widest">
                © 2018 - 2024 | Books Academy. All Rights Reserved
            </p>
            
            <div class="flex items-center gap-8">
                <span class="text-[11px] font-black text-gray-300 uppercase tracking-widest">We accept payment</span>
                <div class="flex items-center gap-4 opacity-50 grayscale hover:grayscale-0 hover:opacity-100 transition-all duration-500">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" alt="PayPal" class="h-4">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/b/b7/MasterCard_Logo.svg" alt="MasterCard" class="h-6">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" alt="Visa" class="h-5">
                </div>
            </div>
        </div>
    </div>
</footer>
