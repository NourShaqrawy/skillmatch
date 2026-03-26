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
    Schema::create('application_status', function (Blueprint $table) {
        $table->id();

        // الطلب المرتبط
        $table->foreignId('application_id')
              ->constrained('applications')
              ->cascadeOnDelete();

        // المرحلة التي انتقل إليها المتقدم
        $table->foreignId('stage_id')
              ->constrained('pipeline_stages')
              ->cascadeOnDelete();

        // من قام بتغيير المرحلة (HR أو Admin)
        $table->foreignId('changed_by')
              ->nullable()
              ->constrained('users')
              ->nullOnDelete();

        // ملاحظات HR
        $table->text('note')->nullable();

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_status');
    }
};
