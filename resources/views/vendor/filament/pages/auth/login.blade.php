@extends('filament-panels::layouts.base')

@php
    $heading = $heading ?? __('filament-panels::pages/auth/login.heading');
    $subheading = $subheading ?? __('filament-panels::pages/auth/login.subheading');
    $heading = is_string($heading) ? \Illuminate\Support\Str::of($heading)->markdown()->toHtmlString() : $heading;
    $subheading = is_string($subheading) ? \Illuminate\Support\Str::of($subheading)->markdown()->toHtmlString() : $subheading;
@endphp

@section('content')
    <div class="fi-simple-page flex min-h-screen flex-col items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100 px-4 py-12 sm:px-6 lg:px-8">
        <div class="w-full max-w-md">
            <div class="bg-white p-8 sm:p-10 rounded-2xl shadow-xl relative overflow-hidden">
                <!-- Background decoration -->
                <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-br from-blue-200 to-indigo-200 rounded-bl-full opacity-30 -z-10 transform translate-x-8 -translate-y-8"></div>
                <div class="absolute bottom-0 left-0 w-40 h-40 bg-gradient-to-tr from-blue-200 to-indigo-200 rounded-tr-full opacity-30 -z-10 transform -translate-x-8 translate-y-8"></div>
                
                <!-- Logo and heading -->
                <div class="flex flex-col items-center mb-8">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37 1 .608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 text-center">Panel Admin SIMNAKER</h2>
                    @if (filled($subheading))
                        <p class="text-gray-500 text-sm text-center mt-1">{{ $subheading }}</p>
                    @endif
                </div>

                <!-- Form -->
                {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE, scopes: $this->getRenderHookScopes()) }}

                {{ $this->form }}

                {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_AFTER, scopes: $this->getRenderHookScopes()) }}
                
                <!-- Back to main site -->
                <div class="mt-6 text-center text-sm">
                    <a href="{{ url('/') }}" class="font-medium text-blue-600 hover:text-blue-500 transition-colors duration-200 inline-flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="mt-6 text-center text-xs text-gray-500">
                <p>© {{ date('Y') }} SIMNAKER. All rights reserved.</p>
            </div>
        </div>
    </div>
@stop

@push('scripts')
    <script>
        // Add custom styling to form elements
        document.addEventListener('DOMContentLoaded', function() {
            // Style email input
            const emailInput = document.querySelector('input[type="email"]');
            if (emailInput) {
                emailInput.classList.add('pl-10');
                const emailContainer = emailInput.parentElement;
                emailContainer.classList.add('relative');
                
                const emailIcon = document.createElement('div');
                emailIcon.className = 'absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none';
                emailIcon.innerHTML = `
                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                    </svg>
                `;
                emailContainer.insertBefore(emailIcon, emailInput);
            }
            
            // Style password input
            const passwordInput = document.querySelector('input[type="password"]');
            if (passwordInput) {
                passwordInput.classList.add('pl-10');
                const passwordContainer = passwordInput.parentElement;
                passwordContainer.classList.add('relative');
                
                const passwordIcon = document.createElement('div');
                passwordIcon.className = 'absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none';
                passwordIcon.innerHTML = `
                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                    </svg>
                `;
                passwordContainer.insertBefore(passwordIcon, passwordInput);
            }
            
            // Style the login button
            const loginButton = document.querySelector('button[type="submit"]');
            if (loginButton) {
                loginButton.classList.add('w-full', 'justify-center', 'py-2.5', 'px-4', 'text-sm', 'font-medium', 'rounded-lg', 'transition-colors', 'duration-200');
                
                // Add icon to button
                const buttonText = loginButton.innerHTML;
                loginButton.innerHTML = `
                    <svg class="w-5 h-5 mr-2 -ml-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                    </svg>
                    ${buttonText}
                `;
            }
            
            // Add custom classes to form elements
            const form = document.querySelector('form');
            if (form) {
                form.classList.add('space-y-5');
            }
            
            const inputs = document.querySelectorAll('input');
            inputs.forEach(input => {
                if (input.type !== 'checkbox') {
                    input.classList.add('mt-1', 'block', 'w-full', 'border', 'border-gray-300', 'rounded-lg', 'shadow-sm', 'py-2', 'px-3', 'focus:outline-none', 'focus:ring-2', 'focus:ring-blue-500', 'focus:border-transparent', 'text-gray-900', 'sm:text-sm', 'transition-colors', 'duration-200');
                }
            });
            
            const labels = document.querySelectorAll('label');
            labels.forEach(label => {
                if (!label.querySelector('input[type="checkbox"]')) {
                    label.classList.add('block', 'text-sm', 'font-medium', 'text-gray-700', 'mb-1');
                }
            });
        });
    </script>
@endpush
