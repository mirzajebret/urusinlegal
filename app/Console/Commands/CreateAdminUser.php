<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:admin 
                            {--name= : The name of the admin user}
                            {--email= : The email of the admin user}
                            {--password= : The password for the admin user}
                            {--list : List all admin users}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new admin user or list existing admin users';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if ($this->option('list')) {
            return $this->listAdminUsers();
        }

        return $this->createAdminUser();
    }

    /**
     * Create a new admin user
     */
    private function createAdminUser(): int
    {
        $this->info('Creating a new admin user...');

        // Get user input
        $name = $this->option('name') ?: $this->ask('Name');
        $email = $this->option('email') ?: $this->ask('Email');
        $password = $this->option('password') ?: $this->secret('Password (leave empty for "password")');

        // Use default password if empty
        if (empty($password)) {
            $password = 'password';
            $this->info('Using default password: "password"');
        }

        // Validate input
        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }
            return 1;
        }

        // Create the user
        try {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]);

            $this->info("✅ Admin user created successfully!");
            $this->table(['Field', 'Value'], [
                ['ID', $user->id],
                ['Name', $user->name],
                ['Email', $user->email],
                ['Admin', $user->is_admin ? 'Yes' : 'No'],
                ['Created', $user->created_at->format('Y-m-d H:i:s')],
            ]);

            $this->warn("🔑 Please save these credentials:");
            $this->line("   Email: {$user->email}");
            $this->line("   Password: {$password}");

            return 0;

        } catch (\Exception $e) {
            $this->error("Failed to create admin user: " . $e->getMessage());
            return 1;
        }
    }

    /**
     * List all admin users
     */
    private function listAdminUsers(): int
    {
        $admins = User::where('is_admin', true)->get(['id', 'name', 'email', 'created_at']);

        if ($admins->isEmpty()) {
            $this->warn('No admin users found.');
            $this->info('Run "php artisan make:admin" to create the first admin user.');
            return 0;
        }

        $this->info('Admin Users:');
        $this->table(
            ['ID', 'Name', 'Email', 'Created At'],
            $admins->map(function ($admin) {
                return [
                    $admin->id,
                    $admin->name,
                    $admin->email,
                    $admin->created_at->format('Y-m-d H:i:s'),
                ];
            })->toArray()
        );

        $this->info("Total admin users: " . $admins->count());

        return 0;
    }
}
