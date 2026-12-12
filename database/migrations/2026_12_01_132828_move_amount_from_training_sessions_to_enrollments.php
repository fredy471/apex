<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('enrollments', function (Blueprint $table): void {
            $table->decimal('amount', 10, 2)->nullable();
        });

        DB::table('training_sessions')
            ->select(['id', 'price'])
            ->get()
            ->each(function (object $session): void {
                DB::table('enrollments')
                    ->where('training_session_id', $session->id)
                    ->update(['amount' => $session->price]);
            });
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
