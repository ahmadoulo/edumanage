@extends('layouts.app')

@section('title', 'Transferts de l\'Élève')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Transferts de l'Élève</h1>
            <p class="text-gray-600 mt-2">Historique des transferts de l'élève</p>
        </div>
        <a href="{{ route('student_transfers.index') }}" class="flex items-center bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Retour
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden mb-6">
        <div class="p-6 bg-gray-50 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Informations de l'Élève</h2>
        </div>
        <div class="p-6" id="student-info">
            <div class="flex items-center justify-center h-20">
                <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-indigo-500"></div>
                <p class="ml-3 text-gray-600">Chargement des informations...</p>
            </div>
        </div>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="p-6 bg-gray-50 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Historique des Transferts</h2>
        </div>
        <div id="transfers-list">
            <div class="flex items-center justify-center h-40">
                <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-indigo-500"></div>
                <p class="ml-3 text-gray-600">Chargement des transferts...</p>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const userId = {{ $userId }};
        fetchUserTransfers(userId);
    });

    function fetchUserTransfers(userId) {
        fetch(`/api/user/${userId}/transfers`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayStudentInfo(data.data.student);
                    displayTransfers(data.data.transfers);
                } else {
                    displayError(data.message);
                }
            })
            .catch(error => {
                console.error('Erreur lors de la récupération des transferts:', error);
                displayError('Une erreur est survenue lors de la récupération des données.');
            });
    }

    function displayStudentInfo(student) {
        const studentInfoContainer = document.getElementById('student-info');
        
        if (!student) {
            studentInfoContainer.innerHTML = `
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4">
                    <p>Aucune information d'étudiant disponible.</p>
                </div>
            `;
            return;
        }

        studentInfoContainer.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <div class="flex items-center mb-4">
                        <div class="bg-indigo-100 p-3 rounded-full mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">${student.first_name} ${student.last_name}</h3>
                            <p class="text-sm text-gray-600">Matricule: <span class="font-medium text-indigo-600">${student.matricule || 'Non défini'}</span></p>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <p class="text-sm text-gray-600"><span class="font-medium">Email:</span> ${student.email}</p>
                        <p class="text-sm text-gray-600"><span class="font-medium">ID Utilisateur:</span> ${student.user_id}</p>
                    </div>
                </div>
                <div>
                    <div class="flex items-center mb-4">
                        <div class="bg-green-100 p-3 rounded-full mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">École actuelle</h3>
                            <p class="text-sm text-gray-600">${student.school_name}</p>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <p class="text-sm text-gray-600"><span class="font-medium">Classe:</span> ${student.class_name}</p>
                        <p class="text-sm text-gray-600"><span class="font-medium">ID École:</span> ${student.school_id}</p>
                    </div>
                </div>
            </div>
        `;
    }

    function displayTransfers(transfers) {
        const transfersContainer = document.getElementById('transfers-list');
        
        if (!transfers || transfers.length === 0) {
            transfersContainer.innerHTML = `
                <div class="p-6 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <p class="mt-4 text-gray-500">Aucun transfert trouvé pour cet élève</p>
                </div>
            `;
            return;
        }

        let html = `
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">École d'origine</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">École de destination</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
        `;

        transfers.forEach(transfer => {
            const statusClass = getStatusClass(transfer.status);
            const statusText = getStatusText(transfer.status);
            
            html += `
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        ${formatDate(transfer.created_at)}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${transfer.from_school.name}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${transfer.to_school.name}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${statusClass}">
                            ${statusText}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="/student_transfers/${transfer.id}" class="text-indigo-600 hover:text-indigo-900">Détails</a>
                    </td>
                </tr>
            `;
        });

        html += `
                    </tbody>
                </table>
            </div>
        `;

        transfersContainer.innerHTML = html;
    }

    function getStatusClass(status) {
        switch (status) {
            case 'pending': return 'bg-yellow-100 text-yellow-800';
            case 'approved': return 'bg-green-100 text-green-800';
            case 'rejected': return 'bg-red-100 text-red-800';
            case 'completed': return 'bg-blue-100 text-blue-800';
            default: return 'bg-gray-100 text-gray-800';
        }
    }

    function getStatusText(status) {
        switch (status) {
            case 'pending': return 'En attente';
            case 'approved': return 'Approuvé';
            case 'rejected': return 'Rejeté';
            case 'completed': return 'Complété';
            default: return status;
        }
    }

    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('fr-FR', { 
            day: '2-digit', 
            month: '2-digit', 
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    function displayError(message) {
        document.getElementById('student-info').innerHTML = `
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4">
                <p>${message}</p>
            </div>
        `;
        
        document.getElementById('transfers-list').innerHTML = `
            <div class="p-6 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="mt-4 text-red-500">Erreur lors du chargement des données</p>
            </div>
        `;
    }
</script>
@endsection
