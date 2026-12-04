<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add template_id only if it doesn't exist
        if (!Schema::hasColumn('certificates', 'template_id')) {
            Schema::table('certificates', function (Blueprint $table) {
                $table->foreignId('template_id')->nullable()->after('cohort_id')->constrained()->nullOnDelete();
            });
        }

        // Only seed if no templates exist yet
        if (DB::table('certificate_templates')->count() === 0) {
            $this->seedTemplates();
        }
    }

    private function seedTemplates(): void
    {
        $templates = [
            [
                'name' => 'Royal Navy Classic',
                'course_id' => null,
                'primary_color' => '#1B4DA1',
                'secondary_color' => '#FFD600',
                'accent_color' => '#00A550',
                'bg_style' => 'classic',
                'header_text' => 'Certificate of Achievement',
                'body_text' => 'This is to certify that {student_name} has successfully completed the {course_name} program with a final score of {score} and completed {lessons} lessons, demonstrating exceptional dedication and skill.',
                'footer_text' => 'Dire Dawa University • Summer Bootcamp {completion_date}',
                'show_qr_code' => true,
                'show_seal' => true,
                'show_border' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Golden Excellence',
                'course_id' => null,
                'primary_color' => '#B8860B',
                'secondary_color' => '#FFD700',
                'accent_color' => '#8B4513',
                'bg_style' => 'elegant',
                'header_text' => 'Certificate of Excellence',
                'body_text' => 'With great pride and recognition, this certificate is presented to {student_name} for outstanding performance in {course_name}. Achieving a remarkable score of {score} and completing {lessons} lessons with distinction.',
                'footer_text' => 'Awarded by Dire Dawa University • {completion_date}',
                'show_qr_code' => true,
                'show_seal' => true,
                'show_border' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Modern Gradient',
                'course_id' => null,
                'primary_color' => '#6366F1',
                'secondary_color' => '#EC4899',
                'accent_color' => '#14B8A6',
                'bg_style' => 'modern',
                'header_text' => 'Certificate of Completion',
                'body_text' => 'This certifies that {student_name} has demonstrated mastery in {course_name}, achieving {score} overall and completing {lessons} lessons. A true innovator in the making.',
                'footer_text' => 'Dire Dawa University Bootcamp • Class of {completion_date}',
                'show_qr_code' => true,
                'show_seal' => true,
                'show_border' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Emerald Scholar',
                'course_id' => null,
                'primary_color' => '#065F46',
                'secondary_color' => '#10B981',
                'accent_color' => '#D4AF37',
                'bg_style' => 'classic',
                'header_text' => 'Scholarship Certificate',
                'body_text' => 'This document certifies that {student_name} has fulfilled all requirements of the {course_name} program, earning a final grade of {score} through the completion of {lessons} lessons.',
                'footer_text' => 'Faculty of Technology • Dire Dawa University • {completion_date}',
                'show_qr_code' => true,
                'show_seal' => true,
                'show_border' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Midnight Pro',
                'course_id' => null,
                'primary_color' => '#0F172A',
                'secondary_color' => '#38BDF8',
                'accent_color' => '#A78BFA',
                'bg_style' => 'modern',
                'header_text' => 'Professional Certificate',
                'body_text' => 'Awarded to {student_name} for successful completion of {course_name}. This professional certification confirms a final score of {score} with {lessons} lessons completed to the highest standard.',
                'footer_text' => 'Dire Dawa University • Professional Development Program • {completion_date}',
                'show_qr_code' => true,
                'show_seal' => true,
                'show_border' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Sunset Bronze',
                'course_id' => null,
                'primary_color' => '#92400E',
                'secondary_color' => '#F59E0B',
                'accent_color' => '#DC2626',
                'bg_style' => 'elegant',
                'header_text' => 'Certificate of Distinction',
                'body_text' => 'This distinguished certificate is awarded to {student_name} for exceptional achievement in {course_name}, with a commendable score of {score} and {lessons} lessons completed with excellence.',
                'footer_text' => 'Presented by Dire Dawa University • {completion_date}',
                'show_qr_code' => true,
                'show_seal' => true,
                'show_border' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Ocean Breeze',
                'course_id' => null,
                'primary_color' => '#0E7490',
                'secondary_color' => '#06B6D4',
                'accent_color' => '#F0ABFC',
                'bg_style' => 'minimal',
                'header_text' => 'Certificate of Accomplishment',
                'body_text' => 'It is with pleasure that we certify the accomplishment of {student_name} in {course_name}. With a score of {score} and {lessons} lessons completed, this achievement is truly commendable.',
                'footer_text' => 'Dire Dawa University Summer Bootcamp • {completion_date}',
                'show_qr_code' => true,
                'show_seal' => true,
                'show_border' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Royal Purple',
                'course_id' => null,
                'primary_color' => '#581C87',
                'secondary_color' => '#A855F7',
                'accent_color' => '#EAB308',
                'bg_style' => 'elegant',
                'header_text' => 'Certificate of Honor',
                'body_text' => 'This certificate of honor is bestowed upon {student_name} for remarkable dedication and achievement in {course_name}, earning a distinguished score of {score} with {lessons} lessons mastered.',
                'footer_text' => 'By Authority of Dire Dawa University • {completion_date}',
                'show_qr_code' => true,
                'show_seal' => true,
                'show_border' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Minimalist White',
                'course_id' => null,
                'primary_color' => '#1F2937',
                'secondary_color' => '#9CA3AF',
                'accent_color' => '#3B82F6',
                'bg_style' => 'minimal',
                'header_text' => 'Certificate',
                'body_text' => '{student_name} has completed {course_name} with a score of {score}. {lessons} lessons completed successfully.',
                'footer_text' => 'Dire Dawa University • {completion_date}',
                'show_qr_code' => true,
                'show_seal' => true,
                'show_border' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Tech Circuit',
                'course_id' => null,
                'primary_color' => '#1E293B',
                'secondary_color' => '#22D3EE',
                'accent_color' => '#34D399',
                'bg_style' => 'modern',
                'header_text' => 'Tech Bootcamp Certificate',
                'body_text' => 'This certifies that {student_name} has successfully completed the intensive {course_name} program. Final score: {score}. Lessons completed: {lessons}. Ready for the tech industry.',
                'footer_text' => 'Dire Dawa University Tech Bootcamp • {completion_date}',
                'show_qr_code' => true,
                'show_seal' => true,
                'show_border' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Crimson Pride',
                'course_id' => null,
                'primary_color' => '#991B1B',
                'secondary_color' => '#F87171',
                'accent_color' => '#FBBF24',
                'bg_style' => 'classic',
                'header_text' => 'Certificate of Pride',
                'body_text' => 'With immense pride, we present this certificate to {student_name} for outstanding completion of {course_name}. A final score of {score} and {lessons} lessons conquered.',
                'footer_text' => 'Dire Dawa University • Celebrating Excellence • {completion_date}',
                'show_qr_code' => true,
                'show_seal' => true,
                'show_border' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Forest Growth',
                'course_id' => null,
                'primary_color' => '#166534',
                'secondary_color' => '#4ADE80',
                'accent_color' => '#CA8A04',
                'bg_style' => 'minimal',
                'header_text' => 'Certificate of Growth',
                'body_text' => 'Like a tree that grows strong with each season, {student_name} has flourished in {course_name}. Score: {score}. Lessons: {lessons}. Your potential knows no bounds.',
                'footer_text' => 'Dire Dawa University • Nurturing Future Leaders • {completion_date}',
                'show_qr_code' => true,
                'show_seal' => true,
                'show_border' => true,
                'is_active' => true,
            ],
        ];

        foreach ($templates as $t) {
            DB::table('certificate_templates')->insert(array_merge($t, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('certificates', 'template_id')) {
            Schema::table('certificates', function (Blueprint $table) {
                $table->dropForeign(['template_id']);
                $table->dropColumn('template_id');
            });
        }
        DB::table('certificate_templates')->whereNull('course_id')->delete();
    }
};
