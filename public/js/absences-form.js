/**
 * Script pour la gestion du formulaire d'absences
 */
$(document).ready(function() {
    // Initialiser Select2 pour les sélecteurs spécifiques
    $('#class_id').select2({
        placeholder: "Sélectionner une classe",
        allowClear: true,
        width: '100%'
    });
    
    $('#student_id').select2({
        placeholder: "Sélectionner un élève",
        allowClear: true,
        width: '100%'
    });
    
    $('#subject_id').select2({
        placeholder: "Sélectionner une matière",
        allowClear: true,
        width: '100%'
    });
    
    $('#absence_type').select2({
        minimumResultsForSearch: Infinity, // Désactive la recherche pour les petites listes
        width: '100%'
    });
    
    // Filtrage dynamique des étudiants en fonction de la classe sélectionnée
    $('#class_id').on('change', function () {
        const classId = $(this).val();
        const hint = $('#student-hint');
        
        // Réinitialiser la sélection d'étudiant
        $('#student_id').val(null).trigger('change');
        hint.text('Sélectionnez l\'élève concerné par l\'absence.');
        hint.removeClass('text-green-600');
        
        // Filtrer les étudiants en fonction de la classe
        if (classId) {
            // Reconstruire les options de Select2 pour les étudiants
            $('#student_id').select2('destroy');
            
            // Cacher les options qui ne correspondent pas à la classe
            $('#student_id option').each(function() {
                if ($(this).data('class-id') == classId || $(this).val() === '') {
                    $(this).prop('disabled', false);
                } else {
                    $(this).prop('disabled', true);
                }
            });
            
            // Réinitialiser Select2
            $('#student_id').select2({
                placeholder: "Sélectionner un élève",
                allowClear: true,
                width: '100%'
            });
        } else {
            // Si aucune classe n'est sélectionnée, activer toutes les options
            $('#student_id').select2('destroy');
            $('#student_id option').prop('disabled', false);
            $('#student_id').select2({
                placeholder: "Sélectionner un élève",
                allowClear: true,
                width: '100%'
            });
        }
    });
    
    // Retour dynamique pour la sélection d'étudiant
    $('#student_id').on('change', function () {
        const hint = $('#student-hint');
        if ($(this).val()) {
            hint.text('Élève sélectionné.');
            hint.addClass('text-green-600');
        } else {
            hint.text('Sélectionnez l\'élève concerné par l\'absence.');
            hint.removeClass('text-green-600');
        }
    });
    
    // Basculer l'affichage des champs de plage horaire en fonction du type d'absence
    $('#absence_type').on('change', function() {
        const timeRangeContainer = $('#time_range_container');
        const startTimeInput = $('#start_time');
        const endTimeInput = $('#end_time');
        
        if ($(this).val() === 'specific_hours') {
            timeRangeContainer.show();
            startTimeInput.prop('required', true);
            endTimeInput.prop('required', true);
        } else {
            timeRangeContainer.hide();
            startTimeInput.prop('required', false);
            endTimeInput.prop('required', false);
            startTimeInput.val('');
            endTimeInput.val('');
        }
    });
    
    // Initialiser la visibilité de la plage horaire en fonction de la valeur initiale
    const absenceType = $('#absence_type').val();
    const timeRangeContainer = $('#time_range_container');
    const startTimeInput = $('#start_time');
    const endTimeInput = $('#end_time');
    
    if (absenceType === 'specific_hours') {
        timeRangeContainer.show();
        startTimeInput.prop('required', true);
        endTimeInput.prop('required', true);
    } else {
        timeRangeContainer.hide();
        startTimeInput.prop('required', false);
        endTimeInput.prop('required', false);
    }
    
    // Déclencher le filtre initial si une classe est déjà sélectionnée
    if ($('#class_id').val()) {
        $('#class_id').trigger('change');
    }
});
