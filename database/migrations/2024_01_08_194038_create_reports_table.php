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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('snippet_id');
            $table->unsignedBigInteger('user_id');
            $table->text('reason');
            $table->mediumText('comments');
            $table->boolean('solved')->default(false);
            $table->timestamps();
    
            // Define foreign key constraint for snippet_id
            $table->foreign('snippet_id')
                ->references('id')
                ->on('snippets')
                ->onDelete('cascade'); // Adjust onDelete based on your requirements
    
            // Define foreign key constraint for user_id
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
        Schema::dropIfExists('reports');
    }
};
