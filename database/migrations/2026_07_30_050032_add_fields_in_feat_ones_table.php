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
        Schema::table('feat_one', function (Blueprint $table) {
            $table->string('field3')->nullable();
            $table->string('field4')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('feat_one', function (Blueprint $table) {
            $table->dropColumn(['field3', 'field4']);
        });
    }
};
