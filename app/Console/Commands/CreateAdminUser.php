<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdminUser extends Command
{
    protected $signature = 'app:make-admin';

    protected $description = 'Create a new administrator account using private terminal prompts';

    public function handle(): int
    {
        $name = trim($this->ask('Nama administrator') ?? '');
        $email = strtolower(trim($this->ask('Email administrator') ?? ''));

        $validator = Validator::make(compact('name', 'email'), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $password = $this->secret('Kata sandi (minimal 12 karakter)');
        $confirmation = $this->secret('Ulangi kata sandi');

        if (strlen($password) < 12 || $password !== $confirmation) {
            $this->error('Kata sandi harus minimal 12 karakter dan kedua isian harus sama.');

            return self::FAILURE;
        }

        User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->info('Akun administrator berhasil dibuat. Silakan masuk melalui /admin/login.');

        return self::SUCCESS;
    }
}
