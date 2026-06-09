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
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')
                ->primary()
                ->comment('Уникальный идентификатор уведомления');

            $table->foreignUuid('batch_id')
                ->nullable()
                ->constrained('notification_batches')
                ->nullOnDelete();

            $table->foreignUuid('recipient_id')
                ->constrained('recipients')
                ->cascadeOnDelete();

            $table->string('idempotency_key')
                ->nullable()
                ->comment('Ключ дедубликации уведомления');

            $table->string('channel')
                ->comment('Канал доставки: sms или email');

            $table->string('priority')
                ->comment('Приоритет уведомления');

            $table->string('subject')
                ->nullable()
                ->comment('Тема сообщения');

            $table->text('message')
                ->comment('Текст уведомления');

            $table->jsonb('payload')
                ->nullable()
                ->comment('Дополнительные данные уведомления');

            $table->string('status')
                ->comment('Текущий статус уведомления');

            $table->unsignedSmallInteger('attempts')
                ->default(0)
                ->comment('Количество попыток отправки');

            $table->timestamp('available_at')
                ->nullable()
                ->comment('Время следующей попытки отправки');

            $table->timestamp('sent_at')
                ->nullable()
                ->comment('Время передачи уведомления провайдеру');

            $table->timestamp('delivered_at')
                ->nullable()
                ->comment('Время подтверждения доставки');

            $table->timestamp('dropped_at')
                ->nullable()
                ->comment('Время окончательного отклонения уведомления');

            $table->text('last_error')
                ->nullable()
                ->comment('Последняя ошибка отправки');

            $table->string('provider')
                ->nullable()
                ->comment('Провайдер доставки');

            $table->string('provider_message_id')
                ->nullable()
                ->comment('Идентификатор сообщения у провайдера');

            $table->timestamps();

            $table->index('batch_id');
            $table->index('recipient_id');
            $table->index('status');
            $table->index('priority');
            $table->index('created_at');
            $table->index(['recipient_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
