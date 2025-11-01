@extends('layouts.app')

@section('title', $course->title)

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <div class="mb-6">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-4">
                    <li>
                        <a href="{{ route('courses.browse') }}" class="text-gray-500 hover:text-blue-600">
                            Parcourir les cours
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="flex-shrink-0 h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-4 text-gray-700">{{ $course->title }}</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>

        <!-- Messages -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Course Header -->
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <div class="mb-4 flex flex-wrap gap-2">
                        @if($course->category && $course->category->level)
                            <span class="inline-block bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded-full">
                                {{ $course->category->level->name }}
                            </span>
                        @endif
                        @if($course->category)
                            <span class="inline-block bg-gray-100 text-gray-800 text-sm px-3 py-1 rounded-full">
                                {{ $course->category->name }}
                            </span>
                        @endif
                    </div>
                    
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $course->title }}</h1>
                    
                    <div class="flex items-center space-x-6 text-sm text-gray-600 mb-4">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $course->teacher->name }}
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            {{ $course->contents->count() }} contenus
                        </div>
                    </div>

                    @if($course->thumbnail)
                        <div class="mb-6">
                            <img src="{{ Storage::url($course->thumbnail) }}" 
                                 alt="{{ $course->title }}" 
                                 class="w-full h-64 object-cover rounded-lg">
                        </div>
                    @endif

                    <div class="mb-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-3">Description du cours</h2>
                        <p class="text-gray-700 leading-relaxed">{{ $course->description }}</p>
                    </div>
                </div>

                <!-- Course Content -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Contenu du cours</h2>
                    
                    @if($course->contents->count() > 0)
                        <div class="space-y-3">
                            @foreach($course->contents as $content)
                                <div class="border rounded-lg p-4 {{ $content->is_preview || $isPurchased ? 'bg-gray-50' : 'bg-gray-100' }}">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-3">
                                            @if($content->type === 'video')
                                                <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                                                    <svg class="w-4 h-4 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M2 6a2 2 0 012-2h6l2 2h6a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                                                    </svg>
                                                </div>
                                            @else
                                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                                    <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path>
                                                    </svg>
                                                </div>
                                            @endif

                                            <div>
                                                <div class="flex items-center space-x-2">
                                                    <span class="font-medium">{{ $content->title }}</span>
                                                    <span class="text-gray-500">•</span>
                                                    <span class="font-medium">Position {{ $content->position }}</span>
                                                    <span class="text-gray-500">•</span>
                                                    <span class="text-sm text-gray-500 capitalize">{{ $content->type }}</span>
                                                </div>
                                                @if($content->duration)
                                                    <div class="text-sm text-gray-600">
                                                        Durée: {{ $content->formatted_duration }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="flex items-center space-x-2">
                                            @if($content->is_preview)
                                                <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Aperçu gratuit</span>
                                                <a href="{{ Storage::url($content->file_path) }}" 
                                                   target="_blank" 
                                                   class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                                    Voir
                                                </a>
                                            @elseif($isPurchased)
                                                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">Accès total</span>
                                                <a href="{{ Storage::url($content->file_path) }}" 
                                                   target="_blank" 
                                                   class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                                    Voir
                                                </a>
                                            @else
                                                <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded">🔒 Premium</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500">Ce cours n'a pas encore de contenu.</p>
                        </div>
                    @endif
                </div>

                <!-- Ratings Section -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-semibold text-gray-900">Avis & Commentaires</h2>
                        @if($totalRatings > 0)
                            <div class="flex items-center space-x-2">
                                <div class="flex items-center">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= floor($averageRating))
                                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                        @else
                                            <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                        @endif
                                    @endfor
                                </div>
                                <span class="text-sm text-gray-600">{{ number_format($averageRating, 1) }} ({{ $totalRatings }} avis)</span>
                            </div>
                        @endif
                    </div>

                    @if($totalRatings > 0)
                        <!-- Rating Distribution -->
                        <div class="grid grid-cols-5 gap-2 mb-6">
                            @for($i = 5; $i >= 1; $i--)
                                <div class="text-center">
                                    <div class="text-sm font-medium text-gray-700">{{ $i }}★</div>
                                    <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                        <div class="bg-yellow-400 h-2 rounded-full" style="width: {{ $ratingDistribution[$i]['percentage'] }}%"></div>
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1">{{ $ratingDistribution[$i]['count'] }}</div>
                                </div>
                            @endfor
                        </div>
                    @endif

                    @if($isPurchased)
                        <!-- Rating Form for Enrolled Users -->
                        @if(!$userRating)
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                                <h3 class="text-lg font-medium text-blue-900 mb-3">Évaluez ce cours</h3>
                                <form action="{{ route('ratings.store', $course) }}" method="POST">
                                    @csrf
                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Note</label>
                                        <div class="flex items-center space-x-1" id="rating-stars">
                                            @for($i = 1; $i <= 5; $i++)
                                                <button type="button" 
                                                        class="rating-star text-gray-300 hover:text-yellow-400 focus:text-yellow-400 transition-colors"
                                                        data-rating="{{ $i }}">
                                                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                    </svg>
                                                </button>
                                            @endfor
                                        </div>
                                        <input type="hidden" name="rating" id="selected-rating" value="">
                                    </div>
                                    <div class="mb-4">
                                        <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">Commentaire (optionnel)</label>
                                        <textarea name="comment" 
                                                  id="comment" 
                                                  rows="3" 
                                                  placeholder="Partagez votre expérience avec ce cours..."
                                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 text-sm"></textarea>
                                    </div>
                                    <button type="submit" 
                                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium disabled:opacity-50"
                                            id="submit-rating"
                                            disabled>
                                        Publier l'avis
                                    </button>
                                </form>
                            </div>
                        @else
                            <!-- User's existing rating -->
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                                <div class="flex items-center justify-between mb-2">
                                    <h3 class="text-lg font-medium text-green-900">Votre avis</h3>
                                    <div class="flex items-center space-x-2">
                                        <button onclick="editRating()" class="text-blue-600 hover:text-blue-800 text-sm">Modifier</button>
                                        <form action="{{ route('ratings.destroy', [$course, $userRating]) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer votre avis ?')"
                                                    class="text-red-600 hover:text-red-800 text-sm">Supprimer</button>
                                        </form>
                                    </div>
                                </div>
                                <div class="flex items-center mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $userRating->rating)
                                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                        @else
                                            <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                        @endif
                                    @endfor
                                </div>
                                @if($userRating->comment)
                                    <p class="text-gray-700">{{ $userRating->comment }}</p>
                                @endif

                                <!-- Teacher Response to User's Review -->
                                @if($userRating->hasTeacherResponse())
                                    <div class="mt-4 bg-blue-50 border-l-4 border-blue-200 p-4">
                                        <div class="flex items-center space-x-2 mb-2">
                                            <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span class="text-sm font-medium text-blue-800">Réponse de l'enseignant</span>
                                            <span class="text-xs text-blue-600">•</span>
                                            <span class="text-xs text-blue-600">{{ $userRating->updated_at->format('d/m/Y à H:i') }}</span>
                                        </div>
                                        <p class="text-blue-800">{{ $userRating->teacher_response }}</p>
                                    </div>
                                @endif
                                
                                <!-- Edit Rating Form (Hidden by default) -->
                                <div id="edit-rating-form" class="hidden mt-4">
                                    <form action="{{ route('ratings.update', [$course, $userRating]) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Note</label>
                                            <div class="flex items-center space-x-1" id="edit-rating-stars">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <button type="button" 
                                                            class="edit-rating-star {{ $i <= $userRating->rating ? 'text-yellow-400' : 'text-gray-300' }} hover:text-yellow-400 focus:text-yellow-400 transition-colors"
                                                            data-rating="{{ $i }}">
                                                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                        </svg>
                                                    </button>
                                                @endfor
                                            </div>
                                            <input type="hidden" name="rating" id="edit-selected-rating" value="{{ $userRating->rating }}">
                                        </div>
                                        <div class="mb-4">
                                            <label for="edit-comment" class="block text-sm font-medium text-gray-700 mb-2">Commentaire</label>
                                            <textarea name="comment" 
                                                      id="edit-comment" 
                                                      rows="3" 
                                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 text-sm">{{ $userRating->comment }}</textarea>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button type="submit" 
                                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                                                Mettre à jour
                                            </button>
                                            <button type="button" 
                                                    onclick="cancelEdit()"
                                                    class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-md text-sm font-medium">
                                                Annuler
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6 text-center">
                            <p class="text-gray-600">Seuls les acheteurs peuvent évaluer ce cours.</p>
                        </div>
                    @endif

                    <!-- Display Other Users' Ratings -->
                    @if($ratings->count() > 0)
                        <div class="space-y-4">
                            <h3 class="text-lg font-medium text-gray-900">Avis des étudiants</h3>
                            @foreach($ratings as $rating)
                                @if(!$userRating || $rating->id !== $userRating->id)
                                    <div class="border-b border-gray-200 pb-4">
                                        <div class="flex items-start justify-between">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                                    <span class="text-blue-600 font-medium">{{ substr($rating->user->name, 0, 1) }}</span>
                                                </div>
                                                <div>
                                                    <div class="font-medium text-gray-900">{{ $rating->user->name }}</div>
                                                    <div class="flex items-center space-x-1">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            @if($i <= $rating->rating)
                                                                <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                                </svg>
                                                            @else
                                                                <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                                </svg>
                                                            @endif
                                                        @endfor
                                                        <span class="text-sm text-gray-500 ml-2">{{ $rating->created_at->format('d/m/Y') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        @if($rating->comment)
                                            <div class="mt-3">
                                                <p class="text-gray-700">{{ $rating->comment }}</p>
                                            </div>
                                        @endif

                                        @if($rating->hasTeacherResponse())
                                            <div class="mt-3 ml-6 bg-blue-50 border-l-4 border-blue-200 p-3">
                                                <div class="flex items-center space-x-2 mb-2">
                                                    <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    <span class="text-sm font-medium text-blue-800">Réponse de l'enseignant</span>
                                                </div>
                                                <p class="text-blue-800 text-sm">{{ $rating->teacher_response }}</p>
                                            </div>
                                        @endif

                                        @if(auth()->id() === $course->teacher_id && !$rating->hasTeacherResponse())
                                            <div class="mt-3 ml-6">
                                                <button onclick="showTeacherResponseForm({{ $rating->id }})" 
                                                        class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                                    Répondre
                                                </button>
                                                <div id="teacher-response-form-{{ $rating->id }}" class="hidden mt-3">
                                                    <form action="{{ route('ratings.teacher-response.store', [$course, $rating]) }}" method="POST">
                                                        @csrf
                                                        <textarea name="teacher_response" 
                                                                  rows="3" 
                                                                  placeholder="Votre réponse..."
                                                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 text-sm"
                                                                  required></textarea>
                                                        <div class="flex space-x-2 mt-2">
                                                            <button type="submit" 
                                                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                                                Répondre
                                                            </button>
                                                            <button type="button" 
                                                                    onclick="hideTeacherResponseForm({{ $rating->id }})"
                                                                    class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-3 py-1 rounded text-sm">
                                                                Annuler
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @elseif(auth()->id() === $course->teacher_id && $rating->hasTeacherResponse())
                                            <div class="mt-3 ml-6">
                                                <button onclick="editTeacherResponse({{ $rating->id }})" 
                                                        class="text-blue-600 hover:text-blue-800 text-sm mr-3">
                                                    Modifier réponse
                                                </button>
                                                <form action="{{ route('ratings.teacher-response.destroy', [$course, $rating]) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            onclick="return confirm('Supprimer votre réponse ?')"
                                                            class="text-red-600 hover:text-red-800 text-sm">
                                                        Supprimer réponse
                                                    </button>
                                                </form>
                                                <div id="edit-teacher-response-form-{{ $rating->id }}" class="hidden mt-3">
                                                    <form action="{{ route('ratings.teacher-response.update', [$course, $rating]) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <textarea name="teacher_response" 
                                                                  rows="3" 
                                                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 text-sm"
                                                                  required>{{ $rating->teacher_response }}</textarea>
                                                        <div class="flex space-x-2 mt-2">
                                                            <button type="submit" 
                                                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                                                Mettre à jour
                                                            </button>
                                                            <button type="button" 
                                                                    onclick="cancelEditTeacherResponse({{ $rating->id }})"
                                                                    class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-3 py-1 rounded text-sm">
                                                                Annuler
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500">Aucun avis pour ce cours pour le moment.</p>
                            @if($isPurchased && !$userRating)
                                <p class="text-gray-600 mt-2">Soyez le premier à laisser un avis !</p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <div class="text-center mb-4">
                        @if($course->price == 0)
                            <div class="text-3xl font-bold text-green-600 mb-2">Gratuit</div>
                        @else
                            <div class="text-3xl font-bold text-blue-600 mb-2">{{ $course->price }} DH</div>
                        @endif
                    </div>

                    @if($isPurchased)
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 text-center">
                            <div class="flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                Vous êtes inscrit
                            </div>
                        </div>
                    @elseif($enrollmentRequest)
                        @if($enrollmentRequest->isPending())
                            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4 text-center">
                                <div class="flex items-center justify-center mb-2">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                    </svg>
                                    Demande en attente
                                </div>
                                <p class="text-sm">Votre demande d'inscription a été envoyée et est en cours de traitement par l'administrateur.</p>
                                <p class="text-xs mt-2">Demande envoyée le {{ $enrollmentRequest->created_at->format('d/m/Y à H:i') }}</p>
                            </div>
                        @elseif($enrollmentRequest->isRejected())
                            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-center">
                                <div class="flex items-center justify-center mb-2">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                    </svg>
                                    Demande rejetée
                                </div>
                                <p class="text-sm">Votre demande d'inscription a été rejetée.</p>
                                @if($enrollmentRequest->admin_message)
                                    <div class="mt-2 p-2 bg-red-50 rounded text-xs">
                                        <strong>Message de l'administrateur:</strong><br>
                                        {{ $enrollmentRequest->admin_message }}
                                    </div>
                                @endif
                                <p class="text-xs mt-2">Rejetée le {{ $enrollmentRequest->rejected_at->format('d/m/Y à H:i') }}</p>
                            </div>
                        @endif
                    @else
                        <!-- Enrollment Request Form -->
                        <form action="{{ route('courses.enrollment-request', $course) }}" method="POST" class="mb-4">
                            @csrf
                            
                            <!-- Optional message field for paid courses -->
                            @if($course->price > 0)
                                <div class="mb-4">
                                    <label for="student_message" class="block text-sm font-medium text-gray-700 mb-2">
                                        Message (optionnel)
                                    </label>
                                    <textarea name="student_message" 
                                              id="student_message" 
                                              rows="3" 
                                              placeholder="Pourquoi souhaitez-vous suivre ce cours ?"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 text-sm"></textarea>
                                </div>
                            @endif
                            
                            <button type="submit" 
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-150 ease-in-out">
                                @if($course->price == 0)
                                    <span class="flex items-center justify-center">
                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        S'inscrire gratuitement
                                    </span>
                                @else
                                    <span class="flex items-center justify-center">
                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"></path>
                                        </svg>
                                        Demander l'inscription
                                    </span>
                                @endif
                            </button>
                        </form>
                        
                        @if($course->price > 0)
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 text-sm text-blue-800">
                                <div class="flex">
                                    <svg class="w-4 h-4 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                    </svg>
                                    <div>
                                        <p class="font-medium">Comment ça marche ?</p>
                                        <p class="mt-1">Votre demande sera examinée par un administrateur qui l'approuvera ou la rejettera. Vous recevrez une notification par email.</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Contenus:</span>
                            <span class="font-medium">{{ $course->contents->count() }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Aperçus gratuits:</span>
                            <span class="font-medium">{{ $previewContent->count() }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Professeur:</span>
                            <span class="font-medium">{{ $course->teacher->name }}</span>
                        </div>
                        @if($totalRatings > 0)
                            <div class="flex justify-between">
                                <span class="text-gray-600">Note moyenne:</span>
                                <div class="flex items-center space-x-1">
                                    <span class="font-medium">{{ number_format($averageRating, 1) }}</span>
                                    <div class="flex items-center">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= floor($averageRating))
                                                <svg class="w-3 h-3 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                </svg>
                                            @else
                                                <svg class="w-3 h-3 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                </svg>
                                            @endif
                                        @endfor
                                    </div>
                                    <span class="text-xs text-gray-500">({{ $totalRatings }})</span>
                                </div>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-gray-600">Étudiants:</span>
                            <span class="font-medium">{{ $course->students_count }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Rating stars functionality for new rating
    const ratingStars = document.querySelectorAll('.rating-star');
    const selectedRatingInput = document.getElementById('selected-rating');
    const submitButton = document.getElementById('submit-rating');

    ratingStars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.dataset.rating;
            selectedRatingInput.value = rating;
            
            // Update visual state
            ratingStars.forEach((s, index) => {
                if (index < rating) {
                    s.classList.remove('text-gray-300');
                    s.classList.add('text-yellow-400');
                } else {
                    s.classList.remove('text-yellow-400');
                    s.classList.add('text-gray-300');
                }
            });
            
            // Enable submit button
            if (submitButton) {
                submitButton.disabled = false;
            }
        });
    });

    // Edit rating stars functionality
    const editRatingStars = document.querySelectorAll('.edit-rating-star');
    const editSelectedRatingInput = document.getElementById('edit-selected-rating');

    editRatingStars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.dataset.rating;
            if (editSelectedRatingInput) {
                editSelectedRatingInput.value = rating;
            }
            
            // Update visual state
            editRatingStars.forEach((s, index) => {
                if (index < rating) {
                    s.classList.remove('text-gray-300');
                    s.classList.add('text-yellow-400');
                } else {
                    s.classList.remove('text-yellow-400');
                    s.classList.add('text-gray-300');
                }
            });
        });
    });
});

// Rating management functions
function editRating() {
    document.getElementById('edit-rating-form').classList.remove('hidden');
}

function cancelEdit() {
    document.getElementById('edit-rating-form').classList.add('hidden');
}

// Teacher response functions
function showTeacherResponseForm(ratingId) {
    document.getElementById('teacher-response-form-' + ratingId).classList.remove('hidden');
}

function hideTeacherResponseForm(ratingId) {
    document.getElementById('teacher-response-form-' + ratingId).classList.add('hidden');
}

function editTeacherResponse(ratingId) {
    document.getElementById('edit-teacher-response-form-' + ratingId).classList.remove('hidden');
}

function cancelEditTeacherResponse(ratingId) {
    document.getElementById('edit-teacher-response-form-' + ratingId).classList.add('hidden');
}
</script>
@endsection 