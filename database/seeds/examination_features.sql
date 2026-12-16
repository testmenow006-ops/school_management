-- Idempotent seed for all custom examination and result-print features.
-- Safe to run multiple times.

-- Ensure custom result fields exist in older databases.
SET @has_grade_column := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'exam_group_exam_results'
      AND COLUMN_NAME = 'grade'
);
SET @add_grade_column := IF(
    @has_grade_column = 0,
    'ALTER TABLE exam_group_exam_results ADD COLUMN grade VARCHAR(10) NULL AFTER note',
    'SELECT 1'
);
PREPARE add_grade_stmt FROM @add_grade_column;
EXECUTE add_grade_stmt;
DEALLOCATE PREPARE add_grade_stmt;

SET @has_marksheet_column := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'exam_group_class_batch_exams'
      AND COLUMN_NAME = 'marksheet_id'
);
SET @add_marksheet_column := IF(
    @has_marksheet_column = 0,
    'ALTER TABLE exam_group_class_batch_exams ADD COLUMN marksheet_id VARCHAR(100) NULL AFTER use_exam_roll_no',
    'SELECT 1'
);
PREPARE add_marksheet_stmt FROM @add_marksheet_column;
EXECUTE add_marksheet_stmt;
DEALLOCATE PREPARE add_marksheet_stmt;

-- Seed grade bands for custom exam types.
-- Range convention: mark_from is the lower stored value and mark_upto is the upper stored value.
INSERT INTO grades (exam_type, name, point, mark_from, mark_upto, description, is_active)
SELECT seed.exam_type, seed.name, seed.point, seed.mark_from, seed.mark_upto, seed.description, 'yes'
FROM (
    SELECT 'activity_based_class_1_2' AS exam_type, 'A' AS name, 9.5 AS point, 100.00 AS mark_from, 90.00 AS mark_upto, 'A Grade' AS description
    UNION ALL SELECT 'activity_based_class_1_2', 'B', 7.0, 89.00, 70.00, 'B Grade'
    UNION ALL SELECT 'activity_based_class_1_2', 'C', 5.0, 69.00, 60.00, 'C Grade'
    UNION ALL SELECT 'activity_based_class_1_2', 'D', 3.0, 59.00, 50.00, 'D Grade'
    UNION ALL SELECT 'activity_based_class_1_2', 'E', 1.0, 49.00, 0.00, 'E Grade'

    UNION ALL SELECT 'marks_grades_remarks_class_3_5', 'A', 0.0, 100.00, 90.00, 'A Grade'
    UNION ALL SELECT 'marks_grades_remarks_class_3_5', 'B', 0.0, 89.00, 70.00, 'B Grade'
    UNION ALL SELECT 'marks_grades_remarks_class_3_5', 'C', 0.0, 69.00, 60.00, 'C Grade'
    UNION ALL SELECT 'marks_grades_remarks_class_3_5', 'D', 0.0, 59.00, 50.00, 'D Grade'
    UNION ALL SELECT 'marks_grades_remarks_class_3_5', 'E', 0.0, 49.00, 0.00, 'E Grade'

    UNION ALL SELECT 'subject_marks_grades_remarks_class_3_5', 'A', 0.0, 100.00, 90.00, 'A Grade'
    UNION ALL SELECT 'subject_marks_grades_remarks_class_3_5', 'B', 0.0, 89.00, 70.00, 'B Grade'
    UNION ALL SELECT 'subject_marks_grades_remarks_class_3_5', 'C', 0.0, 69.00, 60.00, 'C Grade'
    UNION ALL SELECT 'subject_marks_grades_remarks_class_3_5', 'D', 0.0, 59.00, 50.00, 'D Grade'
    UNION ALL SELECT 'subject_marks_grades_remarks_class_3_5', 'E', 0.0, 49.00, 0.00, 'E Grade'

    UNION ALL SELECT 'pre_secondary_marksheet', 'A', 0.0, 100.00, 90.00, 'A Grade'
    UNION ALL SELECT 'pre_secondary_marksheet', 'B', 0.0, 89.00, 70.00, 'B Grade'
    UNION ALL SELECT 'pre_secondary_marksheet', 'C', 0.0, 69.00, 60.00, 'C Grade'
    UNION ALL SELECT 'pre_secondary_marksheet', 'D', 0.0, 59.00, 50.00, 'D Grade'
    UNION ALL SELECT 'pre_secondary_marksheet', 'E', 0.0, 49.00, 0.00, 'E Grade'

    UNION ALL SELECT 'secondary_marksheet_percentage', 'A', 0.0, 100.00, 90.00, 'A Grade'
    UNION ALL SELECT 'secondary_marksheet_percentage', 'B', 0.0, 89.00, 70.00, 'B Grade'
    UNION ALL SELECT 'secondary_marksheet_percentage', 'C', 0.0, 69.00, 60.00, 'C Grade'
    UNION ALL SELECT 'secondary_marksheet_percentage', 'D', 0.0, 59.00, 50.00, 'D Grade'
    UNION ALL SELECT 'secondary_marksheet_percentage', 'E', 0.0, 49.00, 0.00, 'E Grade'

    UNION ALL SELECT 'secondary_marksheet_gpa', 'A+', 10.0, 100.00, 90.00, 'A+ Grade'
    UNION ALL SELECT 'secondary_marksheet_gpa', 'A', 9.0, 89.00, 80.00, 'A Grade'
    UNION ALL SELECT 'secondary_marksheet_gpa', 'B+', 8.0, 79.00, 70.00, 'B+ Grade'
    UNION ALL SELECT 'secondary_marksheet_gpa', 'B', 7.0, 69.00, 60.00, 'B Grade'
    UNION ALL SELECT 'secondary_marksheet_gpa', 'C', 6.0, 59.00, 50.00, 'C Grade'
    UNION ALL SELECT 'secondary_marksheet_gpa', 'D', 5.0, 49.00, 40.00, 'D Grade'

    UNION ALL SELECT 'senior_secondary_marksheet', 'A+', 10.0, 100.00, 90.00, 'A+ Grade'
    UNION ALL SELECT 'senior_secondary_marksheet', 'A', 9.0, 89.00, 80.00, 'A Grade'
    UNION ALL SELECT 'senior_secondary_marksheet', 'B+', 8.0, 79.00, 70.00, 'B+ Grade'
    UNION ALL SELECT 'senior_secondary_marksheet', 'B', 7.0, 69.00, 60.00, 'B Grade'
    UNION ALL SELECT 'senior_secondary_marksheet', 'C', 6.0, 59.00, 50.00, 'C Grade'
    UNION ALL SELECT 'senior_secondary_marksheet', 'D', 5.0, 49.00, 40.00, 'D Grade'
) AS seed
WHERE NOT EXISTS (
    SELECT 1 FROM grades g
    WHERE g.exam_type = seed.exam_type
      AND g.name = seed.name
);

