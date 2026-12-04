<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('father_name')->nullable()->after('phone');
            $table->string('address')->nullable()->after('father_name');
            $table->date('date_of_birth')->nullable()->after('address');
            $table->text('about_me')->nullable()->after('date_of_birth');
            $table->string('student_id')->nullable()->after('about_me');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['father_name', 'address', 'date_of_birth', 'about_me', 'student_id']);
        });
    }
};
