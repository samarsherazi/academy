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
        Schema::table('snippets', function (Blueprint $table) {
            $table->json('mitre_reference')->nullable(); // Add a nullable JSON column
            $table->string('OS', 255); // Add a string column for OS
            $table->mediumText('keywords'); // Add a mediumText column for keywords
        });
    }
    
    public function down()
    {
        Schema::table('snippets', function (Blueprint $table) {
            $table->dropColumn(['mitre_reference', 'OS', 'keywords']); // Remove the columns if rolled back
        });
    }
};
