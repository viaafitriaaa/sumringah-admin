<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

final class CreateOwner extends Command
{
    protected $signature = 'app:create-owner';

    protected $description = 'Create an owner account with a password entered interactively';

    public function handle(): int
    {
        if (!$this->input->isInteractive()) {
            $this->error('Pembuatan akun Owner memerlukan terminal interaktif.');

            return self::FAILURE;
        }

        $input = [
            'name' => $this->ask('Nama Owner'),
            'email' => $this->ask('Email Owner'),
            'password' => $this->secret('Kata sandi', false),
            'password_confirmation' => $this->secret('Ulangi kata sandi', false),
        ];
        $validator = Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', 'max:72', Password::min(12)],
        ]);
        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        (new User)->forceFill($validator->validated() + ['role' => 'owner'])->save();
        $this->info('Akun Owner dibuat.');

        return self::SUCCESS;
    }
}
