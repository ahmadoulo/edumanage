@if(isset($school) && auth()->user()->isSchoolOwner())
<div class="bg-white shadow-lg rounded-lg overflow-hidden mb-6">
   <div class="flex flex-col justify-end px-6 pt-4">
    <button
        id="copy-uuid-btn"
        onclick="copySchoolUuidLink()"
        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-full shadow self-end flex items-center transition duration-200"
        title="Copier le lien de l'école"
    >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16h8M8 12h8m-7 8h6a2 2 0 002-2V6a2 2 0 00-2-2H9a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        Copier le lien de Formulaire
    </button>
    <div id="copy-uuid-msg" class="hidden self-end mt-2 text-sm text-green-600 font-medium">
         Lien copié avec succès !
    </div>
</div>
    <div class="p-6 border-b border-gray-100">
        <h3 class="text-lg font-semibold text-gray-800">Statut de l'Abonnement</h3>
    </div>
    <div class="p-6">
        <div class="flex items-center mb-4">
            <div class="p-3 rounded-full mr-4
                @if($subscription_status === 'active') bg-green-100 text-green-600
                @elseif($subscription_status === 'trial') bg-blue-100 text-blue-600
                @elseif($subscription_status === 'expired') bg-red-100 text-red-600
                @else bg-gray-100 text-gray-600 @endif">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    @if($subscription_status === 'active')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    @elseif($subscription_status === 'trial')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    @elseif($subscription_status === 'expired')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    @else
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    @endif
                </svg>
            </div>

            <div>
                <h4 class="text-xl font-bold
                    @if($subscription_status === 'active') text-green-600
                    @elseif($subscription_status === 'trial') text-blue-600
                    @elseif($subscription_status === 'expired') text-red-600
                    @else text-gray-600 @endif">
                    @if($subscription_status === 'active')
                        Abonnement Actif
                    @elseif($subscription_status === 'trial')
                        Période d'Essai
                    @elseif($subscription_status === 'expired')
                        Abonnement Expiré
                    @else
                        Abonnement Annulé
                    @endif
                </h4>
                @if($expiry_date)
                    <p class="text-gray-600">
                        @if($days_remaining > 0)
                            Expire dans {{ $days_remaining }} jour(s) ({{ $expiry_date->format('d/m/Y') }})
                        @else
                            Expiré depuis le {{ $expiry_date->format('d/m/Y') }}
                        @endif
                    </p>
                @endif

                @if($subscription_status === 'active' && $days_remaining <= 7 && $days_remaining > 0)
                    <div class="mt-2 px-3 py-2 bg-yellow-100 text-yellow-800 rounded-md text-sm">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span>Votre abonnement expire bientôt ! Veuillez le renouveler pour éviter toute interruption de service.</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        @if($latest_subscription)
            <div class="bg-gray-50 rounded-lg p-4 mb-4">
                <h5 class="font-semibold text-gray-700 mb-2">Détails de l'abonnement</h5>
                <div class="grid grid-cols-2 gap-2 text-sm">
                    <div class="text-gray-600">Plan:</div>
                    <div class="font-medium text-gray-800">{{ ucfirst($latest_subscription->plan) }}</div>

                    <div class="text-gray-600">Montant:</div>
                    <div class="font-medium text-gray-800">{{ $latest_subscription->formatted_amount }}</div>

                    <div class="text-gray-600">Date de début:</div>
                    <div class="font-medium text-gray-800">{{ $latest_subscription->start_date->format('d/m/Y') }}</div>

                    <div class="text-gray-600">Date de fin:</div>
                    <div class="font-medium text-gray-800">{{ $latest_subscription->end_date ? $latest_subscription->end_date->format('d/m/Y') : 'Illimitée' }}</div>
                </div>
            </div>
        @endif

        <div class="flex flex-col space-y-2">
            @if($subscription_status === 'active' || $subscription_status === 'trial')
                <div class="text-sm text-gray-600">
                    Votre école est actuellement <span class="font-semibold text-green-600">active</span> et a accès à toutes les fonctionnalités.
                </div>
            @else
                <div class="text-sm text-red-600 font-semibold mb-2">
                    Votre abonnement a expiré. Veuillez le renouveler pour continuer à utiliser toutes les fonctionnalités.
                </div>
            @endif

            <a href="mailto:support@sms-school.com" class="text-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Contacter le support
            </a>
        </div>
    </div>
</div>
@endif
@if(isset($school) && auth()->user()->isSchoolOwner())
  <script>
    function copySchoolUuidLink() {
        const uuid = @json($school->uuid);
        const url = `${window.location.origin}/prospect-students/${uuid}`;
        navigator.clipboard.writeText(url).then(function () {
            const msg = document.getElementById('copy-uuid-msg');
            msg.classList.remove('hidden');
            setTimeout(() => msg.classList.add('hidden'), 2500);
        });
    }
</script>
@endif
