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
        $columns = array_values(array_filter(
            ['provider_token', 'provider_refresh_token'],
            fn (string $column) => Schema::hasColumn('connected_accounts', $column)
        ));

        if ($columns !== []) {
            Schema::table('connected_accounts', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('connected_accounts', function (Blueprint $table) {
            if (! Schema::hasColumn('connected_accounts', 'provider_token')) {
                $table->text('provider_token')->nullable();
            }

            if (! Schema::hasColumn('connected_accounts', 'provider_refresh_token')) {
                $table->text('provider_refresh_token')->nullable();
            }
        });
    }
};
