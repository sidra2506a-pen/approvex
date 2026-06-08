<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('test_records', function (Blueprint $table) {
            $table->id();
            $table->string('test_id')->unique();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('testing_type_id')->constrained()->cascadeOnDelete();
            $table->foreignId('engineer_id')->constrained('users')->cascadeOnDelete();
            $table->enum('result', ['pending','pass','fail'])->default('pending');
            $table->enum('status', ['manufactured','in_testing','passed_internal','failed','re_manufacturing','sent_to_cpri','cpri_approved'])->default('manufactured');
            $table->text('notes')->nullable();
            $table->date('test_date')->nullable();
            $table->string('rejection_reason')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('test_records'); }
};
