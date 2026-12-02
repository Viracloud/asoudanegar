<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use RuntimeException;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Interactively create an administrator who must verify their email';

    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->error('Interactive input is required.');

            return self::FAILURE;
        }

        $account = Validator::make([
            'name' => trim((string) $this->ask('Name')),
            'email' => strtolower(trim((string) $this->ask('Email'))),
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        ]);

        if ($account->fails()) {
            $this->error($account->errors()->first());

            return self::FAILURE;
        }

        try {
            $password = $this->secret('Password', false);
            $confirmation = $this->secret('Confirm password', false);
        } catch (RuntimeException) {
            $this->error('Secure hidden input is unavailable.');

            return self::FAILURE;
        }

        $credentials = Validator::make([
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'password' => ['required', 'string', 'max:72', 'confirmed', Password::min(12)->letters()->mixedCase()->numbers()->symbols()],
        ]);

        if ($credentials->fails() || strlen((string) $password) > 72) {
            $this->error('Use matching passwords of 12 to 72 bytes with upper and lower case letters, a number, and a symbol.');

            return self::FAILURE;
        }

        if (! $this->confirm('Create this administrator?')) {
            $this->info('Administrator creation cancelled.');

            return self::SUCCESS;
        }

        $user = new User($account->validated());
        $user->password = $password;
        $user->is_admin = true;

        try {
            $user->save();
        } catch (UniqueConstraintViolationException) {
            $this->error('An account with this email already exists.');

            return self::FAILURE;
        } catch (QueryException) {
            $this->error('The administrator could not be saved.');

            return self::FAILURE;
        }

        $this->info('Administrator created. Sign in and request an email verification link.');

        return self::SUCCESS;
    }
}
