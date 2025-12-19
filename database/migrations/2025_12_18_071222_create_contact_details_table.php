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
        Schema::create('contact_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('field_id');
            $table->text('value')->nullable();
            $table->unsignedBigInteger('contact_id')->default(0);
            $table->json('merged_contact_ids')->default(json_encode([]));
            $table->timestamps();

            $table->foreign('field_id')->references('id')->on('contact_form_fields')->onDelete('cascade');
            $table->index(['contact_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_details');
    }
};
