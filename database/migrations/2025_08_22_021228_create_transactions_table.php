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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['masuk', 'keluar']);
            $table->integer('quantity');
            $table->decimal('price', 15, 2)->nullable();
            $table->text('description')->nullable();
            $table->string('reference')->nullable(); // No invoice/PO
            $table->timestamps();
            
            $table->index(['barang_id', 'type']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
