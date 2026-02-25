<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Category;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('icon')->default('📦');
            $table->string('color')->default('#94a3b8'); // hex color for badge
            $table->timestamps();
        });

        // Seed default categories
        $defaults = [
            ['name' => 'Food',          'icon' => '🍔', 'color' => '#fb923c'],
            ['name' => 'Transport',     'icon' => '🚗', 'color' => '#60a5fa'],
            ['name' => 'Shopping',      'icon' => '🛍️', 'color' => '#f472b6'],
            ['name' => 'Entertainment', 'icon' => '🎮', 'color' => '#c084fc'],
            ['name' => 'Health',        'icon' => '💊', 'color' => '#4ade80'],
            ['name' => 'Education',     'icon' => '📚', 'color' => '#facc15'],
            ['name' => 'Bills',         'icon' => '📄', 'color' => '#f87171'],
            ['name' => 'Other',         'icon' => '📦', 'color' => '#94a3b8'],
        ];

        foreach ($defaults as $cat) {
            \Illuminate\Support\Facades\DB::table('categories')->insert(array_merge($cat, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
