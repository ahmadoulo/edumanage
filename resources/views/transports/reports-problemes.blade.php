@extends('layouts.app')
@section('content')
    <div class="container mx-auto py-8">
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Veuillez corriger les erreurs suivantes:</h3>
                        <ul class="mt-1 text-sm text-red-700 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-2xl font-bold mb-6 text-indigo-700 flex items-center gap-2">
                <i class="fas fa-exclamation-triangle"></i>
                Problèmes signalés par les conducteurs
            </h2>
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Signaler un nouveau problème</h3>
                <form action="{{ route('transports.reports-a-problemes') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description du
                            problème</label>
                        <textarea name="description" id="description" rows="3"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>{{ old('description') }}</textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-red-600 text-white px-6 py-2 rounded-md hover:bg-red-700 transition duration-200 flex items-center">
                            <i class="fas fa-paper-plane mr-2"></i> Envoyer le rapport
                        </button>
                    </div>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow-sm">
                    <thead class="bg-indigo-100">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-700 uppercase">#</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-700 uppercase">Conducteur</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-700 uppercase">Description</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-700 uppercase">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($problems as $problem)
                            <tr class="border-b hover:bg-indigo-50 transition">
                                <td class="px-4 py-2">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2 font-medium text-gray-800">{{ $problem->user->name ?? '-' }}</td>
                                <td class="px-4 py-2">{{ $problem->description }}</td>
                                <td class="px-4 py-2 text-xs text-gray-500">
                                    {{ $problem->created_at ? $problem->created_at->format('d/m/Y H:i') : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-gray-500 py-6">Aucun problème signalé pour le
                                    moment.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Liens de pagination (Tailwind CSS par défaut) --}}
            <div class="mt-4">
                {{ $problems->links() }}
            </div>
        </div>
    </div>
@endsection
