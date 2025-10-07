<?php

use App\Models\Category;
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
            $table->string('description', 1000)->nullable()->change();
            $table->string('short_description', 350)->nullable()->change();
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
            Category::whereNull('description')->update(['description' => '']);
            Category::whereNull('short_description')->update(['short_description' => '']);
            $table->string('description', 1000)->nullable(false)->change();
            $table->string('short_description', 350)->nullable(false)->change();
        });
    }
};
