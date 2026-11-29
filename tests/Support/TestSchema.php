<?php

namespace Tests\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Test-only schema for the in-memory SQLite database.
 *
 * This app owns NO migrations: the seller app (floranepal) owns every table in
 * the shared database. This helper hand-mirrors the tables the buyer app
 * touches so feature tests can run without MySQL.
 *
 * - quote_* tables must match the seller's migrations exactly; SchemaDriftTest
 *   fails when they diverge.
 * - nurseries / plants are minimal stand-ins (only the columns this app reads).
 */
class TestSchema
{
    public const QUOTE_TABLES = [
        'quote_customers',
        'quote_carts',
        'quote_cart_items',
        'quote_inquiries',
        'quote_inquiry_items',
    ];

    public static function create(): void
    {
        self::createUpstreamStandIns();
        self::createQuoteTables();
    }

    public static function createQuoteTables(): void
    {
        Schema::create('quote_customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('google_id')->nullable()->unique();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->timestamp('profile_completed_at')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('quote_carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('quote_customers')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('quote_cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_cart_id')->constrained('quote_carts')->cascadeOnDelete();
            $table->unsignedBigInteger('plant_id');
            $table->unsignedInteger('quantity');
            $table->timestamps();
            $table->unique(['quote_cart_id', 'plant_id']);
        });

        Schema::create('quote_inquiries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('quote_customers')->cascadeOnDelete();
            $table->unsignedBigInteger('nursery_id');
            $table->string('status')->default('pending');
            $table->timestamp('cancel_requested_at')->nullable();
            $table->timestamp('contacted_at')->nullable();
            $table->timestamp('canceled_at')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('customer_address')->nullable();
            $table->timestamps();
            $table->index(['nursery_id', 'status', 'created_at']);
        });

        Schema::create('quote_inquiry_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_inquiry_id')->constrained('quote_inquiries')->cascadeOnDelete();
            $table->unsignedBigInteger('plant_id');
            $table->string('plant_name');
            $table->unsignedInteger('quantity');
            $table->decimal('price_at_send', 10, 2);
            $table->timestamps();
        });
    }

    private static function createUpstreamStandIns(): void
    {
        Schema::create('nurseries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('plants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nursery_id');
            $table->string('name');
            $table->string('category')->nullable();
            $table->decimal('selling_price', 10, 2)->nullable();
            $table->decimal('offer_price', 10, 2)->nullable();
            $table->timestamps();
        });
    }
}
