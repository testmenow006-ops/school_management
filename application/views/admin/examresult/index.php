<style>
    #editStudentMarksModal select.form-control,
    #editStudentMarksModal select.input-sm {
        height: 34px !important;
        line-height: 20px !important;
        padding: 6px 28px 6px 10px !important;
        vertical-align: middle !important;
        box-sizing: border-box !important;
    }
</style>
<div class="content-wrapper" style="min-height: 946px;">
    <section class="content-header">
        <h1>
            <i class="fa fa-map-o"></i> <?php echo $this->lang->line('examinations'); ?> <small><?php echo $this->lang->line('student_fee1'); ?></small>
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                    <div class="box-body">
                        <form role="form" action="<?php echo site_url('admin/examresult') ?>" method="post">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="row">
                                <div class="col-sm-6 col-lg-3 col-md-4">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('exam_group'); ?></label><small class="req"> *</small>
                                        <select autofocus="" id="exam_group_id" name="exam_group_id" class="form-control select2">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($examgrouplist as $ex_group_key => $ex_group_value) {
                                            ?>
                                                <option value="<?php echo $ex_group_value->id ?>" <?php
                                                                                                    if (set_value('exam_group_id') == $ex_group_value->id) {
                                                                                                        echo "selected=selected";
                                                                                                    }
                                                                                                    ?>><?php echo $ex_group_value->name; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('exam_group_id'); ?></span>
                                    </div>
                                </div>
                                <!--./col-md-3-->
                                <input type="hidden" id="exam_id" name="exam_id" value="<?php echo htmlspecialchars((string) (set_value('exam_id') ?: ($exam_id ?? '')), ENT_QUOTES, 'UTF-8'); ?>">
                                <div class="col-sm-6 col-lg-3 col-md-4">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('session'); ?></label><small class="req"> *</small>
                                        <select id="session_id" name="session_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($sessionlist as $session) {
                                            ?>
                                                <option value="<?php echo $session['id'] ?>" <?php
                                                                                                if (set_value('session_id') == $session['id']) {
                                                                                                    echo "selected=selected";
                                                                                                }
                                                                                                ?>><?php echo $session['session'] ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('session_id'); ?></span>
                                    </div>
                                </div>
                                <!--./col-md-3-->
                                <div class="col-sm-6 col-lg-3 col-md-6">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('class'); ?></label><small class="req"> *</small>
                                        <select id="class_id" name="class_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                        <span class="text-danger"><?php echo form_error('exam_id'); ?></span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3 col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label><small class="req"> *</small>
                                        <select id="section_id" name="section_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <button type="submit" name="search" value="search_filter" class="btn btn-primary pull-right btn-sm checkbox-toggle"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <?php
                    if (isset($studentList)) {
                        $exam_group_type = strtolower(trim((string) ($exam_details->exam_group_type ?? '')));
                        $is_school_grade = (
                            $exam_group_type === 'school_grade_system' ||
                            $exam_group_type === 'school_grade' ||
                            $exam_group_type === 'grading' ||
                            (strpos($exam_group_type, 'school') !== false && strpos($exam_group_type, 'grade') !== false)
                        );
                        $safe_grades     = (isset($exam_grades) && (is_array($exam_grades) || is_object($exam_grades))) ? $exam_grades : array();
                    ?>
                        <form method="post" action="<?php echo base_url('admin/examresult/printmarksheet') ?>" id="printMarksheet">
                            <input type="hidden" name="marksheet_template" value="<?php echo htmlspecialchars((string) ($marksheet_template ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="">
                                <div class="box-header ptbnull"></div>
                                <div class="box-header ptbnull">
                                    <h3 class="box-title titlefix"><i class="fa fa-users"></i> <?php echo $this->lang->line('exam_result'); ?></h3>
                                </div>
                                <div class="box-body">
                                    <input type="hidden" name="post_exam_id" value="<?php echo htmlspecialchars((string) ($exam_id ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                                    <input type="hidden" name="post_exam_group_id" value="<?php echo htmlspecialchars((string) ($exam_group_id ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                                    <div class="tab-pane active table-responsive no-padding" id="tab_1">
                                        <div class="download_label"> <?php echo $this->lang->line('exam_result'); ?></div>
                                        <table class="table table-striped table-bordered table-hover dt_table" cellspacing="0" width="100%" data-export-title="<?php echo $this->lang->line('exam_result'); ?>">
                                            <thead>
                                                <tr>
                                                    <th><?php echo $this->lang->line('admission_no'); ?></th>
                                                    <?php if (!empty($sch_setting->roll_no)) { ?>
                                                        <th><?php echo $this->lang->line('roll_number'); ?></th>
                                                    <?php } ?>
                                                    <th><?php echo $this->lang->line('student_name'); ?></th>
                                                    <?php
                                                    if (!empty($subjectList)) {
                                                        foreach ($subjectList as $subject_key => $subject_value) {
                                                            $s_max  = (isset($subject_value->max_marks) && is_numeric($subject_value->max_marks)) ? (float) $subject_value->max_marks : 0;
                                                            $s_min  = (isset($subject_value->min_marks) && is_numeric($subject_value->min_marks)) ? (float) $subject_value->min_marks : 0;
                                                            $s_code = $subject_value->subject_code ?? '';
                                                    ?>
                                                            <th>
                                                                <?php
                                                                echo $subject_value->subject_name ?? '';
                                                                echo "<br/>";
                                                                if ($is_school_grade) {
                                                                    echo "(" . $this->lang->line('grade') . (!empty($s_code) ? " - " . $s_code : "") . ")";
                                                                } elseif ($exam_group_type == "average_passing") {
                                                                    echo "(" . $s_max . " - " . $s_code . ")";
                                                                } else {
                                                                    echo "(" . $s_min . "/" . $s_max . " - " . $s_code . ")";
                                                                }
                                                                if ($exam_group_type == "gpa") {
                                                                ?>
                                                                    <br />
                                                                    (<?php echo $this->lang->line('grade_point'); ?>) * (<?php echo $this->lang->line('credit_hours'); ?>)
                                                                <?php
                                                                }
                                                                ?>
                                                            </th>
                                                        <?php
                                                        }
                                                        if ($is_school_grade || $exam_group_type == "basic_system" || $exam_group_type == "average_passing" || $exam_group_type == "coll_grade_system" || in_array($exam_group_type, array("activity_based_class_1_2", "marks_grades_remarks_class_3_5", "subject_marks_grades_remarks_class_3_5"), true)) {
                                                        ?>
                                                            <th><?php echo $this->lang->line('grand_total'); ?></th>
                                                            <th><?php echo $this->lang->line('percent') ?> (%)</th>
                                                            <th><?php echo $this->lang->line('rank') ?></th>
                                                            <?php
                                                            if ($exam_group_type != "gpa") {
                                                            ?>
                                                                <th><?php echo $this->lang->line('result') ?></th>
                                                            <?php
                                                            }
                                                            ?>
                                                        <?php
                                                        } elseif ($exam_group_type == "gpa") {
                                                        ?>
                                                            <th><?php echo $this->lang->line('rank') ?></th>
                                                            <th><?php echo $this->lang->line('result') ?></th>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                    <th><?php echo $this->lang->line('action'); ?></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (!empty($studentList)) {
                                                    $count = 1;
                                                    foreach ($studentList as $student_key => $student_value) {
                                                        $result_status     = 1;
                                                        $no_subject_result = 0;
                                                        $student_full_name = $this->customlib->getFullName($student_value->firstname ?? '', $student_value->middlename ?? '', $student_value->lastname ?? '', $sch_setting->middlename ?? 0, $sch_setting->lastname ?? 0);
                                                        $subj_results      = $student_value->subject_results ?? array();
                                                ?>
                                                        <tr>
                                                            <td><?php echo $student_value->admission_no ?? ''; ?></td>
                                                            <?php if (!empty($sch_setting->roll_no)) { ?>
                                                                <td><?php echo (($student_value->roll_no ?? 0) != 0) ? $student_value->roll_no : "-"; ?> </td>
                                                            <?php } ?>
                                                            <td>
                                                                <a href="<?php echo base_url(); ?>student/view/<?php echo $student_value->student_id ?? ''; ?>"><?php echo $student_full_name; ?>
                                                                </a>
                                                            </td>
                                                            <?php
                                                            if (!empty($subjectList)) {
                                                                $total_marks         = 0;
                                                                $get_marks           = 0;
                                                                $total_percentage    = 0;
                                                                $total_credit_hour   = 0;
                                                                $total_quality_point = 0;
                                                                foreach ($subjectList as $subject_key => $subject_value) {
                                                                    $subject_status = 1;
                                                                    $s_max_m        = (isset($subject_value->max_marks) && is_numeric($subject_value->max_marks)) ? (float) $subject_value->max_marks : 0;
                                                                    $s_min_m        = (isset($subject_value->min_marks) && is_numeric($subject_value->min_marks)) ? (float) $subject_value->min_marks : 0;
                                                                    $total_marks    = $total_marks + $s_max_m;
                                                            ?>
                                                                    <td>
                                                                        <?php
                                                                        $result = getSubjectMarks($subj_results, $subject_value->subject_id ?? null);
                                                                        if ($result) {
                                                                            $no_subject_result = 1;
                                                                            $r_marks_raw       = $result->get_marks ?? '';
                                                                            $r_marks_num       = is_numeric($r_marks_raw) ? (float) $r_marks_raw : 0;

                                                                            if ($is_school_grade) {
                                                                                $saved_grade = strtoupper(trim((string) ($result->grade ?? '')));
                                                                                if ($saved_grade === '' && !is_numeric($r_marks_raw)) {
                                                                                    $saved_grade = strtoupper(trim((string) $r_marks_raw));
                                                                                }
                                                                                if ($saved_grade === '' && $s_max_m > 0 && is_numeric($r_marks_raw)) {
                                                                                    $percentage_grade = ($r_marks_num * 100) / $s_max_m;
                                                                                    $resolved_g       = get_ExamGrade($safe_grades, $percentage_grade);
                                                                                    if ($resolved_g !== '-') {
                                                                                        $saved_grade = $resolved_g;
                                                                                    }
                                                                                }
                                                                                echo ($saved_grade !== '') ? htmlspecialchars($saved_grade, ENT_QUOTES, 'UTF-8') : '-';
                                                                                if (($result->attendence ?? '') == "absent") { ?>
                                                                                    <p class="text">
                                                                                        <?php echo $this->lang->line($result->attendence); ?>
                                                                                    </p>
                                                                                <?php } ?>
                                                                                <p class="text"><?php echo $result->note ?? ''; ?></p>
                                                                                <?php
                                                                            } elseif ($exam_group_type == "gpa") {
                                                                                $get_marks           = $get_marks + $r_marks_num;
                                                                                $subject_credit_hour = (isset($subject_value->credit_hours) && is_numeric($subject_value->credit_hours)) ? (float) $subject_value->credit_hours : 0;
                                                                                $total_credit_hour   = $total_credit_hour + $subject_credit_hour;
                                                                                $r_max               = (isset($result->max_marks) && is_numeric($result->max_marks)) ? (float) $result->max_marks : $s_max_m;
                                                                                $percentage_grade    = ($r_max > 0) ? (($r_marks_num * 100) / $r_max) : 0;
                                                                                $point               = findGradePoints($safe_grades, $percentage_grade);
                                                                                $total_quality_point = $total_quality_point + ($point * $subject_credit_hour);
                                                                                echo $point . " X " . $subject_credit_hour . " = " . number_format($point * $subject_credit_hour, 2, '.', '');
                                                                                if (($result->attendence ?? '') == "absent") { ?>
                                                                                    <p class="text">
                                                                                        <?php echo $this->lang->line($result->attendence); ?>
                                                                                    </p>
                                                                                <?php  }  ?>
                                                                                <p class="text"><?php echo $result->note ?? ''; ?></p>
                                                                                <?php } else {
                                                                                $get_marks = $get_marks + $r_marks_num;
                                                                                if ($r_marks_num < $s_min_m) {
                                                                                    $result_status  = 0;
                                                                                    $subject_status = 0;
                                                                                }
                                                                                echo $r_marks_raw;
                                                                                if ($exam_group_type == "coll_grade_system") {
                                                                                    $percentage_grade = ($s_max_m > 0) ? (($r_marks_num * 100) / $s_max_m) : 0;
                                                                                    echo " (" . get_ExamGrade($safe_grades, $percentage_grade) . ")";
                                                                                }
                                                                                if (in_array($exam_group_type, array("activity_based_class_1_2", "marks_grades_remarks_class_3_5", "subject_marks_grades_remarks_class_3_5"), true)) {
                                                                                    if (($result->attendence ?? '') == "absent") {
                                                                                        echo " (ABS)";
                                                                                    } elseif (is_numeric($r_marks_raw) && $s_max_m > 0) {
                                                                                        $percentage_grade = ($r_marks_num * 100) / $s_max_m;
                                                                                        $calc_grade       = get_ExamGrade($safe_grades, $percentage_grade);
                                                                                        echo " (" . ($calc_grade !== '-' ? $calc_grade : '—') . ")";
                                                                                    } else {
                                                                                        echo " (—)";
                                                                                    }
                                                                                }
                                                                                if ($exam_group_type == "basic_system") {
                                                                                    echo ($subject_status == 0) ? " (F)" : "";
                                                                                }
                                                                                if (($result->attendence ?? '') == "absent") { ?>
                                                                                    <p class="text">
                                                                                        <?php echo $this->lang->line($result->attendence); ?>
                                                                                    </p>
                                                                                <?php }   ?>
                                                                                <p class="text"><?php echo $result->note ?? ''; ?></p>
                                                                        <?php }
                                                                        } else {
                                                                            echo "-";
                                                                        } ?>
                                                                    </td>
                                                                <?php }

                                                                if ($is_school_grade) {
                                                                ?>
                                                                    <td>-</td>
                                                                    <td>-</td>
                                                                    <td><?php echo $student_value->rank ?? ''; ?></td>
                                                                    <td></td>
                                                                <?php
                                                                } elseif ($exam_group_type == "basic_system" || $exam_group_type == "average_passing" || $exam_group_type == "coll_grade_system" || in_array($exam_group_type, array("activity_based_class_1_2", "marks_grades_remarks_class_3_5", "subject_marks_grades_remarks_class_3_5"), true)) {
                                                                ?>
                                                                    <td><?php echo number_format($get_marks, 2, '.', '') . "/" . number_format($total_marks, 2, '.', ''); ?></td>
                                                                    <td>
                                                                        <?php
                                                                        $total_percentage = ($total_marks > 0) ? (($get_marks * 100) / $total_marks) : 0;
                                                                        echo number_format($total_percentage, 2, '.', '');
                                                                        if ($exam_group_type == "coll_grade_system" || in_array($exam_group_type, array("activity_based_class_1_2", "marks_grades_remarks_class_3_5", "subject_marks_grades_remarks_class_3_5"), true)) {
                                                                            echo " (" . get_ExamGrade($safe_grades, $total_percentage) . ")";
                                                                        }
                                                                        ?>
                                                                    </td>
                                                                    <td><?php echo $student_value->rank ?? ''; ?></td>
                                                                    <?php
                                                                    echo "<td>";
                                                                    if ($no_subject_result) {
                                                                        if ($exam_group_type == "average_passing") {
                                                                            $pass_pct      = (isset($exam_details->passing_percentage) && is_numeric($exam_details->passing_percentage)) ? (float) $exam_details->passing_percentage : 0;
                                                                            $result_status = ($pass_pct > $total_percentage) ? 0 : 1;
                                                                        }
                                                                        if ($exam_group_type == "basic_system" || $exam_group_type == "average_passing") {
                                                                            if ($result_status) { ?>
                                                                                <label class="label label-success"><?php echo $this->lang->line('pass'); ?></label>
                                                                            <?php   } else {    ?>
                                                                                <label class="label label-danger"><?php echo $this->lang->line('fail'); ?></label>
                                                                    <?php
                                                                            }
                                                                        }
                                                                    }
                                                                    echo "</td>";
                                                                } elseif ($exam_group_type == "gpa") {
                                                                    ?>
                                                                    <td><?php echo $student_value->rank ?? ''; ?></td>
                                                                    <td><?php
                                                                        if ($total_credit_hour > 0) {
                                                                            $percentage_grade = ($total_marks > 0) ? (($get_marks * 100) / $total_marks) : 0;
                                                                            $exam_qulity_point = number_format($total_quality_point / $total_credit_hour, 2, '.', '');
                                                                            echo $exam_qulity_point . " [" . get_ExamGrade($safe_grades, $percentage_grade) . "]";
                                                                        } else {
                                                                            echo "--";
                                                                        }
                                                                        ?></td>
                                                            <?php
                                                                }
                                                            }
                                                            ?>
                                                            <td>
                                                                <button type="button"
                                                                    class="btn btn-default btn-xs edit-student-marks"
                                                                    data-toggle="tooltip"
                                                                    title="<?php echo $this->lang->line('edit'); ?>"
                                                                    data-student-id="<?php echo $student_value->student_id ?? ''; ?>"
                                                                    data-exam-id="<?php echo htmlspecialchars((string) ($exam_id ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                                                                    data-exam-group-id="<?php echo htmlspecialchars((string) ($exam_group_id ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                                                                    data-student-name="<?php echo htmlspecialchars($student_full_name, ENT_QUOTES, 'UTF-8'); ?>">
                                                                    <i class="fa fa-pencil"></i> <?php echo $this->lang->line('edit'); ?>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                <?php
                                                        $count++;
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </form>
                </div>
            <?php
                    }
            ?>
            </div>
        </div>
    </section>
</div>

<!-- Edit Student Marks Modal (Outside printMarksheet form to avoid nested forms) -->
<div class="modal fade" id="editStudentMarksModal" tabindex="-1" role="dialog" aria-labelledby="editStudentMarksModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="editStudentMarksForm" method="post">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="editStudentMarksModalLabel">
                        <?php echo $this->lang->line('edit'); ?> <?php echo $this->lang->line('marks'); ?> - <span id="modal_student_name"></span>
                    </h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="student_id" id="modal_student_id">
                    <input type="hidden" name="exam_id" id="modal_exam_id">
                    <input type="hidden" name="exam_group_id" id="modal_exam_group_id">

                    <div id="modal_marks_alert" class="alert alert-danger" style="display:none;"></div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th><?php echo $this->lang->line('subject'); ?></th>
                                    <th id="modal_col_scale"><?php echo $this->lang->line('min_marks'); ?> / <?php echo $this->lang->line('max_marks'); ?></th>
                                    <th id="modal_col_value"><?php echo $this->lang->line('marks'); ?></th>
                                    <th id="modal_col_remark" style="display:none;"><?php echo $this->lang->line('note') ?: 'Remark'; ?></th>
                                </tr>
                            </thead>
                            <tbody id="modal_subjects_tbody">
                                <tr>
                                    <td colspan="3" class="text-center">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('close'); ?></button>
                    <button type="submit" class="btn btn-primary" id="saveStudentMarksBtn"><?php echo $this->lang->line('save'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
function getSubjectMarks($subject_results, $subject_id)
{
    if (!empty($subject_results) && (is_array($subject_results) || is_object($subject_results))) {
        foreach ($subject_results as $subject_result_value) {
            if ($subject_id == ($subject_result_value->subject_id ?? null)) {
                return $subject_result_value;
            }
        }
    }
    return false;
}
function get_ExamGrade($exam_grades, $percentage)
{
    if (!empty($exam_grades) && (is_array($exam_grades) || is_object($exam_grades))) {
        $pct = is_numeric($percentage) ? (float) $percentage : 0;
        foreach ($exam_grades as $exam_grade_value) {
            $arr  = is_object($exam_grade_value) ? (array) $exam_grade_value : (array) $exam_grade_value;
            $from = (isset($arr['mark_from']) && is_numeric($arr['mark_from'])) ? (float) $arr['mark_from'] : null;
            $to   = (isset($arr['mark_upto']) && is_numeric($arr['mark_upto'])) ? (float) $arr['mark_upto'] : null;
            if ($from !== null && $to !== null) {
                if ($pct >= min($from, $to) && $pct <= max($from, $to)) {
                    return (string) ($arr['name'] ?? '-');
                }
            }
        }
    }
    return "-";
}
function findGradePoints($exam_grades, $percentage)
{
    if (!empty($exam_grades) && (is_array($exam_grades) || is_object($exam_grades))) {
        $pct = is_numeric($percentage) ? (float) $percentage : 0;
        foreach ($exam_grades as $exam_grade_value) {
            $arr  = is_object($exam_grade_value) ? (array) $exam_grade_value : (array) $exam_grade_value;
            $from = (isset($arr['mark_from']) && is_numeric($arr['mark_from'])) ? (float) $arr['mark_from'] : null;
            $to   = (isset($arr['mark_upto']) && is_numeric($arr['mark_upto'])) ? (float) $arr['mark_upto'] : null;
            if ($from !== null && $to !== null) {
                if ($pct >= min($from, $to) && $pct <= max($from, $to)) {
                    return (isset($arr['point']) && is_numeric($arr['point'])) ? (float) $arr['point'] : 0;
                }
            }
        }
    }
    return 0;
}
?>
<script type="text/javascript">
    var csrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
    var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';

    var activeExamGroupId = '<?php echo htmlspecialchars((string) (set_value('exam_group_id') ?: ($exam_group_id ?? '')), ENT_QUOTES, 'UTF-8'); ?>';
    var activeExamId      = '<?php echo htmlspecialchars((string) (set_value('exam_id') ?: ($exam_id ?? '')), ENT_QUOTES, 'UTF-8'); ?>';
    var activeSessionId   = '<?php echo htmlspecialchars((string) (set_value('session_id') ?: ''), ENT_QUOTES, 'UTF-8'); ?>';
    var activeClassId     = '<?php echo htmlspecialchars((string) (set_value('class_id') ?: ''), ENT_QUOTES, 'UTF-8'); ?>';
    var activeSectionId   = '<?php echo htmlspecialchars((string) (set_value('section_id') ?: ''), ENT_QUOTES, 'UTF-8'); ?>';

    var allClassesList = <?php echo json_encode(array_values(array_map(function ($c) {
        return array('id' => (string) $c['id'], 'class' => (string) $c['class']);
    }, $classlist))); ?>;
    var groupExamsList = [];

    function normalizeExamClassName(name) {
        return String(name || '').trim().replace(/\s+/g, ' ').toLowerCase();
    }

    function rebuildFilteredClassDropdown(preserveClassId, preserveExamId) {
        var $classSelect   = $('#class_id');
        var selectedSess   = String($('#session_id').val() || '');
        var defaultOptHtml = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
        $classSelect.html(defaultOptHtml);

        if (!groupExamsList || groupExamsList.length === 0) {
            activeClassId   = '';
            activeExamId    = '';
            activeSectionId = '';
            $('#exam_id').val('');
            $('#section_id').html(defaultOptHtml);
            return;
        }

        var classMap = {};
        $.each(allClassesList, function(_, cls) {
            var norm = normalizeExamClassName(cls.class);
            if (norm !== '' && !classMap[norm]) {
                classMap[norm] = cls;
            }
        });

        var addedClassIds  = {};
        var unmatchedExams = [];
        var matchedExamMap = {};

        $.each(groupExamsList, function(_, ex) {
            var exSess = String(ex.session_id || '');
            if (selectedSess !== '' && exSess !== selectedSess) {
                return;
            }
            var normExam = normalizeExamClassName(ex.exam);
            var matchedCls = classMap[normExam];
            if (!matchedCls) {
                unmatchedExams.push({ id: ex.id, exam: ex.exam, session_id: ex.session_id });
                return;
            }
            if (!addedClassIds[matchedCls.id]) {
                addedClassIds[matchedCls.id] = true;
                matchedExamMap[matchedCls.id] = String(ex.id);
                var $opt = $('<option>', {
                    value: matchedCls.id,
                    text: matchedCls.class
                }).attr('data-exam-id', String(ex.id));
                $classSelect.append($opt);
            }
        });

        if (unmatchedExams.length > 0 && window.console && console.warn) {
            console.warn('Unmatched exam records (exam name does not match classes.class):', unmatchedExams);
        }

        var targetClassId = String(preserveClassId || '');
        if (targetClassId !== '' && matchedExamMap[targetClassId]) {
            $classSelect.val(targetClassId);
            var resolvedExamId = matchedExamMap[targetClassId];
            $('#exam_id').val(resolvedExamId);
            activeClassId = targetClassId;
            activeExamId  = resolvedExamId;
        } else {
            $classSelect.val('');
            $('#exam_id').val('');
            activeClassId   = '';
            activeExamId    = '';
            activeSectionId = '';
            $('#section_id').html(defaultOptHtml);
        }
    }

    function initResultDataTable() {
        if ($.fn.DataTable.isDataTable('.dt_table')) {
            $('.dt_table').DataTable().destroy();
        }
        displayDataTable('dt_table',
            [{
                    targets: [0, -2, 1, -5],
                    className: 'dt-body-left dt-head-left'
                },
                {
                    targets: [-1],
                    orderable: false,
                }
            ]
        );
    }

    function syncCriteriaDropdowns() {
        if (activeExamGroupId !== '') {
            $('#exam_group_id').val(activeExamGroupId);
        }
        if (activeSessionId !== '') {
            $('#session_id').val(activeSessionId);
        }
        if ($('#exam_group_id').data('select2')) {
            $('#exam_group_id').trigger('change.select2');
        }
        if (activeExamGroupId !== '') {
            getExamByExamgroup(activeExamGroupId, activeExamId, activeClassId, activeSectionId);
        } else {
            groupExamsList = [];
            rebuildFilteredClassDropdown('', '');
        }
    }

    $(document).ready(function() {
        $.extend($.fn.dataTable.defaults, {
            searching: true,
            ordering: true,
            paging: false,
            retrieve: true,
            destroy: true,
            info: false
        });
        $('.select2').select2();
        initResultDataTable();
        syncCriteriaDropdowns();
    });

    $(document).on('change', '#exam_group_id', function() {
        var groupVal = $(this).val() || '';
        activeExamGroupId = groupVal;
        groupExamsList    = [];
        activeClassId     = '';
        activeExamId      = '';
        activeSectionId   = '';
        $('#exam_id').val('');
        $('#class_id').html('<option value=""><?php echo $this->lang->line('select'); ?></option>');
        $('#section_id').html('<option value=""><?php echo $this->lang->line('select'); ?></option>');
        if (groupVal !== '') {
            getExamByExamgroup(groupVal, '', '', '');
        }
    });

    $(document).on('change', '#session_id', function() {
        activeSessionId = String($(this).val() || '');
        var prevClassId = $('#class_id').val() || '';
        var prevSecId   = $('#section_id').val() || '';
        rebuildFilteredClassDropdown(prevClassId, $('#exam_id').val() || '');
        var newClassId  = $('#class_id').val() || '';
        if (newClassId !== '' && newClassId === prevClassId) {
            getSectionByClass(newClassId, prevSecId);
        }
    });

    $(document).on('change', '#class_id', function() {
        var classVal = $(this).val() || '';
        activeClassId = String(classVal);
        activeSectionId = '';
        $('#section_id').html('<option value=""><?php echo $this->lang->line('select'); ?></option>');

        var matchedExamId = '';
        if (classVal !== '') {
            matchedExamId = String($(this).find('option:selected').attr('data-exam-id') || '');
        }
        $('#exam_id').val(matchedExamId);
        activeExamId = matchedExamId;

        if (classVal !== '') {
            getSectionByClass(classVal, '');
        }
    });

    $(document).on('change', '#section_id', function() {
        var val = $(this).val();
        if (val) {
            activeSectionId = String(val);
        }
    });

    $(document).on('click', '.edit-student-marks', function() {
        var studentId   = $(this).data('student-id');
        var examId      = $(this).data('exam-id');
        var examGroupId = $(this).data('exam-group-id');
        var studentName = $(this).data('student-name');
        var fixedGrades = ['E', 'O', 'V', 'G', 'S', 'F'];

        if (examId) {
            activeExamId = String(examId);
        }
        if (examGroupId) {
            activeExamGroupId = String(examGroupId);
        }

        $('#modal_student_id').val(studentId);
        $('#modal_exam_id').val(examId);
        $('#modal_exam_group_id').val(examGroupId);
        $('#modal_student_name').text(studentName);
        $('#modal_marks_alert').hide().text('');
        $('#modal_col_scale').text('<?php echo $this->lang->line('min_marks'); ?> / <?php echo $this->lang->line('max_marks'); ?>');
        $('#modal_col_value').text('<?php echo $this->lang->line('marks'); ?>');
        $('#modal_col_remark').hide();
        $('#modal_subjects_tbody').html('<tr><td colspan="3" class="text-center">Loading...</td></tr>');
        $('#editStudentMarksModal').modal('show');

        var postData = {
            student_id: studentId,
            exam_id: examId,
            exam_group_id: examGroupId
        };
        postData[csrfName] = csrfHash;

        $.ajax({
            type: 'POST',
            url: '<?php echo site_url("admin/examresult/getStudentMarksForEdit"); ?>',
            data: postData,
            dataType: 'json',
            success: function(res) {
                if (res.csrfHash) {
                    csrfHash = res.csrfHash;
                }
                if (!res.status) {
                    $('#modal_marks_alert').text(res.message || 'Unable to load marks.').show();
                    return;
                }

                var isSchoolGrade = !!res.is_school_grade;
                var gradesList = (Array.isArray(res.grades) && res.grades.length > 0) ? res.grades : fixedGrades;

                if (isSchoolGrade) {
                    $('#modal_col_scale').text('<?php echo $this->lang->line('grade'); ?>');
                    $('#modal_col_value').text('<?php echo $this->lang->line('grade'); ?>');
                    $('#modal_col_remark').show();
                } else {
                    $('#modal_col_remark').hide();
                }

                var rowsHtml = '';
                $.each(res.subjects, function(index, subj) {
                    var codeHtml = subj.subject_code ? ' <small>(' + subj.subject_code + ')</small>' : '';

                    if (isSchoolGrade) {
                        var curGrade = (subj.grade || '').toString().trim().toUpperCase();
                        var optionsToRender = gradesList.slice();
                        if (curGrade && optionsToRender.map(function(x) {
                                return String(x).trim().toUpperCase();
                            }).indexOf(curGrade) === -1) {
                            optionsToRender.push(curGrade);
                        }

                        var schoolGradeLabels = {
                            'E': 'E - Excellent',
                            'O': 'O - Outstanding',
                            'V': 'V - Very Good',
                            'G': 'G - Good',
                            'S': 'S - Satisfactory',
                            'F': 'F - Fair'
                        };

                        var selectHtml = '<select class="form-control input-sm" name="marks[' + subj.exam_subject_id + '][grade]" required>';
                        selectHtml += '<option value=""><?php echo $this->lang->line('select'); ?></option>';
                        $.each(optionsToRender, function(_, gOpt) {
                            var gStr = String(gOpt).trim();
                            var gCodeUpper = gStr.toUpperCase();
                            var gLabel = schoolGradeLabels[gCodeUpper] || gStr;
                            var sel = (curGrade === gCodeUpper) ? ' selected="selected"' : '';
                            selectHtml += '<option value="' + gStr + '"' + sel + '>' + gLabel + '</option>';
                        });
                        selectHtml += '</select>';

                        var curNote = (subj.note !== null && subj.note !== undefined) ? String(subj.note) : '';
                        var escapedNote = curNote
                            .replace(/&/g, '&amp;')
                            .replace(/</g, '&lt;')
                            .replace(/>/g, '&gt;')
                            .replace(/"/g, '&quot;')
                            .replace(/'/g, '&#39;');
                        var remarkHtml = '<input type="text" class="form-control input-sm" name="marks[' + subj.exam_subject_id + '][note]" value="' + escapedNote + '" placeholder="Enter remark">';

                        rowsHtml += '<tr>' +
                            '<td><strong>' + subj.subject_name + '</strong>' + codeHtml + '</td>' +
                            '<td>' + (curGrade || '-') + '</td>' +
                            '<td>' + selectHtml + '</td>' +
                            '<td>' + remarkHtml + '</td>' +
                            '</tr>';
                    } else {
                        var val = (subj.get_marks !== null && subj.get_marks !== undefined) ? subj.get_marks : '';
                        rowsHtml += '<tr>' +
                            '<td><strong>' + subj.subject_name + '</strong>' + codeHtml + '</td>' +
                            '<td>' + subj.min_marks + ' / ' + subj.max_marks + '</td>' +
                            '<td>' +
                            '<input type="hidden" name="marks[' + subj.exam_subject_id + '][max_marks]" value="' + subj.max_marks + '">' +
                            '<input type="number" step="0.01" min="0" max="' + subj.max_marks + '" ' +
                            'class="form-control input-sm" ' +
                            'name="marks[' + subj.exam_subject_id + '][get_marks]" ' +
                            'value="' + val + '" required>' +
                            '</td>' +
                            '</tr>';
                    }
                });

                $('#modal_subjects_tbody').html(rowsHtml || '<tr><td colspan="' + (isSchoolGrade ? 4 : 3) + '" class="text-center">No subjects found.</td></tr>');
            },
            error: function() {
                $('#modal_marks_alert').text('Error loading marks from server.').show();
            }
        });
    });

    $('#editStudentMarksForm').on('submit', function(e) {
        e.preventDefault();

        var $btn = $('#saveStudentMarksBtn');
        $btn.prop('disabled', true);
        $('#modal_marks_alert').hide().text('');

        var formData = $(this).serializeArray();
        formData.push({
            name: csrfName,
            value: csrfHash
        });

        $.ajax({
            type: 'POST',
            url: '<?php echo site_url("admin/examresult/updateStudentMarks"); ?>',
            data: $.param(formData),
            dataType: 'json',
            success: function(res) {
                $btn.prop('disabled', false);
                if (res.csrfHash) {
                    csrfHash = res.csrfHash;
                }

                if (!res.status) {
                    $('#modal_marks_alert').text(res.message || 'Unable to save marks.').show();
                    return;
                }

                $('#editStudentMarksModal').modal('hide');
                reloadExamResultRealTime();
            },
            error: function() {
                $btn.prop('disabled', false);
                $('#modal_marks_alert').text('Error saving marks to server.').show();
            }
        });
    });

    function reloadExamResultRealTime() {
        var grpId  = $('#exam_group_id').val() || activeExamGroupId;
        var exId   = $('#exam_id').val() || activeExamId;
        var sesId  = $('#session_id').val() || activeSessionId;
        var clsId  = $('#class_id').val() || activeClassId;
        var secId  = $('#section_id').val() || activeSectionId;

        if (grpId) activeExamGroupId = String(grpId);
        if (exId)  activeExamId = String(exId);
        if (sesId) activeSessionId = String(sesId);
        if (clsId) activeClassId = String(clsId);
        if (secId) activeSectionId = String(secId);

        var postData = {
            exam_group_id: activeExamGroupId,
            exam_id: activeExamId,
            session_id: activeSessionId,
            class_id: activeClassId,
            section_id: activeSectionId,
            search: 'search_filter'
        };
        postData[csrfName] = csrfHash;

        $.ajax({
            type: 'POST',
            url: '<?php echo site_url("admin/examresult"); ?>',
            data: postData,
            success: function(html) {
                var $parsed = $('<div>').html(html);
                var newResultBox = $parsed.find('#printMarksheet').closest('div').parent().html();

                if (newResultBox) {
                    if ($.fn.DataTable.isDataTable('.dt_table')) {
                        $('.dt_table').DataTable().destroy();
                    }
                    $('#printMarksheet').parent().html(newResultBox);
                    initResultDataTable();
                }
                syncCriteriaDropdowns();
            }
        });
    }

    function getSectionByClass(class_id, section_id) {
        if (class_id !== "" && class_id !== null && class_id !== undefined) {
            $('#section_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {
                    'class_id': class_id
                },
                dataType: "json",
                beforeSend: function() {
                    $('#section_id').addClass('dropdownloading');
                },
                success: function(data) {
                    $.each(data, function(i, obj) {
                        var sel = "";
                        if (section_id !== "" && section_id !== null && section_id !== undefined && String(section_id) === String(obj.section_id)) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section + "</option>";
                    });
                    $('#section_id').append(div_data);
                },
                complete: function() {
                    $('#section_id').removeClass('dropdownloading');
                }
            });
        }
    }

    function getExamByExamgroup(exam_group_id, exam_id, preserveClassId, preserveSectionId) {
        if (exam_group_id !== "" && exam_group_id !== null && exam_group_id !== undefined) {
            var base_url = '<?php echo base_url() ?>';
            $.ajax({
                type: "POST",
                url: base_url + "admin/examgroup/getExamByExamgroup",
                data: {
                    'exam_group_id': exam_group_id
                },
                dataType: "json",
                beforeSend: function() {
                    $('#class_id').addClass('dropdownloading');
                },
                success: function(data) {
                    groupExamsList = $.isArray(data) ? data : [];
                    rebuildFilteredClassDropdown(preserveClassId || '', exam_id || '');
                    var resolvedClassId = String($('#class_id').val() || '');
                    if (resolvedClassId !== '') {
                        getSectionByClass(resolvedClassId, preserveSectionId || '');
                    }
                },
                complete: function() {
                    $('#class_id').removeClass('dropdownloading');
                }
            });
        }
    }
</script>
