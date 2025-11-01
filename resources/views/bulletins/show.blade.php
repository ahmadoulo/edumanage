@extends('layouts.app')

@section('title', 'Bulletin Scolaire')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Bulletin Scolaire</h1>
        <div class="flex space-x-2">
            <a href="{{ route('bulletins.pdf', $bulletin) }}" class="flex items-center bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                Télécharger PDF
            </a>
            @hasrole('admin|teacher')
                <a href="{{ route('bulletins.edit', $bulletin) }}" class="flex items-center bg-yellow-500 text-white px-4 py-2 rounded-md hover:bg-yellow-600 transition duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Modifier
                </a>
            @endhasrole
            <a href="{{ route('bulletins.index') }}" class="flex items-center bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Retour
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-md">
            <div class="flex items-center">
                <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg p-6 mb-8">
        <div class="flex justify-between items-center mb-6 border-b pb-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $bulletin->student->first_name }} {{ $bulletin->student->last_name }}</h2>
                <p class="text-gray-600">Classe: {{ $bulletin->schoolClass->name }}</p>
            </div>
            <div class="text-right">
                <p class="text-gray-600">{{ $bulletin->term == 'First' ? 'Premier Trimestre' : ($bulletin->term == 'Second' ? 'Deuxième Trimestre' : ($bulletin->term == 'Third' ? 'Troisième Trimestre' : 'Bulletin Annuel')) }}</p>
                <p class="text-gray-600">Année Scolaire: {{ $bulletin->academic_year }}</p>
                <p class="text-gray-600">Date d'émission: {{ $bulletin->issue_date->format('d/m/Y') }}</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matière</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Note</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Coefficient</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Note Pondérée</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Commentaire</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($bulletin->details as $detail)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $detail->subject->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                @php
                                    $gradeValue = $detail->grade;
                                    $gradeColor = $gradeValue >= 14 ? 'text-green-600 bg-green-100' :
                                                ($gradeValue >= 10 ? 'text-blue-600 bg-blue-100' :
                                                ($gradeValue >= 8 ? 'text-yellow-600 bg-yellow-100' : 'text-red-600 bg-red-100'));
                                @endphp
                                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $gradeColor }}">
                                    {{ number_format($gradeValue, 2) }}/20
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $detail->coefficient }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ number_format($detail->weighted_grade, 2) }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $detail->teacher_comment ?? 'Aucun commentaire' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="3" class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 text-right">Moyenne Générale:</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                            @php
                                $averageValue = $bulletin->average;
                                $averageColor = $averageValue >= 14 ? 'text-green-600 bg-green-100' :
                                            ($averageValue >= 10 ? 'text-blue-600 bg-blue-100' :
                                            ($averageValue >= 8 ? 'text-yellow-600 bg-yellow-100' : 'text-red-600 bg-red-100'));
                            @endphp
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $averageColor }}">
                                {{ number_format($averageValue, 2) }}/20
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            @if($bulletin->teacher_comment)
                <div class="bg-blue-50 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold text-blue-800 mb-2">Commentaire du Professeur Principal</h3>
                    <p class="text-blue-700">{{ $bulletin->teacher_comment }}</p>
                </div>
            @endif

            @if($bulletin->principal_comment)
                <div class="bg-purple-50 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold text-purple-800 mb-2">Commentaire du Directeur</h3>
                    <p class="text-purple-700">{{ $bulletin->principal_comment }}</p>
                </div>
            @endif
        </div>

        @if($bulletin->ai_comment)
            <div class="mt-6 bg-green-50 p-4 rounded-lg">
                <h3 class="text-lg font-semibold text-green-800 mb-2">Commentaire IA</h3>
                <div class="text-green-700 prose">
                    {!! nl2br(e($bulletin->ai_comment)) !!}
                </div>
            </div>
        @else
            @hasrole('admin|teacher')
                <div class="mt-6">
                    <form action="{{ route('bulletins.ai-comment', $bulletin) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition duration-200 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            Générer un commentaire IA
                        </button>
                    </form>
                </div>
            @endhasrole
        @endif
    </div>

    @hasrole('admin|teacher')
        <div class="flex justify-end">
            <form action="{{ route('bulletins.destroy', $bulletin) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="flex items-center bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition duration-200" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce bulletin ?')">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Supprimer ce bulletin
                </button>
            </form>
        </div>
    @endhasrole
</div>
@endsection
