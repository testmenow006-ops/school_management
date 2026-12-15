<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Feemaster extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->load->model('feesessiongroup_model');
    }

    public function index()
    {
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feemaster');
        $data['title']         = $this->lang->line('fees_master_list');
        $feegroup              = $this->feegroup_model->get();
        $data['feegroupList']  = $feegroup;
        $feetype               = $this->feetype_model->get();
        $data['feetypeList']   = $feetype;
        $feegroup_result       = $this->feesessiongroup_model->getFeesByGroup(null, 0);
        $data['feemasterList'] = $feegroup_result;

        $this->load->view('layout/header', $data);
        $this->load->view('admin/feemaster/feemasterList', $data);
        $this->load->view('layout/footer', $data);
    }

    private function resolveCycleDueDate($start_month = null, $grace_days = 0, $month_offset = 0)
    {
        if (empty($start_month) || (int) $start_month < 1 || (int) $start_month > 12) {
            return null;
        }

        $start_month  = (int) $start_month;
        $grace_days   = max(0, (int) $grace_days);
        $month_offset = max(0, (int) $month_offset);

        $session_name = (string) $this->setting_model->getCurrentSessionName();
        preg_match_all('/\d{2,4}/', $session_name, $matches);

        $start_year = !empty($matches[0][0]) ? (int) $matches[0][0] : (int) date('Y');
        if ($start_year < 100) {
            $start_year += 2000;
        }

        $total_index  = ($start_month - 1) + $month_offset;
        $actual_month = ($total_index % 12) + 1;
        $year         = $start_year + intdiv($total_index, 12);

        $dt = new DateTime(sprintf('%04d-%02d-01', $year, $actual_month));
        if ($grace_days > 0) {
            $dt->modify('+' . $grace_days . ' days');
        }

        return $dt->format('Y-m-d');
    }
    public function calculateFeeMasterFine($fee_row, $as_of_date = null)
    {
        if (empty($fee_row) || empty($fee_row->fine_type) || $fee_row->fine_type === 'none') {
            return array(
                'fine_amount'  => 0.00,
                'overdue_days' => 0,
                'is_overdue'   => false,
            );
        }

        if (empty($fee_row->due_date) || $fee_row->due_date === '0000-00-00') {
            return array(
                'fine_amount'  => 0.00,
                'overdue_days' => 0,
                'is_overdue'   => false,
            );
        }

        $today     = new DateTime(($as_of_date ?: date('Y-m-d')) . ' 00:00:00');
        $grace_end = new DateTime($fee_row->due_date . ' 00:00:00');

        // Grace days khatam nahi hue -> fine 0
        if ($today <= $grace_end) {
            return array(
                'fine_amount'  => 0.00,
                'overdue_days' => 0,
                'is_overdue'   => false,
            );
        }

        $overdue_days = (int) $grace_end->diff($today)->days;
        $amount       = (float) (isset($fee_row->amount) ? $fee_row->amount : 0);
        $fine         = 0.00;

        switch ($fee_row->fine_type) {
            case 'fix':
                $fine = (float) (isset($fee_row->fine_amount) ? $fee_row->fine_amount : 0);
                break;

            case 'percentage':
                $pct  = (float) (isset($fee_row->fine_percentage) ? $fee_row->fine_percentage : 0);
                $fine = ($amount * $pct) / 100;
                break;

            case 'cumulative':
                if (!empty($fee_row->cumulative_fine_data)) {
                    $matched_slab_fine = 0.00;
                    foreach ($fee_row->cumulative_fine_data as $slab) {
                        $slab_days = (int) (isset($slab->overdue_day) ? $slab->overdue_day : 0);
                        if ($overdue_days >= $slab_days) {
                            $matched_slab_fine = (float) (isset($slab->fine_amount) ? $slab->fine_amount : 0);
                        }
                    }
                    $fine = ((int) (isset($fee_row->fine_per_day) ? $fee_row->fine_per_day : 0) === 1)
                        ? ($overdue_days * $matched_slab_fine)
                        : $matched_slab_fine;
                }
                break;
        }

        return array(
            'fine_amount'  => round(max(0, $fine), 2),
            'overdue_days' => $overdue_days,
            'is_overdue'   => true,
        );
    }

    public function save_data()
    {
        $this->form_validation->set_rules('feetype_id', $this->lang->line('fee_type'), 'required');
        $this->form_validation->set_rules('duration', 'Duration', 'trim|required|in_list[monthly,3_months,6_months,12_months]');
        $this->form_validation->set_rules('start_month', 'Starting Month', 'trim|required|integer|greater_than_equal_to[1]|less_than_equal_to[12]');
        $this->form_validation->set_rules('grace_days', 'Grace Days', 'trim|required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('amount', $this->lang->line('amount'), 'required|numeric');
        $this->form_validation->set_rules(
            'fee_groups_id',
            $this->lang->line('fee_group'),
            array(
                'required',
                array('check_exists', array($this->feesessiongroup_model, 'valid_check_exists')),
            )
        );

        $account_type = $this->input->post('account_type', true);

        if ($account_type == 'fix') {
            $this->form_validation->set_rules('fine_amount', $this->lang->line('fix_amount'), 'required|numeric');
        } elseif ($account_type == 'percentage') {
            $this->form_validation->set_rules('fine_percentage', $this->lang->line('percentage'), 'required|numeric');
            $this->form_validation->set_rules('fine_amount', $this->lang->line('fix_amount'), 'required|numeric');
        } elseif ($account_type == 'cumulative') {
            $this->form_validation->set_rules("overdue_day[]", $this->lang->line('total_overdue'), 'required|numeric');
            $this->form_validation->set_rules("overdue_fine[]", $this->lang->line('fine_amount'), 'required|numeric');
        }

        if ($this->form_validation->run() == false) {
            $data = array(
                'fee_groups_id'   => form_error('fee_groups_id'),
                'feetype_id'      => form_error('feetype_id'),
                'duration'        => form_error('duration'),
                'start_month'     => form_error('start_month'),
                'grace_days'      => form_error('grace_days'),
                'amount'          => form_error('amount'),
                'fine_amount'     => form_error('fine_amount'),
                'fine_percentage' => form_error('fine_percentage'),
                'overdue_day'     => form_error('overdue_day[]'),
                'overdue_fine'    => form_error('overdue_fine[]'),
            );
            echo json_encode(array('status' => 0, 'error' => $data));
            return;
        }

        $fine_amount = $this->input->post('fine_amount')
            ? convertCurrencyFormatToBaseAmount($this->input->post('fine_amount'))
            : '';

        $fine_per_day = $this->input->post('fine_per_day') ? 1 : 0;

        $duration_map = array(
            'monthly'   => array('step' => 1,  'cycles' => 12),
            '3_months'  => array('step' => 3,  'cycles' => 4),
            '6_months'  => array('step' => 6,  'cycles' => 2),
            '12_months' => array('step' => 12, 'cycles' => 1),
        );

        $duration        = $this->input->post('duration', true);
        $start_month     = (int) $this->input->post('start_month', true);
        $grace_days      = (int) $this->input->post('grace_days', true);
        $cfg             = $duration_map[$duration];
        $cycles_to_build = $cfg['cycles'];

        for ($c = 0; $c < $cycles_to_build; $c++) {
            $month_offset = $c * $cfg['step'];
            $due_date_ymd = $this->resolveCycleDueDate($start_month, $grace_days, $month_offset);

            $insert_array = array(
                'fee_groups_id'   => $this->input->post('fee_groups_id'),
                'feetype_id'      => $this->input->post('feetype_id'),
                'duration'        => $duration,
                'start_month'     => $start_month,
                'grace_days'      => $grace_days,
                'amount'          => convertCurrencyFormatToBaseAmount($this->input->post('amount')),
                'due_date'        => $due_date_ymd,
                'session_id'      => $this->setting_model->getCurrentSession(),
                'fine_type'       => $account_type,
                'fine_percentage' => $this->input->post('fine_percentage'),
                'fine_amount'     => $fine_amount,
                'fine_per_day'    => $fine_per_day,
            );

            $feegroup_result = $this->feesessiongroup_model->add($insert_array);

            if ($account_type == 'cumulative' && $feegroup_result) {
                $overdue_day  = $this->input->post('overdue_day[]');
                $overdue_fine = $this->input->post('overdue_fine[]');

                if (!empty($overdue_day) && is_array($overdue_day)) {
                    for ($i = 0; $i < count($overdue_day); $i++) {
                        $insert_fine_array = array(
                            'overdue_day'           => $this->input->post("overdue_day[$i]"),
                            'fine_amount'           => $this->input->post("overdue_fine[$i]"),
                            'fee_groups_feetype_id' => $feegroup_result,
                            'fee_session_group_id'  => $this->get_fee_session_group_id($this->input->post('fee_groups_id')),
                        );
                        $this->feesessiongroup_model->add_fine($insert_fine_array);
                    }
                }
            }
        }

        echo json_encode(array('status' => 1, 'msg' => "successfully_saved", 'error' => ''));
    }

    public function edit_data()
    {
        $this->form_validation->set_rules('feetype_id', $this->lang->line('fee_type'), 'required');
        $this->form_validation->set_rules('duration', 'Duration', 'trim|required|in_list[monthly,3_months,6_months,12_months]');
        $this->form_validation->set_rules('start_month', 'Starting Month', 'trim|required|integer|greater_than_equal_to[1]|less_than_equal_to[12]');
        $this->form_validation->set_rules('grace_days', 'Grace Days', 'trim|required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('amount', $this->lang->line('amount'), 'required|numeric');
        $this->form_validation->set_rules('fee_groups_id', $this->lang->line('fee_group'), 'required');

        $account_type = $this->input->post('account_type', true);

        if ($account_type == 'fix') {
            $this->form_validation->set_rules('fine_amount', $this->lang->line('fix_amount'), 'required|numeric');
        } elseif ($account_type == 'percentage') {
            $this->form_validation->set_rules('fine_percentage', $this->lang->line('percentage'), 'required|numeric');
            $this->form_validation->set_rules('fine_amount', $this->lang->line('fix_amount'), 'required|numeric');
        } elseif ($account_type == 'cumulative') {
            $this->form_validation->set_rules("overdue_day[]", $this->lang->line('total_overdue'), 'required|numeric');
            $this->form_validation->set_rules("overdue_fine[]", $this->lang->line('fine_amount'), 'required|numeric');
        }

        if ($this->form_validation->run() == false) {
            $data = array(
                'fee_groups_id'   => form_error('fee_groups_id'),
                'feetype_id'      => form_error('feetype_id'),
                'duration'        => form_error('duration'),
                'start_month'     => form_error('start_month'),
                'grace_days'      => form_error('grace_days'),
                'amount'          => form_error('amount'),
                'fine_amount'     => form_error('fine_amount'),
                'fine_percentage' => form_error('fine_percentage'),
                'overdue_day'     => form_error('overdue_day[]'),
                'overdue_fine'    => form_error('overdue_fine[]'),
            );
            echo json_encode(array('status' => 0, 'error' => $data));
            return;
        }

        $fine_amount = $this->input->post('fine_amount')
            ? convertCurrencyFormatToBaseAmount($this->input->post('fine_amount'))
            : '';

        $fine_per_day = $this->input->post('fine_per_day') ? 1 : 0;

        $duration_map = array(
            'monthly'   => array('step' => 1,  'cycles' => 12),
            '3_months'  => array('step' => 3,  'cycles' => 4),
            '6_months'  => array('step' => 6,  'cycles' => 2),
            '12_months' => array('step' => 12, 'cycles' => 1),
        );

        $duration        = $this->input->post('duration', true);
        $start_month     = (int) $this->input->post('start_month', true);
        $grace_days      = (int) $this->input->post('grace_days', true);
        $cfg             = $duration_map[$duration];
        $cycles_to_build = $cfg['cycles'];

        for ($c = 0; $c < $cycles_to_build; $c++) {
            $month_offset = $c * $cfg['step'];
            $due_date_ymd = $this->resolveCycleDueDate($start_month, $grace_days, $month_offset);

            $new_batch_row = array(
                'fee_groups_id'   => $this->input->post('fee_groups_id'),
                'feetype_id'      => $this->input->post('feetype_id'),
                'duration'        => $duration,
                'start_month'     => $start_month,
                'grace_days'      => $grace_days,
                'amount'          => convertCurrencyFormatToBaseAmount($this->input->post('amount')),
                'due_date'        => $due_date_ymd,
                'session_id'      => $this->setting_model->getCurrentSession(),
                'fine_type'       => $account_type,
                'fine_percentage' => $this->input->post('fine_percentage'),
                'fine_amount'     => $fine_amount,
                'fine_per_day'    => $fine_per_day,
            );

            $feegroup_result = $this->feesessiongroup_model->add($new_batch_row);

            if ($account_type == 'cumulative' && $feegroup_result) {
                $overdue_day  = $this->input->post('overdue_day[]');
                $overdue_fine = $this->input->post('overdue_fine[]');

                if (!empty($overdue_day) && is_array($overdue_day)) {
                    for ($i = 0; $i < count($overdue_day); $i++) {
                        $insert_fine_array = array(
                            'overdue_day'           => $this->input->post("overdue_day[$i]"),
                            'fine_amount'           => $this->input->post("overdue_fine[$i]"),
                            'fee_groups_feetype_id' => $feegroup_result,
                            'fee_session_group_id'  => $this->get_fee_session_group_id($this->input->post('fee_groups_id')),
                        );
                        $this->feesessiongroup_model->add_fine($insert_fine_array);
                    }
                }
            }
        }

        echo json_encode(array('status' => 1, 'msg' => $this->lang->line('success_message'), 'error' => ''));
    }


//     public function edit_data()
// {
//     $this->form_validation->set_rules('feetype_id', $this->lang->line('fee_type'), 'required');
//     $this->form_validation->set_rules('duration', 'Duration', 'trim|required|in_list[monthly,3_months,6_months,12_months]');
//     $this->form_validation->set_rules('start_month', 'Starting Month', 'trim|required|integer|greater_than_equal_to[1]|less_than_equal_to[12]');
//     $this->form_validation->set_rules('grace_days', 'Grace Days', 'trim|required|integer|greater_than_equal_to[0]');
//     $this->form_validation->set_rules('amount', $this->lang->line('amount'), 'required|numeric');
//     $this->form_validation->set_rules('fee_groups_id', $this->lang->line('fee_group'), 'required');

//     $account_type = $this->input->post('account_type', true);

//     if ($account_type == 'fix') {
//         $this->form_validation->set_rules('fine_amount', $this->lang->line('fix_amount'), 'required|numeric');
//     } elseif ($account_type == 'percentage') {
//         $this->form_validation->set_rules('fine_percentage', $this->lang->line('percentage'), 'required|numeric');
//         $this->form_validation->set_rules('fine_amount', $this->lang->line('fix_amount'), 'required|numeric');
//     } elseif ($account_type == 'cumulative') {
//         $this->form_validation->set_rules("overdue_day[]", $this->lang->line('total_overdue'), 'required|numeric');
//         $this->form_validation->set_rules("overdue_fine[]", $this->lang->line('fine_amount'), 'required|numeric');
//     }

//     if ($this->form_validation->run() == false) {
//         $data = array(
//             'fee_groups_id'   => form_error('fee_groups_id'),
//             'feetype_id'      => form_error('feetype_id'),
//             'duration'        => form_error('duration'),
//             'start_month'     => form_error('start_month'),
//             'grace_days'      => form_error('grace_days'),
//             'amount'          => form_error('amount'),
//             'fine_amount'     => form_error('fine_amount'),
//             'fine_percentage' => form_error('fine_percentage'),
//             'overdue_day'     => form_error('overdue_day[]'),
//             'overdue_fine'    => form_error('overdue_fine[]'),
//         );
//         echo json_encode(array('status' => 0, 'error' => $data));
//         return;
//     }

//     $fine_amount = $this->input->post('fine_amount')
//         ? convertCurrencyFormatToBaseAmount($this->input->post('fine_amount'))
//         : '';

//     $fine_per_day = $this->input->post('fine_per_day') ? 1 : 0;

//     $duration_map = array(
//         'monthly'   => array('step' => 1,  'cycles' => 12),
//         '3_months'  => array('step' => 3,  'cycles' => 4),
//         '6_months'  => array('step' => 6,  'cycles' => 2),
//         '12_months' => array('step' => 12, 'cycles' => 1),
//     );

//     $fee_groups_id   = $this->input->post('fee_groups_id');
//     $feetype_id      = $this->input->post('feetype_id');
//     $duration        = $this->input->post('duration', true);
//     $start_month     = (int) $this->input->post('start_month', true);
//     $grace_days      = (int) $this->input->post('grace_days', true);
//     $current_session = $this->setting_model->getCurrentSession();
//     $cfg             = $duration_map[$duration];
//     $cycles_to_build = $cfg['cycles'];

//     $this->db->trans_start();

//     // 1. Purane active cycles ko naye assignments/lists ke liye freeze (is_current = 0) karein
//     // Existing student_fees_master assignments safe rahenge kyunki rows delete nahi kiye ja rahe
//     $this->db->where('fee_groups_id', $fee_groups_id)
//              ->where('feetype_id', $feetype_id)
//              ->where('session_id', $current_session)
//              ->update('fee_groups_feetype', array(
//                  'is_current' => 0,
//              ));

//     // Agar fee_session_groups mein bhi version/status flag hai toh yahan mark karein
//     $fee_session_group_id = $this->get_fee_session_group_id($fee_groups_id);

//     // Next version number nikalna
//     $latest_row = $this->db->select_max('version_no')
//                            ->from('fee_groups_feetype')
//                            ->where('fee_groups_id', $fee_groups_id)
//                            ->where('feetype_id', $feetype_id)
//                            ->where('session_id', $current_session)
//                            ->get()
//                            ->row();
//     $next_version = ($latest_row && isset($latest_row->version_no)) ? ((int) $latest_row->version_no + 1) : 1;

//     // 2. Naye cycles insert karein (is_current = 1)
//     for ($c = 0; $c < $cycles_to_build; $c++) {
//         $month_offset = $c * $cfg['step'];
//         $due_date_ymd = $this->resolveCycleDueDate($start_month, $grace_days, $month_offset);

//         $new_batch_row = array(
//             'fee_groups_id'   => $fee_groups_id,
//             'feetype_id'      => $feetype_id,
//             'duration'        => $duration,
//             'start_month'     => $start_month,
//             'grace_days'      => $grace_days,
//             'amount'          => convertCurrencyFormatToBaseAmount($this->input->post('amount')),
//             'due_date'        => $due_date_ymd,
//             'session_id'      => $current_session,
//             'fine_type'       => $account_type,
//             'fine_percentage' => $this->input->post('fine_percentage'),
//             'fine_amount'     => $fine_amount,
//             'fine_per_day'    => $fine_per_day,
//             'version_no'      => $next_version,
//             'is_current'      => 1,
//         );

//         $feegroup_result = $this->feesessiongroup_model->add($new_batch_row);

//         if ($account_type == 'cumulative' && $feegroup_result) {
//             $overdue_day  = $this->input->post('overdue_day[]');
//             $overdue_fine = $this->input->post('overdue_fine[]');

//             if (!empty($overdue_day) && is_array($overdue_day)) {
//                 for ($i = 0; $i < count($overdue_day); $i++) {
//                     $insert_fine_array = array(
//                         'overdue_day'           => $this->input->post("overdue_day[$i]"),
//                         'fine_amount'           => $this->input->post("overdue_fine[$i]"),
//                         'fee_groups_feetype_id' => $feegroup_result,
//                         'fee_session_group_id'  => $fee_session_group_id,
//                     );
//                     $this->feesessiongroup_model->add_fine($insert_fine_array);
//                 }
//             }
//         }
//     }

//     $this->db->trans_complete();

//     if ($this->db->trans_status() === false) {
//         echo json_encode(array('status' => 0, 'error' => array('general' => 'Failed to update fee cycles.')));
//         return;
//     }

//     echo json_encode(array('status' => 1, 'msg' => $this->lang->line('success_message'), 'error' => ''));
// }

    public function get_fee_session_group_id($fee_groups_id)
    {
        return $this->feesessiongroup_model->group_exists($fee_groups_id);
    }

    public function delete($id)
    {
        if (!$this->rbac->hasPrivilege('fees_master', 'can_delete')) {
            access_denied();
        }
        $data['title'] = $this->lang->line('fees_master_list');
        $this->feegrouptype_model->remove($id);
        $this->feegrouptype_model->remove_comulative_by_fee_groups_feetype_id($id);
        redirect('admin/feemaster/index');
    }

    public function deletegrp($id)
    {
        $data['title'] = $this->lang->line('fees_master_list');
        $this->feesessiongroup_model->remove($id);
        $this->feesessiongroup_model->remove_comulative_by_fee_groups_id($id);
        redirect('admin/feemaster');
    }

    public function edit($id)
    {
        if (!$this->rbac->hasPrivilege('fees_master', 'can_edit')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feemaster');
        $data['id']              = $id;
        $cumulative_fine         = $this->feesessiongroup_model->get_cumulative_fine($id);
        $data['cumulative_fine'] = $cumulative_fine;
        $feegroup_type           = $this->feegrouptype_model->get($id);
        $data['feegroup_type']   = $feegroup_type;
        $feegroup                = $this->feegroup_model->get();
        $data['feegroupList']    = $feegroup;
        $feetype                 = $this->feetype_model->get();
        $data['feetypeList']     = $feetype;
        $feegroup_result         = $this->feesessiongroup_model->getFeesByGroup(null, 0);
        $data['feemasterList']   = $feegroup_result;

        $this->load->view('layout/header', $data);
        $this->load->view('admin/feemaster/feemasterEdit', $data);
        $this->load->view('layout/footer', $data);
    }

    public function remove_row()
    {
        $cumulative_id = $_POST['cumulative_id'];
        $this->feesessiongroup_model->remove_cumulative($cumulative_id);
        echo json_encode(array('status' => 1, 'msg' => $this->lang->line('success_message'), 'error' => ''));
    }

    public function assign($id)
    {
        if (!$this->rbac->hasPrivilege('fees_group_assign', 'can_view')) {
            access_denied();
        }
        $userdata = $this->customlib->getUserData();
        if (($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
            $class_section_array = $this->customlib->get_myClassSection();
            if (empty($class_section_array)) {
                access_denied();
            }
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feemaster');
        $data['id']              = $id;
        $data['title']           = $this->lang->line('student_fees');
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        $feegroup_result         = $this->feesessiongroup_model->getFeesByGroup($id);
        $data['feegroupList']    = $feegroup_result;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting']     = $this->sch_setting_detail;
        $genderList              = $this->customlib->getGender();
        $data['genderList']      = $genderList;
        $RTEstatusList           = $this->customlib->getRteStatus();
        $data['RTEstatusList']   = $RTEstatusList;

        $category             = $this->category_model->get();
        $data['categorylist'] = $category;

        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $data['category_id'] = $this->input->post('category_id');
            $data['gender']      = $this->input->post('gender');
            $data['rte_status']  = $this->input->post('rte');
            $data['class_id']    = $this->input->post('class_id');
            $data['section_id']  = $this->input->post('section_id');

            $resultlist         = $this->studentfeemaster_model->searchAssignFeeByClassSection($data['class_id'], $data['section_id'], $id, $data['category_id'], $data['gender'], $data['rte_status']);
            $data['resultlist'] = $resultlist;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/feemaster/assign', $data);
        $this->load->view('layout/footer', $data);
    }
}
