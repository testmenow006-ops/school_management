<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Fixed Shared Template: Consolidated Final Marksheet (Academic Progress Report)
 * Orientation: A4 Landscape
 */

$sch = (isset($sch_setting) && is_object($sch_setting)) ? $sch_setting : (object) array();

$valOrDash = function ($val) {
    $str = trim(strip_tags((string) ($val ?? '')));
    if ($str === '' || strtoupper($str) === 'NULL') {
        return '-';
    }
    return $str;
};

$school_name      = !empty($sch->name) ? trim((string) $sch->name) : '-';
$affiliation_code = !empty($sch->dise_code) ? trim((string) $sch->dise_code) : '-';

$school_logo_url = '';
if (!empty($sch->image)) {
    $logo_file = FCPATH . 'uploads/school_content/logo/' . ltrim((string) $sch->image, '/');
    if (file_exists($logo_file)) {
        $school_logo_url = str_replace('\\', '/', $logo_file);
    }
}

$student_row = isset($consolidated['student']) && is_array($consolidated['student']) ? $consolidated['student'] : array();
$exam_cols   = isset($consolidated['exams']) && is_array($consolidated['exams']) ? $consolidated['exams'] : array();
$subjects    = isset($consolidated['subjects']) && is_array($consolidated['subjects']) ? $consolidated['subjects'] : array();
$cells       = isset($consolidated['cells']) && is_array($consolidated['cells']) ? $consolidated['cells'] : array();
$summary     = isset($consolidated['summary']) && is_array($consolidated['summary']) ? $consolidated['summary'] : array();

$student_full_name = $this->customlib->getFullName(
    $student_row['firstname'] ?? '',
    $student_row['middlename'] ?? '',
    $student_row['lastname'] ?? '',
    $sch->middlename ?? '',
    $sch->lastname ?? ''
);

$admission_no = $valOrDash($student_row['admission_no'] ?? '');
$class_name   = trim((string) ($student_row['class'] ?? ''));
$section_name = trim((string) ($student_row['section'] ?? ''));
$class_sec    = ($class_name !== '' && $section_name !== '')
    ? ($class_name . ' / ' . $section_name)
    : ($class_name !== '' ? $class_name : ($section_name !== '' ? $section_name : '-'));

$raw_roll      = $student_row['student_roll_no'] ?? '';
$roll_display  = (!empty($raw_roll) && (string) $raw_roll !== '0') ? trim((string) $raw_roll) : '-';
$session_label = $valOrDash($student_row['session'] ?? '');

