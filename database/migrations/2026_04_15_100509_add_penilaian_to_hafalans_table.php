<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('hafalans', function (Blueprint $table) {
        $table->integer('ayat_dari')->nullable();
        $table->integer('ayat_sampai')->nullable();

        $table->integer('naghom')->nullable();
        $table->integer('adab')->nullable();
        $table->integer('kelancaran')->nullable();
        $table->integer('tajwid')->nullable();
        $table->integer('makhroj')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hafalans', function (Blueprint $table) {
            //
        });
    }
};
