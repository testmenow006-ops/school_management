<?php
$sch = isset($sch_setting) && is_object($sch_setting) ? $sch_setting : (object) array();

$cleanOrDash = function ($val) {
    $str = trim((string) ($val ?? ''));
    if ($str === '' || strtoupper($str) === 'NULL') {
        return '-';
    }
    $clean = trim(strip_tags($str));
    return ($clean !== '') ? $clean : '-';
};

$dynamic_school_name = !empty($sch->name)
    ? trim((string) $sch->name)
    : (!empty($template->school_name) ? trim((string) $template->school_name) : '');

$sub_label_raw    = !empty($template->school_name) ? trim((string) $template->school_name) : $dynamic_school_name;
$center_title_raw = $dynamic_school_name;

$exam_type_raw = '';
if (isset($exam) && isset($exam->exam_type)) {
    $exam_type_raw = $exam->exam_type;
} elseif (isset($exam) && isset($exam->exam_group_type)) {
    $exam_type_raw = $exam->exam_group_type;
} elseif (isset($marksheet['exam']) && isset($marksheet['exam']->exam_type)) {
    $exam_type_raw = $marksheet['exam']->exam_type;
}
$exam_type_norm = strtolower(trim((string) $exam_type_raw));
$is_school_grading = (
    $exam_type_norm === 'school_grade' ||
    $exam_type_norm === 'school_based_grading' ||
    $exam_type_norm === 'school_grade_system' ||
    $exam_type_norm === 'grading' ||
    (strpos($exam_type_norm, 'school') !== false && strpos($exam_type_norm, 'grade') !== false)
);

$extractRows = function ($source) use (&$extractRows) {
    $found = array();
    if (empty($source)) {
        return $found;
    }
    if (is_object($source)) {
        $source = (array) $source;
    }
    if (!is_array($source)) {
        return $found;
    }

    $has_row_keys = isset($source['subject_name'])
        || isset($source['skill_name'])
        || isset($source['name'])
        || isset($source['get_marks'])
        || isset($source['grade'])
        || isset($source['exam_group_exam_result_id']);

    if ($has_row_keys && !isset($source['student'])) {
        return array($source);
    }

    foreach ($source as $k => $v) {
        if ($k === 'student' || $k === 'exams' || $k === 'exam_connection' || $k === 'exam_connection_list') {
            continue;
        }
        if (is_array($v) || is_object($v)) {
            $sub_rows = $extractRows($v);
            if (!empty($sub_rows)) {
                foreach ($sub_rows as $sr) {
                    $found[] = $sr;
                }
            }
        }
    }
    return $found;
};

$mapGradeOrDash = function ($row_arr) use ($is_school_grading) {
    $candidates = array(
        $row_arr['grade'] ?? '',
        $row_arr['grade_code'] ?? '',
        $row_arr['get_marks'] ?? '',
        $row_arr['marks'] ?? '',
    );

    foreach ($candidates as $cand) {
        $val = strtoupper(trim(strip_tags((string) ($cand ?? ''))));
        if (in_array($val, array('E', 'O', 'V', 'G', 'S', 'F'), true)) {
            return $val;
        }
        if ($val !== '' && $val !== '-' && strtoupper($val) !== 'NULL' && !is_numeric($val)) {
            return $val;
        }
    }

    $marks = $row_arr['get_marks'] ?? ($row_arr['marks'] ?? null);
    $max_m = $row_arr['max_marks'] ?? null;
    if (!$is_school_grading && $marks !== null && $marks !== '' && is_numeric($marks)) {
        $pct = ($max_m !== null && is_numeric($max_m) && (float) $max_m > 0)
            ? (((float) $marks / (float) $max_m) * 100)
            : (float) $marks;

        if ($pct >= 90) return 'O';
        if ($pct >= 80) return 'E';
        if ($pct >= 70) return 'V';
        if ($pct >= 55) return 'G';
        if ($pct >= 40) return 'S';
        return 'F';
    }

    return '-';
};

$student_list = array();
if (!empty($marksheet) && is_array($marksheet)) {
    if (isset($marksheet['students']) && is_array($marksheet['students'])) {
        foreach ($marksheet['students'] as $st_row) {
            $student_list[] = array(
                'student'     => $st_row,
                'exam_result' => $st_row['exam_result'] ?? ($st_row['result'] ?? $st_row),
            );
        }
    } elseif (isset($marksheet['student']) || isset($marksheet['exam_result']) || isset($marksheet['result']) || isset($marksheet['subjects'])) {
        $student_list = array($marksheet);
    } else {
        $student_list = $marksheet;
    }
}

if (empty($student_list)) {
    $student_list = array(array('student' => array(), 'exam_result' => array()));
}

