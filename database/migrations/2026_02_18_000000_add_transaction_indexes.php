<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // The category index renders a balance per row, which aggregates
            // that category's transactions. Only (company_id, type) is indexed
            // today, so those lookups fall back to a scan.
            $table->index(['company_id', 'category_id']);

            // The transaction list is sorted by paid_at and the reports filter
            // on a date range.
            $table->index(['company_id', 'paid_at']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'category_id']);
            $table->dropIndex(['company_id', 'paid_at']);
        });
    }
};
