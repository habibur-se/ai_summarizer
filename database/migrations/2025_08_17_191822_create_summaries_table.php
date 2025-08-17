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
        Schema::create('summaries', function (Blueprint $table) {
            $table->id();
            $table->string('source_type');              // 'text' | 'url'
            $table->longText('input');                  // original text or URL
            $table->string('input_hash')->index();      // SHA-256 of (model|length|input)
            $table->string('length')->default('short'); // 'short'|'medium'|'long'
            $table->string('model')->nullable();        // e.g. deepseek/deepseek-chat:free
            $table->unsignedInteger('tokens_in')->nullable();
            $table->unsignedInteger('tokens_out')->nullable();
            $table->longText('summary')->nullable();
            $table->string('status')->default('complete');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('summaries');
    }
};
