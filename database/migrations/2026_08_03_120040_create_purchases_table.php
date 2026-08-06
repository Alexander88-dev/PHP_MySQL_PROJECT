<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id(); // Идентификатор покупки
            
            $table->string('name'); // Название товара
            
            $table->string('category'); // Категория товара
            
            $table->integer('quantity')->unsigned(); // Количество (исправлено)
            
            $table->enum('status', ['planned', 'purchased']); // Статус покупки (исправлено)
            
            $table->text('notes')->nullable(); // Примечание
            
            $table->timestamp('created_at'); // Дата создания
            
            $table->timestamp('updated_at'); // Дата изменения
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};