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
    Schema::create('reports', function (Blueprint $table) {
        $table->id();
        $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
        
        $table->float('accuracy')->nullable();  // Akurasi model (0.85)
        $table->float('precision')->nullable();
        $table->float('recall')->nullable();
        $table->float('f1_score')->nullable();
        
        // Menyimpan path/lokasi file gambar yang dihasilkan Python
        $table->string('wordcloud_path')->nullable(); 
        $table->string('confusion_matrix_path')->nullable();
        $table->string('label_distribution_path')->nullable();
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
