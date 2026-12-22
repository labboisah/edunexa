<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVocationalLearningTables extends Migration
{
    public function up()
    {
        Schema::create('vocational_programmes', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->string('status')->default('Active');
            $table->timestamps();
        });

        Schema::create('vocational_programme_teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vocational_programme_id')->constrained('vocational_programmes', 'id', 'voc_prog_teacher_programme_fk')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('teachers', 'id', 'voc_prog_teacher_teacher_fk')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['vocational_programme_id', 'teacher_id'], 'voc_programme_teacher_unique');
        });

        Schema::create('vocational_skills', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->text('criteria')->nullable();
            $table->string('status')->default('Active');
            $table->timestamps();
        });

        Schema::create('vocational_programme_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vocational_programme_id')->constrained('vocational_programmes', 'id', 'voc_prog_class_programme_fk')->cascadeOnDelete();
            $table->foreignId('section_class_id')->constrained('section_classes', 'id', 'voc_prog_class_section_class_fk')->cascadeOnDelete();
            $table->unsignedInteger('sequence')->nullable();
            $table->timestamps();
            $table->unique(['vocational_programme_id', 'section_class_id'], 'voc_programme_class_unique');
        });

        Schema::create('vocational_class_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('section_class_id')->constrained('section_classes', 'id', 'voc_class_skill_section_class_fk')->cascadeOnDelete();
            $table->foreignId('vocational_skill_id')->constrained('vocational_skills', 'id', 'voc_class_skill_skill_fk')->restrictOnDelete();
            $table->foreignId('section_class_subject_id')->nullable()->constrained('section_class_subjects', 'id', 'voc_class_skill_subject_fk')->nullOnDelete();
            $table->timestamps();
            $table->unique(['section_class_id', 'vocational_skill_id'], 'voc_class_skill_unique');
        });

        Schema::create('vocational_programme_class_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vocational_programme_id')->constrained('vocational_programmes', 'id', 'voc_prog_skill_programme_fk')->cascadeOnDelete();
            $table->foreignId('section_class_id')->constrained('section_classes', 'id', 'voc_prog_skill_section_class_fk')->cascadeOnDelete();
            $table->unsignedBigInteger('vocational_class_skill_id');
            $table->foreign('vocational_class_skill_id', 'voc_program_class_skill_fk')
                ->references('id')->on('vocational_class_skills')->restrictOnDelete();
            $table->timestamps();
            $table->unique(['vocational_programme_id', 'section_class_id', 'vocational_class_skill_id'], 'voc_program_class_skill_unique');
        });

        Schema::create('section_class_student_vocational_skills', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('section_class_student_id');
            $table->foreign('section_class_student_id', 'student_voc_skill_enrolment_fk')
                ->references('id')->on('section_class_students')->cascadeOnDelete();
            $table->unsignedBigInteger('vocational_class_skill_id');
            $table->foreign('vocational_class_skill_id', 'student_voc_skill_assignment_fk')
                ->references('id')->on('vocational_class_skills')->restrictOnDelete();
            $table->foreignId('registered_by')->nullable()->constrained('users', 'id', 'voc_student_skill_registered_by_fk')->nullOnDelete();
            $table->timestamps();
            $table->unique('section_class_student_id', 'one_vocational_choice_per_class_enrolment');
        });

        Schema::create('vocational_enrolments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students', 'id', 'voc_enrolment_student_fk')->cascadeOnDelete();
            $table->foreignId('vocational_programme_id')->constrained('vocational_programmes', 'id', 'voc_enrolment_programme_fk')->restrictOnDelete();
            $table->foreignId('section_class_id')->constrained('section_classes', 'id', 'voc_enrolment_section_class_fk')->restrictOnDelete();
            $table->foreignId('academic_session_id')->nullable()->constrained('academic_sessions', 'id', 'voc_enrolment_session_fk')->nullOnDelete();
            $table->foreignId('placed_by')->nullable()->constrained('users', 'id', 'voc_enrolment_placed_by_fk')->nullOnDelete();
            $table->string('placement_basis')->nullable();
            $table->text('placement_notes')->nullable();
            $table->string('status')->default('Active');
            $table->timestamps();
            $table->index(['student_id', 'vocational_programme_id', 'status'], 'voc_enrolment_lookup');
        });

        Schema::create('vocational_skill_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vocational_skill_id')->constrained('vocational_skills', 'id', 'voc_assessment_skill_fk')->restrictOnDelete();
            $table->foreignId('section_class_student_id')->nullable()->constrained('section_class_students', 'id', 'voc_assessment_enrolment_fk')->cascadeOnDelete();
            $table->foreignId('vocational_enrolment_id')->nullable()->constrained('vocational_enrolments', 'id', 'voc_assessment_programme_enrolment_fk')->cascadeOnDelete();
            $table->foreignId('assessed_by')->constrained('users', 'id', 'voc_assessment_assessed_by_fk')->restrictOnDelete();
            $table->date('assessed_at');
            $table->string('outcome', 50);
            $table->text('rubric')->nullable();
            $table->text('observation')->nullable();
            $table->string('evidence_path')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['vocational_skill_id', 'assessed_at'], 'voc_assessment_skill_date');
        });
    }

    public function down()
    {
        Schema::dropIfExists('vocational_skill_assessments');
        Schema::dropIfExists('vocational_enrolments');
        Schema::dropIfExists('section_class_student_vocational_skills');
        Schema::dropIfExists('vocational_programme_class_skills');
        Schema::dropIfExists('vocational_class_skills');
        Schema::dropIfExists('vocational_programme_teachers');
        Schema::dropIfExists('vocational_programme_classes');
        Schema::dropIfExists('vocational_skills');
        Schema::dropIfExists('vocational_programmes');
    }
}
