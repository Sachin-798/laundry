<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {

            // ✅ Category relation
            $table->unsignedBigInteger('category_id')->nullable()->after('admin_id');

            // ✅ Price of service
            $table->integer('price')->default(0)->after('description');

            // ✅ Foreign key
            $table->foreign('category_id')
                  ->references('id')
                  ->on('categories')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {

            $table->dropForeign(['category_id']);
            $table->dropColumn(['category_id','price']);

        });
    }

};
