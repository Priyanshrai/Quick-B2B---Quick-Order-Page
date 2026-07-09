<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('order_cancellations', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->index();
            $table->string('order_name')->nullable();
            $table->timestamp('date')->nullable();
            $table->string('customer_email')->nullable();
            $table->json('products')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->string('refund_status')->nullable();
            $table->string('order_status')->nullable();
            $table->string('reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_cancellations');
    }
};
