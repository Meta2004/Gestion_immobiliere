<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('biens', function (Blueprint $table) {
            if (! Schema::hasColumn('biens', 'surface')) {
                $table->decimal('surface', 10, 2)->nullable()->after('prix');
            }
            if (! Schema::hasColumn('biens', 'adresse')) {
                $table->string('adresse')->nullable()->after('surface');
            }
            if (! Schema::hasColumn('biens', 'quartier')) {
                $table->string('quartier')->nullable()->after('adresse');
            }
            if (! Schema::hasColumn('biens', 'transaction_type')) {
                $table->string('transaction_type')->nullable()->after('type');
            }
            if (! Schema::hasColumn('biens', 'gps_lat')) {
                $table->decimal('gps_lat', 10, 7)->nullable()->after('quartier');
            }
            if (! Schema::hasColumn('biens', 'gps_lng')) {
                $table->decimal('gps_lng', 10, 7)->nullable()->after('gps_lat');
            }
        });
    }

    public function down(): void
    {
        Schema::table('biens', function (Blueprint $table) {
            $table->dropColumn(['surface', 'adresse', 'quartier', 'transaction_type', 'gps_lat', 'gps_lng']);
        });
    }
};
