<?php

namespace App\Repositories\Policy;

use App\Models\PolicyTermsCondition;
use Illuminate\Support\Facades\Log;

class PolicyRepository implements PolicyRepositoryInterface
{
    // 🔹 Generic Helper: Fetch Policy by Slug
    private function fetchPolicy(string $slug, $auth = null): ?array
    {
        $tenant_id=$auth['tenant_id'];
        try {
            $query = PolicyTermsCondition::where('slug', $slug)
            ->where('status', 'active');

            if (!empty($auth['tenant_id'])) {
                $query->where('tenant_id', $auth['tenant_id']);
            }

            $policy = $query->first();

            if (!$policy) return null;

            return [
                'id' => (int) $policy->id,
                'title' => $policy->title,
                'slug' => $policy->slug,
                'description' => $policy->description,
                'status' => $policy->status,
                'updated_at' => $policy->updated_at?->format('Y-m-d H:i:s'),
            ];

        } catch (\Exception $e) {
            Log::error('PolicyRepository Error', ['slug' => $slug, 'error' => $e->getMessage()]);
            return null;
        }
    }

    // 🔹 API 1: Terms & Conditions
    public function getTermsConditions($auth): ?array
    {
        return $this->fetchPolicy('terms-conditions',$auth);
    }

    // 🔹 API 2: Official Rule Book & Code of Conduct
    public function getOfficialRuleBook($auth): ?array
    {
        return $this->fetchPolicy('official-rule-book-code-of-conduct',$auth);
    }

    // 🔹 API 3: POSH Policy
    public function getPoshPolicy($auth): ?array
    {
        return $this->fetchPolicy('posh-policy',$auth);
    }

    // 🔹 API 4: Travel Allowance Policy
    public function getTravelAllowancePolicy($auth): ?array
    {
        return $this->fetchPolicy('travel-allowance-policy',$auth);
    }
}