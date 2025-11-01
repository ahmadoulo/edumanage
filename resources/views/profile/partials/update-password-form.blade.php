<section>
    <p class="text-sm text-gray-600 mb-6">
        {{ __("Assurez-vous d'utiliser un mot de passe long et complexe pour sécuriser votre compte.") }}
    </p>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <!-- Current Password -->
        <div>
            <label for="update_password_current_password" class="block text-sm font-medium text-gray-700 mb-1">Mot de passe actuel</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-indigo-500"></i>
                </div>
                <input
                    id="update_password_current_password"
                    name="current_password"
                    type="password"
                    class="block w-full pl-10 pr-10 py-2.5 border border-gray-300 text-gray-900 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                    autocomplete="current-password"
                />
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                    <button type="button" class="text-gray-400 hover:text-indigo-600 focus:outline-none" onclick="togglePasswordVisibility('update_password_current_password')">
                        <i class="fas fa-eye-slash" id="update_password_current_password-eye"></i>
                    </button>
                </div>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <!-- New Password -->
        <div>
            <label for="update_password_password" class="block text-sm font-medium text-gray-700 mb-1">Nouveau mot de passe</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-key text-indigo-500"></i>
                </div>
                <input
                    id="update_password_password"
                    name="password"
                    type="password"
                    class="block w-full pl-10 pr-10 py-2.5 border border-gray-300 text-gray-900 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                    autocomplete="new-password"
                />
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                    <button type="button" class="text-gray-400 hover:text-indigo-600 focus:outline-none" onclick="togglePasswordVisibility('update_password_password')">
                        <i class="fas fa-eye-slash" id="update_password_password-eye"></i>
                    </button>
                </div>
            </div>
            <div class="mt-1 text-xs text-gray-500 flex items-center">
                <i class="fas fa-info-circle mr-1 text-indigo-500"></i>
                <p>Doit contenir au moins 8 caractères</p>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="update_password_password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirmer le mot de passe</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-check-circle text-indigo-500"></i>
                </div>
                <input
                    id="update_password_password_confirmation"
                    name="password_confirmation"
                    type="password"
                    class="block w-full pl-10 pr-10 py-2.5 border border-gray-300 text-gray-900 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                    autocomplete="new-password"
                />
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                    <button type="button" class="text-gray-400 hover:text-indigo-600 focus:outline-none" onclick="togglePasswordVisibility('update_password_password_confirmation')">
                        <i class="fas fa-eye-slash" id="update_password_password_confirmation-eye"></i>
                    </button>
                </div>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Submit Button -->
        <div class="pt-4 border-t border-gray-200">
            <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center">
                <i class="fas fa-save mr-2"></i>
                Mettre à jour le mot de passe
            </button>

            @if (session('status') === 'password-updated')
                <div class="mt-3 bg-green-50 border-l-4 border-green-400 p-4 rounded-md"
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle text-green-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-green-700">
                                {{ __('Mot de passe mis à jour avec succès.') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </form>
</section>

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
