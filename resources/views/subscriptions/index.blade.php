@extends('layouts.app')

@section('title', 'Gestion des Abonnements')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
        <h1 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-indigo-600">Gestion des Abonnements</h1>
        <a href="{{ route('subscriptions.create') }}" class="flex items-center bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-4 py-2 rounded-md hover:from-purple-700 hover:to-indigo-700 transition duration-200 shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Créer un Abonnement
        </a>
    </div>
    
    <!-- Filtres de recherche -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6 border border-gray-100">
        <form action="{{ route('subscriptions.index') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label for="school" class="block text-sm font-medium text-gray-700 mb-1">École</label>
                    <div class="relative rounded-md shadow-sm">
                        <select name="school_id" id="school" class="focus:ring-purple-500 focus:border-purple-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md">
                            <option value="">Toutes les écoles</option>
                            @foreach($schools as $school)
                                <option value="{{ $school->id }}" {{ request('school_id') == $school->id ? 'selected' : '' }}>{{ $school->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                    <select name="status" id="status" class="focus:ring-purple-500 focus:border-purple-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md">
                        <option value="">Tous les statuts</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expiré</option>
                    </select>
                </div>
                
                <div>
                    <label for="plan" class="block text-sm font-medium text-gray-700 mb-1">Plan</label>
                    <select name="plan" id="plan" class="focus:ring-purple-500 focus:border-purple-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md">
                        <option value="">Tous les plans</option>
                        <option value="basic" {{ request('plan') == 'basic' ? 'selected' : '' }}>Basic</option>
                        <option value="standard" {{ request('plan') == 'standard' ? 'selected' : '' }}>Standard</option>
                        <option value="premium" {{ request('plan') == 'premium' ? 'selected' : '' }}>Premium</option>
                    </select>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="date_from" class="block text-sm font-medium text-gray-700 mb-1">Date de début</label>
                    <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" class="focus:ring-purple-500 focus:border-purple-500 block w-full sm:text-sm border-gray-300 rounded-md">
                </div>
                
                <div>
                    <label for="date_to" class="block text-sm font-medium text-gray-700 mb-1">Date de fin</label>
                    <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}" class="focus:ring-purple-500 focus:border-purple-500 block w-full sm:text-sm border-gray-300 rounded-md">
                </div>
            </div>
            
            <div class="flex justify-between">
                <div>
                    <label for="sort" class="block text-sm font-medium text-gray-700 mb-1">Trier par</label>
                    <select name="sort" id="sort" class="focus:ring-purple-500 focus:border-purple-500 py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md">
                        <option value="created_desc" {{ request('sort') == 'created_desc' ? 'selected' : '' }}>Date de création (récent → ancien)</option>
                        <option value="created_asc" {{ request('sort') == 'created_asc' ? 'selected' : '' }}>Date de création (ancien → récent)</option>
                        <option value="amount_desc" {{ request('sort') == 'amount_desc' ? 'selected' : '' }}>Montant (élevé → bas)</option>
                        <option value="amount_asc" {{ request('sort') == 'amount_asc' ? 'selected' : '' }}>Montant (bas → élevé)</option>
                    </select>
                </div>
                
                <div class="flex space-x-2 items-end">
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        Filtrer
                    </button>
                    
                    @if(request()->anyFilled(['school_id', 'status', 'plan', 'date_from', 'date_to', 'sort']))
                        <a href="{{ route('subscriptions.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Réinitialiser
                        </a>
                    @endif
                </div>
            </div>
        </form>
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

    @if(count($subscriptions) > 0)
        <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-100">
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead>
                        <tr class="bg-gradient-to-r from-purple-50 to-indigo-50 text-gray-700 uppercase text-xs font-semibold leading-normal">
                            <th class="py-3 px-6 text-left">ID</th>
                            <th class="py-3 px-6 text-left">École</th>
                            <th class="py-3 px-6 text-left">Plan</th>
                            <th class="py-3 px-6 text-left">Montant</th>
                            <th class="py-3 px-6 text-left">Période</th>
                            <th class="py-3 px-6 text-left">Statut</th>
                            <th class="py-3 px-6 text-left">Date de création</th>
                            <th class="py-3 px-6 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 text-sm">
                        @foreach($subscriptions as $subscription)
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors duration-200">
                                <td class="py-3 px-6 text-left">
                                    <span class="font-medium">#{{ $subscription->id }}</span>
                                </td>
                                
                                <td class="py-3 px-6 text-left">
                                    <div class="flex items-center">
                                        <div class="mr-2">
                                            <div class="h-8 w-8 rounded-full bg-gradient-to-r from-purple-500 to-indigo-600 flex items-center justify-center text-white font-medium shadow-sm">
                                                {{ substr($subscription->school->name, 0, 1) }}
                                            </div>
                                        </div>
                                        <a href="{{ route('schools.show', $subscription->school) }}" class="text-blue-600 hover:text-blue-900 font-medium hover:underline">
                                            {{ $subscription->school->name }}
                                        </a>
                                    </div>
                                </td>
                                
                                <td class="py-3 px-6 text-left">
                                    <span class="font-medium">{{ ucfirst($subscription->plan) }}</span>
                                </td>
                                
                                <td class="py-3 px-6 text-left">
                                    <span class="font-medium">{{ $subscription->formatted_amount }}</span>
                                </td>
                                
                                <td class="py-3 px-6 text-left">
                                    <div class="text-xs">
                                        <div>Début: {{ $subscription->start_date->format('d/m/Y') }}</div>
                                        @if($subscription->end_date)
                                            <div>Fin: {{ $subscription->end_date->format('d/m/Y') }}</div>
                                        @else
                                            <div>Fin: Illimitée</div>
                                        @endif
                                    </div>
                                </td>
                                
                                <td class="py-3 px-6 text-left">
                                    <span class="px-3 py-1 text-xs rounded-full shadow-sm
                                        @if($subscription->status == 'active') bg-green-500 text-white
                                        @elseif($subscription->status == 'cancelled') bg-red-500 text-white
                                        @else bg-gray-500 text-white @endif">
                                        {{ ucfirst($subscription->status) }}
                                    </span>
                                </td>
                                
                                <td class="py-3 px-6 text-left">
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        {{ $subscription->created_at->format('d/m/Y') }}
                                    </div>
                                </td>
                                
                                <td class="py-3 px-6 text-left">
                                    <div class="flex items-center space-x-3">
                                        <a href="{{ route('subscriptions.show', $subscription) }}" class="text-blue-600 hover:text-blue-900 flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            Détails
                                        </a>
                                        
                                        @if($subscription->status == 'active')
                                            <form action="{{ route('subscriptions.cancel', $subscription) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cet abonnement?');">
                                                @csrf
                                                <button type="submit" class="text-red-600 hover:text-red-900 flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                    Annuler
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <a href="{{ route('subscriptions.invoice', $subscription) }}" class="text-gray-600 hover:text-gray-900 flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            Facture
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="px-6 py-4">
                {{ $subscriptions->links() }}
            </div>
        </div>
    @else
        <div class="bg-white shadow-md rounded-lg p-6 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun abonnement trouvé</h3>
            <p class="text-gray-500 mb-4">Il n'y a actuellement aucun abonnement enregistré.</p>
            
            <a href="{{ route('subscriptions.create') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                Créer un abonnement
            </a>
        </div>
    @endif
</div>
@endsection
