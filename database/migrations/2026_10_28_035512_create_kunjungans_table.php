<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kunjungans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tamu_id')->constrained('tamus')->onDelete('cascade');
            $table->date('tanggal');
            $table->time('jam_registrasi');
            $table->string('keperluan');
            $table->string('tujuan');
            $table->string('pihak_ditemui')->nullable();
            $table->enum('status', ['Terdaftar', 'Terlaksana'])->default('Terdaftar');
            $table->time('jam_datang')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kunjungans');
    }
};
