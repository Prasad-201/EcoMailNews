<?php

use App\Models\Status;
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
        $pendingStatus = Status::where('slug', 'pending')->first();

        if(!$pendingStatus) throw new Exception("A status with slug 'pending' not found!");

        Schema::table('system_settings', function (Blueprint $table) {
            $table->foreignId('default_post_status_id')
                ->nullable()
                ->constrained('statuses')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    
        $systemSetting = SystemSetting::first();

        if($systemSetting)
        {
            $systemSetting->default_post_status_id = $pendingStatus->id;
            $systemSetting->update();
        }
        else
        {
            SystemSetting::create(['default_post_status_id' => $pendingStatus->id]);
        }

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('system_settings', function (Blueprint $table) {
            $table->dropForeign(['default_post_status_id']);
            $table->dropColumn('default_post_status_id');
        });
    }
};
