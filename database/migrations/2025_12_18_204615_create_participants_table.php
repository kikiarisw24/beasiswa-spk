<?php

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
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nim')->unique();
            $table->string('nama_lengkap');
            $table->string('prodi');
            $table->year('angkatan');
            $table->decimal('ipk', 3, 2); // max 4.00
            $table->integer('penghasilan_orangtua')->nullable();
            $table->unsignedTinyInteger('jumlah_tanggungan')->nullable();
            $table->string('prestasi', 20)
                ->after('jumlah_tanggungan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
