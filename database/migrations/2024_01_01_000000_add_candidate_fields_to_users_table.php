<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // role: candidate or admin
            $table->enum('role', ['candidate', 'admin'])->default('candidate')->after('email');

            // Candidate profile fields
            $table->integer('age')->nullable()->after('role');
            $table->string('job_title')->nullable()->after('age');
            $table->text('profile_description')->nullable()->after('job_title');
            $table->string('phone_number')->nullable()->after('profile_description');
            $table->text('skills')->nullable()->after('phone_number'); // comma separated
            $table->string('profile_image')->nullable()->after('skills');
            $table->string('resume')->nullable()->after('profile_image'); // CV file path
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role', 'age', 'job_title', 'profile_description',
                'phone_number', 'skills', 'profile_image', 'resume',
            ]);
        });
    }
};
