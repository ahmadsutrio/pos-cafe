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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 50)->unique();
            $table->foreignId('table_id')->nullable()->constrained(); // Assuming 'tables' table
            $table->foreignId('cashier_id')->constrained('users'); // Assuming 'users' table for cashiers
            $table->enum('order_type', ['dine_in', 'take_away']);
            $table->enum('status', ['pending', 'processing', 'ready','completed','cancelled']);
            $table->decimal('subtotal', 12, 2);
            $table->decimal('tax', 12, 2);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('total', 12, 2);
            $table->text('notes')->nullable();
            $table->dateTime('ordered_at');
            $table->timestamps();

            $table->index('status');
            $table->index('ordered_at');
            $table->index('cashier_id');
            $table->index('table_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
