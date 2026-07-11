{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.app')

@section('title', 'Sign In - Sash-Visualizer')

@section('content')
<div class="w-full">
    {{-- Header --}}
    <div class="mb-10">
        <h3 class="text-2xl font-black text-slate-800 tracking-tight">Sash-Visualizer</h3>
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mt-1">Cloud Ecosystem</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-6" id="loginForm">
        @csrf
        
        {{-- Email Field --}}
        <div class="space-y-2">
            <label for="email" class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Work Email</label>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-brand-500 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" stroke-width="2.5"></path>
                    </svg>
                </div>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                       class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl pl-11 pr-5 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300 @error('email') border-rose-500 bg-rose-50/50 @enderror"
                       placeholder="name@company.com">
            </div>
            @error('email')
                <p class="text-[10px] font-black text-rose-500 uppercase tracking-widest mt-1.5 ml-1 flex items-center animate-shake">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="3"></path>
                    </svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Password Field --}}
        <div class="space-y-2">
            <div class="flex items-center justify-between px-1">
                <label for="password" class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Password</label>
                <a href="#" class="text-[10px] font-black text-brand-500 hover:text-brand-600 uppercase tracking-widest transition-colors">Recover?</a>
            </div>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-brand-500 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-width="2.5"></path>
                    </svg>
                </div>
                
                {{-- Password Input Field --}}
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    required
                    class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl pl-11 pr-12 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300"
                    placeholder="••••••••">
                
                {{-- Eye Icon Toggle Button --}}
                <button 
                    type="button" 
                    id="togglePassword"
                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-brand-500 transition-colors focus:outline-none"
                    aria-label="Show password">
                    
                    {{-- Eye Open Icon (Visible when password is shown) --}}
                    <svg id="eyeOpen" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2"></path>
                        <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-width="2"></path>
                    </svg>
                    
                    {{-- Eye Closed Icon (Visible when password is hidden) --}}
                    <svg id="eyeClosed" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" stroke-width="2"></path>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Remember Me --}}
        <div class="flex items-center px-1">
            <label class="relative inline-flex items-center cursor-pointer group">
                <input type="checkbox" name="remember" class="sr-only peer">
                <div class="w-10 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-brand-500"></div>
                <span class="ml-3 text-[11px] font-black text-slate-400 uppercase tracking-widest group-hover:text-slate-600 transition-colors">Keep me signed in</span>
            </label>
        </div>

        {{-- Submit Button --}}
        <div class="pt-2">
            <button type="submit" id="submitBtn"
                    class="w-full bg-gradient-to-r from-brand-600 to-brand-500 text-white py-4 rounded-2xl font-black text-sm shadow-xl shadow-brand-500/25 hover:shadow-brand-500/40 hover:-translate-y-1 active:translate-y-0 transition-all duration-300 flex items-center justify-center space-x-2 group">
                <span id="btnText" class="flex items-center">
                    <span>LOGIN</span>
                    <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-width="3"></path>
                    </svg>
                </span>
                <span id="btnLoader" class="hidden items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>VERIFYING...</span>
                </span>
            </button>
        </div>

        {{-- Demo Credentials --}}
        <div class="mt-8 pt-8 border-t border-slate-100/50">
            <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest text-center mb-4 italic underline decoration-brand-200 underline-offset-4">Security Sandbox: Demo Credentials</p>
            <div class="space-y-2 bg-slate-50/50 rounded-2xl p-4 border border-slate-100">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-tighter">Super Admin</span>
                    <span class="text-[10px] font-mono font-bold text-brand-600">super@sash.com / password</span>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-tighter">Tenant Admin</span>
                    <span class="text-[10px] font-mono font-bold text-emerald-600">admin@demo.com / password</span>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-4px); }
        75% { transform: translateX(4px); }
    }
    .animate-shake { animation: shake 0.3s ease-in-out infinite; }
</style>

<script>
    (function() {
        // Wait for DOM to be fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            
            // ========== PASSWORD VISIBILITY TOGGLE ==========
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('togglePassword');
            const eyeOpenIcon = document.getElementById('eyeOpen');
            const eyeClosedIcon = document.getElementById('eyeClosed');
            
            if (toggleButton && passwordInput) {
                toggleButton.addEventListener('click', function() {
                    // Toggle password visibility
                    const isPasswordVisible = passwordInput.type === 'text';
                    
                    if (isPasswordVisible) {
                        // Hide password
                        passwordInput.type = 'password';
                        eyeOpenIcon.classList.add('hidden');
                        eyeClosedIcon.classList.remove('hidden');
                        toggleButton.setAttribute('aria-label', 'Show password');
                    } else {
                        // Show password
                        passwordInput.type = 'text';
                        eyeOpenIcon.classList.remove('hidden');
                        eyeClosedIcon.classList.add('hidden');
                        toggleButton.setAttribute('aria-label', 'Hide password');
                    }
                });
            }
            
            // ========== FORM SUBMIT LOADER ==========
            const loginForm = document.getElementById('loginForm');
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const btnLoader = document.getElementById('btnLoader');
            
            if (loginForm) {
                loginForm.addEventListener('submit', function(e) {
                    // Show loader, disable button
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        btnText.classList.add('hidden');
                        btnLoader.classList.remove('hidden');
                    }
                    
                    // Form will submit naturally
                    // Note: If validation fails, this will still show loader
                    // But that's fine as the page will reload with errors
                });
            }
            
            // ========== AUTO-FILL DEMO CREDENTIALS (Optional helper) ==========
            // You can remove this if not needed
            const demoAdminBtn = document.querySelector('[data-demo-admin]');
            if (demoAdminBtn) {
                demoAdminBtn.addEventListener('click', function() {
                    document.getElementById('email').value = 'admin@demo.com';
                    document.getElementById('password').value = 'password';
                });
            }
            
        });
    })();
</script>
@endsection