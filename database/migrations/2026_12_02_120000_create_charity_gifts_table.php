<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('charity_gifts', function (Blueprint $table) {
            $table->id();
            $table->string('gift_label');
            $table->string('kind');
            $table->date('given_on')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('recipient');
            $table->boolean('handed')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('charity_gifts');
    }
};
