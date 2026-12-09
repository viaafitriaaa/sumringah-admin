<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mejas', function (Blueprint $table) {
            $table->string('qr_token', 64)->nullable()->unique()->after('kode_meja');
        });

        // Membuat token untuk meja yang sudah tersimpan
        DB::table('mejas')->orderBy('id')->get()->each(function ($meja) {
            DB::table('mejas')
                ->where('id', $meja->id)
                ->update([
                    'qr_token' => Str::random(32),
                ]);
        });
    }

    public function down(): void
    {
        Schema::table('mejas', function (Blueprint $table) {
            $table->dropUnique(['qr_token']);
            $table->dropColumn('qr_token');
        });
    }
};
