@extends('layouts.app')

@section('title', 'Calendrier des Cours')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Calendrier des Cours</h1>
            <p class="text-gray-600 mt-2">
                Classe: <span class="font-semibold">{{ $student->schoolClass->name ?? 'Non assignée' }}</span>
            </p>
        </div>
        <a href="{{ route('timetables.index') }}" class="flex items-center bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
            </svg>
            Vue Liste
        </a>
    </div>

    @php
        $frenchDays = [
            'Monday' => 'Lundi',
            'Tuesday' => 'Mardi',
            'Wednesday' => 'Mercredi',
            'Thursday' => 'Jeudi',
            'Friday' => 'Vendredi',
            'Saturday' => 'Samedi',
            'Sunday' => 'Dimanche'
        ];
    @endphp

    <!-- Calendar View -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-20">Horaire</th>
                        @foreach($days as $day)
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $frenchDays[$day] ?? $day }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($timeSlots as $timeSlot)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 border-r">
                                {{ $timeSlot }}
                            </td>
                            @foreach($days as $day)
                                <td class="px-2 py-2 text-sm text-gray-500 border-r">
                                    @if(isset($calendarData[$day][$timeSlot]) && $calendarData[$day][$timeSlot])
                                        @php $timetable = $calendarData[$day][$timeSlot]; @endphp
                                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-2 hover:bg-blue-100 transition-colors">
                                            <div class="font-medium text-blue-800">{{ $timetable->subject->name }}</div>
                                            <div class="text-xs text-blue-600 mt-1">{{ $timetable->start_time->format('H:i') }} - {{ $timetable->end_time->format('H:i') }}</div>
                                            <div class="flex items-center mt-1">
                                                <div class="flex-shrink-0 h-5 w-5 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-xs">
                                                    {{ strtoupper(substr($timetable->teacher->first_name, 0, 1)) }}
                                                </div>
                                                <div class="ml-1 text-xs text-blue-600">
                                                    {{ $timetable->teacher->first_name }} {{ $timetable->teacher->last_name }}
                                                </div>
                                            </div>
                                            @if($timetable->room)
                                                <div class="text-xs text-blue-600 mt-1">
                                                    <span class="font-medium">Salle:</span> {{ $timetable->room }}
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6 bg-white shadow-md rounded-lg p-4">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Légende</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex items-center">
                <div class="w-6 h-6 bg-blue-50 border border-blue-200 rounded mr-2"></div>
                <span class="text-sm text-gray-700">Cours programmé</span>
            </div>
            <div class="flex items-center">
                <div class="w-6 h-6 bg-white border border-gray-200 rounded mr-2"></div>
                <span class="text-sm text-gray-700">Aucun cours</span>
            </div>
        </div>
    </div>
</div>
@endsection
