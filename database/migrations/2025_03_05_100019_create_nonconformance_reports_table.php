<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nonconformance_reports', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique()->index();
            $table->foreignId('defect_id')->constrained()->cascadeOnDelete();
            $table->foreignId('nomenclature_id')->nullable()->constrained()->nullOnDelete();
            $table->string('batch_number')->nullable()->index();
            $table->foreignId('production_order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('operations_execution_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('quantity', 12, 4);
            $table->string('decision')->nullable()->index(); // scrap, rework, use_as_is
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nonconformance_reports');
    }
};
