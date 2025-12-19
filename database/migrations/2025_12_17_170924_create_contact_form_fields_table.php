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
        Schema::create('contact_form_fields', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->string('name');
            $table->enum('type', ['text', 'email', 'tel', 'radio', 'file', 'textarea', 'date', 'select']);
            $table->enum('field_type', ['standard', 'custom'])->default('custom');
            $table->text('options')->nullable();
            $table->boolean('required')->default(false);
            $table->boolean('status')->default(true);
            $table->integer('order')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_form_fields');
    }
};
