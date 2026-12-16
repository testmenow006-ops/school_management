<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Migration_repair_seed_fee_assignments extends CI_Migration
{
    public function up()
    {
        $setting = $this->db->limit(1)->get('sch_settings')->row();
        $session_id = !empty($setting) && !empty($setting->session_id)
            ? (int) $setting->session_id
            : 0;

        if ($session_id <= 0) {
            $session = $this->db->order_by('id', 'desc')->limit(1)->get('sessions')->row();
            $session_id = !empty($session) ? (int) $session->id : 0;
        }

        $discount = $this->db->get_where('fees_discounts', array('code' => 'SEED-10P'), 1)->row();
        $discount_id = !empty($discount) ? (int) $discount->id : 0;

        $student_sessions = $this->db
            ->select('student_session.id as student_session_id, student_session.class_id, classes.class')
            ->join('students', 'students.id = student_session.student_id')
            ->join('classes', 'classes.id = student_session.class_id')
            ->where('student_session.session_id', $session_id)
            ->like('students.admission_no', 'SEED-C', 'after')
            ->get('student_session')
            ->result();

        foreach ($student_sessions as $student_session) {
            $class_number = (int) preg_replace('/[^0-9]/', '', (string) $student_session->class);
            $group_name = 'Seed Fee Group - Class ' . $class_number;

            $fee_group = $this->db->get_where('fee_groups', array('name' => $group_name), 1)->row();
            if (empty($fee_group)) {
                continue;
            }

            $fee_session_group = $this->db->get_where('fee_session_groups', array(
                'fee_groups_id' => $fee_group->id,
                'session_id' => $session_id,
            ), 1)->row();

            if (empty($fee_session_group)) {
                continue;
            }

            $tuition_amount = 1000.00 + ($class_number * 100.00);
            $admission_amount = 500.00;
            $annual_amount = $admission_amount + ($tuition_amount * 12);

            $student_fee_master = $this->db->get_where('student_fees_master', array(
                'student_session_id' => $student_session->student_session_id,
                'fee_session_group_id' => $fee_session_group->id,
            ), 1)->row();

            if (empty($student_fee_master)) {
                $this->db->insert('student_fees_master', array(
                    'is_system' => 0,
                    'student_session_id' => $student_session->student_session_id,
                    'fee_session_group_id' => $fee_session_group->id,
                    'amount' => $annual_amount,
                    'is_active' => 'yes',
                ));
            } else {
                $this->db->where('id', $student_fee_master->id)->update('student_fees_master', array(
                    'amount' => $annual_amount,
                    'is_active' => 'yes',
                ));
            }

            if ($discount_id > 0) {
                $student_discount = $this->db->get_where('student_fees_discounts', array(
                    'student_session_id' => $student_session->student_session_id,
                    'fees_discount_id' => $discount_id,
                ), 1)->row();

                if (empty($student_discount)) {
                    $this->db->insert('student_fees_discounts', array(
                        'student_session_id' => $student_session->student_session_id,
                        'fees_discount_id' => $discount_id,
                        'status' => 'assigned',
                        'payment_id' => null,
                        'description' => 'Automatically assigned by seed migration',
                        'is_active' => 'yes',
                    ));
                } else {
                    $this->db->where('id', $student_discount->id)->update('student_fees_discounts', array(
                        'status' => 'assigned',
                        'is_active' => 'yes',
                    ));
                }
            }
        }
    }

    public function down()
    {
    }
}
