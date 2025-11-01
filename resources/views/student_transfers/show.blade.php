@extends('layouts.app')

@section('title', 'Détails du Transfert')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Détails du Transfert</h1>
            @if($studentTransfer->student)
                <div class="mt-2 flex items-center">
                    <span class="text-xl text-blue-600 font-semibold">{{ $studentTransfer->student->first_name }} {{ $studentTransfer->student->last_name }}</span>
                    <span class="ml-3 bg-blue-100 text-blue-800 text-sm font-semibold px-3 py-1 rounded-full">
                        Matricule: {{ $studentTransfer->student->matricule ?? 'Non défini' }}
                    </span>
                    @if($studentTransfer->student->user_id)
                        <a href="{{ route('user.transfers', $studentTransfer->student->user_id) }}" class="ml-3 bg-indigo-100 text-indigo-800 text-sm font-semibold px-3 py-1 rounded-full flex items-center hover:bg-indigo-200 transition duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            Historique des transferts
                        </a>
                    @endif
                </div>
            @else
                <div class="mt-2 flex items-center">
                    <span class="text-xl text-red-600 font-semibold">Élève supprimé</span>
                    <span class="ml-3 bg-red-100 text-red-800 text-sm font-semibold px-3 py-1 rounded-full">
                        Matricule: Non disponible
                    </span>
                </div>
            @endif
        </div>
        <a href="{{ route('student_transfers.index') }}" class="flex items-center bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Retour
        </a>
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

    <!-- Bannière de statut -->
    @if($studentTransfer->status == 'pending')
        <div class="bg-yellow-50 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6 flex justify-between items-center">
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-bold">Statut du transfert: En attente</span>
            </div>
            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                En attente d'approbation
            </span>
        </div>
    @elseif($studentTransfer->status == 'approved')
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 flex justify-between items-center">
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-bold">Statut du transfert: Approuvé</span>
            </div>
            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                En attente de finalisation
            </span>
        </div>
    @elseif($studentTransfer->status == 'rejected')
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 flex justify-between items-center">
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-bold">Statut du transfert: Rejeté</span>
            </div>
            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                Transfert rejeté
            </span>
        </div>
    @elseif($studentTransfer->status == 'completed')
        <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 flex justify-between items-center">
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span class="font-bold">Statut du transfert: Complété</span>
            </div>
            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                Transfert finalisé
            </span>
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden mb-6">
        <div class="p-6 bg-gray-50 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Informations du transfert</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-md font-semibold text-gray-700 mb-3">Informations de l'élève</h3>
                    <div class="border rounded-lg overflow-hidden">
                        <div class="px-4 py-3 bg-gray-50 border-b">
                            @if($studentTransfer->student)
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-bold text-lg text-gray-800">{{ $studentTransfer->student->first_name }} {{ $studentTransfer->student->last_name }}</p>
                                        @if($studentTransfer->student->user_id)
                                            <a href="{{ route('user.transfers', $studentTransfer->student->user_id) }}" class="text-xs text-indigo-600 hover:text-indigo-800 flex items-center mt-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                                </svg>
                                                Voir tous les transferts de cet élève
                                            </a>
                                        @endif
                                    </div>
                                    <span class="bg-blue-100 text-blue-800 text-sm font-semibold px-3 py-1 rounded-full">
                                        Matricule: {{ $studentTransfer->student->matricule ?? 'Non défini' }}
                                    </span>
                                </div>
                            @else
                                <div class="flex items-center justify-between">
                                    <p class="font-bold text-lg text-red-500">Élève supprimé</p>
                                    <span class="bg-red-100 text-red-800 text-sm font-semibold px-3 py-1 rounded-full">
                                        Matricule: Non disponible
                                    </span>
                                </div>
                            @endif
                        </div>
                        <div class="p-4 space-y-2">
                            @if($studentTransfer->student)
                                <div class="flex items-center space-x-2 mb-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                                    </svg>
                                    <p class="text-sm font-medium text-gray-700">Matricule: <span class="text-blue-600">{{ $studentTransfer->student->matricule ?? 'Non défini' }}</span></p>
                                </div>
                            @endif
                            <p class="text-sm text-gray-600">
                                <span class="font-medium">Email:</span>
                                @if($studentTransfer->student && $studentTransfer->student->user)
                                    {{ $studentTransfer->student->user->email }}
                                @else
                                    Non disponible
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="text-md font-semibold text-gray-700 mb-3">Informations du transfert</h3>
                    <div class="border rounded-lg overflow-hidden">
                        <div class="px-4 py-3 bg-gray-50 border-b">
                            <p class="font-medium text-gray-800">Détails</p>
                        </div>
                        <div class="p-4 space-y-2">
                            <p class="text-sm text-gray-600">
                                <span class="font-medium">École d'origine:</span> {{ $studentTransfer->fromSchool->name }}
                                @if($studentTransfer->status == 'pending')
                                    <span class="ml-1 text-xs text-blue-600 font-medium">(Seule cette école peut approuver ou rejeter le transfert)</span>
                                @elseif($studentTransfer->status == 'approved')
                                    <span class="ml-1 text-xs text-green-600 font-medium">(Cette école a approuvé le transfert)</span>
                                @endif
                            </p>
                            <p class="text-sm text-gray-600">
                                <span class="font-medium">École de destination:</span> {{ $studentTransfer->toSchool->name }}
                                @if($studentTransfer->status == 'pending')
                                    <span class="ml-1 text-xs text-gray-500">(Cette école recevra l'élève après approbation)</span>
                                @elseif($studentTransfer->status == 'approved')
                                    <span class="ml-1 text-xs text-blue-600 font-medium">(Seule cette école peut finaliser le transfert)</span>
                                @endif
                            </p>
                            <p class="text-sm text-gray-600">
                                <span class="font-medium">Demandé par:</span> {{ $studentTransfer->requestedBy->name }}
                            </p>
                            <p class="text-sm text-gray-600">
                                <span class="font-medium">Date de demande:</span> {{ $studentTransfer->created_at->format('d/m/Y H:i') }}
                            </p>
                            @if($studentTransfer->approved_at)
                                <p class="text-sm text-gray-600">
                                    <span class="font-medium">Date d'approbation:</span> {{ $studentTransfer->approved_at->format('d/m/Y H:i') }}
                                </p>
                                <p class="text-sm text-gray-600">
                                    <span class="font-medium">Approuvé par:</span> {{ $studentTransfer->approvedBy->name ?? 'Non disponible' }}
                                </p>
                            @endif
                            @if($studentTransfer->completed_at)
                                <p class="text-sm text-gray-600">
                                    <span class="font-medium">Date de complétion:</span> {{ $studentTransfer->completed_at->format('d/m/Y H:i') }}
                                </p>
                                <p class="text-sm text-gray-600">
                                    <span class="font-medium">Complété par:</span> {{ $studentTransfer->completedBy->name ?? 'Non disponible' }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <h3 class="text-md font-semibold text-gray-700 mb-3">Raison du transfert</h3>
                <div class="border rounded-lg p-4">
                    <p class="text-sm text-gray-600">{{ $studentTransfer->reason ?? 'Aucune raison fournie' }}</p>
                </div>
            </div>

            @if($studentTransfer->status == 'rejected' && $studentTransfer->rejection_reason)
                <div class="mt-6">
                    <h3 class="text-md font-semibold text-gray-700 mb-3">Raison du rejet</h3>
                    <div class="border rounded-lg p-4 bg-red-50">
                        <p class="text-sm text-red-600">{{ $studentTransfer->rejection_reason }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @if($studentTransfer->status == 'pending')
        @if(Auth::user()->school_id == $studentTransfer->to_school_id)
            <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-6" role="alert">
                <p class="font-medium">Information</p>
                <p>En tant qu'école de destination, vous recevrez l'élève après approbation. Seule l'école d'origine ({{ $studentTransfer->fromSchool->name }}) peut approuver ou rejeter ce transfert.</p>
            </div>
        @elseif(Auth::user()->school_id == $studentTransfer->from_school_id)
            <div class="bg-white shadow-md rounded-lg overflow-hidden mb-6">
                <div class="p-6 bg-gray-50 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800">Actions</h2>
                </div>
                <div class="p-6">
                    <div class="bg-yellow-50 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6" role="alert">
                        <p class="font-medium">Information</p>
                        <p>En tant qu'école d'origine, vous pouvez approuver ou rejeter ce transfert que vous avez initié vers l'école ({{ $studentTransfer->toSchool->name }}).</p>
                    </div>

                    <div class="flex flex-col md:flex-row gap-4">
                        <form action="{{ route('student_transfers.approve', $studentTransfer) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition duration-200 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Approuver le transfert
                            </button>
                        </form>

                        <button type="button" class="flex-1 bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition duration-200 flex items-center justify-center" onclick="document.getElementById('rejectModal').classList.remove('hidden')">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Rejeter le transfert
                        </button>
                    </div>
                </div>
            </div>
        @endif
    @endif

    @if($studentTransfer->status == 'approved')
        @if(Auth::user()->school_id == $studentTransfer->from_school_id)
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                <p class="font-medium">Information</p>
                <p>En tant qu'école d'origine, vous avez initié ce transfert qui a été approuvé. Seule l'école de destination ({{ $studentTransfer->toSchool->name }}) peut le finaliser.</p>
            </div>
        @elseif(Auth::user()->school_id == $studentTransfer->to_school_id)
            <div class="bg-white shadow-md rounded-lg overflow-hidden mb-6">
                <div class="p-6 bg-gray-50 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800">Finaliser le transfert</h2>
                </div>
                <div class="p-6">
                    <div class="bg-yellow-50 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6" role="alert">
                        <p class="font-medium">Information</p>
                        <p>En tant qu'école de destination, vous pouvez finaliser ce transfert. L'école d'origine ({{ $studentTransfer->fromSchool->name }}) a initié cette demande et vous l'avez approuvée.</p>
                    </div>

                    <form action="{{ route('student_transfers.complete', $studentTransfer) }}" method="POST">
                        @csrf
                        <p class="text-gray-600 mb-4">En finalisant ce transfert, l'élève sera transféré de {{ $studentTransfer->fromSchool->name }} à {{ $studentTransfer->toSchool->name }}. Cette action est irréversible.</p>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            Finaliser le transfert
                        </button>
                    </form>
                </div>
            </div>
        @endif
    @endif

    <!-- Modal de rejet -->
    <div id="rejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
            <div class="p-6 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Rejeter le transfert</h3>
                <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form action="{{ route('student_transfers.reject', $studentTransfer) }}" method="POST">
                @csrf
                <div class="p-6">
                    <label for="rejection_reason" class="block text-sm font-medium text-gray-700 mb-1">Raison du rejet</label>
                    <textarea name="rejection_reason" id="rejection_reason" rows="4" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500" required></textarea>
                    <p class="mt-1 text-xs text-gray-500">Veuillez expliquer la raison du rejet de cette demande de transfert.</p>
                </div>
                <div class="px-6 py-3 bg-gray-50 border-t flex justify-end">
                    <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200 transition duration-200 mr-2">Annuler</button>
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition duration-200">Confirmer le rejet</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
