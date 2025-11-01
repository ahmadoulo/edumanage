@extends('layouts.app')

@section('title', 'Recommandations Personnalisées')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-4 md:mb-0">Recommandations personnalisées</h1>

        @if(Auth::user()->hasRole('admin') || Auth::user()->hasRole('teacher'))
            <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-2">
                <a href="{{ route('recommendations.create') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:border-green-700 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Ajouter une recommandation
                </a>

                <form action="{{ route('recommendations.generate-ai') }}" method="POST" class="inline-flex">
                    @csrf
                    <input type="hidden" name="student_id" value="{{ $student ? $student->id : '' }}">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 focus:outline-none focus:border-blue-700 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        Générer avec IA
                    </button>
                </form>
            </div>
        @endif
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

    @if(count($students) > 0)
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-700 mb-4">Sélectionner un élève</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($students as $s)
                    <a href="{{ route('recommendations.index', ['student_id' => $s->id]) }}"
                       class="block p-4 border rounded-lg hover:bg-gray-50 transition-colors {{ $student && $student->id == $s->id ? 'bg-green-50 border-green-500' : 'border-gray-200' }}">
                        <div class="flex items-center">
                            @if($s->image)
                                <img src="{{ asset('storage/' . $s->image) }}" alt="{{ $s->first_name }}" class="w-10 h-10 rounded-full object-cover mr-3">
                            @else
                                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold mr-3">
                                    {{ strtoupper(substr($s->first_name, 0, 1)) }}{{ strtoupper(substr($s->last_name, 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <h3 class="font-medium text-gray-800">{{ $s->first_name }} {{ $s->last_name }}</h3>
                                <p class="text-sm text-gray-500">{{ $s->schoolClass->name ?? 'Aucune classe' }}</p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if($student)
        <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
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
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Recommandations</h3>

                @if(count($recommendations) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($recommendations as $recommendation)
                            <div class="border rounded-lg overflow-hidden hover:shadow-md transition-shadow {{ $recommendation->is_completed ? 'bg-green-50 border-green-200' : 'bg-white border-gray-200' }}">
                                <div class="p-4 border-b {{ $recommendation->is_completed ? 'border-green-200' : 'border-gray-200' }}">
                                    <div class="flex justify-between items-start">
                                        <h4 class="font-semibold text-gray-800">{{ $recommendation->title }}</h4>
                                        <span class="px-2 py-1 text-xs rounded-full {{ $recommendation->is_completed ? 'bg-green-200 text-green-800' : 'bg-blue-200 text-blue-800' }}">
                                            {{ $recommendation->is_completed ? 'Terminé' : 'À faire' }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-500 mt-1">
                                        @if($recommendation->subject)
                                            <span class="font-medium">{{ $recommendation->subject->name }}</span> -
                                        @endif
                                        <span class="capitalize">{{ $recommendation->type }}</span>
                                    </p>
                                </div>
                                <div class="p-4">
                                    <p class="text-gray-600 text-sm mb-4">{{ Str::limit($recommendation->description, 100) }}</p>
                                    <div class="flex justify-between items-center">
                                        <a href="{{ route('recommendations.show', $recommendation->id) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                            Voir les détails
                                        </a>

                                        @if(!$recommendation->is_completed)
                                            <form action="{{ route('recommendations.complete', $recommendation->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="text-green-600 hover:text-green-800 text-sm font-medium">
                                                    Marquer comme terminé
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('recommendations.uncomplete', $recommendation->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="text-yellow-600 hover:text-yellow-800 text-sm font-medium">
                                                    Marquer comme non terminé
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-gray-50 rounded-lg p-6 text-center">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-700 mb-2">Aucune recommandation disponible</h3>
                        <p class="text-gray-500 mb-4">Cet élève n'a pas encore de recommandations personnalisées.</p>

                        @if(Auth::user()->hasRole('admin') || Auth::user()->hasRole('teacher'))
                            <div class="flex flex-col sm:flex-row justify-center space-y-2 sm:space-y-0 sm:space-x-2">
                                <a href="{{ route('recommendations.create', ['student_id' => $student->id]) }}" class="inline-flex items-center justify-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:border-green-700 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    Ajouter manuellement
                                </a>

                                <form action="{{ route('recommendations.generate-ai') }}" method="POST" class="inline-flex">
                                    @csrf
                                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                                    <button type="submit" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 focus:outline-none focus:border-blue-700 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                                        Générer avec IA
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-700 mb-2">Aucun élève sélectionné</h3>
            <p class="text-gray-500">Veuillez sélectionner un élève pour voir ses recommandations personnalisées.</p>
        </div>
    @endif
</div>
@endsection


