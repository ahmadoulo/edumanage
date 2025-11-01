@extends('layouts.app')

@section('title', 'Recommandations pour ' . $student->first_name . ' ' . $student->last_name)

@section('content')
<div class="min-h-screen bg-gray-100 pt-16 md:pt-20 md:ml-64 px-4 sm:px-6 lg:px-8">
    <div class="container mx-auto px-4 py-6 max-w-5xl">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Recommandations pour {{ $student->first_name }} {{ $student->last_name }}</h1>
                <p class="text-gray-600 mt-2">Conseils et stratégies personnalisés pour améliorer les résultats</p>
            </div>
            <a href="{{ route('recommendations.index') }}" class="flex items-center bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Retour
            </a>
        </div>

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="p-6 border-b border-gray-200 bg-gradient-to-r from-purple-50 to-indigo-50">
                <div class="flex items-center">
                    <div class="h-16 w-16 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 font-bold text-2xl">
                        {{ strtoupper(substr($student->first_name, 0, 1)) }}
                    </div>
                    <div class="ml-4">
                        <h2 class="text-xl font-bold text-gray-800">{{ $student->first_name }} {{ $student->last_name }}</h2>
                        <p class="text-gray-600">{{ $student->schoolClass->name ?? 'Classe non assignée' }}</p>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Notes récentes par matière</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($grades as $grade)
                            <div class="border rounded-lg overflow-hidden">
                                <div class="p-4 {{ $grade->grade >= 15 ? 'bg-green-50' : ($grade->grade < 10 ? 'bg-red-50' : 'bg-blue-50') }}">
                                    <div class="flex justify-between items-center">
                                        <span class="font-medium text-gray-800">{{ $grade->subject->name }}</span>
                                        <span class="text-xl font-bold {{ $grade->grade >= 15 ? 'text-green-600' : ($grade->grade < 10 ? 'text-red-600' : 'text-blue-600') }}">
                                            {{ number_format($grade->grade, 1) }}/20
                                        </span>
                                    </div>
                                    <div class="text-sm text-gray-600 mt-1">
                                        Coefficient: {{ $grade->subject->coefficient ?? 1 }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-8">
                    <div class="flex items-center mb-4">
                        <div class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 mr-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Recommandations personnalisées</h3>
                    </div>

                    @if($recommendations)
                        <div class="prose prose-indigo max-w-none bg-white p-6 rounded-lg border border-gray-200">
                            {!! Illuminate\Support\Str::markdown($recommendations) !!}
                        </div>
                    @else
                        <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200 text-yellow-700">
                            <p>Impossible de générer des recommandations pour le moment. Veuillez réessayer plus tard.</p>
                        </div>
                    @endif
                </div>

                @hasrole('admin|teacher')
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="flex justify-end">
                        <a href="{{ route('recommendations.create') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            Générer de nouvelles recommandations
                        </a>
                    </div>
                </div>
                @endhasrole
            </div>
        </div>
    </div>
</div>
@endsection
