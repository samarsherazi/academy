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
        Schema::create('snippets', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->text('description');
            $table->mediumText('usage');
            $table->json('modules')->nullable();
            $table->json('external_files')->nullable();
            $table->smallInteger('improvement_metric');
            $table->mediumText('code');
            $table->json('languages');
            $table->json('tags'); // For MySQL JSON indexing, handled separately
            $table->timestamps();
            $table->fullText(['title','description']); // adding full-text search indexes
            // $table->fullText(['description']); // adding full-text search indexes
            $table->fullText(['code']);
            $table->unsignedBigInteger('stars_count')->default(0);
        });
    }    

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('snippets', function($table) {
            $table->dropFullText(['title','description']);
            $table->dropFullText(['code']);
        });

        Schema::dropIfExists('snippets');
    }
};
