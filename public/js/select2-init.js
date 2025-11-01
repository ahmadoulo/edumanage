/**
 * Initialisation globale de Select2 pour tous les éléments select
 */
$(document).ready(function() {
    // Initialiser tous les éléments select multiples avec Select2
    $('select[multiple]').select2({
        placeholder: "Sélectionner des options",
        allowClear: true,
        width: '100%'
    });
    
    // Initialiser tous les éléments select simples avec Select2
    $('select:not([multiple])').select2({
        placeholder: "Sélectionner une option",
        allowClear: true,
        width: '100%'
    });
    
    // Fonctions utilitaires pour les filtres
    
    /**
     * Filtre les options d'un select en fonction d'un attribut data
     * @param {string} selectId - ID du select à filtrer
     * @param {string} filterId - ID du select qui sert de filtre
     * @param {string} dataAttr - Attribut data à utiliser pour le filtrage
     */
    window.filterSelectByData = function(selectId, filterId, dataAttr) {
        const $select = $('#' + selectId);
        const $filter = $('#' + filterId);
        
        $filter.on('change', function() {
            const filterValue = $(this).val();
            
            // Réinitialiser la sélection
            $select.val(null).trigger('change');
            
            // Reconstruire les options
            $select.select2('destroy');
            
            // Filtrer les options
            if (filterValue) {
                $select.find('option').each(function() {
                    if ($(this).data(dataAttr) == filterValue || $(this).val() === '') {
                        $(this).prop('disabled', false);
                    } else {
                        $(this).prop('disabled', true);
                    }
                });
            } else {
                // Si aucun filtre n'est sélectionné, activer toutes les options
                $select.find('option').prop('disabled', false);
            }
            
            // Réinitialiser Select2
            $select.select2({
                placeholder: $select.data('placeholder') || "Sélectionner une option",
                allowClear: true,
                width: '100%'
            });
        });
        
        // Déclencher le filtre initial si une valeur est déjà sélectionnée
        if ($filter.val()) {
            $filter.trigger('change');
        }
    };
});
