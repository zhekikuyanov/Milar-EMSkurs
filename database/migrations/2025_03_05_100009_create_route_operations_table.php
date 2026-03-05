<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('route_operations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('technology_route_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('sequence')->index();
            $table->string('name');
            $table->foreignId('equipment_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('norm_time_minutes', 10, 2)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('route_operations');
    }
};
