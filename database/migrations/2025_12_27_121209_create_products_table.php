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
        Schema::create('products', function (Blueprint $table) {
        /*
        [Field, Type, Rules]:
        - id, Auto-increment, Primary key
        - name, String (255), Required
        - description, Text, Nullable
        - price, Decimal (10,2), Required
        - stock, Integer, Default: 0
        - created_at, Timestamp, Auto-generated
        - updated_at, Timestamp, Auto-generated
        */
            $table->id(); //id, Auto-increment, Primary key
            $table->string('name', 255); //name, String (255), Required
            $table->text('description')->nullable(); //description, Text, Nullable
            $table->decimal('price', 10, 2); //price, Decimal (10,2), Required
            $table->integer('stock')->default(0); //stock, Integer, Default: 0
            $table->timestamps(); //created_at and updated_at timestamps, Auto-generated
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
