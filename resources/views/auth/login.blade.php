@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-indigo-50 via-purple-50 to-blue-50">
    <div class="max-w-4xl w-full flex overflow-hidden rounded-2xl shadow-xl">
        <!-- Left side - Image and branding -->
        <div class="hidden md:flex md:w-1/2 bg-gradient-to-br from-indigo-600 to-purple-700 p-12 flex-col justify-between relative overflow-hidden">
            <!-- Background pattern -->
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <defs>
                        <pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse">
                            <path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.5" />
                        </pattern>
                    </defs>
                    <rect width="100" height="100" fill="url(#grid)" />
                </svg>
            </div>

            <!-- Logo and branding -->
            <div class="relative z-10">
                <div class="w-20 h-20 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center mb-8">
                    <i class="fas fa-school text-white text-3xl"></i>
                </div>
                <h1 class="text-4xl font-bold text-white mb-6">EduManage Pro</h1>
                <p class="text-indigo-100 text-lg mb-8">Plateforme de gestion scolaire complète pour les établissements modernes</p>

                <!-- Features list -->
                <ul class="space-y-3">
                    <li class="flex items-center text-indigo-100">
                        <i class="fas fa-check-circle text-indigo-200 mr-2"></i>
                        <span>Gestion des élèves et des classes</span>
                    </li>
                    <li class="flex items-center text-indigo-100">
                        <i class="fas fa-check-circle text-indigo-200 mr-2"></i>
                        <span>Suivi des paiements et facturation</span>
                    </li>
                    <li class="flex items-center text-indigo-100">
                        <i class="fas fa-check-circle text-indigo-200 mr-2"></i>
                        <span>Communication avec les parents</span>
                    </li>
                </ul>
            </div>

            <!-- Footer -->
            <div class="relative z-10 text-indigo-200 text-sm">
                &copy; 2025 EduManage Pro. Tous droits réservés.
            </div>
        </div>

        <!-- Right side - Login form -->
        <div class="w-full md:w-1/2 bg-white p-8 sm:p-12">
            <div class="max-w-md mx-auto">
                <!-- Mobile logo -->
                <div class="md:hidden text-center mb-8">
                    <div class="mx-auto w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-600 to-purple-700 flex items-center justify-center">
                        <i class="fas fa-school text-white text-xl"></i>
                    </div>
                    <h2 class="mt-4 text-2xl font-bold text-gray-900">
                        EduManage Pro
                    </h2>
                </div>

                <h2 class="text-2xl font-bold text-gray-900 mb-2">Bienvenue !</h2>
                <p class="text-gray-600 mb-8">Connectez-vous pour accéder à votre espace</p>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4 text-sm text-green-600 bg-green-50 p-3 rounded-lg" :status="session('status')" />

                <!-- Test User Credentials (Development Only) -->
                @if (app()->environment('local') || app()->environment('testing'))
                    <div class="mb-6 p-4 bg-indigo-50 rounded-lg text-sm text-gray-700 border border-indigo-100">
                        <p class="font-semibold text-indigo-700 mb-2">Identifiants de test :</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <div class="flex items-center">
                                <span class="w-3 h-3 rounded-full bg-indigo-600 mr-2"></span>
                                <span class="font-medium">SaaS Admin:</span>
                                <span class="ml-1 font-mono text-xs text-indigo-600">saas@admin.com</span>
                            </div>
                            <div class="text-right font-mono text-xs text-indigo-600">password123</div>
                        </div>
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-indigo-500"></i>
                            </div>
                            <input id="email"
                                   class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 text-gray-900 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                   type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   autofocus
                                   autocomplete="username"
                                   placeholder="votre@email.com" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-indigo-500"></i>
                            </div>
                            <input id="password"
                                   class="block w-full pl-10 pr-10 py-2.5 border border-gray-300 text-gray-900 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                   type="password"
                                   name="password"
                                   required
                                   autocomplete="current-password"
                                   placeholder="••••••••" />
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <button type="button" class="text-gray-400 hover:text-indigo-600 focus:outline-none" onclick="togglePasswordVisibility('password')">
                                    <i class="fas fa-eye-slash" id="password-eye"></i>
                                </button>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
                    </div>

                    <!-- Remember Me and Forgot Password -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember_me"
                                   type="checkbox"
                                   class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                   name="remember">
                            <label for="remember_me" class="ml-2 text-sm text-gray-600">Se souvenir de moi</label>
                        </div>

                        @if (Route::has('password.request'))
                            <a class="text-sm font-medium text-indigo-600 hover:text-indigo-800 transition-colors"
                               href="{{ route('password.request') }}">
                                Mot de passe oublié ?
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button type="submit" class="w-full py-3 px-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Se connecter
                        </button>
                    </div>

                    <!-- Register Link -->
                    <div class="text-center pt-4 mt-4 border-t border-gray-100">
                        <p class="text-sm text-gray-600">
                            Vous n'avez pas de compte ?
                            <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:text-indigo-800 transition-colors">
                                Créer un compte
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    function togglePasswordVisibility(fieldId) {
        const field = document.getElementById(fieldId);
        const eyeIcon = document.getElementById(`${fieldId}-eye`);

        if (field.type === 'password') {
            field.type = 'text';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        } else {
            field.type = 'password';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        }
    }
</script>
@endsection