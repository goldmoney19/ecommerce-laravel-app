<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop old columns
            $table->dropColumn([
                'fullname',
                'home_address',
                'tel',
                
                'total_price',
               
            ]);

            // Add new columns
            $table->string('ref')->after('user_id');
            $table->decimal('grand_total', 10, 2)->after('ref');
            $table->string('status')->default('pending')->after('grand_total');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop new columns
            $table->dropColumn(['ref', 'grand_total', 'status']);

            // Re-add old columns
            $table->string('fullname');
            $table->string('home_address');
            $table->string('tel');
           
            $table->decimal('total_price', 10, 2);
        });
    }
};
