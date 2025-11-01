@extends('layouts.app')

@section('title', 'Détails de l\'Abonnement')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-indigo-600">Détails de l'Abonnement</h1>
        <a href="{{ route('subscriptions.index') }}" class="flex items-center text-gray-700 hover:text-purple-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12" />
            </svg>
            Retour à la liste
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Informations principales -->
        <div class="lg:col-span-2">
            <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <div class="flex justify-between items-center">
                        <h2 class="text-xl font-semibold text-gray-800">Informations de l'Abonnement</h2>
                        <span class="px-3 py-1 text-xs rounded-full shadow-sm
                            @if($subscription->status == 'active') bg-green-500 text-white
                            @elseif($subscription->status == 'cancelled') bg-red-500 text-white
                            @else bg-gray-500 text-white @endif">
                            {{ ucfirst($subscription->status) }}
                        </span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">ID de l'abonnement</h3>
                            <p class="text-lg font-semibold text-gray-800">#{{ $subscription->id }}</p>
                        </div>
                        
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Plan</h3>
                            <p class="text-lg font-semibold text-gray-800">{{ ucfirst($subscription->plan) }}</p>
                        </div>
                        
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Montant</h3>
                            <p class="text-lg font-semibold text-gray-800">{{ $subscription->formatted_amount }}</p>
                        </div>
                        
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Méthode de paiement</h3>
                            <p class="text-lg font-semibold text-gray-800">{{ ucfirst($subscription->payment_method) }}</p>
                        </div>
                        
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Date de début</h3>
                            <p class="text-lg font-semibold text-gray-800">{{ $subscription->start_date->format('d/m/Y') }}</p>
                        </div>
                        
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Date de fin</h3>
                            <p class="text-lg font-semibold text-gray-800">
                                @if($subscription->end_date)
                                    {{ $subscription->end_date->format('d/m/Y') }}
                                    @if($subscription->status == 'active' && $subscription->end_date->isFuture())
                                        <span class="text-sm text-gray-500 ml-2">({{ $subscription->end_date->diffForHumans() }})</span>
                                    @endif
                                @else
                                    Illimitée
                                @endif
                            </p>
                        </div>
                        
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Date de création</h3>
                            <p class="text-lg font-semibold text-gray-800">{{ $subscription->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Dernière mise à jour</h3>
                            <p class="text-lg font-semibold text-gray-800">{{ $subscription->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                        
                        @if($subscription->transaction_id)
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">ID de transaction</h3>
                                <p class="text-lg font-semibold text-gray-800">{{ $subscription->transaction_id }}</p>
                            </div>
                        @endif
                    </div>
                    
                    @if($subscription->notes)
                        <div class="mt-6">
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Notes</h3>
                            <div class="bg-gray-50 p-4 rounded-md text-gray-700">
                                {{ $subscription->notes }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Actions -->
            <div class="mt-6 flex flex-wrap gap-4">
                <a href="{{ route('subscriptions.invoice', $subscription) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Télécharger la facture
                </a>
                
                @if($subscription->status == 'active')
                    <form action="{{ route('subscriptions.cancel', $subscription) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cet abonnement?');">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Annuler l'abonnement
                        </button>
                    </form>
                @endif
            </div>
        </div>
        
        <!-- Informations de l'école -->
        <div>
            <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <h2 class="text-xl font-semibold text-gray-800">Informations de l'École</h2>
                </div>
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        @if($subscription->school->logo)
                            <div class="mr-4">
                                <img src="{{ asset('storage/' . $subscription->school->logo) }}" alt="{{ $subscription->school->name }}" class="h-16 w-16 rounded-lg object-cover shadow-sm">
                            </div>
                        @else
                            <div class="mr-4 h-16 w-16 rounded-lg bg-gradient-to-r from-purple-500 to-indigo-600 flex items-center justify-center shadow-sm">
                                <span class="text-white text-xl font-bold">{{ substr($subscription->school->name, 0, 1) }}</span>
                            </div>
                        @endif
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">{{ $subscription->school->name }}</h3>
                            <p class="text-sm text-gray-500">
                                <span class="px-2 py-1 text-xs rounded-full shadow-sm
                                    @if($subscription->school->status == 'active') bg-green-100 text-green-800
                                    @elseif($subscription->school->status == 'inactive') bg-gray-100 text-gray-800
                                    @elseif($subscription->school->status == 'suspended') bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ ucfirst($subscription->school->status) }}
                                </span>
                            </p>
                        </div>
                    </div>
                    
                    <div class="space-y-3 mt-4">
                        @if($subscription->school->address)
                            <div class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <div class="text-sm text-gray-600">
                                    <p>{{ $subscription->school->address }}</p>
                                    @if($subscription->school->city || $subscription->school->postal_code)
                                        <p>{{ $subscription->school->city }} {{ $subscription->school->postal_code }}</p>
                                    @endif
                                    @if($subscription->school->country)
                                        <p>{{ $subscription->school->country }}</p>
                                    @endif
                                </div>
                            </div>
                        @endif
                        
                        @if($subscription->school->phone)
                            <div class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <span class="text-sm text-gray-600">{{ $subscription->school->phone }}</span>
                            </div>
                        @endif
                        
                        @if($subscription->school->website)
                            <div class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                                </svg>
                                <a href="{{ $subscription->school->website }}" target="_blank" class="text-sm text-blue-600 hover:underline">{{ $subscription->school->website }}</a>
                            </div>
                        @endif
                        
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <div class="text-sm text-gray-600">
                                <p>{{ $subscription->school->owner->name }}</p>
                                <p class="text-xs text-gray-500">{{ $subscription->school->owner->email }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <a href="{{ route('schools.show', $subscription->school) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                            Voir les détails de l'école
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
