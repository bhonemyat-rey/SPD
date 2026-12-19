<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdminCommand extends Command
{
    protected $signature = 'portfolio:admin:create';

    protected $description = 'Interactively create an administrator account for the portfolio dashboard.';

    public function handle(): int
    {
        $this->line('');
        $this->info('Create Portfolio Administrator Account');
        $this->line('--------------------------------------');

        $name = trim((string) $this->ask('Admin name'));
        $email = strtolower(trim((string) $this->ask('Admin email')));
        $password = (string) $this->secret('Password (minimum 10 characters)');
        $passwordConfirmation = (string) $this->secret('Confirm password');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:190', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(10)],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $admin = User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'is_admin' => true,
        ]);

        $admin->forceFill(['email_verified_at' => now()])->save();

        $this->info(sprintf('Administrator account created for %s (%s).', $admin->name, $admin->email));
        $this->line('You can now sign in at /admin/login.');

        return self::SUCCESS;
    }
}
