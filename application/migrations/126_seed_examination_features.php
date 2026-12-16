<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Migration_seed_examination_features extends CI_Migration
{
    public function up()
    {
        if (!$this->db->field_exists('grade', 'exam_group_exam_results')) {
            $this->db->query('ALTER TABLE exam_group_exam_results ADD COLUMN grade VARCHAR(10) NULL AFTER note');
        }

        if (!$this->db->field_exists('marksheet_id', 'exam_group_class_batch_exams')) {
            $this->db->query('ALTER TABLE exam_group_class_batch_exams ADD COLUMN marksheet_id VARCHAR(100) NULL AFTER use_exam_roll_no');
        }

        $grade_rows = array(
            'activity_based_class_1_2' => array(array('A', 9.5, 100, 90), array('B', 7.0, 89, 70), array('C', 5.0, 69, 60), array('D', 3.0, 59, 50), array('E', 1.0, 49, 0)),
            'marks_grades_remarks_class_3_5' => array(array('A', 0, 100, 90), array('B', 0, 89, 70), array('C', 0, 69, 60), array('D', 0, 59, 50), array('E', 0, 49, 0)),
            'subject_marks_grades_remarks_class_3_5' => array(array('A', 0, 100, 90), array('B', 0, 89, 70), array('C', 0, 69, 60), array('D', 0, 59, 50), array('E', 0, 49, 0)),
            'pre_secondary_marksheet' => array(array('A', 0, 100, 90), array('B', 0, 89, 70), array('C', 0, 69, 60), array('D', 0, 59, 50), array('E', 0, 49, 0)),
            'secondary_marksheet_percentage' => array(array('A', 0, 100, 90), array('B', 0, 89, 70), array('C', 0, 69, 60), array('D', 0, 59, 50), array('E', 0, 49, 0)),
            'secondary_marksheet_gpa' => array(array('A+', 10, 100, 90), array('A', 9, 89, 80), array('B+', 8, 79, 70), array('B', 7, 69, 60), array('C', 6, 59, 50), array('D', 5, 49, 40)),
            'senior_secondary_marksheet' => array(array('A+', 10, 100, 90), array('A', 9, 89, 80), array('B+', 8, 79, 70), array('B', 7, 69, 60), array('C', 6, 59, 50), array('D', 5, 49, 40)),
        );

        foreach ($grade_rows as $exam_type => $rows) {
            foreach ($rows as $row) {
                $query = $this->db->get_where('grades', array('exam_type' => $exam_type, 'name' => $row[0]), 1);
                if ($query->num_rows() === 0) {
                    $this->db->insert('grades', array(
                        'exam_type' => $exam_type,
                        'name' => $row[0],
                        'point' => $row[1],
                        'mark_from' => $row[2],
                        'mark_upto' => $row[3],
                        'description' => $row[0] . ' Grade',
                        'is_active' => 'yes',
                    ));
                }
            }
        }

        $templates = array(
            'Activity-Based Assessment (Class 1–2)',
            'Pre-Secondary Examination Marksheet',
            'Subject-wise Marks, Grades & Remarks (Class 3–5)',
            'Consolidated Final Marksheet',
        );

        foreach ($templates as $template) {
            $query = $this->db->get_where('template_marksheets', array('template' => $template), 1);
            if ($query->num_rows() === 0) {
                $this->db->insert('template_marksheets', array(
                    'template' => $template,
                    'heading' => '',
                    'title' => '',
                    'exam_name' => '',
                    'school_name' => '',
                    'exam_center' => '',
                    'exam_session' => 1,
                    'is_name' => 1,
                    'is_father_name' => 1,
                    'is_mother_name' => 1,
                    'is_dob' => 1,
                    'is_admission_no' => 1,
                    'is_roll_no' => 1,
                    'is_photo' => 1,
                    'is_division' => 1,
                    'is_rank' => 0,
                    'is_customfield' => 0,
                    'is_class' => 1,
                    'is_teacher_remark' => 1,
                    'is_section' => 1,
                    'content' => '',
                    'content_footer' => '',
                ));
            }
        }
    }

    public function down()
    {
        // Data seeder: keep existing records on downgrade.
    }
}
