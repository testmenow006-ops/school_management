<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Examresult extends Admin_Controller
{
    public $exam_type = array();

    public function __construct()
    {
        parent::__construct();
        $this->exam_type          = $this->config->item('exam_type');
        $this->attendence_exam    = $this->config->item('attendence_exam');
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->load->model(array('marksdivision_model', 'marksdivision_model'));
        $this->load->library('mailsmsconf');
        $this->load->library('media_storage');
    }

    private function isSchoolGradeType($exam_type)
    {
        $raw = strtolower(trim((string) $exam_type));
        return (
            $raw === 'school_grade_system' ||
            $raw === 'school_grade' ||
            $raw === 'grading' ||
            (strpos($raw, 'school') !== false && strpos($raw, 'grade') !== false)
        );
    }

    private function isProgressReportExamType($exam_type)
    {
        $raw = strtolower(trim((string) $exam_type));
        return in_array($raw, array(
            'activity_based_class_1_2',
            'marks_grades_remarks_class_3_5',
            'subject_marks_grades_remarks_class_3_5',
        ), true);
    }

    private function isPreSecondaryExamType($exam_type)
    {
        return strtolower(trim((string) $exam_type)) === 'pre_secondary_marksheet';
    }

    private function resolveMarksheetTemplate($template_id)
    {
        if ($template_id === 'preset:tps_progress_sheet') {
            return (object) array(
                'id'                => 'preset:tps_progress_sheet',
                'template'          => 'tps_progress_sheet',
                'template_key'      => 'tps_progress_sheet',
                'heading'           => '',
                'title'             => '',
                'exam_name'         => '',
                'school_name'       => $this->sch_setting_detail->name ?? '',
                'exam_center'       => '',
                'date'              => '',
                'content'           => '',
                'content_footer'    => '',
                'exam_session'      => 1,
                'is_name'           => 1,
                'is_father_name'    => 0,
                'is_mother_name'    => 0,
                'is_admission_no'   => 1,
                'is_roll_no'        => 0,
                'is_photo'          => 0,
                'is_class'          => 1,
                'is_section'        => 1,
                'is_dob'            => 0,
                'is_division'       => 0,
                'is_rank'           => 0,
                'is_teacher_remark' => 1,
                'header_image'      => '',
                'left_logo'         => '',
                'right_logo'        => '',
                'left_sign'         => '',
                'middle_sign'       => '',
                'right_sign'        => '',
                'background_img'    => '',
            );
        }

        if ($template_id === 'preset:preprimary_class_report') {
            return (object) array(
                'id'             => 'preset:preprimary_class_report',
                'template'       => 'preprimary_class_report',
                'template_key'   => 'preprimary_class_report',
                'school_name'    => $this->sch_setting_detail->name ?? '',
                'content_footer' => '',
                'background_img' => '',
            );
        }

        if ($template_id === 'preset:activity_based_class_1_2') {
            return (object) array(
                'id'             => 'preset:activity_based_class_1_2',
                'template'       => 'Activity-Based Assessment with A, B, C Grades (Class 1–2)',
                'template_key'   => 'activity_based_class_1_2',
                'school_name'    => $this->sch_setting_detail->name ?? '',
                'content_footer' => '',
                'background_img' => '',
            );
        }

        if ($template_id === 'preset:pre_secondary_marksheet') {
            return (object) array(
                'id'             => 'preset:pre_secondary_marksheet',
                'template'       => 'Pre-Secondary Examination Marksheet',
                'template_key'   => 'pre_secondary_marksheet',
                'school_name'    => $this->sch_setting_detail->name ?? '',
                'content_footer' => '',
                'background_img' => '',
            );
        }

        return $this->marksheet_model->get($template_id);
    }

    private function renderMarksheetHtml($template, $data)
    {
        if ($template && isset($template->id) && $template->id === 'preset:pre_secondary_marksheet') {
            $pre_sec_view = APPPATH . 'views/admin/examresult/templates/pre_secondary_marksheet.php';
            if (!file_exists($pre_sec_view)) {
                show_error('Dedicated Pre-Secondary Examination Marksheet template could not be loaded.', 500);
            }
            return $this->load->view('admin/examresult/templates/pre_secondary_marksheet', $data, true);
        }

        if ($template && isset($template->id) && $template->id === 'preset:activity_based_class_1_2') {
            return $this->load->view('admin/examresult/templates/activity_based_class_1_2', $data, true);
        }

        $is_preprimary = ($template && isset($template->id) && $template->id === 'preset:preprimary_class_report');
        $view_name     = $is_preprimary
            ? 'admin/examresult/templates/preprimary_class_report'
            : 'admin/examresult/_printpdfmarksheet';

        return $this->load->view($view_name, $data, true);
    }

    public function printCard()
    {
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('admitcard_template', $this->lang->line('template'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('post_exam_id', $this->lang->line('exam'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('post_exam_group_id', $this->lang->line('exam_group'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('exam_group_class_batch_exam_student_id[]', $this->lang->line('students'), 'required|trim|xss_clean');
        $data = array();

        if ($this->form_validation->run() == false) {
            $data = array(
                'admitcard_template'                     => form_error('admitcard_template'),
                'post_exam_id'                           => form_error('post_exam_id'),
                'post_exam_group_id'                     => form_error('post_exam_group_id'),
                'exam_group_class_batch_exam_student_id' => form_error('exam_group_class_batch_exam_student_id'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {
            $post_exam_id            = $this->input->post('post_exam_id');
            $post_exam_group_id      = $this->input->post('post_exam_group_id');
            $students_array          = $this->input->post('exam_group_class_batch_exam_student_id');
            $exam                    = $this->examgroup_model->getExamByID($post_exam_id);
            $data['exam']            = $exam;
            $exam_grades             = $this->grade_model->getByExamType($exam->exam_group_type);
            $data['exam_grades']     = $exam_grades;
            $data['admitcard']       = $this->admitcard_model->get($this->input->post('admitcard_template'));
            $data['exam_subjects']   = $this->batchsubject_model->getExamSubjects($post_exam_id);
            $data['student_details'] = $this->examstudent_model->getStudentsAdmitCardByExamAndStudentID($students_array, $post_exam_id);
            $data['sch_setting']     = $this->sch_setting_detail;
            $student_admit_cards     = $this->load->view('admin/admitcard/_printadmitcard', $data, true);
            $array                   = array('status' => '1', 'error' => '', 'page' => $student_admit_cards);
            echo json_encode($array);
        }
    }

    public function admitcard()
    {
        if (!$this->rbac->hasPrivilege('print_admit_card', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examresult/admitcard');
        $examgroup_result              = $this->examgroup_model->get();
        $data['examgrouplist']         = $examgroup_result;
        $class                         = $this->class_model->get();
        $data['title']                 = 'Add Batch';
        $data['title_list']            = 'Recent Batch';
        $data['examType']              = $this->exam_type;
        $data['classlist']             = $class;
        $session                       = $this->session_model->get();
        $data['sessionlist']           = $session;
        $data['current_session']      = $this->setting_model->getCurrentSession();
        $data['get_active_admitcard']  = $this->admitcard_model->get_active_admitcard();

        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam_group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
        } else {
            $exam_group_id       = $this->input->post('exam_group_id');
            $exam_id             = $this->input->post('exam_id');
            $session_id          = $this->input->post('session_id');
            $class_id            = $this->input->post('class_id');
            $section_id          = $this->input->post('section_id');
            $data['studentList'] = $this->examgroupstudent_model->searchExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id);
            $data['examList']    = $this->examgroup_model->getExamByExamGroup($exam_group_id, true);
            $data['exam_id']     = $exam_id;
            $data['exam_group_id'] = $exam_group_id;
        }
        $data['sch_setting'] = $this->sch_setting_detail;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/admitcard', $data);
        $this->load->view('layout/footer', $data);
    }

    public function marksheet()
    {
        if (!$this->rbac->hasPrivilege('print_marksheet', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examresult/marksheet');
        $examgroup_result      = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;
        $marksheet_result      = $this->marksheet_model->get();
        $data['marksheetlist'] = $marksheet_result;
        $class                 = $this->class_model->get();
        $data['title']         = 'Add Batch';
        $data['title_list']    = 'Recent Batch';
        $data['examType']      = $this->exam_type;
        $data['classlist']     = $class;
        $session               = $this->session_model->get();
        $data['sessionlist']   = $session;

        $posted_exam_group_id = (int) $this->input->post('exam_group_id');
        $posted_exam_id       = (int) $this->input->post('exam_id');
        $selected_exam_type   = '';
        if ($posted_exam_id > 0) {
            $sel_exam = $this->examgroup_model->getExamByID($posted_exam_id);
            if ($sel_exam && !empty($sel_exam->exam_group_type)) {
                $selected_exam_type = strtolower(trim((string) $sel_exam->exam_group_type));
            }
        }
        if ($selected_exam_type === '' && $posted_exam_group_id > 0) {
            $sel_grp = $this->examgroup_model->get($posted_exam_group_id);
            if ($sel_grp && !empty($sel_grp->exam_type)) {
                $selected_exam_type = strtolower(trim((string) $sel_grp->exam_type));
            }
        }

        if (!$this->isProgressReportExamType($selected_exam_type) && !$this->isPreSecondaryExamType($selected_exam_type)) {
            $this->form_validation->set_rules('marksheet', $this->lang->line('marksheet_template'), 'trim|required|xss_clean');
        }
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam_group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
        } else {
            $exam_group_id = $this->input->post('exam_group_id');
            $exam_id       = $this->input->post('exam_id');
            $session_id    = $this->input->post('session_id');
            $class_id      = $this->input->post('class_id');
            $section_id    = $this->input->post('section_id');

            if ($this->isPreSecondaryExamType($selected_exam_type)) {
                $marksheet_template = 'preset:pre_secondary_marksheet';
            } elseif ($this->isProgressReportExamType($selected_exam_type)) {
                $marksheet_template = 'preset:activity_based_class_1_2';
            } else {
                $marksheet_template = $this->input->post('marksheet');
            }
            $data['marksheet_template'] = $marksheet_template;
            $data['studentList']        = $this->examgroupstudent_model->searchExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id);
            $data['examList']           = $this->examgroup_model->getExamByExamGroup($exam_group_id, true);
            $data['exam_id']            = $exam_id;
            $data['exam_group_id']      = $exam_group_id;
        }
        $data['sch_setting'] = $this->sch_setting_detail;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/marksheet', $data);
        $this->load->view('layout/footer', $data);
    }

    public function finalmarksheet()
    {
        if (!$this->rbac->hasPrivilege('print_marksheet', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examresult/finalmarksheet');

        $examgroup_result      = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        // Allow only the custom marksheet template
        $all_marksheets = $this->marksheet_model->get();
        $custom_only    = array();
        if (!empty($all_marksheets)) {
            foreach ($all_marksheets as $ms) {
                $tpl_name = strtolower(trim((string) ($ms->template ?? '')));
                if (strpos($tpl_name, 'custom') !== false || strpos($tpl_name, 'academic progress') !== false) {
                    $custom_only[] = $ms;
                }
            }
            if (empty($custom_only)) {
                $custom_only = $all_marksheets;
            }
        }
        $data['marksheetlist'] = $custom_only;

        $class               = $this->class_model->get();
        $data['title']       = 'Final Marksheet';
        $data['title_list']  = 'Final Marksheet';
        $data['examType']    = $this->exam_type;
        $data['classlist']   = $class;
        $session             = $this->session_model->get();
        $data['sessionlist'] = $session;

        // Force custom template even on POST
        $default_template_id = !empty($custom_only) ? $custom_only[0]->id : '';
        $posted_template     = $this->input->post('marksheet');
        $valid_ids           = array_map(function ($m) {
            return (string) $m->id;
        }, $custom_only);
        $locked_template     = in_array((string) $posted_template, $valid_ids, true) ? $posted_template : $default_template_id;
        $_POST['marksheet']  = $locked_template;

        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam_group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
        } else {
            $exam_group_id = $this->input->post('exam_group_id');
            $exam_id       = $this->input->post('exam_id');
            $session_id    = $this->input->post('session_id');
            $class_id      = $this->input->post('class_id');
            $section_id    = $this->input->post('section_id');

            $data['marksheet_template'] = $locked_template;
            $data['studentList']        = $this->examgroupstudent_model->searchExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id);
            $data['examList']           = $this->examgroup_model->getExamByExamGroup($exam_group_id, true);
            $data['exam_id']            = $exam_id;
            $data['exam_group_id']      = $exam_group_id;
        }

        $data['sch_setting'] = $this->sch_setting_detail;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/finalmarksheet', $data);
        $this->load->view('layout/footer', $data);
    }

    public function consolidated_pdf()
    {
        if (!$this->rbac->hasPrivilege('print_marksheet', 'can_view') && !$this->rbac->hasPrivilege('student', 'can_view')) {
            access_denied();
        }

        $student_id         = (int) $this->input->post('student_id');
        $student_session_id = (int) $this->input->post('student_session_id');
        $session_id         = (int) $this->input->post('session_id');
        $post_exam_id       = (int) $this->input->post('post_exam_id');
        $type               = trim((string) $this->input->post('type'));

        if ($student_id <= 0) {
            if ($type === 'email') {
                echo json_encode(array('status' => 0, 'message' => 'Invalid student ID for consolidated marksheet.'));
                return;
            }
            show_error('Invalid student ID for consolidated marksheet.', 400);
        }

        try {
            if ($session_id <= 0 && $post_exam_id > 0) {
                $exam_row = $this->examgroup_model->getExamByID($post_exam_id);
                if ($exam_row && !empty($exam_row->session_id)) {
                    $session_id = (int) $exam_row->session_id;
                }
            }

            $consolidated = $this->examresult_model->getConsolidatedStudentMarksheet($student_id, $session_id, $student_session_id);
            if (empty($consolidated)) {
                if ($type === 'email') {
                    echo json_encode(array('status' => 0, 'message' => 'Student session record could not be resolved.'));
                    return;
                }
                show_error('Student session record could not be resolved for consolidated marksheet.', 404);
            }

            $tpl_path = APPPATH . 'views/admin/examresult/templates/consolidated_final_marksheet.php';
            if (!file_exists($tpl_path)) {
                if ($type === 'email') {
                    echo json_encode(array('status' => 0, 'message' => 'Consolidated Final Marksheet template file is missing.'));
                    return;
                }
                show_error('Consolidated Final Marksheet template file is missing.', 500);
            }

            if ($type === 'email') {
                $student_data   = $this->student_model->get($student_id);
                $student_email  = trim((string) ($student_data['email'] ?? ''));
                $guardian_email = trim((string) ($student_data['guardian_email'] ?? ''));
                $recipient_email = ($student_email !== '') ? $student_email : $guardian_email;
                if ($recipient_email === '') {
                    echo json_encode(array('status' => 0, 'message' => 'No registered email address found for this student.'));
                    return;
                }
                if (empty($this->mail_config)) {
                    echo json_encode(array('status' => 0, 'message' => 'Email configuration is not set up.'));
                    return;
                }
            }

            $data['consolidated'] = $consolidated;
            $data['sch_setting']  = $this->sch_setting_detail;
            $html                 = $this->load->view('admin/examresult/templates/consolidated_final_marksheet', $data, true);

            $this->load->library('m_pdf');
            $mpdf = $this->m_pdf->load(array(
                'tempDir'       => APPPATH . 'tmp',
                'mode'          => 'utf-8',
                'default_font'  => 'roboto',
                'format'        => 'A4-L',
                'margin_left'   => 8,
                'margin_right'  => 8,
                'margin_top'    => 8,
                'margin_bottom' => 8,
            ));

            $css_path   = FCPATH . 'backend/pdf_style.css';
            $stylesheet = file_exists($css_path) ? (string) file_get_contents($css_path) : '';
            if ($stylesheet !== '') {
                $mpdf->WriteHTML($stylesheet, 1);
            }
            $mpdf->SetDisplayMode('fullpage');
            $mpdf->autoScriptToLang = true;
            $mpdf->baseScript       = 1;
            $mpdf->autoLangToFont   = true;
            $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);

            if ($type === 'email') {
                $pdf_bytes    = $mpdf->Output('', 'S');
                $stu_row      = $consolidated['student'];
                $student_name = $this->customlib->getFullName(
                    $stu_row['firstname'] ?? '',
                    $stu_row['middlename'] ?? '',
                    $stu_row['lastname'] ?? '',
                    $this->sch_setting_detail->middlename ?? 0,
                    $this->sch_setting_detail->lastname ?? 0
                );
                $safe_name = trim((string) preg_replace('/[^A-Za-z0-9_-]+/', '_', $student_name), '_');
                if ($safe_name === '') {
                    $safe_name = 'Student_' . $student_id;
                }
                $attachment_name = $safe_name . '_Consolidated_Marksheet';
                $subject         = 'Consolidated Final Marksheet - ' . ($student_name !== '' ? $student_name : $stu_row['admission_no']);
                $body            = '<p>Dear ' . html_escape($student_name !== '' ? $student_name : 'Student') . ',</p>' .
                    '<p>Please find attached your Consolidated Final Marksheet for session <strong>' . html_escape($stu_row['session'] ?? '') . '</strong>.</p>';

                $this->load->library('mailer');
                $sent = $this->mailer->send_mail_marksheet($recipient_email, $subject, $body, $pdf_bytes, $attachment_name);
                if ($sent) {
                    echo json_encode(array('status' => 1, 'message' => $this->lang->line('mail_sent_successfully')));
                } else {
                    echo json_encode(array('status' => 0, 'message' => 'Failed to send consolidated marksheet email.'));
                }
                return;
            }

            $admission_no = !empty($consolidated['student']['admission_no']) ? preg_replace('/[^A-Za-z0-9_-]/', '_', $consolidated['student']['admission_no']) : $student_id;
            $filename     = 'consolidated_marksheet_' . $admission_no . '.pdf';
            $dest         = ($type === 'download') ? 'D' : 'I';

            if (ob_get_length()) {
                ob_end_clean();
            }
            $mpdf->Output($filename, $dest);
        } catch (\Throwable $e) {
            $err_line = '[' . date('Y-m-d H:i:s') . '] Consolidated PDF failed (student_id=' . $student_id . ', student_session_id=' . $student_session_id . '): ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine() . PHP_EOL;
            @error_log($err_line);
            @file_put_contents(APPPATH . 'logs/consolidated_pdf_error.log', $err_line, FILE_APPEND);
            log_message('error', $err_line);
            if ($type === 'email') {
                echo json_encode(array('status' => 0, 'message' => 'Failed to generate or send consolidated marksheet email.'));
                return;
            }
            show_error('Failed to generate consolidated marksheet PDF.', 500);
        }
    }

    public function pdftmarksheet()
    {
        $student_id                             = $this->input->post('student_id');
        $post_exam_id                           = $this->input->post('post_exam_id');
        $post_exam_group_id                     = $this->input->post('post_exam_group_id');
        $exam_group_class_batch_exam_student_id = $this->input->post('exam_group_class_batch_exam_student_id');

        $exam                 = !empty($post_exam_id) ? $this->examgroup_model->getExamByID($post_exam_id) : null;
        $exam_type_for_grades = ($exam && !empty($exam->exam_group_type)) ? trim((string) $exam->exam_group_type) : '';
        if ($exam_type_for_grades === '' && !empty($post_exam_group_id)) {
            $grp_row = $this->examgroup_model->get($post_exam_group_id);
            if ($grp_row && !empty($grp_row->exam_type)) {
                $exam_type_for_grades = trim((string) $grp_row->exam_type);
            }
        }

        if ($this->isPreSecondaryExamType($exam_type_for_grades)) {
            $template = $this->resolveMarksheetTemplate('preset:pre_secondary_marksheet');
            if (!$template || empty($template->id) || $template->id !== 'preset:pre_secondary_marksheet') {
                show_error('Dedicated Pre-Secondary Examination Marksheet template could not be resolved.', 500);
            }
        } elseif ($this->isProgressReportExamType($exam_type_for_grades)) {
            $template = $this->resolveMarksheetTemplate('preset:activity_based_class_1_2');
        } else {
            $template = $this->resolveMarksheetTemplate($this->input->post('marksheet_template'));
        }
        $data['template'] = $template;
        $data['exam']     = $exam;
        $marks_division       = $this->marksdivision_model->get();
        $data['marks_division'] = is_array($marks_division) || is_object($marks_division) ? $marks_division : array();
        $student_data         = !empty($student_id) ? $this->student_model->get($student_id) : array();
        $exam_grades          = ($exam_type_for_grades !== '') ? $this->grade_model->getByExamType($exam_type_for_grades) : array();
        $data['exam_grades']  = is_array($exam_grades) || is_object($exam_grades) ? $exam_grades : array();
        $data['marksheet']    = $this->examresult_model->getStudentExamResults($post_exam_id, $post_exam_group_id, $exam_group_class_batch_exam_student_id, $student_id);
        $data['sch_setting']  = $this->sch_setting_detail;
        $html                 = $this->renderMarksheetHtml($template, $data);

        $type = $this->input->post('type');

        try {
            $this->load->library('m_pdf');
            $mpdf = $this->m_pdf->load();

            $css_path   = FCPATH . 'backend/pdf_style.css';
            $stylesheet = file_exists($css_path) ? (string) file_get_contents($css_path) : '';

            if (!empty($template->background_img)) {
                $bg_file = FCPATH . 'uploads/marksheet/' . ltrim((string) $template->background_img, '/');
                if (file_exists($bg_file)) {
                    $mpdf->SetDefaultBodyCSS('background', "url('" . str_replace('\\', '/', $bg_file) . "')");
                    $mpdf->SetDefaultBodyCSS('background-image-resize', 6);
                }
            }

            if ($stylesheet !== '') {
                $mpdf->WriteHTML($stylesheet, 1);
            }
            $mpdf->SetWatermarkText("", .2);
            $mpdf->SetDisplayMode('fullpage');
            $mpdf->showWatermarkText = true;
            $mpdf->autoScriptToLang  = true;
            $mpdf->baseScript        = 1;
            $mpdf->autoLangToFont    = true;
            $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);

            if ($type == "email") {
                $content        = $mpdf->Output(random_string() . '.pdf', 'S');
                $student_value  = $data['marksheet']['student'] ?? array();
                $exam_roll_no   = (!empty($exam->use_exam_roll_no)) ? ($student_value['exam_roll_no'] ?? '') : ($student_value['student_roll_no'] ?? '');
                $student_name   = $this->customlib->getFullName($student_data['firstname'] ?? '', $student_data['middlename'] ?? '', $student_data['lastname'] ?? '', $data['sch_setting']->middlename ?? 0, $data['sch_setting']->lastname ?? 0);
                $sender_details = array(
                    'email'              => $student_data['email'] ?? '',
                    'student_name'       => $student_name,
                    'class'              => $student_data['class'] ?? '',
                    'section'            => $student_data['section'] ?? '',
                    'admission_no'       => $student_data['admission_no'] ?? '',
                    'roll_no'            => $student_data['roll_no'] ?? '',
                    'admit_card_roll_no' => $exam_roll_no,
                    'dob'                => $student_data['dob'] ?? '',
                    'guardian_name'      => $student_data['guardian_name'] ?? '',
                    'guardian_relation'  => $student_data['guardian_relation'] ?? '',
                    'guardian_phone'     => $student_data['guardian_phone'] ?? '',
                    'father_name'        => $student_data['father_name'] ?? '',
                    'father_phone'       => $student_data['father_phone'] ?? '',
                    'mother_name'        => $student_data['mother_name'] ?? '',
                    'gender'             => $student_data['gender'] ?? '',
                    'guardian_email'     => $student_data['guardian_email'] ?? '',
                    'exam'               => $exam->exam ?? '',
                );
                $this->mailsmsconf->mailsms('email_pdf_exam_marksheet', $sender_details, '', '', $content);
                echo json_encode(array('status' => 1, 'message' => $this->lang->line('mail_sent_successfully')));
                return;
            }

            if ($type == "download") {
                if (ob_get_length()) {
                    ob_end_clean();
                }
                $mpdf->Output(random_string() . '.pdf', 'I');
                return;
            }

            echo json_encode(array('status' => 0, 'message' => $this->lang->line('something_went_wrong')));
        } catch (\Throwable $e) {
            if ($type == "download") {
                $this->output->set_status_header(500);
                echo 'PDF Error: ' . $e->getMessage() . ' in ' . basename($e->getFile()) . ':' . $e->getLine();
                return;
            }
            echo json_encode(array('status' => 0, 'message' => $e->getMessage()));
        }
    }

    public function printmarksheet()
    {
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('post_exam_id', $this->lang->line('exam'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('post_exam_group_id', $this->lang->line('exam_group'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('exam_group_class_batch_exam_student_id[]', $this->lang->line('students'), 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'post_exam_id'                           => form_error('post_exam_id'),
                'post_exam_group_id'                     => form_error('post_exam_group_id'),
                'exam_group_class_batch_exam_student_id' => form_error('exam_group_class_batch_exam_student_id'),
            );
            echo json_encode(array('status' => 0, 'error' => $data));
            return;
        }

        $post_exam_id           = $this->input->post('post_exam_id');
        $post_exam_group_id     = $this->input->post('post_exam_group_id');
        $students_array         = $this->input->post('exam_group_class_batch_exam_student_id');
        $marks_division         = $this->marksdivision_model->get();
        $data['marks_division'] = is_array($marks_division) || is_object($marks_division) ? $marks_division : array();
        $exam                   = !empty($post_exam_id) ? $this->examgroup_model->getExamByID($post_exam_id) : null;
        $exam_type_for_grades   = ($exam && !empty($exam->exam_group_type)) ? trim((string) $exam->exam_group_type) : '';
        if ($exam_type_for_grades === '' && !empty($post_exam_group_id)) {
            $grp_row = $this->examgroup_model->get($post_exam_group_id);
            if ($grp_row && !empty($grp_row->exam_type)) {
                $exam_type_for_grades = trim((string) $grp_row->exam_type);
            }
        }

        if ($this->isPreSecondaryExamType($exam_type_for_grades)) {
            $template = $this->resolveMarksheetTemplate('preset:pre_secondary_marksheet');
            if (!$template || empty($template->id) || $template->id !== 'preset:pre_secondary_marksheet') {
                show_error('Dedicated Pre-Secondary Examination Marksheet template could not be resolved.', 500);
            }
        } elseif ($this->isProgressReportExamType($exam_type_for_grades)) {
            $template = $this->resolveMarksheetTemplate('preset:activity_based_class_1_2');
        } else {
            $template = $this->resolveMarksheetTemplate($this->input->post('marksheet_template'));
        }
        $data['template'] = $template;
        $data['exam']     = $exam;
        $exam_grades            = ($exam_type_for_grades !== '') ? $this->grade_model->getByExamType($exam_type_for_grades) : array();
        $data['exam_grades']    = is_array($exam_grades) || is_object($exam_grades) ? $exam_grades : array();
        $data['marksheet']      = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
        $data['sch_setting']    = $this->sch_setting_detail;
        $html                   = $this->renderMarksheetHtml($template, $data);

        try {
            $this->load->library('m_pdf');
            $mpdf = $this->m_pdf->load();

            $css_path   = FCPATH . 'backend/pdf_style.css';
            $stylesheet = file_exists($css_path) ? (string) file_get_contents($css_path) : '';

            if (!empty($template->background_img)) {
                $bg_file = FCPATH . 'uploads/marksheet/' . ltrim((string) $template->background_img, '/');
                if (file_exists($bg_file)) {
                    $mpdf->SetDefaultBodyCSS('background', "url('" . str_replace('\\', '/', $bg_file) . "')");
                    $mpdf->SetDefaultBodyCSS('background-image-resize', 6);
                }
            }

            if ($stylesheet !== '') {
                $mpdf->WriteHTML($stylesheet, 1);
            }
            $mpdf->SetWatermarkText("", .2);
            $mpdf->SetDisplayMode('fullpage');
            $mpdf->showWatermarkText = true;
            $mpdf->autoScriptToLang  = true;
            $mpdf->baseScript        = 1;
            $mpdf->autoLangToFont    = true;
            $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);

            if (ob_get_length()) {
                ob_end_clean();
            }
            $mpdf->Output(random_string() . '.pdf', 'I');
        } catch (\Throwable $e) {
            $this->output->set_status_header(500);
            echo 'PDF Error: ' . $e->getMessage() . ' in ' . basename($e->getFile()) . ':' . $e->getLine();
        }
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('exam_result', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/Examresult');
        $examgroup_result      = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;
        $marksheet_result      = $this->marksheet_model->get();
        $data['marksheetlist'] = $marksheet_result;
        $class                 = $this->class_model->get();
        $data['title']         = 'Add Batch';
        $data['title_list']    = 'Recent Batch';
        $data['examType']      = $this->exam_type;
        $data['classlist']     = $class;
        $session               = $this->session_model->get();
        $data['sessionlist']   = $session;
        $data['current_session'] = $this->setting_model->getCurrentSession();

        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam_group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == true) {
            $exam_group_id              = $this->input->post('exam_group_id');
            $exam_id                    = $this->input->post('exam_id');
            $session_id                 = $this->input->post('session_id');
            $class_id                   = $this->input->post('class_id');
            $section_id                 = $this->input->post('section_id');
            $marksheet_template         = $this->input->post('marksheet');
            $data['marksheet_template'] = $marksheet_template;
            $exam_details               = $this->examgroup_model->getExamByID($exam_id);
            $studentList                = $this->examgroupstudent_model->searchExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id);
            $exam_subjects              = $this->batchsubject_model->getExamSubjects($exam_id);
            $data['subjectList']        = $exam_subjects;

            if (!empty($studentList)) {
                foreach ($studentList as $student_key => $student_value) {
                    $studentList[$student_key]->subject_results = $this->examresult_model->getStudentResultByExam($exam_id, $student_value->exam_group_class_batch_exam_student_id);
                }
            }

            $data['studentList']   = $studentList;
            $exam_grades           = $this->grade_model->getByExamType($exam_details->exam_group_type);
            $data['exam_grades']   = $exam_grades;
            $data['exam_details']  = $exam_details;
            $data['exam_id']       = $exam_id;
            $data['exam_group_id'] = $exam_group_id;
        }
        $data['sch_setting'] = $this->sch_setting_detail;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/index', $data);
        $this->load->view('layout/footer', $data);
    }

    public function getStudentMarksForEdit()
    {
        $student_id = $this->input->post('student_id', true);
        $exam_id    = $this->input->post('exam_id', true);
        if (empty($student_id) || empty($exam_id)) {
            echo json_encode([
                'status'   => false,
                'message'  => 'Invalid student or exam.',
                'csrfHash' => $this->security->get_csrf_hash(),
            ]);
            return;
        }

        $exam_details    = $this->examgroup_model->getExamByID($exam_id);
        $is_school_grade = $this->isSchoolGradeType($exam_details->exam_group_type ?? '');

        $default_school_grades = ['E', 'O', 'V', 'G', 'S', 'F'];
        $grade_options         = [];

        if ($is_school_grade) {
            if (!empty($exam_details->exam_group_type)) {
                $raw_grades = $this->grade_model->getByExamType($exam_details->exam_group_type);
                if (!empty($raw_grades) && (is_array($raw_grades) || is_object($raw_grades))) {
                    foreach ($raw_grades as $g) {
                        $g_name = trim((string) (is_object($g) ? ($g->name ?? '') : ($g['name'] ?? '')));
                        if ($g_name !== '' && !in_array($g_name, $grade_options, true)) {
                            $grade_options[] = $g_name;
                        }
                    }
                }
            }
            if (empty($grade_options)) {
                $grade_options = $default_school_grades;
            }
        }

        $exam_student = $this->db
            ->get_where('exam_group_class_batch_exam_students', [
                'student_id'                     => $student_id,
                'exam_group_class_batch_exam_id' => $exam_id,
            ])
            ->row();
        $subjects  = $this->batchsubject_model->getExamSubjects($exam_id);
        $marks_map = [];
        if ($exam_student) {
            $existing_rows = $this->examresult_model->getStudentResultByExam($exam_id, $exam_student->id);
            if (!empty($existing_rows)) {
                foreach ($existing_rows as $row) {
                    $subj_key = isset($row->exam_group_class_batch_exam_subject_id) ? $row->exam_group_class_batch_exam_subject_id : $row->subject_id;
                    $marks_map[$subj_key] = $row;
                }
            }
        }
        $payload = [];
        if (!empty($subjects)) {
            foreach ($subjects as $subj) {
                $saved       = $marks_map[$subj->id] ?? ($marks_map[$subj->subject_id] ?? null);
                $saved_grade = '';
                if ($saved) {
                    $saved_grade = trim((string) ($saved->grade ?? ''));
                    if ($saved_grade === '' && isset($saved->get_marks) && !is_numeric($saved->get_marks)) {
                        $saved_grade = trim((string) $saved->get_marks);
                    }
                }
                if ($is_school_grade && $saved_grade !== '' && !in_array($saved_grade, $grade_options, true)) {
                    $grade_options[] = $saved_grade;
                }
                $payload[] = [
                    'exam_subject_id' => $subj->id,
                    'subject_id'      => $subj->subject_id,
                    'subject_name'    => $subj->subject_name,
                    'subject_code'    => $subj->subject_code,
                    'min_marks'       => $subj->min_marks,
                    'max_marks'       => $subj->max_marks,
                    'get_marks'       => $saved ? $saved->get_marks : '',
                    'grade'           => $saved_grade,
                    'note'            => $saved ? (string) ($saved->note ?? '') : '',
                ];
            }
        }
        echo json_encode([
            'status'          => true,
            'is_school_grade' => $is_school_grade,
            'grades'          => $grade_options,
            'subjects'        => $payload,
            'csrfHash'        => $this->security->get_csrf_hash(),
        ]);
    }

    public function updateStudentMarks()
    {
        $student_id  = $this->input->post('student_id', true);
        $exam_id     = $this->input->post('exam_id', true);
        $marks_input = $this->input->post('marks');
        if (empty($student_id) || empty($exam_id) || !is_array($marks_input)) {
            echo json_encode([
                'status'   => false,
                'message'  => 'Invalid marks payload.',
                'csrfHash' => $this->security->get_csrf_hash(),
            ]);
            return;
        }

        $exam_details    = $this->examgroup_model->getExamByID($exam_id);
        $is_school_grade = $this->isSchoolGradeType($exam_details->exam_group_type ?? '');
        $has_grade_col   = $this->db->field_exists('grade', 'exam_group_exam_results');

        $exam_student = $this->db
            ->get_where('exam_group_class_batch_exam_students', [
                'student_id'                     => $student_id,
                'exam_group_class_batch_exam_id' => $exam_id,
            ])
            ->row();
        if (!$exam_student) {
            echo json_encode([
                'status'   => false,
                'message'  => 'Student exam record not found.',
                'csrfHash' => $this->security->get_csrf_hash(),
            ]);
            return;
        }
        $this->db->trans_start();
        foreach ($marks_input as $exam_subject_id => $item) {
            $where = [
                'exam_group_class_batch_exam_student_id' => $exam_student->id,
                'exam_group_class_batch_exam_subject_id' => $exam_subject_id,
            ];
            $existing = $this->db->get_where('exam_group_exam_results', $where)->row();

            if ($is_school_grade) {
                $grade_val     = strtoupper(trim((string) ($item['grade'] ?? '')));
                $note_provided = array_key_exists('note', $item);
                $note_val      = $note_provided
                    ? trim((string) $item['note'])
                    : ($existing ? (string) ($existing->note ?? '') : '');

                $update_data = [];
                if ($has_grade_col) {
                    $update_data['grade'] = $grade_val;
                }
                if ($note_provided) {
                    $update_data['note'] = $note_val;
                } elseif (!$has_grade_col) {
                    $update_data['note'] = $existing ? ($existing->note ?? '') : '';
                }

                if ($existing) {
                    if (!empty($update_data)) {
                        $this->db->where('id', $existing->id)->update('exam_group_exam_results', $update_data);
                    }
                } else {
                    $insert_data = array_merge($where, [
                        'get_marks'  => 0,
                        'attendence' => 'present',
                        'note'       => $note_val,
                    ]);
                    if ($has_grade_col) {
                        $insert_data['grade'] = $grade_val;
                    }
                    $this->db->insert('exam_group_exam_results', $insert_data);
                }
            } else {
                $get_marks = (isset($item['get_marks']) && $item['get_marks'] !== '') ? (float) $item['get_marks'] : 0;
                $max_marks = isset($item['max_marks']) ? (float) $item['max_marks'] : 0;
                if ($max_marks > 0 && $get_marks > $max_marks) {
                    $this->db->trans_rollback();
                    echo json_encode([
                        'status'   => false,
                        'message'  => 'Marks (' . $get_marks . ') cannot be greater than max marks (' . $max_marks . ').',
                        'csrfHash' => $this->security->get_csrf_hash(),
                    ]);
                    return;
                }
                if ($existing) {
                    $this->db->where('id', $existing->id)->update('exam_group_exam_results', [
                        'get_marks' => $get_marks,
                    ]);
                } else {
                    $this->db->insert('exam_group_exam_results', array_merge($where, [
                        'get_marks'  => $get_marks,
                        'attendence' => 'present',
                        'note'       => '',
                    ]));
                }
            }
        }
        $this->db->trans_complete();
        if ($this->db->trans_status() === false) {
            echo json_encode([
                'status'   => false,
                'message'  => 'Database update failed.',
                'csrfHash' => $this->security->get_csrf_hash(),
            ]);
            return;
        }
        echo json_encode([
            'status'   => true,
            'message'  => 'Marks updated.',
            'csrfHash' => $this->security->get_csrf_hash(),
        ]);
    }

    public function updaterank()
    {
        $exam_group_class_batch_exam_id         = $this->input->post('exam_group_class_batch_exam_id');
        $exam_group_class_batch_exam_student_id = $this->input->post('exam_group_class_batch_exam_student_id');
        if (!empty($exam_group_class_batch_exam_student_id)) {
            $exam_group_class_batch_exam_students = array();
            foreach ($exam_group_class_batch_exam_student_id as $exam_student_id_key => $exam_student_id_value) {
                $exam_group_class_batch_exam_students[] = array(
                    'id'   => $exam_student_id_value,
                    'rank' => $this->input->post('exam_group_class_batch_exam_student_id_' . $exam_student_id_value),
                );
            }
            $this->examresult_model->updaterank($exam_group_class_batch_exam_students, $exam_group_class_batch_exam_id);
        }
        $array = array('status' => '1', 'message' => $this->lang->line('update_message'));
        echo json_encode($array);
    }

    public function examrank()
    {
        $exam_id       = $this->input->post('exam_id');
        $studentList   = $this->examgroupstudent_model->searchExamStudentsByExam($exam_id);
        $exam_details  = $this->examgroup_model->getExamByID($exam_id);
        $exam_subjects = $this->batchsubject_model->getExamSubjects($exam_id);
        $subjectList   = $exam_subjects;
        if (!empty($studentList)) {
            foreach ($studentList as $student_key => $student_value) {
                $studentList[$student_key]->subject_results = $this->examresult_model->getStudentResultByExam($exam_id, $student_value->exam_group_class_batch_exam_student_id);
            }
        }
        $data['subjectList']  = $exam_subjects;
        $data['studentList']  = $studentList;
        $exam_grades          = $this->grade_model->getByExamType($exam_details->exam_group_type);
        $data['exam_grades']  = $exam_grades;
        $data['exam_details'] = $exam_details;
        $data['exam_id']      = $exam_id;
        $data['sch_setting']  = $this->sch_setting_detail;
        $page                 = $this->load->view('admin/examresult/_partialexamrank', $data, true);
        $array                = array('status' => '1', 'page' => $page, 'exam_details' => $exam_details, 'message' => $this->lang->line('success_message'));
        echo json_encode($array);
    }

    public function getStudentByClassBatch()
    {
        $class_id            = $this->input->post('class_id');
        $section_id          = $this->input->post('section_id');
        $session_id          = $this->input->post('session_id');
        $data['studentList'] = $this->examgroupstudent_model->searchStudentByClassSectionSession($class_id, $section_id, $session_id);
        echo json_encode($data);
    }

    public function getExamGroupByStudent()
    {
        $student_id          = $this->input->post('student_id');
        $data['examgrouplist'] = $this->examgroup_model->getExamGroupByStudent($student_id);
        echo json_encode($data);
    }

    public function studentresult()
    {
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam_group_id'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('student_id', $this->lang->line('student_id'), 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'exam_group_id' => form_error('exam_group_id'),
                'student_id'    => form_error('student_id'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {
            $student_id         = $this->input->post('student_id');
            $exam_group_id      = $this->input->post('exam_group_id');
            $exam_group_exam_id = $this->input->post('exam_id');
            $examresult         = array();
            $exam_grades        = array();

            if ($exam_group_exam_id != "") {
                $examresult          = $this->examgroup_model->getExamResultDetailStudent($exam_group_exam_id, $exam_group_id, $student_id);
                $data['examresult']  = $examresult;
                $exam_grades         = $this->grade_model->getByExamType($examresult->exam_type);
                $data['exam_grades'] = $exam_grades;
                $examresult          = $this->load->view('admin/examresult/_getExam', $data, true);
            } else {
                $exam_group               = $this->examgroup_model->get($exam_group_id);
                $data['exam_group']       = $exam_group;
                $exam_grades              = $this->grade_model->getByExamType($exam_group->exam_type);
                $data['exam_grades']      = $exam_grades;
                $exam_result              = $this->examgroup_model->getExamGroupExamsResultByStudentID($exam_group_id, $student_id);
                $data['examresult']       = $exam_result;
                $exam_connections         = $this->examgroup_model->getExamGroupConnection($exam_group_id);
                $data['exam_connections'] = $exam_connections;
                $examresult               = $this->load->view('admin/examresult/_getExamGroupResult', $data, true);
            }

            $data['exam_grades'] = $exam_grades;
            $array               = array('status' => '1', 'result' => $examresult, 'message' => $this->lang->line('success_message'));
            echo json_encode($array);
        }
    }

    public function getStudentCurrentResult()
    {
        $this->form_validation->set_rules('student_session_id', $this->lang->line('student_id'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $msg = array(
                'student_session_id' => form_error('student_session_id'),
            );
            $array = array('status' => 0, 'error' => $msg);
        } else {
            $student_session_id          = $this->input->post('student_session_id');
            $data['exam_grades']         = $this->grade_model->get();
            $exam_groups_attempt         = $this->examgroup_model->getExamGroupByStudentSession($student_session_id);
            $data['exam_groups_attempt'] = $exam_groups_attempt;
            $examresult                  = $this->load->view('admin/examresult/_getExamGroupResult', $data, true);
            $array                       = array('status' => 1, 'error' => '', 'result' => $examresult);
        }
        echo json_encode($array);
    }

    public function generatemarksheet()
    {
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam_id'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('check[]', $this->lang->line('students'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $msg = array(
                'exam_id' => form_error('exam_id'),
                'check'   => form_error('check'),
            );
            $array = array('status' => 0, 'error' => $msg);
        } else {
            $exam_id         = $this->input->post('exam_id');
            $students        = $this->input->post('check');
            $exam            = $this->examgroup_model->getExamByID($exam_id);
            $exam_id         = $exam->id;
            $students_result = array();
            if (!empty($students)) {
                foreach ($students as $student_key => $student_value) {
                    $students_result[] = $this->examresult_model->getStudentExamResult($exam_id, $student_value);
                }
            }
            echo json_encode(array('status' => 1, 'result' => $students_result));
            return;
        }
        echo json_encode($array);
    }

    public function rankreport()
    {
        if (!$this->rbac->hasPrivilege('rank_report', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/examinations');
        $this->session->set_userdata('subsub_menu', 'Reports/examinations/rankreport');
        $examgroup_result      = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;
        $marksheet_result      = $this->marksheet_model->get();
        $data['marksheetlist'] = $marksheet_result;
        $class                 = $this->class_model->get();
        $data['title']         = 'Add Batch';
        $data['title_list']    = 'Recent Batch';
        $data['examType']      = $this->exam_type;
        $data['classlist']     = $class;
        $session               = $this->session_model->get();
        $data['sessionlist']   = $session;

        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam_group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == true) {
            $exam_group_id              = $this->input->post('exam_group_id');
            $exam_id                    = $this->input->post('exam_id');
            $session_id                 = $this->input->post('session_id');
            $class_id                   = $this->input->post('class_id');
            $section_id                 = $this->input->post('section_id');
            $marksheet_template         = $this->input->post('marksheet');
            $data['marksheet_template'] = $marksheet_template;
            $exam_details               = $this->examgroup_model->getExamByID($exam_id);
            $studentList                = $this->examgroupstudent_model->searchExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id);
            $exam_subjects              = $this->batchsubject_model->getExamSubjects($exam_id);
            $data['subjectList']        = $exam_subjects;

            if (!empty($studentList)) {
                foreach ($studentList as $student_key => $student_value) {
                    $studentList[$student_key]->subject_results = $this->examresult_model->getStudentResultByExam($exam_id, $student_value->exam_group_class_batch_exam_student_id);
                }
            }

            $data['studentList']   = $studentList;
            $exam_grades           = $this->grade_model->getByExamType($exam_details->exam_group_type);
            $data['exam_grades']   = $exam_grades;
            $data['exam_details']  = $exam_details;
            $data['exam_id']       = $exam_id;
            $data['exam_group_id'] = $exam_group_id;
        }
        $data['sch_setting'] = $this->sch_setting_detail;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/rankreport', $data);
        $this->load->view('layout/footer', $data);
    }

    public function examinations()
    {
        if (!$this->rbac->hasPrivilege('rank_report', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/examinations');
        $this->session->set_userdata('subsub_menu', '');
        $this->load->view('layout/header');
        $this->load->view('admin/examresult/examinations');
        $this->load->view('layout/footer');
    }
}