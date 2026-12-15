<?php
if (!empty($marksheet)) {
    $custom_marksheet_templates = array(
        'tps_progress_sheet'      => 'admin/examresult/templates/tps_progress_sheet',
        'preprimary_class_report' => 'admin/examresult/templates/preprimary_class_report',
        'activity_based_class_1_2' => 'admin/examresult/templates/activity_based_class_1_2',
    );

    $selected_custom_template = '';
    $tpl_name = isset($template->template) ? strtolower(trim((string) $template->template)) : '';
    $tpl_key  = isset($template->template_key) ? strtolower(trim((string) $template->template_key)) : '';
    $tpl_id   = isset($template->id) ? strtolower(trim((string) $template->id)) : '';
    $exam_t   = strtolower(trim((string) ($exam->exam_group_type ?? ($exam->exam_type ?? ''))));

    if (
        in_array($exam_t, array('activity_based_class_1_2', 'marks_grades_remarks_class_3_5', 'subject_marks_grades_remarks_class_3_5'), true) ||
        $tpl_id === 'preset:activity_based_class_1_2' ||
        $tpl_key === 'activity_based_class_1_2'
    ) {
        $selected_custom_template = $custom_marksheet_templates['activity_based_class_1_2'];
    } elseif (
        $tpl_id === 'preset:preprimary_class_report' ||
        $tpl_key === 'preprimary_class_report' ||
        strpos($tpl_key, 'preprimary') !== false ||
        strpos($tpl_name, 'pre-primary') !== false ||
        strpos($tpl_name, 'preprimary') !== false
    ) {
        $selected_custom_template = $custom_marksheet_templates['preprimary_class_report'];
    } elseif (
        $tpl_id === 'preset:tps_progress_sheet' ||
        $tpl_key === 'tps_progress_sheet' ||
        $tpl_name === 'tps_progress_sheet' ||
        strpos($tpl_name, 'progress') !== false
    ) {
        $selected_custom_template = $custom_marksheet_templates['tps_progress_sheet'];
    }

    if ($selected_custom_template !== '' && file_exists(APPPATH . 'views/' . $selected_custom_template . '.php')) {
        $this->load->view($selected_custom_template, get_defined_vars());
        return;
    }
}

