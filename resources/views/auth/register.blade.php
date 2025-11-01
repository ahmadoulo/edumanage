@extends('layouts.app')

@section('title', 'Inscription')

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
                    <i class="fas fa-user-plus text-white text-3xl"></i>
                </div>
                <h1 class="text-4xl font-bold text-white mb-6">Rejoignez-nous</h1>
                <p class="text-indigo-100 text-lg mb-8">Créez votre compte pour accéder à toutes les fonctionnalités de notre plateforme</p>

                <!-- Benefits list -->
                <ul class="space-y-3">
                    <li class="flex items-center text-indigo-100">
                        <i class="fas fa-check-circle text-indigo-200 mr-2"></i>
                        <span>Accès à toutes les fonctionnalités</span>
                    </li>
                    <li class="flex items-center text-indigo-100">
                        <i class="fas fa-check-circle text-indigo-200 mr-2"></i>
                        <span>Support technique prioritaire</span>
                    </li>
                    <li class="flex items-center text-indigo-100">
                        <i class="fas fa-check-circle text-indigo-200 mr-2"></i>
                        <span>Mises à jour régulières</span>
                    </li>
                </ul>
            </div>

            <!-- Footer -->
            <div class="relative z-10 text-indigo-200 text-sm">
                &copy; 2025 EduManage Pro. Tous droits réservés.
            </div>
        </div>

        <!-- Right side - Registration form -->
        <div class="w-full md:w-1/2 bg-white p-8 sm:p-12 overflow-y-auto max-h-screen">
            <div class="max-w-md mx-auto">
                <!-- Mobile logo -->
                <div class="md:hidden text-center mb-8">
                    <div class="mx-auto w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-600 to-purple-700 flex items-center justify-center">
                        <i class="fas fa-user-plus text-white text-xl"></i>
                    </div>
                    <h2 class="mt-4 text-2xl font-bold text-gray-900">
                        Créer un compte
                    </h2>
                </div>

                <h2 class="text-2xl font-bold text-gray-900 mb-2">Créer un compte</h2>
                <p class="text-gray-600 mb-8">Rejoignez EduManage Pro dès aujourd'hui</p>

                <form method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-indigo-500"></i>
                            </div>
                            <input
                                id="name"
                                class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 text-gray-900 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name"
                                placeholder="John Doe"
                            />
                        </div>
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm text-red-600" />
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-indigo-500"></i>
                            </div>
                            <input
                                id="email"
                                class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 text-gray-900 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="username"
                                placeholder="votre@email.com"
                            />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
                    </div>

                    <!-- Role Selection -->
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Rôle</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user-tag text-indigo-500"></i>
                            </div>
                            <select
                                id="role"
                                name="role"
                                class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 text-gray-900 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                required
                                onchange="updatePasswordHint()"
                            >
                                <option value="" disabled selected>Sélectionnez votre rôle</option>
                                <option value="admin">Administrateur</option>
                                <option value="teacher">Enseignant</option>
                                <option value="accountant">Comptable</option>
                                <option value="student">Étudiant</option>
                                <option value="conducteur">Conducteur</option>
                            </select>
                        </div>
                        <x-input-error :messages="$errors->get('role')" class="mt-2 text-sm text-red-600" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-indigo-500"></i>
                            </div>
                            <input
                                id="password"
                                class="block w-full pl-10 pr-10 py-2.5 border border-gray-300 text-gray-900 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                type="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="••••••••"
                            />
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <button type="button" class="text-gray-400 hover:text-indigo-600 focus:outline-none" onclick="togglePasswordVisibility('password')">
                                    <i class="fas fa-eye-slash" id="password-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mt-1 text-xs text-gray-500 flex items-center">
                            <i class="fas fa-info-circle mr-1 text-indigo-500"></i>
                            <p id="password-hint">Doit contenir au moins 8 caractères</p>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirmer le mot de passe</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-indigo-500"></i>
                            </div>
                            <input
                                id="password_confirmation"
                                class="block w-full pl-10 pr-10 py-2.5 border border-gray-300 text-gray-900 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                type="password"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="••••••••"
                            />
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <button type="button" class="text-gray-400 hover:text-indigo-600 focus:outline-none" onclick="togglePasswordVisibility('password_confirmation')">
                                    <i class="fas fa-eye-slash" id="password_confirmation-eye"></i>
                                </button>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-red-600" />
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="flex items-start mt-6 bg-indigo-50 p-4 rounded-lg border border-indigo-100">
                        <div class="flex items-center h-5">
                            <input id="terms" name="terms" type="checkbox" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded" required>
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="terms" class="font-medium text-gray-700">J'accepte les <a href="#" class="text-indigo-600 hover:text-indigo-800">Conditions d'utilisation</a> et la <a href="#" class="text-indigo-600 hover:text-indigo-800">Politique de confidentialité</a></label>
                        </div>
                    </div>

                    <div class="flex flex-col space-y-4">
                        <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center">
                            <i class="fas fa-user-plus mr-2"></i>
                            Créer mon compte
                        </button>

                        <div class="text-center pt-4 border-t border-gray-100">
                            <p class="text-sm text-gray-600">
                                Vous avez déjà un compte ?
                                <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-800 transition-colors">
                                    Se connecter
                                </a>
                            </p>
                        </div>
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

    function updatePasswordHint() {
        const role = document.getElementById('role').value;
        const hint = document.getElementById('password-hint');

        if (role === 'admin') {
            hint.textContent = 'Doit contenir au moins 8 caractères et "#Admin_Adlab"';
            hint.parentElement.classList.add('text-indigo-600');
            hint.parentElement.classList.remove('text-gray-500');
        } else if (role === 'accountant') {
            hint.textContent = 'Doit contenir au moins 8 caractères et "#account"';
            hint.parentElement.classList.add('text-indigo-600');
            hint.parentElement.classList.remove('text-gray-500');
        } else if (role === 'teacher') {
            hint.textContent = 'Doit contenir au moins 8 caractères et "#teacher"';
            hint.parentElement.classList.add('text-indigo-600');
            hint.parentElement.classList.remove('text-gray-500');
        } else {
            hint.textContent = 'Doit contenir au moins 8 caractères';
            hint.parentElement.classList.add('text-gray-500');
            hint.parentElement.classList.remove('text-indigo-600');
        }
    }
</script>
@endsection