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
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'signed_at')) {
                $table->dropColumn('signed_at');
            }
            if (! Schema::hasColumn('transactions', 'documents')) {
                $table->json('documents')->nullable()->after('commission_agence');
            }
        });

        Schema::dropIfExists('transaction_documents');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('transaction_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            $table->string('path');
            $table->string('name')->nullable();
            $table->timestamps();
        });

        Schema::table('transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('transactions', 'signed_at')) {
                $table->timestamp('signed_at')->nullable()->after('date_transaction');
            }
            if (Schema::hasColumn('transactions', 'documents')) {
                $table->dropColumn('documents');
            }
        });
    }
};
