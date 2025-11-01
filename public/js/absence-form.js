// Dynamic student filtering based on class selection
document.addEventListener('DOMContentLoaded', function() {
    const classSelect = document.getElementById('class_id');
    const studentSelect = document.getElementById('student_id');
    
    if (classSelect && studentSelect) {
        classSelect.addEventListener('change', function () {
            const classId = this.value;
            const studentOptions = studentSelect.querySelectorAll('option[data-class-id]');
            const hint = document.getElementById('student-hint');

            // Reset student selection
            studentSelect.value = '';
            if (hint) {
                hint.textContent = "Sélectionnez l'élève concerné par l'absence.";
                hint.classList.remove('text-green-600');
            }

            // Show/hide student options based on class
            studentOptions.forEach(option => {
                if (!classId || option.getAttribute('data-class-id') === classId) {
                    option.style.display = '';
                } else {
                    option.style.display = 'none';
                }
            });
        });

        // Dynamic feedback for student select
        studentSelect.addEventListener('change', function () {
            const hint = document.getElementById('student-hint');
            if (hint) {
                if (this.value) {
                    hint.textContent = 'Élève sélectionné.';
                    hint.classList.add('text-green-600');
                } else {
                    hint.textContent = "Sélectionnez l'élève concerné par l'absence.";
                    hint.classList.remove('text-green-600');
                }
            }
        });
    }
});
