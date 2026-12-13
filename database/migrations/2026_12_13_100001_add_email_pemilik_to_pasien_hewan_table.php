<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pasien_hewan', function (Blueprint $table) {
            $table->string('email_pemilik', 100)->nullable()->after('no_hp_pemilik');
        });
    }

    public function down(): void
    {
        Schema::table('pasien_hewan', function (Blueprint $table) {
            $table->dropColumn('email_pemilik');
        });
    }
};
