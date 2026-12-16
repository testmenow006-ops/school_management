<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Migration_schedule_exam_subject_dates extends CI_Migration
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

    public function up()
    {
        $session_id = $this->currentSessionId();
        if ($session_id <= 0) {
            return;
        }

        $seeded_group_names = array(
            'Unit Test 1',
            'Unit Test 2',
            'Half Yearly',
            'Unit Test 3',
            'Unit Test 4',
            'Annual Exam',
        );

        $exams = $this->db
            ->select('exam_group_class_batch_exams.id')
            ->from('exam_group_class_batch_exams')
            ->join('exam_groups', 'exam_groups.id = exam_group_class_batch_exams.exam_group_id')
            ->where('exam_group_class_batch_exams.session_id', $session_id)
            ->where_in('exam_groups.name', $seeded_group_names)
            ->get()
            ->result();

        foreach ($exams as $exam) {
            $exam_subjects = $this->db
                ->select('id, date_from')
                ->where('exam_group_class_batch_exams_id', (int) $exam->id)
                ->order_by('subject_id', 'asc')
                ->order_by('id', 'asc')
                ->get('exam_group_class_batch_exam_subjects')
                ->result();

            if (count($exam_subjects) < 2) {
                continue;
            }

            $first_date = strtotime((string) $exam_subjects[0]->date_from);
            if ($first_date === false) {
                $first_date = strtotime(date('Y-m-d'));
            }

            foreach ($exam_subjects as $day_offset => $exam_subject) {
                $scheduled_date = date('Y-m-d', strtotime('+' . $day_offset . ' days', $first_date));
                $this->db
                    ->where('id', (int) $exam_subject->id)
                    ->update('exam_group_class_batch_exam_subjects', array(
                        'date_from' => $scheduled_date,
                    ));
            }
        }
    }

    public function down()
    {
        // Keep the generated subject schedule on downgrade.
    }
}
