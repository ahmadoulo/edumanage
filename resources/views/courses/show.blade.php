@extends('layouts.app')

@section('content')
<div class="py-12 bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white/85 backdrop-blur-sm overflow-hidden shadow-2xl sm:rounded-3xl border border-white/20">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">{{ $course->title }}</h2>
                    <div class="flex space-x-2">
                        <a href="{{ route('courses.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                            </svg>
                            Retour à la liste
                        </a>
                        <a href="{{ route('courses.edit', $course) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Modifier
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Informations du cours -->
                <div class="bg-gradient-to-br from-gray-50 to-blue-50 p-8 rounded-2xl mb-8 border border-gray-100 shadow-inner">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Image de couverture -->
                        <div class="lg:col-span-1">
                            @if($course->thumbnail)
                                <img src="{{ Storage::url($course->thumbnail) }}" 
                                     alt="{{ $course->title }}" 
                                     class="w-full h-64 object-cover rounded-lg">
                            @else
                                <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                                    <div class="text-gray-400 text-center">
                                        <svg class="w-16 h-16 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                        </svg>
                                        <p class="text-sm">Pas d'image</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Informations principales -->
                        <div class="lg:col-span-2">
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

                            <div class="mb-4">
                                <h3 class="text-lg font-semibold text-gray-700 mb-2">Description</h3>
                                <p class="text-gray-600">{{ $course->description }}</p>
                            </div>

                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                                <div class="bg-white p-3 rounded border">
                                    <div class="text-2xl font-bold text-green-600">{{ $course->price }} DH</div>
                                    <div class="text-sm text-gray-500">Prix</div>
                                </div>
                                <div class="bg-white p-3 rounded border">
                                    <div class="text-2xl font-bold text-blue-600">{{ $course->contents->count() }}</div>
                                    <div class="text-sm text-gray-500">Contenus</div>
                                </div>
                                <div class="bg-white p-3 rounded border">
                                    <div class="text-2xl font-bold text-purple-600">{{ $course->students_count ?? 0 }}</div>
                                    <div class="text-sm text-gray-500">Étudiants</div>
                                </div>
                                <div class="bg-white p-3 rounded border">
                                    <div class="text-2xl font-bold text-yellow-600">{{ number_format($course->average_rating, 1) }}</div>
                                    <div class="text-sm text-gray-500">Note moyenne</div>
                                </div>
                            </div>

                            <div class="text-sm text-gray-500">
                                Créé le {{ $course->created_at->format('d/m/Y à H:i') }}
                                @if($course->updated_at != $course->created_at)
                                    • Modifié le {{ $course->updated_at->format('d/m/Y à H:i') }}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contenu du cours -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-8 rounded-2xl border border-blue-100 shadow-lg">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-semibold text-gray-700">Contenu du cours</h3>
                        <button type="button" 
                                id="addContentBtn" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Ajouter du contenu
                        </button>
                    </div>

                    @if($course->contents->count() > 0)
                        <div class="space-y-4" id="contentList">
                            @foreach($course->contents as $content)
                                <div class="bg-white p-4 rounded-lg border content-item" 
                                     data-id="{{ $content->id }}"
                                     data-position="{{ $content->position }}"
                                     data-type="{{ $content->type }}"
                                     data-duration="{{ $content->duration }}"
                                     data-is-preview="{{ $content->is_preview ? 1 : 0 }}"
                                     data-title="{{ $content->title }}">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-3 mb-2">
                                                <!-- Icône selon le type -->
                                                @if($content->type === 'video')
                                                    <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                                                        <svg class="w-4 h-4 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M2 6a2 2 0 012-2h6l2 2h6a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"></path>
                                                        </svg>
                                                    </div>
                                                @else
                                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path>
                                                        </svg>
                                                    </div>
                                                @endif

                                                <!-- Informations du contenu -->
                                                <div>
                                                    <div class="flex items-center space-x-2">
                                                        <span class="font-semibold">{{ $content->title }}</span>
                                                        <span class="text-sm text-gray-500">•</span>
                                                        <span class="font-semibold">Position {{ $content->position }}</span>
                                                        <span class="text-sm text-gray-500">•</span>
                                                        <span class="text-sm text-gray-500 capitalize">{{ $content->type }}</span>
                                                        <span class="text-sm text-gray-500">•</span>
                                                        <span class="text-sm text-gray-500 uppercase">{{ $content->file_type }}</span>
                                                        @if($content->is_preview)
                                                            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Aperçu gratuit</span>
                                                        @endif
                                                    </div>
                                                    <div class="text-sm text-gray-600">
                                                        @if($content->duration)
                                                            Durée: {{ $content->formatted_duration }}
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Lien vers le fichier -->
                                            <div class="text-sm">
                                                <a href="{{ Storage::url($content->file_path) }}" 
                                                   target="_blank" 
                                                   class="text-blue-600 hover:text-blue-800 flex items-center">
                                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M12.586 4.586a2 2 0 112.828 2.828l-3 3a2 2 0 01-2.828 0 1 1 0 00-1.414 1.414 4 4 0 005.656 0l3-3a4 4 0 00-5.656-5.656l-1.5 1.5a1 1 0 101.414 1.414l1.5-1.5zm-5 5a2 2 0 012.828 0 1 1 0 101.414-1.414 4 4 0 00-5.656 0l-3 3a4 4 0 105.656 5.656l1.5-1.5a1 1 0 10-1.414-1.414l-1.5 1.5a2 2 0 11-2.828-2.828l3-3z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    Télécharger/Voir le fichier
                                                </a>
                                            </div>
                                        </div>

                                        <!-- Actions -->
                                        <div class="flex space-x-2 ml-4">
                                            <button type="button" 
                                                    class="edit-content-btn text-yellow-500 hover:text-yellow-700 p-2"
                                                    data-id="{{ $content->id }}" title="Modifier">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            <form action="{{ route('course-contents.destroy', [$course, $content]) }}" 
                                                  method="POST" 
                                                  class="inline"
                                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce contenu ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="text-red-500 hover:text-red-700 p-2" title="Supprimer">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm0 4a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1V8zm8 0a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V8z" clip-rule="evenodd"></path>
                            </svg>
                            <h4 class="text-lg font-medium text-gray-900 mb-2">Aucun contenu</h4>
                            <p class="text-gray-500 mb-4">Ce cours n'a pas encore de contenu. Ajoutez des vidéos ou des documents.</p>
                        </div>
                    @endif
                </div>

                <!-- Section Avis & Commentaires -->
                <div class="bg-gradient-to-br from-yellow-50 to-orange-50 p-8 rounded-2xl border border-yellow-100 shadow-lg mt-8">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-semibold text-gray-700 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                            </svg>
                            Avis & Commentaires
                        </h3>
                        @if($totalRatings > 0)
                            <div class="flex items-center space-x-4 bg-white p-3 rounded-lg border">
                                <div class="flex items-center">
                                    <x-rating-stars :rating="$averageRating" size="w-5 h-5" />
                                    <span class="ml-2 text-lg font-semibold text-gray-900">{{ number_format($averageRating, 1) }}</span>
                                </div>
                                <span class="text-sm text-gray-600">{{ $totalRatings }} avis</span>
                            </div>
                        @endif
                    </div>

                    @if($totalRatings > 0)
                        <!-- Rating Distribution -->
                        <div class="bg-white p-6 rounded-lg border mb-6">
                            <h4 class="text-lg font-medium text-gray-900 mb-4">Répartition des notes</h4>
                            <div class="grid grid-cols-5 gap-4">
                                @for($i = 5; $i >= 1; $i--)
                                    <div class="text-center">
                                        <div class="text-sm font-medium text-gray-700 mb-1">{{ $i }}★</div>
                                        <div class="w-full bg-gray-200 rounded-full h-3">
                                            <div class="bg-yellow-400 h-3 rounded-full transition-all duration-500" 
                                                 style="width: {{ $ratingDistribution[$i]['percentage'] }}%"></div>
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">{{ $ratingDistribution[$i]['count'] }}</div>
                                    </div>
                                @endfor
                            </div>
                        </div>

                        <!-- Liste des avis -->
                        <div class="space-y-6">
                            @foreach($ratings as $rating)
                                <div class="bg-white p-6 rounded-lg border shadow-sm">
                                    <!-- En-tête de l'avis -->
                                    <div class="flex items-start justify-between mb-4">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                                <span class="text-blue-600 font-medium text-lg">{{ substr($rating->user->name, 0, 1) }}</span>
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-900">{{ $rating->user->name }}</div>
                                                <div class="flex items-center space-x-2">
                                                    <x-rating-stars :rating="$rating->rating" size="w-4 h-4" />
                                                    <span class="text-sm text-gray-500">{{ $rating->created_at->format('d/m/Y à H:i') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-center space-x-1">
                                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">
                                                {{ $rating->rating }}/5
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Commentaire de l'étudiant -->
                                    @if($rating->comment)
                                        <div class="mb-4">
                                            <p class="text-gray-700 leading-relaxed">{{ $rating->comment }}</p>
                                        </div>
                                    @endif

                                    <!-- Réponse de l'enseignant -->
                                    @if($rating->hasTeacherResponse())
                                        <div class="bg-blue-50 border-l-4 border-blue-200 p-4 mb-4">
                                            <div class="flex items-center space-x-2 mb-2">
                                                <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                                </svg>
                                                <span class="text-sm font-medium text-blue-800">Votre réponse</span>
                                                <span class="text-xs text-blue-600">•</span>
                                                <span class="text-xs text-blue-600">{{ $rating->updated_at->format('d/m/Y à H:i') }}</span>
                                            </div>
                                            <p class="text-blue-800">{{ $rating->teacher_response }}</p>
                                            
                                            <!-- Actions pour la réponse existante -->
                                            <div class="flex space-x-3 mt-3">
                                                <button onclick="editTeacherResponseInline({{ $rating->id }})" 
                                                        class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                                    Modifier
                                                </button>
                                                <form action="{{ route('ratings.teacher-response.destroy', [$course, $rating]) }}" 
                                                      method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            onclick="return confirm('Supprimer votre réponse ?')"
                                                            class="text-red-600 hover:text-red-800 text-sm font-medium">
                                                        Supprimer
                                                    </button>
                                                </form>
                                            </div>

                                            <!-- Formulaire de modification (caché par défaut) -->
                                            <div id="edit-teacher-response-inline-{{ $rating->id }}" class="hidden mt-4">
                                                <form action="{{ route('ratings.teacher-response.update', [$course, $rating]) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <textarea name="teacher_response" 
                                                              rows="3" 
                                                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 text-sm"
                                                              required>{{ $rating->teacher_response }}</textarea>
                                                    <div class="flex space-x-2 mt-3">
                                                        <button type="submit" 
                                                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-medium">
                                                            Mettre à jour
                                                        </button>
                                                        <button type="button" 
                                                                onclick="cancelEditTeacherResponseInline({{ $rating->id }})"
                                                                class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded text-sm font-medium">
                                                            Annuler
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @else
                                        <!-- Formulaire pour ajouter une réponse -->
                                        <div class="border-t pt-4">
                                            <button onclick="showTeacherResponseFormInline({{ $rating->id }})" 
                                                    class="flex items-center text-blue-600 hover:text-blue-800 text-sm font-medium">
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zM7 8H5v2h2V8zm2 0h2v2H9V8zm6 0h-2v2h2V8z" clip-rule="evenodd"></path>
                                                </svg>
                                                Répondre à cet avis
                                            </button>

                                            <div id="teacher-response-form-inline-{{ $rating->id }}" class="hidden mt-4">
                                                <form action="{{ route('ratings.teacher-response.store', [$course, $rating]) }}" method="POST">
                                                    @csrf
                                                    <div class="bg-gray-50 p-4 rounded-lg">
                                                        <label class="block text-sm font-medium text-gray-700 mb-2">Votre réponse</label>
                                                        <textarea name="teacher_response" 
                                                                  rows="3" 
                                                                  placeholder="Rédigez votre réponse à cet étudiant..."
                                                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 text-sm"
                                                                  required></textarea>
                                                        <div class="flex space-x-2 mt-3">
                                                            <button type="submit" 
                                                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-medium">
                                                                Publier la réponse
                                                            </button>
                                                            <button type="button" 
                                                                    onclick="hideTeacherResponseFormInline({{ $rating->id }})"
                                                                    class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded text-sm font-medium">
                                                                Annuler
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <!-- Pas d'avis -->
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zM7 8H5v2h2V8zm2 0h2v2H9V8zm6 0h-2v2h2V8z" clip-rule="evenodd"></path>
                            </svg>
                            <h4 class="text-lg font-medium text-gray-900 mb-2">Aucun avis pour le moment</h4>
                            <p class="text-gray-500 mb-4">
                                Les étudiants inscrits pourront laisser des avis et commentaires sur votre cours.
                            </p>
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 max-w-md mx-auto">
                                <p class="text-sm text-blue-800">
                                    💡 <strong>Conseil :</strong> Encouragez vos étudiants à laisser des avis pour améliorer la visibilité de votre cours !
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour ajouter du contenu -->
<div id="addContentModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-6 border w-11/12 md:w-2/3 shadow-xl rounded-lg bg-white">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-semibold text-gray-900 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Ajouter du contenu
            </h3>
            <button type="button" id="cancelAddContent" class="text-gray-400 hover:text-gray-500 transition duration-150 ease-in-out">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
            
        @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded-lg">
                <div class="flex items-center mb-2">
                    <svg class="h-5 w-5 text-red-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h4 class="text-red-800 font-medium">Veuillez corriger les erreurs suivantes :</h4>
                </div>
                <ul class="list-disc list-inside text-sm text-red-700 ml-6">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
            
        <form action="{{ route('course-contents.store', $course) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <div class="space-y-4">
                <!-- Type de contenu -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"/>
                            </svg>
                            Type de contenu *
                        </span>
                    </label>
                    <select id="type" name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">Sélectionner un type</option>
                        <option value="video">Vidéo</option>
                        <option value="document">Document</option>
                    </select>
                </div>

                <!-- Titre -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Titre *
                        </span>
                    </label>
                    <input type="text" id="title" name="title" class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required placeholder="Entrez le titre du contenu">
                </div>

                <!-- Fichier -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                            </svg>
                            Fichier *
                        </span>
                    </label>
                    <input type="file" id="file" name="file" class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                    <div class="mt-2 text-sm text-gray-600 bg-gray-50 p-3 rounded-lg border border-gray-200" id="fileHelp">
                        <div class="flex items-center mb-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            <span>Vidéos: MP4, AVI, MOV, WMV, FLV, WEBM (max: 100MB)</span>
                        </div>
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                            <span>Documents: PDF, DOC, DOCX, PPT, PPTX (max: 10MB)</span>
                        </div>
                    </div>
                    <div id="fileError" class="mt-2 text-sm text-red-600 bg-red-50 p-2 rounded-lg border border-red-200 hidden"></div>
                </div>

                <!-- Durée (pour les vidéos) -->
                <div id="durationField" style="display: none;">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Durée (secondes)
                        </span>
                    </label>
                    <input type="number" id="duration" name="duration" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Aperçu gratuit -->
                <div class="flex items-center space-x-3">
                    <input type="checkbox" name="is_preview" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 h-5 w-5">
                    <label class="text-sm font-medium text-gray-700 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        Aperçu gratuit
                    </label>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6 pt-4 border-t border-gray-200">
                <button type="button" 
                        class="close-modal bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-lg shadow-sm transition duration-150 ease-in-out flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Annuler
                </button>
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow-sm transition duration-150 ease-in-out flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Ajouter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal pour modifier du contenu -->
<div id="editContentModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-6 border w-11/12 md:w-2/3 shadow-xl rounded-lg bg-white">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-semibold text-gray-900 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Modifier le contenu
            </h3>
            <button type="button" id="cancelEditContent" class="text-gray-400 hover:text-gray-500 transition duration-150 ease-in-out">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
            
        <form id="editContentForm" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PATCH')
            
            <div class="space-y-4">
                <!-- Position -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                            </svg>
                            Position *
                        </span>
                    </label>
                    <input type="number" id="edit_position" name="position" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-yellow-500 focus:border-yellow-500" required>
                </div>

                <!-- Titre -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Titre *
                        </span>
                    </label>
                    <input type="text" id="edit_title" name="title" class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-yellow-500 focus:border-yellow-500" required>
                </div>

                <!-- Durée (pour les vidéos) -->
                <div id="editDurationField" style="display: none;">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Durée (secondes)
                        </span>
                    </label>
                    <input type="number" id="edit_duration" name="duration" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-yellow-500 focus:border-yellow-500">
                </div>

                <!-- Aperçu gratuit -->
                <div class="flex items-center space-x-3">
                    <input type="checkbox" id="edit_is_preview" name="is_preview" value="1" class="rounded border-gray-300 text-yellow-600 focus:ring-yellow-500 h-5 w-5">
                    <label class="text-sm font-medium text-gray-700 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        Aperçu gratuit
                    </label>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6 pt-4 border-t border-gray-200">
                <button type="button" 
                        class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-lg shadow-sm transition duration-150 ease-in-out flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Annuler
                </button>
                <button type="submit" 
                        class="bg-yellow-600 hover:bg-yellow-700 text-white font-semibold py-2 px-4 rounded-lg shadow-sm transition duration-150 ease-in-out flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Modifier
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const addContentBtn = document.getElementById('addContentBtn');
    const addContentModal = document.getElementById('addContentModal');
    const cancelAddContent = document.getElementById('cancelAddContent');
    const typeSelect = document.getElementById('type');
    const durationField = document.getElementById('durationField');

    // Afficher le modal
    addContentBtn.addEventListener('click', function() {
        console.log('Bouton "Ajouter du contenu" cliqué');
        addContentModal.classList.remove('hidden');
        console.log('Modal affiché');
    });

    // Afficher le modal automatiquement s'il y a des erreurs de validation
    @if($errors->any())
        addContentModal.classList.remove('hidden');
    @endif

    // Masquer le modal
    cancelAddContent.addEventListener('click', function() {
        addContentModal.classList.add('hidden');
    });

    // Masquer le modal en cliquant en dehors
    addContentModal.addEventListener('click', function(e) {
        if (e.target === addContentModal) {
            addContentModal.classList.add('hidden');
        }
    });

    // Afficher/masquer le champ durée selon le type
    typeSelect.addEventListener('change', function() {
        const fileHelp = document.getElementById('fileHelp');
        const fileError = document.getElementById('fileError');
        
        if (this.value === 'video') {
            durationField.style.display = 'block';
            fileHelp.innerHTML = 'Vidéos acceptées: MP4, AVI, MOV, WMV, FLV, WEBM (max: 100MB)';
        } else if (this.value === 'document') {
            durationField.style.display = 'none';
            fileHelp.innerHTML = 'Documents acceptés: PDF, DOC, DOCX, PPT, PPTX (max: 10MB)';
        } else {
            durationField.style.display = 'none';
            fileHelp.innerHTML = 'Vidéos: MP4, AVI, MOV, WMV, FLV, WEBM (max: 100MB)<br>Documents: PDF, DOC, DOCX, PPT, PPTX (max: 10MB)';
        }
        
        // Clear any previous error
        fileError.classList.add('hidden');
        fileError.textContent = '';
    });

    // Validation du fichier en temps réel
    const fileInput = document.getElementById('file');
    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        const type = typeSelect.value;
        const fileError = document.getElementById('fileError');
        
        if (!file || !type) return;
        
        const extension = file.name.split('.').pop().toLowerCase();
        const fileSize = file.size;
        
        let isValid = true;
        let errorMessage = '';
        
        if (type === 'video') {
            const allowedExtensions = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm'];
            if (!allowedExtensions.includes(extension)) {
                isValid = false;
                errorMessage = 'Format vidéo non supporté. Utilisez: ' + allowedExtensions.join(', ');
            } else if (fileSize > 100 * 1024 * 1024) {
                isValid = false;
                errorMessage = 'Le fichier vidéo est trop volumineux (max: 100MB)';
            }
        } else if (type === 'document') {
            const allowedExtensions = ['pdf', 'doc', 'docx', 'ppt', 'pptx'];
            if (!allowedExtensions.includes(extension)) {
                isValid = false;
                errorMessage = 'Format document non supporté. Utilisez: ' + allowedExtensions.join(', ');
            } else if (fileSize > 10 * 1024 * 1024) {
                isValid = false;
                errorMessage = 'Le document est trop volumineux (max: 10MB)';
            }
        }
        
        if (!isValid) {
            fileError.textContent = errorMessage;
            fileError.classList.remove('hidden');
            this.value = ''; // Clear the invalid file
        } else {
            fileError.classList.add('hidden');
            fileError.textContent = '';
        }
    });

    // ===== EDIT CONTENT FUNCTIONALITY =====
    const editContentModal = document.getElementById('editContentModal');
    const editContentForm = document.getElementById('editContentForm');
    const cancelEditContent = document.getElementById('cancelEditContent');
    const editPositionInput = document.getElementById('edit_position');
    const editDurationInput = document.getElementById('edit_duration');
    const editDurationField = document.getElementById('editDurationField');
    const editIsPreviewCheckbox = document.getElementById('edit_is_preview');

    // Handle edit content button clicks
    document.addEventListener('click', function(e) {
        if (e.target.closest('.edit-content-btn')) {
            const editBtn = e.target.closest('.edit-content-btn');
            const contentId = editBtn.dataset.id;
            
            // Find the content item with data attributes
            const contentItem = editBtn.closest('.content-item');
            
            if (contentItem) {
                // Extract content data from data attributes
                const position = contentItem.dataset.position;
                const type = contentItem.dataset.type;
                const duration = contentItem.dataset.duration;
                const isPreview = contentItem.dataset.isPreview === '1';
                const title = contentItem.dataset.title;
                
                // Populate the form
                editPositionInput.value = position || '';
                editDurationInput.value = duration || '';
                editIsPreviewCheckbox.checked = isPreview;
                document.getElementById('edit_title').value = title || '';
                
                // Show/hide duration field based on content type
                if (type === 'video') {
                    editDurationField.style.display = 'block';
                } else {
                    editDurationField.style.display = 'none';
                }
                
                // Set the form action URL
                editContentForm.action = `{{ url('courses/' . $course->id . '/contents') }}/${contentId}`;
                
                // Show the modal
                editContentModal.classList.remove('hidden');
            }
        }
    });

    // Handle cancel edit content
    cancelEditContent.addEventListener('click', function() {
        editContentModal.classList.add('hidden');
    });

    // Hide edit modal when clicking outside
    editContentModal.addEventListener('click', function(e) {
        if (e.target === editContentModal) {
            editContentModal.classList.add('hidden');
        }
    });
});

// === TEACHER RESPONSE FUNCTIONALITY ===
function showTeacherResponseFormInline(ratingId) {
    document.getElementById(`teacher-response-form-inline-${ratingId}`).classList.remove('hidden');
}

function hideTeacherResponseFormInline(ratingId) {
    document.getElementById(`teacher-response-form-inline-${ratingId}`).classList.add('hidden');
}

function editTeacherResponseInline(ratingId) {
    document.getElementById(`edit-teacher-response-inline-${ratingId}`).classList.remove('hidden');
}

function cancelEditTeacherResponseInline(ratingId) {
    document.getElementById(`edit-teacher-response-inline-${ratingId}`).classList.add('hidden');
}
</script>
@endsection 