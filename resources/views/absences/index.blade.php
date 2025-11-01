@extends('layouts.app')

@section('title', 'Absences')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Absences</h1>
            <p class="text-gray-600 mt-1">Gestion des absences des élèves</p>
        </div>
        @hasrole('admin|teacher')
        <a href="{{ route('absences.create') }}" class="flex items-center bg-red-600 text-white px-6 py-3 rounded-md hover:bg-red-700 transition duration-200 shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            <span class="font-bold">Ajouter une Absence</span>
        </a>
        @endhasrole
    </div>

    <!-- Filtres améliorés -->
    <div class="bg-white shadow-md rounded-lg p-6 mb-6 border border-gray-100">
        <form action="{{ route('absences.index') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Recherche par élève</label>
                    <div class="relative rounded-md shadow-sm">
                        <input type="text" name="search" id="search" class="focus:ring-red-500 focus:border-red-500 block w-full pl-10 pr-3 py-2 sm:text-sm border-gray-300 rounded-md" placeholder="Nom ou prénom de l'élève..." value="{{ request('search') }}">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>

                @if(count($classes) > 0)
                <div>
                    <label for="class_id" class="block text-sm font-medium text-gray-700 mb-1">Classe</label>
                    <select name="class_id" id="class_id" class="focus:ring-red-500 focus:border-red-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md">
                        <option value="">Toutes les classes</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div>
                    <label for="subject_id" class="block text-sm font-medium text-gray-700 mb-1">Matière</label>
                    <select name="subject_id" id="subject_id" class="focus:ring-red-500 focus:border-red-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md">
                        <option value="">Toutes les matières</option>
                        @foreach(App\Models\Subject::orderBy('name')->get() as $subject)
                            <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                                {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label for="from_date" class="block text-sm font-medium text-gray-700 mb-1">Date de début</label>
                    <input type="date" name="from_date" id="from_date" value="{{ $fromDate ?? request('from_date') }}" class="focus:ring-red-500 focus:border-red-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md">
                </div>

                <div>
                    <label for="to_date" class="block text-sm font-medium text-gray-700 mb-1">Date de fin</label>
                    <input type="date" name="to_date" id="to_date" value="{{ $toDate ?? request('to_date') }}" class="focus:ring-red-500 focus:border-red-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md">
                </div>

                <div>
                    <label for="justified" class="block text-sm font-medium text-gray-700 mb-1">Justification</label>
                    <select name="justified" id="justified" class="focus:ring-red-500 focus:border-red-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md">
                        <option value="">Toutes les absences</option>
                        <option value="yes" {{ request('justified') == 'yes' ? 'selected' : '' }}>Justifiées</option>
                        <option value="no" {{ request('justified') == 'no' ? 'selected' : '' }}>Non justifiées</option>
                    </select>
                </div>

                <div>
                    <label for="sort" class="block text-sm font-medium text-gray-700 mb-1">Trier par</label>
                    <select name="sort" id="sort" class="focus:ring-red-500 focus:border-red-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md">
                        <option value="date_desc" {{ request('sort') == 'date_desc' ? 'selected' : '' }}>Date (récent → ancien)</option>
                        <option value="date_asc" {{ request('sort') == 'date_asc' ? 'selected' : '' }}>Date (ancien → récent)</option>
                        <option value="student_asc" {{ request('sort') == 'student_asc' ? 'selected' : '' }}>Élève (A → Z)</option>
                        <option value="student_desc" {{ request('sort') == 'student_desc' ? 'selected' : '' }}>Élève (Z → A)</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-between">
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filtrer
                </button>

                @if(request()->anyFilled(['search', 'class_id', 'subject_id', 'from_date', 'to_date', 'justified', 'sort']))
                    <a href="{{ route('absences.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Réinitialiser
                    </a>
                @endif
            </div>
        </form>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-md">
            <div class="flex items-center">
                <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Élève</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matière</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Horaire</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Raison</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($absences as $absence)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    @if($absence->student)
                                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-red-100 flex items-center justify-center text-red-600 font-bold">
                                            {{ strtoupper(substr($absence->student->first_name ?? '', 0, 1)) }}{{ strtoupper(substr($absence->student->last_name ?? '', 0, 1)) }}
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $absence->student->first_name }} {{ $absence->student->last_name }}</div>
                                            <div class="text-sm text-gray-500">{{ $absence->student->schoolClass->name ?? 'Aucune classe' }}</div>
                                        </div>
                                    @else
                                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 font-bold">
                                            ?
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">Étudiant supprimé</div>
                                            <div class="text-sm text-gray-500">Données non disponibles</div>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $absence->subject ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $absence->subject->name ?? 'Matière supprimée' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $absence->date->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                @if($absence->start_time && $absence->end_time)
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                        {{ \Carbon\Carbon::parse($absence->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($absence->end_time)->format('H:i') }}
                                    </span>
                                @elseif($absence->start_time)
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                        À partir de {{ \Carbon\Carbon::parse($absence->start_time)->format('H:i') }}
                                    </span>
                                @else
                                    <span class="text-gray-500">Journée complète</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $absence->reason ?? 'Non spécifiée' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex space-x-2">
                                <a href="{{ route('absences.show', $absence) }}" class="text-red-600 hover:text-red-900 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    Voir
                                </a>
                                @hasrole('admin|teacher')
                                <a href="{{ route('absences.edit', $absence) }}" class="text-yellow-600 hover:text-yellow-900 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Modifier
                                </a>
                                <form action="{{ route('absences.destroy', $absence) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 flex items-center" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette absence ?')">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Supprimer
                                    </button>
                                </form>
                                @endhasrole
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto mb-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="text-lg font-medium">Aucune absence trouvée</p>
                                <p class="mt-1">Commencez par ajouter une nouvelle absence</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $absences->links('pagination::tailwind') }}
    </div>

    @hasrole('admin|teacher')
    <!-- Floating Action Button for adding absence -->
    <div class="fixed bottom-8 right-8">
        <a href="{{ route('absences.create') }}" class="flex items-center justify-center bg-red-600 text-white w-16 h-16 rounded-full hover:bg-red-700 transition duration-200 shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
        </a>
    </div>
    @endhasrole
</div>
@endsection
