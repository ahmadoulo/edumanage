@extends('layouts.app')

@section('title', 'Suivi du Transport')

@push('styles')
    <style>
        .transport-card {
            transition: all 0.3s ease;
        }

        .transport-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .transport-card.active {
            border-color: #4f46e5;
            background-color: #f5f3ff;
        }
    </style>
@endpush

@section('content')
    <div class="min-h-screen bg-gray-100">
        <div class="container mx-auto px-4 py-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                <div>
                    <h1
                        class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-indigo-600">
                        Suivi du Transport Scolaire</h1>
                    <p class="text-gray-600 mt-2">Suivez en temps réel la position du transport de votre enfant</p>
                </div>
                @if (Auth::user()->hasRole('admin'))
                    <a href="{{ route('transports.gps-simulator') }}"
                        class="flex items-center bg-gradient-to-r from-green-600 to-teal-600 text-white px-4 py-2 rounded-md hover:from-green-700 hover:to-teal-700 transition duration-200 shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                                clip-rule="evenodd" />
                        </svg>
                        Simulateur GPS
                    </a>
                @endif
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Colonne de gauche: Liste des transports -->
                <div class="lg:col-span-1">
                    <div class="bg-white shadow-md rounded-lg p-4 mb-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Transports de vos enfants</h2>

                        <div class="space-y-4" id="transport-list">
                            @forelse($transports as $transport)
                                <div class="transport-card border rounded-lg p-4 cursor-pointer hover:bg-gray-50 {{ $loop->first ? 'active' : '' }}"
                                    data-transport-id="{{ $transport->id }}"
                                    data-vehicle-number="{{ $transport->vehicle_number }}"
                                    data-driver-name="{{ $transport->driver_name }}"
                                    data-capacity="{{ $transport->capacity }}" data-status="{{ $transport->status }}"
                                    data-latitude="{{ $transport->latitude }}" data-longitude="{{ $transport->longitude }}"
                                    data-current-location="{{ $transport->current_location }}"
                                    data-last-updated="{{ $transport->last_updated }}"
                                    data-estimated-arrival="{{ $transport->estimated_arrival_time }}"
                                    data-route-description="{{ $transport->route_description }}">

                                    <!-- Transport Header -->
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="bg-indigo-100 rounded-full p-2 mr-3">
                                                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 7h8m-8 5h8m-4 5h4M4 3h16a2 2 0 012 2v14a2 2 0 01-2 2H4a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h3 class="font-medium text-gray-800">{{ $transport->vehicle_number }}</h3>
                                                <p class="text-sm text-gray-500">Conducteur: {{ $transport->driver_name }}
                                                </p>
                                            </div>
                                        </div>
                                        <div>
                                            @if ($transport->status == 'active')
                                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">En
                                                    service</span>
                                            @else
                                                <span
                                                    class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">Inactif</span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Student Information Section -->
                                    <div class="mt-3">
                                        <div class="flex items-center text-sm text-gray-600 mb-1">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                            <span>Élèves dans ce transport</span>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-2">
                                            @forelse($transport->students as $student)
                                                <div class="flex items-center bg-blue-50 rounded-lg p-2">
                                                    <div class="bg-blue-100 rounded-full p-1 mr-2">
                                                        <svg class="w-4 h-4 text-blue-600" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                        </svg>
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <p class="text-sm font-medium text-gray-800 truncate">
                                                            {{ $student->first_name }} {{ $student->last_name }}
                                                        </p>
                                                        <p class="text-xs text-gray-500 truncate">
                                                            Classe: {{ $student->class->name ?? 'N/A' }}
                                                        </p>
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="col-span-2 text-center py-2 text-sm text-gray-500">
                                                    Aucun élève assigné à ce transport
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>

                                    <!-- Transport Status Section -->
                                    <div class="mt-3 text-sm">
                                        <div class="flex justify-between text-gray-600">
                                            <span>Dernière mise à jour:</span>
                                            <span class="font-medium" data-last-updated="{{ $transport->id }}">
                                                {{ $transport->last_updated ? $transport->last_updated->diffForHumans() : 'Jamais' }}
                                            </span>
                                        </div>
                                        <div class="flex justify-between text-gray-600 mt-1">
                                            <span>Arrivée estimée:</span>
                                            <span class="font-medium" data-estimated-arrival="{{ $transport->id }}">
                                                {{ $transport->estimated_arrival_time ?? 'Non disponible' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8">
                                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun transport</h3>
                                    <p class="mt-1 text-sm text-gray-500">Vous n'avez pas d'enfants assignés à un transport.
                                    </p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Colonne de droite: Carte et détails -->
                <div class="lg:col-span-2">
                    <div class="bg-white shadow-md rounded-lg overflow-hidden">
                        <!-- Carte -->
                        <div id="map" class="h-96 w-full"></div>

                        <!-- Détails du transport -->
                        <div class="p-4" id="transport-details">
                            <div class="flex justify-between items-center mb-4">
                                <h2 class="text-lg font-semibold text-gray-800" id="transport-title">Chargement...</h2>
                                <div class="flex items-center">
                                    <span class="inline-block w-2 h-2 rounded-full bg-green-500 mr-2"></span>
                                    <span class="text-sm text-gray-600" id="transport-status">En service</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="border rounded-lg p-4">
                                    <h3 class="text-sm font-medium text-gray-500 mb-2">Informations du véhicule</h3>
                                    <div class="space-y-2">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Numéro:</span>
                                            <span class="font-medium text-gray-800" id="vehicle-number">-</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Conducteur:</span>
                                            <span class="font-medium text-gray-800" id="driver-name">-</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Places:</span>
                                            <span class="font-medium text-gray-800" id="capacity">-</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="border rounded-lg p-4">
                                    <h3 class="text-sm font-medium text-gray-500 mb-2">Suivi en temps réel</h3>
                                    <div class="space-y-2">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Position:</span>
                                            <span class="font-medium text-gray-800" id="current-location">-</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Mise à jour:</span>
                                            <span class="font-medium text-gray-800" id="last-updated">-</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Arrivée estimée:</span>
                                            <span class="font-medium text-gray-800" id="estimated-arrival">-</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 border-t pt-4">
                                <h3 class="text-sm font-medium text-gray-500 mb-2">Itinéraire</h3>
                                <p class="text-gray-700" id="route-description">-</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let currentTransportId = null;
    let refreshInterval = null;
    let map = null;
    let marker = null;
    let busIcon = null;

    function loadTransportDetails(transportId) {
        fetch(`/transports/${transportId}/location`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateTransportDetails(data.data);
                    updateMap(data.data);
                }
            })
            .catch(error => console.error('Erreur lors du chargement des détails:', error));
    }

    function startAutoRefresh(transportId) {
        if (refreshInterval) clearInterval(refreshInterval);
        refreshInterval = setInterval(() => {
            loadTransportDetails(transportId);
        }, 10000); // 10 seconds
    }

    function updateTransportDetails(data) {
        document.getElementById('transport-title').textContent = `Transport ${data.vehicle_number}`;
        document.getElementById('transport-status').textContent = data.status === 'active' ? 'En service' : 'Inactif';
        document.getElementById('vehicle-number').textContent = data.vehicle_number;
        document.getElementById('driver-name').textContent = data.driver_name;
        document.getElementById('capacity').textContent = data.capacity ? `${data.capacity} places` : 'Non défini';
        document.getElementById('current-location').textContent = data.current_location || 'Non disponible';
        document.getElementById('last-updated').textContent = data.last_updated || '-';
        document.getElementById('estimated-arrival').textContent = data.estimated_arrival_time || '-';
        document.getElementById('route-description').textContent = data.route_description || '-';
    }

    function updateMap(data) {
        if (!map) {
            map = L.map('map').setView([33.5731, -7.5898], 12); // Default to Casablanca
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);
        }
        if (!busIcon) {
            busIcon = L.icon({
                iconUrl: 'https://cdn-icons-png.flaticon.com/512/61/61231.png', // bus icon
                iconSize: [38, 38],
                iconAnchor: [19, 38],
                popupAnchor: [0, -38]
            });
        }
        let lat = data.latitude, lng = data.longitude;
        if ((lat === null || lng === null || typeof lat === 'undefined' || typeof lng === 'undefined') && data.current_location) {
            const parts = data.current_location.split(',');
            if (parts.length === 2) {
                lat = parseFloat(parts[0].trim());
                lng = parseFloat(parts[1].trim());
            }
        }
        // Only add marker if lat/lng are valid and not 0
        if (
            typeof lat === 'number' && typeof lng === 'number' &&
            !isNaN(lat) && !isNaN(lng) &&
            Math.abs(lat) > 0.01 && Math.abs(lng) > 0.01
        ) {
            if (marker) {
                map.removeLayer(marker);
            }
            marker = L.marker([lat, lng], { icon: busIcon }).addTo(map);
            marker.bindPopup(`<b>${data.vehicle_number || 'Transport'}</b><br>${data.driver_name || ''}`).openPopup();
            map.setView([lat, lng], 14);
        } else {
            if (marker) {
                map.removeLayer(marker);
                marker = null;
            }
            console.warn('Coordonnées invalides ou manquantes pour le transport:', lat, lng, data);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const transportCards = document.querySelectorAll('.transport-card');
        transportCards.forEach(card => {
            card.addEventListener('click', function() {
                transportCards.forEach(c => c.classList.remove('active'));
                this.classList.add('active');
                const transportId = this.getAttribute('data-transport-id');
                currentTransportId = transportId;
                loadTransportDetails(transportId);
                startAutoRefresh(transportId);
            });
        });
        // Charger les détails du premier transport par défaut
        if (transportCards.length > 0) {
            const firstTransportId = transportCards[0].getAttribute('data-transport-id');
            currentTransportId = firstTransportId;
            loadTransportDetails(firstTransportId);
            startAutoRefresh(firstTransportId);
        }
    });
</script>
