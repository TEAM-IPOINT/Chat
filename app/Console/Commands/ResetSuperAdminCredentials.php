<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class ResetSuperAdminCredentials extends Command
{
    protected $signature = 'app:reset-super-admin';

    protected $description = 'Reset Super Administrator email and password';

    public function handle(): int
    {
        $user = User::role('super_admin')->first();

        if (! $user) {
            $this->error('Super Administrator account not found.');
            return self::FAILURE;
        }

        $email = strtolower(trim($this->ask('Enter new administrator email')));
        $password = $this->secret('Enter new password');
        $confirmation = $this->secret('Confirm new password');

        $validator = Validator::make([
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'required|string|min:12|same:password_confirmation',
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first());
            return self::FAILURE;
        }

        $user->email = $email;
        $user->password = $password;
        $user->save();

        $this->info('Super Administrator credentials updated successfully.');
        $this->line('Name: ' . $user->name);
        $this->line('New email: ' . $user->email);
        $this->line('Role: super_admin');

        return self::SUCCESS;
    }
}