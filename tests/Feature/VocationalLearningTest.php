<?php

namespace Tests\Feature;

use App\Models\SectionClass;
use App\Models\SectionClassStudent;
use App\Models\SectionClassStudentVocationalSkill;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use App\Models\VocationalClassSkill;
use App\Models\VocationalEnrolment;
use App\Models\VocationalProgramme;
use App\Models\VocationalProgrammeClassSkill;
use App\Models\VocationalSkill;
use App\Models\VocationalSkillAssessment;
use App\Http\Middleware\EnsureEduNexaLicense;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use KernelBridge\LicensingClient\Http\Middleware\LicenseMiddleware;
use Tests\TestCase;

class VocationalLearningTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'vocational_test', 'database.connections.vocational_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '', 'foreign_key_constraints' => true,
        ]]);
        config(['kernelbridge-licensing.deployment.mode' => 'standalone']);
        $this->withoutMiddleware(EnsureEduNexaLicense::class);
        $this->withoutMiddleware(LicenseMiddleware::class);
        $this->createBaseSchema();
        require_once database_path('migrations/2026_12_18_000000_create_vocational_learning_tables.php');
        (new \CreateVocationalLearningTables())->up();
    }

    protected function tearDown(): void
    {
        DB::purge('vocational_test');
        parent::tearDown();
    }

    private function createBaseSchema(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->string('email')->nullable();
            $table->string('password')->nullable(); $table->string('role')->nullable();
            $table->string('status')->default('Active'); $table->boolean('password_updated')->default(true);
            $table->timestamp('email_verified_at')->nullable(); $table->timestamps();
        });
        Schema::create('teachers', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $table->timestamps();
        });
        Schema::create('students', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->timestamps();
        });
        Schema::create('sections', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->timestamps();
        });
        Schema::create('academic_sessions', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->string('status')->default('Not Active'); $table->timestamps();
        });
        Schema::create('section_classes', function (Blueprint $table) {
            $table->id(); $table->foreignId('section_id')->constrained(); $table->string('name'); $table->timestamps();
        });
        Schema::create('section_class_subjects', function (Blueprint $table) {
            $table->id(); $table->foreignId('section_class_id')->constrained(); $table->string('name'); $table->timestamps();
        });
        Schema::create('section_class_students', function (Blueprint $table) {
            $table->id(); $table->foreignId('student_id')->constrained(); $table->foreignId('section_class_id')->constrained();
            $table->foreignId('academic_session_id')->nullable()->constrained(); $table->string('status')->default('Active'); $table->timestamps();
        });
        Schema::create('academic_session_terms', function (Blueprint $table) {
            $table->id(); $table->foreignId('academic_session_id')->constrained(); $table->unsignedBigInteger('term_id');
            $table->string('status')->default('Not Active'); $table->date('start_at')->nullable(); $table->date('end_at')->nullable(); $table->timestamps();
        });
        Schema::create('section_class_student_terms', function (Blueprint $table) {
            $table->id(); $table->foreignId('section_class_student_id')->constrained(); $table->foreignId('academic_session_term_id')->constrained();
            $table->unsignedBigInteger('subject_teacher_termly_upload_id')->nullable(); $table->string('status')->default('Active'); $table->timestamps();
        });
        Schema::create('section_class_subject_teachers', function (Blueprint $table) {
            $table->id(); $table->foreignId('section_class_subject_id')->constrained(); $table->foreignId('teacher_id')->nullable()->constrained();
            $table->string('status')->default('Active'); $table->timestamps();
        });
        Schema::create('subject_teacher_termly_uploads', function (Blueprint $table) {
            $table->id(); $table->foreignId('section_class_subject_teacher_id')->constrained(); $table->unsignedBigInteger('term_id');
            $table->foreignId('academic_session_id')->constrained(); $table->timestamps();
        });
        Schema::create('student_results', function (Blueprint $table) {
            $table->id(); $table->foreignId('section_class_student_term_id')->constrained();
            $table->foreignId('subject_teacher_termly_upload_id')->constrained(); $table->integer('total')->nullable(); $table->timestamps();
        });
        Schema::create('advance_payments', function (Blueprint $table) {
            $table->id(); $table->unsignedBigInteger('student_id'); $table->unsignedBigInteger('academic_session_id');
            $table->unsignedBigInteger('section_class_id'); $table->string('status');
        });
    }

    private function login(array $permissions, ?Teacher $teacher = null): User
    {
        $user = \Mockery::mock(User::class)->makePartial();
        $user->forceFill(['id' => 1, 'name' => 'Vocational Staff', 'email' => 'staff@example.test',
            'password' => 'not-the-placeholder', 'role' => 'admin', 'status' => 'Active',
            'password_updated' => true, 'email_verified_at' => now()]);
        $user->setRelation('accessRoles', collect());
        $user->setRelation('directPermissions', collect());
        if ($teacher) $user->setRelation('teacher', $teacher);
        $user->shouldReceive('isSuperAdmin')->andReturn(false);
        $user->shouldReceive('hasPermission')->andReturnUsing(fn ($permission) => in_array($permission, $permissions, true));
        $user->shouldReceive('hasAnyPermission')->andReturnUsing(fn (...$requested) => count(array_intersect($permissions, $requested)) > 0);
        $user->shouldReceive('hasAnyAccessRole')->andReturn(false);
        $this->actingAs($user, 'sanctum');

        if (!DB::table('users')->where('id', 1)->exists()) {
            DB::table('users')->insert(['id' => 1, 'name' => 'Vocational Staff', 'email' => 'staff@example.test', 'status' => 'Active']);
        }

        return $user;
    }

    private function classAndStudent($name = 'Year 1'): array
    {
        $sectionId = DB::table('sections')->insertGetId(['name' => 'Secondary']);
        $classId = DB::table('section_classes')->insertGetId(['section_id' => $sectionId, 'name' => $name]);
        $studentId = DB::table('students')->insertGetId(['name' => 'Amina Student']);

        return [SectionClass::findOrFail($classId), Student::findOrFail($studentId)];
    }

    private function createInstructor(int $userId = 1): Teacher
    {
        if (!DB::table('users')->where('id', $userId)->exists()) {
            DB::table('users')->insert(['id' => $userId, 'name' => 'Vocational Staff', 'email' => 'staff@example.test', 'status' => 'Active']);
        }
        return Teacher::create(['user_id' => $userId]);
    }

    public function test_integrated_skill_choices_scope_normal_subject_results_to_registered_students(): void
    {
        $this->login(['manage-subjects', 'manage-sections', 'manage-students']);
        [$class, $student] = $this->classAndStudent();
        $otherStudent = Student::create(['name' => 'Bola Student']);
        $subjectId = DB::table('section_class_subjects')->insertGetId(['section_class_id' => $class->id, 'name' => 'Carpentry']);
        $sessionId = DB::table('academic_sessions')->insertGetId(['name' => '2026/2027', 'status' => 'Active']);
        $sessionTermId = DB::table('academic_session_terms')->insertGetId([
            'academic_session_id' => $sessionId, 'term_id' => 1, 'status' => 'Active',
        ]);
        $classEnrolment = SectionClassStudent::create([
            'student_id' => $student->id, 'section_class_id' => $class->id, 'academic_session_id' => $sessionId, 'status' => 'Active',
        ]);
        $otherEnrolment = SectionClassStudent::create([
            'student_id' => $otherStudent->id, 'section_class_id' => $class->id, 'academic_session_id' => $sessionId, 'status' => 'Active',
        ]);

        $this->post(route('vocational.skills.store'), ['name' => 'Woodworking', 'criteria' => 'Measure and cut safely'])->assertRedirect();
        $skill = VocationalSkill::firstOrFail();
        $this->post(route('vocational.classes.skills.store', $class->id), [
            'vocational_skill_id' => $skill->id, 'section_class_subject_id' => $subjectId,
        ])->assertRedirect();
        $classSkill = VocationalClassSkill::firstOrFail();
        $this->post(route('vocational.student-choice.store', $classEnrolment->id), [
            'vocational_class_skill_id' => $classSkill->id,
        ])->assertRedirect();
        $this->assertDatabaseHas('section_class_student_vocational_skills', [
            'section_class_student_id' => $classEnrolment->id, 'vocational_class_skill_id' => $classSkill->id,
        ]);

        $classSubjectTeacherId = DB::table('section_class_subject_teachers')->insertGetId([
            'section_class_subject_id' => $subjectId, 'status' => 'Active',
        ]);
        $uploadId = DB::table('subject_teacher_termly_uploads')->insertGetId([
            'section_class_subject_teacher_id' => $classSubjectTeacherId, 'term_id' => 1, 'academic_session_id' => $sessionId,
        ]);
        $this->assertCount(1, $classEnrolment->fresh()->ensureHasAllAcademicSessionTerm($uploadId));
        $this->assertSame([], $otherEnrolment->fresh()->ensureHasAllAcademicSessionTerm($uploadId));
        $this->assertSame(1, DB::table('student_results')->where('subject_teacher_termly_upload_id', $uploadId)->count());

        $this->get(route('vocational.index'))->assertOk()->assertSee('Woodworking')->assertSee('Amina Student');
    }

    public function test_dedicated_programme_supports_flexible_placement_and_assigned_instructor_assessment(): void
    {
        [$class, $student] = $this->classAndStudent('Advanced Workshop');
        $this->login(['manage-subjects', 'manage-students', 'manage-sections']);
        $this->post(route('vocational.skills.store'), ['name' => 'Furniture Finishing'])->assertRedirect()->assertSessionHasNoErrors();
        $skill = VocationalSkill::firstOrFail();
        $this->post(route('vocational.classes.skills.store', $class->id), ['vocational_skill_id' => $skill->id])->assertRedirect();
        $classSkill = VocationalClassSkill::firstOrFail();
        $this->post(route('vocational.programmes.store'), ['name' => 'Furniture Making'])->assertRedirect();
        $programme = VocationalProgramme::firstOrFail();
        $this->post(route('vocational.programmes.classes.store', $programme->id), [
            'section_class_id' => $class->id, 'sequence' => 3,
        ])->assertRedirect();
        $this->post(route('vocational.programmes.class-skills.store', $programme->id), [
            'section_class_id' => $class->id, 'vocational_class_skill_id' => $classSkill->id,
        ])->assertRedirect();

        $teacher = $this->createInstructor();
        $this->post(route('vocational.programmes.teachers.store', $programme->id), ['teacher_id' => $teacher->id])->assertRedirect();
        $this->post(route('vocational.enrolments.store'), [
            'student_id' => $student->id, 'vocational_programme_id' => $programme->id,
            'section_class_id' => $class->id, 'placement_basis' => 'Placement demonstration',
            'placement_notes' => 'Placed directly into the advanced workshop.',
        ])->assertRedirect();
        $enrolment = VocationalEnrolment::firstOrFail();
        $this->assertSame(3, $programme->classes()->first()->pivot->sequence);
        $this->assertSame('Placement demonstration', $enrolment->placement_basis);
        $this->assertDatabaseHas('vocational_programme_teachers', ['vocational_programme_id' => $programme->id, 'teacher_id' => $teacher->id]);

        Storage::fake('local');
        $teacherUser = $this->login(['manage-scores'], $teacher);
        $this->get(route('vocational.index'))->assertOk()->assertSee('Amina Student')->assertDontSee('Assign instructor');
        $this->post(route('vocational.assessments.store'), [
            'vocational_enrolment_id' => $enrolment->id, 'vocational_skill_id' => $skill->id,
            'assessed_at' => '2026-12-18', 'outcome' => 'Demonstrated', 'observation' => 'Completed independently',
        ])->assertRedirect();
        $assessment = VocationalSkillAssessment::firstOrFail();
        $this->assertNull($assessment->evidence_path);
        $this->assertSame($teacherUser->id, $assessment->assessed_by);

        $this->post(route('vocational.assessments.store'), [
            'vocational_enrolment_id' => $enrolment->id, 'vocational_skill_id' => $skill->id,
            'assessed_at' => '2026-12-19', 'outcome' => 'Demonstrated',
            'evidence' => UploadedFile::fake()->create('work-sample.pdf', 50, 'application/pdf'),
        ])->assertRedirect();
        $withEvidence = VocationalSkillAssessment::latest('id')->firstOrFail();
        Storage::disk('local')->assertExists($withEvidence->evidence_path);
        $this->get(route('vocational.assessments.evidence', $withEvidence->id))->assertOk();
        $this->assertCount(2, $enrolment->assessments()->get());
    }

    public function test_instructor_cannot_assess_a_program_they_are_not_assigned_to(): void
    {
        [$class, $student] = $this->classAndStudent();
        $programme = VocationalProgramme::create(['name' => 'Tailoring']);
        $programme->classes()->attach($class->id);
        $skill = VocationalSkill::create(['name' => 'Pattern Cutting']);
        $classSkill = VocationalClassSkill::create(['section_class_id' => $class->id, 'vocational_skill_id' => $skill->id]);
        VocationalProgrammeClassSkill::create([
            'vocational_programme_id' => $programme->id,
            'section_class_id' => $class->id,
            'vocational_class_skill_id' => $classSkill->id,
        ]);
        $enrolment = VocationalEnrolment::create([
            'student_id' => $student->id, 'vocational_programme_id' => $programme->id,
            'section_class_id' => $class->id, 'placement_basis' => 'Prior learning', 'status' => 'Active',
        ]);
        $this->login(['manage-scores'], $this->createInstructor());
        $this->post(route('vocational.assessments.store'), [
            'vocational_enrolment_id' => $enrolment->id, 'vocational_skill_id' => $skill->id,
            'assessed_at' => '2026-12-18', 'outcome' => 'Demonstrated',
        ])->assertForbidden();
        $this->assertSame(0, VocationalSkillAssessment::count());
    }
}
