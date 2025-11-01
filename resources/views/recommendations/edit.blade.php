@extends('layouts.app')

@section('title', 'Modifier la recommandation')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Modifier la recommandation</h1>
        <div class="flex space-x-2">
            <a href="{{ route('recommendations.show', $recommendation->id) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 active:bg-gray-700 focus:outline-none focus:border-gray-700 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
            <p>{{ session('error') }}</p>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 bg-gray-50 border-b border-gray-200">
            <div class="flex items-center">
                @if($student->image)
                    <img src="{{ asset('storage/' . $student->image) }}" alt="{{ $student->first_name }}" class="w-16 h-16 rounded-full object-cover mr-4">
                @else
                    <div class="w-16 h-16 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 text-xl font-bold mr-4">
                        {{ strtoupper(substr($student->first_name, 0, 1)) }}{{ strtoupper(substr($student->last_name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <h2 class="text-xl font-bold text-gray-800">{{ $student->first_name }} {{ $student->last_name }}</h2>
                    <p class="text-gray-600">{{ $student->schoolClass->name ?? 'Aucune classe' }}</p>
                </div>
            </div>
        </div>

        <div class="p-6">
            <form action="{{ route('recommendations.update', $recommendation->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                
                <div>
                    <label for="subject_id" class="block text-sm font-medium text-gray-700 mb-1">Matière (optionnel)</label>
                    <select id="subject_id" name="subject_id" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">Aucune matière spécifique</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ $recommendation->subject_id == $subject->id ? 'selected' : '' }}>
                                {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Type de recommandation</label>
                    <select id="type" name="type" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                        <option value="exercise" {{ $recommendation->type == 'exercise' ? 'selected' : '' }}>Exercice</option>
                        <option value="video" {{ $recommendation->type == 'video' ? 'selected' : '' }}>Vidéo</option>
                        <option value="tutor_meeting" {{ $recommendation->type == 'tutor_meeting' ? 'selected' : '' }}>Rencontre avec un tuteur</option>
                        <option value="book" {{ $recommendation->type == 'book' ? 'selected' : '' }}>Livre</option>
                        <option value="online_course" {{ $recommendation->type == 'online_course' ? 'selected' : '' }}>Cours en ligne</option>
                        <option value="practice" {{ $recommendation->type == 'practice' ? 'selected' : '' }}>Pratique</option>
                        <option value="other" {{ $recommendation->type == 'other' ? 'selected' : '' }}>Autre</option>
                    </select>
                </div>
                
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Titre</label>
                    <input type="text" id="title" name="title" value="{{ $recommendation->title }}" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                </div>
                
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea id="description" name="description" rows="3" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>{{ $recommendation->description }}</textarea>
                </div>
                
                <div>
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Contenu détaillé (optionnel)</label>
                    <textarea id="content" name="content" rows="5" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">{{ $recommendation->content }}</textarea>
                    <p class="mt-1 text-sm text-gray-500">Vous pouvez inclure des liens, des exercices spécifiques, ou des instructions détaillées.</p>
                </div>
                
                <div class="flex justify-end space-x-2">
                    <a href="{{ route('recommendations.show', $recommendation->id) }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 active:bg-gray-500 focus:outline-none focus:border-gray-500 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                        Annuler
                    </a>
                    
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 focus:outline-none focus:border-blue-700 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
