<?php
$sch = isset($sch_setting) && is_object($sch_setting) ? $sch_setting : (object) array();

$valOrDash = function ($val) {
    $str = trim(strip_tags((string) ($val ?? '')));
    if ($str === '' || strtoupper($str) === 'NULL') {
        return '—';
    }
    return $str;
};

$school_name = !empty($sch->name)
    ? trim((string) $sch->name)
    : (!empty($template->school_name) ? trim((string) $template->school_name) : '—');
$affiliation_code = !empty($sch->dise_code) ? trim((string) $sch->dise_code) : '—';

$school_logo_url = '';
if (!empty($sch->image)) {
    $logo_file = FCPATH . 'uploads/school_content/logo/' . ltrim((string) $sch->image, '/');
    if (file_exists($logo_file)) {
        $school_logo_url = str_replace('\\', '/', $logo_file);
    }
}

$safe_grades = (isset($exam_grades) && (is_array($exam_grades) || is_object($exam_grades))) ? $exam_grades : array();

/**
 * Derive grade from configured percentage ranges:
 * mark_upto = lower bound (Percent From), mark_from = upper bound (Percent Upto).
 */
$resolveActivityGrade = function ($obtained, $max_marks, $attendence) use ($safe_grades) {
    if (strtolower(trim((string) $attendence)) === 'absent') {
        return 'ABS';
    }
    if ($obtained === null || $obtained === '' || !is_numeric($obtained)) {
        return '—';
    }
    if ($max_marks === null || $max_marks === '' || !is_numeric($max_marks) || (float) $max_marks <= 0) {
        return '—';
    }

    $pct = ((float) $obtained * 100) / (float) $max_marks;
    foreach ($safe_grades as $g) {
        $g_from = is_object($g) ? ($g->mark_from ?? null) : ($g['mark_from'] ?? null);
        $g_upto = is_object($g) ? ($g->mark_upto ?? null) : ($g['mark_upto'] ?? null);
        $g_name = is_object($g) ? ($g->name ?? '') : ($g['name'] ?? '');
        if (is_numeric($g_from) && is_numeric($g_upto)) {
            $upper = max((float) $g_from, (float) $g_upto);
            $lower = min((float) $g_from, (float) $g_upto);
            if ($pct >= $lower && $pct <= $upper) {
                $name = trim((string) $g_name);
                return ($name !== '') ? $name : '—';
            }
        }
    }
    return '—';
};

