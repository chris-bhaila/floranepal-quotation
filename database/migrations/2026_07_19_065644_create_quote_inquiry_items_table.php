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
        Schema::create('quote_inquiry_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_inquiry_id')->constrained('quote_inquiries')->cascadeOnDelete();
            // No FK constraint to `plants` — that table belongs to the separate
            // FloraNepal app and this migration must never touch its schema.
            $table->unsignedBigInteger('plant_id');
            $table->unsignedInteger('quantity');
            // Snapshot of the plant's effective price at the moment the inquiry
            // was sent, since nursery prices can change after the fact and the
            // seller should see what was quoted, not today's live price.
            $table->decimal('price_at_send', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quote_inquiry_items');
    }
};
