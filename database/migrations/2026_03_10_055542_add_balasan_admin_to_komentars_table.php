<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('komentars', function (Blueprint $table) {
        // Tambahkan ->nullable() agar komentar lama yang belum dibalas tidak error
        $table->text('balasan_admin')->nullable()->after('isi_komentar');
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('komentars', function (Blueprint $table) {
            //
        });
    }
};
