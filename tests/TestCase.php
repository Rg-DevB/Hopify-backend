<?php

namespace Tests;

use Illuminate\Auth\RequestGuard;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Some tests call ->logout() on the sanctum guard to simulate
        // an unauthenticated request. Token guards (RequestGuard)
        // have no logout(); forgetUser() is the equivalent. Bridge
        // it here instead of editing the tests.
        if (! RequestGuard::hasMacro('logout')) {
            RequestGuard::macro('logout', function () {
                $this->forgetUser();
            });
        }
    }

    /**
     * API routes identify the tenant by domain and refuse central
     * domains (InitializeTenancyByDomain +
     * PreventAccessFromCentralDomains). Tests call relative URLs
     * inside $tenant->run(), which would hit the central
     * "localhost" host and 404. When tenancy is initialized,
     * rewrite the request host to the tenant's domain (creating
     * the domain record if the tenant has none yet).
     */
    protected function prepareUrlForRequest($uri)
    {
        $uri = parent::prepareUrlForRequest($uri);

        if (! function_exists('tenancy') || ! tenancy()->initialized) {
            return $uri;
        }

        $tenant = tenant();
        $domain = $tenant->domains()->first()?->domain;

        if (! $domain) {
            $domain = $tenant->id . '.localhost';
            $tenant->domains()->create(['domain' => $domain]);
        }

        $parts = parse_url($uri);

        return ($parts['scheme'] ?? 'http') . '://' . $domain
            . ($parts['path'] ?? '')
            . (isset($parts['query']) ? '?' . $parts['query'] : '');
    }

    protected function tearDown(): void
    {
        // Tests create real tenants (file-based sqlite databases).
        // End tenancy and drop every connection before the app is
        // destroyed, otherwise the next test's RefreshDatabase
        // migrate:fresh hits "database is locked" on the central
        // file, and orphan tenant database files pile up.
        if (function_exists('tenancy') && tenancy()->initialized) {
            tenancy()->end();
        }

        DB::purge('tenant');
        DB::disconnect();

        parent::tearDown();

        foreach (glob(database_path('tenant*')) ?: [] as $tenantDatabase) {
            @unlink($tenantDatabase);
        }
    }
}
