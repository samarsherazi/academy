<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->datetime('starts_at')->nullable();
            $table->datetime('subscription_expiry_date')->nullable();
            $table->boolean('auto_renew')->default(true);
            $table->string('subscription_id')->nullable();
            $table->string('customer_id')->nullable();
            $table->string('business_id')->nullable();
            $table->string('address_id')->nullable();
            $table->boolean('manual_invoice')->default(false);
            $table->boolean('is_refunded')->default(false);
            $table->timestamps();
        
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('subscriptions');
    }
};
