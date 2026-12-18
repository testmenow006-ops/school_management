<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Exam_schedule extends Admin_Controller
{

    private $sch_current_session = "";

    public function __construct()
    {
        parent::__construct();
        $this->load->library('encoding_lib');
        $this->exam_type           = $this->config->item('exam_type');
        $this->sch_current_session = $this->setting_model->getCurrentSession();
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('exam_schedule', 'can_view')) {
            access_denied();
        }
        
        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/Examschedule');
        $examgroup_result      = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;
        $data['classlist']     = $this->class_model->get();

        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam_group'), 'trim|required|integer|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|integer|xss_clean');
        if ($this->form_validation->run() == false) {

        } else {

            $group_id = (int) $this->input->post('exam_group_id');
            $exam_id  = (int) $this->input->post('exam_id');
            $exam_row = $this->db
                ->where('id', $exam_id)
                ->where('exam_group_id', $group_id)
                ->get('exam_group_class_batch_exams')
                ->row();

            if (empty($exam_row)) {
                $data['schedule_selection_error'] = 'Select an exam from the selected exam group.';
            } else {
                $data['examgroupDetail'] = $this->examgroup_model->getExamByID($exam_id);
                $data['exam_subjects']   = $this->batchsubject_model->getExamSubjects($exam_id);
            }
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/exam_schedule/exam_schedule', $data);
        $this->load->view('layout/footer', $data);
    }

}