$exam_count    = count($exam_cols);
$subject_width = ($exam_count > 6) ? 22 : 24;
$total_col_w   = 12;
$grade_col_w   = 10;
$remaining_w   = 100 - $subject_width - $total_col_w - $grade_col_w;
$exam_col_w    = ($exam_count > 0) ? floor($remaining_w / $exam_count) : $remaining_w;
$table_font_px = ($exam_count > 6) ? '9px' : '10px';
$cell_pad      = ($exam_count > 6) ? '4px' : '5px';
?>
<div style="width: 100%; background-color: #ffffff; color: #1a202c; font-family: DejaVu Sans, Arial, Helvetica, sans-serif; font-size: 11px; line-height: 1.35; padding: 4px;">
    <table cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 10px; border-bottom: 2px solid #1e4e8c;">
        <tr>
            <td width="12%" align="left" valign="middle" style="padding-bottom: 6px;">
                <?php if ($school_logo_url !== '') { ?>
                    <img src="<?php echo $school_logo_url; ?>" alt="School Logo" style="max-height: 54px; max-width: 72px;">
                <?php } ?>
            </td>
            <td width="76%" align="center" valign="middle" style="padding-bottom: 6px;">
                <div style="color: #1e4e8c; font-size: 18px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.4px; margin: 0 0 2px 0;"><?php echo html_escape($school_name); ?></div>
                <div style="color: #111827; font-size: 12.5px; font-weight: bold; letter-spacing: 0.5px; margin: 0 0 2px 0;">ACADEMIC PROGRESS REPORT</div>
                <div style="color: #4a5568; font-size: 10px; font-style: italic; margin: 0 0 4px 0;">CONSOLIDATED FINAL MARKSHEET</div>
                <div style="color: #374151; font-size: 9.5px; margin: 0;">
                    <strong>Affiliation / School Code:</strong> <?php echo html_escape($affiliation_code); ?>
                    &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;
                    <strong>Academic Session:</strong> <?php echo html_escape($session_label); ?>
                </div>
            </td>
            <td width="12%" style="padding-bottom: 6px;"></td>
        </tr>
    </table>

    <table cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 12px;">
        <tr>
            <td width="18%" style="border: 1px solid #cbd5e1; background-color: #eef3fa; color: #1a202c; font-weight: bold; font-size: 10px;">Student Name</td>
            <td width="32%" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-size: 10px;"><?php echo html_escape($valOrDash($student_full_name)); ?></td>
            <td width="18%" style="border: 1px solid #cbd5e1; background-color: #eef3fa; color: #1a202c; font-weight: bold; font-size: 10px;">Admission No.</td>
            <td width="32%" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-size: 10px;"><?php echo html_escape($admission_no); ?></td>
        </tr>
        <tr>
            <td width="18%" style="border: 1px solid #cbd5e1; background-color: #eef3fa; color: #1a202c; font-weight: bold; font-size: 10px;">Class / Section</td>
            <td width="32%" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-size: 10px;"><?php echo html_escape($class_sec); ?></td>
            <td width="18%" style="border: 1px solid #cbd5e1; background-color: #eef3fa; color: #1a202c; font-weight: bold; font-size: 10px;">Roll No.</td>
            <td width="32%" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-size: 10px;"><?php echo html_escape($roll_display); ?></td>
        </tr>
        <tr>
            <td width="18%" style="border: 1px solid #cbd5e1; background-color: #eef3fa; color: #1a202c; font-weight: bold; font-size: 10px;">Academic Session</td>
            <td width="32%" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-size: 10px;"><?php echo html_escape($session_label); ?></td>
            <td width="18%" style="border: 1px solid #cbd5e1; background-color: #eef3fa; color: #1a202c; font-weight: bold; font-size: 10px;">Eligible Exams</td>
            <td width="32%" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-size: 10px;"><?php echo (int) $exam_count; ?></td>
        </tr>
    </table>

    <div style="color: #1e4e8c; font-size: 11.5px; font-weight: bold; letter-spacing: 0.4px; text-align: center; margin: 8px 0 6px 0;">SUBJECT-WISE CONSOLIDATED ACADEMIC RESULT</div>

    <?php if (empty($exam_cols) || empty($subjects)) { ?>
        <table cellpadding="8" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 16px;">
            <tr>
                <td align="center" style="border: 1px solid #cbd5e1; background-color: #f8fafc; color: #475569; font-size: 10.5px;">
                    No eligible active and published exam records found for this student in the selected session.
                </td>
            </tr>
        </table>
    <?php } else { ?>
        <table cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 6px;">
            <thead>
                <tr>
                    <th width="<?php echo (int) $subject_width; ?>%" align="left" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: <?php echo $table_font_px; ?>; padding: <?php echo $cell_pad; ?>;">Subject</th>
                    <?php foreach ($exam_cols as $col) { ?>
                        <th width="<?php echo (int) $exam_col_w; ?>%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: <?php echo $table_font_px; ?>; padding: <?php echo $cell_pad; ?>;"><?php echo html_escape($col['label']); ?></th>
                    <?php } ?>
                    <th width="<?php echo (int) $total_col_w; ?>%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: <?php echo $table_font_px; ?>; padding: <?php echo $cell_pad; ?>;">Total Obtained</th>
                    <th width="<?php echo (int) $grade_col_w; ?>%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: <?php echo $table_font_px; ?>; padding: <?php echo $cell_pad; ?>;">Grade</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($subjects as $row_idx => $sub) {
                    $row_bg = ($row_idx % 2 === 1) ? '#f8fafc' : '#ffffff';
                    $sub_id = (int) $sub['subject_id'];
                    $tot_v  = isset($sub['total_obtained']) ? (string) $sub['total_obtained'] : '-';
                    $grd_v  = isset($sub['grade']) ? (string) $sub['grade'] : '-';
                    $tot_abs = ($tot_v === 'ABS');
                    ?>
                    <tr style="page-break-inside: avoid;">
                        <td align="left" valign="middle" style="border: 1px solid #cbd5e1; background-color: <?php echo $row_bg; ?>; color: #1a202c; font-size: <?php echo $table_font_px; ?>; padding: <?php echo $cell_pad; ?>; word-wrap: break-word;"><?php echo html_escape($sub['subject_name']); ?></td>
                        <?php foreach ($exam_cols as $col) {
                            $ex_id    = (int) $col['exam_id'];
                            $cell_val = isset($cells[$sub_id][$ex_id]) ? $cells[$sub_id][$ex_id] : '-';
                            $is_abs   = ($cell_val === 'ABS');
                            ?>
                            <td align="center" valign="middle" style="border: 1px solid #cbd5e1; background-color: <?php echo $row_bg; ?>; color: <?php echo $is_abs ? '#b91c1c' : '#1a202c'; ?>; font-size: <?php echo $table_font_px; ?>; padding: <?php echo $cell_pad; ?>; font-weight: <?php echo $is_abs ? 'bold' : 'normal'; ?>;"><?php echo html_escape($cell_val); ?></td>
                        <?php } ?>
                        <td align="center" valign="middle" style="border: 1px solid #cbd5e1; background-color: <?php echo $row_bg; ?>; color: <?php echo $tot_abs ? '#b91c1c' : '#1a202c'; ?>; font-size: <?php echo $table_font_px; ?>; padding: <?php echo $cell_pad; ?>; font-weight: bold;"><?php echo html_escape($tot_v); ?></td>
                        <td align="center" valign="middle" style="border: 1px solid #cbd5e1; background-color: <?php echo $row_bg; ?>; color: #1e4e8c; font-size: <?php echo $table_font_px; ?>; padding: <?php echo $cell_pad; ?>; font-weight: bold;"><?php echo html_escape($grd_v); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <?php
        $overall_res_val = isset($summary['overall_result']) ? (string) $summary['overall_result'] : '-';
        $overall_res_col = ($overall_res_val === 'FAIL') ? '#b91c1c' : (($overall_res_val === 'PASS') ? '#15803d' : '#1a202c');
        ?>
        <table cellpadding="6" cellspacing="0" width="100%" style="border-collapse: collapse; margin-bottom: 14px; page-break-inside: avoid;">
            <tr>
                <th width="20%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Overall Maximum Marks</th>
                <th width="20%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Overall Obtained Marks</th>
                <th width="20%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Overall Grade</th>
                <th width="20%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Overall Percentage</th>
                <th width="20%" align="center" style="background-color: #d6e4f7; color: #0f294a; font-weight: bold; border: 1px solid #94a3b8; font-size: 10px;">Overall Result</th>
            </tr>
            <tr>
                <td align="center" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-weight: bold; font-size: 11px; padding: 7px 5px;"><?php echo html_escape($summary['overall_max'] ?? '-'); ?></td>
                <td align="center" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-weight: bold; font-size: 11px; padding: 7px 5px;"><?php echo html_escape($summary['overall_obtained'] ?? '-'); ?></td>
                <td align="center" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1e4e8c; font-weight: bold; font-size: 11px; padding: 7px 5px;"><?php echo html_escape($summary['overall_grade'] ?? '-'); ?></td>
                <td align="center" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: #1a202c; font-weight: bold; font-size: 11px; padding: 7px 5px;"><?php echo html_escape($summary['overall_percentage'] ?? '-'); ?></td>
                <td align="center" style="border: 1px solid #cbd5e1; background-color: #ffffff; color: <?php echo $overall_res_col; ?>; font-weight: bold; font-size: 11px; padding: 7px 5px;"><?php echo html_escape($overall_res_val); ?></td>
            </tr>
        </table>
    <?php } ?>

    <table cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin-top: 30px; page-break-inside: avoid;">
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
