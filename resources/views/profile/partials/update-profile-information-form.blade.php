<section>
    <p class="text-sm text-gray-600 mb-6">
        {{ __("Mettez à jour vos informations personnelles et votre photo de profil.") }}
    </p>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <!-- Profile Image -->
        <div class="flex flex-col items-center mb-6">
            <div class="relative group">
                @if($user->profile_image)
                    <img src="{{ asset('storage/' . $user->profile_image) }}" alt="{{ $user->name }}"
                         class="w-32 h-32 rounded-full object-cover border-4 border-indigo-100 shadow-md group-hover:opacity-80 transition-all duration-300">
                @else
                    <div class="w-32 h-32 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center text-white text-4xl font-bold border-4 border-indigo-100 shadow-md">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif

                <label for="profile_image" class="absolute inset-0 flex items-center justify-center rounded-full cursor-pointer opacity-0 group-hover:opacity-100 transition-all duration-300 bg-black bg-opacity-40">
                    <div class="bg-white bg-opacity-90 rounded-full p-2 shadow-lg">
                        <i class="fas fa-camera text-indigo-600 text-xl"></i>
                    </div>
                </label>
            </div>

            <input id="profile_image" name="profile_image" type="file" class="hidden" accept="image/jpeg,image/png,image/gif" />

            <p class="mt-3 text-sm text-gray-500">
                {{ __('Cliquez sur l\'image pour la modifier') }}
            </p>
            <p class="text-xs text-gray-400">
                {{ __('Formats acceptés: JPG, PNG, GIF. Taille max: 2MB.') }}
            </p>
            <x-input-error class="mt-1" :messages="$errors->get('profile_image')" />
        </div>

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-user text-indigo-500"></i>
                </div>
                <input
                    id="name"
                    name="name"
                    type="text"
                    class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 text-gray-900 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                    value="{{ old('name', $user->name) }}"
                    required
                    autofocus
                    autocomplete="name"
                />
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-envelope text-indigo-500"></i>
                </div>
                <input
                    id="email"
                    name="email"
                    type="email"
                    class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 text-gray-900 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                    value="{{ old('email', $user->email) }}"
                    required
                    autocomplete="username"
                />
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-md">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                {{ __('Votre adresse email n\'est pas vérifiée.') }}
                                <button form="send-verification" class="font-medium text-indigo-600 hover:text-indigo-800 underline">
                                    {{ __('Cliquez ici pour renvoyer l\'email de vérification.') }}
                                </button>
                            </p>
                        </div>
                    </div>
                </div>

                @if (session('status') === 'verification-link-sent')
                    <div class="mt-3 bg-green-50 border-l-4 border-green-400 p-4 rounded-md">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-green-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-green-700">
                                    {{ __('Un nouveau lien de vérification a été envoyé à votre adresse email.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
            @endif
        </div>

        <!-- Submit Button -->
        <div class="pt-4 border-t border-gray-200">
            <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center">
                <i class="fas fa-save mr-2"></i>
                Enregistrer les modifications
            </button>

            @if (session('status') === 'profile-updated')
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
                                {{ __('Profil mis à jour avec succès.') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </form>
</section>
