<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Dedicated Marksheet Template: Pre-Secondary Examination Marksheet (Classes VI–VIII)
 * Exam Type: pre_secondary_marksheet
 */

$sch = (isset($sch_setting) && is_object($sch_setting)) ? $sch_setting : (object) array();

$valOrDash = function ($val) {
    $str = trim(strip_tags((string) ($val ?? '')));
    if ($str === '' || strtoupper($str) === 'NULL') {
        return '-';
    }
    return $str;
};

$safe_grades = (isset($exam_grades) && (is_array($exam_grades) || is_object($exam_grades)))
    ? $exam_grades
    : array();

/**
 * Derive grade from configured percentage ranges for pre_secondary_marksheet:
 * mark_upto = lower bound (Percent From), mark_from = upper bound (Percent Upto).
 */
$resolveGrade = function ($obtained, $max_marks, $attendence) use ($safe_grades) {
    if (strtolower(trim((string) $attendence)) === 'absent') {
        return '-';
    }
    if ($obtained === null || $obtained === '' || !is_numeric($obtained)) {
        return '-';
    }
    if ($max_marks === null || $max_marks === '' || !is_numeric($max_marks) || (float) $max_marks <= 0) {
        return '-';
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
                return ($name !== '') ? $name : '-';
            }
        }
    }
    return '-';
};

$school_name = !empty($sch->name)
    ? trim((string) $sch->name)
    : (!empty($template->school_name) ? trim((string) $template->school_name) : '-');
$affiliation_code = !empty($sch->dise_code) ? trim((string) $sch->dise_code) : '-';

$school_logo_url = '';
if (!empty($sch->image)) {
    $logo_file = FCPATH . 'uploads/school_content/logo/' . ltrim((string) $sch->image, '/');
    if (file_exists($logo_file)) {
        $school_logo_url = str_replace('\\', '/', $logo_file);
    }
}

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

$session_label    = !empty($exam->session) ? trim((string) $exam->session) : '-';
$exam_group_label = !empty($exam->exam_group_name) ? trim((string) $exam->exam_group_name) : '';
$exam_name_label  = !empty($exam->exam) ? trim((string) $exam->exam) : '';
$term_exam_label  = ($exam_group_label !== '' && $exam_name_label !== '')
    ? ($exam_group_label . ' (' . $exam_name_label . ')')
    : ($exam_group_label !== '' ? $exam_group_label : ($exam_name_label !== '' ? $exam_name_label : '-'));

$total_students = count($students_list);

