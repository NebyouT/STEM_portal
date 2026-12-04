<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Certificate templates — admin can design custom certificate layouts
        Schema::create('certificate_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g. "Web Development Certificate", "Python Bootcamp Certificate"
            $table->string('course_id')->nullable(); // Optional: link to specific course

            // Template design fields
            $table->string('primary_color')->default('#1B4DA1');
            $table->string('secondary_color')->default('#FFD600');
            $table->string('accent_color')->default('#00A550');
            $table->string('bg_style')->default('classic'); // classic, modern, minimal, elegant
            $table->text('header_text')->nullable(); // e.g. "Certificate of Completion"
            $table->text('body_text')->nullable(); // e.g. "This certifies that {student_name} has successfully completed..."
            $table->text('footer_text')->nullable(); // e.g. "Director of Studies"
            $table->boolean('show_qr_code')->default(true);
            $table->boolean('show_seal')->default(true);
            $table->boolean('show_border')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Add template_id to certificates table
        Schema::table('certificates', function (Blueprint $table) {
            $table->foreignId('template_id')->nullable()->after('cohort_id')->constrained('certificate_templates')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('certificates', function ($table) {
            $table->dropForeign(['template_id']);
            $table->dropColumn('template_id');
        });
        Schema::dropIfExists('certificate_templates');
    }
};
