<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;
use App\Models\{Employee, Leave, TravelClaim, Compliance};

class AdminLayoutComposer
{
    /**
     * Share common variables with the admin layout.
     */
    public function compose(View $view)
    {
        $view->with('onboardingPending', Employee::whereNull('onboarding_completed_at')->count());
        $view->with('pendingTA', TravelClaim::where('status', 'pending')->count());
        $view->with('complianceGaps', Compliance::where(function ($q) {
            $q->where('nda_signed', false)
              ->orWhere('tnc_signed', false)
              ->orWhere('rule_book_signed', false)
              ->orWhere('travel_policy_signed', false)
              ->orWhere('posh_completed', false)
              ->orWhere('police_verification', false)
              ->orWhere('bg_check_status', 'pending')
              ->orWhereNull('bg_check_status');
        })->count());
        $view->with('pendingAccessCount', \App\Models\AdminUser::where('can_login', false)->where('role', '!=', 'superadmin')->count());
    }
}
