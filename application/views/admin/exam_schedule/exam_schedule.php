<div class="content-wrapper" style="min-height: 946px;">
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                    <div class="box-body">
                        <form role="form" action="<?php echo site_url('admin/exam_schedule') ?>" method="post">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="row">
                                <div class="col-md-9">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('exam_group'); ?></label><small class="req"> *</small>
                                                <select autofocus="" id="exam_group_id" name="exam_group_id" class="form-control">
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php
                                                    foreach ($examgrouplist as $ex_group_key => $ex_group_value) {
                                                    ?>
                                                        <option value="<?php echo $ex_group_value->id ?>" data-class-id="<?php echo (int) ($ex_group_value->class_id ?? 0); ?>" data-class-name="<?php echo html_escape((string) $ex_group_value->name); ?>" <?php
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
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label><?php echo !empty($this->lang->line('class')) ? $this->lang->line('class') : 'Class'; ?></label><small class="req"> *</small>
                                                <select id="class_id" class="form-control" disabled="disabled">
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php foreach ($classlist as $class) { ?>
                                                        <option value="<?php echo (int) $class['id']; ?>"><?php echo html_escape($class['class']); ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('exam'); ?></label><small class="req"> *</small>
                                                <select id="exam_id" name="exam_id" class="form-control">
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('exam_id'); ?><?php echo !empty($schedule_selection_error) ? html_escape($schedule_selection_error) : ''; ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group text-right" style="margin-top: 25px;">
                                        <button type="submit" name="search" value="search_filter" class="btn btn-primary btn-sm checkbox-toggle"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="box-body">
                        <h4 class="box-title box-title"><?php echo $this->lang->line('exam_schedule'); ?></h4>
                        <div class="box-header ptbnull">
                        </div>
                        <div class="table-responsive mailbox-messages">
                            <div class="download_label"><?php echo $this->lang->line('exam_schedule'); ?></div>
                            <table class="table table-hover table-striped table-bordered example" id="subjects_table" data-export-title="<?php echo $this->lang->line('exam_schedule'); ?>">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('subject') ?></th>
                                        <th><?php echo $this->lang->line('date_from'); ?></th>
                                        <th><?php echo $this->lang->line('start_time'); ?></th>
                                        <th><?php echo $this->lang->line('duration') ?></th>
                                        <th><?php echo $this->lang->line('room_no'); ?></th>
                                        <th><?php echo $this->lang->line('marks_max'); ?></th>
                                        <th><?php echo $this->lang->line('marks_min'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($exam_subjects)) {
                                        foreach ($exam_subjects as $exam_subject_key => $exam_subject_value) {
                                    ?>
                                            <tr>
                                                <td><?php echo $exam_subject_value->subject_name; ?> <?php if ($exam_subject_value->subject_code) {
                                                                                                            echo '(' . $exam_subject_value->subject_code . ')';
                                                                                                        } ?></td>
                                                <td><?php echo date($this->customlib->getSchoolDateFormat(), strtotime($exam_subject_value->date_from)); ?></td>
                                                <td><?php echo $exam_subject_value->time_from; ?></td>
                                                <td><?php echo $exam_subject_value->duration; ?></td>
                                                <td><?php echo $exam_subject_value->room_no; ?></td>
                                                <td><?php echo $exam_subject_value->max_marks; ?></td>
                                                <td><?php echo $exam_subject_value->min_marks; ?></td>
                                            </tr>
                                    <?php
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        $('.select2').select2();
    });
    $(document).ready(function() {
        $.extend($.fn.dataTable.defaults, {
            searching: true,
            ordering: true,
            paging: false,
            retrieve: true,
            destroy: true,
            info: false
        });
    });
    var selectedExamGroupId = <?php echo json_encode((string) set_value('exam_group_id')); ?>;
    var selectedExamId = <?php echo json_encode((string) set_value('exam_id')); ?>;
    var baseUrl = '<?php echo base_url(); ?>';

    function selectClassForExamGroup() {
        var $groupOption = $('#exam_group_id option:selected');
        var classId = String($groupOption.data('class-id') || '');
        var className = $.trim(String($groupOption.data('class-name') || '')).toLowerCase();
        var $classSelect = $('#class_id');

        if (!classId && className) {
            $classSelect.find('option').each(function() {
                if ($.trim($(this).text()).toLowerCase() === className) {
                    classId = String($(this).val());
                    return false;
                }
            });
        }
        $classSelect.val(classId).prop('disabled', true);
    }

    function getExamByExamgroup(groupId, selectedExam) {
        var $examSelect = $('#exam_id');
        $examSelect.empty().append(new Option('<?php echo $this->lang->line('select'); ?>', ''));
        if (!groupId) {
            selectClassForExamGroup();
            return;
        }

        selectClassForExamGroup();
        $.ajax({
            type: 'POST',
            url: baseUrl + 'admin/examgroup/getExamByExamgroup',
            data: {'exam_group_id': groupId, 'include_all': '1'},
            dataType: 'json',
            beforeSend: function() {
                $examSelect.addClass('dropdownloading');
            },
            success: function(exams) {
                $.each(exams, function(_, exam) {
                    var option = new Option(exam.exam, exam.id, false, String(selectedExam) === String(exam.id));
                    $examSelect.append(option);
                });
                $examSelect.trigger('change');
            },
            complete: function() {
                $examSelect.removeClass('dropdownloading');
            }
        });
    }

    $(document).on('change', '#exam_group_id', function() {
        selectedExamId = '';
        getExamByExamgroup($(this).val(), selectedExamId);
    });

    $(document).ready(function() {
        if (selectedExamGroupId) {
            $('#exam_group_id').val(selectedExamGroupId);
            getExamByExamgroup(selectedExamGroupId, selectedExamId);
        } else {
            selectClassForExamGroup();
        }
    });
</script>