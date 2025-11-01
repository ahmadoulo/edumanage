@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Modifier le cours</h2>
                    <div class="flex space-x-2">
                        <a href="{{ route('courses.show', $course) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Annuler
                        </a>
                    </div>
                </div>

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('courses.update', $course) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                   
                    <div class="bg-gray-50 p-6 rounded-lg mb-6">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4">Informations du cours</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Titre -->
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Titre du cours *</label>
                                <input type="text" 
                                       id="title" 
                                       name="title" 
                                       value="{{ old('title', $course->title) }}"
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
                                       value="{{ old('price', $course->price) }}"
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
                                        <option value="{{ $level->id }}" {{ old('level_id', $course->category->level_id ?? '') == $level->id ? 'selected' : '' }}>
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
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('category_id') border-red-500 @enderror">
                                    <option value="">Sélectionner une catégorie</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $course->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Image de couverture -->
                            <div>
                                <label for="thumbnail" class="block text-sm font-medium text-gray-700 mb-2">Image de couverture</label>
                                
                                @if($course->thumbnail)
                                    <div class="mb-3">
                                        <img src="{{ Storage::url($course->thumbnail) }}" 
                                             alt="Image actuelle" 
                                             class="w-32 h-24 object-cover rounded border">
                                        <p class="text-xs text-gray-500 mt-1">Image actuelle</p>
                                    </div>
                                @endif
                                
                                <input type="file" 
                                       id="thumbnail" 
                                       name="thumbnail" 
                                       accept="image/*"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('thumbnail') border-red-500 @enderror">
                                @error('thumbnail')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">
                                    Formats acceptés: JPG, PNG, GIF (max: 2MB)<br>
                                    Laissez vide pour conserver l'image actuelle
                                </p>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mt-6">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
                            <textarea id="description" 
                                      name="description" 
                                      rows="4"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror">{{ old('description', $course->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Contenu actuel du cours -->
                    @if($course->contents->count() > 0)
                        <div class="bg-blue-50 p-6 rounded-lg mb-6">
                            <h3 class="text-lg font-semibold text-gray-700 mb-4">Contenu actuel du cours</h3>
                            <div class="text-sm text-gray-600 mb-4">
                                Pour gérer le contenu (ajouter, modifier, supprimer), utilisez la page de détails du cours après avoir enregistré les modifications.
                            </div>
                            
                            <div class="space-y-3">
                                @foreach($course->contents as $content)
                                    <div class="bg-white p-3 rounded border flex items-center justify-between">
                                        <div class="flex items-center space-x-3">
                                            @if($content->type === 'video')
                                                <div class="w-6 h-6 bg-red-100 rounded-full flex items-center justify-center">
                                                    <svg class="w-3 h-3 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M2 6a2 2 0 012-2h6l2 2h6a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                                                    </svg>
                                                </div>
                                            @else
                                                <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center">
                                                    <svg class="w-3 h-3 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path>
                                                    </svg>
                                                </div>
                                            @endif
                                            
                                            <div>
                                                <div class="font-medium">{{ $content->title }}</div>
                                                <div class="text-sm text-gray-500">
                                                    Position {{ $content->position }} • {{ ucfirst($content->type) }} • {{ strtoupper($content->file_type) }}
                                                    @if($content->duration)
                                                        • {{ $content->formatted_duration }}
                                                    @endif
                                                    @if($content->is_preview)
                                                        • <span class="text-green-600">Aperçu gratuit</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="flex justify-end space-x-4">
                        <a href="{{ route('courses.show', $course) }}" 
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Annuler
                        </a>
                        <button type="submit" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  
    function initializeCategoryFiltering() {
        const levelSelect = document.getElementById('level_id');
        const categorySelect = document.getElementById('category_id');
        
       
        if (!levelSelect || !categorySelect) {
            console.error('Elements not found:', { levelSelect, categorySelect });
            return;
        }
        
       
        const allCategories = @json($categories);
        const currentCategoryId = {{ $course->category_id ?? 'null' }};
        
        
        console.log('Initializing category filtering for edit form...');
        console.log('All categories:', allCategories);
        console.log('Current category ID:', currentCategoryId);

    function updateCategories() {
        const levelId = levelSelect.value;
        console.log('Selected level ID:', levelId);
        
       
        categorySelect.innerHTML = '<option value="">Sélectionner une catégorie</option>';

        if (levelId) {
         
            const filteredCategories = allCategories.filter(category => 
                parseInt(category.level_id) === parseInt(levelId)
            );
            console.log('Filtered categories for level', levelId, ':', filteredCategories);
            
            if (filteredCategories.length > 0) {
                filteredCategories.forEach(category => {
                    const option = document.createElement('option');
                    option.value = category.id;
                    option.textContent = category.name;
                    
                   
                    if (category.id == currentCategoryId) {
                        option.selected = true;
                    }
                    
                    categorySelect.appendChild(option);
                });
              
                categorySelect.disabled = false;
            } else {
                categorySelect.innerHTML = '<option value="">Aucune catégorie disponible</option>';
                categorySelect.disabled = true;
            }
        } else {
            
            categorySelect.innerHTML = '<option value="">Sélectionner d\'abord un niveau</option>';
            categorySelect.disabled = true;
        }
    }

        
        levelSelect.addEventListener('change', updateCategories);

        
        if (levelSelect.value) {
            updateCategories();
        }
        
        console.log('Category filtering for edit form initialized successfully!');
    }
    
    
    initializeCategoryFiltering();
});
</script>
@endsection 