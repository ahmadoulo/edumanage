<div class="bg-white shadow-lg rounded-lg overflow-hidden mb-6">
    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
        <div>
            <h3 class="text-lg font-semibold text-gray-800">Mes Performances</h3>
            <p class="text-gray-600 mt-1">Suivi de mes notes et progrès</p>
        </div>
        <a href="{{ route('grades.index') }}" class="text-sm text-blue-600 hover:text-blue-800 flex items-center">
            <span>Voir toutes mes notes</span>
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
        </a>
    </div>
    <div class="p-6">
        @if(isset($recent_grades) && $recent_grades->count() > 0)
            <div class="mb-6">
                <h4 class="text-md font-medium text-gray-700 mb-3">Notes récentes</h4>
                <div class="space-y-3">
                    @foreach($recent_grades as $grade)
                        <div class="flex items-center p-3 {{ $grade->grade >= 15 ? 'bg-green-50' : ($grade->grade < 10 ? 'bg-red-50' : 'bg-blue-50') }} rounded-lg">
                            <div class="w-16 h-16 flex items-center justify-center rounded-full {{ $grade->grade >= 15 ? 'bg-green-100 text-green-800' : ($grade->grade < 10 ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800') }} font-bold text-xl">
                                {{ number_format($grade->grade, 1) }}
                            </div>
                            <div class="ml-4 flex-1">
                                <span class="block font-medium text-gray-800">{{ $grade->subject->name }}</span>
                                <span class="block text-sm text-gray-600">{{ $grade->date->format('d/m/Y') }}</span>
                            </div>
                            <div class="text-right">
                                @if($grade->grade >= 15)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Excellent
                                    </span>
                                @elseif($grade->grade < 10)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                        À améliorer
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                        </svg>
                                        Satisfaisant
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @if(isset($grade_trends) && count($grade_trends) > 0)
                <div>
                    <h4 class="text-md font-medium text-gray-700 mb-3">Tendances par matière</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($grade_trends as $trend)
                            <div class="border rounded-lg p-3 flex items-center {{ $trend['trend_direction'] === 'up' ? 'border-green-200 bg-green-50' : ($trend['trend_direction'] === 'down' ? 'border-red-200 bg-red-50' : 'border-gray-200 bg-gray-50') }}">
                                <div class="mr-3">
                                    @if($trend['trend_direction'] === 'up')
                                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                                            </svg>
                                        </div>
                                    @elseif($trend['trend_direction'] === 'down')
                                        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-600">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                            </svg>
                                        </div>
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <span class="block font-medium text-gray-800">{{ $trend['subject'] }}</span>
                                    <div class="flex items-center text-sm">
                                        <span class="{{ $trend['trend_direction'] === 'up' ? 'text-green-600' : ($trend['trend_direction'] === 'down' ? 'text-red-600' : 'text-gray-600') }}">
                                            {{ number_format($trend['first_grade'], 1) }} → {{ number_format($trend['last_grade'], 1) }}
                                            @if($trend['trend'] !== 0)
                                                ({{ $trend['trend'] > 0 ? '+' : '' }}{{ number_format($trend['trend'], 1) }})
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @else
            <div class="text-center py-8">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <p class="text-gray-500">Aucune note récente disponible</p>
            </div>
        @endif
    </div>
</div>
