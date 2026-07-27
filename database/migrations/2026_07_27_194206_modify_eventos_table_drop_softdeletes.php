<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ModifyEventosTableDropSoftdeletes extends Migration
{
    public function up()
    {
        Schema::table('eventos', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });
    }

    public function down()
    {
        Schema::table('eventos', function (Blueprint $table) {
            $table->softDeletes();
        });
    }
}