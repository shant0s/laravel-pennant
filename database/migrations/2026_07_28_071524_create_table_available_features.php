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
        Schema::create('available_features', function (Blueprint $table) {
            $table->id();
            $table->string('feature_name');
            $table->json('company_ids');
            $table->json('organization_ids');
            $table->json('user_ids');
            $table->tinyInteger('is_active')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('available_features');
    }
};
