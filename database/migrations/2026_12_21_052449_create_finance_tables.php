<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->date('date')->index();
            $table->string('category', 60);
            $table->string('description');
            $table->unsignedInteger('amount');
            $table->string('payment_method', 20)->default('tunai');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('finance_entries', function (Blueprint $table) {
            $table->id();
            $table->date('date')->index();
            $table->string('type', 20)->index();
            $table->string('source', 20)->index();
            $table->unsignedBigInteger('source_id')->nullable();
            $table->string('reference', 40)->nullable();
            $table->string('description');
            $table->string('payment_method', 20)->nullable();
            $table->unsignedInteger('amount');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['source', 'source_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finance_entries');
        Schema::dropIfExists('expenses');
    }
};
