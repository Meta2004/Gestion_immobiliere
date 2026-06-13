<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'budget')) {
                $table->decimal('budget', 12, 2)->nullable()->after('role');
            }
            if (! Schema::hasColumn('users', 'preferences')) {
                $table->text('preferences')->nullable()->after('budget');
            }
            if (! Schema::hasColumn('users', 'referent_agent_id')) {
                $table->foreignId('referent_agent_id')->nullable()->constrained('users')->onDelete('set null')->after('preferences');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['referent_agent_id']);
            $table->dropColumn(['budget', 'preferences', 'referent_agent_id']);
        });
    }
};
