<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Examresult_model extends CI_Model
{

    protected $current_session;
    public function __construct()
    {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    /**
     * This funtion takes id as a parameter and will fetch the record.
     * If id is not provided, then it will fetch all the records form the table.
     * @param int $id
     * @return mixed
     */
    public function get($id = null)
    {
        $this->db->select()->from('exam_results');
        if ($id != null) {
            $this->db->where('id', $id);
        } else {
            $this->db->order_by('id');
        }
        $query = $this->db->get();
        if ($id != null) {
            return $query->row_array();
        } else {
            return $query->result_array();
        }
    }

    /**
     * This function will delete the record based on the id
     * @param $id
     */
    public function remove($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('exam_results');
    }

    /**
     * This function will take the post data passed from the controller
     * If id is present, then it will do an update
     * else an insert. One function doing both add and edit.
     * @param $data
     */
    public function add($data)
    {
        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('exam_results', $data);
        } else {
            $this->db->insert('exam_results', $data);
            return $this->db->insert_id();
        }
    }

    public function add_exam_result($data)
    {
        $this->db->where('exam_schedule_id', $data['exam_schedule_id']);
        $this->db->where('student_id', $data['student_id']);
        $q      = $this->db->get('exam_results');
        $result = $q->row();
        if ($q->num_rows() > 0) {
            $this->db->where('id', $result->id);
            $this->db->update('exam_results', $data);
            if ($result->get_marks != $data['get_marks']) {
                return $result->id;
            }
        } else {
            $this->db->insert('exam_results', $data);
            $insert_id = $this->db->insert_id();
            return $insert_id;
        }
        return false;
    }

    public function get_exam_result($exam_schedule_id = null, $student_id = null)
    {
        $this->db->select()->from('exam_results');
        $this->db->where('exam_schedule_id', $exam_schedule_id);
        $this->db->where('student_id', $student_id);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            $obj             = new stdClass();
            $obj->attendence = 'pre';
            $obj->get_marks  = "0.00";
            return $obj;
        }
    }

    public function get_result($exam_schedule_id = null, $student_id = null)
    {
        $this->db->select()->from('exam_results');
        $this->db->where('exam_schedule_id', $exam_schedule_id);
        $this->db->where('student_id', $student_id);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {

        }
    }

    public function checkexamresultpreparebyexam($exam_id, $class_id, $section_id)
    {
        $query = $this->db->query("SELECT count(*) `counter` FROM `exam_results`,exam_schedules,student_session WHERE exam_results.exam_schedule_id=exam_schedules.id and student_session.student_id=exam_results.student_id and student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . " and exam_schedules.session_id=" . $this->db->escape($this->current_session) . " and exam_schedules.exam_id=" . $this->db->escape($exam_id));
        if ($query->num_rows() > 0) {
            return true;
        } else {
            return false;
        }
        return $query->result_array();
    }

    public function getStudentExamResultByStudent($exam_id, $student_id, $exam_schedule)
    {
        $sql = "SELECT exam_schedules.id as `exam_schedules_id`,exam_results.id as `exam_results_id`,exam_schedules.exam_id,exam_schedules.date_of_exam,exam_schedules.full_marks,exam_schedules.passing_marks,exam_results.student_id,exam_results.get_marks,students.firstname,students.middlename,students.lastname,students.guardian_phone,students.email ,exams.name as `exam_name` FROM `exam_schedules` INNER JOIN exams on exams.id=exam_schedules.exam_id INNER JOIN exam_results ON exam_results.exam_schedule_id=exam_schedules.id INNER JOIN students on students.id=exam_results.student_id WHERE exam_schedules.session_id =" . $this->db->escape($this->current_session) . " and exam_schedules.exam_id =" . $this->db->escape($exam_id) . " and exam_results.student_id =" . $this->db->escape($student_id) . " and exam_schedules.id in (" . $exam_schedule . ") ORDER BY `exam_results`.`id` ASC";

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function getExamResults($exam_id, $post_exam_group_id, $students)
    {
        $result           = array('exam_connection' => 0, 'students' => array(), 'exams' => array(), 'exam_connection_list' => array());
        $exam_connection  = false;
        $exam_connections = $this->examgroup_model->getExamGroupConnectionList($post_exam_group_id);
        if (!empty($exam_connections)) {
            $lastkey = key(array_slice($exam_connections, -1, 1, true));
            if ($exam_connections[$lastkey]->exam_group_class_batch_exams_id == $exam_id) {
                $exam_connection           = true;
                $result['exam_connection'] = 1;
            }
        }
        $result['exam_connection_list'] = $exam_connections;
        foreach ($students as $student_key => $student_value) {
            $student = $this->examstudent_model->getExamStudentByID($student_value);

            $student['exam_result'] = array();
            if ($exam_connection) {
                foreach ($exam_connections as $exam_connection_key => $exam_connection_value) {

                    $exam_group_class_batch_exam_student = $this->examstudent_model->getStudentByExamAndStudentID($student['student_id'], $exam_connection_value->exam_group_class_batch_exams_id);
                    if (!empty($exam_group_class_batch_exam_student)) {

                        $exam = $this->examgroup_model->getExamByID($exam_connection_value->exam_group_class_batch_exams_id);

                        $student['exam_result']['exam_roll_no_' . $exam_connection_value->exam_group_class_batch_exams_id] = $student['roll_no'];

                        $student['exam_result']['exam_result_' . $exam_connection_value->exam_group_class_batch_exams_id] = $this->getStudentResultByExam($exam_connection_value->exam_group_class_batch_exams_id, $exam_group_class_batch_exam_student->id);

                        $result['exams']['exam_' . $exam_connection_value->exam_group_class_batch_exams_id] = $exam;
                    }

                }
                $result['students'][] = $student;
            } else {
                $student['exam_roll_no'] = $student['roll_no'];
                $student['exam_result']  = $this->getStudentResultByExam($exam_id, $student['id']);
                $result['students'][]    = $student;
            }
        }

        return $result;
    }

    public function updaterank($update_array, $exam_group_class_batch_exam_id)
    {
        if (!empty($update_array)) {
            $data_update = array('is_rank_generated' => 1);
            $this->db->where('id', $exam_group_class_batch_exam_id);
            $this->db->update('exam_group_class_batch_exams', $data_update);
            $this->db->update_batch('exam_group_class_batch_exam_students', $update_array, 'id');
        }
    }

    public function getStudentResultByExam($exam_id, $student_id)
    {
        $has_grade_col = $this->db->field_exists('grade', 'exam_group_exam_results');
        $grade_select  = $has_grade_col
            ? "IFNULL(exam_group_exam_results.grade,'') as `grade`,"
            : "'' as `grade`,";

        $sql   = "SELECT exam_group_class_batch_exam_subjects.*,exam_group_exam_results.id as `exam_group_exam_results_id`,exam_group_exam_results.attendence,exam_group_exam_results.get_marks," . $grade_select . "exam_group_exam_results.note,subjects.name,subjects.code,subjects.type as `subject_type`,exam_group_class_batch_exam_students.rank FROM `exam_group_class_batch_exam_subjects` inner JOIN exam_group_exam_results on exam_group_exam_results.exam_group_class_batch_exam_subject_id=exam_group_class_batch_exam_subjects.id INNER JOIN exam_group_class_batch_exam_students on exam_group_exam_results.exam_group_class_batch_exam_student_id=exam_group_class_batch_exam_students.id and exam_group_class_batch_exam_students.id=" . $this->db->escape($student_id) . " INNER JOIN subjects on subjects.id=exam_group_class_batch_exam_subjects.subject_id WHERE exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id=" . $this->db->escape($exam_id);
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function getStudentExamResults($exam_id, $post_exam_group_id, $exam_group_class_batch_exam_student_id, $student_id)
    {
        $student          = $this->examstudent_model->getExamStudentByID($exam_group_class_batch_exam_student_id);
        $result           = array('student' => $student, 'exam_connection' => 0, 'result' => array(), 'exams' => array(), 'exam_connection_list' => array());
        $exam_connection  = false;
        $exam_connections = $this->examgroup_model->getExamGroupConnectionList($post_exam_group_id);
        if (!empty($exam_connections)) {
            $lastkey = key(array_slice($exam_connections, -1, 1, true));
            if ($exam_connections[$lastkey]->exam_group_class_batch_exams_id == $exam_id) {
                $exam_connection           = true;
                $result['exam_connection'] = 1;
            }
        }
        $result['exam_connection_list'] = $exam_connections;
        if ($exam_connection) {
            $new_array = array();

            foreach ($exam_connections as $exam_connection_key => $exam_connection_value) {

                $exam_group_class_batch_exam_student = $this->examstudent_model->getStudentByExamAndStudentID($student_id, $exam_connection_value->exam_group_class_batch_exams_id);

                $exam = $this->examgroup_model->getExamByID($exam_connection_value->exam_group_class_batch_exams_id);

                if (!empty($exam_group_class_batch_exam_student->id)) {

                    $result['exam_result']['exam_roll_no_' . $exam_connection_value->exam_group_class_batch_exams_id] = $student['roll_no'];
                    $result['exam_result']['exam_result_' . $exam_connection_value->exam_group_class_batch_exams_id]
                    = $this->getStudentResultByExam($exam_connection_value->exam_group_class_batch_exams_id, $exam_group_class_batch_exam_student->id);

                }
                $result['exams']['exam_' . $exam_connection_value->exam_group_class_batch_exams_id] = $exam;
            }

        } else {

            $result['exam_connection_list']    = $exam_connections;
            $result['student']['exam_roll_no'] = $student['roll_no'];
            $result['result']                  = $this->getStudentResultByExam($exam_id, $exam_group_class_batch_exam_student_id);
        }

        return $result;
    }

    /**
     * Retrieve consolidated marksheet data across all active, published,
     * numeric-marks-eligible exams for a student in a session.
     *
     * @param int      $student_id
     * @param int|null $session_id
     * @param int|null $student_session_id
     * @return array|null
     */
    public function getConsolidatedStudentMarksheet($student_id, $session_id = null, $student_session_id = null)
    {
        $student_id         = (int) $student_id;
        $session_id         = (int) $session_id;
        $student_session_id = (int) $student_session_id;

        if ($student_id <= 0) {
            return null;
        }

        $this->db->select(
            'student_session.id as student_session_id, student_session.session_id, student_session.class_id, ' .
            'student_session.section_id, students.roll_no as student_roll_no, ' .
            'students.id as student_id, students.admission_no, students.firstname, students.middlename, students.lastname, ' .
            'classes.class, sections.section, sessions.session'
        );
        $this->db->from('student_session');
        $this->db->join('students', 'students.id = student_session.student_id');
        $this->db->join('classes', 'classes.id = student_session.class_id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('sessions', 'sessions.id = student_session.session_id');
        $this->db->where('student_session.student_id', $student_id);

        if ($student_session_id > 0) {
            $this->db->where('student_session.id', $student_session_id);
        } elseif ($session_id > 0) {
            $this->db->where('student_session.session_id', $session_id);
        } else {
            $this->db->where('student_session.session_id', (int) $this->current_session);
        }

        $query = $this->db->limit(1)->get();
        if ($query === false) {
            $db_err = $this->db->error();
            throw new \RuntimeException('Database query failed in getConsolidatedStudentMarksheet: ' . ($db_err['message'] ?? 'unknown error'));
        }
        $student_row = $query->row_array();
        if (empty($student_row)) {
            return null;
        }

        $resolved_student_session_id = (int) $student_row['student_session_id'];
        $resolved_session_id         = (int) $student_row['session_id'];

        $eligible_types = array(
            'basic_system',
            'coll_grade_system',
            'average_passing',
            'activity_based_class_1_2',
            'marks_grades_remarks_class_3_5',
            'subject_marks_grades_remarks_class_3_5',
            'pre_secondary_marksheet',
            'secondary_marksheet_percentage',
            'senior_secondary_marksheet',
        );

        $exams_sql = "SELECT ebes.id as `exam_student_id`, ebes.roll_no as `exam_roll_no`, " .
            "ebe.id as `exam_id`, ebe.exam as `exam_name`, ebe.exam_group_id, ebe.use_exam_roll_no, " .
            "eg.name as `exam_group_name`, eg.exam_type " .
            "FROM `exam_group_class_batch_exam_students` ebes " .
            "INNER JOIN `exam_group_class_batch_exams` ebe ON ebe.id = ebes.exam_group_class_batch_exam_id " .
            "INNER JOIN `exam_groups` eg ON eg.id = ebe.exam_group_id " .
            "WHERE ebes.student_session_id = " . $this->db->escape($resolved_student_session_id) . " " .
            "AND ebe.session_id = " . $this->db->escape($resolved_session_id) . " " .
            "AND ebe.is_active = 1 AND ebe.is_publish = 1 " .
            "ORDER BY ebe.date_from ASC, ebe.id ASC";
        $raw_exams = $this->db->query($exams_sql)->result();

        $eligible_exams   = array();
        $exam_ids         = array();
        $group_exam_count = array();
        foreach ($raw_exams as $ex) {
            $norm_type = strtolower(trim((string) ($ex->exam_type ?? '')));
            if (!in_array($norm_type, $eligible_types, true)) {
                continue;
            }
            $ex_id = (int) $ex->exam_id;
            if (!isset($eligible_exams[$ex_id])) {
                $eligible_exams[$ex_id] = $ex;
                $exam_ids[]             = $ex_id;
                $gid                    = (int) $ex->exam_group_id;
                $group_exam_count[$gid] = ($group_exam_count[$gid] ?? 0) + 1;
            }
        }

        $exam_columns = array();
        foreach ($eligible_exams as $ex_id => $ex) {
            $gid   = (int) $ex->exam_group_id;
            $label = trim((string) ($ex->exam_group_name ?? ''));
            if ($label === '') {
                $label = trim((string) ($ex->exam_name ?? 'Exam #' . $ex_id));
            } elseif (($group_exam_count[$gid] ?? 0) > 1 && trim((string) $ex->exam_name) !== '') {
                $label .= ' (' . trim((string) $ex->exam_name) . ')';
            }
            $exam_columns[$ex_id] = array(
                'exam_id'         => $ex_id,
                'exam_group_id'   => $gid,
                'label'           => $label,
                'exam_type'       => (string) $ex->exam_type,
                'exam_student_id' => (int) $ex->exam_student_id,
            );
        }

        $format_num = function ($val) {
            $str = number_format((float) $val, 2, '.', '');
            return rtrim(rtrim($str, '0'), '.');
        };

        $theory_subjects    = array();
        $practical_subjects = array();
        $other_subjects     = array();
        $cells              = array();
        $cell_meta          = array();

        if (!empty($exam_ids)) {
            $escaped_exam_ids = implode(',', array_map('intval', $exam_ids));
            $rows_sql         = "SELECT ebesub.id as `exam_subject_id`, ebesub.exam_group_class_batch_exams_id as `exam_id`, " .
                "ebesub.subject_id, ebesub.max_marks, ebesub.min_marks, " .
                "s.name as `subject_name`, s.code as `subject_code`, s.type as `subject_type`, " .
                "eer.attendence, eer.get_marks " .
                "FROM `exam_group_class_batch_exam_subjects` ebesub " .
                "INNER JOIN `subjects` s ON s.id = ebesub.subject_id " .
                "INNER JOIN `exam_group_class_batch_exam_students` ebes " .
                "ON ebes.exam_group_class_batch_exam_id = ebesub.exam_group_class_batch_exams_id " .
                "AND ebes.student_session_id = " . $this->db->escape($resolved_student_session_id) . " " .
                "LEFT JOIN `exam_group_exam_results` eer " .
                "ON eer.exam_group_class_batch_exam_subject_id = ebesub.id " .
                "AND eer.exam_group_class_batch_exam_student_id = ebes.id " .
                "WHERE ebesub.exam_group_class_batch_exams_id IN (" . $escaped_exam_ids . ") " .
                "ORDER BY ebesub.id ASC";
            $subject_rows = $this->db->query($rows_sql)->result();

            foreach ($subject_rows as $r) {
                $sub_id   = (int) $r->subject_id;
                $ex_id    = (int) $r->exam_id;
                $sub_type = strtolower(trim((string) ($r->subject_type ?? '')));
                $raw_name = trim((string) ($r->subject_name ?? ''));

                if ($raw_name === '') {
                    $display_name = '-';
                } elseif ($sub_type === 'theory') {
                    $display_name = $raw_name . ' (Theory)';
                } elseif ($sub_type === 'practical') {
                    $display_name = $raw_name . ' (Practical)';
                } else {
                    $display_name = $raw_name;
                }

                $sub_meta = array(
                    'subject_id'   => $sub_id,
                    'subject_name' => $display_name,
                    'subject_type' => $sub_type,
                );

                if ($sub_type === 'theory') {
                    if (!isset($theory_subjects[$sub_id])) {
                        $theory_subjects[$sub_id] = $sub_meta;
                    }
                } elseif ($sub_type === 'practical') {
                    if (!isset($practical_subjects[$sub_id])) {
                        $practical_subjects[$sub_id] = $sub_meta;
                    }
                } else {
                    if (!isset($other_subjects[$sub_id])) {
                        $other_subjects[$sub_id] = $sub_meta;
                    }
                }

                $attendence = strtolower(trim((string) ($r->attendence ?? '')));
                $raw_marks  = $r->get_marks;
                $max_marks  = $r->max_marks;
                $min_marks  = $r->min_marks;
                $valid_max  = (is_numeric($max_marks) && (float) $max_marks > 0) ? (float) $max_marks : null;
                $valid_min  = (is_numeric($min_marks) && (float) $min_marks > 0) ? (float) $min_marks : null;

                if ($attendence === 'absent') {
                    $cell_display = 'ABS';
                    $meta_entry   = array('status' => 'absent', 'obtained' => null, 'max' => $valid_max, 'min' => $valid_min);
                } elseif ($raw_marks !== null && $raw_marks !== '' && is_numeric($raw_marks) && $valid_max !== null) {
                    $obt_val      = (float) $raw_marks;
                    $cell_display = $format_num($obt_val) . '/' . $format_num($valid_max);
                    $meta_entry   = array('status' => 'present', 'obtained' => $obt_val, 'max' => $valid_max, 'min' => $valid_min);
                } else {
                    $cell_display = '-';
                    $meta_entry   = array('status' => 'pending', 'obtained' => null, 'max' => $valid_max, 'min' => $valid_min);
                }

                if (!isset($cells[$sub_id][$ex_id])) {
                    $cells[$sub_id][$ex_id]     = $cell_display;
                    $cell_meta[$sub_id][$ex_id] = $meta_entry;
                }
            }
        }

        // Resolve configured grade bands from eligible exam types (prefer latest exam with configured grades)
        $grade_bands     = array();
        $grade_exam_type = '';
        if (!empty($exam_columns)) {
            $rev_cols = array_reverse($exam_columns);
            foreach ($rev_cols as $col) {
                $cand_type = trim((string) ($col['exam_type'] ?? ''));
                if ($cand_type !== '') {
                    $cand_grades = $this->grade_model->getByExamType($cand_type);
                    if (!empty($cand_grades)) {
                        $grade_bands     = $cand_grades;
                        $grade_exam_type = $cand_type;
                        break;
                    }
                }
            }
        }

        $resolve_grade = function ($pct) use ($grade_bands) {
            if ($pct === null || !is_numeric($pct) || empty($grade_bands)) {
                return '-';
            }
            $pct_val = (int) floor(round((float) $pct, 6));
            foreach ($grade_bands as $g) {
                $g_from = is_object($g) ? ($g->mark_from ?? null) : ($g['mark_from'] ?? null);
                $g_upto = is_object($g) ? ($g->mark_upto ?? null) : ($g['mark_upto'] ?? null);
                $g_name = is_object($g) ? ($g->name ?? '') : ($g['name'] ?? '');
                if (is_numeric($g_from) && is_numeric($g_upto)) {
                    $upper = max((float) $g_from, (float) $g_upto);
                    $lower = min((float) $g_from, (float) $g_upto);
                    if ($pct_val >= $lower && $pct_val <= $upper) {
                        $name = trim((string) $g_name);
                        return ($name !== '') ? $name : '-';
                    }
                }
            }
            return '-';
        };

        $ordered_subjects = array_merge(
            array_values($theory_subjects),
            array_values($practical_subjects),
            array_values($other_subjects)
        );

        $overall_max_sum     = 0.0;
        $overall_obt_sum     = 0.0;
        $has_overall_max     = false;
        $has_overall_present = false;
        $has_overall_absent  = false;
        $has_overall_pending = false;
        $overall_failed      = false;

        foreach ($ordered_subjects as &$sub_ref) {
            $sid             = (int) $sub_ref['subject_id'];
            $sub_max_sum     = 0.0;
            $sub_obt_sum     = 0.0;
            $sub_has_max     = false;
            $sub_has_present = false;
            $sub_has_absent  = false;
            $sub_has_pending = false;

            foreach ($exam_columns as $ex_id => $col) {
                if (!isset($cell_meta[$sid][$ex_id])) {
                    continue;
                }
                $m = $cell_meta[$sid][$ex_id];
                if ($m['max'] !== null) {
                    $sub_max_sum     += $m['max'];
                    $sub_has_max      = true;
                    $overall_max_sum += $m['max'];
                    $has_overall_max  = true;
                }
                if ($m['status'] === 'present' && $m['obtained'] !== null) {
                    $sub_obt_sum         += $m['obtained'];
                    $sub_has_present      = true;
                    $overall_obt_sum     += $m['obtained'];
                    $has_overall_present  = true;

                    if ($m['min'] !== null && (float) $m['obtained'] < (float) $m['min']) {
                        $overall_failed = true;
                    }
                } elseif ($m['status'] === 'absent') {
                    $sub_has_absent     = true;
                    $has_overall_absent = true;
                    $overall_failed     = true;
                } else {
                    $sub_has_pending     = true;
                    $has_overall_pending = true;
                }
            }

            if ($sub_has_present) {
                $sub_ref['total_obtained'] = $format_num($sub_obt_sum);
            } elseif ($sub_has_absent) {
                $sub_ref['total_obtained'] = 'ABS';
            } else {
                $sub_ref['total_obtained'] = '-';
            }

            if (!$sub_has_absent && !$sub_has_pending && $sub_has_present && $sub_has_max && $sub_max_sum > 0) {
                $sub_pct          = ($sub_obt_sum * 100) / $sub_max_sum;
                $sub_ref['grade'] = $resolve_grade($sub_pct);
            } else {
                $sub_ref['grade'] = '-';
            }
        }
        unset($sub_ref);

        $overall_max_display = $has_overall_max ? $format_num($overall_max_sum) : '-';
        $overall_obt_display = $has_overall_present ? $format_num($overall_obt_sum) : ($has_overall_absent ? 'ABS' : '-');
        if ($has_overall_max && $has_overall_present && $overall_max_sum > 0) {
            $overall_pct_val     = ($overall_obt_sum * 100) / $overall_max_sum;
            $overall_pct_display = number_format($overall_pct_val, 2) . '%';
            $overall_grade       = (!$has_overall_absent && !$has_overall_pending) ? $resolve_grade($overall_pct_val) : '-';
        } else {
            $overall_pct_display = '-';
            $overall_grade       = '-';
        }

        $overall_result = $overall_failed ? 'FAIL' : 'PASS';

        return array(
            'student'  => $student_row,
            'exams'    => array_values($exam_columns),
            'subjects' => $ordered_subjects,
            'cells'    => $cells,
            'summary'  => array(
                'overall_max'        => $overall_max_display,
                'overall_obtained'   => $overall_obt_display,
                'overall_percentage' => $overall_pct_display,
                'overall_grade'      => $overall_grade,
                'overall_result'     => $overall_result,
                'grade_exam_type'    => $grade_exam_type,
            ),
        );
    }

}