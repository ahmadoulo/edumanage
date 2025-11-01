@extends('layouts.app')

@section('title', 'Gestion des Écoles')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
        <h1 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">Gestion des Écoles</h1>
        <a href="{{ route('schools.create') }}" class="flex items-center bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded-md hover:from-blue-700 hover:to-indigo-700 transition duration-200 shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Ajouter une École
        </a>
    </div>
    
    <!-- Filtres de recherche -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6 border border-gray-100">
        <form action="{{ route('schools.index') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Recherche par nom</label>
                    <div class="relative rounded-md shadow-sm">
                        <input type="text" name="search" id="search" class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-3 py-2 sm:text-sm border-gray-300 rounded-md" placeholder="Nom de l'école..." value="{{ request('search') }}">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                    <select name="status" id="status" class="focus:ring-blue-500 focus:border-blue-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md">
                        <option value="">Tous les statuts</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspendue</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                    </select>
                </div>
                
                <div>
                    <label for="subscription_status" class="block text-sm font-medium text-gray-700 mb-1">Statut d'abonnement</label>
                    <select name="subscription_status" id="subscription_status" class="focus:ring-blue-500 focus:border-blue-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md">
                        <option value="">Tous les abonnements</option>
                        <option value="trial" {{ request('subscription_status') == 'trial' ? 'selected' : '' }}>Essai</option>
                        <option value="active" {{ request('subscription_status') == 'active' ? 'selected' : '' }}>Actif</option>
                        <option value="expired" {{ request('subscription_status') == 'expired' ? 'selected' : '' }}>Expiré</option>
                        <option value="cancelled" {{ request('subscription_status') == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                    </select>
                </div>
            </div>
            
            <div class="flex justify-between">
                <div>
                    <label for="sort" class="block text-sm font-medium text-gray-700 mb-1">Trier par</label>
                    <select name="sort" id="sort" class="focus:ring-blue-500 focus:border-blue-500 py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md">
                        <option value="created_desc" {{ request('sort') == 'created_desc' ? 'selected' : '' }}>Date de création (récent → ancien)</option>
                        <option value="created_asc" {{ request('sort') == 'created_asc' ? 'selected' : '' }}>Date de création (ancien → récent)</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nom (A → Z)</option>
                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nom (Z → A)</option>
                    </select>
                </div>
                
                <div class="flex space-x-2 items-end">
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        Filtrer
                    </button>
                    
                    @if(request()->anyFilled(['search', 'status', 'subscription_status', 'sort']))
                        <a href="{{ route('schools.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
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

    @if(count($schools) > 0)
        <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-100">
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead>
                        <tr class="bg-gradient-to-r from-blue-50 to-indigo-50 text-gray-700 uppercase text-xs font-semibold leading-normal">
                            <th class="py-3 px-6 text-left">École</th>
                            <th class="py-3 px-6 text-left">Propriétaire</th>
                            <th class="py-3 px-6 text-left">Statut</th>
                            <th class="py-3 px-6 text-left">Abonnement</th>
                            <th class="py-3 px-6 text-left">Date de création</th>
                            <th class="py-3 px-6 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 text-sm">
                        @foreach($schools as $school)
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors duration-200">
                                <td class="py-3 px-6 text-left">
                                    <div class="flex items-center">
                                        @if($school->logo)
                                            <div class="mr-2">
                                                <img src="{{ asset('storage/' . $school->logo) }}" alt="{{ $school->name }}" class="h-10 w-10 rounded-lg object-cover shadow-sm">
                                            </div>
                                        @else
                                            <div class="mr-2 h-10 w-10 rounded-lg bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center shadow-sm">
                                                <span class="text-white font-bold">{{ substr($school->name, 0, 1) }}</span>
                                            </div>
                                        @endif
                                        <a href="{{ route('schools.show', $school) }}" class="text-blue-600 hover:text-blue-900 font-medium hover:underline">
                                            {{ $school->name }}
                                        </a>
                                    </div>
                                </td>
                                
                                <td class="py-3 px-6 text-left">
                                    <div class="flex items-center">
                                        <div class="mr-2">
                                            <div class="h-8 w-8 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center text-white font-medium shadow-sm">
                                                {{ substr($school->owner->name, 0, 1) }}
                                            </div>
                                        </div>
                                        <div>
                                            <div class="font-medium">{{ $school->owner->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $school->owner->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="py-3 px-6 text-left">
                                    <span class="px-3 py-1 text-xs rounded-full shadow-sm
                                        @if($school->status == 'active') bg-green-500 text-white
                                        @elseif($school->status == 'inactive') bg-gray-500 text-white
                                        @elseif($school->status == 'suspended') bg-red-500 text-white
                                        @else bg-yellow-500 text-white @endif">
                                        {{ ucfirst($school->status) }}
                                    </span>
                                </td>
                                
                                <td class="py-3 px-6 text-left">
                                    <span class="px-3 py-1 text-xs rounded-full shadow-sm
                                        @if($school->subscription_status == 'active') bg-green-500 text-white
                                        @elseif($school->subscription_status == 'trial') bg-blue-500 text-white
                                        @elseif($school->subscription_status == 'expired') bg-red-500 text-white
                                        @else bg-gray-500 text-white @endif">
                                        {{ ucfirst($school->subscription_status) }}
                                    </span>
                                    @if($school->subscription_status == 'trial' && $school->trial_ends_at)
                                        <div class="text-xs text-gray-500 mt-1">
                                            Fin d'essai: {{ $school->trial_ends_at->format('d/m/Y') }}
                                        </div>
                                    @elseif($school->subscription_status == 'active' && $school->subscription_ends_at)
                                        <div class="text-xs text-gray-500 mt-1">
                                            Expire le: {{ $school->subscription_ends_at->format('d/m/Y') }}
                                        </div>
                                    @endif
                                </td>
                                
                                <td class="py-3 px-6 text-left">
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        {{ $school->created_at->format('d/m/Y') }}
                                    </div>
                                </td>
                                
                                <td class="py-3 px-6 text-left">
                                    <div class="flex items-center space-x-3">
                                        <a href="{{ route('schools.show', $school) }}" class="text-blue-600 hover:text-blue-900 flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            Détails
                                        </a>
                                        
                                        <a href="{{ route('schools.edit', $school) }}" class="text-yellow-600 hover:text-yellow-900 flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Modifier
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="px-6 py-4">
                {{ $schools->links() }}
            </div>
        </div>
    @else
        <div class="bg-white shadow-md rounded-lg p-6 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune école trouvée</h3>
            <p class="text-gray-500 mb-4">Il n'y a actuellement aucune école enregistrée.</p>
            
            <a href="{{ route('schools.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                Ajouter une école
            </a>
        </div>
    @endif
</div>
@endsection
