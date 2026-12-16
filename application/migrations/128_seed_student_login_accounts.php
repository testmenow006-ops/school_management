<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Migration_seed_student_login_accounts extends CI_Migration
{
    public function up()
    {
        $seed_students = $this->db
            ->like('admission_no', 'SEED-C', 'after')
            ->get('students')
            ->result();

        foreach ($seed_students as $student) {
            $student_user = $this->db
                ->where('role', 'student')
                ->where('user_id', $student->id)
                ->limit(1)
                ->get('users')
                ->row();

            if (empty($student_user)) {
                $this->db->insert('users', array(
                    'user_id' => $student->id,
                    'username' => (string) $student->id,
                    'password' => '123456',
                    'childs' => '',
                    'role' => 'student',
                    'lang_id' => 1,
                    'currency_id' => 0,
                    'verification_code' => '',
                    'login_token' => '',
                    'is_active' => 'yes',
                ));
            }
        }
    }

    public function down()
    {
        $seed_students = $this->db
            ->like('admission_no', 'SEED-C', 'after')
            ->get('students')
            ->result();

        foreach ($seed_students as $student) {
            $this->db
                ->where('role', 'student')
                ->where('user_id', $student->id)
                ->delete('users');
        }
    }
}
