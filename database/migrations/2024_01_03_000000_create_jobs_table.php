<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->text('required_skills'); // comma separated
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('location');
            $table->enum('work_type', ['Remote', 'On-site', 'Hybrid'])->default('On-site');
            $table->decimal('salary', 10, 2)->nullable();
            $table->date('application_deadline');
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
