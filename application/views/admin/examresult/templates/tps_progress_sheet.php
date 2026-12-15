<?php
$is_connected = (!empty($marksheet['exam_connection']) && $marksheet['exam_connection'] == 1);

if (!empty($marksheet['students'])) {
    $students_list = $marksheet['students'];
} elseif (!empty($marksheet['student'])) {
    $single_student = $marksheet['student'];
    if (!$is_connected && isset($marksheet['result'])) {
        $single_student['exam_result'] = $marksheet['result'];
    } elseif ($is_connected && isset($marksheet['exam_result'])) {
        $single_student['exam_result'] = $marksheet['exam_result'];
    }
    $students_list = array($single_student);
} else {
    $students_list = array();
}

$total_students = count($students_list);
$to_be_print    = 0;

foreach ($students_list as $student_key => $student_value) {
    $to_be_print++;

    $student_name = $this->customlib->getFullName(
        $student_value['firstname'] ?? '',
        $student_value['middlename'] ?? '',
        $student_value['lastname'] ?? '',
        $sch_setting->middlename ?? '',
        $sch_setting->lastname ?? ''
    );

    if (!$is_connected) {
        $header_img_url = !empty($template->header_image) ? $this->media_storage->getImageURL('uploads/marksheet/' . $template->header_image) : '';
        $left_logo_url  = !empty($template->left_logo) ? $this->media_storage->getImageURL('uploads/marksheet/' . $template->left_logo) : '';
        $right_logo_url = !empty($template->right_logo) ? $this->media_storage->getImageURL('uploads/marksheet/' . $template->right_logo) : '';
        $left_sign_url  = !empty($template->left_sign) ? $this->media_storage->getImageURL('uploads/marksheet/' . $template->left_sign) : '';
        $mid_sign_url   = !empty($template->middle_sign) ? $this->media_storage->getImageURL('uploads/marksheet/' . $template->middle_sign) : '';
        $right_sign_url = !empty($template->right_sign) ? $this->media_storage->getImageURL('uploads/marksheet/' . $template->right_sign) : '';
        $subject_rows   = !empty($student_value['exam_result']) ? $student_value['exam_result'] : array();
    } else {
        $header_img_url = !empty($template->header_image) ? base_url('uploads/marksheet/' . $template->header_image) : '';
        $left_logo_url  = !empty($template->left_logo) ? base_url('uploads/marksheet/' . $template->left_logo) : '';
        $right_logo_url = !empty($template->right_logo) ? base_url('uploads/marksheet/' . $template->right_logo) : '';
        $left_sign_url  = !empty($template->left_sign) ? base_url('uploads/marksheet/' . $template->left_sign) : '';
        $mid_sign_url   = !empty($template->middle_sign) ? base_url('uploads/marksheet/' . $template->middle_sign) : '';
        $right_sign_url = !empty($template->right_sign) ? base_url('uploads/marksheet/' . $template->right_sign) : '';
        $subject_rows   = !empty($student_value['exam_result']['exam_result_' . $exam->id]) ? $student_value['exam_result']['exam_result_' . $exam->id] : array();
    }

    $school_name   = !empty($template->school_name) ? $template->school_name : '';
    $exam_name     = !empty($template->exam_name) ? $template->exam_name : '';
    $exam_center   = !empty($template->exam_center) ? $template->exam_center : '';
    $session_label = !empty($exam->session) ? $exam->session : '';
    $admission_no  = !empty($student_value['admission_no']) ? $student_value['admission_no'] : '';
    $class_name    = !empty($student_value['class']) ? $student_value['class'] : '';
    $section_name  = !empty($student_value['section']) ? $student_value['section'] : '';
    $remark_text   = !empty($student_value['teacher_remark']) ? $student_value['teacher_remark'] : (!empty($template->content) ? $template->content : '');
    $footer_note   = !empty($template->content_footer) ? $template->content_footer : '';
    $print_date    = !empty($template->date) ? $template->date : '';

    $traits_list = !empty($student_value['personality_traits']) ? $student_value['personality_traits'] : (!empty($marksheet['personality_traits']) ? $marksheet['personality_traits'] : array());
    $att_rows    = !empty($student_value['attendance_months']) ? $student_value['attendance_months'] : (!empty($marksheet['attendance_months']) ? $marksheet['attendance_months'] : array());
    $att_pct     = !empty($student_value['attendance_percentage']) ? $student_value['attendance_percentage'] : '';
    ?>
    <div style="width: 100%; margin: 0 auto; padding: 4px 6px; background-color: #ffffff; color: #000000; font-family: Arial, Helvetica, sans-serif; font-size: 10px;">
        <?php if (!empty($header_img_url)) { ?>
            <div style="margin-bottom: 3px; text-align: center;">
                <img src="<?php echo $header_img_url; ?>" style="width: 100%; max-height: 90px;">
            </div>
        <?php } ?>

        <table cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 2px;">
            <tr>
                <td width="15%" align="left" valign="middle">
                    <?php if (!empty($left_logo_url)) { ?>
                        <img src="<?php echo $left_logo_url; ?>" width="68" height="68">
                    <?php } ?>
                </td>
                <td width="70%" align="center" valign="middle">
                    <div style="font-size: 21px; font-weight: bold; color: #000000; line-height: 1.12;"><?php echo $school_name; ?></div>
                    <?php if (!empty($exam_center)) { ?>
                        <div style="font-size: 10px; font-weight: bold; color: #111111; margin-top: 2px;"><?php echo $exam_center; ?></div>
                    <?php } ?>
                    <?php if (!empty($exam_name)) { ?>
                        <div style="font-size: 10px; font-weight: bold; color: #111111; margin-top: 1px;"><?php echo $exam_name; ?></div>
                    <?php } ?>
                </td>
                <td width="15%" align="right" valign="middle">
                    <?php if (!empty($right_logo_url)) { ?>
                        <img src="<?php echo $right_logo_url; ?>" width="68" height="68">
                    <?php } ?>
                </td>
            </tr>
        </table>

        <table cellpadding="1" cellspacing="0" width="100%" style="border-collapse: collapse; font-size: 9.5px; font-weight: bold; margin-bottom: 2px;">
            <tr>
                <td width="28%" align="left" valign="bottom"><?php echo !empty($template->heading) ? $template->heading : ''; ?></td>
                <td width="44%" align="center" valign="bottom" style="font-size: 11.5px;">
                    <?php echo !empty($session_label) ? 'Academic Session : ' . $session_label : ''; ?>
                </td>
                <td width="28%" align="right" valign="bottom"><?php echo !empty($template->title) ? $template->title : ''; ?></td>
            </tr>
        </table>

        <table cellpadding="3" cellspacing="0" width="100%" style="border-collapse: collapse; border: 1px solid #444444; font-size: 10px; font-weight: bold; margin-bottom: 2px;">
            <tr>
                <td width="29%" align="left" style="border-top: 1px solid #444444; border-bottom: 1px solid #444444; border-left: 1px solid #444444;">
                    <?php if (!empty($template->is_name)) { ?>
                        <?php echo $this->lang->line('name'); ?> : <span style="font-style: italic;"><?php echo strtoupper($student_name); ?></span>
                    <?php } ?>
                </td>
                <td width="22%" align="left" style="border-top: 1px solid #444444; border-bottom: 1px solid #444444;">
                    <?php if (!empty($template->is_admission_no)) { ?>
                        <?php echo $this->lang->line('admission_no'); ?> : <span><?php echo $admission_no; ?></span>
                    <?php } ?>
                </td>
                <td width="15%" align="left" style="border-top: 1px solid #444444; border-bottom: 1px solid #444444;">
                    <?php if (!empty($template->is_class)) { ?>
                        <?php echo $this->lang->line('class'); ?> : <span><?php echo $class_name; ?></span>
                    <?php } ?>
                </td>
                <td width="14%" align="left" style="border-top: 1px solid #444444; border-bottom: 1px solid #444444;">
                    <?php if (!empty($template->is_section)) { ?>
                        <?php echo $this->lang->line('section'); ?> : <span><?php echo $section_name; ?></span>
                    <?php } ?>
                </td>
                <td width="20%" align="right" style="border-top: 1px solid #444444; border-bottom: 1px solid #444444; border-right: 1px solid #444444;">
                    <?php if (!empty($session_label)) { ?>
                        <?php echo $this->lang->line('session'); ?> : <span><?php echo $session_label; ?></span>
                    <?php } ?>
                </td>
            </tr>
        </table>

        <table cellpadding="2" cellspacing="0" width="100%" style="border-collapse: collapse; border: 1px solid #444444; margin-bottom: 0px;">
            <tr>
                <td align="center" style="border: 1px solid #444444; font-weight: bold; font-size: 11.5px; letter-spacing: 0.3px; text-transform: uppercase;">
                    ACADEMIC PROGRESS
                </td>
            </tr>
        </table>

        <table cellpadding="2.5" cellspacing="0" width="100%" style="border-collapse: collapse; border: 1px solid #555555; font-size: 9.5px; margin-bottom: 6px;">
            <thead>
                <tr>
                    <th width="30%" align="center" style="background-color: #d9d9d9; color: #000000; font-weight: bold; border: 1px solid #555555; text-transform: uppercase;"><?php echo $this->lang->line('subject'); ?></th>
                    <th width="13%" align="center" style="background-color: #d9d9d9; color: #000000; font-weight: bold; border: 1px solid #555555;">I Unit Th</th>
                    <th width="13%" align="center" style="background-color: #d9d9d9; color: #000000; font-weight: bold; border: 1px solid #555555;">I Term Th</th>
                    <th width="13%" align="center" style="background-color: #d9d9d9; color: #000000; font-weight: bold; border: 1px solid #555555;">I Term Pr</th>
                    <th width="12%" align="center" style="background-color: #d9d9d9; color: #000000; font-weight: bold; border: 1px solid #555555;">Total (Th)</th>
                    <th width="9.5%" align="center" style="background-color: #d9d9d9; color: #000000; font-weight: bold; border: 1px solid #555555;">Overall% (Th)</th>
                    <th width="9.5%" align="center" style="background-color: #d9d9d9; color: #000000; font-weight: bold; border: 1px solid #555555;">Overall% (Pr)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($subject_rows)) { ?>
                    <?php foreach ($subject_rows as $subj_row) {
                        $subj_name  = !empty($subj_row->name) ? strtoupper($subj_row->name) : '';
                        $unit_th    = isset($subj_row->unit_th) && $subj_row->unit_th !== '' ? $subj_row->unit_th : '';
                        $term_th    = isset($subj_row->term_th) && $subj_row->term_th !== '' ? $subj_row->term_th : '';
                        $term_pr    = isset($subj_row->term_pr) && $subj_row->term_pr !== '' ? $subj_row->term_pr : '';
                        $total_th   = isset($subj_row->total_th) && $subj_row->total_th !== '' ? $subj_row->total_th : '';
                        $overall_th = isset($subj_row->overall_th) && $subj_row->overall_th !== '' ? $subj_row->overall_th : '';
                        $overall_pr = isset($subj_row->overall_pr) && $subj_row->overall_pr !== '' ? $subj_row->overall_pr : '';

                        if ($total_th === '' && isset($subj_row->get_marks) && isset($subj_row->max_marks) && (float) $subj_row->max_marks > 0) {
                            $total_th = number_format((float) $subj_row->get_marks, 2, '.', '') . '/' . number_format((float) $subj_row->max_marks, 2, '.', '');
                        }
                        if ($overall_th === '' && isset($subj_row->get_marks) && isset($subj_row->max_marks) && (float) $subj_row->max_marks > 0) {
                            $overall_th = number_format(((float) $subj_row->get_marks * 100) / (float) $subj_row->max_marks, 2, '.', '');
                        }
                        ?>
                        <tr>
                            <td align="left" style="border: 1px solid #666666;"><?php echo $subj_name; ?></td>
                            <td align="center" style="border: 1px solid #666666;"><?php echo $unit_th; ?></td>
                            <td align="center" style="border: 1px solid #666666;"><?php echo $term_th; ?></td>
                            <td align="center" style="border: 1px solid #666666;"><?php echo $term_pr; ?></td>
                            <td align="center" style="border: 1px solid #666666;"><?php echo $total_th; ?></td>
                            <td align="center" style="border: 1px solid #666666;"><?php echo $overall_th; ?></td>
                            <td align="center" style="border: 1px solid #666666;"><?php echo $overall_pr; ?></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td style="border: 1px solid #666666;">&nbsp;</td>
                        <td style="border: 1px solid #666666;">&nbsp;</td>
                        <td style="border: 1px solid #666666;">&nbsp;</td>
                        <td style="border: 1px solid #666666;">&nbsp;</td>
                        <td style="border: 1px solid #666666;">&nbsp;</td>
                        <td style="border: 1px solid #666666;">&nbsp;</td>
                        <td style="border: 1px solid #666666;">&nbsp;</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <table cellpadding="2.5" cellspacing="0" width="100%" style="border-collapse: collapse; border: 1px solid #555555; font-size: 9.5px; margin-bottom: 6px;">
            <thead>
                <tr>
                    <th width="34%" align="left" style="background-color: #d9d9d9; color: #000000; font-weight: bold; border: 1px solid #555555;">PERSONALITY TRAITS (A-D Grading Scale)</th>
                    <th width="66%" align="center" style="background-color: #d9d9d9; color: #000000; font-weight: bold; border: 1px solid #555555;">I-Term</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($traits_list)) { ?>
                    <?php foreach ($traits_list as $trait) { ?>
                        <tr>
                            <td align="left" style="border: 1px solid #666666;"><?php echo !empty($trait['label']) ? $trait['label'] : (!empty($trait->label) ? $trait->label : ''); ?></td>
                            <td align="center" style="border: 1px solid #666666;"><?php echo !empty($trait['grade']) ? $trait['grade'] : (!empty($trait->grade) ? $trait->grade : ''); ?></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td style="border: 1px solid #666666;">&nbsp;</td>
                        <td style="border: 1px solid #666666;">&nbsp;</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <table cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin-top: 3px;">
            <tr>
                <td width="44%" valign="top" style="padding-right: 5px;">
                    <table cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; border: 1px solid #666666; font-size: 9.5px;">
                        <tr>
                            <td valign="top" height="172" style="border: 1px solid #666666;">
                                <div style="font-weight: bold; margin-bottom: 5px;">
                                    <?php echo $this->lang->line('remarks') ?: 'Remarks'; ?> : <?php echo $exam_name; ?>
                                </div>
                                <table cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; font-size: 9.5px;">
                                    <tr>
                                        <td width="37%" valign="top" style="font-weight: bold;">
                                            <?php echo $this->lang->line('teacher_remark') ?: "Teacher's Remarks"; ?> :
                                        </td>
                                        <td width="63%" valign="top">
                                            <?php echo $remark_text; ?>
                                        </td>
                                    </tr>
                                </table>
                                <?php if (!empty($footer_note)) { ?>
                                    <div style="margin-top: 7px;"><?php echo nl2br($footer_note); ?></div>
                                <?php } ?>
                                <?php if (!empty($print_date)) { ?>
                                    <div style="margin-top: 7px;"><strong><?php echo $this->lang->line('date'); ?>:</strong> <?php echo $print_date; ?></div>
                                <?php } ?>
                            </td>
                        </tr>
                    </table>
                </td>
                <td width="56%" valign="top">
                    <table cellpadding="2.5" cellspacing="0" width="100%" style="border-collapse: collapse; border: 1px solid #666666; font-size: 9.2px;">
                        <tr>
                            <td valign="top" style="border: 1px solid #666666; padding: 2.5px;">
                                <table cellpadding="2" cellspacing="0" width="100%" style="border-collapse: collapse; border: 1px solid #666666; font-size: 9.2px; margin-bottom: 3px;">
                                    <thead>
                                        <tr>
                                            <th colspan="<?php echo max(2, count($att_rows) + 1); ?>" align="center" style="border: 1px solid #666666; font-weight: bold; font-size: 10.5px;">
                                                Attendance Record<?php echo !empty($exam_name) ? ' : ' . $exam_name : ''; ?>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th align="left" style="border: 1px solid #666666;">Month</th>
                                            <?php if (!empty($att_rows)) { ?>
                                                <?php foreach ($att_rows as $m_item) { ?>
                                                    <th align="center" style="border: 1px solid #666666;"><?php echo !empty($m_item['month']) ? $m_item['month'] : ''; ?></th>
                                                <?php } ?>
                                            <?php } else { ?>
                                                <th style="border: 1px solid #666666;">&nbsp;</th>
                                            <?php } ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td align="left" style="border: 1px solid #666666; font-weight: bold;">Working days</td>
                                            <?php if (!empty($att_rows)) { ?>
                                                <?php foreach ($att_rows as $m_item) { ?>
                                                    <td align="center" style="border: 1px solid #666666;"><?php echo isset($m_item['working_days']) && $m_item['working_days'] !== '' ? $m_item['working_days'] : ''; ?></td>
                                                <?php } ?>
                                            <?php } else { ?>
                                                <td style="border: 1px solid #666666;">&nbsp;</td>
                                            <?php } ?>
                                        </tr>
                                        <tr>
                                            <td align="left" style="border: 1px solid #666666; font-weight: bold;">Days present</td>
                                            <?php if (!empty($att_rows)) { ?>
                                                <?php foreach ($att_rows as $m_item) { ?>
                                                    <td align="center" style="border: 1px solid #666666;"><?php echo isset($m_item['days_present']) && $m_item['days_present'] !== '' ? $m_item['days_present'] : ''; ?></td>
                                                <?php } ?>
                                            <?php } else { ?>
                                                <td style="border: 1px solid #666666;">&nbsp;</td>
                                            <?php } ?>
                                        </tr>
                                        <tr>
                                            <td colspan="<?php echo max(2, count($att_rows) + 1); ?>" align="left" style="border: 1px solid #666666; font-weight: bold;">
                                                PERCENTAGE <?php echo $exam_name; ?> &nbsp;&nbsp;&nbsp; <?php echo $att_pct; ?>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table cellpadding="3.5" cellspacing="0" width="100%" style="border-collapse: collapse; border: 1px solid #666666; font-size: 9.5px;">
                                    <thead>
                                        <tr>
                                            <th width="25%" align="left" style="border: 1px solid #666666; font-weight: bold;">Signature</th>
                                            <th width="75%" align="left" style="border: 1px solid #666666; font-weight: bold;"><?php echo $exam_name; ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td style="border: 1px solid #666666;"><strong>Class Teacher</strong></td>
                                            <td style="border: 1px solid #666666;">&nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid #666666;"><strong>Rechecker</strong></td>
                                            <td style="border: 1px solid #666666;">&nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid #666666;"><strong>Incharge</strong></td>
                                            <td style="border: 1px solid #666666;">&nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td height="34" style="border: 1px solid #666666;"><strong>Principal</strong></td>
                                            <td align="left" style="border: 1px solid #666666; padding-left: 14px;">
                                                <?php if (!empty($right_sign_url)) { ?>
                                                    <img src="<?php echo $right_sign_url; ?>" height="30">
                                                <?php } elseif (!empty($left_sign_url)) { ?>
                                                    <img src="<?php echo $left_sign_url; ?>" height="30">
                                                <?php } elseif (!empty($mid_sign_url)) { ?>
                                                    <img src="<?php echo $mid_sign_url; ?>" height="30">
                                                <?php } ?>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <?php if ($to_be_print < $total_students) { ?>
        <pagebreak />
    <?php } ?>
<?php } ?>