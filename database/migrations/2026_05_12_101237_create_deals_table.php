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
        Schema::create('deals', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('amount', 15, 2)->nullable();
            $table->string('currency')->default('USD');
            $table->date('close_date')->nullable();
            $table->foreignId('pipeline_id')->nullable();
            $table->foreignId('stage_id')->nullable();
            $table->foreignId('contact_id')->nullable();
            $table->foreignId('company_id')->nullable();
            $table->foreignId('owner_id')->nullable();
            $table->integer('probability')->nullable();
            $table->string('status')->default('open');
            $table->text('lost_reason')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deals');
    }
};