$total_pages = count($student_list);
$page_idx    = 0;
?>
<?php foreach ($student_list as $item): ?>
    <?php
    $page_idx++;
    $is_last_page = ($page_idx === $total_pages);

    $st = array();
    if (isset($item['student'])) {
        $st = is_array($item['student']) ? $item['student'] : (array) $item['student'];
    } elseif (is_array($item) && !isset($item['exam_result']) && !isset($item['result'])) {
        $st = $item;
    }

    $raw_rows = array();
    if (!empty($item['exam_result'])) {
        $raw_rows = $extractRows($item['exam_result']);
    }
    if (empty($raw_rows) && !empty($item['result'])) {
        $raw_rows = $extractRows($item['result']);
    }
    if (empty($raw_rows) && !empty($item['subjects'])) {
        $raw_rows = $extractRows($item['subjects']);
    }
    if (empty($raw_rows) && !empty($marksheet) && is_array($marksheet)) {
        $raw_rows = $extractRows($marksheet);
    }

    $raw_full_name = trim(
        ($st['firstname'] ?? '') . ' ' .
        (!empty($st['middlename']) ? $st['middlename'] . ' ' : '') .
        ($st['lastname'] ?? '')
    );
    if ($raw_full_name === '' && !empty($st['student_name'])) {
        $raw_full_name = trim((string) $st['student_name']);
    }

    $cls_part = trim((string) ($st['class'] ?? ''));
    $sec_part = trim((string) ($st['section'] ?? ''));
    if ($cls_part !== '' && $sec_part !== '') {
        $raw_level_section = $cls_part . ' - ' . $sec_part;
    } elseif ($cls_part !== '') {
        $raw_level_section = $cls_part;
    } elseif ($sec_part !== '') {
        $raw_level_section = $sec_part;
    } else {
        $raw_level_section = '';
    }

    $raw_year       = $st['session'] ?? ($exam->session ?? '');
    $raw_teacher    = $st['teacher_name'] ?? '';
    $raw_exam_title = $exam->exam ?? ($template->exam_name ?? '');

    $display_rows = array();
    if (!empty($raw_rows)) {
        foreach ($raw_rows as $r) {
            $r_arr   = is_array($r) ? $r : (array) $r;
            $label   = $r_arr['subject_name'] ?? ($r_arr['skill_name'] ?? ($r_arr['name'] ?? ''));
            $comment = $r_arr['note'] ?? ($r_arr['remark'] ?? ($r_arr['comment'] ?? ''));

            $display_rows[] = array(
                'label'   => $cleanOrDash($label),
                'grade'   => $mapGradeOrDash($r_arr),
                'comment' => $cleanOrDash($comment),
            );
        }
    }

    if (empty($display_rows)) {
        $display_rows[] = array(
            'label'   => '-',
            'grade'   => '-',
            'comment' => '-',
        );
    }

    $page_break_style = !$is_last_page ? 'page-break-after: always;' : '';
    $footer_text      = !empty($template->content_footer)
        ? trim(strip_tags((string) $template->content_footer))
        : 'Grading Scale: E = Excellent, O = Outstanding, V = Very Good, G = Good, S = Satisfactory, F = Fair';
    ?>
    <div style="border: 3px solid #f59e0b; background-color: #fffdf7; padding: 18px 22px; font-family: DejaVu Sans, sans-serif; color: #1f2937; font-size: 11px; <?php echo $page_break_style; ?>">
        <table cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 14px; border-bottom: 2px solid #f59e0b;">
            <tr>
                <td width="34%" style="padding-bottom: 10px; vertical-align: top; text-align: left;">
                    <div style="font-size: 20px; font-weight: bold; color: #111827; letter-spacing: 0.5px;">CLASS REPORT</div>
                    <div style="font-size: 12px; font-weight: bold; color: #d97706; margin-top: 3px;"><?php echo htmlspecialchars($cleanOrDash($sub_label_raw), ENT_QUOTES, 'UTF-8'); ?></div>
                </td>
                <td width="32%" style="padding-bottom: 10px; vertical-align: top; text-align: center;">
                    <div style="font-size: 14px; font-weight: bold; color: #111827; text-transform: uppercase; letter-spacing: 0.5px;"><?php echo htmlspecialchars($cleanOrDash($center_title_raw), ENT_QUOTES, 'UTF-8'); ?></div>
                </td>
                <td width="34%" style="padding-bottom: 10px; text-align: right; vertical-align: top;">
                    <div style="font-size: 11px; font-weight: bold; color: #1f2937;"><?php echo htmlspecialchars($cleanOrDash($raw_exam_title), ENT_QUOTES, 'UTF-8'); ?></div>
                </td>
            </tr>
        </table>

        <table cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 14px;">
            <tr>
                <td width="52%" style="padding: 6px 10px 6px 0; font-size: 11px; vertical-align: bottom;">
                    <span style="font-weight: bold; color: #111827;">Student Name:</span>
                    <span style="border-bottom: 1px dotted #9ca3af; color: #111827; padding: 0 8px; display: inline-block;"><?php echo htmlspecialchars($cleanOrDash($raw_full_name), ENT_QUOTES, 'UTF-8'); ?></span>
                </td>
                <td width="48%" style="padding: 6px 0 6px 0; font-size: 11px; vertical-align: bottom;">
                    <span style="font-weight: bold; color: #111827;">Level And Section:</span>
                    <span style="border-bottom: 1px dotted #9ca3af; color: #111827; padding: 0 8px; display: inline-block;"><?php echo htmlspecialchars($cleanOrDash($raw_level_section), ENT_QUOTES, 'UTF-8'); ?></span>
                </td>
            </tr>
            <tr>
                <td style="padding: 6px 10px 6px 0; font-size: 11px; vertical-align: bottom;">
                    <span style="font-weight: bold; color: #111827;">School Year:</span>
                    <span style="border-bottom: 1px dotted #9ca3af; color: #111827; padding: 0 8px; display: inline-block;"><?php echo htmlspecialchars($cleanOrDash($raw_year), ENT_QUOTES, 'UTF-8'); ?></span>
                </td>
                <td style="padding: 6px 0 6px 0; font-size: 11px; vertical-align: bottom;">
                    <span style="font-weight: bold; color: #111827;">Teacher's Name:</span>
                    <span style="border-bottom: 1px dotted #9ca3af; color: #111827; padding: 0 8px; display: inline-block;"><?php echo htmlspecialchars($cleanOrDash($raw_teacher), ENT_QUOTES, 'UTF-8'); ?></span>
                </td>
            </tr>
        </table>

        <table cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 16px;">
            <thead>
                <tr>
                    <th width="36%" style="background-color: #f59e0b; color: #ffffff; font-weight: bold; text-align: left; padding: 8px 10px; font-size: 11px; border: 1px solid #d97706;">WE'RE LEARNING</th>
                    <th width="18%" style="background-color: #f59e0b; color: #ffffff; font-weight: bold; text-align: center; padding: 8px 10px; font-size: 11px; border: 1px solid #d97706;">CLASS GRADE</th>
                    <th width="46%" style="background-color: #f59e0b; color: #ffffff; font-weight: bold; text-align: left; padding: 8px 10px; font-size: 11px; border: 1px solid #d97706;">COMMENTS</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($display_rows as $idx_r => $row): ?>
                    <?php $row_bg = ($idx_r % 2 === 1) ? 'background-color: #fffbeb;' : ''; ?>
                    <tr style="<?php echo $row_bg; ?>">
                        <td style="padding: 8px 10px; border-bottom: 1px solid #fde68a; border-left: 1px solid #fef3c7; border-right: 1px solid #fef3c7; font-size: 11px; vertical-align: middle;"><?php echo htmlspecialchars($row['label'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td style="padding: 8px 10px; border-bottom: 1px solid #fde68a; border-left: 1px solid #fef3c7; border-right: 1px solid #fef3c7; font-size: 12px; font-weight: bold; color: #d97706; text-align: center; vertical-align: middle;"><?php echo htmlspecialchars($row['grade'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td style="padding: 8px 10px; border-bottom: 1px solid #fde68a; border-left: 1px solid #fef3c7; border-right: 1px solid #fef3c7; font-size: 11px; vertical-align: middle;"><?php echo htmlspecialchars($row['comment'], ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="display: inline-block; background-color: #f59e0b; color: #ffffff; font-weight: bold; font-size: 10px; padding: 4px 10px; margin-bottom: 8px;">Our Grading System</div>
        <table cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin-top: 4px;">
            <tr>
                <td width="50%" style="padding: 3px 8px 3px 0; font-size: 10px; color: #334155;"><span style="font-weight: bold; color: #d97706;">E</span> &nbsp; Excellent</td>
                <td width="50%" style="padding: 3px 0 3px 0; font-size: 10px; color: #334155;"><span style="font-weight: bold; color: #d97706;">G</span> &nbsp; Good</td>
            </tr>
            <tr>
                <td style="padding: 3px 8px 3px 0; font-size: 10px; color: #334155;"><span style="font-weight: bold; color: #d97706;">O</span> &nbsp; Outstanding</td>
                <td style="padding: 3px 0 3px 0; font-size: 10px; color: #334155;"><span style="font-weight: bold; color: #d97706;">S</span> &nbsp; Satisfactory</td>
            </tr>
            <tr>
                <td style="padding: 3px 8px 3px 0; font-size: 10px; color: #334155;"><span style="font-weight: bold; color: #d97706;">V</span> &nbsp; Very Good</td>
                <td style="padding: 3px 0 3px 0; font-size: 10px; color: #334155;"><span style="font-weight: bold; color: #d97706;">F</span> &nbsp; Fair</td>
            </tr>
        </table>

        <div style="margin-top: 14px; font-size: 10px; color: #64748b; border-top: 1px dotted #cbd5e1; padding-top: 6px;"><?php echo htmlspecialchars($cleanOrDash($footer_text), ENT_QUOTES, 'UTF-8'); ?></div>
    </div>
<?php endforeach; ?>