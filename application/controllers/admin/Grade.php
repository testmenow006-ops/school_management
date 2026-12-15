<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Grade extends Admin_Controller
{
    public $exam_type = array();
    public function __construct()
    {
        parent::__construct();
        $this->exam_type = $this->config->item('exam_type');
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('marks_grade', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/grade');
        $data['title']      = 'Add Grade';
        $data['title_list'] = 'Grade Details';
        $listgrade          = $this->grade_model->getGradeDetails();
        $data['examType']   = $this->exam_type;
        $data['listgrade']  = $listgrade;

        $data['submitted_exam_type'] = '';
        $data['submitted_rows']      = array();
        $data['form_errors']         = array();
        $data['row_errors']          = array();

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $exam_type    = trim((string) $this->input->post('exam_type', true));
            $names        = $this->input->post('name', true);
            $percent_from = $this->input->post('percent_from', true);
            $percent_upto = $this->input->post('percent_upto', true);
            $grade_points = $this->input->post('grade_point', true);
            $descriptions = $this->input->post('description', true);

            $data['submitted_exam_type'] = $exam_type;

            if ($exam_type === '') {
                $data['form_errors']['exam_type'] = $this->lang->line('the_exam_type_field_is_required') ?: 'The Exam Type field is required.';
            } elseif (!is_array($this->exam_type) || !array_key_exists($exam_type, $this->exam_type)) {
                $data['form_errors']['exam_type'] = $this->lang->line('invalid_input') ?: 'Invalid Exam Type selected.';
            }

            if (empty($names) || !is_array($names)) {
                $data['form_errors']['rows'] = 'Please add at least one grade row.';
            } else {
                // Load existing grades for the selected Exam Type (for duplicate & overlap checks)
                $existing_names     = array();
                $existing_intervals = array();
                if (empty($data['form_errors']['exam_type'])) {
                    $existing_rows = $this->grade_model->getByExamType($exam_type);
                    if (!empty($existing_rows)) {
                        foreach ($existing_rows as $ex) {
                            $ex_name_norm = strtolower(trim((string) $ex->name));
                            if ($ex_name_norm !== '') {
                                $existing_names[$ex_name_norm] = true;
                            }
                            if (is_numeric($ex->mark_upto) && is_numeric($ex->mark_from)) {
                                $ex_l = min((float) $ex->mark_upto, (float) $ex->mark_from);
                                $ex_u = max((float) $ex->mark_upto, (float) $ex->mark_from);
                                $existing_intervals[] = array(
                                    'l'    => $ex_l,
                                    'u'    => $ex_u,
                                    'name' => $ex->name,
                                );
                            }
                        }
                    }
                }

                $batch_names     = array();
                $batch_intervals = array();
                $insert_rows     = array();
                $row_count       = count($names);

                for ($i = 0; $i < $row_count; $i++) {
                    $r_name = trim((string) ($names[$i] ?? ''));
                    $r_from = trim((string) ($percent_from[$i] ?? ''));
                    $r_upto = trim((string) ($percent_upto[$i] ?? ''));
                    $r_pt   = trim((string) ($grade_points[$i] ?? ''));
                    $r_desc = trim((string) ($descriptions[$i] ?? ''));

                    $data['submitted_rows'][$i] = array(
                        'name'         => $r_name,
                        'percent_from' => $r_from,
                        'percent_upto' => $r_upto,
                        'grade_point'  => $r_pt,
                        'description'  => $r_desc,
                    );

                    $errs = array();

                    if ($r_name === '') {
                        $errs['name'] = 'Grade Name is required.';
                    } else {
                        $r_name_norm = strtolower($r_name);
                        if (isset($batch_names[$r_name_norm])) {
                            $errs['name'] = 'Duplicate Grade Name in this submission.';
                        } elseif (isset($existing_names[$r_name_norm])) {
                            $errs['name'] = 'Grade Name already exists for this Exam Type.';
                        }
                        $batch_names[$r_name_norm] = true;
                    }

                    $from_valid = false;
                    $upto_valid = false;
                    $l_val      = 0.0;
                    $u_val      = 0.0;

                    if ($r_from === '' || !is_numeric($r_from)) {
                        $errs['percent_from'] = 'Percent From must be numeric.';
                    } else {
                        $l_val = (float) $r_from;
                        if ($l_val < 0 || $l_val > 100) {
                            $errs['percent_from'] = 'Percent From must be between 0 and 100.';
                        } else {
                            $from_valid = true;
                        }
                    }

                    if ($r_upto === '' || !is_numeric($r_upto)) {
                        $errs['percent_upto'] = 'Percent Upto must be numeric.';
                    } else {
                        $u_val = (float) $r_upto;
                        if ($u_val < 0 || $u_val > 100) {
                            $errs['percent_upto'] = 'Percent Upto must be between 0 and 100.';
                        } else {
                            $upto_valid = true;
                        }
                    }

                    if ($from_valid && $upto_valid) {
                        if ($l_val > $u_val) {
                            $errs['percent_from'] = 'Percent From cannot exceed Percent Upto.';
                        } else {
                            // Check inclusive overlap against previous rows in this batch
                            foreach ($batch_intervals as $b_int) {
                                if ($l_val <= $b_int['u'] && $b_int['l'] <= $u_val) {
                                    $errs['percent_from'] = 'Range overlaps with another row (' . $b_int['l'] . '–' . $b_int['u'] . ').';
                                    break;
                                }
                            }
                            // Check inclusive overlap against existing DB grades for this Exam Type
                            if (empty($errs['percent_from'])) {
                                foreach ($existing_intervals as $ex_int) {
                                    if ($l_val <= $ex_int['u'] && $ex_int['l'] <= $u_val) {
                                        $errs['percent_from'] = 'Range overlaps with existing grade "' . $ex_int['name'] . '" (' . $ex_int['l'] . '–' . $ex_int['u'] . ').';
                                        break;
                                    }
                                }
                            }
                            $batch_intervals[] = array('l' => $l_val, 'u' => $u_val);
                        }
                    }

                    if ($r_pt === '' || !is_numeric($r_pt)) {
                        $errs['grade_point'] = 'Grade Point must be numeric.';
                    }

                    if (!empty($errs)) {
                        $data['row_errors'][$i] = $errs;
                    } else {
                        // Preserve Smart School's inverted column mapping:
                        // UI Percent From -> DB mark_upto; UI Percent Upto -> DB mark_from
                        $insert_rows[] = array(
                            'exam_type'   => $exam_type,
                            'name'        => $r_name,
                            'mark_upto'   => $l_val,
                            'mark_from'   => $u_val,
                            'point'       => (float) $r_pt,
                            'description' => $r_desc,
                        );
                    }
                }
            }

            if (empty($data['form_errors']) && empty($data['row_errors']) && !empty($insert_rows)) {
                if ($this->grade_model->addBatch($insert_rows)) {
                    $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
                    redirect('admin/grade/index');
                    return;
                } else {
                    $data['error_message'] = 'Unable to save grades. Transaction rolled back.';
                }
            } elseif (!isset($data['error_message'])) {
                $data['error_message'] = 'Please fix the validation errors highlighted below.';
            }
        }

        $this->load->view('layout/header');
        $this->load->view('admin/grade/creategrade', $data);
        $this->load->view('layout/footer');
    } 

    public function edit($id)
    {
        if (!$this->rbac->hasPrivilege('marks_grade', 'can_edit')) {
            access_denied();
        }
        $data['title']      = 'Edit Grade';
        $data['title_list'] = 'Grade Details';
        $listgrade          = $this->grade_model->getGradeDetails();
        $data['examType']   = $this->exam_type;
        $data['listgrade']  = $listgrade;

        $data['id']        = $id;
        $editgrade         = $this->grade_model->get($id);
        $data['editgrade'] = $editgrade;
        $this->form_validation->set_rules('exam_type', $this->lang->line('exam_type'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('name', $this->lang->line('grade_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('mark_from', $this->lang->line('percent_upto'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('mark_upto', $this->lang->line('percent_from'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('grade_point', $this->lang->line('grade_point'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {

            $this->load->view('layout/header');
            $this->load->view('admin/grade/editgrade', $data);
            $this->load->view('layout/footer');
        } else {
            $data = array(
                'id'          => $this->input->post('id'),
                'exam_type'   => $this->input->post('exam_type'),
                'name'        => $this->input->post('name'),
                'mark_from'   => $this->input->post('mark_from'),
                'mark_upto'   => $this->input->post('mark_upto'),
                'point'       => $this->input->post('grade_point'),
                'description' => $this->input->post('description'),
            );
            $this->grade_model->add($data);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
            redirect('admin/grade/index');
        }
    }

    public function delete($id)
    {
        if (!$this->rbac->hasPrivilege('marks_grade', 'can_delete')) {
            access_denied();
        }

        $this->grade_model->remove($id);
        redirect('admin/grade/index');
    }

}
