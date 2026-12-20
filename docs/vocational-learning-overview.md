# Vocational Learning: Product Overview

## Purpose

Edunexa should support two ways for a school to deliver vocational learning: as
subjects inside its existing academic sections, and through a dedicated
vocational section organized around programmes and practical skills. The two
models can share vocational programme/skill definitions where appropriate, but
their enrolment, assessment, and progression rules differ.

This document records the agreed direction from the initial planning discussion.
See [the implementation plan](vocational-learning-implementation.md) for the
current build status and remaining work.

## Model A: vocational skills as subjects in an academic section

- The school adds vocational subjects to the existing section/class subject
  structure.
- Each student registers for one vocational skill subject, with the skill or
  skill set available depending on the class.
- A skill may continue into a later class or change according to the skill set
  assigned to that class. The student is not assumed to keep one skill for the
  whole school journey.
- Assessment is handled like other subjects using the existing academic
  assessment and results workflow.
- Promotion follows the same class-wide rules for every subject in that class,
  including vocational subjects. Vocational results participate in the normal
  promotion decision; there is no separate vocational catch-up exception in
  this model.

## Model B: dedicated vocational section

- A student enrols in a vocational section/programme rather than taking
  vocational learning only as an additional academic subject.
- A programme contains multiple classes or stages. Each class can contain
  several vocational subjects, each with defined skills students are expected
  to demonstrate.
- The school needs flexible entry. Students should not be forced to begin at
  the programme's first class in every case.
- Assessment should establish practical competence through demonstrated
  performance. A recorded outcome/mark is required; supporting evidence such
  as a rubric, instructor observation, or submitted work is optional.
- Dedicated vocational progression and placement rules are distinct from the
  academic promotion workflow and still need detailed policy decisions.

## Shared assessment concepts

The data and screens should make it possible to distinguish a subject result
from evidence that a student can perform a specific skill. A useful assessment
record may include student, programme/class, subject, skill, assessor, date,
outcome, and optional evidence or notes. This is a conceptual direction, not a
final schema commitment.

For practical skills, assessment criteria should describe observable work. The
school can decide whether a given skill is assessed with a rubric, a direct
demonstration, a work product, or a combination. Evidence is optional and should
not prevent recording an assessment outcome.

## Decisions still needed

1. **Flexible entry and placement:** can the school place from prior learning
   records, a placement demonstration, or either? Who approves placement and
   how are gaps recorded?
2. **Dedicated programme progression:** are classes strictly sequential, can
   skills be taken independently, and what completion credential is issued?
3. **Skill reassessment:** how many attempts are allowed, who may reassess, and
   can a student repeat only a skill or must they repeat a subject/class?
4. **Recognition across programmes:** can a demonstrated skill count in a
   different programme, or must each programme explicitly accept it?
5. **Assessment scale:** should the dedicated model use pass/not-yet-demonstrated,
   a rubric level, numeric marks, or programme-configurable outcomes?
6. **Evidence storage:** what file types, size limits, retention rules, and
   visibility permissions should apply when optional evidence is attached?
7. **Reporting:** which audiences need skill-level history, class/programme
   completion, and printable certificates or transcripts?

## Suggested conversation sequence

Agree the dedicated model's placement and progression policies first. Then
confirm assessment outcomes and reassessment rules. After those decisions, map
both models to Edunexa's existing classes, subjects, assessment, and promotion
workflows before committing to a database design or build plan.
