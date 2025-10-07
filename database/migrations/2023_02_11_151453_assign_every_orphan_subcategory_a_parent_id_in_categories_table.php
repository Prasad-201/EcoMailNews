<?php

use App\Models\Category;
use App\Models\SystemSetting;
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
        $settings = SystemSetting::select('default_category')->first();

        if(!$settings) throw new Exception("System Settings Cannot be Found!");

        if(!$settings->default_category) throw new Exception("Default Category isn't set!");

        $categories = Category::all();

        $existingCategoryIds = array();

        foreach($categories as $category)
        {
            $existingCategoryIds[] = $category->id;
        }

        foreach($categories as $category)
        {
            if(!$category->is_root) {
                if(!in_array($category->parent_id, $existingCategoryIds)) {
                    $category->parent_id = $settings->default_category;
                    $category->update();
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('categories', function (Blueprint $table) {
            //
        });
    }
};