foreach ($students_list as $stu_idx => $student_value) {
    $student_full_name = $this->customlib->getFullName(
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
        : ($class_name !== '' ? $class_name : ($section_name !== '' ? $section_name : '-'));

    $use_exam_roll = !empty($exam->use_exam_roll_no);
    $raw_roll      = $use_exam_roll
        ? ($student_value['exam_roll_no'] ?? ($student_value['roll_no'] ?? ''))
        : ($student_value['student_roll_no'] ?? ($student_value['roll_no'] ?? ''));
    $roll_display  = (!empty($raw_roll) && (string) $raw_roll !== '0') ? trim((string) $raw_roll) : '-';

    $subject_rows_raw = array();
    if (!$is_connected) {
        $subject_rows_raw = !empty($student_value['exam_result']) ? $student_value['exam_result'] : array();
    } else {
        $seen_result_keys = array();
        $conn_exam_ids    = array();
        if (!empty($marksheet['exam_connection_list']) && is_array($marksheet['exam_connection_list'])) {
            foreach ($marksheet['exam_connection_list'] as $conn_item) {
                if (!empty($conn_item->exam_group_class_batch_exams_id)) {
                    $conn_exam_ids[] = (int) $conn_item->exam_group_class_batch_exams_id;
                }
            }
        }
        if (empty($conn_exam_ids) && isset($exam->id)) {
            $conn_exam_ids[] = (int) $exam->id;
        }
        foreach ($conn_exam_ids as $conn_ex_id) {
            $key = 'exam_result_' . $conn_ex_id;
            if (!empty($student_value['exam_result'][$key]) && is_array($student_value['exam_result'][$key])) {
                foreach ($student_value['exam_result'][$key] as $c_row) {
                    $dedup_key = !empty($c_row->exam_group_exam_results_id)
                        ? 'res_' . (int) $c_row->exam_group_exam_results_id
                        : 'sub_' . (int) ($c_row->exam_group_class_batch_exams_id ?? $conn_ex_id) . '_' . (int) ($c_row->id ?? 0);
                    if (!isset($seen_result_keys[$dedup_key])) {
                        $seen_result_keys[$dedup_key] = true;
                        $subject_rows_raw[]           = $c_row;
                    }
                }
            }
        }
    }

    // Partition independent exam subject rows: Theory -> Practical -> Other (preserving relative order)
    $theory_rows    = array();
    $practical_rows = array();
    $other_rows     = array();
    foreach ($subject_rows_raw as $res_row) {
        $sub_type = strtolower(trim((string) ($res_row->subject_type ?? ($res_row->type ?? ''))));
        if ($sub_type === 'theory') {
            $theory_rows[] = $res_row;
        } elseif ($sub_type === 'practical') {
            $practical_rows[] = $res_row;
        } else {
            $other_rows[] = $res_row;
        }
    }
    $ordered_rows = array_merge($theory_rows, $practical_rows, $other_rows);

    // Centralized normalized data-mapping structure for this student
    $normalized_subjects  = array();
    $grand_total_max      = 0.0;
    $grand_total_obtained = 0.0;
    $has_applicable_max   = false;
    $has_any_marks        = false;
    $has_failed_subject   = false;
    $has_passed_subject   = false;
    $has_missing_passrule = false;

    foreach ($ordered_rows as $res_row) {
        $raw_name = trim((string) ($res_row->name ?? ''));
        $sub_type = strtolower(trim((string) ($res_row->subject_type ?? ($res_row->type ?? ''))));
        if ($raw_name === '') {
            $sub_label = '-';
        } elseif ($sub_type === 'theory') {
            $sub_label = $raw_name . ' (Theory)';
        } elseif ($sub_type === 'practical') {
            $sub_label = $raw_name . ' (Practical)';
        } else {
            $sub_label = $raw_name;
        }

        $max_num = (isset($res_row->max_marks) && is_numeric($res_row->max_marks) && (float) $res_row->max_marks > 0)
            ? (float) $res_row->max_marks
            : null;
        $min_num = (isset($res_row->min_marks) && is_numeric($res_row->min_marks) && (float) $res_row->min_marks > 0)
            ? (float) $res_row->min_marks
            : null;

        $max_display = ($max_num !== null) ? number_format($max_num, 2) : '-';
        $min_display = ($min_num !== null) ? number_format($min_num, 2) : '-';

        if ($max_num !== null) {
            $grand_total_max   += $max_num;
            $has_applicable_max = true;
        }

        $attendence = strtolower(trim((string) ($res_row->attendence ?? '')));
        $raw_marks  = $res_row->get_marks ?? '';

        if ($attendence === 'absent') {
            $obtained_display   = 'ABS';
            $subject_grade      = '-';
            $has_failed_subject = true;
        } elseif ($raw_marks !== '' && $raw_marks !== null && is_numeric($raw_marks)) {
            $marks_num             = (float) $raw_marks;
            $obtained_display      = number_format($marks_num, 2);
            $grand_total_obtained += $marks_num;
            $has_any_marks         = true;
            $subject_grade         = $resolveGrade($marks_num, $max_num, $attendence);

            if ($min_num === null) {
                $has_missing_passrule = true;
            } elseif ($marks_num < $min_num) {
                $has_failed_subject = true;
            } else {
                $has_passed_subject = true;
            }
        } else {
            $obtained_display     = '-';
            $subject_grade        = '-';
            $has_missing_passrule = true;
        }

        $normalized_subjects[] = array(
            'subject'   => $sub_label,
            'max_marks' => $max_display,
            'min_marks' => $min_display,
            'obtained'  => $obtained_display,
            'grade'     => $subject_grade,
        );
    }

    $grand_max_display      = $has_applicable_max ? number_format($grand_total_max, 2) : '-';
    $grand_obtained_display = $has_any_marks ? number_format($grand_total_obtained, 2) : '-';

    if ($has_applicable_max && $has_any_marks && $grand_total_max > 0) {
        $overall_pct_display = number_format(($grand_total_obtained * 100) / $grand_total_max, 2) . '%';
        $overall_grade       = $resolveGrade($grand_total_obtained, $grand_total_max, '');
    } else {
        $overall_pct_display = '-';
        $overall_grade       = '-';
    }

    if ($has_failed_subject) {
        $final_result = 'Fail';
    } elseif ($has_passed_subject && !$has_missing_passrule) {
        $final_result = 'Pass';
    } else {
        $final_result = '-';
    }

    $report_data = array(
        'school' => array(
            'name'             => $school_name,
            'affiliation_code' => $affiliation_code,
            'logo_url'         => $school_logo_url,
        ),
        'header' => array(
            'title'    => 'ACADEMIC PROGRESS REPORT',
            'subtitle' => 'MIDDLE SCHOOL MARKSHEET | CLASSES VI–VIII',
            'session'  => $session_label,
        ),
        'student' => array(
            'name'          => $valOrDash($student_full_name),
            'admission_no'  => $admission_no,
            'class_section' => $class_sec,
            'roll_no'       => $roll_display,
            'session'       => $session_label,
            'exam_term'     => $term_exam_label,
        ),
        'subjects' => $normalized_subjects,
        'summary'  => array(
            'grand_total_max'      => $grand_max_display,
            'grand_total_obtained' => $grand_obtained_display,
            'percentage'           => $overall_pct_display,
            'overall_grade'        => $overall_grade,
            'final_result'         => $final_result,
        ),
        'footer' => array(
            'teacher_remark' => $valOrDash($student_value['teacher_remark'] ?? ''),
            'signatures'     => array('Class Teacher', 'Coordinator', 'Principal', 'Parent/Guardian'),
        ),
    );

    $page_break_style = ($stu_idx + 1 < $total_students) ? ' page-break-after: always;' : '';
    ?>
    <div style="width: 100%; background-color: #ffffff; color: #1a202c; font-family: DejaVu Sans, Arial, Helvetica, sans-serif; font-size: 11px; line-height: 1.4; padding: 4px;<?php echo $page_break_style; ?>">
        <table cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 10px; border-bottom: 2px solid #1e4e8c;">
            <tr>
                <td width="15%" align="left" valign="middle" style="padding-bottom: 6px;">
                    <?php if ($report_data['school']['logo_url'] !== '') { ?>
                        <img src="<?php echo $report_data['school']['logo_url']; ?>" alt="School Logo" style="max-height: 58px; max-width: 72px;">
                    <?php } ?>
                </td>
                <td width="70%" align="center" valign="middle" style="padding-bottom: 6px;">
                    <div style="color: #1e4e8c; font-size: 18px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.4px; margin: 0 0 2px 0;"><?php echo html_escape($report_data['school']['name']); ?></div>
                    <div style="color: #111827; font-size: 12.5px; font-weight: bold; letter-spacing: 0.5px; margin: 0 0 2px 0;"><?php echo html_escape($report_data['header']['title']); ?></div>
                    <div style="color: #4a5568; font-size: 10px; font-style: italic; margin: 0 0 4px 0;"><?php echo html_escape($report_data['header']['subtitle']); ?></div>
                    <div style="color: #374151; font-size: 9.5px; margin: 0;">
                        <strong>Affiliation / School Code:</strong> <?php echo html_escape($report_data['school']['affiliation_code']); ?>
                        &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;
                        <strong>Academic Session:</strong> <?php echo html_escape($report_data['header']['session']); ?>
                    </div>
                </td>
                <td width="15%" style="padding-bottom: 6px;"></td>
            </tr>
        </table>

        <table cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 12px;">
            <tr>
                <td width="19%" style="border: 1px solid #cbd5e1; background-color: #eef3fa; color: #1a202c; font-weight: bold; font-size: 10px;">Student Name</td>
                <td width="31%" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-size: 10px;"><?php echo html_escape($report_data['student']['name']); ?></td>
                <td width="19%" style="border: 1px solid #cbd5e1; background-color: #eef3fa; color: #1a202c; font-weight: bold; font-size: 10px;">Admission No.</td>
                <td width="31%" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-size: 10px;"><?php echo html_escape($report_data['student']['admission_no']); ?></td>
            </tr>
            <tr>
                <td width="19%" style="border: 1px solid #cbd5e1; background-color: #eef3fa; color: #1a202c; font-weight: bold; font-size: 10px;">Class / Section</td>
                <td width="31%" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-size: 10px;"><?php echo html_escape($report_data['student']['class_section']); ?></td>
                <td width="19%" style="border: 1px solid #cbd5e1; background-color: #eef3fa; color: #1a202c; font-weight: bold; font-size: 10px;">Roll No.</td>
                <td width="31%" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-size: 10px;"><?php echo html_escape($report_data['student']['roll_no']); ?></td>
            </tr>
            <tr>
                <td width="19%" style="border: 1px solid #cbd5e1; background-color: #eef3fa; color: #1a202c; font-weight: bold; font-size: 10px;">Academic Session</td>
                <td width="31%" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-size: 10px;"><?php echo html_escape($report_data['student']['session']); ?></td>
                <td width="19%" style="border: 1px solid #cbd5e1; background-color: #eef3fa; color: #1a202c; font-weight: bold; font-size: 10px;">Exam / Term</td>
                <td width="31%" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-size: 10px;"><?php echo html_escape($report_data['student']['exam_term']); ?></td>
            </tr>
        </table>

        <div style="color: #1e4e8c; font-size: 11.5px; font-weight: bold; letter-spacing: 0.4px; margin: 10px 0 6px 0;">A. SUBJECT-WISE ACADEMIC RESULT</div>

        <table cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 0;">
            <thead>
                <tr>
                    <th width="40%" align="left" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Subject Name</th>
                    <th width="15%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Max Marks</th>
                    <th width="15%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Min Marks</th>
                    <th width="16%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Obtained Marks</th>
                    <th width="14%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Grade</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($report_data['subjects'])) {
                    foreach ($report_data['subjects'] as $row_idx => $sub_row) {
                        $row_bg = ($row_idx % 2 === 1) ? '#f8fafc' : '#ffffff';
                        ?>
                        <tr style="page-break-inside: avoid;">
                            <td align="left" valign="middle" style="border: 1px solid #cbd5e1; background-color: <?php echo $row_bg; ?>; color: #1a202c; font-size: 10px; word-wrap: break-word;"><?php echo html_escape($sub_row['subject']); ?></td>
                            <td align="center" valign="middle" style="border: 1px solid #cbd5e1; background-color: <?php echo $row_bg; ?>; color: #1a202c; font-size: 10px;"><?php echo html_escape($sub_row['max_marks']); ?></td>
                            <td align="center" valign="middle" style="border: 1px solid #cbd5e1; background-color: <?php echo $row_bg; ?>; color: #1a202c; font-size: 10px;"><?php echo html_escape($sub_row['min_marks']); ?></td>
                            <td align="center" valign="middle" style="border: 1px solid #cbd5e1; background-color: <?php echo $row_bg; ?>; color: <?php echo ($sub_row['obtained'] === 'ABS') ? '#b91c1c' : '#1a202c'; ?>; font-size: 10px; font-weight: bold;"><?php echo html_escape($sub_row['obtained']); ?></td>
                            <td align="center" valign="middle" style="border: 1px solid #cbd5e1; background-color: <?php echo $row_bg; ?>; color: #1e4e8c; font-size: 10px; font-weight: bold;"><?php echo html_escape($sub_row['grade']); ?></td>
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

        <table cellpadding="6" cellspacing="0" width="100%" style="border-collapse: collapse; margin-top: 8px; margin-bottom: 14px; page-break-inside: avoid;">
            <tr>
                <th width="20%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Grand Total Max</th>
                <th width="20%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Grand Total Obtained</th>
                <th width="20%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Percentage</th>
                <th width="20%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Overall Grade</th>
                <th width="20%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Final Result</th>
            </tr>
            <tr>
                <td align="center" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-weight: bold; font-size: 11px; padding: 7px 5px;"><?php echo html_escape($report_data['summary']['grand_total_max']); ?></td>
                <td align="center" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-weight: bold; font-size: 11px; padding: 7px 5px;"><?php echo html_escape($report_data['summary']['grand_total_obtained']); ?></td>
                <td align="center" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-weight: bold; font-size: 11px; padding: 7px 5px;"><?php echo html_escape($report_data['summary']['percentage']); ?></td>
                <td align="center" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1e4e8c; font-weight: bold; font-size: 11px; padding: 7px 5px;"><?php echo html_escape($report_data['summary']['overall_grade']); ?></td>
                <td align="center" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: <?php echo ($report_data['summary']['final_result'] === 'Fail') ? '#b91c1c' : '#1a202c'; ?>; font-weight: bold; font-size: 11px; padding: 7px 5px;"><?php echo html_escape($report_data['summary']['final_result']); ?></td>
            </tr>
        </table>

        <div style="margin: 10px 0 4px 0; font-size: 10.5px; color: #1a202c; page-break-inside: avoid;">
            <strong>Class Teacher&#39;s Remark:</strong>
            <span style="border-bottom: 1px solid #94a3b8; padding-bottom: 1px;"><?php echo html_escape($report_data['footer']['teacher_remark']); ?></span>
        </div>
        <div style="font-size: 9px; font-style: italic; color: #475569; margin-bottom: 16px;">
            Show a subject as failed only when its configured passing rule is not met. Promotion should follow school policy.
        </div>

        <table cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin-top: 32px; page-break-inside: avoid;">
            <tr>
                <?php foreach ($report_data['footer']['signatures'] as $sig_label) { ?>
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
