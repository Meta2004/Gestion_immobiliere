<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('transactions', 'commission_agence')) {
                $table->decimal('commission_agence', 12, 2)->default(0)->after('montant');
            }
            if (! Schema::hasColumn('transactions', 'signed_at')) {
                $table->timestamp('signed_at')->nullable()->after('date_transaction');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['commission_agence', 'signed_at']);
        });
    }
};
