@extends('layouts.app')

@section('content')
@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
@endpush
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Détails du Transport</h1>
        <div class="flex space-x-2">
            <a href="{{ route('transports.edit', $transport) }}" class="flex items-center bg-yellow-500 text-white px-4 py-2 rounded-md hover:bg-yellow-600 transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Modifier
            </a>
            <a href="{{ route('transports.index') }}" class="flex items-center bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Retour
            </a>
        </div>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Informations du Véhicule</h3>
                <div class="border-t pt-3">
                    <div class="flex py-2 border-b">
                        <span class="font-medium text-gray-600 w-1/3">Numéro du Véhicule:</span>
                        <span class="text-gray-800">{{ $transport->vehicle_number }}</span>
                    </div>
                    <div class="flex py-2 border-b">
                        <span class="font-medium text-gray-600 w-1/3">Nom du Conducteur:</span>
                        <span class="text-gray-800">{{ $transport->driver_name }}</span>
                    </div>
                    <div class="flex py-2 border-b">
                        <span class="font-medium text-gray-600 w-1/3">Capacité:</span>
                        <span class="text-gray-800">{{ $transport->capacity ?? 'Non définie' }} places</span>
                    </div>
                    <div class="flex py-2 border-b">
                        <span class="font-medium text-gray-600 w-1/3">Places disponibles:</span>
                        <span class="text-gray-800">{{ $transport->available_seats ?? 'Non défini' }} places</span>
                    </div>
                    <div class="flex py-2 border-b">
                        <span class="font-medium text-gray-600 w-1/3">Statut:</span>
                        <span class="text-gray-800">
                            @if($transport->status == 'active')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Actif</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Inactif</span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Détails de l'Itinéraire</h3>
                <div class="border-t pt-3">
                    <div class="py-2">
                        <p class="font-medium text-gray-600 mb-1">Description:</p>
                        <p class="text-gray-800 bg-gray-50 p-3 rounded">{{ $transport->route_description }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations de suivi GPS -->
        <div class="mt-8">
            <h3 class="text-lg font-semibold text-gray-700 mb-2">Informations de Suivi GPS</h3>
            <div class="border-t pt-3">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <div class="flex py-2 border-b">
                            <span class="font-medium text-gray-600 w-1/3">Identifiant GPS:</span>
                            <span class="text-gray-800">{{ $transport->gps_id ?? 'Non défini' }}</span>
                        </div>
                        <div class="flex py-2 border-b">
                            <span class="font-medium text-gray-600 w-1/3">Position actuelle:</span>
                            <span class="text-gray-800" data-current-location>{{ $transport->current_location ?? 'Non disponible' }}</span>
                        </div>
                        <div class="flex py-2 border-b">
                            <span class="font-medium text-gray-600 w-1/3">Dernière mise à jour:</span>
                            <span class="text-gray-800" data-last-updated>{{ $transport->last_updated ? $transport->last_updated->format('d/m/Y H:i:s') : 'Jamais' }}</span>
                        </div>
                        <div class="flex py-2 border-b">
                            <span class="font-medium text-gray-600 w-1/3">Heure d'arrivée estimée:</span>
                            <span class="text-gray-800" data-estimated-arrival>{{ $transport->estimated_arrival_time ?? 'Non disponible' }}</span>
                        </div>
                    </div>
                    <div id="map" class="h-64 bg-gray-100 rounded-lg">
                        <!-- La carte sera chargée ici via JavaScript -->
                        <div class="flex items-center justify-center h-full text-gray-500">
                            <p>La carte sera affichée ici si des coordonnées GPS sont disponibles.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold text-gray-900">Étudiants Assignés</h2>
        <a href="{{ route('transports.assign-students', $transport) }}" class="flex items-center bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
            Assigner des Étudiants
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom de l'Étudiant</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date de Début</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($transport->students as $student)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $student->first_name }} {{ $student->last_name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $student->pivot->start_date ?? 'Non spécifiée' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if($student->pivot->status == 'active')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Actif</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Inactif</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-10 text-center text-gray-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <p>Aucun étudiant assigné à ce transport.</p>
                            <p class="mt-1 text-sm">Utilisez le bouton "Assigner des Étudiants" pour ajouter des étudiants.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialiser la carte si des coordonnées sont disponibles
        const currentLocation = "{{ $transport->current_location }}";

        if (currentLocation) {
            const mapContainer = document.getElementById('map');
            mapContainer.innerHTML = ''; // Effacer le contenu par défaut

            // Extraire les coordonnées
            const [lat, lng] = currentLocation.split(',').map(coord => parseFloat(coord.trim()));

            if (!isNaN(lat) && !isNaN(lng)) {
                // Initialiser la carte
                const map = L.map('map').setView([lat, lng], 15);

                // Ajouter la couche de tuiles OpenStreetMap
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(map);

                // Ajouter un marqueur pour la position du transport
                const busIcon = L.icon({
                    iconUrl: 'https://cdn-icons-png.flaticon.com/512/3448/3448339.png',
                    iconSize: [32, 32],
                    iconAnchor: [16, 32],
                    popupAnchor: [0, -32]
                });

                const marker = L.marker([lat, lng], { icon: busIcon }).addTo(map);
                marker.bindPopup(`
                    <b>{{ $transport->vehicle_number }}</b><br>
                    Conducteur: {{ $transport->driver_name }}<br>
                    Dernière mise à jour: {{ $transport->last_updated ? $transport->last_updated->format('H:i:s') : 'N/A' }}<br>
                    Arrivée estimée: {{ $transport->estimated_arrival_time ?? 'N/A' }}
                `).openPopup();

                // Mettre à jour la position toutes les 30 secondes
                setInterval(function() {
                    updateTransportLocation({{ $transport->id }}, map, marker);
                }, 30000);
            }
        }
    });

    // Fonction pour mettre à jour la position du transport
    function updateTransportLocation(transportId, map, marker) {
        fetch(`/transports/${transportId}/location`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data.current_location) {
                    const [lat, lng] = data.data.current_location.split(',').map(coord => parseFloat(coord.trim()));

                    if (!isNaN(lat) && !isNaN(lng)) {
                        // Mettre à jour la position du marqueur
                        marker.setLatLng([lat, lng]);

                        // Mettre à jour le popup
                        marker.setPopupContent(`
                            <b>${data.data.vehicle_number}</b><br>
                            Conducteur: ${data.data.driver_name}<br>
                            Dernière mise à jour: ${data.data.last_updated || 'N/A'}<br>
                            Arrivée estimée: ${data.data.estimated_arrival_time || 'N/A'}
                        `);

                        // Centrer la carte sur la nouvelle position
                        map.panTo([lat, lng]);

                        // Mettre à jour les informations affichées
                        document.querySelector('[data-current-location]').textContent = data.data.current_location;
                        document.querySelector('[data-last-updated]').textContent = data.data.last_updated || 'Jamais';
                        document.querySelector('[data-estimated-arrival]').textContent = data.data.estimated_arrival_time || 'Non disponible';
                    }
                }
            })
            .catch(error => console.error('Erreur lors de la mise à jour de la position:', error));
    }
</script>
@endpush