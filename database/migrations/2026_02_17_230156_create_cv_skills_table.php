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
    Schema::create('cv_skills', function (Blueprint $table) {
        $table->id();

        // كل مهارة مرتبطة بـ CV واحد
        $table->foreignId('cv_id')
              ->constrained('cvs')
              ->cascadeOnDelete();

        $table->string('skill');      // اسم المهارة
        $table->integer('level')->nullable(); // مستوى المهارة (اختياري)

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cv_skills');
    }
};
