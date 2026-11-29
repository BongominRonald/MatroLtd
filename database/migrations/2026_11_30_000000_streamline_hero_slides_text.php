<?php

use Database\Seeders\HeroSlideSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        (new HeroSlideSeeder)->run();
    }

    public function down(): void
    {
    }
};
