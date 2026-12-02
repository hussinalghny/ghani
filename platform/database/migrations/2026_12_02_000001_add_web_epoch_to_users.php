<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** رقم يزيد كل ما الحساب يطلع أو تتغير كلمة مروره: أي جلسة ويب قديمة رقمها أقل تنرفض */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('web_epoch')->default(0)->after('web_session_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('web_epoch'));
    }
};
