<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('biens', function (Blueprint $table) {
            if (Schema::hasColumn('biens', 'adresse')) {
                $table->dropColumn('adresse');
            }
        });
    }

    public function down(): void
    {
        Schema::table('biens', function (Blueprint $table) {
            $table->string('adresse')->nullable();
        });
    }
};