if (empty($marksheet)) {
    ?>
    <div class="alert alert-info">
        <?php echo $this->lang->line('no_record_found'); ?>
    </div>
    <?php
} else {
    $student_value = $marksheet['student'] ?? array();
    $exam_type_raw = strtolower(trim((string) ($exam->exam_group_type ?? ($exam->exam_type ?? ''))));
    $is_school_grading = (
        $exam_type_raw === 'school_grade' ||
        $exam_type_raw === 'school_based_grading' ||
        $exam_type_raw === 'school_grade_system' ||
        $exam_type_raw === 'grading' ||
        (strpos($exam_type_raw, 'school') !== false && strpos($exam_type_raw, 'grade') !== false)
    );
    $is_coll_grading = ($exam_type_raw === 'coll_grade_system');
    $is_gpa_exam     = ($exam_type_raw === 'gpa');
    $safe_grades     = (isset($exam_grades) && (is_array($exam_grades) || is_object($exam_grades))) ? $exam_grades : array();
    $safe_divisions  = (isset($marks_division) && (is_array($marks_division) || is_object($marks_division))) ? $marks_division : array();

    $resolveDivisionSafe = function ($divisions, $pct_val) {
        $pct = is_numeric($pct_val) ? (float) $pct_val : 0;
        if (!empty($divisions) && (is_array($divisions) || is_object($divisions))) {
            foreach ($divisions as $div_item) {
                $d_arr  = is_object($div_item) ? (array) $div_item : (array) $div_item;
                $d_from = (isset($d_arr['percentage_from']) && is_numeric($d_arr['percentage_from'])) ? (float) $d_arr['percentage_from'] : null;
                $d_to   = (isset($d_arr['percentage_to']) && is_numeric($d_arr['percentage_to'])) ? (float) $d_arr['percentage_to'] : null;
                if ($d_from !== null && $d_to !== null) {
                    if ($pct >= min($d_from, $d_to) && $pct <= max($d_from, $d_to)) {
                        return (string) ($d_arr['name'] ?? '');
                    }
                }
            }
        }
        return function_exists('findExamDivision') ? (string) findExamDivision($divisions, $pct) : '';
    };

    if (($marksheet['exam_connection'] ?? 0) == 0) {
        $result_status    = 1;
        $absent_status    = false;
        $percentage_total = 0;
        ?>
        <div style="width: 100%; margin: 0 auto; border:1px solid #000; padding: 0px 5px 5px">
            <?php if (!empty($template->header_image)) { ?>
                <img src="<?php echo $this->media_storage->getImageURL('uploads/marksheet/' . $template->header_image); ?>" width="100%" height="300px;">
            <?php } ?>
            <table cellpadding="0" cellspacing="0" width="100%">
                <tr>
                    <td valign="top">
                        <table cellpadding="0" cellspacing="0" width="100%">
                            <tr>
                                <td valign="top" align="center">
                                    <?php
                                    if (!empty($template->left_logo)) {
                                        ?>
                                        <img src="<?php echo $this->media_storage->getImageURL('uploads/marksheet/' . $template->left_logo); ?>" width="70" height="70">
                                        <?php
                                    }
                                    ?>
                                </td>
                                <td valign="top" align="center">
                                    <table cellpadding="0" cellspacing="0" width="100%">
                                        <tr>
                                            <td valign="top" style="font-size: 20px; font-weight: bold; text-align: center;">
                                                <?php
                                                if (!empty($template->exam_name)) {
                                                    echo $template->exam_name;
                                                } else {
                                                    echo $exam->exam ?? '';
                                                }
                                                ?>
                                            </td>
                                        </tr>
                                        <tr><td valign="top" height="5"></td></tr>
                                        <?php
                                        if (!empty($template->exam_session)) {
                                            ?>
                                            <tr>
                                                <td valign="top" style="font-weight: bold; text-align: center; text-transform: uppercase; display: inline-block; margin-top: -10px; padding-bottom: 5px;">
                                                    <?php echo $exam->session ?? ''; ?>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </table>
                                </td>
                                <td valign="top" align="center">
                                    <?php
                                    if (!empty($template->right_logo)) {
                                        ?>
                                        <img src="<?php echo $this->media_storage->getImageURL('uploads/marksheet/' . $template->right_logo); ?>" width="70" height="70">
                                        <?php
                                    }
                                    ?>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <?php
                if (!empty($template->is_admission_no) || !empty($template->is_roll_no) || !empty($template->is_photo)) {
                    ?>
                    <tr>
                        <td valign="top">
                            <table cellpadding="0" cellspacing="0" width="100%" class="">
                                <tr>
                                    <td valign="top">
                                        <table cellpadding="0" cellspacing="0" width="98%" class="denifittable marks">
                                            <tr>
                                                <?php
                                                if (!empty($template->is_admission_no)) {
                                                    ?>
                                                    <th valign="top" style="text-align: center; text-transform: uppercase;" width="50%"><?php echo $this->lang->line('admission_no'); ?></th>
                                                    <?php
                                                }
                                                ?>
                                                <?php
                                                if (!empty($template->is_roll_no)) {
                                                    ?>
                                                    <th valign="top" style="text-align: center; text-transform: uppercase;" width="50%"><?php echo $this->lang->line('roll_number'); ?></th>
                                                    <?php
                                                }
                                                ?>
                                            </tr>
                                            <tr>
                                                <?php
                                                if (!empty($template->is_admission_no)) {
                                                    ?>
                                                    <td style="text-transform: uppercase;text-align: center;" width="50%"><?php echo $student_value['admission_no'] ?? ''; ?></td>
                                                    <?php
                                                }
                                                ?>
                                                <?php
                                                if (!empty($template->is_roll_no)) {
                                                    ?>
                                                    <td style="text-transform: uppercase;text-align: center;" width="50%">
                                                        <?php echo $roll_no = (!empty($exam->use_exam_roll_no)) ? ($student_value['exam_roll_no'] ?? '') : ($student_value['student_roll_no'] ?? ''); ?>
                                                    </td>
                                                    <?php
                                                }
                                                ?>
                                            </tr>
                                            <tr>
                                                <td valign="top" colspan="5" style="text-align: center; text-transform: uppercase; border:0">
                                                    <?php echo $this->lang->line('certificated_that'); ?>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td valign="top" align="right" style="border: 1px solid #000000; width: 120px;padding:2px;">
                                        <?php
                                        if (!empty($template->is_photo)) {
                                            if (!empty($student_value['image'])) {
                                                ?>
                                                <img src="<?php echo $this->media_storage->getImageURL($student_value['image']); ?>" width="120" height="150">
                                                <?php
                                            }
                                        }
                                        ?>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <?php
                }
                ?>
                <tr>
                    <td valign="top">
                        <table cellpadding="0" cellspacing="0" width="100%">
                            <?php
                            if (!empty($template->is_name)) {
                                ?>
                                <tr>
                                    <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('name_prefix'); ?> &nbsp;&nbsp;&nbsp;<span style="font-weight: bold;" class="span"><?php echo $this->customlib->getFullName($student_value['firstname'] ?? '', $student_value['middlename'] ?? '', $student_value['lastname'] ?? '', $sch_setting->middlename ?? 0, $sch_setting->lastname ?? 0); ?></span></td>
                                </tr>
                                <?php
                            }
                            if (!empty($template->is_father_name)) {
                                ?>
                                <tr>
                                    <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('marksheet_father_name'); ?> &nbsp;&nbsp;&nbsp;<span style="font-weight: bold;" class="span"><?php echo $student_value['father_name'] ?? ''; ?></span></td>
                                </tr>
                                <?php
                            }
                            if (!empty($template->is_mother_name)) {
                                ?>
                                <tr>
                                    <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('exam_mother_name'); ?> &nbsp;&nbsp;&nbsp;<span style="font-weight: bold;" class="span"><?php echo $student_value['mother_name'] ?? ''; ?></span></td>
                                </tr>
                                <?php
                            }
                            if (!empty($template->is_dob)) {
                                ?>
                                <tr>
                                    <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('date_of_birth'); ?> &nbsp;&nbsp;&nbsp;<span style="font-weight: bold;" class="span"><?php echo !empty($student_value['dob']) ? $this->customlib->dateformat($student_value['dob']) : ''; ?></span></td>
                                </tr>
                                <?php
                            }
                            if (!empty($template->is_class) && !empty($template->is_section)) {
                                ?>
                                <tr>
                                    <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('class'); ?> &nbsp;&nbsp;&nbsp;<span style="font-weight: bold;" class="span"><?php echo ($student_value['class'] ?? '') . " (" . ($student_value['section'] ?? '') . ")"; ?> </span></td>
                                </tr>
                                <?php
                            } elseif (!empty($template->is_class)) {
                                ?>
                                <tr>
                                    <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('class'); ?> &nbsp;&nbsp;&nbsp;<span style="font-weight: bold;" class="span"><?php echo $student_value['class'] ?? ''; ?> </span></td>
                                </tr>
                                <?php
                            } elseif (!empty($template->is_section)) {
                                ?>
                                <tr>
                                    <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('class'); ?> &nbsp;&nbsp;&nbsp;<span style="font-weight: bold;" class="span"><?php echo $student_value['section'] ?? ''; ?> </span></td>
                                </tr>
                                <?php
                            }
                            ?>
                            <?php
                            if (!empty($template->school_name)) {
                                ?>
                                <tr>
                                    <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"> <?php echo $this->lang->line('school_name'); ?> &nbsp;&nbsp;&nbsp;<span style="font-weight: bold;" class="span"><?php echo $template->school_name; ?></span></td>
                                </tr>
                                <?php
                            }
                            ?>
                            <?php
                            if (!empty($template->exam_center)) {
                                ?>
                                <tr>
                                    <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"> <?php echo $this->lang->line('exam_center'); ?> &nbsp;&nbsp;&nbsp;<span style="font-weight: bold;" class="span"><?php echo $template->exam_center; ?></span></td>
                                </tr>
                                <?php
                            }
                            ?>
                            <?php
                            if (!empty($template->content)) {
                                ?>
                                <tr>
                                    <td valign="top" style="text-transform: uppercase; padding-bottom: 15px; line-height: normal;"><?php echo $template->content; ?></td>
                                </tr>
                                <?php
                            }
                            ?>
                        </table>
                    </td>
                </tr>
                <?php
                if (!empty($marksheet['result'])) {
                    ?>
                    <tr>
                        <td valign="top">
                            <table cellpadding="0" cellspacing="0" width="100%" class="denifittable marks" style="text-align: center; text-transform: uppercase;">
                                <tbody>
                                    <tr>
                                        <th><?php echo $this->lang->line('subjects'); ?></th>
                                        <?php
                                        if ($is_school_grading) {
                                            ?>
                                            <th><?php echo $this->lang->line('grade'); ?></th>
                                            <?php
                                        } elseif (!$is_gpa_exam) {
                                            ?>
                                            <th><?php echo $this->lang->line('max_marks'); ?></th>
                                            <th><?php echo $this->lang->line('min_marks'); ?></th>
                                            <th><?php echo $this->lang->line('marks_obtained'); ?></th>
                                            <?php
                                            if ($is_coll_grading) {
                                                ?>
                                                <th><?php echo $this->lang->line('grade'); ?></th>
                                                <?php
                                            }
                                        } elseif ($is_gpa_exam) {
                                            ?>
                                            <th><?php echo $this->lang->line('grade_point'); ?></th>
                                            <th><?php echo $this->lang->line('credit_hours'); ?></th>
                                            <th><?php echo $this->lang->line('quality_points'); ?></th>
                                            <?php
                                        }
                                        ?>
                                        <th valign="top" style="text-align: left;border-right:1px solid #999"><?php echo $this->lang->line('note'); ?></th>
                                    </tr>
                                    <?php
                                    $total_max_marks     = 0;
                                    $total_obtain_marks  = 0;
                                    $total_points        = 0;
                                    $total_hours         = 0;
                                    $total_quality_point = 0;
                                    foreach ($marksheet['result'] as $exam_result_key => $exam_result_value) {
                                        $row_max_marks = (isset($exam_result_value->max_marks) && is_numeric($exam_result_value->max_marks)) ? (float) $exam_result_value->max_marks : 0;
                                        $row_min_marks = (isset($exam_result_value->min_marks) && is_numeric($exam_result_value->min_marks)) ? (float) $exam_result_value->min_marks : 0;
                                        $raw_get_marks = $exam_result_value->get_marks ?? '';
                                        $num_get_marks = is_numeric($raw_get_marks) ? (float) $raw_get_marks : 0;

                                        $total_max_marks    = $total_max_marks + $row_max_marks;
                                        $total_obtain_marks = $total_obtain_marks + $num_get_marks;
                                        ?>
                                        <tr>
                                            <td>
                                                <?php echo $exam_result_value->name ?? ''; ?> <?php if (!empty($exam_result_value->code)) { echo ' (' . $exam_result_value->code . ')'; } ?>
                                            </td>
                                            <?php
                                            if ($is_school_grading) {
                                                ?>
                                                <td style="border-right:0">
                                                    <?php
                                                    $saved_grade = strtoupper(trim((string) ($exam_result_value->grade ?? '')));
                                                    if ($saved_grade === '' && !is_numeric($raw_get_marks)) {
                                                        $saved_grade = strtoupper(trim((string) $raw_get_marks));
                                                    }
                                                    if ($saved_grade === '' && $row_max_marks > 0) {
                                                        $percentage_grade = ($num_get_marks * 100) / $row_max_marks;
                                                        $saved_grade = findGrade($safe_grades, $percentage_grade);
                                                    }
                                                    echo ($saved_grade !== '') ? $saved_grade : '-';
                                                    ?>
                                                </td>
                                                <?php
                                            } elseif (!$is_gpa_exam) {
                                                ?>
                                                <td>
                                                    <?php echo $exam_result_value->max_marks ?? 0; ?>
                                                </td>
                                                <td>
                                                    <?php echo $exam_result_value->min_marks ?? 0; ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    echo $raw_get_marks;
                                                    if (($exam_result_value->attendence ?? '') === 'absent') {
                                                        echo "&nbsp;" . $this->lang->line('exam_absent');
                                                        $absent_status = true;
                                                    }
                                                    if ($num_get_marks < $row_min_marks) {
                                                        $result_status = 0;
                                                    }
                                                    ?>
                                                </td>
                                                <?php
                                                if ($is_coll_grading) {
                                                    ?>
                                                    <td style="border-right:0">
                                                        <?php
                                                        $percentage_grade = ($row_max_marks > 0) ? (($num_get_marks * 100) / $row_max_marks) : 0;
                                                        echo findGrade($safe_grades, $percentage_grade);
                                                        ?>
                                                    </td>
                                                    <?php
                                                }
                                            } elseif ($is_gpa_exam) {
                                                ?>
                                                <td>
                                                    <?php
                                                    $percentage_grade = ($row_max_marks > 0) ? (($num_get_marks * 100) / $row_max_marks) : 0;
                                                    $point = findGradePoints($safe_grades, $percentage_grade);
                                                    $total_points = $total_points + $point;
                                                    echo htmlspecialchars((string) $point, ENT_QUOTES, 'UTF-8');
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    $row_credit = (isset($exam_result_value->credit_hours) && is_numeric($exam_result_value->credit_hours)) ? (float) $exam_result_value->credit_hours : 0;
                                                    $total_hours = $total_hours + $row_credit;
                                                    echo htmlspecialchars((string) $row_credit, ENT_QUOTES, 'UTF-8');
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    $qp = $row_credit * $point;
                                                    $total_quality_point = $total_quality_point + $qp;
                                                    echo htmlspecialchars((string) $qp, ENT_QUOTES, 'UTF-8');
                                                    ?>
                                                </td>
                                                <?php
                                            }
                                            ?>
                                            <td valign="top" style="text-align: left;border-right:1px solid #999">
                                                <?php
                                                if (!$is_school_grading && ($exam->exam_group_type ?? '') === 'basic_system') {
                                                    if ($num_get_marks < $row_min_marks) {
                                                        $result_status = 0;
                                                        echo "(F) ";
                                                    }
                                                }
                                                echo $exam_result_value->note ?? '';
                                                ?>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                    <?php
                                    if (!$is_school_grading && !$is_gpa_exam) {
                                        ?>
                                        <tr>
                                            <td></td>
                                            <td>
                                                <?php echo number_format($total_max_marks, 2, '.', ''); ?>
                                            </td>
                                            <td><?php echo $this->lang->line('grand_total'); ?></td>
                                            <td>
                                                <?php echo number_format($total_obtain_marks, 2, '.', ''); ?>
                                            </td>
                                            <td valign="top" style="text-align: left;"></td>
                                            <?php
                                            if ($is_coll_grading) {
                                                ?>
                                                <td valign="top" style="text-align: left;border-right:1px solid #999;"></td>
                                                <?php
                                            }
                                            ?>
                                        </tr>
                                        <tr>
                                            <td><?php echo $this->lang->line('percentage'); ?></td>
                                            <td>
                                                <?php
                                                $percentage_total = 0;
                                                if ($total_max_marks > 0) {
                                                    echo number_format((($total_obtain_marks * 100) / $total_max_marks), 2, '.', '');
                                                    $percentage_total = (($total_obtain_marks * 100) / $total_max_marks);
                                                } else {
                                                    echo '0.00';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                if (($exam->exam_group_type ?? '') === 'basic_system') {
                                                    echo $this->lang->line('result');
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                if (($exam->exam_group_type ?? '') === 'basic_system') {
                                                    if ($result_status == 0) {
                                                        echo $this->lang->line('fail');
                                                    }
                                                    if ($result_status == 1) {
                                                        echo $this->lang->line('pass');
                                                    }
                                                }
                                                ?>
                                            </td>
                                            <td valign="top" style="text-align: left;"></td>
                                            <?php
                                            if ($is_coll_grading) {
                                                ?>
                                                <td valign="top" style="text-align: left;border-right:1px solid #999"></td>
                                                <?php
                                            }
                                            ?>
                                        </tr>
                                        <?php
                                    } elseif ($is_gpa_exam) {
                                        ?>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td>
                                                <?php echo number_format($total_hours, 2, '.', ''); ?>
                                            </td>
                                            <td>
                                                <?php
                                                if ($total_hours <= 0 || $total_max_marks <= 0) {
                                                    echo "--";
                                                } else {
                                                    $total_grade_percentage = ($total_obtain_marks * 100) / $total_max_marks;
                                                    $exam_qulity_point = number_format($total_quality_point / $total_hours, 2, '.', '');
                                                    $percentage_total = ($exam_qulity_point * 100) / 10;
                                                    echo $exam_qulity_point . " [" . findGrade($safe_grades, $total_grade_percentage) . "]";
                                                }
                                                ?>
                                            </td>
                                            <td valign="top" style="text-align: left;border-right:1px solid #999"></td>
                                            <?php
                                            if ($is_coll_grading) {
                                                ?>
                                                <td valign="top" style="text-align: left;border-right:1px solid #999"></td>
                                                <?php
                                            }
                                            ?>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <?php
                    if (!$is_school_grading && !$is_gpa_exam) {
                        ?>
                        <tr>
                            <td valign="top" style="padding-top: 10px;">
                                <table cellpadding="0" cellspacing="0" width="100%" class="">
                                    <tr>
                                        <td valign="top" width="30%"> <?php echo $this->lang->line('result'); ?></td>
                                        <td valign="top" style="font-weight: bold;">
                                            <?php
                                            if (($exam->exam_group_type ?? '') === 'average_passing') {
                                                if (((float) ($exam->passing_percentage ?? 0)) <= $percentage_total) {
                                                    echo $this->lang->line('pass');
                                                } else {
                                                    echo $this->lang->line('fail');
                                                }
                                            } else {
                                                if ($result_status == 0 || $absent_status) {
                                                    echo $this->lang->line('fail');
                                                } else {
                                                    if ($percentage_total > 40) {
                                                        echo $this->lang->line('pass');
                                                    } else {
                                                        echo $this->lang->line('fail');
                                                    }
                                                }
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <?php
                    }
                    if (!$is_school_grading && !empty($template->is_division)) {
                        $div_text = $resolveDivisionSafe($safe_divisions, $percentage_total ?? 0);
                        ?>
                        <tr>
                            <td valign="top" style="padding-top: 10px;">
                                <table cellpadding="0" cellspacing="0" width="100%" class="">
                                    <tr>
                                        <td valign="top" width="30%"> <?php echo $this->lang->line('division'); ?></td>
                                        <td valign="top" style="font-weight: bold;">
                                            <?php echo htmlspecialchars($div_text, ENT_QUOTES, 'UTF-8'); ?>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <?php
                    }
                    if (!$is_school_grading && !empty($template->is_rank)) {
                        ?>
                        <tr>
                            <td valign="top" style="padding-top: 10px;">
                                <table cellpadding="0" cellspacing="0" width="100%" class="">
                                    <tr>
                                        <td valign="top" width="30%"> <?php echo $this->lang->line('rank'); ?></td>
                                        <td valign="top" style="font-weight: bold;">
                                            <?php echo $student_value['rank'] ?? ''; ?>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <?php
                    }
                }
                ?>
                <?php
                if (!empty($template->is_teacher_remark)) {
                    ?>
                    <tr>
                        <td valign="top" style="padding-top: 10px;">
                            <table cellpadding="0" cellspacing="0" width="100%" class="">
                                <tr>
                                    <td valign="top" width="30%"><?php echo $this->lang->line('teacher_remark'); ?></td>
                                    <td valign="top" style="font-weight: bold;"><?php echo $student_value['teacher_remark'] ?? ''; ?></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <?php
                }
                ?>
                <?php if (!empty($template->date)) { ?>
                    <tr>
                        <td valign="top" style="padding-top: 10px;">
                            <table cellpadding="0" cellspacing="0" width="100%" class="">
                                <tr>
                                    <td valign="top" width="30%"><?php echo $this->lang->line('date'); ?></td>
                                    <td valign="top" style="font-weight: bold;"><?php echo $template->date; ?></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                <?php } ?>
                <tr>
                    <td valign="top" height="30"></td>
                </tr>
                <?php
                if (!empty($template->content_footer)) {
                    ?>
                    <tr>
                        <td valign="bottom" style="font-size: 12px;">
                            <?php echo $template->content_footer; ?>
                        </td>
                    </tr>
                    <?php
                }
                ?>
                <?php
                if (!empty($template->left_sign) || !empty($template->middle_sign) || !empty($template->right_sign)) {
                    ?>
                    <tr>
                        <td valign="top">
                            <table cellpadding="0" cellspacing="0" width="100%" class="">
                                <tr>
                                    <?php
                                    if (!empty($template->left_sign)) {
                                        ?>
                                        <td valign="bottom" align="center" style="text-transform: uppercase;">
                                            <img src="<?php echo $this->media_storage->getImageURL('uploads/marksheet/' . $template->left_sign); ?>" width="100" height="50">
                                        </td>
                                        <?php
                                    }
                                    ?>
                                    <?php
                                    if (!empty($template->middle_sign)) {
                                        ?>
                                        <td valign="bottom" align="center" style="text-transform: uppercase;">
                                            <img src="<?php echo $this->media_storage->getImageURL('uploads/marksheet/' . $template->middle_sign); ?>" width="100" height="50">
                                        </td>
                                        <?php
                                    }
                                    ?>
                                    <?php
                                    if (!empty($template->right_sign)) {
                                        ?>
                                        <td valign="middle" align="center" style="text-transform: uppercase;">
                                            <img src="<?php echo $this->media_storage->getImageURL('uploads/marksheet/' . $template->right_sign); ?>" width="100" height="50">
                                        </td>
                                        <?php
                                    }
                                    ?>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <?php
                }
                ?>
                <tr><td valign="top" height="20"></td></tr>
            </table>
        </div>
        <?php
    }
    if (($marksheet['exam_connection'] ?? 0) == 1) {
        $con_exams_list = (!empty($marksheet['exams']) && (is_array($marksheet['exams']) || is_object($marksheet['exams']))) ? $marksheet['exams'] : array();
        $con_list       = (!empty($marksheet['exam_connection_list']) && (is_array($marksheet['exam_connection_list']) || is_object($marksheet['exam_connection_list']))) ? $marksheet['exam_connection_list'] : array();
        ?>
        <div style="width: 100%; margin: 0 auto; border:1px solid #000; padding: 0px 5px 5px">
            <?php
            if (!empty($template->background_img)) {
                ?>
                <img src="<?php echo base_url('uploads/marksheet/' . $template->background_img); ?>" class="tcmybg" width="100%" height="100%" />
                <?php
            }
            ?>
            <?php if (!empty($template->header_image)) { ?>
                <img src="<?php echo $this->media_storage->getImageURL('uploads/marksheet/' . $template->header_image); ?>" width="100%" height="300px;">
            <?php } ?>
            <table cellpadding="0" cellspacing="0" width="100%">
                <tr>
                    <td valign="top">
                        <table cellpadding="0" cellspacing="0" width="100%">
                            <tr>
                                <td valign="top" align="center">
                                    <?php
                                    if (!empty($template->left_logo)) {
                                        ?>
                                        <img src="<?php echo $this->media_storage->getImageURL('uploads/marksheet/' . $template->left_logo); ?>" width="70" height="70">
                                        <?php
                                    }
                                    ?>
                                </td>
                                <td valign="top">
                                    <table cellpadding="0" cellspacing="0" width="100%">
                                        <tr>
                                            <td valign="top" style="font-size: 20px; font-weight: bold; text-align: center;">
                                                <?php
                                                if (!empty($template->exam_name)) {
                                                    echo $template->exam_name;
                                                } else {
                                                    echo $exam->exam ?? '';
                                                }
                                                ?>
                                            </td>
                                        </tr>
                                        <?php
                                        if (!empty($template->exam_session)) {
                                            ?>
                                            <tr>
                                                <td valign="top" style="font-weight: bold; text-align: left; text-transform: uppercase; display: inline-block; margin-top: -10px; padding-bottom: 5px;">
                                                    <?php echo $exam->session ?? ''; ?>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </table>
                                </td>
                                <td valign="top" align="center">
                                    <?php
                                    if (!empty($template->right_logo)) {
                                        ?>
                                        <img src="<?php echo $this->media_storage->getImageURL('uploads/marksheet/' . $template->right_logo); ?>" width="70" height="70">
                                        <?php
                                    }
                                    ?>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <?php
                if (!empty($template->is_admission_no) || !empty($template->is_roll_no) || !empty($template->is_photo)) {
                    ?>
                    <tr>
                        <td valign="top">
                            <table cellpadding="0" cellspacing="0" width="100%" class="">
                                <tr>
                                    <td valign="top">
                                        <table cellpadding="0" cellspacing="0" width="98%" class="denifittable marks">
                                            <tr>
                                                <?php
                                                if (!empty($template->is_admission_no)) {
                                                    ?>
                                                    <th valign="top" style="text-align: center; text-transform: uppercase;"><?php echo $this->lang->line('admission_no'); ?></th>
                                                    <?php
                                                }
                                                ?>
                                                <?php
                                                if (!empty($template->is_roll_no)) {
                                                    ?>
                                                    <th valign="top" style="text-align: center; text-transform: uppercase;"><?php echo $this->lang->line('roll_number'); ?></th>
                                                    <?php
                                                }
                                                ?>
                                            </tr>
                                            <tr>
                                                <?php
                                                if (!empty($template->is_admission_no)) {
                                                    ?>
                                                    <td style="text-transform: uppercase;text-align: center;"><?php echo $student_value['admission_no'] ?? ''; ?></td>
                                                    <?php
                                                }
                                                ?>
                                                <?php
                                                if (!empty($template->is_roll_no)) {
                                                    ?>
                                                    <td style="text-transform: uppercase;text-align: center;">
                                                        <?php echo $roll_no = (!empty($exam->use_exam_roll_no)) ? ($marksheet['exam_result']['exam_roll_no_' . ($exam->id ?? '')] ?? '') : ($student_value['student_roll_no'] ?? ''); ?>
                                                    </td>
                                                    <?php
                                                }
                                                ?>
                                            </tr>
                                            <tr>
                                                <td valign="top" colspan="5" style="text-align: center; text-transform: uppercase; border:0">
                                                    Certificated That
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td valign="top" align="right" style="border: 1px solid #000000; width: 120px;padding:2px;">
                                        <?php
                                        if (!empty($template->is_photo)) {
                                            if (!empty($student_value['image'])) {
                                                ?>
                                                <img src="<?php echo $this->media_storage->getImageURL($student_value['image']); ?>" width="120" height="150">
                                                <?php
                                            }
                                        }
                                        ?>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <?php
                }
                ?>
                <tr>
                    <td valign="top">
                        <table cellpadding="0" cellspacing="0" width="100%">
                            <?php
                            if (!empty($template->is_name)) {
                                ?>
                                <tr>
                                    <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('name_prefix'); ?> &nbsp;&nbsp;&nbsp;<span style="font-weight: bold;" class="span"><?php echo $this->customlib->getFullName($student_value['firstname'] ?? '', $student_value['middlename'] ?? '', $student_value['lastname'] ?? '', $sch_setting->middlename ?? 0, $sch_setting->lastname ?? 0); ?></span></td>
                                </tr>
                                <?php
                            }
                            if (!empty($template->is_father_name)) {
                                ?>
                                <tr>
                                    <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('marksheet_father_name'); ?> &nbsp;&nbsp;&nbsp;<span style="font-weight: bold;" class="span"><?php echo $student_value['father_name'] ?? ''; ?></span></td>
                                </tr>
                                <?php
                            }
                            if (!empty($template->is_mother_name)) {
                                ?>
                                <tr>
                                    <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('exam_mother_name'); ?> &nbsp;&nbsp;&nbsp;<span style="font-weight: bold;" class="span"><?php echo $student_value['mother_name'] ?? ''; ?></span></td>
                                </tr>
                                <?php
                            }
                            if (!empty($template->is_dob)) {
                                ?>
                                <tr>
                                    <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('date_of_birth'); ?> &nbsp;&nbsp;&nbsp;<span style="font-weight: bold;" class="span"><?php echo !empty($student_value['dob']) ? $this->customlib->dateformat($student_value['dob']) : ''; ?></span></td>
                                </tr>
                                <?php
                            }
                            if (!empty($template->is_class) && !empty($template->is_section)) {
                                ?>
                                <tr>
                                    <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('class'); ?> &nbsp;&nbsp;&nbsp;<span style="font-weight: bold;" class="span"><?php echo ($student_value['class'] ?? '') . " (" . ($student_value['section'] ?? '') . ")"; ?> </span></td>
                                </tr>
                                <?php
                            } elseif (!empty($template->is_class)) {
                                ?>
                                <tr>
                                    <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('class'); ?> &nbsp;&nbsp;&nbsp;<span style="font-weight: bold;" class="span"><?php echo $student_value['class'] ?? ''; ?> </span></td>
                                </tr>
                                <?php
                            } elseif (!empty($template->is_section)) {
                                ?>
                                <tr>
                                    <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"><?php echo $this->lang->line('class'); ?> &nbsp;&nbsp;&nbsp;<span style="font-weight: bold;" class="span"><?php echo $student_value['section'] ?? ''; ?> </span></td>
                                </tr>
                                <?php
                            }
                            ?>
                            <?php
                            if (!empty($template->school_name)) {
                                ?>
                                <tr>
                                    <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"> <?php echo $this->lang->line('school_name'); ?> &nbsp;&nbsp;&nbsp;<span style="font-weight: bold;" class="span"><?php echo $template->school_name; ?></span></td>
                                </tr>
                                <?php
                            }
                            ?>
                            <?php
                            if (!empty($template->exam_center)) {
                                ?>
                                <tr>
                                    <td valign="top" style="text-transform: uppercase; padding-bottom: 15px;"> <?php echo $this->lang->line('exam_center'); ?> &nbsp;&nbsp;&nbsp;<span style="font-weight: bold;" class="span"><?php echo $template->exam_center; ?></span></td>
                                </tr>
                                <?php
                            }
                            ?>
                            <?php
                            if (!empty($template->content)) {
                                ?>
                                <tr>
                                    <td valign="top" style="text-transform: uppercase; padding-bottom: 15px; line-height: normal;"><?php echo $template->content; ?></td>
                                </tr>
                                <?php
                            }
                            ?>
                        </table>
                    </td>
                </tr>
                <?php
                $exam_result_key_name = 'exam_result_' . ($exam->id ?? '');
                if (!empty($marksheet['exam_result'][$exam_result_key_name])) {
                    ?>
                    <tr>
                        <td valign="top">
                            <table cellpadding="0" cellspacing="0" width="100%" class="denifittable marks" style="text-align: center; text-transform: uppercase;">
                                <tbody>
                                    <tr>
                                        <th><?php echo $this->lang->line('subjects'); ?></th>
                                        <?php
                                        if ($is_school_grading) {
                                            ?>
                                            <th><?php echo $this->lang->line('grade'); ?></th>
                                            <?php
                                        } elseif (!$is_gpa_exam) {
                                            ?>
                                            <th><?php echo $this->lang->line('max_marks'); ?></th>
                                            <th><?php echo $this->lang->line('min_marks'); ?></th>
                                            <th><?php echo $this->lang->line('marks_obtained'); ?></th>
                                            <?php
                                            if ($is_coll_grading) {
                                                ?>
                                                <th><?php echo $this->lang->line('grade'); ?></th>
                                                <?php
                                            }
                                        } elseif ($is_gpa_exam) {
                                            ?>
                                            <th><?php echo $this->lang->line('grade_point'); ?></th>
                                            <th><?php echo $this->lang->line('credit_hours'); ?></th>
                                            <th><?php echo $this->lang->line('quality_points'); ?></th>
                                            <?php
                                        }
                                        ?>
                                        <th valign="top" style="text-align: left;border-right:1px solid #999"><?php echo $this->lang->line('note'); ?></th>
                                    </tr>
                                    <?php
                                    $total_max_marks     = 0;
                                    $total_obtain_marks  = 0;
                                    $total_points        = 0;
                                    $total_hours         = 0;
                                    $total_quality_point = 0;
                                    $result_status       = 1;
                                    $absent_status       = false;
                                    $percentage_total    = 0;
                                    foreach ($marksheet['exam_result'][$exam_result_key_name] as $exam_result_value) {
                                        $row_max_marks = (isset($exam_result_value->max_marks) && is_numeric($exam_result_value->max_marks)) ? (float) $exam_result_value->max_marks : 0;
                                        $row_min_marks = (isset($exam_result_value->min_marks) && is_numeric($exam_result_value->min_marks)) ? (float) $exam_result_value->min_marks : 0;
                                        $raw_get_marks = $exam_result_value->get_marks ?? '';
                                        $num_get_marks = is_numeric($raw_get_marks) ? (float) $raw_get_marks : 0;

                                        $total_max_marks    = $total_max_marks + $row_max_marks;
                                        $total_obtain_marks = $total_obtain_marks + $num_get_marks;
                                        ?>
                                        <tr>
                                            <td>
                                                <?php echo $exam_result_value->name ?? ''; ?> <?php if (!empty($exam_result_value->code)) { echo ' (' . $exam_result_value->code . ')'; } ?>
                                            </td>
                                            <?php
                                            if ($is_school_grading) {
                                                ?>
                                                <td style="border-right:0">
                                                    <?php
                                                    $saved_grade = strtoupper(trim((string) ($exam_result_value->grade ?? '')));
                                                    if ($saved_grade === '' && !is_numeric($raw_get_marks)) {
                                                        $saved_grade = strtoupper(trim((string) $raw_get_marks));
                                                    }
                                                    if ($saved_grade === '' && $row_max_marks > 0) {
                                                        $percentage_grade = ($num_get_marks * 100) / $row_max_marks;
                                                        $saved_grade = findGrade($safe_grades, $percentage_grade);
                                                    }
                                                    echo ($saved_grade !== '') ? $saved_grade : '-';
                                                    ?>
                                                </td>
                                                <?php
                                            } elseif (!$is_gpa_exam) {
                                                ?>
                                                <td>
                                                    <?php echo $exam_result_value->max_marks ?? 0; ?>
                                                </td>
                                                <td>
                                                    <?php echo $exam_result_value->min_marks ?? 0; ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    echo $raw_get_marks;
                                                    if (($exam_result_value->attendence ?? '') === 'absent') {
                                                        echo "&nbsp;" . $this->lang->line('exam_absent');
                                                        $absent_status = true;
                                                    }
                                                    if ($num_get_marks < $row_min_marks) {
                                                        $result_status = 0;
                                                    }
                                                    ?>
                                                </td>
                                                <?php
                                                if ($is_coll_grading) {
                                                    ?>
                                                    <td style="border-right:0">
                                                        <?php
                                                        $percentage_grade = ($row_max_marks > 0) ? (($num_get_marks * 100) / $row_max_marks) : 0;
                                                        echo findGrade($safe_grades, $percentage_grade);
                                                        ?>
                                                    </td>
                                                    <?php
                                                }
                                            } elseif ($is_gpa_exam) {
                                                ?>
                                                <td>
                                                    <?php
                                                    $percentage_grade = ($row_max_marks > 0) ? (($num_get_marks * 100) / $row_max_marks) : 0;
                                                    $point = findGradePoints($safe_grades, $percentage_grade);
                                                    $total_points = $total_points + $point;
                                                    echo htmlspecialchars((string) $point, ENT_QUOTES, 'UTF-8');
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    $row_credit = (isset($exam_result_value->credit_hours) && is_numeric($exam_result_value->credit_hours)) ? (float) $exam_result_value->credit_hours : 0;
                                                    $total_hours = $total_hours + $row_credit;
                                                    echo htmlspecialchars((string) $row_credit, ENT_QUOTES, 'UTF-8');
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    $qp = $row_credit * $point;
                                                    $total_quality_point = $total_quality_point + $qp;
                                                    echo htmlspecialchars((string) $qp, ENT_QUOTES, 'UTF-8');
                                                    ?>
                                                </td>
                                                <?php
                                            }
                                            ?>
                                            <td valign="top" style="text-align: left;border-right:1px solid #999">
                                                <?php
                                                if (!$is_school_grading && ($exam->exam_group_type ?? '') === 'basic_system') {
                                                    if ($num_get_marks < $row_min_marks) {
                                                        $result_status = 0;
                                                        echo "(F) ";
                                                    }
                                                }
                                                echo $exam_result_value->note ?? '';
                                                ?>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                    <?php
                                    if (!$is_school_grading && !$is_gpa_exam) {
                                        ?>
                                        <tr>
                                            <td></td>
                                            <td>
                                                <?php echo number_format($total_max_marks, 2, '.', ''); ?>
                                            </td>
                                            <td><?php echo $this->lang->line('grand_total'); ?></td>
                                            <td>
                                                <?php echo number_format($total_obtain_marks, 2, '.', ''); ?>
                                            </td>
                                            <td valign="top" style="text-align: left;"></td>
                                            <?php
                                            if ($is_coll_grading) {
                                                ?>
                                                <td valign="top" style="text-align: left;border-right:1px solid #999;"></td>
                                                <?php
                                            }
                                            ?>
                                        </tr>
                                        <tr>
                                            <td><?php echo $this->lang->line('percentage'); ?></td>
                                            <td>
                                                <?php
                                                $percentage_total = 0;
                                                if ($total_max_marks > 0) {
                                                    echo number_format((($total_obtain_marks * 100) / $total_max_marks), 2, '.', '');
                                                    $percentage_total = (($total_obtain_marks * 100) / $total_max_marks);
                                                } else {
                                                    echo '0.00';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                if (($exam->exam_group_type ?? '') === 'basic_system') {
                                                    echo $this->lang->line('result');
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                if (($exam->exam_group_type ?? '') === 'basic_system') {
                                                    if ($result_status == 0) {
                                                        echo $this->lang->line('fail');
                                                    }
                                                    if ($result_status == 1) {
                                                        echo $this->lang->line('pass');
                                                    }
                                                }
                                                ?>
                                            </td>
                                            <td valign="top" style="text-align: left;"></td>
                                            <?php
                                            if ($is_coll_grading) {
                                                ?>
                                                <td valign="top" style="text-align: left;border-right:1px solid #999"></td>
                                                <?php
                                            }
                                            ?>
                                        </tr>
                                        <?php
                                    } elseif ($is_gpa_exam) {
                                        ?>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td>
                                                <?php echo number_format($total_hours, 2, '.', ''); ?>
                                            </td>
                                            <td>
                                                <?php
                                                if ($total_hours <= 0 || $total_max_marks <= 0) {
                                                    echo "--";
                                                } else {
                                                    $total_grade_percentage = ($total_obtain_marks * 100) / $total_max_marks;
                                                    $exam_qulity_point = number_format($total_quality_point / $total_hours, 2, '.', '');
                                                    $percentage_total = ($exam_qulity_point * 100) / 10;
                                                    echo $exam_qulity_point . " [" . findGrade($safe_grades, $total_grade_percentage) . "]";
                                                }
                                                ?>
                                            </td>
                                            <td valign="top" style="text-align: left;border-right:1px solid #999"></td>
                                            <?php
                                            if ($is_coll_grading) {
                                                ?>
                                                <td valign="top" style="text-align: left;border-right:1px solid #999"></td>
                                                <?php
                                            }
                                            ?>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <?php
                    if (!$is_school_grading && !$is_gpa_exam) {
                        ?>
                        <tr>
                            <td valign="top" style="padding-top: 10px;">
                                <table cellpadding="0" cellspacing="0" width="100%" class="">
                                    <tr>
                                        <td valign="top" width="30%"> <?php echo $this->lang->line('result'); ?></td>
                                        <td valign="top" style="font-weight: bold;">
                                            <?php
                                            if (($exam->exam_group_type ?? '') === 'average_passing') {
                                                if (((float) ($exam->passing_percentage ?? 0)) <= $percentage_total) {
                                                    echo $this->lang->line('pass');
                                                } else {
                                                    echo $this->lang->line('fail');
                                                }
                                            } else {
                                                if ($result_status == 0 || $absent_status) {
                                                    echo $this->lang->line('fail');
                                                } else {
                                                    if ($percentage_total > 40) {
                                                        echo $this->lang->line('pass');
                                                    } else {
                                                        echo $this->lang->line('fail');
                                                    }
                                                }
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <?php
                    }
                    if (!$is_school_grading && !empty($template->is_division)) {
                        $div_text = $resolveDivisionSafe($safe_divisions, $percentage_total ?? 0);
                        ?>
                        <tr>
                            <td valign="top" style="padding-top: 10px;">
                                <table cellpadding="0" cellspacing="0" width="100%" class="">
                                    <tr>
                                        <td valign="top" width="30%"> <?php echo $this->lang->line('division'); ?></td>
                                        <td valign="top" style="font-weight: bold;">
                                            <?php echo htmlspecialchars($div_text, ENT_QUOTES, 'UTF-8'); ?>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <?php
                    }
                    if (!$is_school_grading && !empty($template->is_rank)) {
                        ?>
                        <tr>
                            <td valign="top" style="padding-top: 10px;">
                                <table cellpadding="0" cellspacing="0" width="100%" class="">
                                    <tr>
                                        <td valign="top" width="30%"> <?php echo $this->lang->line('rank'); ?></td>
                                        <td valign="top" style="font-weight: bold;">
                                            <?php echo $student_value['rank'] ?? ''; ?>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <?php
                    }
                }
                ?>
                <?php
                if (!empty($template->is_teacher_remark)) {
                    ?>
                    <tr>
                        <td valign="top" style="padding-top: 10px;">
                            <table cellpadding="0" cellspacing="0" width="100%" class="">
                                <tr>
                                    <td valign="top" width="30%"><?php echo $this->lang->line('teacher_remark'); ?></td>
                                    <td valign="top" style="font-weight: bold;"><?php echo $student_value['teacher_remark'] ?? ''; ?></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <?php
                }
                ?>
                <?php if (!empty($template->date)) { ?>
                    <tr>
                        <td valign="top" style="padding-top: 10px;">
                            <table cellpadding="0" cellspacing="0" width="100%" class="">
                                <tr>
                                    <td valign="top" width="30%"><?php echo $this->lang->line('date'); ?></td>
                                    <td valign="top" style="font-weight: bold;"><?php echo $template->date; ?></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                <?php } ?>
                <tr>
                    <td valign="top" height="30"></td>
                </tr>
                <?php if (!$is_school_grading) { ?>
                    <tr>
                        <td valign="top" style="padding-top: 10px;">
                            <?php
                            if (!empty($marksheet['exam_result']) && !empty($con_exams_list)) {
                                $consolidate_weightage_marks_total = 0;
                                $consolidate_marks_exam_total = 0;
                                $is_consoledate = 1;
                                $consolidate_exam_status = true;
                                $consolidate_get_total_percentage = 0;
                                $consolidate_get_exam_total_percentage = 0;
                                foreach ($con_exams_list as $each_exam_value) {
                                    if (empty($marksheet['exam_result']['exam_result_' . ($each_exam_value->id ?? '')])) {
                                        $is_consoledate = 0;
                                    }
                                }
                                ?>
                                <table cellpadding="0" cellspacing="0" width="100%" class="denifittable marks" style="text-align: center; text-transform: uppercase;">
                                    <thead>
                                        <tr>
                                            <th> <?php echo $this->lang->line('exam'); ?></th>
                                            <?php
                                            foreach ($con_exams_list as $each_exam_value) {
                                                ?>
                                                <th> <?php echo $each_exam_value->exam ?? ''; ?></th>
                                                <?php
                                            }
                                            ?>
                                            <th valign="top" style="text-align: left;border-right:1px solid #999"><?php echo $this->lang->line('consolidate'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><?php echo $this->lang->line('marks_obtained'); ?></td>
                                            <?php
                                            foreach ($con_exams_list as $each_exam_value) {
                                                $each_exam_id = $each_exam_value->id ?? '';
                                                if ($is_consoledate && !empty($marksheet['exam_result']['exam_result_' . $each_exam_id])) {
                                                    ?>
                                                    <td>
                                                        <?php
                                                        $return_consolidate = examTotalResult($marksheet['exam_result']['exam_result_' . $each_exam_id], $exam->exam_group_type ?? '', $safe_grades);
                                                        $consolidate_exam_data = json_decode($return_consolidate);
                                                        $exam_status = $consolidate_exam_data->exam_result ?? true;
                                                        $c_max = (float) ($consolidate_exam_data->max_marks ?? 0);
                                                        $c_get = (float) ($consolidate_exam_data->get_marks ?? 0);
                                                        $c_ch  = (float) ($consolidate_exam_data->credit_hours ?? 0);
                                                        $c_qp  = (float) ($consolidate_exam_data->quality_point ?? 0);

                                                        if (!$is_gpa_exam) {
                                                            if (!$exam_status) {
                                                                $consolidate_exam_status = false;
                                                            }
                                                            $percentage_grade = ($c_max > 0) ? (($c_get * 100) / $c_max) : 0;
                                                            $consolidate_marks_exam_total += $c_max;
                                                            $weightage_marks = getWeightageExam($con_list, $each_exam_id, $c_get, $percentage_grade);
                                                            echo two_digit_float($weightage_marks['exam_consolidate_marks']) . " (" . $weightage_marks['exam_weightage'] . "%)";
                                                            $consolidate_get_total_percentage += (float) ($weightage_marks['exam_consolidate_percentage'] ?? 0);
                                                            $consolidate_get_exam_total_percentage = $consolidate_get_total_percentage;
                                                            if (($each_exam_value->exam_group_type ?? '') === 'average_passing') {
                                                                if (((float) ($each_exam_value->passing_percentage ?? 0)) > $percentage_grade) {
                                                                    $consolidate_exam_status = false;
                                                                    $exam_status = false;
                                                                }
                                                            } else {
                                                                if (!$exam_status) {
                                                                    $consolidate_exam_status = false;
                                                                }
                                                            }
                                                            if (!$exam_status) {
                                                                echo "&nbsp;(F) ";
                                                            }
                                                        } else {
                                                            $consolidate_exam_result = ($c_ch > 0) ? ($c_qp / $c_ch) : 0;
                                                            $consolidate_marks_exam_total += $c_max;
                                                            $weightage_marks = getWeightageExam($con_list, $each_exam_id, $consolidate_exam_result, 100);
                                                            $consolidate_get_total_percentage += (float) ($weightage_marks['exam_consolidate_marks'] ?? 0);
                                                            $consolidate_get_exam_total_percentage = ($consolidate_get_total_percentage * 100) / 10;
                                                            echo two_digit_float($weightage_marks['exam_consolidate_marks']);
                                                        }
                                                        ?>
                                                    </td>
                                                    <?php
                                                } else {
                                                    ?>
                                                    <td>--</td>
                                                    <?php
                                                }
                                            }
                                            if ($is_consoledate) {
                                                ?>
                                                <td valign="top" style="text-align: left;border-right:1px solid #999">
                                                    <?php
                                                    if (!$is_gpa_exam) {
                                                        echo two_digit_float($consolidate_get_total_percentage, 2, '.', '') . " [" . findGrade($safe_grades, $consolidate_get_total_percentage) . "]";
                                                    } else {
                                                        echo two_digit_float($consolidate_get_total_percentage, 2, '.', '') . " [" . findGrade($safe_grades, (($consolidate_get_total_percentage) * 100) / 10) . "]";
                                                    }
                                                    ?>
                                                </td>
                                                <?php
                                            } else {
                                                ?>
                                                <td>--</td>
                                                <?php
                                            }
                                            ?>
                                        </tr>
                                    </tbody>
                                </table>
                                <?php
                            }
                            ?>
                        </td>
                    </tr>
                    <?php
                    if (!$is_gpa_exam && !empty($marksheet['exam_result']) && !empty($con_exams_list)) {
                        ?>
                        <tr>
                            <td valign="top" style="padding-top: 10px;">
                                <table cellpadding="0" cellspacing="0" width="100%" class="">
                                    <tr>
                                        <td valign="top" width="30%"><?php echo $this->lang->line('result'); ?></td>
                                        <td valign="top" style="font-weight: bold;">
                                            <?php
                                            if (!($consolidate_exam_status ?? true)) {
                                                echo $this->lang->line('fail');
                                            } else {
                                                echo $this->lang->line('pass');
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <?php
                    }
                    if (!empty($template->is_division) && !empty($marksheet['exam_result']) && !empty($con_exams_list)) {
                        $con_div_text = (($consolidate_marks_exam_total ?? 0) > 0)
                            ? $resolveDivisionSafe($safe_divisions, $consolidate_get_exam_total_percentage ?? 0)
                            : '';
                        ?>
                        <tr>
                            <td valign="top" style="padding-top: 10px;">
                                <table cellpadding="0" cellspacing="0" width="100%" class="">
                                    <tr>
                                        <td valign="top" width="30%"><?php echo $this->lang->line('division'); ?></td>
                                        <td valign="top" style="font-weight: bold;">
                                            <?php echo htmlspecialchars($con_div_text, ENT_QUOTES, 'UTF-8'); ?>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                <?php } ?>
                <tr>
                    <td valign="top" height="30"></td>
                </tr>
                <?php
                if (!empty($template->content_footer)) {
                    ?>
                    <tr>
                        <td valign="bottom" style="font-size: 12px;">
                            <?php echo $template->content_footer; ?>
                        </td>
                    </tr>
                    <?php
                }
                ?>
                <?php
                if (!empty($template->left_sign) || !empty($template->middle_sign) || !empty($template->right_sign)) {
                    ?>
                    <tr>
                        <td valign="top">
                            <table cellpadding="0" cellspacing="0" width="100%" class="">
                                <tr>
                                    <?php
                                    if (!empty($template->left_sign)) {
                                        ?>
                                        <td valign="bottom" align="center" style="text-transform: uppercase;">
                                            <img src="<?php echo $this->media_storage->getImageURL('uploads/marksheet/' . $template->left_sign); ?>" width="100" height="50">
                                        </td>
                                        <?php
                                    }
                                    ?>
                                    <?php
                                    if (!empty($template->middle_sign)) {
                                        ?>
                                        <td valign="bottom" align="center" style="text-transform: uppercase;">
                                            <img src="<?php echo $this->media_storage->getImageURL('uploads/marksheet/' . $template->middle_sign); ?>" width="100" height="50">
                                        </td>
                                        <?php
                                    }
                                    ?>
                                    <?php
                                    if (!empty($template->right_sign)) {
                                        ?>
                                        <td valign="middle" align="center" style="text-transform: uppercase;">
                                            <img src="<?php echo $this->media_storage->getImageURL('uploads/marksheet/' . $template->right_sign); ?>" width="100" height="50">
                                        </td>
                                        <?php
                                    }
                                    ?>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <?php
                }
                ?>
                <tr><td valign="top" height="20"></td></tr>
            </table>
        </div>
        <?php
    }
}
?>
<?php
if (!function_exists('findGrade')) {
    function findGrade($exam_grades, $percentage)
    {
        if (!empty($exam_grades) && (is_array($exam_grades) || is_object($exam_grades))) {
            $pct = is_numeric($percentage) ? (float) $percentage : 0;
            foreach ($exam_grades as $exam_grade_value) {
                $arr  = is_object($exam_grade_value) ? (array) $exam_grade_value : (array) $exam_grade_value;
                $from = (isset($arr['mark_from']) && is_numeric($arr['mark_from'])) ? (float) $arr['mark_from'] : null;
                $to   = (isset($arr['mark_upto']) && is_numeric($arr['mark_upto'])) ? (float) $arr['mark_upto'] : null;
                if ($from !== null && $to !== null) {
                    $low  = min($from, $to);
                    $high = max($from, $to);
                    if ($pct >= $low && $pct <= $high) {
                        return (string) ($arr['name'] ?? '-');
                    }
                }
            }
        }
        return "-";
    }
}
if (!function_exists('findExamDivision')) {
    function findExamDivision($marks_division, $percentage)
    {
        if (!empty($marks_division) && (is_array($marks_division) || is_object($marks_division))) {
            $pct = is_numeric($percentage) ? (float) $percentage : 0;
            foreach ($marks_division as $division_value) {
                $arr  = is_object($division_value) ? (array) $division_value : (array) $division_value;
                $from = (isset($arr['percentage_from']) && is_numeric($arr['percentage_from'])) ? (float) $arr['percentage_from'] : null;
                $to   = (isset($arr['percentage_to']) && is_numeric($arr['percentage_to'])) ? (float) $arr['percentage_to'] : null;
                if ($from !== null && $to !== null) {
                    $low  = min($from, $to);
                    $high = max($from, $to);
                    if ($pct >= $low && $pct <= $high) {
                        return (string) ($arr['name'] ?? '');
                    }
                }
            }
        }
        return "";
    }
}
if (!function_exists('findGradePoints')) {
    function findGradePoints($exam_grades, $percentage)
    {
        if (!empty($exam_grades) && (is_array($exam_grades) || is_object($exam_grades))) {
            $pct = is_numeric($percentage) ? (float) $percentage : 0;
            foreach ($exam_grades as $exam_grade_value) {
                $arr  = is_object($exam_grade_value) ? (array) $exam_grade_value : (array) $exam_grade_value;
                $from = (isset($arr['mark_from']) && is_numeric($arr['mark_from'])) ? (float) $arr['mark_from'] : null;
                $to   = (isset($arr['mark_upto']) && is_numeric($arr['mark_upto'])) ? (float) $arr['mark_upto'] : null;
                if ($from !== null && $to !== null) {
                    $low  = min($from, $to);
                    $high = max($from, $to);
                    if ($pct >= $low && $pct <= $high) {
                        return (isset($arr['point']) && is_numeric($arr['point'])) ? (float) $arr['point'] : 0;
                    }
                }
            }
        }
        return 0;
    }
}
if (!function_exists('examTotalResult')) {
    function examTotalResult($array, $exam_type, $exam_grade)
    {
        $return_array = array('max_marks' => 0, 'min_marks' => 0, 'credit_hours' => 0, 'get_marks' => 0, 'exam_result' => true);
        if (!empty($array)) {
            $max_marks     = 0;
            $min_marks     = 0;
            $credit_hours  = 0;
            $get_marks     = 0;
            $exam_result   = true;
            $total_points  = 0;
            $quality_point = 0;
            foreach ($array as $array_value) {
                if (($array_value->attendence ?? '') === 'absent') {
                    $exam_result = false;
                }
                $row_max = (isset($array_value->max_marks) && is_numeric($array_value->max_marks)) ? (float) $array_value->max_marks : 0;
                $row_get = is_numeric($array_value->get_marks ?? null) ? (float) $array_value->get_marks : 0;
                $row_ch  = (isset($array_value->credit_hours) && is_numeric($array_value->credit_hours)) ? (float) $array_value->credit_hours : 0;

                $percentage_grade = ($row_max > 0) ? (($row_get * 100) / $row_max) : 0;
                $point            = findGradePoints($exam_grade, $percentage_grade);
                $total_points    += $point;
                $quality_point   += ($point * $row_ch);
                $max_marks       += $row_max;
                $min_marks       += (isset($array_value->min_marks) && is_numeric($array_value->min_marks)) ? (float) $array_value->min_marks : 0;
                $credit_hours    += $row_ch;
                $get_marks       += $row_get;
            }
            $return_array = array(
                'max_marks'     => $max_marks,
                'min_marks'     => $min_marks,
                'credit_hours'  => $credit_hours,
                'get_marks'     => $get_marks,
                'exam_result'   => $exam_result,
                'total_points'  => $total_points,
                'quality_point' => $quality_point,
            );
        }
        return json_encode($return_array);
    }
}
if (!function_exists('getWeightageExam')) {
    function getWeightageExam($exam_connection_list, $examid, $get_marks, $exam_get_percentage)
    {
        if (!empty($exam_connection_list) && (is_array($exam_connection_list) || is_object($exam_connection_list))) {
            foreach ($exam_connection_list as $exam_connection_value) {
                $conn_arr = is_object($exam_connection_value) ? (array) $exam_connection_value : (array) $exam_connection_value;
                if (($conn_arr['exam_group_class_batch_exams_id'] ?? null) == $examid) {
                    $w = (isset($conn_arr['exam_weightage']) && is_numeric($conn_arr['exam_weightage'])) ? (float) $conn_arr['exam_weightage'] : 0;
                    return array(
                        'exam_weightage'              => $w,
                        'exam_consolidate_marks'      => ((float) $get_marks * $w) / 100,
                        'exam_consolidate_percentage' => ((float) $exam_get_percentage * $w) / 100,
                    );
                }
            }
        }
        return array('exam_weightage' => 0, 'exam_consolidate_marks' => 0, 'exam_consolidate_percentage' => 0);
    }
}
?>