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
        // Riwayat percakapan KakAI per pengguna.
        Schema::create('kakai_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('role', ['user', 'assistant']);
            $table->text('content');
            $table->json('reply')->nullable(); // kartu terstruktur dari jawaban KakAI
            $table->foreignId('question_id')->nullable()->constrained('questions')->nullOnDelete();
            $table->timestamps();

            $table->index(['user_id', 'id']);
        });

        // Penghitung jatah harian. Dipisah dari riwayat supaya
        // menghapus riwayat tidak mereset jatah.
        Schema::create('kakai_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('usage_date');
            $table->unsignedInteger('count')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'usage_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kakai_usages');
        Schema::dropIfExists('kakai_messages');
    }
};