$is_connected = (!empty($marksheet['exam_connection']) && (int) $marksheet['exam_connection'] === 1);
if (!empty($marksheet['students']) && is_array($marksheet['students'])) {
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

$session_label    = !empty($exam->session) ? trim((string) $exam->session) : '—';
$exam_group_label = !empty($exam->exam_group_name) ? trim((string) $exam->exam_group_name) : '';
$exam_name_label  = !empty($exam->exam) ? trim((string) $exam->exam) : '';
$term_exam_label  = ($exam_group_label !== '' && $exam_name_label !== '')
    ? ($exam_group_label . ' (' . $exam_name_label . ')')
    : ($exam_group_label !== '' ? $exam_group_label : ($exam_name_label !== '' ? $exam_name_label : '—'));

$exam_type_norm = strtolower(trim((string) ($exam->exam_group_type ?? ($exam->exam_type ?? ''))));
$is_class_3_5   = in_array($exam_type_norm, array('marks_grades_remarks_class_3_5', 'subject_marks_grades_remarks_class_3_5'), true);

$total_students = count($students_list);
foreach ($students_list as $stu_idx => $student_value) {
    $student_name = $this->customlib->getFullName(
        $student_value['firstname'] ?? '',
        $student_value['middlename'] ?? '',
        $student_value['lastname'] ?? '',
        $sch->middlename ?? '',
        $sch->lastname ?? ''
    );
    $admission_no = $valOrDash($student_value['admission_no'] ?? '');
    $class_name   = trim((string) ($student_value['class'] ?? ''));
    $section_name = trim((string) ($student_value['section'] ?? ''));
    $class_sec    = ($class_name !== '' && $section_name !== '')
        ? ($class_name . ' / ' . $section_name)
        : ($class_name !== '' ? $class_name : ($section_name !== '' ? $section_name : '—'));

    $use_exam_roll = !empty($exam->use_exam_roll_no);
    $raw_roll      = $use_exam_roll
        ? ($student_value['exam_roll_no'] ?? ($student_value['roll_no'] ?? ''))
        : ($student_value['student_roll_no'] ?? ($student_value['roll_no'] ?? ''));
    $roll_display  = (!empty($raw_roll) && (string) $raw_roll !== '0') ? (string) $raw_roll : '—';

    if (!$is_connected) {
        $subject_rows = !empty($student_value['exam_result']) ? $student_value['exam_result'] : array();
    } else {
        $ex_id        = isset($exam->id) ? $exam->id : 0;
        $subject_rows = !empty($student_value['exam_result']['exam_result_' . $ex_id])
            ? $student_value['exam_result']['exam_result_' . $ex_id]
            : array();
    }

    $total_max_marks      = 0.0;
    $total_obtained_marks = 0.0;
    $has_applicable_max   = false;
    $has_any_marks        = false;

    $page_break_style = ($stu_idx + 1 < $total_students) ? ' page-break-after: always;' : '';
    ?>
    <div style="width: 100%; background-color: #ffffff; color: #1a202c; font-family: DejaVu Sans, Arial, Helvetica, sans-serif; font-size: 11px; line-height: 1.4; padding: 4px;<?php echo $page_break_style; ?>">
        <table cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 10px; border-bottom: 2px solid #1e4e8c;">
            <tr>
                <td width="15%" align="left" valign="middle" style="padding-bottom: 6px;">
                    <?php if ($school_logo_url !== '') { ?>
                        <img src="<?php echo $school_logo_url; ?>" alt="School Logo" style="max-height: 58px; max-width: 72px;">
                    <?php } ?>
                </td>
                <td width="70%" align="center" valign="middle" style="padding-bottom: 6px;">
                    <div style="color: #1e4e8c; font-size: 18px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.4px; margin: 0 0 2px 0;"><?php echo html_escape($school_name); ?></div>
                    <div style="color: #111827; font-size: 12.5px; font-weight: bold; letter-spacing: 0.5px; margin: 0 0 2px 0;">ACADEMIC PROGRESS REPORT</div>
                    <?php if ($is_class_3_5) { ?>
                        <div style="color: #1e4e8c; font-size: 10.5px; font-weight: bold; margin: 0 0 2px 0;">SUBJECT-WISE MARKS, GRADES &amp; PERFORMANCE REMARKS</div>
                        <div style="color: #4a5568; font-size: 10px; font-style: italic; margin: 0 0 4px 0;">CLASSES III&ndash;V</div>
                    <?php } else { ?>
                        <div style="color: #4a5568; font-size: 10px; font-style: italic; margin: 0 0 4px 0;">ACTIVITY-BASED ASSESSMENT | CLASSES I&ndash;II</div>
                    <?php } ?>
                    <div style="color: #374151; font-size: 9.5px; margin: 0;">
                        <strong>Affiliation / School Code:</strong> <?php echo html_escape($affiliation_code); ?>
                        &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;
                        <strong>Academic Session:</strong> <?php echo html_escape($session_label); ?>
                    </div>
                </td>
                <td width="15%" style="padding-bottom: 6px;"></td>
            </tr>
        </table>

        <table cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 12px;">
            <tr>
                <td width="19%" style="border: 1px solid #cbd5e1; background-color: #eef3fa; color: #1a202c; font-weight: bold; font-size: 10px;">Student Name</td>
                <td width="31%" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-size: 10px;"><?php echo html_escape($valOrDash($student_name)); ?></td>
                <td width="19%" style="border: 1px solid #cbd5e1; background-color: #eef3fa; color: #1a202c; font-weight: bold; font-size: 10px;">Admission No.</td>
                <td width="31%" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-size: 10px;"><?php echo html_escape($admission_no); ?></td>
            </tr>
            <tr>
                <td width="19%" style="border: 1px solid #cbd5e1; background-color: #eef3fa; color: #1a202c; font-weight: bold; font-size: 10px;">Class / Section</td>
                <td width="31%" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-size: 10px;"><?php echo html_escape($class_sec); ?></td>
                <td width="19%" style="border: 1px solid #cbd5e1; background-color: #eef3fa; color: #1a202c; font-weight: bold; font-size: 10px;">Roll No.</td>
                <td width="31%" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-size: 10px;"><?php echo html_escape($roll_display); ?></td>
            </tr>
            <tr>
                <td width="19%" style="border: 1px solid #cbd5e1; background-color: #eef3fa; color: #1a202c; font-weight: bold; font-size: 10px;">Academic Session</td>
                <td width="31%" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-size: 10px;"><?php echo html_escape($session_label); ?></td>
                <td width="19%" style="border: 1px solid #cbd5e1; background-color: #eef3fa; color: #1a202c; font-weight: bold; font-size: 10px;">Term / Exam</td>
                <td width="31%" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-size: 10px;"><?php echo html_escape($term_exam_label); ?></td>
            </tr>
        </table>

        <div style="color: #1e4e8c; font-size: 12px; font-weight: bold; letter-spacing: 0.4px; text-align: center; margin: 10px 0 8px 0;">SUBJECT-WISE PERFORMANCE</div>

        <table cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 14px;">
            <thead>
                <tr>
                    <th width="25%" align="left" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Subject</th>
                    <th width="17%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Assessment / Max Marks</th>
                    <th width="16%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Marks / Level</th>
                    <th width="10%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Grade</th>
                    <th width="32%" align="left" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Teacher&#39;s Remark</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($subject_rows)) {
                    foreach ($subject_rows as $row_idx => $res_row) {
                        $row_bg     = ($row_idx % 2 === 1) ? '#f8fafc' : '#ffffff';
                        $sub_name   = trim((string) ($res_row->name ?? ''));
                        $sub_code   = trim((string) ($res_row->code ?? ''));
                        $sub_label  = ($sub_name !== '') ? ($sub_name . ($sub_code !== '' ? ' (' . $sub_code . ')' : '')) : '—';
                        $max_num    = (isset($res_row->max_marks) && is_numeric($res_row->max_marks) && (float) $res_row->max_marks > 0)
                            ? (float) $res_row->max_marks
                            : null;
                        $max_val    = ($max_num !== null) ? number_format($max_num, 2) : '—';
                        $attendence = strtolower(trim((string) ($res_row->attendence ?? '')));
                        $raw_marks  = $res_row->get_marks ?? '';

                        if ($max_num !== null) {
                            $total_max_marks   += $max_num;
                            $has_applicable_max = true;
                        }

                        if ($attendence === 'absent') {
                            $marks_display = 'ABS';
                        } elseif ($raw_marks !== '' && $raw_marks !== null && is_numeric($raw_marks)) {
                            $marks_num             = (float) $raw_marks;
                            $marks_display         = number_format($marks_num, 2);
                            $total_obtained_marks += $marks_num;
                            $has_any_marks         = true;
                        } else {
                            $marks_display = '—';
                        }
                        $grade_display  = $resolveActivityGrade($raw_marks, $max_num, $attendence);
                        $remark_display = $valOrDash($res_row->note ?? '');
                        ?>
                        <tr style="page-break-inside: avoid;">
                            <td align="left" valign="top" style="border: 1px solid #cbd5e1; background-color: <?php echo $row_bg; ?>; color: #1a202c; font-size: 10px; word-wrap: break-word;"><?php echo html_escape($sub_label); ?></td>
                            <td align="center" valign="top" style="border: 1px solid #cbd5e1; background-color: <?php echo $row_bg; ?>; color: #1a202c; font-size: 10px;"><?php echo html_escape($max_val); ?></td>
                            <td align="center" valign="top" style="border: 1px solid #cbd5e1; background-color: <?php echo $row_bg; ?>; color: #1a202c; font-size: 10px;"><?php echo html_escape($marks_display); ?></td>
                            <td align="center" valign="top" style="border: 1px solid #cbd5e1; background-color: <?php echo $row_bg; ?>; color: #1e4e8c; font-weight: bold; font-size: 10px;"><?php echo html_escape($grade_display); ?></td>
                            <td align="left" valign="top" style="border: 1px solid #cbd5e1; background-color: <?php echo $row_bg; ?>; color: #1a202c; font-size: 10px; word-wrap: break-word;"><?php echo html_escape($remark_display); ?></td>
                        </tr>
                        <?php
                    }
                } else { ?>
                    <tr>
                        <td colspan="5" align="center" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #64748b; padding: 10px; font-size: 10px;">No subject records found.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <?php
        $summary_max_display      = $has_applicable_max ? number_format($total_max_marks, 2) : '—';
        $summary_obtained_display = $has_any_marks ? number_format($total_obtained_marks, 2) : '—';
        if ($has_applicable_max && $has_any_marks && $total_max_marks > 0) {
            $overall_pct_val     = ($total_obtained_marks * 100) / $total_max_marks;
            $overall_pct_display = number_format($overall_pct_val, 2) . '%';
            $overall_grade       = $resolveActivityGrade($total_obtained_marks, $total_max_marks, '');
        } else {
            $overall_pct_display = '—';
            $overall_grade       = '—';
        }
        $total_marks_pair = ($has_applicable_max && $has_any_marks)
            ? ($summary_obtained_display . ' / ' . $summary_max_display)
            : ($has_applicable_max ? ('— / ' . $summary_max_display) : '—');
        ?>

        <div style="color: #1e4e8c; font-size: 12px; font-weight: bold; letter-spacing: 0.4px; text-align: center; margin: 12px 0 8px 0;">OVERALL PERFORMANCE SUMMARY</div>

        <table cellpadding="6" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 36px; page-break-inside: avoid;">
            <tr>
                <th width="33.33%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Overall Grade</th>
                <th width="33.33%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Overall Percentage</th>
                <th width="33.34%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Total Marks</th>
            </tr>
            <tr>
                <td align="center" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1e4e8c; font-weight: bold; font-size: 12px; padding: 8px 6px;"><?php echo html_escape($overall_grade); ?></td>
                <td align="center" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-weight: bold; font-size: 12px; padding: 8px 6px;"><?php echo html_escape($overall_pct_display); ?></td>
                <td align="center" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-weight: bold; font-size: 11px; padding: 8px 6px;"><?php echo html_escape($total_marks_pair); ?></td>
            </tr>
        </table>

        <table cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin-top: 36px; page-break-inside: avoid;">
            <tr>
                <?php foreach (array('Class Teacher', 'Coordinator', 'Principal', 'Parent/Guardian') as $sig_label) { ?>
                    <td width="25%" align="center" valign="bottom" style="padding: 0 10px;">
                        <table cellpadding="0" cellspacing="0" width="80%" align="center" style="border-collapse: collapse;">
                            <tr><td height="38" style="border-bottom: 1px solid #475569;">&nbsp;</td></tr>
                            <tr><td align="center" style="padding-top: 6px; font-size: 10px; font-weight: bold; color: #1a202c;"><?php echo html_escape($sig_label); ?></td></tr>
                        </table>
                    </td>
                <?php } ?>
            </tr>
        </table>
    </div>
    <?php
}
?>
