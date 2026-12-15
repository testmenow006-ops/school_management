<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-map-o"></i> <?php echo $this->lang->line('examinations'); ?> <small><?php echo $this->lang->line('student_fee1'); ?></small></h1>
    </section>
    <section class="content">
        <div class="row">
            <?php
if ($this->rbac->hasPrivilege('marks_grade', 'can_add')) {
    $rows_to_render = !empty($submitted_rows) ? $submitted_rows : array(
        array('name' => '', 'percent_from' => '', 'percent_upto' => '', 'grade_point' => '', 'description' => ''),
    );
    ?>
                <div class="col-md-12">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"><?php echo $this->lang->line('add_marks_grade'); ?></h3>
                        </div>
                        <form id="form1" action="<?php echo site_url('admin/grade') ?>" name="employeeform" method="post" accept-charset="utf-8">
                            <div class="box-body">
                                <?php if ($this->session->flashdata('msg')) { ?>
                                    <?php echo $this->session->flashdata('msg');
                                    $this->session->unset_userdata('msg'); ?>
                                <?php } ?>
                                <?php if (isset($error_message)) {
                                    echo "<div class='alert alert-danger'>" . html_escape($error_message) . "</div>";
                                } ?>
                                <?php echo $this->customlib->getCSRF(); ?>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?php echo $this->lang->line('exam_type'); ?> <small class="req">*</small></label>
                                            <select id="exam_type" name="exam_type" class="form-control">
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <?php foreach ($examType as $examType_key => $examType_value) {
                                                    $sel = (isset($submitted_exam_type) && $submitted_exam_type === $examType_key) ? 'selected="selected"' : '';
                                                    ?>
                                                    <option value="<?php echo html_escape($examType_key); ?>" <?php echo $sel; ?>><?php echo html_escape($examType_value); ?></option>
                                                <?php } ?>
                                            </select>
                                            <span class="text-danger"><?php echo isset($form_errors['exam_type']) ? html_escape($form_errors['exam_type']) : ''; ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-8 text-right" style="padding-top: 24px;">
                                        <button type="button" id="add_grade_row" class="btn btn-primary btn-sm">
                                            <i class="fa fa-plus"></i> Add Row
                                        </button>
                                    </div>
                                </div>

                                <?php if (!empty($form_errors['rows'])) { ?>
                                    <div class="text-danger mb10"><?php echo html_escape($form_errors['rows']); ?></div>
                                <?php } ?>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped" id="bulk_grade_table">
                                        <thead>
                                            <tr>
                                                <th><?php echo $this->lang->line('grade_name'); ?> <small class="req">*</small></th>
                                                <th><?php echo $this->lang->line('percent_from'); ?> <small class="req">*</small></th>
                                                <th><?php echo $this->lang->line('percent_upto'); ?> <small class="req">*</small></th>
                                                <th><?php echo $this->lang->line('grade_point'); ?> <small class="req">*</small></th>
                                                <th><?php echo $this->lang->line('description'); ?></th>
                                                <th class="text-center" width="70"><?php echo $this->lang->line('action'); ?></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($rows_to_render as $idx => $r_val) {
                                                $r_err = isset($row_errors[$idx]) ? $row_errors[$idx] : array();
                                                ?>
                                                <tr class="bulk-grade-row">
                                                    <td>
                                                        <input type="text" name="name[]" class="form-control input-sm" value="<?php echo html_escape($r_val['name'] ?? ''); ?>" placeholder="e.g. A+" required />
                                                        <?php if (!empty($r_err['name'])) { ?>
                                                            <span class="text-danger small"><?php echo html_escape($r_err['name']); ?></span>
                                                        <?php } ?>
                                                    </td>
                                                    <td>
                                                        <input type="number" step="0.01" min="0" max="100" name="percent_from[]" class="form-control input-sm" value="<?php echo html_escape($r_val['percent_from'] ?? ''); ?>" placeholder="0 - 100" required />
                                                        <?php if (!empty($r_err['percent_from'])) { ?>
                                                            <span class="text-danger small"><?php echo html_escape($r_err['percent_from']); ?></span>
                                                        <?php } ?>
                                                    </td>
                                                    <td>
                                                        <input type="number" step="0.01" min="0" max="100" name="percent_upto[]" class="form-control input-sm" value="<?php echo html_escape($r_val['percent_upto'] ?? ''); ?>" placeholder="0 - 100" required />
                                                        <?php if (!empty($r_err['percent_upto'])) { ?>
                                                            <span class="text-danger small"><?php echo html_escape($r_err['percent_upto']); ?></span>
                                                        <?php } ?>
                                                    </td>
                                                    <td>
                                                        <input type="number" step="0.1" name="grade_point[]" class="form-control input-sm" value="<?php echo html_escape($r_val['grade_point'] ?? ''); ?>" placeholder="e.g. 4.0" required />
                                                        <?php if (!empty($r_err['grade_point'])) { ?>
                                                            <span class="text-danger small"><?php echo html_escape($r_err['grade_point']); ?></span>
                                                        <?php } ?>
                                                    </td>
                                                    <td>
                                                        <input type="text" name="description[]" class="form-control input-sm" value="<?php echo html_escape($r_val['description'] ?? ''); ?>" placeholder="Optional description" />
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button" class="btn btn-danger btn-xs remove-grade-row" title="Remove">
                                                            <i class="fa fa-times"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div><!--./box-body-->
                            <div class="box-footer">
                                <button type="submit" id="save_bulk_grades_btn" class="btn btn-info pull-right">Save All Grades</button>
                            </div>
                        </form>
                    </div>
                </div>

            <?php }?>
            <div class="col-md-12">
                <style>
                    .grade-accordion-list {
                        display: flex;
                        flex-direction: column;
                        gap: 10px;
                    }
                    .grade-accordion-item {
                        border: 1px solid #dfe3ea;
                        border-radius: 4px;
                        background-color: #fff;
                        overflow: hidden;
                    }
                    .grade-accordion-header {
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        padding: 12px 15px;
                        background-color: #f7f9fc;
                        cursor: pointer;
                        user-select: none;
                        transition: background-color 0.15s ease;
                    }
                    .grade-accordion-header:hover {
                        background-color: #eef2f8;
                    }
                    .grade-accordion-title {
                        display: flex;
                        align-items: center;
                        gap: 10px;
                        font-weight: 600;
                        font-size: 14px;
                        color: #2c3e50;
                    }
                    .grade-accordion-chevron {
                        color: #6c7a89;
                        font-size: 12px;
                        transition: transform 0.2s ease;
                        width: 14px;
                        text-align: center;
                    }
                    .grade-accordion-item.is-open .grade-accordion-chevron {
                        transform: rotate(90deg);
                    }
                    .grade-count-badge {
                        display: inline-block;
                        padding: 3px 9px;
                        font-size: 12px;
                        font-weight: 600;
                        border-radius: 12px;
                        background-color: #e4eaf5;
                        color: #2c3e50;
                        white-space: nowrap;
                    }
                    .grade-count-badge.is-empty {
                        background-color: #f0f2f5;
                        color: #8a94a6;
                        font-weight: 500;
                    }
                    .grade-accordion-body {
                        display: none;
                        border-top: 1px solid #dfe3ea;
                        background-color: #fff;
                    }
                    .grade-list-table {
                        width: 100%;
                        margin-bottom: 0;
                        table-layout: fixed;
                    }
                    .grade-list-table > thead > tr > th {
                        background-color: #fafbfd;
                        color: #4a5568;
                        font-weight: 600;
                        padding: 10px 14px;
                        vertical-align: middle;
                        border-bottom: 1px solid #e2e6ee;
                        white-space: nowrap;
                    }
                    .grade-list-table > tbody > tr > td {
                        padding: 11px 14px;
                        vertical-align: middle;
                        border-top: 1px solid #edf0f5;
                    }
                    .grade-list-table > tbody > tr:hover > td {
                        background-color: #f9fafc;
                    }
                    .grade-name-badge {
                        display: inline-block;
                        min-width: 32px;
                        padding: 4px 8px;
                        font-size: 12px;
                        font-weight: 600;
                        text-align: center;
                        border-radius: 4px;
                        background-color: #eef1f7;
                        color: #2c3e50;
                    }
                    .grade-range-text {
                        font-variant-numeric: tabular-nums;
                        white-space: nowrap;
                        color: #34495e;
                        font-weight: 500;
                    }
                    .grade-desc-cell {
                        white-space: normal;
                        word-break: break-word;
                        line-height: 1.45;
                        color: #555;
                    }
                    .grade-action-cell {
                        white-space: nowrap;
                        text-align: right;
                    }
                    .grade-action-cell .btn {
                        margin-left: 4px;
                    }
                    .grade-empty-state {
                        padding: 14px 16px;
                        color: #7f8c8d;
                        font-style: italic;
                        margin: 0;
                    }
                    @media (max-width: 767px) {
                        .grade-list-table {
                            table-layout: auto;
                            min-width: 620px;
                        }
                        .grade-accordion-header {
                            padding: 10px 12px;
                        }
                    }
                </style>
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix"><?php echo $this->lang->line('grade_list'); ?></h3>
                        <div class="box-tools pull-right">
                            <button type="button" id="expand_all_grades" class="btn btn-default btn-xs">
                                <i class="fa fa-plus-square-o"></i> Expand All
                            </button>
                            <button type="button" id="collapse_all_grades" class="btn btn-default btn-xs">
                                <i class="fa fa-minus-square-o"></i> Collapse All
                            </button>
                        </div><!-- /.box-tools -->
                    </div><!-- /.box-header -->
                    <div class="box-body">
                        <div class="download_label"><?php echo $this->lang->line('grade_list'); ?></div>
                        <div class="grade-accordion-list" id="grade_accordion_list">
                            <?php
                            if (!empty($listgrade)) {
                                foreach ($listgrade as $grade_idx => $grade) {
                                    $grade_rows = !empty($grade['exam_grade_values']) ? $grade['exam_grade_values'] : array();
                                    $row_count  = count($grade_rows);
                                    $count_label = $row_count === 1 ? '1 Grade' : $row_count . ' Grades';
                                    ?>
                                    <div class="grade-accordion-item">
                                        <div class="grade-accordion-header" role="button" tabindex="0" aria-expanded="false">
                                            <span class="grade-accordion-title">
                                                <i class="fa fa-chevron-right grade-accordion-chevron" aria-hidden="true"></i>
                                                <span><?php echo html_escape($grade['exm_type_value']); ?></span>
                                            </span>
                                            <span class="grade-count-badge <?php echo ($row_count === 0) ? 'is-empty' : ''; ?>">
                                                <?php echo $count_label; ?>
                                            </span>
                                        </div>
                                        <div class="grade-accordion-body">
                                            <?php if ($row_count > 0) { ?>
                                                <div class="table-responsive">
                                                    <table class="table table-hover grade-list-table">
                                                        <thead>
                                                            <tr>
                                                                <th style="width: 15%;"><?php echo $this->lang->line('grade_name'); ?></th>
                                                                <th style="width: 22%;"><?php echo $this->lang->line('percent_from_upto'); ?></th>
                                                                <th style="width: 13%; text-align: center;"><?php echo $this->lang->line('grade_point'); ?></th>
                                                                <th style="width: 36%;"><?php echo $this->lang->line('description'); ?></th>
                                                                <th style="width: 14%; text-align: right;"><?php echo $this->lang->line('action'); ?></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($grade_rows as $grade_value) {
                                                                $range_from = is_numeric($grade_value->mark_upto) ? number_format((float) $grade_value->mark_upto, 2) : html_escape($grade_value->mark_upto);
                                                                $range_upto = is_numeric($grade_value->mark_from) ? number_format((float) $grade_value->mark_from, 2) : html_escape($grade_value->mark_from);
                                                                $desc_text  = trim((string) ($grade_value->description ?? ''));
                                                                ?>
                                                                <tr>
                                                                    <td>
                                                                        <span class="grade-name-badge"><?php echo html_escape($grade_value->name); ?></span>
                                                                    </td>
                                                                    <td class="grade-range-text">
                                                                        <?php echo $range_from . ' &ndash; ' . $range_upto; ?>
                                                                    </td>
                                                                    <td style="text-align: center; font-weight: 500;">
                                                                        <?php echo html_escape($grade_value->point); ?>
                                                                    </td>
                                                                    <td class="grade-desc-cell">
                                                                        <?php echo ($desc_text !== '') ? html_escape($desc_text) : '<span class="text-muted">-</span>'; ?>
                                                                    </td>
                                                                    <td class="grade-action-cell">
                                                                        <?php if ($this->rbac->hasPrivilege('marks_grade', 'can_edit')) { ?>
                                                                            <a href="<?php echo base_url(); ?>admin/grade/edit/<?php echo $grade_value->id; ?>" class="btn btn-primary btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                                                                <i class="fa fa-pencil"></i>
                                                                            </a>
                                                                        <?php } ?>
                                                                        <?php if ($this->rbac->hasPrivilege('marks_grade', 'can_delete')) { ?>
                                                                            <a href="<?php echo base_url(); ?>admin/grade/delete/<?php echo $grade_value->id; ?>" class="btn btn-primary btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('delete_confirm') ?>');">
                                                                                <i class="fa fa-remove"></i>
                                                                            </a>
                                                                        <?php } ?>
                                                                    </td>
                                                                </tr>
                                                            <?php } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            <?php } else { ?>
                                                <p class="grade-empty-state">No grades added for this Exam Type.</p>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <?php
                                }
                            }
                            ?>
                        </div>
                    </div><!-- /.box-body -->
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    $(document).ready(function () {
        $('.detail_popover').popover({
            placement: 'right',
            trigger: 'hover',
            container: 'body',
            html: true,
            content: function () {
                return $(this).closest('td').find('.fee_detail_popover').html();
            }
        });

        var rowTemplate = '' +
            '<tr class="bulk-grade-row">' +
            '<td><input type="text" name="name[]" class="form-control input-sm" placeholder="e.g. A+" required /></td>' +
            '<td><input type="number" step="0.01" min="0" max="100" name="percent_from[]" class="form-control input-sm" placeholder="0 - 100" required /></td>' +
            '<td><input type="number" step="0.01" min="0" max="100" name="percent_upto[]" class="form-control input-sm" placeholder="0 - 100" required /></td>' +
            '<td><input type="number" step="0.1" name="grade_point[]" class="form-control input-sm" placeholder="e.g. 4.0" required /></td>' +
            '<td><input type="text" name="description[]" class="form-control input-sm" placeholder="Optional description" /></td>' +
            '<td class="text-center"><button type="button" class="btn btn-danger btn-xs remove-grade-row" title="Remove"><i class="fa fa-times"></i></button></td>' +
            '</tr>';

        $('#add_grade_row').on('click', function () {
            $('#bulk_grade_table tbody').append(rowTemplate);
        });

        $(document).on('click', '.remove-grade-row', function () {
            if ($('#bulk_grade_table tbody tr.bulk-grade-row').length > 1) {
                $(this).closest('tr').remove();
            } else {
                $(this).closest('tr').find('input').val('');
                $(this).closest('tr').find('span.text-danger').remove();
            }
        });

        $('#form1').on('submit', function () {
            var $btn = $('#save_bulk_grades_btn');
            if ($btn.prop('disabled')) {
                return false;
            }
            $btn.prop('disabled', true).text('Saving...');
        });

        $(document).on('click', '.grade-accordion-header', function () {
            var $item = $(this).closest('.grade-accordion-item');
            var $body = $item.children('.grade-accordion-body');
            var isOpen = $item.hasClass('is-open');

            $item.toggleClass('is-open', !isOpen);
            $(this).attr('aria-expanded', !isOpen ? 'true' : 'false');
            $body.stop(true, true).slideToggle(180);
        });

        $(document).on('keydown', '.grade-accordion-header', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                $(this).trigger('click');
            }
        });

        $('#expand_all_grades').on('click', function () {
            $('#grade_accordion_list .grade-accordion-item').each(function () {
                $(this).addClass('is-open');
                $(this).children('.grade-accordion-header').attr('aria-expanded', 'true');
                $(this).children('.grade-accordion-body').stop(true, true).slideDown(180);
            });
        });

        $('#collapse_all_grades').on('click', function () {
            $('#grade_accordion_list .grade-accordion-item').each(function () {
                $(this).removeClass('is-open');
                $(this).children('.grade-accordion-header').attr('aria-expanded', 'false');
                $(this).children('.grade-accordion-body').stop(true, true).slideUp(180);
            });
        });
    });
</script>