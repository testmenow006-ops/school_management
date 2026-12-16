<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Migration_seed_exam_groups_classes_subjects extends CI_Migration
{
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

    private function ensureSeedSubjects()
    {
        $definitions = array(
            array('English', 'SEED-ENG'),
            array('Mathematics', 'SEED-MATH'),
            array('Science', 'SEED-SCI'),
            array('Social Studies', 'SEED-SST'),
            array('Computer Studies', 'SEED-COMP'),
            array('General Knowledge', 'SEED-GK'),
        );
        $subject_ids = array();

        foreach ($definitions as $definition) {
            $subject = $this->db->get_where('subjects', array('code' => $definition[1]), 1)->row();
            if (empty($subject)) {
                $subject = $this->db->get_where('subjects', array('name' => $definition[0]), 1)->row();
            }

            if (empty($subject)) {
                $this->db->insert('subjects', array(
                    'name' => $definition[0],
                    'code' => $definition[1],
                    'type' => 'Theory',
                    'is_active' => 'yes',
                ));
                $subject_id = (int) $this->db->insert_id();
            } else {
                $subject_id = (int) $subject->id;
            }

            if ($subject_id > 0) {
                $subject_ids[] = $subject_id;
            }
        }

        return array_values(array_unique($subject_ids));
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
            ->get()
            ->result();

        $subject_ids = array();
        foreach ($rows as $row) {
            $subject_ids[] = (int) $row->id;
        }
        return $subject_ids;
    }

    private function assignSeedSubjectsToClass($class, $session_id, $subject_ids)
    {
        $group_name = 'Seed Subjects - ' . $class->class;
        $group = $this->db->get_where('subject_groups', array(
            'name' => $group_name,
            'session_id' => (int) $session_id,
        ), 1)->row();

        if (empty($group)) {
            $this->db->insert('subject_groups', array(
                'name' => $group_name,
                'description' => 'Default subjects assigned by examination seed migration.',
                'session_id' => (int) $session_id,
            ));
            $group_id = (int) $this->db->insert_id();
        } else {
            $group_id = (int) $group->id;
        }

        $class_sections = $this->db->get_where('class_sections', array('class_id' => (int) $class->id))->result();
        foreach ($class_sections as $class_section) {
            $link = $this->db->get_where('subject_group_class_sections', array(
                'subject_group_id' => $group_id,
                'class_section_id' => (int) $class_section->id,
                'session_id' => (int) $session_id,
            ), 1)->row();

            if (empty($link)) {
                $this->db->insert('subject_group_class_sections', array(
                    'subject_group_id' => $group_id,
                    'class_section_id' => (int) $class_section->id,
                    'session_id' => (int) $session_id,
                    'is_active' => 1,
                ));
            }
        }

        foreach ($subject_ids as $subject_id) {
            $mapping = $this->db->get_where('subject_group_subjects', array(
                'subject_group_id' => $group_id,
                'session_id' => (int) $session_id,
                'subject_id' => (int) $subject_id,
            ), 1)->row();

            if (empty($mapping)) {
                $this->db->insert('subject_group_subjects', array(
                    'subject_group_id' => $group_id,
                    'session_id' => (int) $session_id,
                    'subject_id' => (int) $subject_id,
                ));
            }
        }

        return $subject_ids;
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
            'description' => 'Seeded examination group.',
            'is_active' => 0,
        ));
        return (int) $this->db->insert_id();
    }

    private function ensureClassExam($group_id, $session_id, $class_name)
    {
        $exam = $this->db->get_where('exam_group_class_batch_exams', array(
            'exam_group_id' => (int) $group_id,
            'session_id' => (int) $session_id,
            'exam' => $class_name,
        ), 1)->row();

        if (!empty($exam)) {
            return (int) $exam->id;
        }

        $this->db->insert('exam_group_class_batch_exams', array(
            'exam_group_id' => (int) $group_id,
            'session_id' => (int) $session_id,
            'exam' => $class_name,
            'use_exam_roll_no' => 1,
            'is_publish' => 0,
            'description' => 'Seeded class exam.',
            'is_active' => 0,
        ));
        return (int) $this->db->insert_id();
    }

    private function ensureExamSubjects($exam_id, $subject_ids)
    {
        foreach ($subject_ids as $subject_id) {
            $exam_subject = $this->db->get_where('exam_group_class_batch_exam_subjects', array(
                'exam_group_class_batch_exams_id' => (int) $exam_id,
                'subject_id' => (int) $subject_id,
            ), 1)->row();

            if (empty($exam_subject)) {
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
    }

    public function up()
    {
        $session_id = $this->currentSessionId();
        if ($session_id <= 0) {
            return;
        }

        $exam_group_names = array(
            'Unit Test 1',
            'Unit Test 2',
            'Half Yearly',
            'Unit Test 3',
            'Unit Test 4',
            'Annual Exam',
        );
        $exam_group_ids = array();
        foreach ($exam_group_names as $exam_group_name) {
            $exam_group_ids[] = $this->ensureExamGroup($exam_group_name);
        }

        $classes = $this->db->order_by('class_order', 'asc')->order_by('id', 'asc')->get('classes')->result();
        $fallback_subject_ids = null;
        foreach ($classes as $class) {
            $subject_ids = $this->getClassSubjectIds($class->id, $session_id);
            if (empty($subject_ids)) {
                if ($fallback_subject_ids === null) {
                    $fallback_subject_ids = $this->ensureSeedSubjects();
                }
                $subject_ids = $this->assignSeedSubjectsToClass($class, $session_id, $fallback_subject_ids);
            }

            foreach ($exam_group_ids as $exam_group_id) {
                $exam_id = $this->ensureClassExam($exam_group_id, $session_id, (string) $class->class);
                $this->ensureExamSubjects($exam_id, $subject_ids);
            }
        }
    }

    public function down()
    {
        // Seeded records are intentionally retained on downgrade.
    }
}
