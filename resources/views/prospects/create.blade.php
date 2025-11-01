@extends('layouts.app')

@section('title', 'Inscription d\'Élève')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Etudiants potentiels
                </h1>
                <p class="text-gray-600 mt-2">Vous êtes intéressé ? Remplissez le formulaire ci-dessous pour devenir l’un de
                    nos futurs étudiants.
                </p>
            </div>

        </div>

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Veuillez corriger les erreurs suivantes:</h3>
                        <ul class="mt-1 text-sm text-red-700 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        @if (session('success'))
            <div class="bg-purple-50 border-l-4 border-purple-500 p-4 mb-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-purple-800">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <div class="bg-white shadow-md rounded-lg p-6">
            <form method="POST" action="{{ route('prospects.store', $uuid) }}" class="space-y-6">
                @csrf

                <!-- Informations Personnelles -->
                <div class="md:col-span-2">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 pb-2 border-b flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-purple-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Informations Personnelles
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Télételephone -->
                    <div>
                        <label for="telephone" class="block text-sm font-medium text-gray-700 mb-1">Télételephone</label>
                        <input type="tel" id="telephone" name="telephone" value="{{ old('telephone') }}" required
                            placeholder="e.g: 0612345678"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500">
                        @error('telephone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Ville -->
                    <div>
                        <label for="ville" class="block text-sm font-medium text-gray-700 mb-1">Ville</label>
                        <select id="ville" name="ville" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500">
                            <option value="">-- Sélectionnez une ville --</option>
                            <?php echo $villes; ?>
                            @foreach ($villes as $ville)
                                <option value="{{ $ville->id }}" {{ old('ville') == $ville->id ? 'selected' : '' }}>
                                    {{ $ville->nom_ville }}
                                </option>
                            @endforeach
                        </select>
                        @error('ville')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Informations Scolaires -->
                <div class="md:col-span-2 mt-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 pb-2 border-b flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-purple-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path
                                d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                        </svg>
                        Niveau Scolaire
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Niveau Scolaire -->
                    <div class="md:col-span-2">
                        <label for="niveau_scolaire" class="block text-sm font-medium text-gray-700 mb-1">Niveau
                            Scolaire</label>
                        <select id="niveau_scolaire" name="niveau_scolaire" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500">
                            <option value="" disabled selected>Sélectionner un niveau</option>

                            <optgroup label="Primaire">
                                <option value="primary_1" {{ old('niveau_scolaire') == 'primary_1' ? 'selected' : '' }}>
                                    1ère
                                    année</option>
                                <option value="primary_2" {{ old('niveau_scolaire') == 'primary_2' ? 'selected' : '' }}>
                                    2ème
                                    année</option>
                                <option value="primary_3" {{ old('niveau_scolaire') == 'primary_3' ? 'selected' : '' }}>
                                    3ème
                                    année</option>
                                <option value="primary_4" {{ old('niveau_scolaire') == 'primary_4' ? 'selected' : '' }}>
                                    4ème
                                    année</option>
                                <option value="primary_5" {{ old('niveau_scolaire') == 'primary_5' ? 'selected' : '' }}>
                                    5ème
                                    année</option>
                                <option value="primary_6" {{ old('niveau_scolaire') == 'primary_6' ? 'selected' : '' }}>
                                    6ème
                                    année</option>
                            </optgroup>

                            <optgroup label="Collège">
                                <option value="middle_1" {{ old('niveau_scolaire') == 'middle_1' ? 'selected' : '' }}>1ère
                                    année</option>
                                <option value="middle_2" {{ old('niveau_scolaire') == 'middle_2' ? 'selected' : '' }}>2ème
                                    année</option>
                                <option value="middle_3" {{ old('niveau_scolaire') == 'middle_3' ? 'selected' : '' }}>3ème
                                    année</option>
                            </optgroup>

                            <optgroup label="Lycée">
                                <option value="high_1" {{ old('niveau_scolaire') == 'high_1' ? 'selected' : '' }}>1ère
                                    année
                                </option>
                                <option value="high_2" {{ old('niveau_scolaire') == 'high_2' ? 'selected' : '' }}>2ème
                                    année
                                </option>
                                <option value="high_3" {{ old('niveau_scolaire') == 'high_3' ? 'selected' : '' }}>
                                    Baccalauréat</option>
                            </optgroup>
                        </select>
                        @error('niveau_scolaire')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- École Précédente -->
                    <div class="md:col-span-2">
                        <label for="ancien_etablissement" class="block text-sm font-medium text-gray-700 mb-1">École
                            Précédente</label>
                        <input type="text" id="ancien_etablissement" name="ancien_etablissement"
                            value="{{ old('ancien_etablissement') }}" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500">
                        @error('ancien_etablissement')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mt-6 pt-4 border-t">
                    <a href="#"
                        class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200 transition duration-200">Annuler</a>
                    <button type="submit"
                        class="bg-purple-600 text-white px-6 py-2 rounded-md hover:bg-purple-700 transition duration-200 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
