<?php
$exam_type_raw = '';
if (isset($examgroupDetail) && isset($examgroupDetail->exam_group_type)) {
    $exam_type_raw = $examgroupDetail->exam_group_type;
} elseif (isset($exam_detail) && isset($exam_detail->exam_group_type)) {
    $exam_type_raw = $exam_detail->exam_group_type;
} elseif (isset($exam_group_type)) {
    $exam_type_raw = $exam_group_type;
}

$exam_type_norm = strtolower(trim((string) $exam_type_raw));
$is_school_grading = (
    $exam_type_norm === 'school_grade' ||
    $exam_type_norm === 'school_based_grading' ||
    $exam_type_norm === 'grading' ||
    (strpos($exam_type_norm, 'school') !== false && strpos($exam_type_norm, 'grade') !== false)
);
?>
<div class="row pb10">
    <div class="col-lg-2 col-md-3 col-sm-12">
        <p class="examinfo"><span><?php echo $this->lang->line('exam'); ?></span><?php echo $examgroupDetail->exam; ?></p>
    </div>
    <div class="col-lg-10 col-md-9 col-sm-12">
        <p class="examinfo"><span><?php echo $this->lang->line('exam_group'); ?></span><?php echo $examgroupDetail->exam_group_name; ?></p>
    </div>
</div>
<div class="divider2"></div>
<div class="row">
    <div class="col-md-12 pt5">
        <button type="button" name="add" class="btn btn-primary btn-sm add pull-right" autocomplete="off"><span class="fa fa-plus"></span> <?php echo $this->lang->line('add_exam_subject'); ?></button>
    </div>
