<div class="bg-white shadow-lg rounded-lg overflow-hidden mb-6">
    <div class="p-6 border-b border-gray-100">
        <h3 class="text-lg font-semibold text-gray-800">Performance de mes enfants</h3>
        <p class="text-gray-600 mt-1">Suivi des résultats scolaires</p>
    </div>
    
    <div class="p-6">
        @if(isset($wards) && $wards->count() > 0)
            <div class="space-y-6">
                @foreach($wards as $ward)
                    <div class="border rounded-lg overflow-hidden">
                        <div class="bg-blue-50 p-4 border-b border-blue-100 flex justify-between items-center">
                            <div class="flex items-center">
                                <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-lg">
                                    {{ strtoupper(substr($ward->first_name, 0, 1)) }}
                                </div>
                                <div class="ml-3">
                                    <h4 class="font-medium text-gray-800">{{ $ward->first_name }} {{ $ward->last_name }}</h4>
                                    <p class="text-sm text-gray-600">{{ $ward->schoolClass->name ?? 'Classe non assignée' }}</p>
                                </div>
                            </div>
                            <a href="{{ route('students.show', $ward) }}" class="text-sm text-blue-600 hover:text-blue-800">
                                Voir le profil complet
                            </a>
                        </div>
                        
                        <div class="p-4">
                            @if(isset($ward_performance) && isset($ward_performance[$ward->id]))
                                @php $performance = $ward_performance[$ward->id]; @endphp
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                                    <div class="bg-gray-50 p-3 rounded-lg text-center">
                                        <span class="block text-sm text-gray-500">Moyenne générale</span>
                                        <span class="block text-xl font-bold {{ $performance['average_grade'] >= 15 ? 'text-green-600' : ($performance['average_grade'] < 10 ? 'text-red-600' : 'text-blue-600') }}">
                                            {{ number_format($performance['average_grade'], 2) }}/20
                                        </span>
                                    </div>
                                    
                                    <div class="bg-gray-50 p-3 rounded-lg text-center">
                                        <span class="block text-sm text-gray-500">Matières en progrès</span>
                                        <span class="block text-xl font-bold text-green-600">
                                            {{ $performance['improving_subjects'] }}
                                            <span class="text-sm font-normal">/ {{ $performance['total_subjects'] }}</span>
                                        </span>
                                    </div>
                                    
                                    <div class="bg-gray-50 p-3 rounded-lg text-center">
                                        <span class="block text-sm text-gray-500">Matières en baisse</span>
                                        <span class="block text-xl font-bold text-red-600">
                                            {{ $performance['declining_subjects'] }}
                                            <span class="text-sm font-normal">/ {{ $performance['total_subjects'] }}</span>
                                        </span>
                                    </div>
                                    
                                    <div class="bg-gray-50 p-3 rounded-lg text-center">
                                        <span class="block text-sm text-gray-500">Absences</span>
                                        <span class="block text-xl font-bold {{ $performance['absences_count'] > 5 ? 'text-red-600' : 'text-gray-700' }}">
                                            {{ $performance['absences_count'] }}
                                        </span>
                                    </div>
                                </div>
                            @endif
                            
                            @if(isset($ward_grades) && isset($ward_grades[$ward->id]) && $ward_grades[$ward->id]->count() > 0)
                                <div class="mb-4">
                                    <h5 class="text-sm font-medium text-gray-700 mb-2">Notes récentes</h5>
                                    <div class="space-y-2">
                                        @foreach($ward_grades[$ward->id]->take(3) as $grade)
                                            <div class="flex items-center p-2 {{ $grade->grade >= 15 ? 'bg-green-50' : ($grade->grade < 10 ? 'bg-red-50' : 'bg-blue-50') }} rounded-lg">
                                                <div class="w-10 h-10 flex items-center justify-center rounded-full {{ $grade->grade >= 15 ? 'bg-green-100 text-green-800' : ($grade->grade < 10 ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800') }} font-bold text-md">
                                                    {{ number_format($grade->grade, 1) }}
                                                </div>
                                                <div class="ml-3 flex-1">
                                                    <span class="block font-medium text-sm text-gray-800">{{ $grade->subject->name }}</span>
                                                    <span class="block text-xs text-gray-600">{{ $grade->date->format('d/m/Y') }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            
                            @if(isset($ward_absences) && isset($ward_absences[$ward->id]) && $ward_absences[$ward->id]->count() > 0)
                                <div>
                                    <h5 class="text-sm font-medium text-gray-700 mb-2">Absences récentes</h5>
                                    <div class="space-y-2">
                                        @foreach($ward_absences[$ward->id]->take(2) as $absence)
                                            <div class="flex items-center p-2 bg-red-50 rounded-lg">
                                                <div class="w-10 h-10 flex items-center justify-center rounded-full bg-red-100 text-red-800">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </div>
                                                <div class="ml-3 flex-1">
                                                    <span class="block font-medium text-sm text-gray-800">{{ $absence->subject->name }}</span>
                                                    <span class="block text-xs text-gray-600">{{ $absence->date->format('d/m/Y') }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <div class="bg-gray-50 p-4 border-t border-gray-100 flex justify-between">
                            <a href="{{ route('bulletins.index', ['student_id' => $ward->id]) }}" class="text-sm text-blue-600 hover:text-blue-800 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Bulletins
                            </a>
                            
                            <a href="{{ route('absences.index', ['student_id' => $ward->id]) }}" class="text-sm text-blue-600 hover:text-blue-800 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Absences
                            </a>
                            
                            <a href="{{ route('grades.index', ['student_id' => $ward->id]) }}" class="text-sm text-blue-600 hover:text-blue-800 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                Notes
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <p class="text-gray-500">Aucun enfant associé à votre compte</p>
            </div>
        @endif
    </div>
</div>
