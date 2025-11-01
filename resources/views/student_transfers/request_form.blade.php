@extends('layouts.app')

@section('title', 'Demander un Transfert d\'Élève')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Demander un Transfert d'Élève</h1>
            <p class="text-gray-600 mt-2">Demander le transfert d'un élève vers votre école</p>
        </div>
        <a href="{{ route('student_transfers.global_search') }}" class="flex items-center bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Retour à la recherche
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6">
        <div class="mb-8 bg-indigo-50 p-4 rounded-lg border border-indigo-100">
            <h2 class="text-xl font-semibold text-indigo-800 mb-2 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Informations importantes
            </h2>
            <p class="text-indigo-700 mb-2">
                Vous êtes sur le point de demander le transfert de l'élève <strong>{{ $student->first_name }} {{ $student->last_name }}</strong>
                de l'école <strong>{{ $student->school->name }}</strong> vers votre école <strong>{{ $currentSchool->name }}</strong>.
            </p>
            <p class="text-indigo-700">
                Cette demande sera envoyée à l'école actuelle de l'élève pour approbation. Si elle est approuvée,
                toutes les données de l'élève (notes, bulletins, informations des parents) seront transférées vers votre école.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                <h3 class="text-lg font-medium text-gray-800 mb-2">Informations de l'élève</h3>
                <div class="space-y-2">
                    <div class="flex">
                        <span class="font-medium text-gray-600 w-32">Matricule:</span>
                        <span class="text-gray-800">{{ $student->matricule }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-medium text-gray-600 w-32">Nom:</span>
                        <span class="text-gray-800">{{ $student->first_name }} {{ $student->last_name }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-medium text-gray-600 w-32">École actuelle:</span>
                        <span class="text-gray-800">{{ $student->school->name }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-medium text-gray-600 w-32">Classe:</span>
                        <span class="text-gray-800">{{ $student->schoolClass->name ?? 'Non assigné' }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                <h3 class="text-lg font-medium text-gray-800 mb-2">École de destination</h3>
                <div class="space-y-2">
                    <div class="flex">
                        <span class="font-medium text-gray-600 w-32">Nom:</span>
                        <span class="text-gray-800">{{ $currentSchool->name }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-medium text-gray-600 w-32">Adresse:</span>
                        <span class="text-gray-800">{{ $currentSchool->address ?? 'Non spécifiée' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('student_transfers.request_transfer') }}" method="POST">
            @csrf
            <input type="hidden" name="student_id" value="{{ $student->id }}">
            <!-- Ajout d'un champ caché pour le matricule au cas où l'ID ne serait pas correctement récupéré -->
            <input type="hidden" name="matricule" value="{{ $student->matricule }}">

            <div class="mb-6">
                <label for="reason" class="block text-sm font-medium text-gray-700 mb-1">Raison de la demande de transfert <span class="text-red-500">*</span></label>
                <textarea
                    name="reason"
                    id="reason"
                    rows="4"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Veuillez expliquer pourquoi vous souhaitez que cet élève soit transféré à votre école"
                    required
                >{{ old('reason') }}</textarea>
                <p class="mt-1 text-xs text-gray-500">Cette information sera visible par l'école actuelle de l'élève.</p>
                @error('reason')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end space-x-3 mt-6 pt-4 border-t">
                <a href="{{ route('student_transfers.global_search') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200 transition duration-200">Annuler</a>
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 transition duration-200 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                    </svg>
                    Soumettre la demande de transfert
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
