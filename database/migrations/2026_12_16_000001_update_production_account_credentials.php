<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        $accounts = [
            'admin@jimerto.test' => [
                'new_email' => 'adminjimerto@gmail.com',
                'name' => 'Admin Produksi Jimerto',
                'role' => 'admin',
            ],
            'owner@jimerto.test' => [
                'new_email' => 'ownerjimerto@gmai.com',
                'name' => 'Bapak Jimerto (Pemilik UMKM)',
                'role' => 'pemilik_umkm',
            ],
        ];

        foreach ($accounts as $oldEmail => $account) {
            $existing = DB::table('users')
                ->where('email', $account['new_email'])
                ->first();

            if (!$existing) {
                $oldAccount = DB::table('users')
                    ->where('email', $oldEmail)
                    ->first();

                if (!$oldAccount) {
                    continue;
                }

                DB::table('users')
                    ->where('id', $oldAccount->id)
                    ->update([
                        'email' => $account['new_email'],
                        'name' => $account['name'],
                        'password' => Hash::make('jimerto098'),
                        'role' => $account['role'],
                        'updated_at' => now(),
                    ]);

                continue;
            }

            DB::table('users')
                ->where('id', $existing->id)
                ->update([
                    'name' => $account['name'],
                    'password' => Hash::make('jimerto098'),
                    'role' => $account['role'],
                    'updated_at' => now(),
                ]);

            DB::table('users')
                ->where('email', $oldEmail)
                ->delete();
        }
    }

    public function down(): void
    {
        // Credentials are production data; do not reverse this migration automatically.
    }
};
