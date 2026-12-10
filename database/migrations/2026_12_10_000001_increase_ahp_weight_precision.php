<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ahp_weights', function (Blueprint $table) {
            $table->decimal('weight', 12, 10)->change();
        });
    }

    public function down(): void
    {
        Schema::table('ahp_weights', function (Blueprint $table) {
            $table->decimal('weight', 8, 6)->change();
        });
    }
};
