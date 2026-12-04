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
        Schema::table('teacher_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('teacher_profiles', 'avatar_path')) {
                $table->string('avatar_path')->nullable()->after('quartier');
            }
            if (!Schema::hasColumn('teacher_profiles', 'id_card_path')) {
                $table->string('id_card_path')->nullable()->after('avatar_path');
            }
            if (!Schema::hasColumn('teacher_profiles', 'diploma_path')) {
                $table->string('diploma_path')->nullable()->after('id_card_path');
            }
            if (!Schema::hasColumn('teacher_profiles', 'cv_path')) {
                $table->string('cv_path')->nullable()->after('diploma_path');
            }
            if (!Schema::hasColumn('teacher_profiles', 'submitted_at')) {
                $table->timestamp('submitted_at')->nullable()->after('cv_path');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teacher_profiles', function (Blueprint $table) {
            $columnsToDrop = [];
            if (Schema::hasColumn('teacher_profiles', 'avatar_path')) {
                $columnsToDrop[] = 'avatar_path';
            }
            if (Schema::hasColumn('teacher_profiles', 'id_card_path')) {
                $columnsToDrop[] = 'id_card_path';
            }
            if (Schema::hasColumn('teacher_profiles', 'diploma_path')) {
                $columnsToDrop[] = 'diploma_path';
            }
            if (Schema::hasColumn('teacher_profiles', 'submitted_at')) {
                $columnsToDrop[] = 'submitted_at';
            }
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
