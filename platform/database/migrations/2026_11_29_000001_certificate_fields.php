<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** حقول الشهادة الجديدة: الاسم بالإنكليزي، عنوان الكورس بالإنكليزي، وعدد الساعات */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name_en', 80)->nullable()->after('name');
        });
        Schema::table('courses', function (Blueprint $table) {
            $table->string('title_en', 150)->nullable()->after('title');
            $table->unsignedSmallInteger('cert_hours')->nullable()->after('duration_label');
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('name_en'));
        Schema::table('courses', fn (Blueprint $t) => $t->dropColumn(['title_en', 'cert_hours']));
    }
};
