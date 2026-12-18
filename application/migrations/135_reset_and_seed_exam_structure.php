<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Migration_reset_and_seed_exam_structure extends CI_Migration
{
    private $exam_group_names = array(
        'Unit Test 1',
        'Unit Test 2',
        'Half Yearly',
        'Unit Test 3',
        'Unit Test 4',
        'Annual Exam',
    );

    private function tableExists($table)
    {
        return $this->db->table_exists($table);
    }

    private function currentSessionId()
    {
        $setting = $this->db->limit(1)->get('sch_settings')->row();
        if (!empty($setting) && !empty($setting->session_id)) {
            return (int) $setting->session_id;
        }

        $session = $this->db->where('is_active', 'yes')->order_by('id', 'desc')->limit(1)->get('sessions')->row();
        if (!empty($session)) {
            return (int) $session->id;
        }

        $session = $this->db->order_by('id', 'desc')->limit(1)->get('sessions')->row();
        return !empty($session) ? (int) $session->id : 0;
    }

    private function getClassSubjectIds($class_id, $session_id)
    {
        $rows = $this->db
            ->distinct()
            ->select('subjects.id')
            ->from('subject_group_class_sections')
            ->join('class_sections', 'class_sections.id = subject_group_class_sections.class_section_id')
            ->join('subject_groups', 'subject_groups.id = subject_group_class_sections.subject_group_id')
            ->join('subject_group_subjects', 'subject_group_subjects.subject_group_id = subject_groups.id')
            ->join('subjects', 'subjects.id = subject_group_subjects.subject_id')
            ->where('class_sections.class_id', (int) $class_id)
            ->where('subject_group_class_sections.session_id', (int) $session_id)
            ->where('subject_group_subjects.session_id', (int) $session_id)
            ->order_by('subjects.id', 'asc')
            ->get()
            ->result();

        $subject_ids = array();
        foreach ($rows as $row) {
            $subject_ids[] = (int) $row->id;
        }
        return array_values(array_unique($subject_ids));
    }

    private function removeSeededStructure()
    {
        $this->db->select('id');
        $this->db->from('exam_groups');
        $this->db->where_in('name', $this->exam_group_names);
        $group_rows = $this->db->get()->result();

        $group_ids = array();
        foreach ($group_rows as $row) {
            $group_ids[] = (int) $row->id;
        }

        if (empty($group_ids)) {
            return;
        }

        $exam_rows = $this->db
            ->select('id')
            ->from('exam_group_class_batch_exams')
            ->where_in('exam_group_id', $group_ids)
            ->get()
            ->result();

        $exam_ids = array();
        foreach ($exam_rows as $row) {
            $exam_ids[] = (int) $row->id;
        }

        if (!empty($exam_ids)) {
            if ($this->tableExists('exam_group_exam_connections')) {
                $this->db->where_in('exam_group_class_batch_exams_id', $exam_ids)->delete('exam_group_exam_connections');
            }

            if ($this->tableExists('exam_group_exam_results')) {
                $subject_rows = $this->db
                    ->select('id')
                    ->from('exam_group_class_batch_exam_subjects')
                    ->where_in('exam_group_class_batch_exams_id', $exam_ids)
                    ->get()
                    ->result();

                $subject_ids = array();
                foreach ($subject_rows as $subject_row) {
                    $subject_ids[] = (int) $subject_row->id;
                }

                if (!empty($subject_ids)) {
                    $this->db->where_in('exam_group_class_batch_exam_subject_id', $subject_ids)
                        ->delete('exam_group_exam_results');
                }
            }

            if ($this->tableExists('exam_group_class_batch_exam_students')) {
                $this->db->where_in('exam_group_class_batch_exam_id', $exam_ids)->delete('exam_group_class_batch_exam_students');
            }

            if ($this->tableExists('exam_group_class_batch_exam_subjects')) {
                $this->db->where_in('exam_group_class_batch_exams_id', $exam_ids)->delete('exam_group_class_batch_exam_subjects');
            }
        }

        if ($this->tableExists('exam_group_students')) {
            $this->db->where_in('exam_group_id', $group_ids)->delete('exam_group_students');
        }

        $this->db->where_in('exam_group_id', $group_ids)->delete('exam_group_class_batch_exams');
        $this->db->where_in('id', $group_ids)->delete('exam_groups');
    }

    private function ensureExamGroup($name)
    {
        $group = $this->db->get_where('exam_groups', array('name' => $name), 1)->row();
        if (!empty($group)) {
            return (int) $group->id;
        }

        $this->db->insert('exam_groups', array(
            'name' => $name,
            'exam_type' => 'basic_system',
            'description' => 'Complete examination structure for all classes.',
            'is_active' => 0,
        ));
        return (int) $this->db->insert_id();
    }

    private function ensureClassExam($group_id, $session_id, $class)
    {
        $exam = $this->db
            ->get_where('exam_group_class_batch_exams', array(
                'exam_group_id' => (int) $group_id,
                'session_id' => (int) $session_id,
                'class_id' => (int) $class->id,
            ), 1)
            ->row();

        if (!empty($exam)) {
            $this->db->where('id', (int) $exam->id)->update('exam_group_class_batch_exams', array(
                'exam' => (string) $class->class,
                'use_exam_roll_no' => 1,
                'is_publish' => 0,
                'description' => 'Complete class examination setup.',
                'is_active' => 0,
            ));
            return (int) $exam->id;
        }

        $this->db->insert('exam_group_class_batch_exams', array(
            'exam_group_id' => (int) $group_id,
            'session_id' => (int) $session_id,
            'exam' => (string) $class->class,
            'class_id' => (int) $class->id,
            'use_exam_roll_no' => 1,
            'is_publish' => 0,
            'description' => 'Complete class examination setup.',
            'is_active' => 0,
        ));
        return (int) $this->db->insert_id();
    }

    private function ensureExamSubjects($exam_id, $subject_ids)
    {
        foreach ($subject_ids as $subject_id) {
            $existing = $this->db->get_where('exam_group_class_batch_exam_subjects', array(
                'exam_group_class_batch_exams_id' => (int) $exam_id,
                'subject_id' => (int) $subject_id,
            ), 1)->row();

            if (!empty($existing)) {
                continue;
            }

            $this->db->insert('exam_group_class_batch_exam_subjects', array(
                'exam_group_class_batch_exams_id' => (int) $exam_id,
                'subject_id' => (int) $subject_id,
                'date_from' => date('Y-m-d'),
                'time_from' => '09:00:00',
                'duration' => '3 Hrs',
                'room_no' => null,
                'max_marks' => 100,
                'min_marks' => 33,
                'credit_hours' => 0,
                'is_active' => 0,
            ));
        }
    }

    private function allotStudents($exam_id, $class_id, $session_id)
    {
        if (!$this->tableExists('exam_group_class_batch_exam_students')) {
            return;
        }

        $students = $this->db
            ->select('id, student_id')
            ->from('student_session')
            ->where('session_id', (int) $session_id)
            ->where('class_id', (int) $class_id)
            ->get()
            ->result();

        foreach ($students as $student_session) {
            $existing = $this->db->get_where('exam_group_class_batch_exam_students', array(
                'exam_group_class_batch_exam_id' => (int) $exam_id,
                'student_session_id' => (int) $student_session->id,
            ), 1)->row();

            if (!empty($existing)) {
                continue;
            }

            $this->db->insert('exam_group_class_batch_exam_students', array(
                'exam_group_class_batch_exam_id' => (int) $exam_id,
                'student_id' => (int) $student_session->student_id,
                'student_session_id' => (int) $student_session->id,
                'roll_no' => null,
                'rank' => 0,
                'is_active' => 0,
            ));
        }
    }

    public function up()
    {
        $session_id = $this->currentSessionId();
        if ($session_id <= 0) {
            return;
        }

        $this->removeSeededStructure();

        $group_ids = array();
        foreach ($this->exam_group_names as $group_name) {
            $group_ids[] = $this->ensureExamGroup($group_name);
        }

        $classes = $this->db
            ->order_by('class_order', 'asc')
            ->order_by('id', 'asc')
            ->get('classes')
            ->result();

        foreach ($classes as $class) {
            $subject_ids = $this->getClassSubjectIds((int) $class->id, $session_id);

            foreach ($group_ids as $group_id) {
                $exam_id = $this->ensureClassExam($group_id, $session_id, $class);
                $this->ensureExamSubjects($exam_id, $subject_ids);
                $this->allotStudents($exam_id, (int) $class->id, $session_id);
            }
        }
    }

    public function down()
    {
        // The rebuilt examination structure is retained on downgrade.
    }
}
