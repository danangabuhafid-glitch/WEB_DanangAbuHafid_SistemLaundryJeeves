<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Change order_end_date from date to datetime
        DB::statement('ALTER TABLE trans_order MODIFY order_end_date DATETIME NULL');
        
        Schema::table('trans_order', function (Blueprint $table) {
            $table->dateTime('finished_at')->nullable()->after('order_end_date');
        });
    }

    public function down(): void
    {
        Schema::table('trans_order', function (Blueprint $table) {
            $table->dropColumn('finished_at');
        });
        
        // Revert back to date
        DB::statement('ALTER TABLE trans_order MODIFY order_end_date DATE NULL');
    }
};
