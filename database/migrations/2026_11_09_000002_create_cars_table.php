<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('brand', 80)->index();
            $table->string('model', 80);
            $table->unsignedSmallInteger('year');
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->text('description');
            $table->decimal('price_per_day', 8, 2)->index();
            $table->string('transmission', 20)->default('manual');
            $table->string('fuel_type', 20)->default('petrol');
            $table->unsignedTinyInteger('seats')->default(5);
            $table->unsignedTinyInteger('doors')->default(4);
            $table->string('registration_number', 30)->unique();
            $table->string('status', 20)->default('available')->index();
            $table->string('main_image')->nullable();
            $table->timestamps();

            $table->index(['status', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
