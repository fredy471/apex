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
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE evaluation_results ALTER COLUMN note TYPE DECIMAL(5, 2) USING note::DECIMAL(5, 2)');

            return;
        }

        Schema::table('evaluation_results', function (Blueprint $table) {
            $table->decimal('note', 5, 2)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE evaluation_results ALTER COLUMN note TYPE VARCHAR USING note::VARCHAR');

            return;
        }

        Schema::table('evaluation_results', fn(Blueprint $table) => $table->string('note')->change());
    }
};
