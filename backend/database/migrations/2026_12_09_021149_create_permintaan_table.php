<?php

use App\Enums\JenisPermintaan;
use App\Enums\PrioritasPermintaan;
use App\Enums\StatusPermintaan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('permintaan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor')->unique();
            $table->foreignId('perangkat_daerah_id')->constrained('perangkat_daerah')->restrictOnDelete();
            $table->foreignId('pemohon_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('developer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('judul');
            $table->enum('jenis', array_column(JenisPermintaan::cases(), 'value'));
            $table->text('deskripsi');
            $table->date('target_tanggal')->nullable();
            $table->enum('prioritas', array_column(PrioritasPermintaan::cases(), 'value'))->nullable();
            $table->enum('status', array_column(StatusPermintaan::cases(), 'value'))->default(StatusPermintaan::Diajukan->value);
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index(['perangkat_daerah_id', 'status']);
            $table->index(['developer_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permintaan');
    }
};
