<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Migration_seed_fee_structure extends CI_Migration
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

    private function seedFeeType($type, $code)
    {
        $row = $this->db->get_where('feetype', array('code' => $code), 1)->row();
        if (!empty($row)) {
            return (int) $row->id;
        }

        $this->db->insert('feetype', array(
            'is_system' => 0,
            'feecategory_id' => null,
            'type' => $type,
            'code' => $code,
            'is_active' => 'yes',
            'description' => 'Seeded for testing',
            'nature' => '',
        ));
        return (int) $this->db->insert_id();
    }

    private function seedFeeGroup($name)
    {
        $row = $this->db->get_where('fee_groups', array('name' => $name), 1)->row();
        if (!empty($row)) {
            return (int) $row->id;
        }

        $this->db->insert('fee_groups', array(
            'name' => $name,
            'is_system' => 0,
            'description' => 'Seeded fee group',
            'nature' => '',
            'is_active' => 'yes',
        ));
        return (int) $this->db->insert_id();
    }

    private function seedFeeSessionGroup($fee_group_id, $session_id)
    {
        $row = $this->db->get_where('fee_session_groups', array(
            'fee_groups_id' => $fee_group_id,
            'session_id' => $session_id,
        ), 1)->row();

        if (!empty($row)) {
            return (int) $row->id;
        }

        $this->db->insert('fee_session_groups', array(
            'fee_groups_id' => $fee_group_id,
            'session_id' => $session_id,
            'is_active' => 'yes',
        ));
        return (int) $this->db->insert_id();
    }

    public function up()
    {
        $session_id = $this->currentSessionId();
        if ($session_id <= 0) {
            return;
        }

        $tuition_type_id = $this->seedFeeType('Seed Tuition Fee', 'SEED-TUITION');
        $admission_type_id = $this->seedFeeType('Seed Admission Fee', 'SEED-ADMISSION');

        $discount_row = $this->db->get_where('fees_discounts', array('code' => 'SEED-10P'), 1)->row();
        if (empty($discount_row)) {
            $this->db->insert('fees_discounts', array(
                'session_id' => $session_id,
                'name' => 'Seed 10 Percent Discount',
                'code' => 'SEED-10P',
                'type' => 'percentage',
                'percentage' => 10.00,
                'amount' => 0.00,
                'discount_limit' => 12,
                'expire_date' => null,
                'description' => 'Seed discount for all test students',
                'is_active' => 'yes',
            ));
            $discount_id = (int) $this->db->insert_id();
        } else {
            $discount_id = (int) $discount_row->id;
        }

        $classes = $this->db->like('class', 'Class ', 'after')->order_by('class_order', 'asc')->get('classes')->result();

        foreach ($classes as $class) {
            $class_number = (int) preg_replace('/[^0-9]/', '', (string) $class->class);
            $group_name = 'Seed Fee Group - Class ' . $class_number;
            $fee_group_id = $this->seedFeeGroup($group_name);
            $fee_session_group_id = $this->seedFeeSessionGroup($fee_group_id, $session_id);

            $tuition_amount = 1000.00 + ($class_number * 100.00);
            $admission_amount = 500.00;

            $tuition_master = $this->db->get_where('feemasters', array(
                'session_id' => $session_id,
                'feetype_id' => $tuition_type_id,
                'class_id' => $class->id,
            ), 1)->row();

            if (empty($tuition_master)) {
                $this->db->insert('feemasters', array(
                    'session_id' => $session_id,
                    'feetype_id' => $tuition_type_id,
                    'class_id' => $class->id,
                    'amount' => $tuition_amount,
                    'description' => 'Seed tuition fee for Class ' . $class_number,
                    'is_active' => 'yes',
                ));
            } else {
                $this->db->where('id', $tuition_master->id)->update('feemasters', array(
                    'amount' => $tuition_amount,
                    'is_active' => 'yes',
                ));
            }

            $admission_master = $this->db->get_where('feemasters', array(
                'session_id' => $session_id,
                'feetype_id' => $admission_type_id,
                'class_id' => $class->id,
            ), 1)->row();

            if (empty($admission_master)) {
                $this->db->insert('feemasters', array(
                    'session_id' => $session_id,
                    'feetype_id' => $admission_type_id,
                    'class_id' => $class->id,
                    'amount' => $admission_amount,
                    'description' => 'Seed admission fee for Class ' . $class_number,
                    'is_active' => 'yes',
                ));
            } else {
                $this->db->where('id', $admission_master->id)->update('feemasters', array(
                    'amount' => $admission_amount,
                    'is_active' => 'yes',
                ));
            }

            $fee_start_month = 4;
            for ($month = $fee_start_month; $month <= 15; $month++) {
                $year = 2025;
                $month_number = $month;
                if ($month > 12) {
                    $year = 2026;
                    $month_number = $month - 12;
                }
                $due_date = sprintf('%04d-%02d-05', $year, $month_number);

                $tuition_mapping = $this->db->get_where('fee_groups_feetype', array(
                    'fee_session_group_id' => $fee_session_group_id,
                    'fee_groups_id' => $fee_group_id,
                    'feetype_id' => $tuition_type_id,
                    'due_date' => $due_date,
                ), 1)->row();

                if (empty($tuition_mapping)) {
                    $this->db->insert('fee_groups_feetype', array(
                        'fee_session_group_id' => $fee_session_group_id,
                        'fee_groups_id' => $fee_group_id,
                        'feetype_id' => $tuition_type_id,
                        'duration' => 'monthly',
                        'start_month' => $month_number,
                        'session_id' => $session_id,
                        'amount' => $tuition_amount,
                        'fine_type' => 'none',
                        'due_date' => $due_date,
                        'grace_days' => 0,
                        'fine_percentage' => 0,
                        'fine_amount' => 0,
                        'fine_per_day' => 0,
                        'is_active' => 'yes',
                        'version_no' => 1,
                        'is_current' => 1,
                    ));
                }
            }

            $admission_due = '2025-04-05';
            $admission_mapping = $this->db->get_where('fee_groups_feetype', array(
                'fee_session_group_id' => $fee_session_group_id,
                'fee_groups_id' => $fee_group_id,
                'feetype_id' => $admission_type_id,
                'due_date' => $admission_due,
            ), 1)->row();

            if (empty($admission_mapping)) {
                $this->db->insert('fee_groups_feetype', array(
                    'fee_session_group_id' => $fee_session_group_id,
                    'fee_groups_id' => $fee_group_id,
                    'feetype_id' => $admission_type_id,
                    'duration' => 'one_time',
                    'start_month' => 4,
                    'session_id' => $session_id,
                    'amount' => $admission_amount,
                    'fine_type' => 'none',
                    'due_date' => $admission_due,
                    'grace_days' => 0,
                    'fine_percentage' => 0,
                    'fine_amount' => 0,
                    'fine_per_day' => 0,
                    'is_active' => 'yes',
                    'version_no' => 1,
                    'is_current' => 1,
                ));
            }

            $student_sessions = $this->db
                ->where('student_session.session_id', $session_id)
                ->where('student_session.class_id', $class->id)
                ->join('students', 'students.id = student_session.student_id')
                ->like('students.admission_no', 'SEED-C', 'after')
                ->get('student_session')
                ->result();

            foreach ($student_sessions as $student_session) {
                $student_fee_master = $this->db->get_where('student_fees_master', array(
                    'student_session_id' => $student_session->id,
                    'fee_session_group_id' => $fee_session_group_id,
                ), 1)->row();

                $annual_amount = $admission_amount + ($tuition_amount * 12);

                if (empty($student_fee_master)) {
                    $this->db->insert('student_fees_master', array(
                        'is_system' => 0,
                        'student_session_id' => $student_session->id,
                        'fee_session_group_id' => $fee_session_group_id,
                        'amount' => $annual_amount,
                        'is_active' => 'yes',
                    ));
                } else {
                    $this->db->where('id', $student_fee_master->id)->update('student_fees_master', array(
                        'amount' => $annual_amount,
                        'is_active' => 'yes',
                    ));
                }

                $student_discount = $this->db->get_where('student_fees_discounts', array(
                    'student_session_id' => $student_session->id,
                    'fees_discount_id' => $discount_id,
                ), 1)->row();

                if (empty($student_discount)) {
                    $this->db->insert('student_fees_discounts', array(
                        'student_session_id' => $student_session->id,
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
        $session_id = $this->currentSessionId();

        $student_sessions = $this->db
            ->select('student_session.id')
            ->join('students', 'students.id = student_session.student_id')
            ->like('students.admission_no', 'SEED-C', 'after')
            ->get('student_session')
            ->result();

        $student_session_ids = array();
        foreach ($student_sessions as $student_session) {
            $student_session_ids[] = (int) $student_session->id;
        }

        if (!empty($student_session_ids)) {
            $this->db->where_in('student_session_id', $student_session_ids)->delete('student_fees_discounts');
            $this->db->where_in('student_session_id', $student_session_ids)->delete('student_fees_master');
        }

        $fee_type_ids = $this->db
            ->where_in('code', array('SEED-TUITION', 'SEED-ADMISSION'))
            ->get('feetype')
            ->result();

        $type_ids = array();
        foreach ($fee_type_ids as $fee_type) {
            $type_ids[] = (int) $fee_type->id;
        }

        $fee_group_ids = $this->db
            ->like('name', 'Seed Fee Group - Class ', 'after')
            ->get('fee_groups')
            ->result();

        $group_ids = array();
        foreach ($fee_group_ids as $fee_group) {
            $group_ids[] = (int) $fee_group->id;
        }

        $session_group_ids = array();
        if (!empty($group_ids)) {
            $this->db->where_in('fee_groups_id', $group_ids)->delete('fee_groups_feetype');
            $session_groups = $this->db->where_in('fee_groups_id', $group_ids)->get('fee_session_groups')->result();
            foreach ($session_groups as $session_group) {
                $session_group_ids[] = (int) $session_group->id;
            }
            if (!empty($session_group_ids)) {
                $this->db->where_in('id', $session_group_ids)->delete('fee_session_groups');
            }
            $this->db->where_in('id', $group_ids)->delete('fee_groups');
        }

        if (!empty($type_ids)) {
            $this->db->where_in('feetype_id', $type_ids)->delete('feemasters');
        }

        $this->db->where('code', 'SEED-10P')->delete('fees_discounts');

        if (!empty($type_ids)) {
            $this->db->where_in('id', $type_ids)->delete('feetype');
        }
    }
}
