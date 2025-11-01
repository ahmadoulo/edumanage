@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Créer un nouveau cours</h2>
                    <a href="{{ route('courses.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Retour à la liste
                    </a>
                </div>

                <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data" id="courseForm">
                    @csrf
                    
                   
                    <div class="bg-gray-50 p-6 rounded-lg mb-6">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4">Informations du cours</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Titre -->
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Titre du cours *</label>
                                <input type="text" 
                                       id="title" 
                                       name="title" 
                                       value="{{ old('title') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('title') border-red-500 @enderror">
                                @error('title')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Prix -->
                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Prix (DH) *</label>
                                <input type="number" 
                                       id="price" 
                                       name="price" 
                                       value="{{ old('price') }}"
                                       min="0" 
                                       step="0.01"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('price') border-red-500 @enderror">
                                @error('price')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Niveau scolaire -->
                            <div>
                                <label for="level_id" class="block text-sm font-medium text-gray-700 mb-2">Niveau scolaire *</label>
                                <select id="level_id" 
                                        name="level_id"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('level_id') border-red-500 @enderror">
                                    <option value="">Sélectionner un niveau</option>
                                    @foreach($levels as $level)
                                        <option value="{{ $level->id }}" {{ old('level_id') == $level->id ? 'selected' : '' }}>
                                            {{ $level->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('level_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Catégorie -->
                            <div>
                                <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">Catégorie *</label>
                                <select id="category_id" 
                                        name="category_id"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('category_id') border-red-500 @enderror"
                                        disabled>
                                    <option value="">Sélectionner d'abord un niveau</option>
                                </select>
                                @error('category_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Image de couverture -->
                            <div>
                                <label for="thumbnail" class="block text-sm font-medium text-gray-700 mb-2">Image de couverture</label>
                                <input type="file" 
                                       id="thumbnail" 
                                       name="thumbnail" 
                                       accept="image/*"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('thumbnail') border-red-500 @enderror">
                                @error('thumbnail')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">Formats acceptés: JPG, PNG, GIF (max: 2MB)</p>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mt-6">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
                            <textarea id="description" 
                                      name="description" 
                                      rows="4"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Contenu du cours -->
                    <div class="bg-blue-50 p-6 rounded-lg mb-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="inline-block h-5 w-5 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                                Contenu du cours (optionnel)
                            </h3>
                            <button type="button" 
                                    id="addContent" 
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow-sm transition duration-150 ease-in-out flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Ajouter du contenu
                            </button>
                        </div>

                        <div id="contentContainer">
                            
                        </div>

                        <div class="text-sm text-gray-600 mt-4 bg-white p-4 rounded-lg border border-gray-200">
                            <div class="font-semibold mb-2 text-gray-700">Formats supportés :</div>
                            <div class="flex items-center mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                                <strong>Vidéos :</strong> MP4, AVI, MOV, WMV, FLV, WEBM (max: 100MB)
                            </div>
                            <div class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                                <strong>Documents :</strong> PDF, DOC, DOCX, PPT, PPTX (max: 10MB)
                            </div>
                        </div>

                        @error('contents')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                   
                    <div class="flex justify-end space-x-4">
                        <a href="{{ route('courses.index') }}" 
                           class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-6 rounded-lg shadow-sm transition duration-150 ease-in-out flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Annuler
                        </a>
                        <button type="submit" 
                                class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-6 rounded-lg shadow-sm transition duration-150 ease-in-out flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Créer le cours
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Template pour le contenu -->
<template id="contentTemplate">
    <div class="content-item bg-white p-6 border rounded-lg mb-4 shadow-sm">
        <div class="flex justify-between items-start mb-4">
            <h4 class="text-lg font-semibold text-gray-700 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Contenu #<span class="content-number"></span>
            </h4>
            <button type="button" class="remove-content text-red-500 hover:text-red-700 font-medium flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                Supprimer
            </button>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Type de contenu -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <span class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z" />
                        </svg>
                        Type de contenu *
                    </span>
                </label>
                <select name="contents[0][type]" class="content-type w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Sélectionner un type</option>
                    <option value="video">Vidéo</option>
                    <option value="document">Document</option>
                </select>
            </div>

            <!-- Position -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <span class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                        </svg>
                        Position *
                    </span>
                </label>
                <input type="number" 
                       name="contents[0][position]" 
                       min="1" 
                       class="content-position w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Titre -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <span class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Titre *
                    </span>
                </label>
                <input type="text" 
                       name="contents[0][title]" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Entrez le titre du contenu">
            </div>

            <!-- Fichier -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <span class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                        </svg>
                        Fichier *
                    </span>
                </label>
                <input type="file" 
                       name="contents[0][file]" 
                       class="content-file w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Durée (pour vidéos) -->
            <div class="duration-field" style="display: none;">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <span class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Durée (secondes)
                    </span>
                </label>
                <input type="number" 
                       name="contents[0][duration]" 
                       min="0" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Aperçu gratuit -->
            <div class="preview-field">
                <label class="flex items-center space-x-2 text-sm font-medium text-gray-700">
                    <input type="checkbox" 
                           name="contents[0][is_preview]" 
                           value="1" 
                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        Aperçu gratuit
                    </span>
                </label>
            </div>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let contentCounter = 0;
    const addContentBtn = document.getElementById('addContent');
    const contentContainer = document.getElementById('contentContainer');
    const template = document.getElementById('contentTemplate');

    addContentBtn.addEventListener('click', function() {
        addContentItem();
    });

    function addContentItem() {
        const clone = template.content.cloneNode(true);
        
        
        updateContentIndexes(clone, contentCounter);
        
       
        setupContentEvents(clone);
        
        contentContainer.appendChild(clone);
        contentCounter++;
        updatePositions();
    }

    function updateContentIndexes(element, index) {
        
        element.querySelector('.content-number').textContent = index + 1;
        
        
        const inputs = element.querySelectorAll('input, select');
        inputs.forEach(input => {
            if (input.name) {
                input.name = input.name.replace(/\[0\]/, `[${index}]`);
            }
        });
    }

    function setupContentEvents(element) {
        
        const removeBtn = element.querySelector('.remove-content');
        removeBtn.addEventListener('click', function() {
            removeBtn.closest('.content-item').remove();
            updatePositions();
        });

        
        const typeSelect = element.querySelector('.content-type');
        typeSelect.addEventListener('change', function() {
            const durationField = element.querySelector('.duration-field');
            if (this.value === 'video') {
                durationField.style.display = 'block';
            } else {
                durationField.style.display = 'none';
            }
        });
    }

    function updatePositions() {
        const contentItems = contentContainer.querySelectorAll('.content-item');
        contentItems.forEach((item, index) => {
            const positionInput = item.querySelector('.content-position');
            positionInput.value = index + 1;
            
            const numberSpan = item.querySelector('.content-number');
            numberSpan.textContent = index + 1;
        });
    }

    

    // Gestion du filtrage dynamique des catégories par niveau
    function initializeCategoryFiltering() {
        console.log('=== DEBUG: Starting category filtering initialization ===');
        
        const levelSelect = document.getElementById('level_id');
        const categorySelect = document.getElementById('category_id');
        
        console.log('Level select element:', levelSelect);
        console.log('Category select element:', categorySelect);
        
       
        if (!levelSelect || !categorySelect) {
            console.error('Elements not found:', { levelSelect, categorySelect });
            return;
        }
        
        
        const allCategories = @json($categories);
        
        console.log('=== CATEGORIES DATA DEBUG ===');
        console.log('Raw categories data:', allCategories);
        console.log('Categories type:', typeof allCategories);
        console.log('Categories length:', allCategories ? allCategories.length : 'undefined');
        
        if (allCategories && allCategories.length > 0) {
            console.log('First category structure:', allCategories[0]);
            allCategories.forEach((cat, index) => {
                console.log(`Category ${index + 1}: ${cat.name} - Level ID: ${cat.level_id} - Level: ${cat.level ? cat.level.name : 'NULL'}`);
            });
        } else {
            console.error('No categories data received!');
        }
        
        function updateCategories() {
            console.log('=== UPDATE CATEGORIES CALLED ===');
            const levelId = levelSelect.value;
            console.log('Selected level ID:', levelId, 'Type:', typeof levelId);
            
           
            categorySelect.innerHTML = '<option value="">Sélectionner une catégorie</option>';

            if (levelId) {
            
                const filteredCategories = allCategories.filter(category => {
                    console.log(`Comparing category ${category.name}: level_id ${category.level_id} (${typeof category.level_id}) with selected ${levelId} (${typeof levelId})`);
                    return parseInt(category.level_id) === parseInt(levelId);
                });
                console.log('Filtered categories for level', levelId, ':', filteredCategories);
                
                if (filteredCategories.length > 0) {
                    console.log('Adding', filteredCategories.length, 'categories to select');
                    filteredCategories.forEach(category => {
                        const option = document.createElement('option');
                        option.value = category.id;
                        option.textContent = category.name;
                        categorySelect.appendChild(option);
                        console.log('Added option:', category.name);
                    });
                    
                    categorySelect.disabled = false;
                    console.log('Category select enabled');
                } else {
                    console.log('No categories found for level', levelId);
                    categorySelect.innerHTML = '<option value="">Aucune catégorie disponible</option>';
                    categorySelect.disabled = true;
                }
            } else {
                console.log('No level selected');
                
                categorySelect.innerHTML = '<option value="">Sélectionner d\'abord un niveau</option>';
                categorySelect.disabled = true;
            }
        }

        
        levelSelect.addEventListener('change', function() {
            console.log('Level changed! New value:', this.value);
            updateCategories();
        });
        
        
        console.log('Initial level value:', levelSelect.value);
        if (levelSelect.value) {
            console.log('Level already selected, updating categories...');
            updateCategories();
        }

        
        @if(old('level_id'))
            console.log('Restoring old level value:', '{{ old('level_id') }}');
            setTimeout(() => {
                levelSelect.value = '{{ old('level_id') }}';
                updateCategories();
                @if(old('category_id'))
                setTimeout(() => {
                    categorySelect.value = '{{ old('category_id') }}';
                    console.log('Restored old category value:', '{{ old('category_id') }}');
                }, 100);
                @endif
            }, 50);
        @endif
        
        console.log('=== Category filtering initialized successfully! ===');
    }
    
    
    console.log('About to initialize category filtering...');
    initializeCategoryFiltering();
});
</script>
@endsection 