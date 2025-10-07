<?php

use App\Models\Post;
use App\Models\Status;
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
        $approvedStatus = Status::where('slug', 'approved')->first();

        if(!$approvedStatus) throw new Exception("A status with slug 'approved' not found!");

        Schema::table('posts', function (Blueprint $table) {
            $table->foreignId('status_id')
                ->nullable()
                ->constrained('statuses')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });

        Post::query()->update(['status_id' => $approvedStatus->id]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropForeign(['status_id']);
            $table->dropColumn('status_id');
        });
    }
};
