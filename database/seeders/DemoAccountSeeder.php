<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Mengganti kata sandi tiga akun demo dengan nilai dari variabel lingkungan.
 *
 * Aman dijalankan berulang di produksi:
 *   php artisan db:seed --class=DemoAccountSeeder --force
 *
 * Nilai dibaca dari config('demo.accounts'), BUKAN env(), supaya tetap jalan
 * setelah `php artisan config:cache`.
 */
class DemoAccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = (array) config('demo.accounts', []);
        $minLength = (int) config('demo.min_length', 12);

        $this->validate($accounts, $minLength);

        foreach ($accounts as $email => $password) {
            $user = User::where('email', $email)->first();

            if (! $user) {
                $this->command?->warn("Akun {$email} tidak ditemukan, dilewati.");

                continue;
            }

            // Cast 'hashed' pada model User yang melakukan hashing.
            $user->password = $password;
            // Token "ingat saya" lama ikut tidak berlaku.
            $user->setRememberToken(Str::random(60));
            $user->save();

            $this->command?->info("Kata sandi {$email} diperbarui.");
        }
    }

    /** Validasi SEMUA akun dulu; kalau ada satu saja bermasalah, tidak ada yang diubah. */
    private function validate(array $accounts, int $minLength): void
    {
        $masalah = [];

        foreach ($accounts as $email => $password) {
            if (! is_string($password) || $password === '') {
                $masalah[] = "{$email}: variabel lingkungan belum diisi";
            } elseif (mb_strlen($password) < $minLength) {
                $masalah[] = "{$email}: kurang dari {$minLength} karakter";
            }
        }

        if ($masalah !== []) {
            throw new RuntimeException(
                "DemoAccountSeeder dibatalkan, tidak ada akun yang diubah:\n- " . implode("\n- ", $masalah)
            );
        }
    }
}
