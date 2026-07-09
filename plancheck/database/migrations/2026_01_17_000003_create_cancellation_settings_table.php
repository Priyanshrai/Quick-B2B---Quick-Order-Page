<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('cancellation_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained('shops')->onDelete('cascade');
            $table->boolean('enabled')->default(true);
            $table->boolean('auto_refund')->default(false);
            $table->integer('eligible_hours')->default(24);
            $table->json('texts')->nullable(); // title, description, button, form_title, form_description, form_button, form_success_message
            $table->json('design')->nullable(); // color, style, etc
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cancellation_settings');
    }
};
