<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->text('storefront_access_token')->nullable();
            $table->bigInteger('storefront_token_id')->nullable();
            $table->string('storefront_token_scope')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->dropColumn(['storefront_access_token', 'storefront_token_id', 'storefront_token_scope']);
        });
    }
};
