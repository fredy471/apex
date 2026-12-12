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
        Schema::table('training_sessions', function (Blueprint $table) {
            $table->decimal('price', 10, 2)->default(0);
        });

        DB::table('trainings')
            ->select(['id', 'price'])
            ->get()
            ->each(function (object $training): void {
                DB::table('training_sessions')
                    ->where('training_id', $training->id)
                    ->update(['price' => $training->price]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('training_sessions', function (Blueprint $table) {
            $table->dropColumn('price');
        });
    }
};
