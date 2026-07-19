<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Pre-auth carts were keyed by an anonymous cookie token with no user
        // to attach them to, so they can't survive the switch to a required
        // user_id — clear them rather than leave orphaned rows behind.
        DB::table('quote_cart_items')->delete();
        DB::table('quote_carts')->delete();

        Schema::table('quote_carts', function (Blueprint $table) {
            $table->dropUnique(['token']);
            $table->dropColumn('token');
            $table->foreignId('user_id')->after('id')->constrained('quote_customers')->cascadeOnDelete()->unique();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quote_carts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->uuid('token')->unique()->after('id');
        });
    }
};
