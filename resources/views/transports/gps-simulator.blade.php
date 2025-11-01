@extends('layouts.app')

@section('content')
<div class="bg-gray-50">
    <div class="container mx-auto px-4 py-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Simulateur GPS pour Transports</h1>
                <p class="text-gray-600">Gestion des véhicules et création de trajets</p>
            </div>
            <a href="{{ route('transports.index') }}"
                class="mt-4 md:mt-0 inline-flex items-center px-4 py-2 bg-primary border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-secondary active:bg-accent focus:outline-none focus:border-accent focus:ring ring-indigo-300 transition ease-in-out duration-150">
                <i class="fas fa-arrow-left mr-2"></i>
                Retour à la liste
            </a>
        </div>

        <!-- Main Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Colonne de gauche: Liste des transports -->
            <div class="lg:col-span-1">
                <div class="bg-white shadow-md rounded-lg p-4 mb-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Transports disponibles</h2>

                    <div class="space-y-4" id="transport-list">
                        @forelse($transports as $transport)
                            <div class="transport-card border border-gray-200 rounded-lg p-4 cursor-pointer hover:bg-gray-50 {{ $loop->first ? 'active' : '' }}"
                                data-transport-id="{{ $transport->id }}"
                                data-latitude="{{ $transport->latitude ?? '33.9716' }}"
                                data-longitude="{{ $transport->longitude ?? '-6.8498' }}"
                                data-current-location="{{ $transport->current_location }}">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="bg-indigo-100 rounded-full p-2 mr-3">
                                            <i class="fas fa-bus text-indigo-600 text-lg"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-medium text-gray-800">{{ $transport->vehicle_number }}</h3>
                                            <p class="text-sm text-gray-500">{{ $transport->driver_name }}</p>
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
                                <div class="mt-3 text-sm">
                                    <div class="flex justify-between text-gray-600">
                                        <span>Dernière mise à jour:</span>
                                        <span class="font-medium" data-last-updated="{{ $transport->id }}">
                                            {{ $transport->last_updated ? \Carbon\Carbon::parse($transport->last_updated)->diffForHumans() : 'Jamais' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between text-gray-600 mt-1">
                                        <span>Position:</span>
                                        <span class="font-medium" data-current-location="{{ $transport->id }}">
                                            {{ $transport->current_location ?? 'Non disponible' }}
                                        </span>
                                    </div>
                                    @if ($transport->ville)
                                        <div class="flex justify-between text-gray-600 mt-1">
                                            <span>Ville:</span>
                                            <span class="font-medium">
                                                <span
                                                    class="quartier-badge bg-blue-100 text-blue-800">{{ $transport->ville->nom_ville }}</span>
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <i class="fas fa-bus-slash text-gray-300 text-3xl mb-3"></i>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun transport disponible</h3>
                                <p class="mt-1 text-sm text-gray-500">Aucun transport n'est enregistré pour le moment
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Nouvelle section: Ajouter un trajet -->
                <div class="bg-white shadow-md rounded-lg p-4">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-route mr-2 text-accent"></i>
                        Créer un nouveau trajet
                    </h2>

                    <div id="route-errors" class="hidden">
                        <!-- Les messages d'erreur apparaîtront ici -->
                    </div>

                    <form id="create-route-form" action="{{ route('routes.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Sélection du chauffeur -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-user mr-1 text-secondary"></i>
                                Chauffeur
                            </label>
                            <select name="driver_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                required>
                                <option value="">Sélectionnez un chauffeur</option>
                                @foreach ($transports as $driver)
                                    <option value="{{ $driver->id }}">{{ $driver->driver_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Sélection de la ville -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-city mr-1 text-secondary"></i>
                                Ville
                            </label>
                            <select id="ville-select" name="ville_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                required>
                                <option value="">Sélectionnez une ville</option>
                                @foreach ($villes as $ville)
                                    <option value="{{ $ville->id }}">{{ $ville->nom_ville }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Sélection des quartiers -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-map-marker-alt mr-1 text-secondary"></i>
                                Quartiers desservis
                            </label>
                            <select id="quartiers-select" name="quartiers[]"
                                class="quartiers-select w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                multiple="multiple">
                                <!-- Les options seront chargées dynamiquement -->
                            </select>
                        </div>

                        <!-- Bouton de soumission -->
                        <div class="pt-2">
                            <button type="submit" id="create-route-btn"
                                class="w-full flex items-center justify-center px-4 py-2 bg-accent border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-600 active:bg-purple-700 focus:outline-none focus:border-purple-700 focus:ring ring-purple-300 transition ease-in-out duration-150">
                                <i class="fas fa-plus-circle mr-2"></i>
                                Créer le trajet
                            </button>
                        </div>
                    </form>

                    <!-- Prévisualisation du trajet -->
                    <div class="mt-6">
                        <h3 class="text-md font-medium text-gray-800 mb-3">
                            <i class="fas fa-map mr-2 text-secondary"></i>
                            Prévisualisation du trajet
                        </h3>
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                            <div id="route-preview"
                                class="min-h-[150px] flex items-center justify-center text-gray-500">
                                <div class="text-center">
                                    <i class="fas fa-map-marked-alt text-3xl mb-3"></i>
                                    <p>Sélectionnez une ville et des quartiers</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Panneau pour afficher la requête -->
                    <div class="request-panel mt-4">
                        <h4 class="text-gray-700">
                            <i class="fas fa-code mr-2 text-accent"></i>
                            Requête envoyée au serveur
                        </h4>
                        <div id="request-data" class="text-sm text-gray-600">
                            <div class="text-center py-4 text-gray-500">
                                <i class="fas fa-arrow-up text-xl mb-2"></i>
                                <p>Aucune requête n'a été envoyée</p>
                                <p class="text-xs mt-1">Les données de la requête s'afficheront ici</p>
                            </div>
                        </div>
                        <button id="copy-request-btn" class="debug-toggle">
                            <i class="fas fa-copy mr-1"></i> Copier
                        </button>
                    </div>
                </div>
            </div>

            <!-- Colonne de droite: Carte et formulaire -->
            <div class="lg:col-span-2">
                <div class="bg-white shadow-md rounded-lg overflow-hidden mb-6">
                    <div class="map-container">
                        <!-- Carte -->
                        <div id="map"></div>
                        <div id="position-indicator" class="position-indicator hidden"></div>
                    </div>

                    <!-- Formulaire de mise à jour -->
                    <div class="p-4">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-lg font-semibold text-gray-800">Mettre à jour la position</h2>
                            <div class="flex items-center space-x-2">
                                <button id="current-location-btn"
                                    class="flex items-center px-3 py-1 bg-gray-100 border border-gray-300 rounded-md text-xs text-gray-700 hover:bg-gray-200">
                                    <i class="fas fa-location-arrow mr-1"></i>
                                    Ma position
                                </button>
                                <button id="clear-position-btn"
                                    class="flex items-center px-3 py-1 bg-gray-100 border border-gray-300 rounded-md text-xs text-gray-700 hover:bg-gray-200">
                                    <i class="fas fa-times mr-1"></i>
                                    Effacer
                                </button>
                            </div>
                        </div>

                        <form id="update-position-form" class="space-y-4">
                            @csrf
                            <input type="hidden" id="transport-id" name="transport_id"
                                value="{{ $transports->first() ? $transports->first()->id : '' }}">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-latitude mr-1 text-secondary"></i>
                                        Latitude
                                    </label>
                                    <input type="text" id="latitude" name="latitude"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                        required>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-longitude mr-1 text-secondary"></i>
                                        Longitude
                                    </label>
                                    <input type="text" id="longitude" name="longitude"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                        required>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    <i class="fas fa-clock mr-1 text-secondary"></i>
                                    Heure d'arrivée estimée
                                </label>
                                <div class="flex space-x-2">
                                    <input type="time" id="estimated_arrival_time" name="estimated_arrival_time"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <button type="button" id="now-btn"
                                        class="px-3 py-2 bg-gray-100 border border-gray-300 rounded-md text-xs whitespace-nowrap">Maintenant</button>
                                </div>
                            </div>

                            <div class="flex justify-end space-x-3">
                                <button type="reset"
                                    class="flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-200 transition ease-in-out duration-150">
                                    <i class="fas fa-times mr-2"></i>
                                    Annuler
                                </button>
                                <button type="submit" id="update-position-btn"
                                    class="flex items-center px-4 py-2 bg-primary border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-secondary transition ease-in-out duration-150">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    Mettre à jour
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="bg-white shadow-md rounded-lg p-4">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Instructions & Statistiques</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-md font-medium text-gray-800 mb-3 flex items-center">
                                <i class="fas fa-info-circle mr-2 text-primary"></i>
                                Instructions
                            </h3>
                            <ol class="list-decimal list-inside space-y-2 text-gray-700">
                                <li>Sélectionnez un transport dans la liste à gauche</li>
                                <li>Cliquez sur la carte pour définir une nouvelle position</li>
                                <li>Ajustez manuellement les coordonnées si nécessaire</li>
                                <li>Entrez une heure d'arrivée estimée (optionnel)</li>
                                <li>Cliquez sur "Mettre à jour" pour envoyer les données</li>
                                <li>Pour créer un trajet, sélectionnez un chauffeur, une ville et les quartiers
                                    desservis</li>
                            </ol>
                        </div>
                        <div>
                            <h3 class="text-md font-medium text-gray-800 mb-3 flex items-center">
                                <i class="fas fa-chart-bar mr-2 text-green-500"></i>
                                Statistiques
                            </h3>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center bg-gray-50 p-3 rounded-md">
                                    <div class="flex items-center">
                                        <i class="fas fa-bus text-blue-500 mr-3"></i>
                                        <span>Transports actifs</span>
                                    </div>
                                    <span
                                        class="font-bold text-lg">{{ $transports->where('status', 'active')->count() }}</span>
                                </div>
                                <div class="flex justify-between items-center bg-gray-50 p-3 rounded-md">
                                    <div class="flex items-center">
                                        <i class="fas fa-route text-purple-500 mr-3"></i>
                                        <span>Villes couvertes</span>
                                    </div>
                                    <span class="font-bold text-lg">{{ $villes->count() }}</span>
                                </div>
                                <div class="flex justify-between items-center bg-gray-50 p-3 rounded-md">
                                    <div class="flex items-center">
                                        <i class="fas fa-map-marker-alt text-green-500 mr-3"></i>
                                        <span>Quartiers desservis</span>
                                    </div>
                                    <span
                                        class="font-bold text-lg">{{ $villes->sum(fn($ville) => $ville->routes->count()) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // Données des villes et quartiers provenant de la base de données
        const villesData = {!! json_encode(
            $villes->map(function ($ville) {
                return [
                    'id' => $ville->id,
                    'name' => $ville->nom_ville,
                    'routes' => $ville->routes->map(function ($route) {
                        return [
                            'id' => $route->id,
                            'name' => $route->name,
                        ];
                    }),
                ];
            }),
            JSON_UNESCAPED_UNICODE,
        ) !!};

        $(document).ready(function() {
            // Initialiser la carte
            const map = L.map('map').setView([33.9716, -6.8498], 6);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            // Créer un marqueur pour le transport
            let marker = null;

            // Initialiser Select2 pour les villes
            $('#ville-select').select2({
                placeholder: "Sélectionnez une ville",
                allowClear: true
            });

            // Initialiser Select2 pour les quartiers
            $('#quartiers-select').select2({
                placeholder: "Sélectionnez des quartiers",
                allowClear: true,
                closeOnSelect: false
            });

            // Charger les quartiers quand une ville est sélectionnée
            $('#ville-select').on('change', function() {
                const villeId = $(this).val();
                $('#quartiers-select').empty().trigger('change');

                if (villeId) {
                    const ville = villesData.find(v => v.id == villeId);
                    if (ville) {
                        ville.routes.forEach(route => {
                            const option = new Option(route.name, route.id, false, false);
                            $('#quartiers-select').append(option);
                        });
                        $('#quartiers-select').trigger('change');
                    }
                }
            });

            // Mettre à jour la prévisualisation du trajet
            $('#quartiers-select').on('change', function() {
                updateRoutePreview();
            });

            // Fonction pour mettre à jour la prévisualisation
            function updateRoutePreview() {
                const selectedQuartiers = $('#quartiers-select').val();
                const villeId = $('#ville-select').val();
                const preview = $('#route-preview');

                if (!villeId || !selectedQuartiers || selectedQuartiers.length === 0) {
                    preview.html(`
                        <div class="text-center">
                            <i class="fas fa-map-marked-alt text-3xl mb-3 text-gray-400"></i>
                            <p class="text-gray-500">Sélectionnez une ville et des quartiers</p>
                        </div>
                    `);
                    return;
                }

                const ville = villesData.find(v => v.id == villeId);
                const selectedRoutes = ville.routes.filter(r => selectedQuartiers.includes(r.id.toString()));

                // Générer le SVG avec les quartiers sélectionnés
                let svgHtml = `<svg viewBox="0 0 300 120" class="w-full h-auto">`;

                // Générer des positions pour les quartiers
                const positions = [];
                for (let i = 0; i < selectedRoutes.length; i++) {
                    positions.push({
                        x: 20 + i * (280 - 20) / (selectedRoutes.length - 1),
                        y: 60 - Math.sin(i * 0.5) * 40
                    });
                }

                // Dessiner la ligne de trajet
                if (positions.length > 1) {
                    let path = `M${positions[0].x},${positions[0].y}`;
                    for (let i = 1; i < positions.length; i++) {
                        path += ` L${positions[i].x},${positions[i].y}`;
                    }
                    svgHtml += `<path d="${path}" class="route-line" />`;
                }

                // Ajouter les marqueurs de quartiers
                positions.forEach((pos, index) => {
                    svgHtml += `<circle cx="${pos.x}" cy="${pos.y}" r="8" class="route-marker" />`;
                    // Ajouter le nom du quartier pour le premier et le dernier
                    if (index === 0 || index === positions.length - 1) {
                        svgHtml +=
                            `<text x="${pos.x}" y="${pos.y - 12}" text-anchor="middle" font-size="8" fill="#4f46e5">${selectedRoutes[index].name}</text>`;
                    }
                });

                // Points de départ et d'arrivée
                if (positions.length > 0) {
                    svgHtml += `<circle cx="${positions[0].x}" cy="${positions[0].y}" r="4" fill="#fff" />`;
                    svgHtml +=
                        `<circle cx="${positions[positions.length - 1].x}" cy="${positions[positions.length - 1].y}" r="4" fill="#fff" />`;
                }

                svgHtml += `</svg>`;

                // Ajouter la légende
                const legend = `
                    <div class="flex justify-between mt-2 text-sm text-gray-600">
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full bg-accent mr-2"></div>
                            <span>Départ: ${selectedRoutes[0]?.name || ''}</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full bg-primary mr-2"></div>
                            <span>Arrivée: ${selectedRoutes[selectedRoutes.length - 1]?.name || ''}</span>
                        </div>
                    </div>
                `;

                preview.html(svgHtml + legend);
            }

            // Gérer la sélection des transports
            $('.transport-card').on('click', function() {
                // Mettre à jour la classe active
                $('.transport-card').removeClass('active');
                $(this).addClass('active');

                // Récupérer l'ID du transport
                const transportId = $(this).data('transport-id');
                $('#transport-id').val(transportId);

                // Récupérer les coordonnées
                const latitude = $(this).data('latitude');
                const longitude = $(this).data('longitude');
                const currentLocation = $(this).data('current-location');

                // Mettre à jour les champs du formulaire
                $('#latitude').val(latitude);
                $('#longitude').val(longitude);

                // Mettre à jour la carte
                const latLng = [parseFloat(latitude), parseFloat(longitude)];
                map.setView(latLng, 13);

                if (marker) {
                    marker.setLatLng(latLng);
                } else {
                    marker = L.marker(latLng).addTo(map)
                        .bindPopup('Position actuelle du véhicule')
                        .openPopup();
                }
            });

            // Gérer les clics sur la carte
            map.on('click', function(e) {
                const lat = e.latlng.lat.toFixed(6);
                const lng = e.latlng.lng.toFixed(6);

                // Mettre à jour les champs du formulaire
                $('#latitude').val(lat);
                $('#longitude').val(lng);

                // Mettre à jour le marqueur
                if (marker) {
                    marker.setLatLng([lat, lng]);
                } else {
                    marker = L.marker([lat, lng]).addTo(map)
                        .bindPopup('Nouvelle position')
                        .openPopup();
                }
            });

            // Bouton "Ma position"
            $('#current-location-btn').on('click', function() {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function(position) {
                        const lat = position.coords.latitude.toFixed(6);
                        const lng = position.coords.longitude.toFixed(6);

                        $('#latitude').val(lat);
                        $('#longitude').val(lng);

                        const latLng = [parseFloat(lat), parseFloat(lng)];
                        map.setView(latLng, 15);

                        if (marker) {
                            marker.setLatLng(latLng);
                        } else {
                            marker = L.marker(latLng).addTo(map)
                                .bindPopup('Votre position actuelle')
                                .openPopup();
                        }
                    });
                } else {
                    alert('La géolocalisation n\'est pas supportée par votre navigateur');
                }
            });

            // Bouton "Effacer"
            $('#clear-position-btn').on('click', function() {
                $('#latitude').val('');
                $('#longitude').val('');
                if (marker) {
                    map.removeLayer(marker);
                    marker = null;
                }
            });

            // Bouton "Maintenant"
            $('#now-btn').on('click', function() {
                const now = new Date();
                const hours = now.getHours().toString().padStart(2, '0');
                const minutes = now.getMinutes().toString().padStart(2, '0');
                $('#estimated_arrival_time').val(`${hours}:${minutes}`);
            });

            // Soumission du formulaire de mise à jour de position
            $('#update-position-form').on('submit', function(e) {
                e.preventDefault();

                const formData = $(this).serialize();
                const transportId = $('#transport-id').val();
                const button = $('#update-position-btn');
                const originalText = button.html();

                if (!transportId) {
                    alert('Veuillez sélectionner un transport');
                    return;
                }

                // Afficher un indicateur de chargement
                button.html('<span class="loading-spinner"></span> Mise à jour en cours...');
                button.prop('disabled', true);

                $.ajax({
                    url: `/transports/${transportId}/update-location`,
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            // Mettre à jour les informations dans la liste
                            const lastUpdatedElement = $(
                                `.transport-card.active [data-last-updated="${transportId}"]`
                            );
                            if (lastUpdatedElement.length) {
                                lastUpdatedElement.text('À l\'instant');
                            }

                            const currentLocationElement = $(
                                `.transport-card.active [data-current-location="${transportId}"]`
                            );
                            if (currentLocationElement.length) {
                                currentLocationElement.text(
                                    `${$('#latitude').val()}, ${$('#longitude').val()}`);
                            }

                            // Mettre à jour les données dans la carte
                            $(`.transport-card.active`)
                                .data('latitude', $('#latitude').val())
                                .data('longitude', $('#longitude').val())
                                .data('current-location',
                                    `${$('#latitude').val()}, ${$('#longitude').val()}`);

                            alert('Position mise à jour avec succès!');
                        } else {
                            alert('Erreur: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('Une erreur est survenue lors de la mise à jour de la position');
                    },
                    complete: function() {
                        button.html(originalText);
                        button.prop('disabled', false);
                    }
                });
            });

            // Soumission du formulaire de création de trajet
            // Soumission du formulaire de création de trajet
            $('#create-route-form').on('submit', function(e) {
                e.preventDefault();
                
                const formData = $(this).serialize();
                const button = $('#create-route-btn');
                const originalText = button.html();
                const errorsContainer = $('#route-errors');
                
                // Afficher un indicateur de chargement
                button.html('<span class="loading-spinner"></span> Création en cours...');
                button.prop('disabled', true);
                
                // Effacer les erreurs précédentes
                errorsContainer.empty().addClass('hidden');
                
                // Vérification côté client
                const chefourId = $('select[name="driver_id"]').val();
                const villeId = $('#ville-select').val();
                const qartyIds = $('#quartiers-select').val();
                console.log(chefourId,villeId,qartyIds);
                
                if (!chefourId || !villeId || !qartyIds || qartyIds.length === 0) {
                    errorsContainer.html(`
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            <div>
                                <p class="font-medium">Erreur de validation</p>
                                <p class="text-sm">Veuillez remplir tous les champs obligatoires</p>
                            </div>
                        </div>
                    `).removeClass('hidden');
                    button.html(originalText);
                    button.prop('disabled', false);
                    return;
                }
                
                // Afficher la requête avant l'envoi
                const formDataArray = $(this).serializeArray();
                const requestInfo = {
                    method: 'POST',
                    url: '/routes/chefour',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formDataArray
                    
                };
                console.log(formDataArray);
                
                // Formater et afficher la requête
                const requestInfoJSON = JSON.stringify(requestInfo, null, 2);
                $('#request-data').html(`
                    <pre class="bg-gray-800 text-gray-100 p-3 rounded-md text-xs">${requestInfoJSON}</pre>
                `);
                
                // Envoyer la requête
                $.ajax({
                    url: '/routes/chefour',
                    method: 'POST',
                    data: formData,
                    
                    success: function(response) {
                        if (response.success) {
                            // Afficher un message de succès
                            $('#route-preview').html(`
                                <div class="text-center py-4">
                                    <i class="fas fa-check-circle text-green-500 text-4xl mb-3"></i>
                                    <h3 class="text-lg font-semibold text-gray-800">Trajet créé avec succès!</h3>
                                    <p class="text-gray-600 mt-1">${response.message || 'Les quartiers ont été associés au chauffeur.'}</p>
                                </div>
                            `);
                            
                            // Réinitialiser le formulaire
                            $('#create-route-form')[0].reset();
                            $('#quartiers-select').empty().trigger('change');
                            $('#ville-select').val(null).trigger('change');
                        } else {
                            // Afficher l'erreur retournée par le serveur
                            errorsContainer.html(`
                                <div class="error-message">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <div>
                                        <p class="font-medium">Erreur lors de la création</p>
                                        <p class="text-sm">${response.message || 'Une erreur est survenue'}</p>
                                    </div>
                                </div>
                            `).removeClass('hidden');
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = "Une erreur inattendue est survenue";
                        
                        // Essayer d'extraire le message d'erreur de la réponse
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            // Erreur de validation
                            const errors = xhr.responseJSON.errors;
                            errorMessage = "Erreurs de validation:<br>";
                            for (const field in errors) {
                                errorMessage += `- ${errors[field].join('<br>')}`;
                            }
                        } else if (xhr.status === 500) {
                            errorMessage = "Erreur interne du serveur";
                        }
                        
                        errorsContainer.html(`
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                <div>
                                    <p class="font-medium">Erreur serveur</p>
                                    <p class="text-sm">${errorMessage}</p>
                                </div>
                            </div>
                        `).removeClass('hidden');
                    },
                    complete: function() {
                        button.html(originalText);
                        button.prop('disabled', false);
                    }
                });
            });

            // Fonction pour copier la requête dans le presse-papiers
            $('#copy-request-btn').on('click', function() {
                const requestData = $('#request-data pre').text();
                if (requestData) {
                    navigator.clipboard.writeText(requestData).then(() => {
                        const originalText = $(this).html();
                        $(this).html('<i class="fas fa-check mr-1"></i> Copié!');
                        setTimeout(() => {
                            $(this).html(originalText);
                        }, 2000);
                    });
                }
            });

            // Sélectionner le premier transport par défaut
            if ($('.transport-card').length > 0) {
                $('.transport-card').first().trigger('click');
            }
        });
    </script>
</div>
@endsection


