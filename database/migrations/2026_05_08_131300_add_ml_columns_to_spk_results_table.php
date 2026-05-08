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
        Schema::table('spk_results', function (Blueprint $table) {
            $table->double('proba_ml')->nullable()->after('rank_pakar');
            $table->integer('label_ml')->nullable()->after('proba_ml');
            $table->double('skor_hybrid')->nullable()->after('label_ml');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('spk_results', function (Blueprint $table) {
            $table->dropColumn(['proba_ml', 'label_ml', 'skor_hybrid']);
        });
    }
};
