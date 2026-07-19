<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * This project's own customer identity table — deliberately named and
     * kept apart from FloraNepal's `users` table (the seller/admin app's own
     * accounts), which lives in the same shared database. Never merge these.
     */
    public function up(): void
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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quote_customers');
    }
};
