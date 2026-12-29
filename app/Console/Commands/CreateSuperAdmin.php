<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateSuperAdmin extends Command
{
    protected $signature = 'app:create-super-admin';

    protected $description = 'Create the first PAYONDELIVERY Super Administrator';

    public function handle(): int
    {
        $name = trim($this->ask('Enter administrator full name'));
        $email = strtolower(trim($this->ask('Enter administrator email')));
        $password = $this->secret('Enter a strong password');
        $confirmation = $this->secret('Confirm password');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:12|same:password_confirmation',
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first());
            return self::FAILURE;
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);

        $user->assignRole('super_admin');

        $this->newLine();
        $this->info('Super Administrator created successfully.');
        $this->line('Name: '.$user->name);
        $this->line('Email: '.$user->email);
        $this->line('Role: super_admin');

        return self::SUCCESS;
    }
}