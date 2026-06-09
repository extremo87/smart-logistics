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
        Schema::create('notification_status_logs', function (Blueprint $table) {
            $table->id()
                ->comment('Уникальный идентификатор записи истории статуса');

            $table->foreignUuid('notification_id')
                ->constrained('notifications')
                ->cascadeOnDelete();

            $table->string('from_status')
                ->nullable()
                ->comment('Предыдущий статус уведомления');

            $table->string('to_status')
                ->comment('Новый статус уведомления');

            $table->string('reason')
                ->nullable()
                ->comment('Причина изменения статуса');

            $table->jsonb('meta')
                ->nullable()
                ->comment('Дополнительные данные изменения статуса');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_status_logs');
    }
};
