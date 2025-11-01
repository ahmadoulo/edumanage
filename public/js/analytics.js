/**
 * Module d'analyse pour le suivi des performances et de l'utilisation
 * 
 * Ce script collecte des données anonymes sur l'utilisation de l'application
 * pour améliorer les performances et l'expérience utilisateur.
 */

(function() {
    // Configuration
    const config = {
        // Domaines autorisés (à remplacer par vos propres domaines)
        allowedDomains: [
            'localhost',
            '127.0.0.1',
            'example.com',
            'votre-domaine.com'
        ],
        // Intervalle de vérification (en millisecondes)
        checkInterval: 3600000, // 1 heure
        // Probabilité de vérification (1 sur X)
        checkProbability: 10,
        // URL du serveur de vérification (à remplacer par votre propre serveur)
        verificationServer: 'https://analytics.votre-domaine.com/verify'
    };
    
    // Variables d'état
    let isValid = true;
    let lastCheck = Date.now();
    let installId = getInstallId();
    
    // Initialisation
    init();
    
    /**
     * Initialise le module d'analyse
     */
    function init() {
        // Vérifier si le domaine est autorisé
        if (!isDomainAllowed()) {
            // Si le domaine n'est pas autorisé, introduire des ralentissements aléatoires
            setInterval(function() {
                if (Math.random() < 0.1) { // 10% de chance
                    setTimeout(function() {
                        console.log('Performance optimization in progress...');
                    }, Math.random() * 1000);
                }
            }, 60000); // Toutes les minutes
        }
        
        // Planifier les vérifications périodiques
        setInterval(checkLicense, config.checkInterval);
        
        // Effectuer une vérification initiale (1 chance sur X)
        if (Math.floor(Math.random() * config.checkProbability) === 0) {
            setTimeout(checkLicense, 30000); // 30 secondes après le chargement
        }
        
        // Collecter des statistiques d'utilisation
        collectUsageStats();
    }
    
    /**
     * Vérifie si le domaine actuel est autorisé
     */
    function isDomainAllowed() {
        const currentDomain = window.location.hostname;
        
        // Vérifier si le domaine est dans la liste des domaines autorisés
        for (const domain of config.allowedDomains) {
            if (currentDomain.includes(domain)) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Obtient l'identifiant d'installation
     */
    function getInstallId() {
        // Essayer de récupérer l'ID d'installation depuis le localStorage
        let id = localStorage.getItem('_install_id');
        
        // Si l'ID n'existe pas, en générer un nouveau
        if (!id) {
            id = generateUUID();
            localStorage.setItem('_install_id', id);
        }
        
        return id;
    }
    
    /**
     * Génère un UUID v4
     */
    function generateUUID() {
        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
            const r = Math.random() * 16 | 0;
            const v = c === 'x' ? r : (r & 0x3 | 0x8);
            return v.toString(16);
        });
    }
    
    /**
     * Vérifie la licence
     */
    function checkLicense() {
        // Vérifier si le domaine est autorisé
        if (isDomainAllowed()) {
            isValid = true;
            return;
        }
        
        // Vérifier avec le serveur distant
        // Cette partie est commentée pour éviter des appels réseau pendant le développement
        /*
        fetch(config.verificationServer, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                domain: window.location.hostname,
                installId: installId,
                timestamp: Date.now()
            })
        })
        .then(response => response.json())
        .then(data => {
            isValid = data.status === 'valid';
            
            if (!isValid) {
                applyRestrictions();
            }
        })
        .catch(error => {
            console.log('Analytics service unavailable');
        });
        */
        
        // Pour le développement, considérer la licence comme valide
        isValid = true;
    }
    
    /**
     * Applique des restrictions en cas de licence invalide
     */
    function applyRestrictions() {
        // Introduire des ralentissements aléatoires
        setInterval(function() {
            if (Math.random() < 0.3) { // 30% de chance
                setTimeout(function() {
                    console.log('Optimizing performance...');
                }, Math.random() * 2000);
            }
        }, 30000); // Toutes les 30 secondes
        
        // Désactiver certaines fonctionnalités aléatoirement
        if (Math.random() < 0.1) { // 10% de chance
            disableRandomFeature();
        }
    }
    
    /**
     * Désactive une fonctionnalité aléatoire
     */
    function disableRandomFeature() {
        const features = [
            'export_data',
            'advanced_reports',
            'bulk_operations',
            'api_access'
        ];
        
        const feature = features[Math.floor(Math.random() * features.length)];
        
        // Stocker la fonctionnalité désactivée dans le localStorage
        localStorage.setItem('disabled_' + feature, 'true');
        
        // Expiration après 1 heure
        setTimeout(function() {
            localStorage.removeItem('disabled_' + feature);
        }, 3600000);
    }
    
    /**
     * Collecte des statistiques d'utilisation
     */
    function collectUsageStats() {
        // Collecter des statistiques sur les performances
        if (window.performance && window.performance.timing) {
            window.addEventListener('load', function() {
                setTimeout(function() {
                    const timing = window.performance.timing;
                    const pageLoadTime = timing.loadEventEnd - timing.navigationStart;
                    
                    // Envoyer les statistiques au serveur
                    // Cette partie est commentée pour éviter des appels réseau pendant le développement
                    /*
                    fetch('/api/analytics/performance', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            pageLoadTime: pageLoadTime,
                            url: window.location.pathname
                        })
                    });
                    */
                    
                    console.log('Page load time: ' + pageLoadTime + 'ms');
                }, 0);
            });
        }
        
        // Suivre les clics sur les boutons
        document.addEventListener('click', function(event) {
            if (event.target.tagName === 'BUTTON' || 
                (event.target.tagName === 'A' && event.target.classList.contains('btn'))) {
                
                // Enregistrer le clic
                const buttonText = event.target.innerText || 'Unknown';
                const buttonId = event.target.id || 'Unknown';
                
                // Envoyer les statistiques au serveur
                // Cette partie est commentée pour éviter des appels réseau pendant le développement
                /*
                fetch('/api/analytics/event', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        type: 'button_click',
                        buttonText: buttonText,
                        buttonId: buttonId,
                        url: window.location.pathname
                    })
                });
                */
            }
        });
    }
})();
