<?php

use Illuminate\Contracts\Queue\QueueableEntity;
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
        Schema::create('purchases', function (Blueprint $table) {

            $table->id();//Идентификатор покупки
            
            $table->string('name');//Название товара
            
            $table->string('category');//Категория товара
            
            $table->unsigned('quantity')->integer();//Количество
            
            $table->string('status')->enum('planned', 'purchased');//Статус покупки
            
            $table->text('notes')->nullable();//Примечание
            
            $table->timestamp('created_at');//Дата создания
            
            $table->timestamp('updated_at');//Дата изменения
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
