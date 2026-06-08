<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('product_code', 10)->nullable()->unique()->after('id');
        });

        Schema::table('test_records', function (Blueprint $table) {
            $table->string('tester_name')->nullable()->after('engineer_id');
            $table->text('testing_criteria')->nullable()->after('notes');
            $table->text('expected_output')->nullable()->after('testing_criteria');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('product_code');
        });
        Schema::table('test_records', function (Blueprint $table) {
            $table->dropColumn(['tester_name', 'testing_criteria', 'expected_output']);
        });
    }
};
