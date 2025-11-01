@extends('layouts.app')

@section('title', 'Modifier l\'Année Scolaire')

@section('content')
<div class="min-h-screen bg-gray-100 pt-16 md:pt-20 md:ml-64 px-4 sm:px-6 lg:px-8">
    <div class="container mx-auto px-4 py-6 max-w-4xl">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Modifier l'Année Scolaire</h1>
                <p class="text-gray-600 mt-2">Modifiez les informations de l'année scolaire {{ $schoolYear->name }}</p>
            </div>
            <a href="{{ route('school_years.index') }}" class="flex items-center bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Retour
            </a>
        </div>

        @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6" role="alert">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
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

        <div class="bg-white shadow-md rounded-lg p-6">
            <form action="{{ route('school_years.update', $schoolYear) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom de l'année scolaire <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" value="{{ old('name', $schoolYear->name) }}" placeholder="ex: 2023-2024" required>
                        <p class="mt-1 text-xs text-gray-500">Format recommandé: AAAA-AAAA (ex: 2023-2024)</p>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="is_active" class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                        <div class="mt-1 flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" value="1" {{ old('is_active', $schoolYear->is_active) ? 'checked' : '' }}>
                            <label for="is_active" class="ml-2 block text-sm text-gray-700">Définir comme année scolaire active</label>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Si activée, cette année scolaire sera utilisée par défaut pour toutes les nouvelles données.</p>
                    </div>

                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Date de début <span class="text-red-500">*</span></label>
                        <input type="date" name="start_date" id="start_date" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" value="{{ old('start_date', $schoolYear->start_date->format('Y-m-d')) }}" required>
                        @error('start_date')
                            <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">Date de fin <span class="text-red-500">*</span></label>
                        <input type="date" name="end_date" id="end_date" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" value="{{ old('end_date', $schoolYear->end_date->format('Y-m-d')) }}" required>
                        @error('end_date')
                            <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" id="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('description', $schoolYear->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mt-6 pt-4 border-t">
                    <a href="{{ route('school_years.index') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200 transition duration-200">Annuler</a>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition duration-200 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                        </svg>
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Actions supplémentaires</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @if(!$schoolYear->is_active)
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <h3 class="text-lg font-semibold text-green-800 mb-2">Activer l'année scolaire</h3>
                        <p class="text-green-700 mb-4">Définir cette année comme l'année scolaire active. Cela désactivera toute autre année active.</p>
                        <form action="{{ route('school_years.activate', $schoolYear) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition duration-200">
                                Activer
                            </button>
                        </form>
                    </div>
                @endif

                @if(!$schoolYear->is_archived)
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Archiver l'année scolaire</h3>
                        <p class="text-gray-700 mb-4">Archiver cette année scolaire. Une année archivée ne peut plus être modifiée mais reste accessible en lecture seule.</p>
                        <form action="{{ route('school_years.archive', $schoolYear) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200">
                                Archiver
                            </button>
                        </form>
                    </div>
                @endif

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-blue-800 mb-2">Cloner l'année scolaire</h3>
                    <p class="text-blue-700 mb-4">Créer une nouvelle année scolaire basée sur celle-ci. Vous pourrez choisir quels éléments cloner.</p>
                    <button type="button" id="openCloneModal" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                        Cloner
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de clonage -->
<div id="cloneModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Cloner l'année scolaire</h3>
            <div class="mt-2 px-7 py-3">
                <form id="cloneForm" action="{{ route('school_years.clone', $schoolYear) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="new_name" class="block text-sm font-medium text-gray-700 mb-1 text-left">Nom de la nouvelle année</label>
                        <input type="text" name="new_name" id="new_name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="ex: 2024-2025">
                    </div>
                    <div class="mb-4">
                        <label for="new_start_date" class="block text-sm font-medium text-gray-700 mb-1 text-left">Date de début</label>
                        <input type="date" name="new_start_date" id="new_start_date" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div class="mb-4">
                        <label for="new_end_date" class="block text-sm font-medium text-gray-700 mb-1 text-left">Date de fin</label>
                        <input type="date" name="new_end_date" id="new_end_date" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div class="mb-4 text-left">
                        <div class="flex items-center">
                            <input type="checkbox" name="clone_classes" id="clone_classes" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <label for="clone_classes" class="ml-2 block text-sm text-gray-700">Cloner les classes</label>
                        </div>
                    </div>
                    <div class="mb-4 text-left">
                        <div class="flex items-center">
                            <input type="checkbox" name="clone_subjects" id="clone_subjects" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <label for="clone_subjects" class="ml-2 block text-sm text-gray-700">Cloner les matières</label>
                        </div>
                    </div>
                    <div class="flex justify-end mt-4">
                        <button type="button" id="closeModal" class="bg-gray-200 px-4 py-2 rounded-md text-gray-700 mr-2">Annuler</button>
                        <button type="submit" class="bg-indigo-600 px-4 py-2 rounded-md text-white">Cloner</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const openCloneModal = document.getElementById('openCloneModal');
        const cloneModal = document.getElementById('cloneModal');
        const closeModal = document.getElementById('closeModal');
        
        openCloneModal.addEventListener('click', function() {
            // Suggest next year name
            const currentName = '{{ $schoolYear->name }}';
            const parts = currentName.split('-');
            if (parts.length === 2) {
                const startYear = parseInt(parts[0]);
                const endYear = parseInt(parts[1]);
                document.getElementById('new_name').value = `${startYear + 1}-${endYear + 1}`;
            }
            
            // Set default dates (next year)
            const currentStartDate = new Date('{{ $schoolYear->start_date->format('Y-m-d') }}');
            const currentEndDate = new Date('{{ $schoolYear->end_date->format('Y-m-d') }}');
            
            const nextYearStart = new Date(currentStartDate);
            nextYearStart.setFullYear(nextYearStart.getFullYear() + 1);
            
            const nextYearEnd = new Date(currentEndDate);
            nextYearEnd.setFullYear(nextYearEnd.getFullYear() + 1);
            
            document.getElementById('new_start_date').value = nextYearStart.toISOString().split('T')[0];
            document.getElementById('new_end_date').value = nextYearEnd.toISOString().split('T')[0];
            
            // Show modal
            cloneModal.classList.remove('hidden');
        });
        
        closeModal.addEventListener('click', function() {
            cloneModal.classList.add('hidden');
        });
        
        // Close modal when clicking outside
        cloneModal.addEventListener('click', function(e) {
            if (e.target === cloneModal) {
                cloneModal.classList.add('hidden');
            }
        });
    });
</script>
@endpush
