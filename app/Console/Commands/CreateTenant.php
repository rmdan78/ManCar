<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use Illuminate\Console\Command;

class CreateTenant extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenants:create {id} {domain?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new tenant and domain';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $id = $this->argument('id');
        $domain = $this->argument('domain') ?? $id . '.localhost';

        if (Tenant::find($id)) {
            $this->error("Tenant with ID '{$id}' already exists.");
            return;
        }

        $this->info("Creating tenant '{$id}'...");
        $tenant = Tenant::create(['id' => $id]);

        $this->info("Assigning domain '{$domain}'...");
        $tenant->domains()->create(['domain' => $domain]);

        $this->info("Running seeds...");
        $this->call('tenants:seed', [
            '--tenants' => [$id]
        ]);

        $this->info("Tenant '{$id}' created successfully!");
        $this->info("URL: http://{$domain}:8000");
        $this->info("Credentials: admin / password");
    }
}
