<?php

namespace App\Console\Commands;

use App\Models\User;
use Database\Seeders\DemoAcademySeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProvisionLocalAccess extends Command
{
    protected $signature = 'academy:local-access';

    protected $description = 'Create local-only review accounts and store generated credentials privately';

    public function handle(): int
    {
        if (! app()->environment('local')) {
            $this->error('Local environment required.');

            return self::FAILURE;
        }
        $disk = Storage::disk('local');
        if ($disk->exists('local-access.json')) {
            $this->info('Existing credentials: '.storage_path('app/private/local-access.json'));

            return self::SUCCESS;
        }
        if (User::where('email', 'admin@evolvia.test')->exists()) {
            $this->error('Admin already exists. Existing credentials were not changed.');

            return self::FAILURE;
        }
        $this->call('db:seed', ['--class' => DemoAcademySeeder::class]);
        $accounts = [];
        foreach ([['admin@evolvia.test', 'Local Academy Administrator', 'super_administrator'], ['demo.student@evolvia.test', 'Demo Student', 'student'], ['demo.manager@evolvia.test', 'Demo Manager', 'manager']] as [$email, $name, $role]) {
            $password = Str::password(24);
            $user = User::firstOrNew(['email' => $email]);
            $user->forceFill(['name' => $name, 'password' => $password, 'status' => 'active', 'email_verified_at' => now()])->save();
            $user->assignRole($role);
            $accounts[] = ['email' => $email, 'password' => $password, 'role' => $role];
        }
        $disk->put('local-access.json', json_encode($accounts, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
        $this->info('Local credentials saved to '.storage_path('app/private/local-access.json'));

        return self::SUCCESS;
    }
}
