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
        Schema::create('notification_batches', function (Blueprint $table) {
            $table->uuid('id')->primary()->comment('Идентификатор рассылки');

            $table->string('idempotency_key')->nullable()->unique()->comment('Ключ дедубликации запроса');

            $table->string('channel')->comment('Канал доставки sms/email');
            $table->string('priority')->comment('Приоритет обработки уведомлений');

            $table->string('subject')->nullable()->comment('Тема сообщения');
            $table->text('message')->comment('Текст сообщения');

            $table->string('status')->comment('Текущий статус рассылки');

            $table->unsignedInteger('total_count')->default(0)->comment('Всего сообщений');
            $table->unsignedInteger('queued_count')->default(0)->comment('Количество сообщений в очереди');;
            $table->unsignedInteger('sent_count')->default(0)->comment('Отправлено сообщений');
            $table->unsignedInteger('delivered_count')->default(0)->comment('Доставлено сообщений');
            $table->unsignedInteger('dropped_count')->default(0)->comment('Недоставлено сообщений');

            $table->timestamps();

            $table->index('status');
            $table->index('priority');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_batches');
    }
};
