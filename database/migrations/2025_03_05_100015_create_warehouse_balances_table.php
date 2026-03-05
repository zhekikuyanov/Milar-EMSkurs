<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warehouse_balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warehouse_id')->constrained()->cascadeOnDelete();
            $table->foreignId('nomenclature_id')->constrained()->cascadeOnDelete();
            $table->string('batch_number')->nullable()->index();
            $table->decimal('quantity', 12, 4)->default(0);
            $table->timestamps();
            $table->unique(['warehouse_id', 'nomenclature_id', 'batch_number'], 'wh_nom_batch_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouse_balances');
    }
};
