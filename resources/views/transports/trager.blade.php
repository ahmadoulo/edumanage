@extends('layouts.app')

@section('content')
<div>
  <div class="container">
    <header>
      <h1>
        <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 24 24" fill="white">
          <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
        </svg>
        Optimisation d'Itinéraire par Noms de Lieux
      </h1>
      <p class="subtitle">Générez un itinéraire optimal en utilisant uniquement les noms des arrêts</p>
    </header>
    
    <div class="content">
      <div class="control-panel">
        <div class="buttons">
          <button id="loadFromDB" class="btn btn-load">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 16a7.928 7.928 0 0 0 3.428-1.77h-2.137c-.662.75-1.766 1.107-2.876 1.107-2.483 0-4.5-2.015-4.5-4.5s2.017-4.5 4.5-4.5c.787 0 1.49.23 2.1.63.302.197.635.418.973.67.32.24.658.485.956.72.283.222.527.41.717.56l.014.01.005.003A7.93 7.93 0 0 0 8 0a8 8 0 1 0 0 16zm5.5-8a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
              <path d="M7.25 4.25v3.25H4v1.5h3.25V12h1.5V8.999H12v-1.5H8.75V4.25z"/>
            </svg>
            Charger les destinations
          </button>
          <button id="optimizeRoute" class="btn btn-optimize" disabled>
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
              <path d="M14.5 3a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h13zm-13-1A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2h-13z"/>
              <path d="M3 5.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zM3 8a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9A.5.5 0 0 1 3 8zm0 2.5a.5.5 0 0 1 .5-.5h6a.5.5 0 0 1 0 1h-6a.5.5 0 0 1-.5-.5z"/>
            </svg>
            Calculer le trajet optimal
          </button>
        </div>
        
        <div class="progress-container">
          <div class="status-title">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8.515 1.019A7 7 0 0 0 8 1V0a8 8 0 0 1 .589.022l-.074.997zm2.004.45a7.003 7.003 0 0 0-.985-.299l.219-.976c.383.086.76.2 1.126.342l-.36.933zm1.37.71a7.01 7.01 0 0 0-.439-.27l.493-.87a8.025 8.025 0 0 1 .979.654l-.615.789a6.996 6.996 0 0 0-.418-.302zm1.834 1.79a6.99 6.99 0 0 0-.653-.796l.724-.69c.27.285.52.59.747.91l-.818.576zm.744 1.352a7.08 7.08 0 0 0-.214-.468l.893-.45a7.976 7.976 0 0 1 .45 1.088l-.95.313a7.023 7.023 0 0 0-.179-.483zm.53 2.507a6.991 6.991 0 0 0-.1-1.025l.985-.17c.067.386.106.778.116 1.17l-1 .025zm-.131 1.538c.033-.17.06-.339.081-.51l.993.123a7.956 7.956 0 0 1-.23 1.155l-.964-.267c.046-.165.086-.332.12-.501zm-.952 2.379c.184-.29.346-.594.486-.908l.914.405c-.16.36-.345.706-.555 1.038l-.845-.535zm-.964 1.205c.122-.122.239-.248.35-.378l.758.653a8.073 8.073 0 0 1-.401.432l-.707-.707z"/>
              <path d="M8 1a7 7 0 1 0 4.95 11.95l.707.707A8.001 8.001 0 1 1 8 0v1z"/>
              <path d="M7.5 3a.5.5 0 0 1 .5.5v5.21l3.248 1.856a.5.5 0 0 1-.496.868l-3.5-2A.5.5 0 0 1 7 9V3.5a.5.5 0 0 1 .5-.5z"/>
            </svg>
            Progression du chargement
          </div>
          <div class="progress-bar">
            <div id="loadProgress" class="progress"></div>
          </div>
          <div id="waypointCount" class="status-content">0 destinations chargées</div>
        </div>
        
        <div class="status-box">
          <div class="status-item">
            <div class="status-title">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
              </svg>
              État de l'itinéraire
            </div>
            <div id="routeStatus" class="status-content">Prêt à charger les destinations</div>
          </div>
          
          <div class="status-item">
            <div class="status-title">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                <path d="M8 1a7 7 0 1 0 0 14A7 7 0 0 0 8 1zm0 1.5a5.5 5.5 0 1 1 0 11 5.5 5.5 0 0 1 0 11z"/>
                <path d="M8 3.5a.5.5 0 0 0-.5.5v4a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 0-1H8.5V4a.5.5 0 0 0-.5-.5z"/>
              </svg>
              Distance totale
            </div>
            <div id="distanceInfo" class="status-content">--</div>
          </div>
          
          <div class="status-item">
            <div class="status-title">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                <path d="M8 1a7 7 0 1 0 0 14A7 7 0 0 0 8 1zm0 1.5a5.5 5.5 0 1 1 0 11 5.5 5.5 0 0 1 0 11z"/>
                <path d="M8 3.5a.5.5 0 0 0-.5.5v4a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 0-1H8.5V4a.5.5 0 0 0-.5-.5z"/>
              </svg>
              Prochaine étape
            </div>
            <div id="nextStepInfo" class="status-content">--</div>
          </div>
          
          <div class="status-item">
            <div class="status-title">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
              </svg>
              Position actuelle
            </div>
            <div id="positionInfo" class="status-content">En cours de localisation...</div>
          </div>
          
          <div id="errorMessage" class="error-message"></div>
        </div>
        
        <div class="instructions">
          <h3>Comment utiliser</h3>
          <ul>
            <li>Cliquez sur "Charger les destinations" pour importer les arrêts de transport</li>
            <li>L'application convertira automatiquement les noms des rues en coordonnées</li>
            <li>Cliquez sur "Calculer le trajet optimal" pour générer l'itinéraire</li>
            <li>Votre position sera suivie en temps réel sur la carte</li>
            <li>L'application vous guidera vers chaque arrêt dans l'ordre optimal</li>
          </ul>
        </div>
      </div>
      
      <div class="map-container">
        <div id="map"></div>
      </div>
    </div>
    
    <div class="legend">
      <div class="legend-item">
        <div class="legend-color legend-start"></div>
        <span>Position de départ</span>
      </div>
      <div class="legend-item">
        <div class="legend-color legend-waypoint"></div>
        <span>Arrêt intermédiaire</span>
      </div>
      <div class="legend-item">
        <div class="legend-color legend-end"></div>
        <span>Arrêt final</span>
      </div>
      <div class="legend-item">
        <div class="legend-color legend-current"></div>
        <span>Votre position</span>
      </div>
      <div class="legend-item">
        <div class="legend-color legend-next"></div>
        <span>Prochain arrêt</span>
      </div>
    </div>
  </div>

  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>

  <script>
    // Configuration des icônes
    const customIcons = {
      start: L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-green.png',
        iconSize: [32, 41],
        iconAnchor: [16, 41],
        popupAnchor: [1, -34]
      }),
      waypoint: L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-blue.png',
        iconSize: [32, 41],
        iconAnchor: [16, 41],
        popupAnchor: [1, -34]
      }),
      end: L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
        iconSize: [32, 41],
        iconAnchor: [16, 41],
        popupAnchor: [1, -34]
      }),
      current: L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-gold.png',
        iconSize: [32, 41],
        iconAnchor: [16, 41],
        popupAnchor: [1, -34],
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
        shadowSize: [41, 41],
        shadowAnchor: [16, 41]
      }),
      next: L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-violet.png',
        iconSize: [32, 41],
        iconAnchor: [16, 41],
        popupAnchor: [1, -34]
      })
    };

    // Initialisation de la carte
    const map = L.map('map').setView([33.5899, -7.6039], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    // Variables d'état
    let waypoints = [];
    let markers = [];
    let routeControl = null;
    let currentPosition = null;
    let positionMarker = null;
    let positionWatchId = null;
    let nextWaypointIndex = 0;
    let currentRoute = null;
    let nextStepMarker = null;

    // Fonction pour créer un popup stylisé
    function createStyledPopup(title, content) {
      return `
        <div style="min-width: 250px; padding: 10px;">
          <div style="font-size: 1.3em; font-weight: bold; color: #3498db; margin-bottom: 10px; border-bottom: 2px solid #eee; padding-bottom: 8px;">
            ${title}
          </div>
          <div style="color: #2c3e50; line-height: 1.6; font-size: 1.1em;">
            ${content}
          </div>
        </div>
      `;
    }

    // Afficher un message d'erreur
    function showError(message) {
      const errorElement = document.getElementById('errorMessage');
      errorElement.textContent = message;
      setTimeout(() => {
        errorElement.textContent = '';
      }, 5000);
    }

    // Mettre à jour le statut
    function updateStatus(message, isError = false) {
      const statusElement = document.getElementById('routeStatus');
      statusElement.textContent = message;
      statusElement.style.color = isError ? '#e74c3c' : '#2c3e50';
    }

    // Mettre à jour le nombre de destinations
    function updateWaypointCount() {
      const countElement = document.getElementById('waypointCount');
      countElement.textContent = `${waypoints.length} destinations chargées`;
    }

    // Géocodage d'une adresse avec gestion d'erreur
    async function geocodeAddress(address) {
      try {
        const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(address)}`);
        
        if (!response.ok) {
          throw new Error(`Erreur HTTP: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (!data || data.length === 0) {
          throw new Error("Adresse introuvable");
        }
        
        const firstResult = data[0];
        if (!firstResult.lat || !firstResult.lon) {
          throw new Error("Coordonnées invalides");
        }
        
        return {
          lat: parseFloat(firstResult.lat),
          lng: parseFloat(firstResult.lon),
          displayName: firstResult.display_name
        };
      } catch (error) {
        console.error("Erreur de géocodage:", error);
        throw new Error(`Impossible de localiser "${address}": ${error.message}`);
      }
    }

    // Simuler la récupération de données JSON avec noms de lieux
    async function fetchAddressesFromDatabase() {
      // En réalité, vous utiliseriez une API ou un fichier JSON local
      // Voici un exemple de données simulées
      return [
        { id: 1, name: "Place des Nations Unies, Casablanca" },
        { id: 2, name: "Gare Casa-Voyageurs, Casablanca" },
        { id: 3, name: "Mosquée Hassan II, Casablanca" },
        { id: 5, name: "Parc de la Ligue Arabe, Casablanca" }
      ];
    }

    // Charger les destinations depuis la base de données
    document.getElementById('loadFromDB').addEventListener('click', async () => {
      try {
        updateStatus("Chargement des destinations...");
        document.getElementById('loadFromDB').disabled = true;
        document.getElementById('optimizeRoute').disabled = true;
        document.getElementById('errorMessage').textContent = '';

        // Réinitialisation
        waypoints = [];
        markers.forEach(marker => map.removeLayer(marker));
        markers = [];
        if (routeControl) map.removeControl(routeControl);
        if (nextStepMarker) map.removeLayer(nextStepMarker);
        nextWaypointIndex = 0;
        updateWaypointCount();

        // Récupérer les noms des lieux
        const places = await fetchAddressesFromDatabase();
        console.log("Lieux récupérés:", places);

        // Géocoder chaque lieu et créer les waypoints
        const progressBar = document.getElementById('loadProgress');
        let loadedCount = 0;
        
        for (const place of places) {
          try {
            // Géocoder le nom du lieu
            const location = await geocodeAddress(place.name);
            
            waypoints.push({
              id: place.id,
              name: place.name,
              address: location.displayName,
              lat: location.lat,
              lng: location.lng
            });
            
            // Ajouter le marqueur
            const marker = L.marker([location.lat, location.lng], {
              icon: customIcons.waypoint,
              riseOnHover: true
            }).addTo(map)
              .bindPopup(createStyledPopup(
                `Arrêt ${waypoints.length}`,
                `<div><strong>Adresse:</strong> ${place.name}</div>`
              ));
            
            markers.push(marker);
            
            // Mettre à jour la barre de progression
            loadedCount++;
            progressBar.style.width = `${(loadedCount / places.length) * 100}%`;
          } catch (error) {
            console.error(`Erreur avec le lieu ${place.name}:`, error);
            showError(`Erreur avec le lieu ${place.name}: ${error.message}`);
          }
        }

        updateWaypointCount();
        updateStatus(`${waypoints.length} destinations chargées avec succès`);
        
        if (waypoints.length > 0 && currentPosition) {
          document.getElementById('optimizeRoute').disabled = false;
        }
        
      } catch (error) {
        console.error("Erreur:", error);
        showError("Erreur lors du chargement: " + error.message);
        updateStatus("Erreur lors du chargement", true);
      } finally {
        document.getElementById('loadFromDB').disabled = false;
      }
    });

    // Calcul de distance simplifié (en kilomètres)
    function calculateDistance(lat1, lon1, lat2, lon2) {
      const R = 6371; // Rayon de la Terre en km
      const dLat = (lat2 - lat1) * Math.PI / 180;
      const dLon = (lon2 - lon1) * Math.PI / 180;
      const a = 
        Math.sin(dLat/2) * Math.sin(dLat/2) +
        Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * 
        Math.sin(dLon/2) * Math.sin(dLon/2);
      const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
      return R * c;
    }

    // Algorithme pour trouver le trajet le plus court
    async function findShortestRoute(startPoint, points) {
      if (!points || points.length === 0) return [];
      
      try {
        let remainingPoints = [...points];
        const optimizedRoute = [];
        let currentPoint = startPoint;
        
        while (remainingPoints.length > 0) {
          let closestPoint = null;
          let closestDistance = Infinity;
          let closestIndex = -1;
          
          for (let i = 0; i < remainingPoints.length; i++) {
            const point = remainingPoints[i];
            const distance = calculateDistance(
              currentPoint.lat, currentPoint.lng,
              point.lat, point.lng
            );
            
            if (distance < closestDistance) {
              closestDistance = distance;
              closestPoint = point;
              closestIndex = i;
            }
          }
          
          if (closestPoint) {
            optimizedRoute.push(closestPoint);
            remainingPoints.splice(closestIndex, 1);
            currentPoint = closestPoint;
          }
        }
        
        return optimizedRoute;
      } catch (error) {
        console.error("Erreur dans findShortestRoute:", error);
        throw error;
      }
    }

    // Mettre à jour l'affichage de la prochaine étape
    function updateNextStepInfo() {
      if (!currentRoute || !currentRoute.routes || currentRoute.routes.length === 0) {
        document.getElementById('nextStepInfo').textContent = "--";
        return;
      }
      
      const route = currentRoute.routes[0];
      
      if (nextWaypointIndex >= route.waypoints.length - 1) {
        document.getElementById('nextStepInfo').textContent = "Trajet terminé";
        return;
      }
      
      try {
        const nextWaypoint = route.waypoints[nextWaypointIndex + 1];
        const currentSegment = route.segments[nextWaypointIndex];
        
        if (!currentSegment || !nextWaypoint) {
          document.getElementById('nextStepInfo').textContent = "--";
          return;
        }
        
        const distance = (currentSegment.distance / 1000).toFixed(1);
        const time = (currentSegment.time / 60).toFixed(0);
        
        document.getElementById('nextStepInfo').innerHTML = `
          ${nextWaypoint.name || 'Destination'} (${distance} km, ${time} min)
        `;
        
        // Mettre à jour le marqueur de la prochaine étape
        if (nextStepMarker) {
          map.removeLayer(nextStepMarker);
        }
        
        if (nextWaypoint.latLng) {
          nextStepMarker = L.marker(
            [nextWaypoint.latLng.lat, nextWaypoint.latLng.lng], 
            {icon: customIcons.next}
          ).addTo(map)
           .bindPopup(createStyledPopup(
             "Prochaine destination",
             `<div>${nextWaypoint.name || 'Destination'}</div>
              <div style="margin-top: 10px;">
                Distance: ${distance} km<br>
                Temps estimé: ${time} minutes
              </div>`
           ));
        }
      } catch (error) {
        console.error("Erreur dans updateNextStepInfo:", error);
        document.getElementById('nextStepInfo').textContent = "--";
      }
    }

    // Optimiser l'itinéraire
    document.getElementById('optimizeRoute').addEventListener('click', async () => {
      if (!currentPosition || waypoints.length === 0) {
        updateStatus("Position actuelle ou destinations manquantes", true);
        return;
      }
      
      updateStatus("Calcul du trajet optimal en cours...");
      document.getElementById('optimizeRoute').disabled = true;
      document.getElementById('errorMessage').textContent = '';
      
      try {
        // Point de départ (position actuelle)
        const startPoint = {
          lat: currentPosition.lat,
          lng: currentPosition.lng,
          name: "Votre position"
        };
        
        // Trouver le trajet le plus court
        const optimizedPoints = await findShortestRoute(startPoint, waypoints);
        
        if (!optimizedPoints || optimizedPoints.length === 0) {
          throw new Error("Impossible de calculer un trajet optimal");
        }
        
        waypoints = optimizedPoints;
        nextWaypointIndex = 0;
        
        // Mettre à jour les marqueurs
        markers.forEach(marker => map.removeLayer(marker));
        markers = [];
        
        waypoints.forEach((wp, index) => {
          const isLast = index === waypoints.length - 1;
          const marker = L.marker([wp.lat, wp.lng], {
            icon: isLast ? customIcons.end : customIcons.waypoint,
            riseOnHover: true
          }).addTo(map)
            .bindPopup(createStyledPopup(
              `Arrêt ${index + 1}`,
              `<div><strong>Adresse:</strong> ${wp.name}</div>`
            ));
          markers.push(marker);
        });
        
        // Créer l'itinéraire
        if (routeControl) {
          map.removeControl(routeControl);
        }
        
        const waypointsLatLng = [
          L.latLng(startPoint.lat, startPoint.lng),
          ...waypoints.map(wp => L.latLng(wp.lat, wp.lng))
        ];
        
        routeControl = L.Routing.control({
          waypoints: waypointsLatLng,
          routeWhileDragging: false,
          show: true,
          addWaypoints: false,
          draggableWaypoints: false,
          fitSelectedRoutes: true,
          lineOptions: {
            styles: [{color: '#3498db', opacity: 0.8, weight: 6}]
          },
          createMarker: function(i, wp, n) {
            if (i === 0) {
              return L.marker(wp.latLng, {
                icon: customIcons.start,
                zIndexOffset: 1000
              }).bindPopup(createStyledPopup(
                "Départ",
                "Votre position actuelle"
              ));
            } else if (i === n - 1) {
              return L.marker(wp.latLng, {
                icon: customIcons.end
              }).bindPopup(createStyledPopup(
                "Arrêt final",
                waypoints[i-1].name
              ));
            }
            return null;
          }
        }).addTo(map);
        
        routeControl.on('routesfound', function(e) {
          try {
            if (!e.routes || e.routes.length === 0) {
              throw new Error("Aucun itinéraire trouvé");
            }
            
            currentRoute = e;
            const route = e.routes[0];
            
            if (!route.summary) {
              throw new Error("Données d'itinéraire incomplètes");
            }
            
            const distance = (route.summary.totalDistance / 1000).toFixed(1);
            const time = (route.summary.totalTime / 60).toFixed(0);
            
            document.getElementById('distanceInfo').innerHTML = `
              ${distance} km (${time} min)
            `;
            
            updateStatus("Trajet optimal calculé - Suivi en cours");
            updateNextStepInfo();
          } catch (error) {
            console.error("Erreur dans routesfound:", error);
            updateStatus("Erreur lors du traitement de l'itinéraire", true);
            showError(error.message);
          } finally {
            document.getElementById('optimizeRoute').disabled = false;
          }
        });
        
        routeControl.on('routingerror', function(e) {
          const errorMsg = e.error && e.error.message ? e.error.message : "Erreur inconnue";
          console.error("Erreur de routage:", errorMsg);
          updateStatus("Erreur lors du calcul de l'itinéraire", true);
          showError(errorMsg);
          document.getElementById('optimizeRoute').disabled = false;
        });
        
      } catch (error) {
        console.error("Erreur dans optimizeRoute:", error);
        updateStatus("Erreur lors du calcul du trajet", true);
        showError(error.message);
        document.getElementById('optimizeRoute').disabled = false;
      }
    });

    // Vérifier si l'utilisateur a atteint une destination
    function checkWaypointReached(position) {
      if (!currentRoute || !currentRoute.routes || currentRoute.routes.length === 0) {
        return;
      }
      
      try {
        const route = currentRoute.routes[0];
        
        if (nextWaypointIndex >= route.waypoints.length - 1) {
          return;
        }
        
        const nextWaypoint = route.waypoints[nextWaypointIndex + 1];
        
        if (!nextWaypoint || !nextWaypoint.latLng) {
          return;
        }
        
        const distance = calculateDistance(
          position.lat,
          position.lng,
          nextWaypoint.latLng.lat,
          nextWaypoint.latLng.lng
        );
        
        // Si à moins de 200m de la destination, considérer comme atteinte
        if (distance < 0.2) {
          nextWaypointIndex++;
          
          // Mettre à jour l'interface
          updateNextStepInfo();
          
          if (nextWaypointIndex < waypoints.length) {
            waypoints[nextWaypointIndex - 1].visited = true;
          }
          
          if (nextWaypointIndex === route.waypoints.length - 1) {
            updateStatus("Félicitations ! Vous avez atteint votre destination finale");
            if (nextStepMarker) {
              map.removeLayer(nextStepMarker);
              nextStepMarker = null;
            }
          } else {
            updateStatus(`Arrêt atteint ! Prochain arrêt: ${route.waypoints[nextWaypointIndex + 1].name}`);
          }
        }
      } catch (error) {
        console.error("Erreur dans checkWaypointReached:", error);
      }
    }

    // Mettre à jour la position de l'utilisateur
    function updateUserPosition(position) {
      try {
        const now = new Date();
        currentPosition = {
          lat: position.coords.latitude,
          lng: position.coords.longitude,
          accuracy: position.coords.accuracy,
          timestamp: now
        };
        
        // Mettre à jour ou créer le marqueur
        if (positionMarker) {
          positionMarker.setLatLng([currentPosition.lat, currentPosition.lng]);
        } else {
          positionMarker = L.marker([currentPosition.lat, currentPosition.lng], {
            icon: customIcons.current,
            zIndexOffset: 1000
          }).addTo(map)
            .bindPopup(createStyledPopup(
              "Votre position",
              `Précision: ~${Math.round(currentPosition.accuracy)} mètres`
            ))
            .openPopup();
        }
        
        // Mettre à jour l'affichage
        document.getElementById('positionInfo').textContent = `
          ${now.toLocaleTimeString()} | Précision: ~${Math.round(currentPosition.accuracy)} mètres
        `;
        
        // Vérifier si l'utilisateur a atteint une destination
        checkWaypointReached(currentPosition);
        
      } catch (error) {
        console.error("Erreur dans updateUserPosition:", error);
      }
    }

    // Démarrer le suivi de position
    function startPositionTracking() {
      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
          position => {
            updateUserPosition(position);
            document.getElementById('optimizeRoute').disabled = waypoints.length === 0;
            map.setView([position.coords.latitude, position.coords.longitude], 15);
          },
          error => {
            console.error("Erreur de géolocalisation:", error);
            updateStatus("Géolocalisation désactivée", true);
            document.getElementById('positionInfo').textContent = "Géolocalisation non disponible";
            showError("Activez la géolocalisation pour utiliser cette fonctionnalité");
          },
          { enableHighAccuracy: true, timeout: 10000 }
        );
        
        positionWatchId = navigator.geolocation.watchPosition(
          position => updateUserPosition(position),
          error => console.error("Erreur de suivi:", error),
          { 
            enableHighAccuracy: true,
            maximumAge: 5000,
            timeout: 10000
          }
        );
      } else {
        updateStatus("Géolocalisation non supportée", true);
        document.getElementById('positionInfo').textContent = "Géolocalisation non supportée";
        showError("Votre navigateur ne supporte pas la géolocalisation");
      }
    }

    // Initialisation
    startPositionTracking();
    
    // Nettoyage
    window.addEventListener('beforeunload', () => {
      if (positionWatchId) navigator.geolocation.clearWatch(positionWatchId);
    });
  </script>
</div>
 @endsection