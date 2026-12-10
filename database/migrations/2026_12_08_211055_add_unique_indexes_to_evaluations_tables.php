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
        Schema::table('evaluation_results', function (Blueprint $table) {
            $table->unique(['evaluation_id', 'student_id'], 'evaluation_results_unique_student');
        });

        Schema::table('evaluations', function (Blueprint $table) {
            $table->unique(['training_session_id', 'title'], 'evaluations_unique_title');
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('evaluation_results', fn(Blueprint $table) => $table->dropUnique('evaluation_results_unique_student'));
        Schema::table('evaluations', fn(Blueprint $table) => $table->dropUnique('evaluations_unique_title'));
    }
};
