<?php

use App\Support\Bank\Bank;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Bank::install();
    }

    public function down(): void
    {
        // The questions stay: games point to them.
    }
};
