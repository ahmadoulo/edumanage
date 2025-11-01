@extends('layouts.app')

@section('title', 'Mon Profil')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-purple-50 to-blue-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Profile Header -->
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Mon Profil</h1>
            <p class="text-gray-600">Gérez vos informations personnelles et vos préférences de sécurité</p>
        </div>

        <!-- Tabs -->
        <div class="mb-8 flex justify-center">
            <div class="bg-white rounded-full shadow-sm p-1 inline-flex">
                <button onclick="switchTab('profile')" id="profile-tab" class="tab-button active px-6 py-2 rounded-full text-sm font-medium">
                    <i class="fas fa-user mr-2"></i>Profil
                </button>
                <button onclick="switchTab('security')" id="security-tab" class="tab-button px-6 py-2 rounded-full text-sm font-medium">
                    <i class="fas fa-lock mr-2"></i>Sécurité
                </button>
                @if(auth()->user()->hasRole('admin'))
                <button onclick="switchTab('danger')" id="danger-tab" class="tab-button px-6 py-2 rounded-full text-sm font-medium">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Zone Danger
                </button>
                @endif
            </div>
        </div>

        <!-- Content -->
        <div class="max-w-3xl mx-auto">
            <!-- Profile Information -->
            <div id="profile-content" class="tab-content bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">
                        <i class="fas fa-user-circle mr-2"></i>Informations du profil
                    </h2>
                </div>
                <div class="p-6">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Security Settings -->
            <div id="security-content" class="tab-content hidden bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">
                        <i class="fas fa-shield-alt mr-2"></i>Paramètres de sécurité
                    </h2>
                </div>
                <div class="p-6">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Danger Zone -->
            @if(auth()->user()->hasRole('admin'))
            <div id="danger-content" class="tab-content hidden bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-red-600 to-pink-600 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Zone Danger
                    </h2>
                </div>
                <div class="p-6">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
            @endif

            <!-- Error Messages -->
            @if(session('error'))
            <div class="mt-6 bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-red-600 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">
                        <i class="fas fa-exclamation-circle mr-2"></i>Erreur
                    </h2>
                </div>
                <div class="p-6">
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4" role="alert">
                        <p>{{ session('error') }}</p>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
    function switchTab(tabName) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('hidden');
        });

        // Show the selected tab content
        document.getElementById(tabName + '-content').classList.remove('hidden');

        // Update tab button styles
        document.querySelectorAll('.tab-button').forEach(button => {
            button.classList.remove('active');
        });
        document.getElementById(tabName + '-tab').classList.add('active');
    }

    // Add styles for active tab
    document.addEventListener('DOMContentLoaded', function() {
        const style = document.createElement('style');
        style.textContent = `
            .tab-button {
                transition: all 0.3s ease;
                color: #6B7280;
            }
            .tab-button:hover {
                color: #4F46E5;
            }
            .tab-button.active {
                background: linear-gradient(to right, #4F46E5, #7C3AED);
                color: white;
            }
        `;
        document.head.appendChild(style);
    });
</script>
@endsection