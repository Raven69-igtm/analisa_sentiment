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
    Schema::create('comments', function (Blueprint $table) {
        $table->id();
        // Hubungkan ke tabel projects, hapus komentar jika project dihapus (cascade)
        $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
        
        $table->string('author')->nullable(); // Nama akun yang komen
        $table->text('text_original');        // Komentar asli
        $table->text('text_clean')->nullable(); // Komentar setelah dibersihkan
        
        // Label sentimen: positif/negatif/netral
        $table->enum('sentiment_label', ['positive', 'negative', 'neutral'])->nullable();
        $table->float('sentiment_score')->nullable(); // Skor probabilitas (opsional)
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
