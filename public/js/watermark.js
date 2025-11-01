/**
 * Copyright (c) 2025 Mohamed Elkhouli. Tous droits réservés.
 * 
 * Ce fichier fait partie d'un logiciel propriétaire et ne peut être
 * copié, modifié, distribué ou utilisé sans l'autorisation écrite
 * explicite de Mohamed Elkhouli.
 * 
 * Toute utilisation non autorisée est strictement interdite.
 */

// Fonction pour ajouter un filigrane à la page
(function() {
    // Fonction pour créer le filigrane
    function createWatermark() {
        // Créer l'élément de filigrane
        const watermark = document.createElement('div');
        
        // Définir le style du filigrane
        watermark.style.position = 'fixed';
        watermark.style.top = '0';
        watermark.style.left = '0';
        watermark.style.width = '100%';
        watermark.style.height = '100%';
        watermark.style.pointerEvents = 'none';
        watermark.style.zIndex = '1000000';
        watermark.style.opacity = '0.07';
        watermark.style.userSelect = 'none';
        
        // Créer un canvas pour dessiner le filigrane
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        
        // Définir la taille du canvas
        canvas.width = 400;
        canvas.height = 300;
        
        // Dessiner le texte du filigrane
        ctx.font = 'bold 24px Arial';
        ctx.fillStyle = '#000';
        ctx.translate(200, 150);
        ctx.rotate(-Math.PI / 6); // Rotation de -30 degrés
        ctx.textAlign = 'center';
        
        // Texte du filigrane
        const text = 'Propriété de Mohamed Elkhouli';
        const licenseId = 'ID: ' + generateLicenseId();
        
        // Dessiner le texte principal
        ctx.fillText(text, 0, 0);
        
        // Dessiner l'ID de licence
        ctx.font = 'bold 16px Arial';
        ctx.fillText(licenseId, 0, 30);
        
        // Définir l'image de fond
        watermark.style.backgroundImage = 'url(' + canvas.toDataURL() + ')';
        watermark.style.backgroundRepeat = 'repeat';
        
        // Ajouter le filigrane au document
        document.body.appendChild(watermark);
        
        // Stocker une référence au filigrane
        window._watermark = watermark;
    }
    
    // Fonction pour générer un ID de licence basé sur le domaine
    function generateLicenseId() {
        const domain = window.location.hostname;
        let hash = 0;
        
        for (let i = 0; i < domain.length; i++) {
            const char = domain.charCodeAt(i);
            hash = ((hash << 5) - hash) + char;
            hash = hash & hash; // Convertir en entier 32 bits
        }
        
        // Convertir en hexadécimal et prendre les 8 derniers caractères
        return Math.abs(hash).toString(16).slice(-8).toUpperCase();
    }
    
    // Fonction pour vérifier et restaurer le filigrane s'il a été supprimé
    function checkWatermark() {
        if (!document.body.contains(window._watermark)) {
            createWatermark();
        }
    }
    
    // Créer le filigrane initial
    if (document.body) {
        createWatermark();
    } else {
        document.addEventListener('DOMContentLoaded', createWatermark);
    }
    
    // Vérifier périodiquement si le filigrane existe toujours
    setInterval(checkWatermark, 1000);
    
    // Empêcher la suppression du filigrane via la console
    Object.defineProperty(window, '_watermark', {
        configurable: false,
        writable: false
    });
    
    // Empêcher l'inspection du filigrane
    if (window._watermark) {
        window._watermark.__defineGetter__('innerHTML', function() {
            return 'Protected content';
        });
    }
})();
