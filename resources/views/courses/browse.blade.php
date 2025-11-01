@extends('layouts.app')

@section('title', 'Parcourir les cours')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Parcourir les cours</h1>
            <p class="text-gray-600">Découvrez tous les cours disponibles et commencez votre apprentissage</p>
        </div>

        <!-- Filters and Search -->
        <div class="bg-white shadow-sm rounded-lg p-6 mb-8">
            <form method="GET" action="{{ route('courses.browse') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    <!-- Search -->
                    <div class="md:col-span-2">
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Rechercher</label>
                        <div class="relative">
                            <input type="text" 
                                   name="search" 
                                   id="search" 
                                   placeholder="Titre, description, professeur..."
                                   value="{{ request('search') }}"
                                   class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Level Filter -->
                    <div>
                        <label for="level_id" class="block text-sm font-medium text-gray-700 mb-1">Niveau</label>
                        <select name="level_id" id="level_id" class="w-full py-2 pl-3 pr-10 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Tous les niveaux</option>
                            @foreach($levels as $level)
                                <option value="{{ $level->id }}" {{ request('level_id') == $level->id ? 'selected' : '' }}>
                                    {{ $level->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                        <select name="category_id" id="category_id" class="w-full py-2 pl-3 pr-10 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Toutes les catégories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }} ({{ $category->courses_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price Filter -->
                    <div>
                        <label for="price_range" class="block text-sm font-medium text-gray-700 mb-1">Prix</label>
                        <select name="price_range" id="price_range" class="w-full py-2 pl-3 pr-10 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Tous les prix</option>
                            <option value="free" {{ request('price_range') == 'free' ? 'selected' : '' }}>Gratuit</option>
                            <option value="under_100" {{ request('price_range') == 'under_100' ? 'selected' : '' }}>Moins de 100 DH</option>
                            <option value="100_500" {{ request('price_range') == '100_500' ? 'selected' : '' }}>100 - 500 DH</option>
                            <option value="over_500" {{ request('price_range') == 'over_500' ? 'selected' : '' }}>Plus de 500 DH</option>
                        </select>
                    </div>
                </div>

                <!-- Sort and Actions -->
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center space-x-4">
                        <label for="sort" class="text-sm font-medium text-gray-700">Trier par:</label>
                        <select name="sort" id="sort" class="py-2 pl-3 pr-10 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Plus récent</option>
                            <option value="title" {{ request('sort') == 'title' ? 'selected' : '' }}>Titre (A-Z)</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Prix croissant</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Prix décroissant</option>
                        </select>
                    </div>

                    <div class="flex space-x-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Rechercher
                        </button>
                        <a href="{{ route('courses.browse') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md">
                            Réinitialiser
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Results Count -->
        <div class="mb-6">
            <p class="text-gray-600">
                {{ $courses->total() }} cours trouvé{{ $courses->total() > 1 ? 's' : '' }}
                @if(request()->hasAny(['search', 'category_id', 'price_range']))
                    (filtré{{ $courses->total() > 1 ? 's' : '' }})
                @endif
            </p>
        </div>

        <!-- Course Grid -->
        @if($courses->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 gap-6 mb-8">
                @foreach($courses as $course)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                        <!-- Course Image -->
                        <div class="h-48 bg-gray-200 relative">
                            @if($course->thumbnail)
                                <img src="{{ Storage::url($course->thumbnail) }}" 
                                     alt="{{ $course->title }}" 
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <div class="text-gray-400 text-center">
                                        <svg class="w-16 h-16 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                        </svg>
                                        <p class="text-sm">Aucune image</p>
                                    </div>
                                </div>
                            @endif
                            
                            <!-- Price Badge -->
                            <div class="absolute top-2 right-2">
                                @if($course->price == 0)
                                    <span class="bg-green-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                                        Gratuit
                                    </span>
                                @else
                                    <span class="bg-blue-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                                        {{ $course->price }} DH
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Course Info -->
                        <div class="p-4">
                            <!-- Level and Category -->
                            <div class="mb-2 flex flex-wrap gap-1">
                                @if($course->category && $course->category->level)
                                    <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">
                                        {{ $course->category->level->name }}
                                    </span>
                                @endif
                                @if($course->category)
                                    <span class="inline-block bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded">
                                        {{ $course->category->name }}
                                    </span>
                                @endif
                            </div>

                            <!-- Title -->
                            <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                                {{ $course->title }}
                            </h3>

                            <!-- Description -->
                            <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                                {{ $course->description }}
                            </p>

                            <!-- Teacher -->
                            <div class="flex items-center text-sm text-gray-500 mb-2">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $course->teacher->name }}
                            </div>

                            <!-- Rating -->
                            <div class="mb-3">
                                <x-rating-summary 
                                    :averageRating="$course->average_rating"
                                    :totalRatings="$course->ratings->count()" />
                            </div>

                            <!-- Course Stats -->
                            <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $course->contents->count() }} contenus
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"></path>
                                    </svg>
                                    {{ $course->students_count ?? 0 }} étudiants
                                </div>
                            </div>

                            <!-- Action Button -->
                            <div class="flex space-x-2">
                                <a href="{{ route('courses.view', $course) }}" 
                                   class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center py-2 px-4 rounded-md text-sm font-medium transition-colors">
                                    Voir le cours
                                </a>
                                @if($course->contents->where('is_preview', true)->count() > 0)
                                    <span class="bg-green-100 text-green-800 px-2 py-2 rounded-md text-xs font-medium">
                                        Aperçu
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $courses->links() }}
            </div>
        @else
            <!-- No Results -->
            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun cours trouvé</h3>
                <p class="text-gray-500 mb-4">
                    @if(request()->hasAny(['search', 'category_id', 'price_range']))
                        Essayez de modifier vos critères de recherche ou de supprimer certains filtres.
                    @else
                        Il n'y a pas encore de cours disponibles.
                    @endif
                </p>
                @if(request()->hasAny(['search', 'category_id', 'price_range']))
                    <a href="{{ route('courses.browse') }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                        Voir tous les cours
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    const levelSelect = document.getElementById('level_id');
    const categorySelect = document.getElementById('category_id');
    const allCategories = @json($categories);

    levelSelect.addEventListener('change', function() {
        const levelId = this.value;
        
        
        categorySelect.innerHTML = '<option value="">Toutes les catégories</option>';

        if (levelId) {
           
            const filteredCategories = allCategories.filter(category => 
                category.level_id == levelId
            );
            
            
            filteredCategories.forEach(category => {
                const option = document.createElement('option');
                option.value = category.id;
                option.textContent = `${category.name} (${category.courses_count})`;
                categorySelect.appendChild(option);
            });
        } else {
           
            allCategories.forEach(category => {
                const option = document.createElement('option');
                option.value = category.id;
                option.textContent = `${category.name} (${category.courses_count})`;
                categorySelect.appendChild(option);
            });
        }
        
       
        const selectedCategory = '{{ request("category_id") }}';
        if (selectedCategory) {
            categorySelect.value = selectedCategory;
        }
    });

    
    if (levelSelect.value) {
        levelSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endsection 