# Vocational Learning: Implementation Plan

## Status

Implementation is in progress. Catalogue, class offering, student-choice,
programme setup, placement enrolment, and practical assessment persistence and
management screens are in place. Integrated result scoping and optional private
evidence upload/download are in place. Programme instructors are explicitly
assigned and their dedicated assessment list is scoped to assigned programmes.
Reporting refinements and deployment verification remain.

## Existing application fit

Edunexa already models academic sections, classes, class subjects, teacher
allocations, student class membership, termly subject assessments, results, and
promotion. The integrated model should extend or configure those established
workflows instead of creating a parallel academic subject result system.

The dedicated model needs its own programme/class/skill and practical
assessment concepts. It may reuse identity, staff, student, academic session,
term, file storage, and authorization facilities. Before implementation, verify
the exact current schema and assessment lifecycle against the relevant models,
migrations, and screens.

The current management entry point is `/vocational`. Apply the additive schema
with:

```sh
php artisan migrate --path=database/migrations/2026_12_18_000000_create_vocational_learning_tables.php
```

Run the vocational feature checks with:

```sh
php vendor/phpunit/phpunit/phpunit tests/Feature/VocationalLearningTest.php --do-not-cache-result
```

## Proposed capability areas

### 1. Vocational catalogue

- Create and maintain programmes, vocational subjects, and skills.
- Define programme class/stage offerings and the subjects and skills taught at
  each stage.
- Allow a skill to be reused across classes or programmes where policy permits.
- Keep programme and skill identifiers stable so student history remains
  readable when labels change.

### 2. Integrated academic offering

- Attach a vocational skill to an existing section/class subject so the
  ordinary academic assessment and promotion workflow is used.
- Class vocational skills can be attached to an existing class subject, and a
  student class enrolment can select one of those skills. Result-row generation
  for that subject is scoped to students who selected an assigned class skill.
- Respect class-specific subject/skill assignments, including changes between
  classes.
- Route assessment and result publication through the existing subject
  assessment workflow.
- Include vocational subjects in the same promotion calculation and rules as
  other subjects. Do not add a vocational bypass or independent promotion
  status to this model.

### 3. Dedicated vocational enrolment

- Enrol a student in a vocational programme and an appropriate class/stage.
- Support entry into a later class/stage when authorized placement rules allow.
- Preserve enrolment history, placement basis, and any skills recognized at
  entry so later assessments do not erase prior learning.
- Make the placement policy configurable or explicit once the school settles
  how prior records and placement assessments are used.

### 4. Practical skills assessment

- Assess a student's performance against a skill's configured criteria.
- Record the assessment outcome, assessment date, assessor, and relevant
  programme/class/subject context.
- Permit optional structured rubric results, observation notes, and evidence
  attachments. An assessment must remain valid when no evidence is attached.
- Retain assessment history, including reassessments and corrections, with
  appropriate permissions and audit history.
- Do not derive academic subject marks or promotion status from dedicated
  programme assessments unless a later policy explicitly requires it.

## Conceptual data boundaries

The eventual schema should keep these concepts distinct:

- **Catalogue:** programme, vocational subject, skill, and skill criteria.
- **Curriculum assignment:** which subjects and skills belong to a programme
  class/stage, with effective dates or versioning if curricula can change. The
  initial implementation connects a programme, class, and class skill.
- **Student participation:** integrated subject registration versus dedicated
  programme enrolment and class placement.
- **Assessment:** academic subject result versus dedicated practical skill
  assessment.
- **Evidence:** optional files/notes linked to an assessment, governed by
  access control and retention policy.

Avoid storing a second copy of a student's academic class membership solely to
represent integrated vocational subject participation. Avoid changing a
published curriculum in a way that rewrites historical assessment meaning.

## Implementation sequence

1. Finalize the policies listed in
   [the product overview](vocational-learning-overview.md), especially dedicated
   placement, progression, reassessment, and outcome scale.
2. Trace the existing student subject registration, assessment upload/result,
   and promotion flows. Identify extension points and access-control rules.
3. Specify the catalogue and curriculum versioning rules, then produce a schema
   proposal with relationships, constraints, and deletion behavior.
4. Implement the integrated offering by wiring vocational subjects into the
   established academic subject workflow and promotion calculations.
5. Implement dedicated programme enrolment and placement.
6. Implement practical skill assessment, optional evidence, history, and
   reporting.
7. Add role permissions, audit events, data migration/rollback guidance, and
   user-facing documentation for administrators, instructors, and students.

The ordering allows the school to release the integrated model independently
if desired, while retaining a shared catalogue foundation for the dedicated
model.

## Acceptance criteria to refine

- A class can offer a vocational subject through the normal academic setup.
- A student can register for the class's vocational option(s), and the offering
  can vary by class.
- Integrated vocational subject assessment appears in normal subject results
  and is included in ordinary promotion rules.
- A dedicated programme can define multiple classes, subjects, and expected
  skills per class.
- A programme can have instructors assigned, and instructors can record
  practical assessments only within their assigned programmes.
- Authorized staff can place a student into an appropriate non-entry class
  once placement policy is configured, without losing prior-learning records.
- A practical assessment records a result and assessor; attaching a rubric,
  observation, or work sample is optional.
- Reassessment history is retained and visible to authorized users.
- Reports distinguish academic subject performance from dedicated vocational
  skill competence.

## Risks and design constraints

- Integrated vocational subjects must follow the same assessment and promotion
  semantics as other subjects to avoid inconsistent academic decisions.
- A dedicated skill outcome should not be confused with a term subject mark.
- Flexible entry requires explicit placement authority and traceable rationale
  so that two students with similar prior learning are treated consistently.
- Curriculum changes must not silently alter the criteria against which past
  students were assessed.
- Evidence attachments require access controls, storage limits, and retention
  decisions. The first screen stores PDF, JPEG, PNG, DOC, or DOCX files up to
  10 MB on the application's local non-public disk; retention policy still
  needs a school decision.
