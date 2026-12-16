<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function (): void {
            $accounts = [
                [
                    'email' => 'adminjimerto@gmail.com',
                    'legacy_emails' => ['admin@jimerto.test'],
                    'name' => 'Admin Produksi Jimerto',
                    'role' => 'admin',
                ],
                [
                    'email' => 'ownerjimerto@gmail.com',
                    'legacy_emails' => ['ownerjimerto@gmai.com', 'owner@jimerto.test'],
                    'name' => 'Bapak Jimerto (Pemilik UMKM)',
                    'role' => 'pemilik_umkm',
                ],
            ];

            foreach ($accounts as $account) {
                $user = DB::table('users')
                    ->where('email', $account['email'])
                    ->first();

                if (!$user) {
                    $user = DB::table('users')
                        ->whereIn('email', $account['legacy_emails'])
                        ->orderBy('id')
                        ->first();
                }

                $now = now();
                $values = [
                    'email' => $account['email'],
                    'name' => $account['name'],
                    'password' => Hash::make('jimerto098'),
                    'role' => $account['role'],
                    'updated_at' => $now,
                ];

                if ($user) {
                    DB::table('users')->where('id', $user->id)->update($values);
                } else {
                    DB::table('users')->insert($values + [
                        'created_at' => $now,
                        'email_verified_at' => null,
                        'remember_token' => null,
                    ]);
                }

                DB::table('users')
                    ->whereIn('email', $account['legacy_emails'])
                    ->delete();
            }
        });
    }

    public function down(): void
    {
        // Account credentials are production data and should not be reverted automatically.
    }
};
