<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Active les extensions natives PostgreSQL 'cube' et 'earthdistance'
     * pour l'indexation et les calculs géospatiaux ultra-performants.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE EXTENSION IF NOT EXISTS cube;');
            DB::statement('CREATE EXTENSION IF NOT EXISTS earthdistance;');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP EXTENSION IF EXISTS earthdistance;');
            DB::statement('DROP EXTENSION IF EXISTS cube;');
        }
    }
};
