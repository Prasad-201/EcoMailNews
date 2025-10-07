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
        Schema::table('categories', function (Blueprint $table) {
            $table->string('avatar', 1000)->nullable();
            $table->string('slug', 150)->nullable()->unique();
            $table->string('description', 1000);
            $table->string('short_description', 350);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('avatar');
            $table->dropColumn('slug');
            $table->dropColumn('description');
            $table->dropColumn('short_description');
        });
    }
};
