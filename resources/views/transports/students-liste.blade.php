@extends('layouts.app')
@section('content')
<div class="container mx-auto py-8">
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-2xl font-bold mb-6 text-indigo-700 flex items-center gap-2">
            <i class="fas fa-users"></i>
            Liste des élèves assignés à mes transports
        </h2>
        @if($transports->count() > 0)
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Mes Transports :</h3>
                <ul class="flex flex-wrap gap-4">
                    @foreach($transports as $transport)
                        <li class="bg-indigo-50 border-l-4 border-indigo-400 rounded p-3 shadow-sm min-w-[220px]">
                            <div class="font-semibold text-indigo-700">Véhicule : {{ $transport->vehicle_number }}</div>
                            <div class="text-sm text-gray-600">Itinéraire : {{ $transport->route_description }}</div>
                            <div class="text-xs text-gray-500 mt-1">Capacité : {{ $transport->capacity }} | Places libres : {{ $transport->available_seats }}</div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow-sm">
                <thead class="bg-indigo-100">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-700 uppercase">#</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-700 uppercase">Nom</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-700 uppercase">Prénom</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-700 uppercase">Classe</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-700 uppercase">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr class="border-b hover:bg-indigo-50 transition">
                            <td class="px-4 py-2">{{ $loop->iteration }}</td>
                            <td class="px-4 py-2 font-medium text-gray-800">{{ $student->last_name }}</td>
                            <td class="px-4 py-2">{{ $student->first_name }}</td>
                            <td class="px-4 py-2">{{ $student->schoolClass->name ?? '-' }}</td>
                            <td class="px-4 py-2">
                                @php
                                    $pivot = $student->pivot ?? null;
                                    $status = $pivot ? $pivot->status : null;
                                @endphp
                                @if($status === 'active')
                                    <span class="inline-block px-2 py-1 text-xs bg-green-100 text-green-700 rounded">Actif</span>
                                @elseif($status === 'inactive')
                                    <span class="inline-block px-2 py-1 text-xs bg-gray-200 text-gray-600 rounded">Inactif</span>
                                @else
                                    <span class="inline-block px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-gray-500 py-6">Aucun élève assigné à vos transports.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
