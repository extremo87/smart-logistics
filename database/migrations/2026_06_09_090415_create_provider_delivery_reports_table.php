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
        Schema::create('provider_delivery_reports', function (Blueprint $table) {
            $table->id()
                ->comment('Уникальный идентификатор отчёта о доставке');

            $table->foreignUuid('notification_id')
                ->constrained('notifications')
                ->cascadeOnDelete();

            $table->string('provider')
                ->comment('Провайдер доставки');

            $table->string('provider_message_id')
                ->nullable()
                ->comment('Идентификатор сообщения у провайдера');

            $table->string('status')
                ->comment('Статус доставки, полученный от провайдера');

            $table->jsonb('payload')
                ->nullable()
                ->comment('Исходные данные отчёта от провайдера');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('provider_delivery_reports');
    }
};
