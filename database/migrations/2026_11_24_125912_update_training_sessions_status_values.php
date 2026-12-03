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
        DB::table('training_sessions')
            ->where('status', 'planifie')
            ->update(['status' => 'a_venir']);

        DB::table('training_sessions')
            ->where('status', 'ouverte')
            ->update(['status' => 'en_cours']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('training_sessions')
            ->where('status', 'a_venir')
            ->update(['status' => 'planifie']);

        DB::table('training_sessions')
            ->where('status', 'en_cours')
            ->update(['status' => 'ouverte']);
    }
};
