@extends('layouts.app')

@section('title', 'Créer un Abonnement')

@section('styles')
<!-- Custom styles -->
<style>
    .duration-preset.active, .amount-preset.active {
        background-color: rgba(79, 70, 229, 0.2);
        border-color: #4F46E5;
    }
</style>
@endsection

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-indigo-600">Créer un Abonnement</h1>
        <a href="{{ route('subscriptions.index') }}" class="flex items-center text-gray-700 hover:text-purple-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12" />
            </svg>
            Retour à la liste
        </a>
    </div>

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-100">
        <form action="{{ route('subscriptions.store') }}" method="POST" class="p-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- École -->
                <div class="col-span-1 md:col-span-2 bg-gradient-to-r from-purple-50 to-indigo-50 p-4 rounded-lg border border-purple-100 mb-4">
                    <label for="school_id" class="block text-sm font-medium text-gray-700 mb-2">École <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path d="M12 14l9-5-9-5-9 5 9 5z" />
                                <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                            </svg>
                        </div>
                        <select
                            name="school_id"
                            id="school_id"
                            class="pl-10 block w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500 py-2.5"
                            required
                        >
                            <option value="">Sélectionner une école</option>
                            @foreach($schools as $schoolItem)
                                <option value="{{ $schoolItem->id }}" {{ (old('school_id') == $schoolItem->id || (isset($school) && $school->id == $schoolItem->id)) ? 'selected' : '' }}>
                                    {{ $schoolItem->name }}
                                    <span class="text-sm text-gray-500">({{ $schoolItem->subscription_status }})</span>
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <p class="mt-2 text-xs text-gray-600 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Sélectionnez l'école pour laquelle vous créez cet abonnement
                    </p>
                    @error('school_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Plan -->
                <div>
                    <label for="plan" class="block text-sm font-medium text-gray-700 mb-1">Plan <span class="text-red-500">*</span></label>
                    <div class="mt-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <select
                            name="plan"
                            id="plan"
                            class="pl-10 block w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500"
                            required
                        >
                            <option value="basic" {{ old('plan') == 'basic' ? 'selected' : '' }}>Basic</option>
                            <option value="standard" {{ old('plan') == 'standard' ? 'selected' : '' }}>Standard</option>
                            <option value="premium" {{ old('plan') == 'premium' ? 'selected' : '' }}>Premium</option>
                        </select>
                    </div>

                    <!-- Plan options -->
                    <div class="mt-2 grid grid-cols-3 gap-2">
                        <div class="plan-option {{ old('plan') == 'basic' || !old('plan') ? 'active' : '' }}" data-plan="basic">
                            <div class="text-center p-2 border rounded-md cursor-pointer hover:bg-purple-50 transition-colors">
                                <div class="text-xs font-semibold mb-1">Basic</div>
                                <div class="text-purple-500">
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <div class="plan-option {{ old('plan') == 'standard' ? 'active' : '' }}" data-plan="standard">
                            <div class="text-center p-2 border rounded-md cursor-pointer hover:bg-purple-50 transition-colors">
                                <div class="text-xs font-semibold mb-1">Standard</div>
                                <div class="text-purple-500">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <div class="plan-option {{ old('plan') == 'premium' ? 'active' : '' }}" data-plan="premium">
                            <div class="text-center p-2 border rounded-md cursor-pointer hover:bg-purple-50 transition-colors">
                                <div class="text-xs font-semibold mb-1">Premium</div>
                                <div class="text-purple-500">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <style>
                        .plan-option.active > div {
                            border-color: #4F46E5;
                            background-color: rgba(79, 70, 229, 0.1);
                        }
                    </style>

                    @error('plan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date de début -->
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Date de début <span class="text-red-500">*</span></label>
                    <div class="mt-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <input
                            type="hidden"
                            name="start_date"
                            id="start_date"
                            value="{{ old('start_date', date('d/m/Y')) }}"
                            required
                        >
                        <input
                            type="text"
                            id="start_date_display"
                            value="{{ old('start_date', date('d/m/Y')) }}"
                            class="pl-10 block w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500"
                            placeholder="JJ/MM/AAAA"
                            autocomplete="off"
                            readonly
                        >
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <span class="text-green-500 text-sm font-medium">Aujourd'hui</span>
                        </div>
                    </div>

                    <div id="end_date_display" class="mt-3 text-sm text-gray-700 flex items-center bg-indigo-50 p-3 rounded-lg border border-indigo-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <span class="font-medium">Date de fin:</span> <span id="calculated_end_date" class="font-medium text-indigo-600">-</span>
                            <p class="text-xs text-gray-500 mt-1">La date de début est automatiquement fixée à aujourd'hui pour garantir une date valide.</p>
                        </div>
                    </div>
                    @error('start_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Durée -->
                <div>
                    <label for="duration" class="block text-sm font-medium text-gray-700 mb-1">Durée <span class="text-red-500">*</span></label>
                    <div class="mt-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="flex rounded-md shadow-sm">
                            <input
                                type="number"
                                name="duration"
                                id="duration"
                                value="{{ old('duration', 1) }}"
                                min="1"
                                class="pl-10 focus:ring-purple-500 focus:border-purple-500 flex-1 block w-full rounded-l-md border-gray-300"
                                required
                            >
                            <select
                                name="duration_unit"
                                id="duration_unit"
                                class="focus:ring-purple-500 focus:border-purple-500 inline-flex items-center px-4 py-2 rounded-r-md border border-l-0 border-gray-300 bg-gray-50 text-gray-700 font-medium text-sm"
                            >
                                <option value="months" {{ old('duration_unit') == 'months' ? 'selected' : '' }}>Mois</option>
                                <option value="years" {{ old('duration_unit') == 'years' ? 'selected' : '' }}>Années</option>
                                <option value="days" {{ old('duration_unit') == 'days' ? 'selected' : '' }}>Jours</option>
                            </select>
                        </div>
                    </div>

                    <!-- Common Duration Options -->
                    <div class="mt-3 flex flex-wrap gap-2">
                        <button type="button" class="duration-preset px-3 py-1.5 bg-purple-50 text-purple-700 text-sm font-medium rounded-md hover:bg-purple-100 border border-purple-200 transition-colors" data-duration="1" data-unit="months">1 mois</button>
                        <button type="button" class="duration-preset px-3 py-1.5 bg-purple-50 text-purple-700 text-sm font-medium rounded-md hover:bg-purple-100 border border-purple-200 transition-colors" data-duration="3" data-unit="months">3 mois</button>
                        <button type="button" class="duration-preset px-3 py-1.5 bg-purple-50 text-purple-700 text-sm font-medium rounded-md hover:bg-purple-100 border border-purple-200 transition-colors" data-duration="6" data-unit="months">6 mois</button>
                        <button type="button" class="duration-preset px-3 py-1.5 bg-purple-50 text-purple-700 text-sm font-medium rounded-md hover:bg-purple-100 border border-purple-200 transition-colors" data-duration="1" data-unit="years">1 an</button>
                        <button type="button" class="duration-preset px-3 py-1.5 bg-purple-50 text-purple-700 text-sm font-medium rounded-md hover:bg-purple-100 border border-purple-200 transition-colors" data-duration="2" data-unit="years">2 ans</button>
                    </div>

                    <p class="mt-2 text-xs text-amber-600 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        La date de fin ne peut pas dépasser le 1er janvier 2038.
                    </p>
                    @error('duration')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Montant -->
                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700 mb-1">Montant <span class="text-red-500">*</span></label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <input
                            type="number"
                            name="amount"
                            id="amount"
                            min="0"
                            step="0.01"
                            value="{{ old('amount') }}"
                            class="pl-10 pr-16 focus:ring-purple-500 focus:border-purple-500 block w-full border-gray-300 rounded-md"
                            placeholder="0.00"
                            required
                        >
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm font-medium">MAD</span>
                        </div>
                    </div>

                    <!-- Common amounts -->
                    <div class="mt-2 flex flex-wrap gap-2">
                        <button type="button" class="amount-preset px-2 py-1 bg-purple-50 text-purple-700 text-xs font-medium rounded-md hover:bg-purple-100 border border-purple-200" data-amount="1000">1,000 MAD</button>
                        <button type="button" class="amount-preset px-2 py-1 bg-purple-50 text-purple-700 text-xs font-medium rounded-md hover:bg-purple-100 border border-purple-200" data-amount="2500">2,500 MAD</button>
                        <button type="button" class="amount-preset px-2 py-1 bg-purple-50 text-purple-700 text-xs font-medium rounded-md hover:bg-purple-100 border border-purple-200" data-amount="5000">5,000 MAD</button>
                        <button type="button" class="amount-preset px-2 py-1 bg-purple-50 text-purple-700 text-xs font-medium rounded-md hover:bg-purple-100 border border-purple-200" data-amount="10000">10,000 MAD</button>
                    </div>

                    @error('amount')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Méthode de paiement -->
                <div>
                    <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-1">Méthode de paiement <span class="text-red-500">*</span></label>
                    <div class="mt-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                        </div>
                        <select
                            name="payment_method"
                            id="payment_method"
                            class="pl-10 block w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500"
                            required
                        >
                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Espèces</option>
                            <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Virement bancaire</option>
                            <option value="credit_card" {{ old('payment_method') == 'credit_card' ? 'selected' : '' }}>Carte de crédit</option>
                            <option value="check" {{ old('payment_method') == 'check' ? 'selected' : '' }}>Chèque</option>
                            <option value="other" {{ old('payment_method') == 'other' ? 'selected' : '' }}>Autre</option>
                        </select>
                    </div>

                    <!-- Payment method icons -->
                    <div class="mt-2 flex space-x-3">
                        <div class="payment-icon {{ old('payment_method') == 'cash' || !old('payment_method') ? 'active' : '' }}" data-method="cash">
                            <i class="fas fa-money-bill-wave text-lg"></i>
                        </div>
                        <div class="payment-icon {{ old('payment_method') == 'bank_transfer' ? 'active' : '' }}" data-method="bank_transfer">
                            <i class="fas fa-university text-lg"></i>
                        </div>
                        <div class="payment-icon {{ old('payment_method') == 'credit_card' ? 'active' : '' }}" data-method="credit_card">
                            <i class="fas fa-credit-card text-lg"></i>
                        </div>
                        <div class="payment-icon {{ old('payment_method') == 'check' ? 'active' : '' }}" data-method="check">
                            <i class="fas fa-money-check text-lg"></i>
                        </div>
                        <div class="payment-icon {{ old('payment_method') == 'other' ? 'active' : '' }}" data-method="other">
                            <i class="fas fa-ellipsis-h text-lg"></i>
                        </div>
                    </div>

                    <style>
                        .payment-icon {
                            width: 40px;
                            height: 40px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            border-radius: 8px;
                            background-color: #F3F4F6;
                            color: #6B7280;
                            cursor: pointer;
                            transition: all 0.2s;
                        }
                        .payment-icon:hover {
                            background-color: #E5E7EB;
                            color: #4F46E5;
                        }
                        .payment-icon.active {
                            background-color: #4F46E5;
                            color: white;
                        }
                    </style>

                    @error('payment_method')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- ID de transaction -->
                <div>
                    <label for="transaction_id" class="block text-sm font-medium text-gray-700 mb-1">ID de transaction</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <input
                            type="text"
                            name="transaction_id"
                            id="transaction_id"
                            value="{{ old('transaction_id') }}"
                            class="pl-10 focus:ring-purple-500 focus:border-purple-500 block w-full border-gray-300 rounded-md shadow-sm"
                            placeholder="ex: TR-12345"
                        >
                    </div>
                    <p class="mt-1 text-xs text-gray-500 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Référence de la transaction (facultatif)
                    </p>
                    @error('transaction_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Notes -->
                <div class="col-span-1 md:col-span-2">
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute top-3 left-3 flex items-start pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </div>
                        <textarea
                            name="notes"
                            id="notes"
                            rows="3"
                            class="pl-10 focus:ring-purple-500 focus:border-purple-500 block w-full border-gray-300 rounded-md shadow-sm"
                            placeholder="Informations supplémentaires sur cet abonnement..."
                        >{{ old('notes') }}</textarea>
                    </div>
                    <p class="mt-1 text-xs text-gray-500 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Ajoutez des détails supplémentaires sur cet abonnement (facultatif)
                    </p>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-8 border-t border-gray-200 pt-6">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <a href="{{ route('subscriptions.index') }}" class="w-full md:w-auto flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                        </svg>
                        Annuler
                    </a>

                    <button type="submit" class="w-full md:w-auto flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-lg shadow-md text-white bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                        </svg>
                        Créer l'abonnement
                    </button>
                </div>

                <p class="mt-4 text-xs text-center text-gray-500">
                    En créant cet abonnement, vous confirmez que toutes les informations sont correctes et que vous avez reçu le paiement correspondant.
                </p>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get elements
        const startDateInput = document.getElementById('start_date');
        const durationInput = document.getElementById('duration');
        const durationUnitSelect = document.getElementById('duration_unit');
        const durationPresets = document.querySelectorAll('.duration-preset');
        const amountInput = document.getElementById('amount');
        const amountPresets = document.querySelectorAll('.amount-preset');
        const paymentMethodSelect = document.getElementById('payment_method');
        const paymentIcons = document.querySelectorAll('.payment-icon');
        const planSelect = document.getElementById('plan');
        const planOptions = document.querySelectorAll('.plan-option');

        // Add event listeners to update end date when inputs change
        durationInput.addEventListener('input', updateEndDate);
        durationUnitSelect.addEventListener('change', updateEndDate);

        // Duration preset buttons
        durationPresets.forEach(button => {
            button.addEventListener('click', function() {
                const duration = this.getAttribute('data-duration');
                const unit = this.getAttribute('data-unit');

                durationInput.value = duration;
                durationUnitSelect.value = unit;

                // Update active state
                durationPresets.forEach(btn => btn.classList.remove('bg-purple-200'));
                this.classList.add('bg-purple-200');

                updateEndDate();
            });
        });

        // Plan options
        planOptions.forEach(option => {
            option.addEventListener('click', function() {
                const plan = this.getAttribute('data-plan');
                planSelect.value = plan;

                // Update active state
                planOptions.forEach(opt => opt.classList.remove('active'));
                this.classList.add('active');

                // Set suggested amount based on plan
                if (plan === 'basic') {
                    // Find and click the 1000 MAD preset
                    const basicPreset = Array.from(amountPresets).find(
                        btn => btn.getAttribute('data-amount') === '1000'
                    );
                    if (basicPreset) basicPreset.click();
                } else if (plan === 'standard') {
                    // Find and click the 2500 MAD preset
                    const standardPreset = Array.from(amountPresets).find(
                        btn => btn.getAttribute('data-amount') === '5000'
                    );
                    if (standardPreset) standardPreset.click();
                } else if (plan === 'premium') {
                    // Find and click the 10000 MAD preset
                    const premiumPreset = Array.from(amountPresets).find(
                        btn => btn.getAttribute('data-amount') === '10000'
                    );
                    if (premiumPreset) premiumPreset.click();
                }
            });
        });

        // Update plan option when select changes
        planSelect.addEventListener('change', function() {
            const selectedPlan = this.value;

            // Update active state
            planOptions.forEach(option => {
                if (option.getAttribute('data-plan') === selectedPlan) {
                    option.classList.add('active');
                } else {
                    option.classList.remove('active');
                }
            });
        });

        // Amount preset buttons
        amountPresets.forEach(button => {
            button.addEventListener('click', function() {
                const amount = this.getAttribute('data-amount');
                amountInput.value = amount;

                // Update active state
                amountPresets.forEach(btn => btn.classList.remove('bg-purple-200'));
                this.classList.add('bg-purple-200');
            });
        });

        // Payment method icons
        paymentIcons.forEach(icon => {
            icon.addEventListener('click', function() {
                const method = this.getAttribute('data-method');
                paymentMethodSelect.value = method;

                // Update active state
                paymentIcons.forEach(i => i.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Update payment icon when select changes
        paymentMethodSelect.addEventListener('change', function() {
            const selectedMethod = this.value;

            // Update active state
            paymentIcons.forEach(icon => {
                if (icon.getAttribute('data-method') === selectedMethod) {
                    icon.classList.add('active');
                } else {
                    icon.classList.remove('active');
                }
            });
        });

        // Check if duration matches any preset and highlight it
        if (durationInput.value && durationUnitSelect.value) {
            const matchingDurationPreset = Array.from(durationPresets).find(
                btn => btn.getAttribute('data-duration') === durationInput.value &&
                       btn.getAttribute('data-unit') === durationUnitSelect.value
            );
            if (matchingDurationPreset) {
                matchingDurationPreset.classList.add('bg-purple-200');
            }
        }

        // Check if amount matches any preset and highlight it
        if (amountInput.value) {
            const matchingPreset = Array.from(amountPresets).find(
                btn => btn.getAttribute('data-amount') === amountInput.value
            );
            if (matchingPreset) {
                matchingPreset.classList.add('bg-purple-200');
            }
        }

        // Initial calculation
        updateEndDate();
    });

    function updateEndDate() {
        const startDateInput = document.getElementById('start_date');
        const durationInput = document.getElementById('duration');
        const durationUnitSelect = document.getElementById('duration_unit');
        const endDateDisplay = document.getElementById('calculated_end_date');

        if (!durationInput.value) {
            endDateDisplay.textContent = '-';
            return;
        }

        // Always use today's date
        const startDate = new Date();

        const duration = parseInt(durationInput.value);
        const durationUnit = durationUnitSelect.value;

        let endDate = new Date(startDate);

        if (durationUnit === 'days') {
            endDate.setDate(endDate.getDate() + duration);
        } else if (durationUnit === 'months') {
            endDate.setMonth(endDate.getMonth() + duration);
        } else if (durationUnit === 'years') {
            endDate.setFullYear(endDate.getFullYear() + duration);
        }

        // Check if end date is beyond MySQL limit
        const maxDate = new Date('2038-01-01');
        if (endDate > maxDate) {
            endDateDisplay.textContent = 'Date invalide - dépasse la limite (01/01/2038)';
            endDateDisplay.parentElement.classList.remove('text-indigo-600');
            endDateDisplay.classList.add('text-red-600');
        } else {
            // Format the date as DD/MM/YYYY
            const day = endDate.getDate().toString().padStart(2, '0');
            const month = (endDate.getMonth() + 1).toString().padStart(2, '0');
            const year = endDate.getFullYear();

            endDateDisplay.textContent = `${day}/${month}/${year}`;
            endDateDisplay.classList.remove('text-red-600');
            endDateDisplay.classList.add('text-indigo-600');
        }
    }
</script>
@endsection
