<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ganti nama role: Super Admin -> Admin, mitra -> Pemilik Hewan.
     * Data user lama ikut diubah supaya akses mereka tidak terblokir.
     */
    public function up(): void
    {
        DB::table('users')->where('role', 'Super Admin')->update(['role' => 'Admin']);
        DB::table('users')->where('role', 'mitra')->update(['role' => 'Pemilik Hewan']);

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('Pemilik Hewan')->change();
        });
    }

    public function down(): void
    {
        DB::table('users')->where('role', 'Admin')->update(['role' => 'Super Admin']);
        DB::table('users')->where('role', 'Pemilik Hewan')->update(['role' => 'mitra']);

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('mitra')->change();
        });
    }
};
