<!-- Login Modal Overlay -->
<div id="login-modal" class="fixed inset-0 z-[100] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background Overlay -->
        <div id="close-login-modal-overlay" class="fixed inset-0 bg-[#000000]/60 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>

        <!-- Modal Dialog -->
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-middle bg-white rounded-[2.5rem] text-left overflow-hidden shadow-[0_40px_100px_-20px_rgba(0,0,0,0.3)] transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-50/50">
            <div class="bg-white p-8 sm:p-12 relative">
                <!-- Close Button -->
                <button id="close-login-modal" class="absolute top-8 right-8 text-gray-300 hover:text-[#E67E22] transition-colors p-2 hover:bg-orange-50 rounded-xl">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>

                <!-- Brand/Logo Area -->
                <div class="text-center space-y-4 mb-10">
                    <div class="inline-flex items-center justify-center mb-2 group hover:scale-105 transition-transform">
                        <img src="{{ asset('images/books.png.png') }}" alt="Logo" class="h-24 w-auto object-contain">
                    </div>
                    <h2 class="text-4xl font-black text-primary-dark tracking-tight leading-none" id="modal-title">Welcome Back!</h2>
                    <p class="text-gray-400 font-medium text-sm">Log in to master your intellectual potential.</p>
                </div>

                <!-- Form Area -->
                <form id="login-form" class="space-y-6" method="POST" action="{{ route('login') }}">
                    @csrf
                    <div id="login-error" class="hidden p-4 rounded-xl bg-red-50 text-red-600 text-xs font-bold border border-red-100"></div>

                    <div class="space-y-2">
                        <label class="text-[9px] font-black text-gray-400 tracking-[0.25em] uppercase ml-1">Email Address</label>
                        <div class="relative group">
                            <input type="email" name="email" required placeholder="name@company.com" class="w-full bg-[#F9FAFB] border border-gray-100 py-4 px-6 rounded-2xl text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-[#E67E22]/10 focus:border-[#E67E22]/30 outline-none transition-all duration-300 group-hover:border-gray-200">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between px-1">
                            <label class="text-[9px] font-black text-gray-400 tracking-[0.25em] uppercase">Password</label>
                            <a href="#" class="text-[9px] font-black text-[#E67E22] tracking-widest uppercase hover:underline">Forgot?</a>
                        </div>
                        <div class="relative group">
                            <input type="password" name="password" required placeholder="••••••••" class="w-full bg-[#F9FAFB] border border-gray-100 py-4 px-6 rounded-2xl text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-[#E67E22]/10 focus:border-[#E67E22]/30 outline-none transition-all duration-300 group-hover:border-gray-200">
                        </div>
                    </div>

                    <div class="flex items-center gap-3 px-1 pt-2">
                        <input type="checkbox" id="remember" name="remember" class="h-4 w-4 rounded border-gray-300 text-[#E67E22] focus:ring-[#E67E22]/20">
                        <label for="remember" class="text-xs font-bold text-gray-500 cursor-pointer">Keep me signed in</label>
                    </div>

                    <button type="submit" class="w-full bg-[#E67E22] text-white p-5 rounded-2xl font-black text-[13px] tracking-widest uppercase shadow-[0_20px_40px_-5px_rgba(230,126,34,0.35)] flex items-center justify-center gap-4 hover:bg-[#D35400] hover:scale-[1.02] active:scale-[0.98] transition-all transform group mt-8">
                        <span id="btn-text">SIGN IN</span>
                        <svg id="btn-icon" class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </form>

                <!-- Social Sign In Placeholder -->
                <div class="relative my-10 text-center">
                    <div class="absolute inset-0 flex items-center" aria-hidden="true"><div class="w-full border-t border-gray-100"></div></div>
                    <span class="relative px-4 text-[9px] font-black text-gray-300 uppercase tracking-widest bg-white">Or continue with</span>
                </div>

                

               
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('login-modal');
        const trigger = document.getElementById('login-trigger');
        const closeBtn = document.getElementById('close-login-modal');
        const overlay = document.getElementById('close-login-modal-overlay');
        const loginForm = document.getElementById('login-form');
        const errorBox = document.getElementById('login-error');

        function toggleModal(show) {
            if (show) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            } else {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

        if (trigger) trigger.addEventListener('click', (e) => { e.preventDefault(); toggleModal(true); });
        if (closeBtn) closeBtn.addEventListener('click', () => toggleModal(false));
        if (overlay) overlay.addEventListener('click', () => toggleModal(false));

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) toggleModal(false);
        });

        // AJAX Login Submission
        loginForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const btn = loginForm.querySelector('button[type="submit"]');
            const btnText = document.getElementById('btn-text');
            const originalText = btnText.innerText;
            
            errorBox.classList.add('hidden');
            btnText.innerText = 'AUTHENTICATING...';
            btn.disabled = true;

            try {
                const formData = new FormData(loginForm);
                const response = await fetch(loginForm.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    window.location.href = data.redirect;
                } else {
                    errorBox.innerText = data.message || 'Login failed. Please check your credentials.';
                    errorBox.classList.remove('hidden');
                    btnText.innerText = originalText;
                    btn.disabled = false;
                }
            } catch (error) {
                console.error('Error:', error);
                errorBox.innerText = 'An error occurred. Please try again later.';
                errorBox.classList.remove('hidden');
                btnText.innerText = originalText;
                btn.disabled = false;
            }
        });
    });
</script>
