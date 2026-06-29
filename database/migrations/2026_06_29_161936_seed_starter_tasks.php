<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        DB::table('tasks')->insert([
            ['title' => 'Welcome to Daily Tasks 👋', 'notes' => 'Tap the circle to complete, swipe a row to delete.', 'priority' => 'high', 'due_date' => today()->toDateString(), 'completed_at' => null, 'position' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Plan the week ahead', 'notes' => null, 'priority' => 'medium', 'due_date' => today()->addDay()->toDateString(), 'completed_at' => null, 'position' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Buy groceries', 'notes' => 'Milk, eggs, coffee', 'priority' => 'low', 'due_date' => null, 'completed_at' => null, 'position' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Reply to project emails', 'notes' => null, 'priority' => 'medium', 'due_date' => today()->toDateString(), 'completed_at' => $now, 'position' => 3, 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('daily_tasks')->insert([
            ['title' => 'Drink water', 'icon' => 'water_drop', 'color' => 'sky', 'scheduled_time' => '08:00', 'streak' => 4, 'last_completed_on' => today()->subDay()->toDateString(), 'position' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Morning workout', 'icon' => 'fitness_center', 'color' => 'rose', 'scheduled_time' => '07:00', 'streak' => 2, 'last_completed_on' => today()->subDay()->toDateString(), 'position' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Read 20 minutes', 'icon' => 'menu_book', 'color' => 'amber', 'scheduled_time' => null, 'streak' => 7, 'last_completed_on' => today()->toDateString(), 'position' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Meditate', 'icon' => 'self_improvement', 'color' => 'emerald', 'scheduled_time' => '21:00', 'streak' => 0, 'last_completed_on' => null, 'position' => 3, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        DB::table('tasks')->truncate();
        DB::table('daily_tasks')->truncate();
    }
};
