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
        Schema::create('recipients', function (Blueprint $table) {
            $table->uuid('id')->primary()->comment('Уникальный идентификатор получателя');

            $table->string('external_id')->unique()->comment('Внешний идентификатор получателя в исходной системе');

            $table->string('email')->nullable()->comment('Email адрес получателя');
            $table->string('phone')->nullable()->comment('Номер телефона получателя');
            $table->string('name')->nullable()->comment('Имя получателя');

            $table->timestamps();

            $table->index('email');
            $table->index('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipients');
    }
};