-- Seed custom print templates so they are available to template-management and reporting screens.
INSERT INTO template_marksheets (
    template, heading, title, exam_name, school_name, exam_center,
    exam_session, is_name, is_father_name, is_mother_name, is_dob,
    is_admission_no, is_roll_no, is_photo, is_division, is_rank,
    is_customfield, is_class, is_teacher_remark, is_section,
    content, content_footer
)
SELECT 'Activity-Based Assessment (Class 1–2)', '', '', '', '', '',
       1, 1, 1, 1, 1, 1, 1, 1, 1, 0, 0, 1, 1, 1, '', ''
WHERE NOT EXISTS (SELECT 1 FROM template_marksheets WHERE template = 'Activity-Based Assessment (Class 1–2)');

INSERT INTO template_marksheets (
    template, heading, title, exam_name, school_name, exam_center,
    exam_session, is_name, is_father_name, is_mother_name, is_dob,
    is_admission_no, is_roll_no, is_photo, is_division, is_rank,
    is_customfield, is_class, is_teacher_remark, is_section,
    content, content_footer
)
SELECT 'Pre-Secondary Examination Marksheet', '', '', '', '', '',
       1, 1, 1, 1, 1, 1, 1, 1, 1, 0, 0, 1, 1, 1, '', ''
WHERE NOT EXISTS (SELECT 1 FROM template_marksheets WHERE template = 'Pre-Secondary Examination Marksheet');

INSERT INTO template_marksheets (
    template, heading, title, exam_name, school_name, exam_center,
    exam_session, is_name, is_father_name, is_mother_name, is_dob,
    is_admission_no, is_roll_no, is_photo, is_division, is_rank,
    is_customfield, is_class, is_teacher_remark, is_section,
    content, content_footer
)
SELECT 'Subject-wise Marks, Grades & Remarks (Class 3–5)', '', '', '', '', '',
       1, 1, 1, 1, 1, 1, 1, 1, 1, 0, 0, 1, 1, 1, '', ''
WHERE NOT EXISTS (SELECT 1 FROM template_marksheets WHERE template = 'Subject-wise Marks, Grades & Remarks (Class 3–5)');

INSERT INTO template_marksheets (
    template, heading, title, exam_name, school_name, exam_center,
    exam_session, is_name, is_father_name, is_mother_name, is_dob,
    is_admission_no, is_roll_no, is_photo, is_division, is_rank,
    is_customfield, is_class, is_teacher_remark, is_section,
    content, content_footer
)
SELECT 'Consolidated Final Marksheet', '', '', '', '', '',
       1, 1, 1, 1, 1, 1, 1, 1, 1, 0, 0, 1, 1, 1, '', ''
WHERE NOT EXISTS (SELECT 1 FROM template_marksheets WHERE template = 'Consolidated Final Marksheet');
