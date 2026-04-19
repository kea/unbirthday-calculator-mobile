<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('people', function (Blueprint $table) {
            $table->string('color')->default('tea')->after('emoji');
        });

        $colors = ['tea', 'mint', 'sun', 'plum', 'sky', 'earth'];
        $ids = DB::table('people')->orderBy('sort_order')->orderBy('id')->pluck('id');
        foreach ($ids as $index => $id) {
            DB::table('people')->where('id', $id)->update(['color' => $colors[$index % count($colors)]]);
        }
    }

    public function down(): void
    {
        Schema::table('people', function (Blueprint $table) {
            $table->dropColumn('color');
        });
    }
};