</div>
<form action="<?php echo site_url('admin/examgroup/addexamsubject') ?>" method="POST" class="ssaddSubject ptt10 autoscroll" data-is-school-grading="<?php echo $is_school_grading ? '1' : '0'; ?>">
    <input type="hidden" name="exam_group_class_batch_exam_id" value="<?php echo $exam_id; ?>">
    <input type="hidden" name="is_school_grading" value="<?php echo $is_school_grading ? '1' : '0'; ?>">
    <div class="">
        <table class="table table-bordered" id="item_table">
            <thead>
                <tr>
                    <th class=""><?php echo $this->lang->line('subject'); ?><small class="req"> *</small></th>
                    <th class=""><?php echo $this->lang->line('date'); ?><small class="req"> *</small></th>
                    <th class=""><?php echo $this->lang->line('start_time'); ?><small class="req"> *</small></th>
                    <th class=""><?php echo $this->lang->line('duration') ?><small class="req"> *</small></th>
                    <th class=""><?php echo $this->lang->line('credit_hours'); ?><small class="req"> *</small></th>
                    <th class=""><?php echo $this->lang->line('room_no'); ?><small class="req"> *</small></th>
                    <?php if (!$is_school_grading) { ?>
                        <th class="tddm150"><?php echo $this->lang->line('marks_max'); ?><small class="req"> *</small></th>
                        <th class="tddm150"><?php echo $this->lang->line('marks_min'); ?><small class="req"> *</small></th>
                    <?php } ?>
                    <?php
                    if ($examgroupDetail->exam_group_type == "coll_grade_system") {
                        ?>
                        <th class="text-center"><?php echo $this->lang->line('action'); ?></th>
                        <?php
                    }
                    ?>
                </tr>
            </thead>
            <?php
            if (!empty($exam_subjects)) {
                $count = 1;
                foreach ($exam_subjects as $exam_subject_key => $exam_subject_value) {
                    ?>
                    <tr>
                        <td width="160">
                            <select class="form-control item_unit tddm200" name="subject_<?php echo $count; ?>">
                                <option value=""><?php echo $this->lang->line('select') ?></option>
                                <?php
                                if (!empty($batch_subjects)) {
                                    foreach ($batch_subjects as $subject_key => $subject_value) {
                                        ?>
                                        <option value="<?php echo $subject_value['id'] ?>" <?php echo set_select('subject_' . $count, $subject_value['id'], ($exam_subject_value->subject_id == $subject_value['id']) ? true : false); ?>>
                                            <?php
                                            $sub_code = ($subject_value['code'] != "") ? " (" . $subject_value['code'] . ")" : "";
                                            echo $subject_value['name'] . $sub_code;
                                            ?>
                                        </option>
                                        <?php
                                    }
                                }
                                ?>
                            </select>
                        </td>
                        <td>
                            <div class="input-group datepicker_init">
                                <input class="form-control tddm200" name="date_from_<?php echo $count; ?>" type="text" value="<?php echo $this->customlib->dateformat($exam_subject_value->date_from); ?>">
                                <span class="input-group-addon" id="basic-addon2">
                                    <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                        </td>
                        <td>
                            <div class="input-group datepicker_init_time">
                                <input type="text" name="time_from<?php echo $count; ?>" class="form-control tddm200" value="<?php echo $exam_subject_value->time_from; ?>">
                                <span class="input-group-addon" id="basic-addon2">
                                    <i class="fa fa-clock-o"></i>
                                </span>
                            </div>
                        </td>
                        <td>
                            <input type="text" name="duration<?php echo $count; ?>" class="form-control duration tddm200" value="<?php echo $exam_subject_value->duration; ?>" autocomplete="off">
                        </td>
                        <td>
                            <input class="form-control credit_hours tddm150" name="credit_hours<?php echo $count; ?>" type="text" value="<?php echo $exam_subject_value->credit_hours; ?>" />
                        </td>
                        <td>
                            <input class="form-control room_no" name="room_no_<?php echo $count; ?>" type="text" value="<?php echo $exam_subject_value->room_no ?>" />
                        </td>
                        <?php if (!$is_school_grading) { ?>
                            <td>
                                <input class="form-control max_marks tddm150" name="max_marks_<?php echo $count; ?>" type="number" value="<?php echo $exam_subject_value->max_marks; ?>" />
                            </td>
                            <td>
                                <input name="rows[]" type="hidden" value="<?php echo $count; ?>">
                                <input name="prev_row[<?php echo $count; ?>]" type="hidden" value="<?php echo $exam_subject_value->id; ?>">
                                <input class="form-control min_marks tddm150" name="min_marks_<?php echo $count; ?>" type="number" value="<?php echo $exam_subject_value->min_marks; ?>" />
                            </td>
                        <?php } else { ?>
                            <input name="rows[]" type="hidden" value="<?php echo $count; ?>">
                            <input name="prev_row[<?php echo $count; ?>]" type="hidden" value="<?php echo $exam_subject_value->id; ?>">
                            <input class="max_marks" name="max_marks_<?php echo $count; ?>" type="hidden" value="0" />
                            <input class="min_marks" name="min_marks_<?php echo $count; ?>" type="hidden" value="0" />
                        <?php } ?>
                        <td class="text-center" style="vertical-align: middle; cursor: pointer;">
                            <span class="btn btn-primary remove fa fa-times"></span>
                        </td>
                    </tr>
                    <?php
                    $count++;
                }
            } elseif (!empty($auto_subjects)) {
                $count = 1;
                foreach ($auto_subjects as $auto_subject) {
                    ?>
                    <tr>
                        <td width="160">
                            <select class="form-control item_unit tddm200" name="subject_<?php echo $count; ?>">
                                <option value=""><?php echo $this->lang->line('select') ?></option>
                                <?php
                                if (!empty($batch_subjects)) {
                                    foreach ($batch_subjects as $subject_key => $subject_value) {
                                        ?>
                                        <option value="<?php echo $subject_value['id'] ?>" <?php echo ($auto_subject['id'] == $subject_value['id']) ? 'selected="selected"' : ''; ?>>
                                            <?php
                                            $sub_code = ($subject_value['code'] != "") ? " (" . $subject_value['code'] . ")" : "";
                                            echo $subject_value['name'] . $sub_code;
                                            ?>
                                        </option>
                                        <?php
                                    }
                                }
                                ?>
                            </select>
                        </td>
                        <td>
                            <div class="input-group datepicker_init">
                                <input class="form-control tddm200" name="date_from_<?php echo $count; ?>" type="text" value="">
                                <span class="input-group-addon" id="basic-addon2">
                                    <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                        </td>
                        <td>
                            <div class="input-group datepicker_init_time">
                                <input type="text" name="time_from<?php echo $count; ?>" class="form-control tddm200" value="">
                                <span class="input-group-addon" id="basic-addon2">
                                    <i class="fa fa-clock-o"></i>
                                </span>
                            </div>
                        </td>
                        <td>
                            <input type="text" name="duration<?php echo $count; ?>" class="form-control duration tddm200" value="0" autocomplete="off">
                        </td>
                        <td>
                            <input class="form-control credit_hours tddm150" name="credit_hours<?php echo $count; ?>" type="number" value="0" />
                        </td>
                        <td>
                            <input class="form-control room_no" name="room_no_<?php echo $count; ?>" type="text" value="" />
                        </td>
                        <?php if (!$is_school_grading) { ?>
                            <td>
                                <input class="form-control max_marks tddm150" name="max_marks_<?php echo $count; ?>" type="number" value="" />
                            </td>
                            <td>
                                <input name="rows[]" type="hidden" value="<?php echo $count; ?>">
                                <input name="prev_row[<?php echo $count; ?>]" type="hidden" value="0">
                                <input class="form-control min_marks tddm150" name="min_marks_<?php echo $count; ?>" type="number" value="" />
                            </td>
                        <?php } else { ?>
                            <input name="rows[]" type="hidden" value="<?php echo $count; ?>">
                            <input name="prev_row[<?php echo $count; ?>]" type="hidden" value="0">
                            <input class="max_marks" name="max_marks_<?php echo $count; ?>" type="hidden" value="0" />
                            <input class="min_marks" name="min_marks_<?php echo $count; ?>" type="hidden" value="0" />
                        <?php } ?>
                        <td class="text-center" style="vertical-align: middle; cursor: pointer;">
                            <span class="btn btn-primary remove fa fa-times"></span>
                        </td>
                    </tr>
                    <?php
                    $count++;
                }
            }
            ?>
        </table>
    </div>
    <div class="modal-footer">
        <div class="row">
            <?php
            if ($this->rbac->hasPrivilege('exam_subject', 'can_edit')) {
                ?>
                <button type="submit" class="btn btn-primary pull-right" id="load" data-loading-text="<i class='fa fa-spinner fa-spin '></i> <?php echo $this->lang->line('saving'); ?>"><?php echo $this->lang->line('save'); ?></button>
                <?php
            }
            ?>
        </div>
    </div>
</form>