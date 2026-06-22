<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('user:make-admin {email}')]
#[Description('Grant admin privileges to a user by email')]
class MakeUserAdmin extends Command
{
    public function handle(): int
    {
        $email = $this->argument('email');
        $user  = User::where('email', $email)->first();

        if (!$user) {
            $this->error("No user found with email: {$email}");
            return Command::FAILURE;
        }

        $user->update(['is_admin' => true]);
        $this->info("Admin access granted to: {$user->name} ({$user->email})");

        return Command::SUCCESS;
    }
}
