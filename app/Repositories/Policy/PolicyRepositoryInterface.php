<?php

namespace App\Repositories\Policy;

interface PolicyRepositoryInterface
{
    public function getTermsConditions($auth): ?array;
    public function getOfficialRuleBook($auth): ?array;
    public function getPoshPolicy($auth): ?array;
    public function getTravelAllowancePolicy($auth): ?array;
}