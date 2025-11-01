@extends('layouts.app')

@section('title', 'Recherche Globale d\'Élèves')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Recherche Globale d'Élèves</h1>
            <p class="text-gray-600 mt-2">Recherchez des élèves dans toutes les écoles par matricule pour demander un transfert</p>
        </div>
        <a href="{{ route('student_transfers.index') }}" class="flex items-center bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Retour aux transferts
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6">
        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-blue-700">
                        <strong>Conseils de recherche:</strong>
                    </p>
                    <ul class="list-disc ml-5 mt-1 text-sm text-blue-700">
                        <li>Vous pouvez rechercher par matricule complet (ex: MOH-2025-0001-451)</li>
                        <li>Ou par partie du matricule (ex: MOH-2025 ou juste 2025)</li>
                        <li>La recherche n'est pas sensible à la casse (majuscules/minuscules)</li>
                    </ul>
                </div>
            </div>
        </div>

        <form action="{{ route('student_transfers.search_students') }}" method="POST" class="mb-8">
            @csrf
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-grow">
                    <label for="matricule" class="block text-sm font-medium text-gray-700 mb-1">Matricule de l'élève</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input
                            type="text"
                            id="matricule"
                            name="matricule"
                            value="{{ $matricule ?? '' }}"
                            class="pl-10 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="Entrez le matricule complet ou partiel de l'élève"
                            required
                            autocomplete="off"
                        >
                    </div>
                    @error('matricule')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex items-end">
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 transition duration-200 flex items-center h-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Rechercher
                    </button>
                </div>
            </div>
        </form>

        @if(isset($students))
            <div class="border-t border-gray-200 pt-4">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Résultats de la recherche</h2>

                @if($students->isEmpty())
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-yellow-700">
                                    Aucun élève trouvé avec le matricule "<strong>{{ $matricule }}</strong>".
                                </p>
                                <p class="text-sm text-yellow-700 mt-2">
                                    Suggestions:
                                    <ul class="list-disc ml-5 mt-1">
                                        <li>Vérifiez que le matricule est correctement saisi</li>
                                        <li>Essayez de rechercher une partie du matricule (ex: le préfixe ou l'année)</li>
                                        <li>Contactez l'administrateur si vous êtes sûr que le matricule existe</li>
                                    </ul>
                                </p>
                            </div>
                        </div>
                    </div>

                    @if(isset($debugInfo))
                        <div class="mt-8 p-4 border border-gray-300 rounded-md bg-gray-50">
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Informations de débogage</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-2 py-1 font-medium">Terme recherché:</td>
                                        <td class="px-2 py-1">{{ $debugInfo['search_term'] }}</td>
                                    </tr>
                                    <tr>
                                        <td class="px-2 py-1 font-medium">Nombre total d'élèves dans la base de données:</td>
                                        <td class="px-2 py-1">{{ $debugInfo['total_students_in_db'] }}</td>
                                    </tr>
                                    <tr>
                                        <td class="px-2 py-1 font-medium">Correspondance exacte trouvée:</td>
                                        <td class="px-2 py-1">{{ $debugInfo['exact_match_found'] ? 'Oui' : 'Non' }}</td>
                                    </tr>
                                    @if(isset($debugInfo['case_insensitive_count']))
                                        <tr>
                                            <td class="px-2 py-1 font-medium">Résultats de recherche insensible à la casse:</td>
                                            <td class="px-2 py-1">{{ $debugInfo['case_insensitive_count'] }}</td>
                                        </tr>
                                    @endif
                                    @if(isset($debugInfo['like_search_count']))
                                        <tr>
                                            <td class="px-2 py-1 font-medium">Résultats de recherche LIKE:</td>
                                            <td class="px-2 py-1">{{ $debugInfo['like_search_count'] }}</td>
                                        </tr>
                                    @endif
                                    @if(isset($debugInfo['parts_search_count']))
                                        <tr>
                                            <td class="px-2 py-1 font-medium">Résultats de recherche par parties:</td>
                                            <td class="px-2 py-1">{{ $debugInfo['parts_search_count'] }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>

                            <h4 class="text-md font-semibold text-gray-800 mt-4 mb-2">Exemples d'élèves dans la base de données:</h4>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead>
                                        <tr class="bg-gray-100">
                                            <th class="px-2 py-1 text-left">ID</th>
                                            <th class="px-2 py-1 text-left">Matricule</th>
                                            <th class="px-2 py-1 text-left">Nom</th>
                                            <th class="px-2 py-1 text-left">École ID</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($debugInfo['sample_students'] as $sample)
                                            <tr>
                                                <td class="px-2 py-1">{{ $sample['id'] }}</td>
                                                <td class="px-2 py-1">{{ $sample['matricule'] }}</td>
                                                <td class="px-2 py-1">{{ $sample['first_name'] }} {{ $sample['last_name'] }}</td>
                                                <td class="px-2 py-1">{{ $sample['school_id'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matricule</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">École actuelle</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Classe</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($students as $student)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $student->matricule }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $student->first_name }} {{ $student->last_name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $student->school->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $student->schoolClass->name ?? 'Non assigné' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            @if($student->is_current_school)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    Déjà dans votre école
                                                </span>
                                            @else
                                                <form action="{{ route('student_transfers.request_form', $student->matricule) }}" method="GET" class="inline">
                                                    <button type="submit" class="text-indigo-600 hover:text-indigo-900 flex items-center">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                                                        </svg>
                                                        Demander un transfert
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
