@extends('layouts.app')

@section('title', 'Détails de la demande d\'inscription')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <!-- Header -->
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Demande d'inscription #{{ $enrollmentRequest->id }}</h2>
                        <div class="flex items-center mt-2 space-x-4">
                            @if($enrollmentRequest->isPending())
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                    </svg>
                                    En attente
                                </span>
                            @elseif($enrollmentRequest->isApproved())
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Approuvée
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                    Rejetée
                                </span>
                            @endif
                            
                            <span class="text-sm text-gray-500">
                                Demande créée le {{ $enrollmentRequest->created_at->format('d/m/Y à H:i') }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.course-enrollment-requests.index') }}" 
                           class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded">
                            Retour à la liste
                        </a>
                    </div>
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

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Main Content -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Student Information -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-blue-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                                Informations de l'étudiant
                            </h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Nom complet</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $enrollmentRequest->user->name }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Email</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $enrollmentRequest->user->email }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Date d'inscription</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $enrollmentRequest->user->created_at->format('d/m/Y') }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Rôle</label>
                                    <p class="mt-1 text-sm text-gray-900">
                                        @if($enrollmentRequest->user->hasRole('student'))
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                Étudiant
                                            </span>
                                        @else
                                            {{ $enrollmentRequest->user->getRoleNames()->first() }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Course Information -->
                        <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-green-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Informations du cours
                            </h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700">Titre du cours</label>
                                    <p class="mt-1 text-lg font-medium text-gray-900">{{ $enrollmentRequest->course->title }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Prix</label>
                                    <p class="mt-1 text-sm text-gray-900">
                                        @if($enrollmentRequest->course->price == 0)
                                            <span class="text-green-600 font-medium">Gratuit</span>
                                        @else
                                            <span class="text-blue-600 font-medium">{{ $enrollmentRequest->course->price }} DH</span>
                                        @endif
                                    </p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Professeur</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $enrollmentRequest->course->teacher->name }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Catégorie</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $enrollmentRequest->course->category->name }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Nombre de contenus</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $enrollmentRequest->course->contents->count() }} contenus</p>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700">Description</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $enrollmentRequest->course->description }}</p>
                            </div>
                            
                            <div class="mt-4">
                                <a href="{{ route('courses.view', $enrollmentRequest->course) }}" 
                                   target="_blank"
                                   class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-green-700 bg-green-100 hover:bg-green-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-2M14 4h6m0 0v6m0-6L10 14"></path>
                                    </svg>
                                    Voir le cours
                                </a>
                            </div>
                        </div>

                        <!-- Student Message -->
                        @if($enrollmentRequest->student_message)
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                                <h3 class="text-lg font-semibold text-yellow-900 mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"></path>
                                    </svg>
                                    Message de l'étudiant
                                </h3>
                                <div class="bg-white p-4 rounded border">
                                    <p class="text-gray-900">{{ $enrollmentRequest->student_message }}</p>
                                </div>
                            </div>
                        @endif

                        <!-- Admin Response -->
                        @if($enrollmentRequest->admin_message)
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 13V5a2 2 0 00-2-2H4a2 2 0 00-2 2v8a2 2 0 002 2h3l3 3 3-3h3a2 2 0 002-2zM5 7a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1zm1 3a1 1 0 100 2h3a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                    </svg>
                                    Réponse de l'administrateur
                                </h3>
                                <div class="bg-white p-4 rounded border">
                                    <p class="text-gray-900">{{ $enrollmentRequest->admin_message }}</p>
                                </div>
                                @if($enrollmentRequest->approver)
                                    <p class="text-sm text-gray-600 mt-2">
                                        Par: {{ $enrollmentRequest->approver->name }} • 
                                        {{ $enrollmentRequest->approved_at ? $enrollmentRequest->approved_at->format('d/m/Y à H:i') : $enrollmentRequest->rejected_at->format('d/m/Y à H:i') }}
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Actions Sidebar -->
                    <div class="lg:col-span-1">
                        <div class="bg-white border border-gray-200 rounded-lg p-6 sticky top-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions</h3>
                            
                            @if($enrollmentRequest->isPending())
                                <!-- Approve Form -->
                                <form action="{{ route('admin.course-enrollment-requests.approve', $enrollmentRequest) }}" method="POST" class="mb-4">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="admin_message_approve" class="block text-sm font-medium text-gray-700 mb-2">
                                            Message d'approbation (optionnel)
                                        </label>
                                        <textarea name="admin_message" id="admin_message_approve" rows="3" 
                                                  placeholder="Message pour l'étudiant..."
                                                  class="w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500 text-sm"></textarea>
                                    </div>
                                    <button type="submit" 
                                            class="w-full bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-md mb-2">
                                        <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        Approuver la demande
                                    </button>
                                </form>

                                <!-- Reject Form -->
                                <form action="{{ route('admin.course-enrollment-requests.reject', $enrollmentRequest) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="admin_message_reject" class="block text-sm font-medium text-gray-700 mb-2">
                                            Raison du rejet
                                        </label>
                                        <textarea name="admin_message" id="admin_message_reject" rows="3" 
                                                  placeholder="Expliquez pourquoi la demande est rejetée..."
                                                  class="w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 text-sm"></textarea>
                                    </div>
                                    <button type="submit" 
                                            class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-md">
                                        <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        Rejeter la demande
                                    </button>
                                </form>
                            @else
                                <div class="text-center py-4">
                                    <p class="text-gray-600 mb-2">Cette demande a déjà été traitée.</p>
                                    @if($enrollmentRequest->isApproved())
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                            ✅ Approuvée
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                            ❌ Rejetée
                                        </span>
                                    @endif
                                </div>
                            @endif

                            <!-- Quick Info -->
                            <div class="mt-6 pt-6 border-t border-gray-200">
                                <h4 class="text-sm font-medium text-gray-900 mb-3">Informations rapides</h4>
                                <dl class="space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <dt class="text-gray-600">Demande #:</dt>
                                        <dd class="text-gray-900">{{ $enrollmentRequest->id }}</dd>
                                    </div>
                                    <div class="flex justify-between">
                                        <dt class="text-gray-600">Créée le:</dt>
                                        <dd class="text-gray-900">{{ $enrollmentRequest->created_at->format('d/m/Y') }}</dd>
                                    </div>
                                    @if($enrollmentRequest->approved_at || $enrollmentRequest->rejected_at)
                                        <div class="flex justify-between">
                                            <dt class="text-gray-600">Traitée le:</dt>
                                            <dd class="text-gray-900">
                                                {{ ($enrollmentRequest->approved_at ?? $enrollmentRequest->rejected_at)->format('d/m/Y') }}
                                            </dd>
                                        </div>
                                    @endif
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 