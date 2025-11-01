<div class="bg-white shadow-lg rounded-lg overflow-hidden mb-6">
    <div class="bg-gradient-to-r from-purple-500 to-indigo-600 p-6 text-white">
        <div class="flex items-center">
            <div class="h-12 w-12 rounded-full bg-white flex items-center justify-center text-indigo-600">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-xl font-bold">Conseils Personnalisés</h3>
                <p class="text-indigo-100">Recommandations basées sur vos performances</p>
            </div>
        </div>
    </div>
    <div class="p-6" id="ai-advice-container">
        <div class="relative">
            <div class="absolute -left-2 -top-2">
                <svg class="w-8 h-8 text-indigo-200" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                </svg>
            </div>
            <div class="pl-6 pr-2 py-2 text-gray-700 italic">
                <p>Bienvenue dans tes conseils personnalisés ! Voici quelques astuces générales pour réussir :</p>
                <ul class="list-disc pl-5 mt-2 space-y-1">
                    <li>Organise ton temps d'étude avec un planning hebdomadaire</li>
                    <li>Révise régulièrement plutôt qu'intensément avant les examens</li>
                    <li>Participe activement en classe et pose des questions</li>
                    <li>Utilise des méthodes variées pour mémoriser (fiches, schémas, etc.)</li>
                    <li>Prends soin de toi : sommeil, alimentation et activité physique</li>
                </ul>
                <p class="mt-2 text-indigo-600 font-medium">Clique sur le bouton ci-dessous pour obtenir des conseils personnalisés basés sur tes résultats récents.</p>
            </div>
            <div class="absolute -right-2 -bottom-2 transform rotate-180">
                <svg class="w-8 h-8 text-indigo-200" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                </svg>
            </div>
        </div>
    </div>
    <div class="px-6 pb-6 pt-2 text-center">
        <button id="refresh-advice-btn" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors shadow-sm hover:shadow">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Actualiser les conseils
        </button>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Function to show loading state
        function showLoadingState() {
            const adviceContainer = document.getElementById('ai-advice-container');
            adviceContainer.innerHTML = `
                <div class="flex items-center justify-center h-32">
                    <div class="animate-pulse flex space-x-4 items-center">
                        <div class="rounded-full bg-indigo-100 h-12 w-12 flex items-center justify-center">
                            <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                            </svg>
                        </div>
                        <div class="flex-1 space-y-4 py-1">
                            <div class="h-4 bg-indigo-100 rounded w-3/4"></div>
                            <div class="space-y-2">
                                <div class="h-4 bg-indigo-100 rounded"></div>
                                <div class="h-4 bg-indigo-100 rounded w-5/6"></div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            return adviceContainer;
        }

        // Function to display advice
        function displayAdvice(advice) {
            const adviceContainer = document.getElementById('ai-advice-container');
            adviceContainer.innerHTML = `
                <div class="relative">
                    <div class="absolute -left-2 -top-2">
                        <svg class="w-8 h-8 text-indigo-200" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                        </svg>
                    </div>
                    <div class="pl-6 pr-2 py-2 text-gray-700 italic">
                        ${advice}
                    </div>
                    <div class="absolute -right-2 -bottom-2 transform rotate-180">
                        <svg class="w-8 h-8 text-indigo-200" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                        </svg>
                    </div>
                </div>
            `;
        }

        // Function to fetch AI advice
        function fetchAiAdvice() {
            // Show loading animation
            showLoadingState();

            // Add a small delay to show the loading animation
            setTimeout(() => {
                // Fetch advice from API
                fetch('{{ route("ai-advice.student") }}')
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Erreur lors de la récupération des conseils');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data && data.advice) {
                            // Display the advice from API
                            displayAdvice(data.advice);
                        } else {
                            throw new Error('Format de réponse invalide');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);

                        // Display fallback advice
                        const fallbackAdvice = `
                            <p>Voici quelques conseils généraux pour réussir :</p>
                            <ul class="list-disc pl-5 mt-2 space-y-1">
                                <li>Établis un planning de révision régulier avec des objectifs clairs</li>
                                <li>Prends des notes claires et organisées en cours</li>
                                <li>Pose des questions quand tu ne comprends pas un concept</li>
                                <li>Révise régulièrement plutôt qu'à la dernière minute</li>
                                <li>Prends soin de ta santé avec suffisamment de sommeil et d'exercice</li>
                                <li>Utilise des techniques de mémorisation comme les cartes mentales</li>
                            </ul>
                            <p class="mt-2 text-indigo-600">Nous n'avons pas pu générer des conseils personnalisés pour le moment. Réessaie plus tard.</p>
                        `;

                        displayAdvice(fallbackAdvice);
                    });
            }, 500); // 500ms delay to show loading animation
        }

        // Add event listener to refresh button
        document.getElementById('refresh-advice-btn').addEventListener('click', function() {
            // Change button text and disable it temporarily
            const button = this;
            const originalText = button.innerHTML;

            button.innerHTML = `
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Actualisation...
            `;
            button.disabled = true;

            // Fetch advice
            fetchAiAdvice();

            // Reset button after 2 seconds
            setTimeout(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            }, 2000);
        });
    });
</script>
@endpush
