<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Examgroup extends Admin_Controller
{
    public $exam_type            = array();
    public $attendence_exam      = array();
    private $sch_current_session = "";

    public function __construct()
    {
        parent::__construct();
        $this->load->library('encoding_lib');
        $this->load->library('mailsmsconf');
        $this->exam_type           = $this->config->item('exam_type');
        $this->sch_current_session = $this->setting_model->getCurrentSession();
        $this->attendence_exam     = $this->config->item('attendence_exam');
        $this->sch_setting_detail  = $this->setting_model->getSetting();
    }

    private function getAllowedExamTypes()
    {
        $allowed = array();
        if (!empty($this->exam_type) && is_array($this->exam_type)) {
            foreach ($this->exam_type as $k => $v) {
                $key_norm = strtolower((string) $k);
                $val_norm = strtolower((string) $v);
                if (
                    strpos($key_norm, 'college') !== false ||
                    strpos($val_norm, 'college') !== false ||
                    strpos($key_norm, 'average') !== false ||
                    strpos($val_norm, 'average passing') !== false
                ) {
                    continue;
                }
                $allowed[$k] = $v;
            }
        }
        return $allowed;
    }

    private function isSchoolGradingType($type_value)
    {
        $norm = strtolower(trim((string) $type_value));
        return (
            $norm === 'school_grade' ||
            $norm === 'school_based_grading' ||
            $norm === 'grading' ||
            (strpos($norm, 'school') !== false && strpos($norm, 'grade') !== false)
        );
    }

    private function normalizeExamGroupRow($row)
    {
        if (empty($row)) {
            return null;
        }
        if (is_array($row)) {
            $row = isset($row[0]) ? $row[0] : (object) $row;
        }
        return is_object($row) ? $row : null;
    }

    public function exportformat()
    {
        $this->load->helper('download');
        $filepath = "./backend/import/import_marks_sample_file.csv";
        $data     = file_get_contents($filepath);
        $name     = 'import_marks_sample_file.csv';
        force_download($name, $data);
    }

    public function uploadfile()
    {
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('file', $this->lang->line('image'), 'callback_handle_upload');
        if ($this->form_validation->run() == false) {
            $data = array(
                'file' => form_error('file'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {
            $return_array = array();
            if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                $fileName = $_FILES["file"]["tmp_name"];
                if (isset($_FILES["file"]) && !empty($_FILES['file']['name']) && $_FILES["file"]["size"] > 0) {
                    $file = fopen($fileName, "r");
                    $flag = true;
                    while (($column = fgetcsv($file, 10000, ",")) !== false) {
                        if ($flag) {
                            $flag = false;
                            continue;
                        }
                        if (trim($column['0']) != "" && trim($column['1']) != "" && trim($column['2']) != "") {
                            $return_array[] = json_encode(
                                array(
                                    'adm_no'     => $column['0'],
                                    'attendence' => $column['1'],
                                    'marks'      => number_format($column['2'], 2, '.', ''),
                                    'note'       => $this->encoding_lib->toUTF8($column['3']),
                                )
                            );
                        }
                    }
                }
                $array = array('status' => '1', 'error' => '', 'student_marks' => $return_array);
                echo json_encode($array);
            }
        }
    }

    public function handle_upload()
    {
        $image_validate = $this->config->item('csv_validate');
        if (isset($_FILES["file"]) && !empty($_FILES['file']['name']) && $_FILES["file"]["size"] > 0) {
            $file_type         = $_FILES["file"]['type'];
            $file_size         = $_FILES["file"]["size"];
            $file_name         = $_FILES["file"]["name"];
            $allowed_extension = $image_validate['allowed_extension'];
            $ext               = pathinfo($file_name, PATHINFO_EXTENSION);
            $allowed_mime_type = $image_validate['allowed_mime_type'];
            $finfo             = finfo_open(FILEINFO_MIME_TYPE);
            $mtype             = finfo_file($finfo, $_FILES['file']['tmp_name']);
            finfo_close($finfo);
            if (!in_array($mtype, $allowed_mime_type)) {
                $this->form_validation->set_message('handle_upload', $this->lang->line('file_type_not_allowed'));
                return false;
            }
            if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                $this->form_validation->set_message('handle_upload', $this->lang->line('extension_not_allowed'));
                return false;
            }
            if ($file_size > $image_validate['upload_size']) {
                $this->form_validation->set_message('handle_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($image_validate['upload_size'] / 1048576, 2) . " MB");
                return false;
            }
            return true;
        } else {
            $this->form_validation->set_message('handle_upload', $this->lang->line('the_file_field_is_required'));
            return false;
        }
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('exam_group', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examgroup');
        $allowed_types    = $this->getAllowedExamTypes();
        $data['examType'] = $allowed_types;
        $data['classlist'] = $this->class_model->get();
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|integer|xss_clean');
        $this->form_validation->set_rules('exam_type', $this->lang->line('exam_type'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
        } else {
            $posted_type = $this->input->post('exam_type');
            if (!array_key_exists($posted_type, $allowed_types)) {
                $data['error_message'] = $this->lang->line('invalid_input');
            } else {
                $class_id  = (int) $this->input->post('class_id');
                $class_row = $this->db->select('id, class')->where('id', $class_id)->get('classes')->row();
                if (empty($class_row)) {
                    $data['error_message'] = $this->lang->line('invalid_input');
                } else {
                    $existing_group = $this->db
                        ->where('class_id', (int) $class_row->id)
                        ->order_by('id', 'asc')
                        ->get('exam_groups')
                        ->row();
                    $group_data = array(
                        'name'        => $class_row->class,
                        'class_id'    => (int) $class_row->id,
                        'exam_type'   => $posted_type,
                        'description' => $this->input->post('description'),
                    );
                    if (!empty($existing_group)) {
                        $group_data['id'] = (int) $existing_group->id;
                        $message = $this->lang->line('update_message');
                    } else {
                        $group_data['is_active'] = 0;
                        $message = $this->lang->line('success_message');
                    }
                    $this->examgroup_model->add($group_data);
                    $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $message . '</div>');
                    redirect('admin/examgroup/index');
                }
            }
        }
        $examgroup_result      = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examgroup/examgroupList', $data);
        $this->load->view('layout/footer', $data);
    }

    public function getExamByExamgroup()
    {
        $exam_group_id = $this->input->post('exam_group_id');
        $include_all   = ($this->input->post('include_all') === '1');
        $data          = $this->examgroup_model->getExamByExamGroup($exam_group_id, !$include_all);
        echo json_encode($data);
    }

    public function deleteExam()
    {
        $data['title'] = 'deleteExam';
        $id            = $this->input->post('id');
        if (!$this->examgroup_model->delete_exam($id)) {
            echo json_encode(array('status' => 0, 'message' => $this->lang->line('something_went_wrong')));
        } else {
            echo json_encode(array('status' => 1, 'message' => $this->lang->line('record_deleted_successfully')));
        }
    }

    public function exam($id)
    {
        $data                    = array();
        $data['examgroupDetail'] = $this->examgroup_model->getExamByID($id);
        $data['exam_subjects']   = $this->batchsubject_model->getExamSubjects($id);
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        $session                 = $this->session_model->get();
        $data['sessionlist']     = $session;
        $data['current_session'] = $this->sch_current_session;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examgroup/exam', $data);
        $this->load->view('layout/footer', $data);
    }

    public function examresult($id)
    {
        $data = array();
        $data['id']        = $id;
        $class             = $this->class_model->get();
        $data['classlist'] = $class;
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $exam_subject_id                                = $this->input->post('exam_group_class_batch_exam_subject_id');
            $class_id                                       = $this->input->post('class_id');
            $batch_id                                       = $this->input->post('batch_id');
            $data['class_id']                               = $this->input->post('class_id');
            $data['batch_id']                               = $this->input->post('batch_id');
            $data['exam_group_class_batch_exam_subject_id'] = $this->input->post('exam_group_class_batch_exam_subject_id');
            $data['exam_subjects'] = $this->batchsubject_model->getExamSubjects($id);
            $resultlist            = $this->batchsubject_model->examGroupExamResult($class_id, $batch_id, $id);
            $data['resultlist'] = $resultlist;
        }
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examgroup/examresult', $data);
        $this->load->view('layout/footer', $data);
    }

    public function addmark($id)
    {
        $data = array();
        $data['exam_subjects'] = $this->batchsubject_model->getExamSubjects($id);
        $data['id']            = $id;
        $class                 = $this->class_model->get();
        $data['classlist']     = $class;
        $session               = $this->session_model->get();
        $data['sessionlist']   = $session;
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $exam_subject_id                                = $this->input->post('exam_group_class_batch_exam_subject_id');
            $data['exam_group_class_batch_exam_subject_id'] = $this->input->post('exam_group_class_batch_exam_subject_id');
            $class_id                                       = $this->input->post('class_id');
            $section_id                                     = $this->input->post('section_id');
            $session_id                                     = $this->input->post('session_id');
            $data['class_id']                               = $this->input->post('class_id');
            $data['section_id']                             = $this->input->post('section_id');
            $data['session_id']                             = $this->input->post('session_id');
            $resultlist                                     = $this->examgroupstudent_model->examGroupSubjectResult($exam_subject_id, $class_id, $section_id, $session_id);
            $subject_detail                                 = $this->batchsubject_model->getExamSubject($exam_subject_id);
            $data['subject_detail']                         = $subject_detail;
            $data['attendence_exam']                        = $this->attendence_exam;
            $data['resultlist']                             = $resultlist;
        }
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examgroup/addmark', $data);
        $this->load->view('layout/footer', $data);
    }

    public function delete($id)
    {
        if (!$this->rbac->hasPrivilege('exam_group', 'can_delete')) {
            access_denied();
        }
        $this->examgroup_model->remove($id);
        redirect('admin/examgroup');
    }

    public function edit($id)
    {
        if (!$this->rbac->hasPrivilege('exam_group', 'can_edit')) {
            access_denied();
        }
        $data['id']            = $id;
        $examgroup             = $this->examgroup_model->get($id);
        $data['examgroup']     = $examgroup;
        $data['classlist']     = $this->class_model->get();
        $allowed_types         = $this->getAllowedExamTypes();
        $data['examType']      = $allowed_types;
        $examgroup_result      = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|integer|xss_clean');
        $this->form_validation->set_rules('exam_type', $this->lang->line('exam_type'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/examgroup/examgroupEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $posted_type = $this->input->post('exam_type');
            if (!array_key_exists($posted_type, $allowed_types)) {
                $data['error_message'] = $this->lang->line('invalid_input');
                $this->load->view('layout/header', $data);
                $this->load->view('admin/examgroup/examgroupEdit', $data);
                $this->load->view('layout/footer', $data);
                return;
            }
            $class_id  = (int) $this->input->post('class_id');
            $class_row = $this->db->select('id, class')->where('id', $class_id)->get('classes')->row();
            if (empty($class_row)) {
                $data['error_message'] = $this->lang->line('invalid_input');
                $this->load->view('layout/header', $data);
                $this->load->view('admin/examgroup/examgroupEdit', $data);
                $this->load->view('layout/footer', $data);
                return;
            }
            $duplicate_group = $this->db
                ->where('class_id', (int) $class_row->id)
                ->where('id !=', (int) $id)
                ->get('exam_groups')
                ->row();
            if (!empty($duplicate_group)) {
                $data['error_message'] = 'This class already has an exam group.';
                $this->load->view('layout/header', $data);
                $this->load->view('admin/examgroup/examgroupEdit', $data);
                $this->load->view('layout/footer', $data);
                return;
            }
            $update_data = array(
                'id'          => (int) $id,
                'name'        => $class_row->class,
                'class_id'    => (int) $class_row->id,
                'exam_type'   => $posted_type,
                'description' => $this->input->post('description'),
            );
            $this->examgroup_model->add($update_data);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
            redirect('admin/examgroup/index');
        }
    }

    public function getByClassSection()
    {
        $section_id = $this->input->post('section_id');
        $data       = $this->examgroup_model->getStudentBatch($section_id);
        echo json_encode($data);
    }

    public function addexam($id)
    {
        if (!$this->rbac->hasPrivilege('exam', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examgroup');
        $data['title']      = 'Add Batch';
        $data['title_list'] = 'Recent Batch';
        $class               = $this->class_model->get();
        $data['classlist']   = $class;
        $data['examType']    = $this->exam_type;
        $session             = $this->session_model->get();
        $data['sessionlist'] = $session;
        $subjectlist         = $this->subject_model->get();
        $data['subjectlist'] = $subjectlist;
        $data['current_session'] = $this->sch_current_session;
        if (empty($subjectlist)) {
            $this->session->set_flashdata('msg', $this->lang->line('there_is_no_class_subject_assigned_for_you'));
            access_denied();
        } else {
            $data['examgroup'] = $this->examgroup_model->get($id);
        }
        $marksheet_result      = $this->marksheet_model->get();
        $data['marksheetlist'] = $marksheet_result;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examgroup/addexam', $data);
        $this->load->view('layout/footer', $data);
    }

    public function getNotAppliedDiscount($student_session_id)
    {
        return $this->feediscount_model->getDiscountNotApplied($student_session_id);
    }

    public function subjectstudent()
    {
        $this->form_validation->set_error_delimiters('<p>', '</p>');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('subject_id', $this->lang->line('subject'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'required|trim|xss_clean');
        $userdata = $this->customlib->getUserData();
        $role_id  = $userdata["role_id"];
        $can_edit = 1;
        if (isset($role_id) && ($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
            $myclasssubjects = $this->subjecttimetable_model->canAddExamMarks($userdata["id"], $this->input->post('class_id'), $this->input->post('section_id'), $this->input->post('teachersubject_id'));
            $can_edit        = $myclasssubjects;
        }
        if ($this->form_validation->run() == false) {
            $data = array(
                'class_id'   => form_error('class_id'),
                'section_id' => form_error('section_id'),
                'session_id' => form_error('session_id'),
                'subject_id' => form_error('subject_id'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } elseif ($can_edit == 0) {
            $msg   = array('lesson' => $this->lang->line('not_authoried'));
            $array = array('status' => 0, 'error' => $msg);
            echo json_encode($array);
        } else {
            $exam_subject_id                                = $this->input->post('subject_id');
            $data['exam_group_class_batch_exam_subject_id'] = $exam_subject_id;
            $class_id                                       = $this->input->post('class_id');
            $section_id                                     = $this->input->post('section_id');
            $session_id                                     = $this->input->post('session_id');
            $data['class_id']                               = $this->input->post('class_id');
            $data['section_id']                             = $this->input->post('section_id');
            $data['session_id']                             = $this->input->post('session_id');
            $resultlist                                     = $this->examgroupstudent_model->examGroupSubjectResult($exam_subject_id, $class_id, $section_id, $session_id);
            $subject_detail                                 = $this->batchsubject_model->getExamSubject($exam_subject_id);
            $exam_group_type                                = '';
            if (!empty($subject_detail) && isset($subject_detail->exam_group_class_batch_exams_id)) {
                $exam_row = $this->examgroup_model->getExamByID($subject_detail->exam_group_class_batch_exams_id);
                if (!empty($exam_row) && isset($exam_row->exam_group_type)) {
                    $exam_group_type = $exam_row->exam_group_type;
                }
            }
            $data['subject_detail']  = $subject_detail;
            $data['exam_group_type'] = $exam_group_type;
            $data['exam_grades']     = $this->grade_model->getByExamType($exam_group_type);
            $data['attendence_exam'] = $this->attendence_exam;
            $data['resultlist']      = $resultlist;
            $data['sch_setting']     = $this->sch_setting_detail;
            $student_exam_page       = $this->load->view('admin/examgroup/_partialstudentmarkEntry', $data, true);
            $array = array('status' => '1', 'error' => '', 'page' => $student_exam_page);
            echo json_encode($array);
        }
    }

    public function examstudent()
    {
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'required|trim|xss_clean');
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting']     = $this->sch_setting_detail;
        if ($this->form_validation->run() == false) {
            $msg = array(
                'class_id'   => form_error('class_id'),
                'section_id' => form_error('section_id'),
            );
            $array = array('status' => 0, 'error' => $msg);
            echo json_encode($array);
        } else {
            $class_id   = (int) $this->input->post('class_id');
            $section_id = (int) $this->input->post('section_id');
            $exam_id    = (int) $this->input->post('exam_id');
            $exam       = $this->examgroup_model->getExamByID($exam_id);
            $expected_class_id = !empty($exam) ? (int) ($exam->class_id ?? 0) : 0;
            if ($expected_class_id <= 0 && !empty($exam) && !empty($exam->exam_group_id)) {
                $exam_group = $this->examgroup_model->get((int) $exam->exam_group_id);
                $expected_class_id = !empty($exam_group) ? (int) ($exam_group->class_id ?? 0) : 0;
            }
            if ($expected_class_id > 0 && $class_id !== $expected_class_id) {
                $array = array('status' => 0, 'error' => array(
                    'class_id' => 'Select the class assigned to this exam.'
                ));
                echo json_encode($array);
                return;
            }
            $data['class_id']   = $this->input->post('class_id');
            $data['section_id'] = $this->input->post('section_id');
            $data['exam_id']    = $exam_id;
            $resultlist         = $this->examstudent_model->searchExamStudents($data['class_id'], $data['section_id'], $data['exam_id']);
            $data['resultlist'] = $resultlist;
            $student_exam_page  = $this->load->view('admin/examgroup/_partialexamstudent', $data, true);
            $array              = array('status' => '1', 'error' => '', 'page' => $student_exam_page);
            echo json_encode($array);
        }
    }

    public function ajaxaddexam()
    {
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('exam', $this->lang->line('exam'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'required|trim|xss_clean');

        if ($this->input->post('exam_type') == "average_passing") {
            $this->form_validation->set_rules('passing_percentage', $this->lang->line('exam_passing_percentage'), 'required|trim|xss_clean');
        }

        $publish_result_marksheet = $this->input->post('is_active');
        if (isset($publish_result_marksheet)) {
            $this->form_validation->set_rules('marksheet', $this->lang->line('marksheet'), 'required|trim|xss_clean');
        }

        $exam_id          = (int) $this->input->post('exam_id');
        $session_id       = (int) $this->input->post('session_id');
        $class_id_raw     = $this->input->post('class_id');
        $class_id         = (int) $class_id_raw;
        $section_ids_raw  = $this->input->post('section_ids');
        $validation_error = array();

        if ($this->form_validation->run() == false) {
            $validation_error = array(
                'exam'       => form_error('exam'),
                'session_id' => form_error('session_id'),
                'marksheet'  => form_error('marksheet'),
            );

            if ($this->input->post('exam_type') == "average_passing") {
                $validation_error['passing_percentage'] = form_error('passing_percentage');
            }
        }

        // Validate session exists
        if ($session_id > 0) {
            $session_exists = $this->db->where('id', $session_id)->count_all_results('sessions') > 0;
            if (!$session_exists) {
                $validation_error['session_id'] = $this->lang->line('invalid_input');
            }
        }

        // Normalize section_ids[]
        $clean_section_ids = array();
        if (is_array($section_ids_raw)) {
            foreach ($section_ids_raw as $sec_val) {
                $sec_int = (int) $sec_val;
                if ($sec_int > 0) {
                    $clean_section_ids[] = $sec_int;
                }
            }
            $clean_section_ids = array_values(array_unique($clean_section_ids));
        }

        // On Create, Class and at least one Section are required.
        // On Edit, Class/Sections are optional for legacy exams, but if provided must be valid.
        if ($exam_id === 0) {
            if ($class_id <= 0) {
                $validation_error['class_id'] = $this->lang->line('the_class_field_is_required') ?: 'The Class field is required.';
            }
            if (empty($clean_section_ids) || !is_array($section_ids_raw)) {
                $validation_error['section_ids'] = $this->lang->line('the_section_field_is_required') ?: 'Please select at least one Section.';
            }
        } elseif (!empty($section_ids_raw) && $class_id <= 0) {
            $validation_error['class_id'] = $this->lang->line('the_class_field_is_required') ?: 'The Class field is required.';
        }

        // Validate class exists in `classes`
        $class_row = null;
        if ($class_id > 0) {
            $class_row = $this->db->select('id, class')->where('id', $class_id)->get('classes')->row();
            if (empty($class_row)) {
                $validation_error['class_id'] = $this->lang->line('invalid_input') ?: 'Invalid Class selected.';
            }
        }

        // Validate every selected section exists and belongs to the selected class via `class_sections`
        if ($class_id > 0 && !empty($clean_section_ids)) {
            $valid_count = $this->db
                ->select('COUNT(DISTINCT section_id) AS cnt')
                ->from('class_sections')
                ->where('class_id', $class_id)
                ->where_in('section_id', $clean_section_ids)
                ->get()
                ->row();

            if (empty($valid_count) || (int) $valid_count->cnt !== count($clean_section_ids)) {
                $validation_error['section_ids'] = $this->lang->line('invalid_input') ?: 'One or more selected sections do not belong to the selected class.';
            }
        }

        // Duplicate exam-name validation within the same Exam Group + Session
        $exam_group_id = (int) $this->input->post('exam_group_id');
        $exam_group = $exam_group_id > 0 ? $this->examgroup_model->get($exam_group_id) : null;
        if (!empty($exam_group) && !empty($exam_group->class_id)) {
            $group_class_id = (int) $exam_group->class_id;
            if ($class_id <= 0) {
                $validation_error['class_id'] = $this->lang->line('the_class_field_is_required') ?: 'The Class field is required.';
            } elseif ($class_id !== $group_class_id) {
                $validation_error['class_id'] = 'The selected class does not match this exam group.';
            }
        }
        $target_exam_name = trim((string) $this->input->post('exam'));

        if (empty($validation_error['class_id']) && empty($validation_error['session_id']) && $exam_group_id > 0 && $session_id > 0 && $target_exam_name !== '') {
            $should_check_duplicate = true;
            if ($exam_id > 0) {
                $existing_exam = $this->examgroup_model->getExamByID($exam_id);
                if (!empty($existing_exam)
                    && strtolower(trim((string) $existing_exam->exam)) === strtolower($target_exam_name)
                    && (int) $existing_exam->session_id === $session_id
                ) {
                    // Exam name and Session unchanged during edit: allow saving (including legacy duplicates)
                    $should_check_duplicate = false;
                }
            }

            if ($should_check_duplicate) {
                $this->db->from('exam_group_class_batch_exams');
                $this->db->where('exam_group_id', $exam_group_id);
                $this->db->where('session_id', $session_id);
                $this->db->where('LOWER(TRIM(exam)) =', strtolower($target_exam_name));
                if ($exam_id > 0) {
                    $this->db->where('id !=', $exam_id);
                }
                if ($this->db->count_all_results() > 0) {
                    $validation_error['exam'] = 'An exam with this name already exists in this exam group for the selected session.';
                }
            }
        }

        if (!empty(array_filter($validation_error))) {
            echo json_encode(array('status' => 0, 'error' => $validation_error));
            return;
        }

        $is_active  = !empty($this->input->post('is_active')) ? 1 : 0;
        $is_publish = !empty($this->input->post('is_publish')) ? 1 : 0;
        $marksheet  = $this->input->post('marksheet');

        $postarray = array(
            'exam'             => $target_exam_name,
            'exam_group_id'    => $exam_group_id,
            'session_id'       => $session_id,
            'is_active'        => $is_active,
            'is_publish'       => $is_publish,
            'marksheet_id'     => !empty($marksheet) ? $marksheet : null,
            'description'      => $this->input->post('description'),
            'use_exam_roll_no' => $this->input->post('use_exam_roll_no'),
        );

        if ($class_id > 0) {
            $postarray['class_id'] = $class_id;
        }

        $passing_percentage = $this->input->post('passing_percentage');
        if (isset($passing_percentage)) {
            $postarray['passing_percentage'] = $passing_percentage;
        }

        if ($exam_id != 0) {
            $postarray['id'] = $exam_id;
        }

        $target_exam_id = 0;

        if ($exam_id === 0) {
            // Insert branch: Examgroup_model::add_exam() manages its own trans_commit()
            $inserted_id = $this->examgroup_model->add_exam($postarray);
            if (empty($inserted_id)) {
                echo json_encode(array('status' => 0, 'error' => array('exam' => $this->lang->line('something_went_wrong'))));
                return;
            }
            $target_exam_id = (int) $inserted_id;

            if ($class_id > 0 && !empty($clean_section_ids)) {
                $this->db->trans_begin();
                $allotted = $this->examstudent_model->allotStudentsByClassSections($target_exam_id, $class_id, $clean_section_ids, $session_id);
                if ($allotted === false || $this->db->trans_status() === false) {
                    $this->db->trans_rollback();
                    $this->examgroup_model->delete_exam($target_exam_id);
                    log_message('error', 'Automatic student allotment failed on exam create. Rolled back exam_id=' . $target_exam_id);
                    echo json_encode(array('status' => 0, 'error' => array('section_ids' => $this->lang->line('something_went_wrong'))));
                    return;
                }
                $this->db->trans_commit();
            }
        } else {
            // Update branch: add_exam() does not open a transaction, so wrap both in one transaction
            $this->db->trans_begin();
            $this->examgroup_model->add_exam($postarray);
            $target_exam_id = $exam_id;

            if ($class_id > 0 && !empty($clean_section_ids)) {
                $allotted = $this->examstudent_model->allotStudentsByClassSections($target_exam_id, $class_id, $clean_section_ids, $session_id);
                if ($allotted === false || $this->db->trans_status() === false) {
                    $this->db->trans_rollback();
                    log_message('error', 'Automatic student allotment failed on exam update. Rolled back exam_id=' . $target_exam_id);
                    echo json_encode(array('status' => 0, 'error' => array('section_ids' => $this->lang->line('something_went_wrong'))));
                    return;
                }
            }

            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                echo json_encode(array('status' => 0, 'error' => array('exam' => $this->lang->line('something_went_wrong'))));
                return;
            }
            $this->db->trans_commit();
        }

        $exam_data = $this->examgroup_model->getExamByID($target_exam_id);

        if ($is_publish) {
            $exam_students = $this->examgroupstudent_model->searchExamStudentsByExam($target_exam_id);
            $student_exams = array('exam' => $exam_data, 'exam_result' => $exam_students, 'marksheet' => $marksheet);
            $s = $this->mailsmsconf->mailsms('exam_result', $student_exams);
        }

        if ($exam_id != 0) {
            $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('update_message'));
        } else {
            $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('success_message'));
        }

        echo json_encode($array);
    }

    public function getExamsByExamGroup()
    {
        $exam_group_id = $this->input->post('exam_group_id');
        $exams         = $this->examgroup_model->getExamByExamGroup($exam_group_id, true);
        $array = array('status' => '1', 'error' => '', 'result' => $exams);
        echo json_encode($array);
    }

    public function entrymarks()
    {
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('exam_group_class_batch_exam_subject_id', 'Subject', 'required|trim|xss_clean');
        if ($this->form_validation->run() == false) {
            $data = array(
                'exam_group_class_batch_exam_subject_id' => form_error('exam_group_class_batch_exam_subject_id'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {
            $exam_group_student_id = $this->input->post('exam_group_student_id');
            $is_school_grading     = ($this->input->post('is_school_grading') === '1');
            $has_grade_col         = $this->db->field_exists('grade', 'exam_group_exam_results');
            $insert_array          = array();
            if (!empty($exam_group_student_id)) {
                foreach ($exam_group_student_id as $exam_group_student_key => $exam_group_student_value) {
                    $attendance_post = $this->input->post('exam_group_student_attendance_' . $exam_group_student_value);
                    $attendance      = isset($attendance_post) ? $attendance_post : "present";

                    if ($is_school_grading) {
                        $selected_grade = strtoupper(trim((string) $this->input->post('exam_group_student_grade_' . $exam_group_student_value)));
                        $row_data = array(
                            'exam_group_class_batch_exam_subject_id' => $this->input->post('exam_group_class_batch_exam_subject_id'),
                            'exam_group_class_batch_exam_student_id' => $exam_group_student_value,
                            'attendence'                             => $attendance,
                            'get_marks'                              => $selected_grade,
                            'note'                                   => $this->input->post('exam_group_student_note_' . $exam_group_student_value),
                        );
                        if ($has_grade_col) {
                            $row_data['grade'] = $selected_grade;
                        }
                    } else {
                        $row_data = array(
                            'exam_group_class_batch_exam_subject_id' => $this->input->post('exam_group_class_batch_exam_subject_id'),
                            'exam_group_class_batch_exam_student_id' => $exam_group_student_value,
                            'attendence'                             => $attendance,
                            'get_marks'                              => $this->input->post('exam_group_student_mark_' . $exam_group_student_value),
                            'note'                                   => $this->input->post('exam_group_student_note_' . $exam_group_student_value),
                        );
                    }

                    $insert_array[] = $row_data;
                }
            }
            $this->examgroupstudent_model->add_result($insert_array);
            $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('success_message'));
            echo json_encode($array);
        }
    }


    /**
     * AJAX endpoint for the Exam List publish switches.
     */
    public function updateExamPublishStatus()
    {
        if ($this->input->method(true) !== 'POST') {
            return $this->output
                ->set_status_header(405)
                ->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'status' => 0,
                    'message' => 'Invalid request method.'
                )));
        }

        $exam_id = (int) $this->input->post('exam_id');
        $field   = trim((string) $this->input->post('field'));
        $value   = $this->input->post('value');

        if ($exam_id <= 0 || !in_array($field, array('is_active', 'is_publish'), true) ||
            !in_array((string) $value, array('0', '1'), true)) {
            echo json_encode(array('status' => 0, 'message' => $this->lang->line('invalid_input')));
            return;
        }

        // Match the privileges used to render each switch in _partialexamList.
        if ($field === 'is_active' && !$this->rbac->hasPrivilege('exam_publish', 'can_view')) {
            echo json_encode(array('status' => 0, 'message' => $this->lang->line('not_authoried')));
            return;
        }

        if ($field === 'is_publish' && !$this->rbac->hasPrivilege('exam', 'can_edit')) {
            echo json_encode(array('status' => 0, 'message' => $this->lang->line('not_authoried')));
            return;
        }

        $exam = $this->examgroup_model->getExamByID($exam_id);
        if (empty($exam)) {
            echo json_encode(array('status' => 0, 'message' => $this->lang->line('record_not_found')));
            return;
        }

        $new_value = (int) $value;

        // Publishing an exam requires a marksheet, matching ajaxaddexam() validation.
        if ($field === 'is_active' && $new_value === 1 && empty($exam->marksheet_id)) {
            echo json_encode(array(
                'status' => 0,
                'message' => 'Select a marksheet template before publishing this exam.'
            ));
            return;
        }

        $old_value = isset($exam->{$field}) ? (int) $exam->{$field} : 0;

        if (!$this->examgroup_model->updateExamPublishStatus($exam_id, $field, $new_value)) {
            log_message('error', 'Unable to update exam publish flag. exam_id=' . $exam_id . ', field=' . $field);
            echo json_encode(array('status' => 0, 'message' => $this->lang->line('something_went_wrong')));
            return;
        }

        // Preserve the existing ajaxaddexam() behaviour: publishing results sends result notifications.
        if ($field === 'is_publish' && $new_value === 1 && $old_value !== 1) {
            try {
                $exam_students = $this->examgroupstudent_model->searchExamStudentsByExam($exam_id);
                $student_exams = array(
                    'exam'         => $exam,
                    'exam_result'  => $exam_students,
                    'marksheet'    => $exam->marksheet_id
                );
                $this->mailsmsconf->mailsms('exam_result', $student_exams);
            } catch (Exception $e) {
                log_message('error', 'Exam result notification failed after publish toggle. exam_id=' . $exam_id . ', error=' . $e->getMessage());
            }
        }

        echo json_encode(array(
            'status'  => 1,
            'value'   => $new_value,
            'message' => $new_value === 1 ? 'Status enabled successfully.' : 'Status disabled successfully.'
        ));
    }

    public function getexam()
    {
        $examgroup_id     = $this->input->post('examgroup_id');
        $data['examList'] = $this->examgroup_model->getExamByExamGroup($examgroup_id);
        $data['examgroup'] = $this->examgroup_model->get($examgroup_id);
        $data['exam_page'] = $this->load->view('admin/examgroup/_partialexamList', $data, true);
        echo json_encode($data);
    }

    public function connectexams()
    {
        $examgroup_id         = $this->input->post('examgroup_id');
        $data['examList']     = $this->examgroup_model->getExamByExamGroupConnection($examgroup_id);
        $data['examgroup_id'] = $examgroup_id;
        $data['exam_page'] = $this->load->view('admin/examgroup/_partialexamListConnection', $data, true);
        echo json_encode($data);
    }

    public function getExamByID()
    {
        $exam_id = $this->input->post('exam_id');
        $result  = $this->examgroup_model->getExamByID($exam_id);
        if (!empty($result)) {
            $result->date_from = $this->customlib->dateformat($result->date_from);
            $result->date_to   = $this->customlib->dateformat($result->date_to);
            $inferred          = $this->examstudent_model->getInferredExamClassAndSections($exam_id, $result->exam, $result->session_id);
            $result->inferred_class_id    = $inferred['class_id'];
            $result->inferred_section_ids = $inferred['section_ids'];
        }
        $data['exam'] = $result;
        echo json_encode($data);
    }

    /**
     * Return the class bound to an exam group, or legacy classes not yet assigned
     * to that group/session when the group has no class_id.
     */
    public function getAvailableClasses()
    {
        $exam_group_id = (int) $this->input->post('exam_group_id');
        $session_id    = (int) $this->input->post('session_id');
        $exam_id       = (int) $this->input->post('exam_id');

        $exam_group = $exam_group_id > 0 ? $this->examgroup_model->get($exam_group_id) : null;
        if (!empty($exam_group) && !empty($exam_group->class_id)) {
            $class_row = $this->db->select('id, class')->where('id', (int) $exam_group->class_id)->get('classes')->row();
            $available = empty($class_row) ? array() : array(array(
                'id'    => (int) $class_row->id,
                'class' => $class_row->class,
            ));

            echo json_encode(array(
                'status'  => 1,
                'classes' => $available,
            ));
            return;
        }

        $all_classes = $this->class_model->get();
        if (!is_array($all_classes)) {
            $all_classes = array();
        }

        $assigned_names = array();
        if ($exam_group_id > 0 && $session_id > 0) {
            $this->db->select('exam');
            $this->db->from('exam_group_class_batch_exams');
            $this->db->where('exam_group_id', $exam_group_id);
            $this->db->where('session_id', $session_id);
            if ($exam_id > 0) {
                $this->db->where('id !=', $exam_id);
            }
            $rows = $this->db->get()->result();
            foreach ($rows as $row) {
                $norm = strtolower(trim((string) $row->exam));
                if ($norm !== '') {
                    $assigned_names[$norm] = true;
                }
            }
        }

        $available = array();
        foreach ($all_classes as $cls) {
            $cls_name_norm = strtolower(trim((string) ($cls['class'] ?? '')));
            if ($cls_name_norm !== '' && isset($assigned_names[$cls_name_norm])) {
                continue;
            }
            $available[] = array(
                'id'    => (int) $cls['id'],
                'class' => $cls['class'],
            );
        }

        echo json_encode(array(
            'status'  => 1,
            'classes' => $available,
        ));
    }

    public function getexamSubjects()
    {
        $exam_id                 = $this->input->post('exam_id');
        $class_batch_id          = $this->input->post('class_batch_id');
        $exam_group_ids          = $this->input->post('exam_group_id');
        $data['examgroupDetail'] = $this->examgroup_model->getExamByID($exam_id);
        $data['exam_subjects']   = $this->batchsubject_model->getExamSubjects($exam_id);

        $class_subjects = array();
        if (!empty($data['examgroupDetail'])) {
            $inferred = $this->examstudent_model->getInferredExamClassAndSections(
                $exam_id,
                $data['examgroupDetail']->exam,
                $data['examgroupDetail']->session_id
            );
            $resolved_class_id    = $inferred['class_id'];
            $resolved_section_ids = $inferred['section_ids'];

            // Fallback: if exam name didn't match a class, check allotted students' class_id
            if (empty($resolved_class_id) && (int) $exam_id > 0) {
                $stu_cls = $this->db
                    ->select('student_session.class_id')
                    ->from('exam_group_class_batch_exam_students')
                    ->join('student_session', 'student_session.id = exam_group_class_batch_exam_students.student_session_id')
                    ->where('exam_group_class_batch_exam_students.exam_group_class_batch_exam_id', (int) $exam_id)
                    ->where('student_session.session_id', (int) $data['examgroupDetail']->session_id)
                    ->limit(1)
                    ->get()
                    ->row();
                if (!empty($stu_cls->class_id)) {
                    $resolved_class_id = (int) $stu_cls->class_id;
                }
            }

            if (!empty($resolved_class_id)) {
                $class_subjects = $this->subjectgroup_model->getSubjectsByClass(
                    $resolved_class_id,
                    $data['examgroupDetail']->session_id,
                    $resolved_section_ids
                );
            }
        }

        if (empty($data['exam_subjects']) && !empty($class_subjects)) {
            $data['batch_subjects']      = $class_subjects;
            $data['auto_subjects']       = $class_subjects;
            $data['exam_subjects_count'] = count($class_subjects);
        } else {
            $data['batch_subjects']      = $this->subject_model->get();
            $data['auto_subjects']       = array();
            $data['exam_subjects_count'] = count($data['exam_subjects']);
        }

        $data['exam_id']                = $exam_id;
        $data['batch_subject_dropdown'] = $this->load->view('admin/examgroup/_partialexamSubjectDropdown', $data, true);
        $data['subject_page']           = $this->load->view('admin/examgroup/_partialexamSubjects', $data, true);
        echo json_encode($data);
    }

    public function getSubjectByExam()
    {
        $data                    = array();
        $id                      = $this->input->post('recordid');
        $data['examgroupDetail'] = $this->examgroup_model->getExamByID($id);
        $data['exam_subjects'] = $this->batchsubject_model->getExamSubjects($id);
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        $session                 = $this->session_model->get();
        $data['sessionlist']     = $session;
        $data['current_session'] = $this->sch_current_session;

        $assigned_class_id   = null;
        $assigned_class_name = '';
        $assigned_session_id = !empty($data['examgroupDetail']->session_id) ? (int) $data['examgroupDetail']->session_id : null;
        if (!empty($data['examgroupDetail'])) {
            $inferred = $this->examstudent_model->getInferredExamClassAndSections(
                $id,
                $data['examgroupDetail']->exam,
                $data['examgroupDetail']->session_id
            );
            if (!empty($inferred['class_id'])) {
                $assigned_class_id = (int) $inferred['class_id'];
                if (!empty($class) && is_array($class)) {
                    foreach ($class as $cls_row) {
                        if ((int) $cls_row['id'] === $assigned_class_id) {
                            $assigned_class_name = (string) $cls_row['class'];
                            break;
                        }
                    }
                }
            }
        }
        $data['exam_assigned_class_id']   = $assigned_class_id;
        $data['exam_assigned_class_name'] = $assigned_class_name;
        $data['exam_assigned_session_id'] = $assigned_session_id;

        $data['subject_page']    = $this->load->view('admin/examgroup/_getSubjectByExam', $data, true);
        echo json_encode($data);
    }

    public function getTeacherRemarkByExam()
    {
        $data                      = array();
        $id                        = $this->input->post('recordid');
        $data['examgroupDetail']   = $this->examgroup_model->getExamByID($id);
        $data['examgroupStudents'] = $this->examgroupstudent_model->searchExamStudentsByExam($id);
        $data['sch_setting']       = $this->sch_setting_detail;
        $data['subject_page']      = $this->load->view('admin/examgroup/_getTeacherRemarkByExam', $data, true);
        echo json_encode($data);
    }

    public function addexamsubject()
    {
        $student_id = '';
        $this->form_validation->set_rules('examgroup_id', $this->lang->line('exam_group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_class_batch_exam_id', $this->lang->line('exam_id'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('rows[]', $this->lang->line('subject'), 'trim|required|xss_clean');

        $examgroup_id_post = $this->input->post('examgroup_id');
        $exam_id_post      = $this->input->post('exam_group_class_batch_exam_id');
        $exam_detail_row   = !empty($exam_id_post) ? $this->examgroup_model->getExamByID($exam_id_post) : null;
        $examgroup_row     = !empty($examgroup_id_post) ? $this->examgroup_model->get($examgroup_id_post) : null;
        $type_for_check    = !empty($exam_detail_row->exam_group_type)
            ? $exam_detail_row->exam_group_type
            : (!empty($examgroup_row->exam_type) ? $examgroup_row->exam_type : '');
        $is_school_grading = $this->isSchoolGradingType($type_for_check);

        $rows = $this->input->post('rows');
        $total_subjects = [];
        if (isset($rows) && !empty($rows)) {
            foreach ($rows as $row_key => $row_value) {
                $missing_base = (
                    trim($this->input->post('subject_' . $row_value)) == "" ||
                    trim($this->input->post('date_from_' . $row_value)) == "" ||
                    trim($this->input->post('time_from' . $row_value)) == "" ||
                    trim($this->input->post('duration' . $row_value)) == "" ||
                    trim($this->input->post('credit_hours' . $row_value)) == "" ||
                    trim($this->input->post('room_no_' . $row_value)) == ""
                );
                $missing_marks = !$is_school_grading && (
                    trim($this->input->post('max_marks_' . $row_value)) == "" ||
                    trim($this->input->post('min_marks_' . $row_value)) == ""
                );

                if ($missing_base || $missing_marks) {
                    $this->form_validation->set_rules('parameter', 'parameter', 'trim|required|xss_clean', array('required' => $this->lang->line('fields_values_required')));
                }
                if (trim($this->input->post('subject_' . $row_value)) != "") {
                    $total_subjects[] = $this->input->post('subject_' . $row_value);
                }
                if (!$is_school_grading) {
                    if (trim($this->input->post('max_marks_' . $row_value)) <= 0) {
                        $this->form_validation->set_rules('max_marks', $this->lang->line('max_marks'), 'trim|required|xss_clean', array('required' => $this->lang->line('invalid_max_marks')));
                    }
                    if (trim($this->input->post('min_marks_' . $row_value)) <= 0) {
                        $this->form_validation->set_rules('min_marks', $this->lang->line('min_marks'), 'trim|required|xss_clean', array('required' => $this->lang->line('invalid_min_marks')));
                    }
                }
            }
        }
        if (!empty($total_subjects)) {
            if (count($total_subjects) !== count(array_unique($total_subjects))) {
                $this->form_validation->set_rules('duplicate_subjects', 'duplicate_subjects', 'trim|required|xss_clean', array('required' => $this->lang->line('duplicate_entry')));
            }
        }
        if ($this->form_validation->run() == false) {
            $msg = array(
                'duplicate_subjects'               => form_error('duplicate_subjects'),
                'max_marks'                      => form_error('max_marks'),
                'min_marks'                      => form_error('min_marks'),
                'parameter'                      => form_error('parameter'),
                'examgroup_id'                   => form_error('examgroup_id'),
                'exam_group_class_batch_exam_id' => form_error('exam_group_class_batch_exam_id'),
                'rows'                           => form_error('rows[]'),
            );
            $array = array('status' => '0', 'error' => $msg, 'message' => '');
        } else {
            $insert_array  = array();
            $update_array  = array();
            $not_be_del    = array();
            $rows = $this->input->post('rows');
            foreach ($rows as $row_key => $row_value) {
                $update_id = $this->input->post('prev_row[' . $row_value . ']');
                $max_val   = $is_school_grading ? 0 : $this->input->post('max_marks_' . $row_value);
                $min_val   = $is_school_grading ? 0 : $this->input->post('min_marks_' . $row_value);

                $has_required_fields = (
                    $this->input->post('exam_group_class_batch_exam_id') != "" &&
                    $this->input->post('subject_' . $row_value) != "" &&
                    $this->input->post('date_from_' . $row_value) != "" &&
                    $this->input->post('time_from' . $row_value) != "" &&
                    $this->input->post('duration' . $row_value) != "" &&
                    ($is_school_grading || ($this->input->post('max_marks_' . $row_value) != "" && $this->input->post('min_marks_' . $row_value) != ""))
                );

                if ($update_id == 0) {
                    if ($has_required_fields) {
                        $insert_array[] = array(
                            'exam_group_class_batch_exams_id' => $this->input->post('exam_group_class_batch_exam_id'),
                            'subject_id'                      => $this->input->post('subject_' . $row_value),
                            'credit_hours'                    => $this->input->post('credit_hours' . $row_value),
                            'date_from'                       => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date_from_' . $row_value))),
                            'time_from'                       => $this->input->post('time_from' . $row_value),
                            'duration'                        => $this->input->post('duration' . $row_value),
                            'room_no'                         => $this->input->post('room_no_' . $row_value),
                            'max_marks'                       => $max_val,
                            'min_marks'                       => $min_val,
                        );
                    }
                } else {
                    $not_be_del[]   = $update_id;
                    $update_array[] = array(
                        'id'                              => $update_id,
                        'credit_hours'                    => $this->input->post('credit_hours' . $row_value),
                        'exam_group_class_batch_exams_id' => $this->input->post('exam_group_class_batch_exam_id'),
                        'subject_id'                      => $this->input->post('subject_' . $row_value),
                        'date_from'                       => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date_from_' . $row_value))),
                        'time_from'                       => $this->input->post('time_from' . $row_value),
                        'duration'                        => $this->input->post('duration' . $row_value),
                        'room_no'                         => $this->input->post('room_no_' . $row_value),
                        'max_marks'                       => $max_val,
                        'min_marks'                       => $min_val,
                    );
                }
            }
            $this->examsubject_model->add($insert_array, $update_array, $not_be_del, $this->input->post('exam_group_class_batch_exam_id'));
            $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('success_message'));
        }
        echo json_encode($array);
    }

    public function assign($id)
    {
        if (!$this->rbac->hasPrivilege('fees_group_assign', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Batch');
        $this->session->set_userdata('sub_menu', 'examgroup/index');
        $data['id']        = $id;
        $data['title']     = 'student fees';
        $class             = $this->class_model->get();
        $data['classlist'] = $class;
        $examgroup         = $this->examgroup_model->getExamGroupDetailByID($id);
        $data['examgroup']   = $examgroup;
        $session_result      = $this->session_model->get();
        $data['sessionlist'] = $session_result;
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $data['class_id']     = $this->input->post('class_id');
            $data['section_id']   = $this->input->post('section_id');
            $data['session_id']   = $this->input->post('session_id');
            $data['examgroup_id'] = $this->input->post('examgroup_id');
            $resultlist = $this->examgroupstudent_model->searchExamGroupStudents($data['examgroup_id'], $data['class_id'], $data['section_id'], $data['session_id']);
            $data['resultlist'] = $resultlist;
        }
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examgroup/assign', $data);
        $this->load->view('layout/footer', $data);
    }

    public function addstudent()
    {
        $this->form_validation->set_rules('exam_group', $this->lang->line('exam') . " " . $this->lang->line('group'), 'required|trim|xss_clean');
        if ($this->form_validation->run() == false) {
            $data = array(
                'exam_group' => form_error('exam_group'),
            );
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
            $array_insert = array();
            $array_delete = array();
            $exam_group   = $this->input->post('exam_group');
            $students_id  = $this->input->post('students_id');
            $all_students = $this->input->post('all_students');
            if (!isset($students_id)) {
                $students_id = array();
            }
            if (!empty($all_students)) {
                foreach ($all_students as $all_students_key => $all_students_value) {
                    if (in_array($all_students_value, $students_id)) {
                        $array_insert[] = array(
                            'exam_group_id'      => $exam_group,
                            'student_id'         => $all_students_value,
                            'student_session_id' => $all_students_value,
                        );
                    } else {
                        $array_delete[] = $all_students_value;
                    }
                }
            }
            $this->examgroupstudent_model->add($array_insert, $array_delete, $exam_group);
            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
            echo json_encode($array);
        }
    }

    public function ajaxConnectForm()
    {
        if (isset($_POST['action'])) {
            if ($this->input->post('action') == "reset") {
                $exam_group_id = $this->input->post('examgroup_id');
                $this->examgroup_model->deleteExamGroupConnection($exam_group_id);
                $array = array('status' => 1, 'error' => '', 'message' => $this->lang->line('update_message'));
                echo json_encode($array);
            } elseif ($this->input->post('action') == "save") {
                $this->form_validation->set_error_delimiters('', '');
                $this->form_validation->set_rules('examgroup_id', $this->lang->line('exam_group'), 'required|trim|xss_clean');
                if ($this->form_validation->run() == false) {
                    $data = array(
                        'examgroup_id' => form_error('examgroup_id'),
                    );
                    $array = array('status' => 0, 'error' => $data);
                    echo json_encode($array);
                } else {
                    $array      = array();
                    $exam_array = $this->input->post('exam[]');
                    $exam_percentage_total = 0;
                    if (!empty($exam_array)) {
                        foreach ($exam_array as $e_key => $e_value) {
                            $exam_percentage_total += $this->input->post('exam_' . $e_value);
                        }
                    }
                    if (!empty($exam_array)) {
                        if (count($exam_array) <= 1) {
                            $array = array('status' => 0, 'error' => '', 'message' => $this->lang->line('please_select_atleast_two_or_more_exams'));
                        } elseif ($exam_percentage_total != 100) {
                            $array = array('status' => 0, 'message' => $this->lang->line('exam_weightage_must_be_equal_to'));
                        } else {
                            $exam_group = $this->examgroup_model->verifyExamConnection($exam_array);
                            if ($exam_group['no_record']) {
                                if (count($exam_group['exam_subject_array']) != count($exam_array)) {
                                    $array          = array('status' => 0, 'error' => '', 'message' => $this->lang->line('please_check_exam_subjects'));
                                    $insert_success = 0;
                                } else {
                                    reset($exam_group['exam_subject_array']);
                                    $result = key($exam_group['exam_subject_array']);
                                    $insert_success = 1;
                                    foreach ($exam_group['exam_subject_array'] as $exam_subject_key => $exam_subject_value) {
                                        $compair_result = $this->compare_multi_Arrays($exam_group['exam_subject_array'][$result], $exam_group['exam_subject_array'][$exam_subject_key]);
                                        if ($compair_result) {
                                            if (!empty($compair_result['more']) || !empty($compair_result['less']) || !empty($compair_result['diff'])) {
                                                $array          = array('status' => 0, 'error' => '', 'message' => $this->lang->line('please_check_exam_subjects'));
                                                $insert_success = 0;
                                                break;
                                            }
                                        } else {
                                            $array          = array('status' => 0, 'error' => '', 'message' => $this->lang->line('please_check_exam_subjects'));
                                            $insert_success = 0;
                                            break;
                                        }
                                    }
                                }
                            } else {
                                $array          = array('status' => 0, 'error' => '', 'message' => $this->lang->line('exams_subject_may_be_empty_please_check_exam_subjects'));
                                $insert_success = 0;
                            }
                            if ($insert_success) {
                                $insert_array  = array();
                                $exam_group_id = $this->input->post('examgroup_id');
                                if (!empty($exam_array)) {
                                    foreach ($exam_array as $exam_key => $exam_value) {
                                        $insert_array[] = array(
                                            'exam_group_id'                   => $exam_group_id,
                                            'exam_group_class_batch_exams_id' => $exam_value,
                                            'exam_weightage'                  => $this->input->post('exam_' . $exam_value),
                                        );
                                    }
                                }
                                $this->examgroup_model->connectExam($insert_array, $exam_group_id);
                                $array = array('status' => 1, 'error' => '', 'message' => $this->lang->line('exam_connected_successfully'));
                            }
                        }
                    } else {
                        $array = array('status' => 0, 'error' => '', 'message' => $this->lang->line('no_exams_selected'));
                    }
                    echo json_encode($array);
                }
            }
        }
    }

    public function compare_multi_Arrays($array1, $array2)
    {
        if (!empty($array1) && !empty($array2)) {
            $result = array("more" => array(), "less" => array(), "diff" => array());
            foreach ($array1 as $k => $v) {
                if (is_array($v) && isset($array2[$k]) && is_array($array2[$k])) {
                    $sub_result = $this->compare_multi_Arrays($v, $array2[$k]);
                    foreach (array_keys($sub_result) as $key) {
                        if (!empty($sub_result[$key])) {
                            $result[$key] = array_merge_recursive($result[$key], array($k => $sub_result[$key]));
                        }
                    }
                } else {
                    if (isset($array2[$k])) {
                        if ($v !== $array2[$k]) {
                            $result["diff"][$k] = array("from" => $v, "to" => $array2[$k]);
                        }
                    } else {
                        $result["more"][$k] = $v;
                    }
                }
            }
            foreach ($array2 as $k => $v) {
                if (!isset($array1[$k])) {
                    $result["less"][$k] = $v;
                }
            }
            return $result;
        }
        return false;
    }

    public function getExamGroupByClassSection()
    {
        $exam_group = array();
        $class_id   = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');
        $session_id = $this->input->post('session_id');
        $exam_group = $this->examgroup_model->getExamGroupByClassSection($class_id, $section_id, $session_id);
        echo json_encode(array('status' => 1, 'exam_group' => $exam_group));
    }

    public function entrystudents()
    {
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('exam_group_class_batch_exam_id', $this->lang->line('exam'), 'required|trim|xss_clean');
        if ($this->form_validation->run() == false) {
            $data = array(
                'exam_group_class_batch_exam_id' => form_error('exam_group_class_batch_exam_id'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {
            $exam_group_class_batch_exam_id = $this->input->post('exam_group_class_batch_exam_id');
            $student_session                = $this->input->post('student_session_id');
            $all_students                   = $this->input->post('all_students');
            $insert_array                   = array();
            if (isset($student_session) && !empty($student_session)) {
                foreach ($student_session as $student_key => $student_value) {
                    $insert_array[] = array(
                        'exam_group_class_batch_exam_id' => $exam_group_class_batch_exam_id,
                        'student_id'                     => $this->input->post('student_' . $student_value),
                        'student_session_id'             => $student_value,
                    );
                }
            }
            $this->examstudent_model->add_student($insert_array, $exam_group_class_batch_exam_id, $all_students);
            $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('success_message'));
            echo json_encode($array);
        }
    }

    public function examlist()
    {
        if (!$this->rbac->hasPrivilege('exam_group', 'can_view')) {
            access_denied();
        }

        try {
            $this->session->set_userdata('top_menu', 'Examinations');
            $this->session->set_userdata('sub_menu', 'Examinations/examgroup/examlist');

            $data['title']           = 'Exam List';
            $data['examType']        = $this->getAllowedExamTypes();
            $examgrouplist           = $this->examgroup_model->get();
            $data['examgrouplist']   = is_array($examgrouplist) ? $examgrouplist : array();
            $data['sch_setting']     = $this->sch_setting_detail;
            $data['current_session'] = $this->sch_current_session;

            $class             = $this->class_model->get();
            $data['classlist'] = is_array($class) ? $class : array();

            $session             = $this->session_model->get();
            $data['sessionlist'] = is_array($session) ? $session : array();

            $subjectlist         = $this->subject_model->get();
            $data['subjectlist'] = is_array($subjectlist) ? $subjectlist : array();

            $marksheet_result      = $this->marksheet_model->get();
            $data['marksheetlist'] = is_array($marksheet_result) ? $marksheet_result : array();

            $selected_group_id = trim((string) $this->input->post('exam_group_id', true));
            $selected_type     = trim((string) $this->input->post('exam_type', true));
            $is_post           = (strtolower((string) $this->input->method(true)) === 'post');

            $active_group = null;
            if ($selected_group_id !== '') {
                $raw_grp = $this->examgroup_model->get($selected_group_id);
                $cand    = $this->normalizeExamGroupRow($raw_grp);
                if ($cand && ($selected_type === '' || (string) ($cand->exam_type ?? '') === $selected_type)) {
                    $active_group = $cand;
                }
            } elseif ($is_post && $selected_type !== '' && !empty($data['examgrouplist'])) {
                foreach ($data['examgrouplist'] as $grp_item) {
                    $grp_obj = $this->normalizeExamGroupRow($grp_item);
                    if ($grp_obj && (string) ($grp_obj->exam_type ?? '') === $selected_type) {
                        $active_group = $grp_obj;
                        break;
                    }
                }
            }

            $data['is_post_search']         = $is_post;
            $data['selected_exam_group_id'] = $active_group ? ($active_group->id ?? '') : $selected_group_id;
            $data['selected_exam_type']     = $selected_type;
            $data['examgroup']              = $active_group;

            $this->load->view('layout/header', $data);
            $this->load->view('admin/examgroup/examlist', $data);
            $this->load->view('layout/footer', $data);
        } catch (\Throwable $e) {
            $this->output->set_status_header(500);
            echo 'Exam List Error: ' . htmlspecialchars($e->getMessage() . ' in ' . basename($e->getFile()) . ':' . $e->getLine(), ENT_QUOTES, 'UTF-8');
        }
    }

    public function saveexamremark()
    {
        $students = $this->input->post('exam_group_class_batch_exam_student');
        if (!empty($students)) {
            $batch_update_array = array();
            foreach ($students as $student_key => $student_value) {
                $update_array = array(
                    'id'             => $student_value,
                    'teacher_remark' => $this->input->post('remark_' . $student_value),
                );
                $batch_update_array[] = $update_array;
            }
            $this->examgroupstudent_model->updateExamStudent($batch_update_array);
        }
        $array = array('status' => '1', 'error' => '', 'message' => $this->lang->line('success_message'));
        echo json_encode($array);
    }
}
