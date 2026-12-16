<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar')->nullable();
            $table->string('theme', 10)->default('dark');          // dark | light
            $table->string('default_sort', 20)->default('deadline'); // deadline | terbaru | prioritas
            $table->string('default_filter', 20)->default('semua');  // semua | belum
            $table->unsignedTinyInteger('per_page')->default(10);
            $table->boolean('reminder_enabled')->default(true);
            $table->unsignedTinyInteger('reminder_days')->default(3);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'avatar', 'theme', 'default_sort', 'default_filter',
                'per_page', 'reminder_enabled', 'reminder_days',
            ]);
        });
    }
};
