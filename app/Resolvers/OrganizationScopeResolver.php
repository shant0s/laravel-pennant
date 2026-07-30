<?php

namespace App\Resolvers;

use App\Models\Organization;

class OrganizationScopeResolver
{
    public function resolve(): ?Organization
    {
        /**
         * Resolve the current Organization used by Laravel Pennant
         * when evaluating organization-scoped feature flags.
         *
         * For this POC, Organization ID 1 is returned. In a real
         * implementation, this should resolve the currently selected
         * organization for the authenticated user.
         */
        // POC: always use Organization ID 1
        return Organization::find(1);

        // Later:
        // return auth()->user()?->currentOrganization;
    }
}