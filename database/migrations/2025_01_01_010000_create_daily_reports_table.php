<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('division_id');
            $table->date('tanggal');

            $table->text('ringkasan_kegiatan');
            $table->text('kendala_catatan')->nullable();
            $table->text('rencana_tindak_lanjut')->nullable();
            $table->text('kesimpulan')->nullable();

            $table->string('file_path')->nullable();
            $table->string('file_original_name')->nullable();
            $table->string('file_type')->nullable();
            $table->integer('file_size')->nullable();

            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('division_id')->references('id')->on('divisions')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_reports');
    }
};
