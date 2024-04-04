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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('password');
            $table->boolean('terms_accepted');
            $table->string('ip_address')->nullable();
            //$table->timestamp('email_verified_at')->nullable();
            $table->boolean('enabled')->default(true);
            $table->string('google2fa_secret')->nullable();
            $table->string('session_id')->nullable();
            $table->boolean('lifetime_member')->default(false);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};
