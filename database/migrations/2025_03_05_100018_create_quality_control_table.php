<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quality_control', function (Blueprint $table) {
            $table->id();
            $table->string('type')->index(); // input, process, acceptance
            $table->foreignId('nomenclature_id')->nullable()->constrained()->nullOnDelete();
            $table->string('batch_number')->nullable()->index();
            $table->foreignId('production_order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('operations_execution_id')->nullable()->constrained('operations_execution')->nullOnDelete();
            $table->foreignId('inspector_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('inspected_at');
            $table->string('result')->index(); // passed, failed
            $table->decimal('quantity_checked', 12, 4)->nullable();
            $table->decimal('quantity_rejected', 12, 4)->default(0);
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quality_control');
    }
};
