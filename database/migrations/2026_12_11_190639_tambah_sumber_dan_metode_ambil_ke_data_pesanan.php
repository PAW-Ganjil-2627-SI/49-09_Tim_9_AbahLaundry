<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_pesanan', function (Blueprint $t) {
            $t->string('sumber', 10)->default('online')->after('id_pelanggan');      // online | walkin
            $t->string('metode_ambil', 10)->default('antar')->after('sumber');        // antar | ambil
        });
    }

    public function down(): void
    {
        Schema::table('data_pesanan', function (Blueprint $t) {
            $t->dropColumn(['sumber', 'metode_ambil']);
        });
    }
};
