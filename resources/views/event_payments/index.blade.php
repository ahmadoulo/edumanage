@extends('layouts.app')

@section('title', 'Paiements des Événements')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
        <h1 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-indigo-600">Paiements des Événements</h1>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('event_registrations.index') }}" class="flex items-center bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm.707-10.293a1 1 0 00-1.414-1.414l-3 3a1 1 0 000 1.414l3 3a1 1 0 001.414-1.414L9.414 11H13a1 1 0 100-2H9.414l1.293-1.293z" clip-rule="evenodd" />
                </svg>
                Inscriptions
            </a>

            @hasrole('admin|accountant')
            <a href="{{ route('event_payments.create') }}" class="flex items-center bg-gradient-to-r from-green-600 to-green-700 text-white px-4 py-2 rounded-md hover:from-green-700 hover:to-green-800 transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                Nouveau Paiement
            </a>
            @endhasrole
        </div>
    </div>

    <!-- Filtres de recherche -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6 border border-gray-100">
        <form action="{{ route('event_payments.index') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Recherche</label>
                    <div class="relative rounded-md shadow-sm">
                        <input type="text" name="search" id="search" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 pr-3 py-2 sm:text-sm border-gray-300 rounded-md" placeholder="Facture, étudiant, événement..." value="{{ request('search') }}">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="event_id" class="block text-sm font-medium text-gray-700 mb-1">Événement</label>
                    <select name="event_id" id="event_id" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md">
                        <option value="">Tous les événements</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                {{ Str::limit($event->title, 40) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                    <select name="status" id="status" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md">
                        <option value="">Tous les statuts</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Complété</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>Remboursé</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Échoué</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-1">Méthode de paiement</label>
                    <select name="payment_method" id="payment_method" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md">
                        <option value="">Toutes les méthodes</option>
                        @foreach($paymentMethods as $method)
                            <option value="{{ $method }}" {{ request('payment_method') == $method ? 'selected' : '' }}>
                                @if($method == 'credit_card')
                                    Carte de crédit
                                @elseif($method == 'bank_transfer')
                                    Virement bancaire
                                @elseif($method == 'cash')
                                    Espèces
                                @elseif($method == 'other')
                                    Autre
                                @else
                                    {{ ucfirst($method) }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="amount_min" class="block text-sm font-medium text-gray-700 mb-1">Montant minimum</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">MAD</span>
                        </div>
                        <input type="number" name="amount_min" id="amount_min" min="0" step="0.01" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-12 pr-3 py-2 sm:text-sm border-gray-300 rounded-md" placeholder="0.00" value="{{ request('amount_min') }}">
                    </div>
                </div>

                <div>
                    <label for="amount_max" class="block text-sm font-medium text-gray-700 mb-1">Montant maximum</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">MAD</span>
                        </div>
                        <input type="number" name="amount_max" id="amount_max" min="0" step="0.01" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-12 pr-3 py-2 sm:text-sm border-gray-300 rounded-md" placeholder="0.00" value="{{ request('amount_max') }}">
                    </div>
                </div>

                <div>
                    <label for="sort" class="block text-sm font-medium text-gray-700 mb-1">Trier par</label>
                    <select name="sort" id="sort" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md">
                        <option value="date_desc" {{ request('sort') == 'date_desc' ? 'selected' : '' }}>Date (récent → ancien)</option>
                        <option value="date_asc" {{ request('sort') == 'date_asc' ? 'selected' : '' }}>Date (ancien → récent)</option>
                        <option value="amount_asc" {{ request('sort') == 'amount_asc' ? 'selected' : '' }}>Montant (croissant)</option>
                        <option value="amount_desc" {{ request('sort') == 'amount_desc' ? 'selected' : '' }}>Montant (décroissant)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="date_from" class="block text-sm font-medium text-gray-700 mb-1">Date de début</label>
                    <input type="date" name="date_from" id="date_from" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md" value="{{ request('date_from') }}">
                </div>

                <div>
                    <label for="date_to" class="block text-sm font-medium text-gray-700 mb-1">Date de fin</label>
                    <input type="date" name="date_to" id="date_to" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full py-2 pl-3 pr-10 sm:text-sm border-gray-300 rounded-md" value="{{ request('date_to') }}">
                </div>
            </div>

            <div class="flex justify-between">
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filtrer
                </button>

                @if(request()->anyFilled(['search', 'event_id', 'status', 'payment_method', 'amount_min', 'amount_max', 'date_from', 'date_to', 'sort']))
                    <a href="{{ route('event_payments.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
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
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if(count($payments) > 0)
        <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-100">
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead>
                        <tr class="bg-gradient-to-r from-indigo-50 to-purple-50 text-gray-700 uppercase text-xs font-semibold leading-normal">
                            <th class="py-3 px-6 text-left">Facture</th>
                            <th class="py-3 px-6 text-left">Événement</th>
                            <th class="py-3 px-6 text-left">Étudiant</th>
                            <th class="py-3 px-6 text-left">Montant</th>
                            <th class="py-3 px-6 text-left">Méthode</th>
                            <th class="py-3 px-6 text-left">Date</th>
                            <th class="py-3 px-6 text-left">Statut</th>
                            <th class="py-3 px-6 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 text-sm">
                        @foreach($payments as $payment)
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors duration-200">
                                <td class="py-3 px-6 text-left">
                                    <span class="font-medium text-indigo-600">{{ $payment->invoice_number }}</span>
                                </td>

                                <td class="py-3 px-6 text-left">
                                    <div class="flex items-center">
                                        @if($payment->registration->event->image)
                                            <div class="mr-2">
                                                <img src="{{ asset('storage/' . $payment->registration->event->image) }}" alt="{{ $payment->registration->event->title }}" class="h-10 w-10 rounded-lg object-cover shadow-sm">
                                            </div>
                                        @else
                                            <div class="mr-2 h-10 w-10 rounded-lg bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center shadow-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                                </svg>
                                            </div>
                                        @endif
                                        <a href="{{ route('events.show', $payment->registration->event) }}" class="text-indigo-600 hover:text-indigo-900 font-medium hover:underline">
                                            {{ Str::limit($payment->registration->event->title, 30) }}
                                        </a>
                                    </div>
                                </td>

                                <td class="py-3 px-6 text-left">
                                    <div class="flex items-center">
                                        <div class="mr-2">
                                            <div class="h-10 w-10 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center text-white font-medium shadow-sm">
                                                {{ substr($payment->registration->student->first_name, 0, 1) }}{{ substr($payment->registration->student->last_name, 0, 1) }}
                                            </div>
                                        </div>
                                        <div>
                                            <div class="font-medium">{{ $payment->registration->student->first_name }} {{ $payment->registration->student->last_name }}</div>
                                            @if($payment->registration->student->schoolClass)
                                                <div class="text-xs text-gray-500">{{ $payment->registration->student->schoolClass->name }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td class="py-3 px-6 text-left">
                                    <span class="font-semibold text-gray-800">{{ $payment->formatted_amount }}</span>
                                </td>

                                <td class="py-3 px-6 text-left">
                                    <span class="px-3 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                                        @if($payment->payment_method == 'credit_card')
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                            </svg>
                                            Carte de crédit
                                        @elseif($payment->payment_method == 'bank_transfer')
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" />
                                            </svg>
                                            Virement
                                        @elseif($payment->payment_method == 'cash')
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                            </svg>
                                            Espèces
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                            </svg>
                                            {{ ucfirst($payment->payment_method) }}
                                        @endif
                                    </span>
                                </td>

                                <td class="py-3 px-6 text-left">
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        {{ $payment->payment_date->format('d/m/Y') }}
                                    </div>
                                </td>

                                <td class="py-3 px-6 text-left">
                                    <span class="px-3 py-1 text-xs rounded-full shadow-sm
                                        @if($payment->status == 'completed') bg-green-500 text-white
                                        @elseif($payment->status == 'pending') bg-yellow-500 text-white
                                        @elseif($payment->status == 'refunded') bg-blue-500 text-white
                                        @else bg-red-500 text-white @endif">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>

                                <td class="py-3 px-6 text-left">
                                    <div class="flex items-center space-x-3">
                                        <a href="{{ route('event_payments.show', $payment) }}" class="text-indigo-600 hover:text-indigo-900 flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            Détails
                                        </a>

                                        <a href="{{ route('event_payments.invoice', $payment) }}" class="text-green-600 hover:text-green-900 flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            Facture
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4">
                {{ $payments->links() }}
            </div>
        </div>
    @else
        <div class="bg-white shadow-md rounded-lg p-6 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun paiement trouvé</h3>
            <p class="text-gray-500 mb-4">Il n'y a actuellement aucun paiement enregistré.</p>

            @hasrole('admin|accountant')
            <a href="{{ route('event_payments.create') }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                Enregistrer un paiement
            </a>
            @endhasrole
        </div>
    @endif
</div>
@endsection
