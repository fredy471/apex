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
        DB::statement("
        UPDATE enrollments
        INNER JOIN training_sessions
            ON enrollments.training_session_id = training_sessions.id
        INNER JOIN trainings
            ON training_sessions.training_id = trainings.id
        SET enrollments.amount = trainings.price
    ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropColumn('amount');
        });
    }
};
