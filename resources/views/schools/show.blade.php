@extends('layouts.app')

@section('title', 'Détails de l\'École')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">{{ $school->name }}</h1>
        <a href="{{ route('schools.index') }}" class="flex items-center text-gray-700 hover:text-blue-600">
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
                        <h2 class="text-xl font-semibold text-gray-800">Informations de l'École</h2>
                        <div class="flex space-x-2">
                            <a href="{{ route('schools.edit', $school) }}" class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Modifier
                            </a>
                            <form action="{{ route('schools.destroy', $school) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette école?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        @if($school->logo)
                            <div class="mr-4">
                                <img src="{{ asset('storage/' . $school->logo) }}" alt="{{ $school->name }}" class="h-24 w-24 rounded-lg object-cover shadow-sm">
                            </div>
                        @else
                            <div class="mr-4 h-24 w-24 rounded-lg bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center shadow-sm">
                                <span class="text-white text-3xl font-bold">{{ substr($school->name, 0, 1) }}</span>
                            </div>
                        @endif
                        <div>
                            <h3 class="text-2xl font-semibold text-gray-800">{{ $school->name }}</h3>
                            <div class="flex items-center mt-2">
                                <span class="px-3 py-1 text-xs rounded-full shadow-sm mr-2
                                    @if($school->status == 'active') bg-green-500 text-white
                                    @elseif($school->status == 'inactive') bg-gray-500 text-white
                                    @elseif($school->status == 'suspended') bg-red-500 text-white
                                    @else bg-yellow-500 text-white @endif">
                                    {{ ucfirst($school->status) }}
                                </span>
                                <span class="px-3 py-1 text-xs rounded-full shadow-sm
                                    @if($school->subscription_status == 'active') bg-green-500 text-white
                                    @elseif($school->subscription_status == 'trial') bg-blue-500 text-white
                                    @elseif($school->subscription_status == 'expired') bg-red-500 text-white
                                    @else bg-gray-500 text-white @endif">
                                    {{ ucfirst($school->subscription_status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($school->address || $school->city || $school->postal_code || $school->country)
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Adresse</h3>
                                <div class="text-gray-800">
                                    @if($school->address)
                                        <p>{{ $school->address }}</p>
                                    @endif
                                    @if($school->city || $school->postal_code)
                                        <p>{{ $school->postal_code }} {{ $school->city }}</p>
                                    @endif
                                    @if($school->country)
                                        <p>{{ $school->country }}</p>
                                    @endif
                                </div>
                            </div>
                        @endif
                        
                        @if($school->phone)
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Téléphone</h3>
                                <p class="text-gray-800">{{ $school->phone }}</p>
                            </div>
                        @endif
                        
                        @if($school->email)
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Email</h3>
                                <p class="text-gray-800">{{ $school->email }}</p>
                            </div>
                        @endif
                        
                        @if($school->website)
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Site web</h3>
                                <a href="{{ $school->website }}" target="_blank" class="text-blue-600 hover:underline">{{ $school->website }}</a>
                            </div>
                        @endif
                        
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Date de création</h3>
                            <p class="text-gray-800">{{ $school->created_at->format('d/m/Y') }}</p>
                        </div>
                        
                        @if($school->subscription_status == 'trial' && $school->trial_ends_at)
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Fin de la période d'essai</h3>
                                <p class="text-gray-800">
                                    {{ $school->trial_ends_at->format('d/m/Y') }}
                                    @if($school->trial_ends_at->isFuture())
                                        <span class="text-sm text-gray-500 ml-2">({{ $school->trial_ends_at->diffForHumans() }})</span>
                                    @else
                                        <span class="text-sm text-red-500 ml-2">(Expiré)</span>
                                    @endif
                                </p>
                            </div>
                        @endif
                        
                        @if($school->subscription_status == 'active' && $school->subscription_ends_at)
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Fin de l'abonnement</h3>
                                <p class="text-gray-800">
                                    {{ $school->subscription_ends_at->format('d/m/Y') }}
                                    @if($school->subscription_ends_at->isFuture())
                                        <span class="text-sm text-gray-500 ml-2">({{ $school->subscription_ends_at->diffForHumans() }})</span>
                                    @else
                                        <span class="text-sm text-red-500 ml-2">(Expiré)</span>
                                    @endif
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Abonnements -->
            <div class="mt-6 bg-white shadow-md rounded-lg overflow-hidden border border-gray-100">
                <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-gray-800">Historique des Abonnements</h2>
                    <a href="{{ route('subscriptions.create', ['school_id' => $school->id]) }}" class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Nouvel Abonnement
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Plan</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Période</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($subscriptions as $subscription)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        #{{ $subscription->id }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ ucfirst($subscription->plan) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $subscription->start_date->format('d/m/Y') }} - 
                                        {{ $subscription->end_date ? $subscription->end_date->format('d/m/Y') : 'Illimité' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $subscription->formatted_amount }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                            @if($subscription->status == 'active') bg-green-100 text-green-800
                                            @elseif($subscription->status == 'cancelled') bg-red-100 text-red-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($subscription->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('subscriptions.show', $subscription) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Détails</a>
                                        @if($subscription->status == 'active')
                                            <form action="{{ route('subscriptions.cancel', $subscription) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cet abonnement?');">
                                                @csrf
                                                <button type="submit" class="text-red-600 hover:text-red-900">Annuler</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                                        Aucun abonnement trouvé pour cette école.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Informations du propriétaire et actions -->
        <div>
            <!-- Propriétaire -->
            <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-100 mb-6">
                <div class="p-6 border-b border-gray-100">
                    <h2 class="text-xl font-semibold text-gray-800">Propriétaire</h2>
                </div>
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="h-12 w-12 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center text-white font-medium shadow-sm mr-4">
                            {{ substr($school->owner->name, 0, 1) }}
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">{{ $school->owner->name }}</h3>
                            <p class="text-gray-600">{{ $school->owner->email }}</p>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <a href="mailto:{{ $school->owner->email }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 w-full justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Contacter par email
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <h2 class="text-xl font-semibold text-gray-800">Actions</h2>
                </div>
                <div class="p-6">
                    <form action="{{ route('schools.update-status', $school) }}" method="POST" class="mb-4">
                        @csrf
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Changer le statut</label>
                        <div class="flex">
                            <select name="status" id="status" class="focus:ring-blue-500 focus:border-blue-500 flex-1 block w-full rounded-none rounded-l-md sm:text-sm border-gray-300">
                                <option value="active" {{ $school->status == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $school->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="suspended" {{ $school->status == 'suspended' ? 'selected' : '' }}>Suspendue</option>
                                <option value="pending" {{ $school->status == 'pending' ? 'selected' : '' }}>En attente</option>
                            </select>
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-r-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Mettre à jour
                            </button>
                        </div>
                    </form>
                    
                    <div class="space-y-3">
                        <a href="{{ route('subscriptions.create', ['school_id' => $school->id]) }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 w-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Créer un abonnement
                        </a>
                        
                        <a href="{{ route('schools.edit', $school) }}" class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 w-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Modifier l'école
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
