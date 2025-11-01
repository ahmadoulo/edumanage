@extends('layouts.app')
@php
use Illuminate\Support\Str;
@endphp

@section('content')
    <div class="container mx-auto px-4 py-6">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
            <h1 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">Liste des Transports Scolaires</h1>
            <div class="flex flex-col sm:flex-row gap-2">
                <a href="{{ route('transports.gps-simulator') }}" class="flex items-center bg-gradient-to-r from-green-600 to-teal-600 text-white px-4 py-2 rounded-md hover:from-green-700 hover:to-teal-700 transition duration-200 shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                    </svg>
                    Simulateur GPS
                </a>
                <a href="{{ route('transports.create') }}" class="flex items-center bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded-md hover:from-blue-700 hover:to-indigo-700 transition duration-200 shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                    </svg>
                    Ajouter un Transport
                </a>
            </div>
        </div>

        <!-- Filtres de recherche -->
        <div class="bg-white p-6 rounded-lg shadow-md mb-6 border border-gray-100">
            <form action="{{ route('transports.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <label for="vehicle_number" class="block text-sm font-medium text-gray-700 mb-1">Numéro du véhicule</label>
                        <div class="relative rounded-md shadow-sm">
                            <input type="text" name="vehicle_number" id="vehicle_number" class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-3 py-2 sm:text-sm border-gray-300 rounded-md" placeholder="Rechercher par numéro..." value="{{ request('vehicle_number') }}">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="driver_name" class="block text-sm font-medium text-gray-700 mb-1">Nom du conducteur</label>
                        <div class="relative rounded-md shadow-sm">
                            <input type="text" name="driver_name" id="driver_name" class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-3 py-2 sm:text-sm border-gray-300 rounded-md" placeholder="Rechercher par nom..." value="{{ request('driver_name') }}">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                        <select name="status" id="status" class="focus:ring-blue-500 focus:border-blue-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md">
                            <option value="">Tous les statuts</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactif</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label for="capacity_min" class="block text-sm font-medium text-gray-700 mb-1">Capacité minimum</label>
                        <input type="number" name="capacity_min" id="capacity_min" min="1" class="focus:ring-blue-500 focus:border-blue-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md" placeholder="Min" value="{{ request('capacity_min') }}">
                    </div>

                    <div>
                        <label for="capacity_max" class="block text-sm font-medium text-gray-700 mb-1">Capacité maximum</label>
                        <input type="number" name="capacity_max" id="capacity_max" min="1" class="focus:ring-blue-500 focus:border-blue-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md" placeholder="Max" value="{{ request('capacity_max') }}">
                    </div>

                    <div>
                        <label for="availability" class="block text-sm font-medium text-gray-700 mb-1">Disponibilité</label>
                        <select name="availability" id="availability" class="focus:ring-blue-500 focus:border-blue-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md">
                            <option value="">Tous</option>
                            <option value="available" {{ request('availability') == 'available' ? 'selected' : '' }}>Places disponibles</option>
                            <option value="full" {{ request('availability') == 'full' ? 'selected' : '' }}>Complet</option>
                        </select>
                    </div>

                    <div>
                        <label for="sort" class="block text-sm font-medium text-gray-700 mb-1">Trier par</label>
                        <select name="sort" id="sort" class="focus:ring-blue-500 focus:border-blue-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md">
                            <option value="vehicle_asc" {{ request('sort') == 'vehicle_asc' ? 'selected' : '' }}>Numéro (A → Z)</option>
                            <option value="vehicle_desc" {{ request('sort') == 'vehicle_desc' ? 'selected' : '' }}>Numéro (Z → A)</option>
                            <option value="capacity_asc" {{ request('sort') == 'capacity_asc' ? 'selected' : '' }}>Capacité (croissant)</option>
                            <option value="capacity_desc" {{ request('sort') == 'capacity_desc' ? 'selected' : '' }}>Capacité (décroissant)</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-between">
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        Filtrer
                    </button>

                    @if(request()->anyFilled(['vehicle_number', 'driver_name', 'status', 'capacity_min', 'capacity_max', 'availability', 'sort']))
                        <a href="{{ route('transports.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Réinitialiser
                        </a>
                    @endif
                </div>
            </form>
        </div>
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Numéro du Véhicule</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom du Conducteur</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Itinéraire</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($transports as $transport)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $transport->vehicle_number }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $transport->driver_name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ Str::limit($transport->route_description, 50) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex space-x-3">
                            <a href="{{ route('transports.show', $transport) }}" class="text-blue-600 hover:text-blue-900 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                Voir
                            </a>
                            <a href="{{ route('transports.edit', $transport) }}" class="text-yellow-600 hover:text-yellow-900 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Modifier
                            </a>
                            <form action="{{ route('transports.destroy', $transport) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 flex items-center" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce transport ?')">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p>Aucun transport trouvé.</p>
                            <p class="mt-1 text-sm">Commencez par ajouter un nouveau transport.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">
        {{ $transports->links('pagination::tailwind') }}
    </div>
</div>
@endsection