<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;

class TenantSeeder extends Seeder
{
    public function run()
    {
        $tenant1 = Tenant::create(['id' => 'client1']);
        $tenant1->domains()->create(['domain' => 'client1.localhost']);

        $tenant2 = Tenant::create(['id' => 'client2']);
        $tenant2->domains()->create(['domain' => 'client2.localhost']);
    }
}
