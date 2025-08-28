<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('tasks')->insert([
            [
                'title' => 'Завершить отчет',
                'description' => 'Подготовить квартальный отчет по продажам.',
                'status' => 'in-progress',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Провести встречу с клиентом',
                'description' => 'Обсудить детали нового проекта.',
                'status' => 'completed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Запланировать отпуск',
                'description' => 'Выбрать даты и забронировать билеты.',
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
