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
    Schema::create('ats_jobs', function (Blueprint $table) {
        $table->id();

        $table->string('title');
        $table->longText('description');
        $table->longText('requirements')->nullable();

        $table->string('salary')->nullable();
        $table->string('location')->nullable();

        // من أنشأ الوظيفة (HR أو Admin)
        $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ats_jobs');
    }
};
