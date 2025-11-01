<div class="bg-white shadow-lg rounded-lg overflow-hidden mb-6">
    <div class="bg-gradient-to-r from-teal-500 to-green-600 p-6 text-white">
        <div class="flex items-center">
            <div class="h-12 w-12 rounded-full bg-white flex items-center justify-center text-teal-600">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-xl font-bold">Conseils pour les Parents</h3>
                <p class="text-teal-100">Comment aider vos enfants à réussir</p>
            </div>
        </div>
    </div>
    
    <div class="p-6" id="parent-advice-container">
        <div class="flex items-center justify-center h-32">
            <div class="animate-pulse flex space-x-4 items-center">
                <div class="rounded-full bg-teal-100 h-12 w-12 flex items-center justify-center">
                    <svg class="w-6 h-6 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                    </svg>
                </div>
                <div class="flex-1 space-y-4 py-1">
                    <div class="h-4 bg-teal-100 rounded w-3/4"></div>
                    <div class="space-y-2">
                        <div class="h-4 bg-teal-100 rounded"></div>
                        <div class="h-4 bg-teal-100 rounded w-5/6"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="px-6 pb-6 pt-2 text-right">
        <button id="refresh-parent-advice-btn" class="inline-flex items-center text-sm text-teal-600 hover:text-teal-800">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Actualiser les conseils
        </button>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Function to fetch AI advice for parents
        function fetchParentAdvice() {
            const adviceContainer = document.getElementById('parent-advice-container');
            
            // Show loading state
            adviceContainer.innerHTML = `
                <div class="flex items-center justify-center h-32">
                    <div class="animate-pulse flex space-x-4 items-center">
                        <div class="rounded-full bg-teal-100 h-12 w-12 flex items-center justify-center">
                            <svg class="w-6 h-6 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                            </svg>
                        </div>
                        <div class="flex-1 space-y-4 py-1">
                            <div class="h-4 bg-teal-100 rounded w-3/4"></div>
                            <div class="space-y-2">
                                <div class="h-4 bg-teal-100 rounded"></div>
                                <div class="h-4 bg-teal-100 rounded w-5/6"></div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Fetch advice from API
            fetch('{{ route("ai-advice.parent") }}')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Erreur lors de la récupération des conseils');
                    }
                    return response.json();
                })
                .then(data => {
                    // Display advice for each ward
                    if (data.wards_advice && data.wards_advice.length > 0) {
                        let adviceHtml = '<div class="space-y-6">';
                        
                        data.wards_advice.forEach(wardAdvice => {
                            adviceHtml += `
                                <div class="border rounded-lg overflow-hidden">
                                    <div class="bg-teal-50 p-3 border-b border-teal-100">
                                        <h4 class="font-medium text-gray-800">Conseils pour ${wardAdvice.student.first_name} ${wardAdvice.student.last_name}</h4>
                                        <p class="text-xs text-gray-600">${wardAdvice.class}</p>
                                    </div>
                                    <div class="p-4 relative">
                                        <div class="absolute -left-2 -top-2">
                                            <svg class="w-6 h-6 text-teal-200" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                                            </svg>
                                        </div>
                                        <div class="pl-4 pr-2 py-1 text-gray-700 text-sm">
                                            ${wardAdvice.advice}
                                        </div>
                                        <div class="absolute -right-2 -bottom-2 transform rotate-180">
                                            <svg class="w-6 h-6 text-teal-200" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                        
                        adviceHtml += '</div>';
                        adviceContainer.innerHTML = adviceHtml;
                    } else {
                        adviceContainer.innerHTML = `
                            <div class="text-center py-6">
                                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="text-gray-500">Aucun conseil disponible pour le moment.</p>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    adviceContainer.innerHTML = `
                        <div class="text-center py-6">
                            <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-gray-500">Impossible de charger les conseils pour le moment.</p>
                            <button id="retry-parent-advice-btn" class="mt-3 text-sm text-teal-600 hover:text-teal-800">Réessayer</button>
                        </div>
                    `;
                    
                    // Add event listener to retry button
                    document.getElementById('retry-parent-advice-btn')?.addEventListener('click', fetchParentAdvice);
                });
        }
        
        // Fetch advice on page load
        fetchParentAdvice();
        
        // Add event listener to refresh button
        document.getElementById('refresh-parent-advice-btn').addEventListener('click', fetchParentAdvice);
    });
</script>
@endpush
