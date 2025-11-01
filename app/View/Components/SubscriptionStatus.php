<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\School;
use App\Models\User;

class SubscriptionStatus extends Component
{
    /**
     * The school data.
     */
    public $school;

    /**
     * The days remaining until expiration.
     */
    public $daysRemaining;

    /**
     * The expiration date.
     */
    public $expiryDate;

    /**
     * Whether to show the status.
     */
    public $showStatus;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->school = null;
        $this->daysRemaining = 0;
        $this->expiryDate = null;
        $this->showStatus = false;

        // Ne rien faire si l'utilisateur n'est pas connecté
        if (!Auth::check()) {
            return;
        }

        $user = Auth::user();
        if ($user && $user->school_id) {
            $this->school = School::find($user->school_id);

            if ($this->school) {
                // Check if subscription is active and has an end date
                if ($this->school->subscription_status === 'active' && $this->school->subscription_ends_at) {
                    $this->daysRemaining = now()->diffInDays($this->school->subscription_ends_at, false);
                    $this->expiryDate = $this->school->subscription_ends_at;

                    // Only show if less than 7 days remaining
                    $this->showStatus = $this->daysRemaining <= 7 && $this->daysRemaining >= 0;
                }
                // Check if trial is active and has an end date
                elseif ($this->school->subscription_status === 'trial' && $this->school->trial_ends_at) {
                    $this->daysRemaining = now()->diffInDays($this->school->trial_ends_at, false);
                    $this->expiryDate = $this->school->trial_ends_at;

                    // Only show if less than 7 days remaining
                    $this->showStatus = $this->daysRemaining <= 7 && $this->daysRemaining >= 0;
                }
            }
        }

        // Ne pas afficher pour les utilisateurs SaaS Owner
        if ($user && method_exists($user, 'isSaasOwner') && $user->isSaasOwner()) {
            $this->showStatus = false;
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.subscription-status');
    }
}
