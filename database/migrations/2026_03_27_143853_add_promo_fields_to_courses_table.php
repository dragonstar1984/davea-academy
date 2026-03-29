<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->integer('promo_percent')->nullable()->after('price');
            $table->integer('promo_limit')->nullable()->after('promo_percent');
            $table->integer('promo_used')->default(0)->after('promo_limit');
            $table->date('promo_expires_at')->nullable()->after('promo_used');
        });
    }

    // Lăsăm down() gol ca să evităm erorile de rollback
    public function down()
    {
        //
    }
};