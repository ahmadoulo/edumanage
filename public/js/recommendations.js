/**
 * Script pour la page des recommandations
 */
document.addEventListener('DOMContentLoaded', function() {
    // Animation pour les cartes de recommandations
    animateRecommendations();
    
    // Initialiser les graphiques si présents
    initCharts();
    
    // Ajouter des interactions aux outils d'étude
    setupStudyTools();
});

/**
 * Anime les cartes de recommandations avec un délai
 */
function animateRecommendations() {
    const recommendations = document.querySelectorAll('.recommendation-card');
    
    recommendations.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 100 * index);
    });
}

/**
 * Initialise les graphiques de progression
 */
function initCharts() {
    const chartCanvas = document.getElementById('grades-chart');
    
    if (!chartCanvas) return;
    
    // Récupérer les données des notes
    const subjects = [];
    const grades = [];
    const colors = [];
    
    document.querySelectorAll('[data-subject]').forEach(el => {
        subjects.push(el.dataset.subject);
        grades.push(parseFloat(el.dataset.grade));
        
        // Déterminer la couleur en fonction de la note
        const grade = parseFloat(el.dataset.grade);
        if (grade >= 15) {
            colors.push('#16a34a'); // Vert
        } else if (grade >= 10) {
            colors.push('#2563eb'); // Bleu
        } else {
            colors.push('#dc2626'); // Rouge
        }
    });
    
    // Créer le graphique
    new Chart(chartCanvas, {
        type: 'bar',
        data: {
            labels: subjects,
            datasets: [{
                label: 'Notes',
                data: grades,
                backgroundColor: colors,
                borderColor: colors,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 20,
                    ticks: {
                        stepSize: 5
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.raw + '/20';
                        }
                    }
                }
            }
        }
    });
}

/**
 * Configure les interactions pour les outils d'étude
 */
function setupStudyTools() {
    const studyTools = document.querySelectorAll('.study-tool');
    
    studyTools.forEach(tool => {
        tool.addEventListener('mouseenter', function() {
            const icon = this.querySelector('.study-tool-icon i');
            if (icon) {
                icon.classList.add('fa-beat');
            }
        });
        
        tool.addEventListener('mouseleave', function() {
            const icon = this.querySelector('.study-tool-icon i');
            if (icon) {
                icon.classList.remove('fa-beat');
            }
        });
    });
}

/**
 * Associe une icône à une matière
 */
function getSubjectIcon(subjectName) {
    const subjectMap = {
        'Mathématiques': 'fa-calculator',
        'Français': 'fa-book',
        'Anglais': 'fa-language',
        'Histoire': 'fa-landmark',
        'Géographie': 'fa-globe-europe',
        'Physique': 'fa-atom',
        'Chimie': 'fa-flask',
        'SVT': 'fa-leaf',
        'Technologie': 'fa-microchip',
        'EPS': 'fa-running',
        'Arts Plastiques': 'fa-palette',
        'Musique': 'fa-music',
        'Philosophie': 'fa-brain',
        'Économie': 'fa-chart-line',
        'Informatique': 'fa-laptop-code'
    };
    
    // Recherche partielle dans les clés
    for (const [key, icon] of Object.entries(subjectMap)) {
        if (subjectName.toLowerCase().includes(key.toLowerCase())) {
            return icon;
        }
    }
    
    // Icône par défaut
    return 'fa-book-open';
}

/**
 * Détermine la classe CSS pour l'icône d'une matière
 */
function getSubjectIconClass(subjectName) {
    const subjectMap = {
        'Mathématiques': 'subject-icon-math',
        'Français': 'subject-icon-french',
        'Anglais': 'subject-icon-english',
        'Histoire': 'subject-icon-history',
        'Géographie': 'subject-icon-history',
        'Physique': 'subject-icon-physics',
        'Chimie': 'subject-icon-physics',
        'SVT': 'subject-icon-biology',
        'Technologie': 'subject-icon-technology',
        'EPS': 'subject-icon-sport',
        'Arts Plastiques': 'subject-icon-art',
        'Musique': 'subject-icon-music',
        'Philosophie': 'subject-icon-philosophy',
        'Économie': 'subject-icon-economics',
        'Informatique': 'subject-icon-computer'
    };
    
    // Recherche partielle dans les clés
    for (const [key, className] of Object.entries(subjectMap)) {
        if (subjectName.toLowerCase().includes(key.toLowerCase())) {
            return className;
        }
    }
    
    // Classe par défaut
    return 'subject-icon-default';
}
