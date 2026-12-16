<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Migration_seed_classes_sections_students extends CI_Migration
{
    public function up()
    {
        $session_id = null;
        $sch_settings = $this->db->limit(1)->get('sch_settings')->row();
        if (!empty($sch_settings) && !empty($sch_settings->session_id)) {
            $session_id = (int) $sch_settings->session_id;
        }
        if (!$session_id) {
            $active_session = $this->db
                ->where('is_active', 'yes')
                ->order_by('id', 'desc')
                ->limit(1)
                ->get('sessions')
                ->row();
            $session_id = !empty($active_session) ? (int) $active_session->id : null;
        }
        if (!$session_id) {
            $latest_session = $this->db->order_by('id', 'desc')->limit(1)->get('sessions')->row();
            $session_id = !empty($latest_session) ? (int) $latest_session->id : null;
        }
        if (!$session_id) {
            return;
        }

        $section_ids = array();
        foreach (array('A', 'B', 'C') as $section_name) {
            $row = $this->db->get_where('sections', array('section' => $section_name), 1)->row();
            if (empty($row)) {
                $this->db->insert('sections', array(
                    'section' => $section_name,
                    'is_active' => 'yes',
                ));
                $section_id = (int) $this->db->insert_id();
            } else {
                $section_id = (int) $row->id;
                if (($row->is_active ?? 'no') !== 'yes') {
                    $this->db->where('id', $section_id)->update('sections', array('is_active' => 'yes'));
                }
            }
            $section_ids[$section_name] = $section_id;
        }

        for ($class_number = 1; $class_number <= 12; $class_number++) {
            $class_name = 'Class ' . $class_number;
            $row = $this->db->get_where('classes', array('class' => $class_name), 1)->row();
            if (empty($row)) {
                $this->db->insert('classes', array(
                    'class' => $class_name,
                    'is_active' => 'yes',
                    'class_order' => 100 + $class_number,
                ));
                $class_id = (int) $this->db->insert_id();
            } else {
                $class_id = (int) $row->id;
                if (($row->is_active ?? 'no') !== 'yes') {
                    $this->db->where('id', $class_id)->update('classes', array('is_active' => 'yes'));
                }
            }

            foreach ($section_ids as $section_name => $section_id) {
                $class_section = $this->db->get_where('class_sections', array(
                    'class_id' => $class_id,
                    'section_id' => $section_id,
                ), 1)->row();

                if (empty($class_section)) {
                    $this->db->insert('class_sections', array(
                        'class_id' => $class_id,
                        'section_id' => $section_id,
                        'is_active' => 'yes',
                    ));
                } elseif (($class_section->is_active ?? 'no') !== 'yes') {
                    $this->db->where('id', $class_section->id)->update('class_sections', array('is_active' => 'yes'));
                }

                for ($student_number = 1; $student_number <= 2; $student_number++) {
                    $class_code = str_pad((string) $class_number, 2, '0', STR_PAD_LEFT);
                    $student_code = str_pad((string) $student_number, 2, '0', STR_PAD_LEFT);
                    $admission_no = 'SEED-C' . $class_code . '-' . $section_name . '-' . $student_code;

                    $student = $this->db->get_where('students', array('admission_no' => $admission_no), 1)->row();
                    if (empty($student)) {
                        $this->db->insert('students', array(
                            'parent_id' => 0,
                            'admission_no' => $admission_no,
                            'roll_no' => 'C' . $class_code . '-' . $section_name . '-' . $student_code,
                            'admission_date' => date('Y-m-d'),
                            'firstname' => 'Student',
                            'middlename' => $class_code,
                            'lastname' => $section_name . $student_code,
                            'rte' => 'No',
                            'mobileno' => '90000' . $class_code . $section_name . $student_code,
                            'email' => strtolower($admission_no) . '@example.local',
                            'dob' => '2015-01-01',
                            'gender' => ($student_number === 1) ? 'Male' : 'Female',
                            'current_address' => 'Seed Address',
                            'permanent_address' => 'Seed Address',
                            'category_id' => '',
                            'blood_group' => '',
                            'guardian_is' => 'father',
                            'father_name' => 'Seed Father',
                            'father_phone' => '',
                            'mother_name' => 'Seed Mother',
                            'guardian_name' => 'Seed Guardian',
                            'guardian_relation' => 'Father',
                            'guardian_phone' => '',
                            'guardian_occupation' => '',
                            'guardian_address' => 'Seed Address',
                            'father_pic' => '',
                            'mother_pic' => '',
                            'guardian_pic' => '',
                            'height' => '',
                            'weight' => '',
                            'dis_reason' => 0,
                            'dis_note' => '',
                            'is_active' => 'yes',
                        ));
                        $student_id = (int) $this->db->insert_id();
                    } else {
                        $student_id = (int) $student->id;
                        if (($student->is_active ?? 'no') !== 'yes') {
                            $this->db->where('id', $student_id)->update('students', array('is_active' => 'yes'));
                        }
                    }

                    $student_session = $this->db->get_where('student_session', array(
                        'session_id' => $session_id,
                        'student_id' => $student_id,
                        'class_id' => $class_id,
                        'section_id' => $section_id,
                    ), 1)->row();

                    if (empty($student_session)) {
                        $this->db->insert('student_session', array(
                            'session_id' => $session_id,
                            'student_id' => $student_id,
                            'class_id' => $class_id,
                            'section_id' => $section_id,
                            'hostel_room_id' => null,
                            'vehroute_id' => null,
                            'route_pickup_point_id' => null,
                            'transport_fees' => 0,
                            'fees_discount' => 0,
                            'is_leave' => 0,
                            'is_active' => 'yes',
                            'is_alumni' => 0,
                            'default_login' => 0,
                        ));
                    } else {
                        $this->db->where('id', $student_session->id)->update('student_session', array(
                            'is_leave' => 0,
                            'is_active' => 'yes',
                            'is_alumni' => 0,
                        ));
                    }
                }
            }
        }
    }

    public function down()
    {
        $seed_admission_numbers = array();
        for ($class_number = 1; $class_number <= 12; $class_number++) {
            $class_code = str_pad((string) $class_number, 2, '0', STR_PAD_LEFT);
            foreach (array('A', 'B', 'C') as $section_name) {
                for ($student_number = 1; $student_number <= 2; $student_number++) {
                    $student_code = str_pad((string) $student_number, 2, '0', STR_PAD_LEFT);
                    $seed_admission_numbers[] = 'SEED-C' . $class_code . '-' . $section_name . '-' . $student_code;
                }
            }
        }

        $seed_students = $this->db->where_in('admission_no', $seed_admission_numbers)->get('students')->result();
        foreach ($seed_students as $student) {
            $this->db->where('student_id', $student->id)->delete('student_session');
        }
        $this->db->where_in('admission_no', $seed_admission_numbers)->delete('students');

        $seed_classes = $this->db->like('class', 'Class ', 'after')->get('classes')->result();
        foreach ($seed_classes as $class) {
            $this->db->where('class_id', $class->id)->delete('class_sections');
        }
        $this->db->like('class', 'Class ', 'after')->delete('classes');
    }
}
