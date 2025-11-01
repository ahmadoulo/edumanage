@extends('layouts.app')

@section('title', 'Maintenance du système')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Maintenance du système</h1>
        <a href="{{ route('dashboard') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded">
            Retour au tableau de bord
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Diagnostics -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center mb-4">
                <div class="bg-blue-100 p-3 rounded-full">
                    <svg class="h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h2 class="ml-4 text-xl font-semibold text-gray-700">Diagnostics</h2>
            </div>
            <p class="text-gray-600 mb-4">Exécutez des diagnostics système pour identifier les problèmes potentiels.</p>
            <a href="{{ route('admin.system.diagnostics') }}" class="block text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
                Exécuter les diagnostics
            </a>
        </div>

        <!-- Mises à jour -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center mb-4">
                <div class="bg-green-100 p-3 rounded-full">
                    <svg class="h-6 w-6 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </div>
                <h2 class="ml-4 text-xl font-semibold text-gray-700">Mises à jour</h2>
            </div>
            <p class="text-gray-600 mb-4">Vérifiez et installez les dernières mises à jour du système.</p>
            <a href="{{ route('admin.system.updates') }}" class="block text-center bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded">
                Vérifier les mises à jour
            </a>
        </div>

        <!-- Configuration -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center mb-4">
                <div class="bg-purple-100 p-3 rounded-full">
                    <svg class="h-6 w-6 text-purple-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <h2 class="ml-4 text-xl font-semibold text-gray-700">Configuration</h2>
            </div>
            <p class="text-gray-600 mb-4">Gérez les paramètres de configuration du système.</p>
            <a href="{{ route('admin.system.configuration') }}" class="block text-center bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded">
                Modifier la configuration
            </a>
        </div>
    </div>

    <!-- Informations système -->
    <div class="mt-8 bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold text-gray-700 mb-4">Informations système</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($systemInfo as $key => $value)
                <div>
                    <p class="text-sm text-gray-500">{{ ucwords(str_replace('_', ' ', $key)) }}</p>
                    <p class="font-medium text-gray-700">{{ $value }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Lien caché vers la maintenance avancée -->
    <div class="mt-8 text-center">
        <a href="{{ route('admin.system.advanced') }}" class="text-gray-400 hover:text-gray-600 text-sm">
            Version {{ $systemInfo['laravel_version'] ?? '1.0.0' }}
        </a>
    </div>
</div>
@endsection
