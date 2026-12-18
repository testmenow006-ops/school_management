<style type="text/css">
    @media (min-width: 768px) {
        .examlist-search-btn-group {
            margin-top: 25px;
        }
    }
    #examListSearchForm .select2-container--default .select2-selection--single .select2-selection__rendered:after {
        top: 50%;
        transform: translateY(-50%);
    }
</style>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>

<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Search Criteria Box -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                    <div class="box-body">
                        <form role="form" action="<?php echo site_url('admin/examgroup/examlist'); ?>" method="post" id="examListSearchForm">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="row">
                                <div class="col-xs-12 col-sm-7 col-md-5">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('exam_group'); ?></label><small class="req"> *</small>
                                        <select id="filter_exam_group_id" name="exam_group_id" class="form-control select2">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            if (!empty($examgrouplist)) {
                                                foreach ($examgrouplist as $grp) {
                                                    $grp_id   = is_object($grp) ? ($grp->id ?? '') : ($grp['id'] ?? '');
                                                    $grp_name = is_object($grp) ? ($grp->name ?? '') : ($grp['name'] ?? '');
                                                    $grp_type = is_object($grp) ? ($grp->exam_type ?? '') : ($grp['exam_type'] ?? '');
                                                    $is_sel   = ((string) ($selected_exam_group_id ?? '') === (string) $grp_id && (string) $grp_id !== '') ? 'selected="selected"' : '';
                                            ?>
                                                    <option value="<?php echo htmlspecialchars((string) $grp_id, ENT_QUOTES, 'UTF-8'); ?>"
                                                        data-exam-type="<?php echo htmlspecialchars((string) $grp_type, ENT_QUOTES, 'UTF-8'); ?>"
                                                        <?php echo $is_sel; ?>>
                                                        <?php echo htmlspecialchars((string) $grp_name, ENT_QUOTES, 'UTF-8'); ?>
                                                    </option>
                                            <?php
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <input type="hidden" id="filter_exam_type" name="exam_type" value="<?php echo htmlspecialchars((string) ($selected_exam_type ?? ''), ENT_QUOTES, 'UTF-8'); ?>">

                                <div class="col-xs-12 col-sm-5 col-md-3">
                                    <div class="form-group examlist-search-btn-group">
                                        <button type="submit" name="search" value="search_filter" class="btn btn-primary btn-sm">
                                            <i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <?php if (!empty($is_post_search) && !empty($examgroup)) {
                    $grp_type_key = $examgroup->exam_type ?? '';
                ?>
                    <!-- general form elements (Full Add Exam Module As-Is) -->
                    <div class="box box-primary">
                        <div class="box-header ptbnull">
                            <h3 class="box-title titlefix"> <?php echo $this->lang->line('exam_list'); ?></h3>
                            <div class="impbtntitle">
                                <?php
                                if ($this->rbac->hasPrivilege('exam', 'can_add')) {
                                ?>
                                    <a tabindex="-1" class="btn btn-primary" href="#" id="examModalButton"> <?php echo $this->lang->line('new_exam'); ?></a>
                                <?php
                                }
                                if ($this->rbac->hasPrivilege('link_exam', 'can_view')) {
                                ?>
                                    <a tabindex="-1" class="btn btn-primary" data-toggle="modal" data-target="#examconnectModal" href="#" id="examconnectModalButton" data-examGroup_id="<?php echo $examgroup->id; ?>"> <?php echo $this->lang->line('link_exams'); ?></a>
                                <?php
                                }
                                ?>
                            </div>
                        </div><!-- /.box-header -->
                        <div class="box-body">
                            <input type="hidden" name="current_session" id="current_session" value="<?php echo $current_session; ?>">
                            <div class="row pb10">
                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <p class="examinfo"><span> <?php echo $this->lang->line('exam_group'); ?></span> <?php echo $examgroup->name; ?></p>
                                </div><!--./col-lg-4-->
                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <p class="examinfo"><span> <?php echo $this->lang->line('exam_type'); ?></span> <?php echo $examType[$grp_type_key] ?? $grp_type_key; ?></p>
                                </div><!--./col-lg-4-->
                                <div class="col-lg-8 col-md-6 col-sm-4 col-xs-12">
                                    <p class="examinfo"><span> <?php echo $this->lang->line('description'); ?> </span> <?php echo $examgroup->description; ?></p>
                                </div><!--./col-lg-4-->
                            </div><!--./row-->
                            <div class="divider2"></div>
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="hidden" id="examgroup_id" name="examgroup_id" value="<?php echo $examgroup->id; ?>">
                                </div>
                            </div>
                            <div class="table-responsive mailbox-messages" id="exam_tbl">
                                <div class="download_label"><?php echo $this->lang->line('exam_list'); ?></div>
                                <table class="table table-hover table-striped table-bordered loading1" id="exam_table">
                                    <thead>
                                        <tr class="white-space-nowrap">
                                            <th><?php echo $this->lang->line('name'); ?></th>
                                            <th><?php echo $this->lang->line('session') ?></th>
                                            <th><?php echo $this->lang->line('subjects_included'); ?></th>
                                            <th class="text text-center"><?php echo $this->lang->line('publish_exam'); ?></th>
                                            <th class="text text-center"><?php echo $this->lang->line('publish_result'); ?></th>
                                            <th class=""><?php echo $this->lang->line('description') ?></th>
                                            <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table><!-- /.table -->
                            </div><!-- /.mail-box-messages -->
                        </div><!-- /.box-body -->
                    </div>
                <?php } elseif (!empty($is_post_search)) { ?>
                    <div class="alert alert-info">
                        <?php echo $this->lang->line('no_record_found'); ?>
                    </div>
                <?php } ?>
            </div><!--/.col (left) -->
        </div>
    </section><!-- /.content -->
</div><!-- /.content-wrapper -->

<?php if (!empty($is_post_search) && !empty($examgroup)) { ?>
    <div class="modal fade" id="examModal">
        <div class="col-lg-12">
            <div class="modal-dialog modal-lg">
                <form id="formadd" action="<?php echo site_url('admin/examgroup/ajaxaddexam'); ?>">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title"><?php echo $this->lang->line('exam'); ?></h4>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="exam_id" value="0">
                            <input type="hidden" name="exam_type" value="<?php echo $examgroup->exam_type; ?>">
                            <div class="row">
                                <div class="form-group col-xs-12 col-sm-3 col-md-3 col-lg-3">
                                    <label for="exam_class_id"><?php echo $this->lang->line('class'); ?><small class="req"> *</small></label>
                                    <select id="exam_class_id" name="class_id" class="form-control">
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <?php
                                        if (!empty($classlist)) {
                                            foreach ($classlist as $class) {
                                        ?>
                                                <option value="<?php echo $class['id']; ?>"><?php echo $class['class']; ?></option>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </select>
                                    <span class="text text-danger" id="class_id_error"></span>
                                </div>
                                <div class="form-group col-xs-12 col-sm-3 col-md-3 col-lg-3">
                                    <label for="exam"><?php echo $this->lang->line('exam'); ?><small class="req"> *</small></label>
                                    <input type="text" id="exam" name="exam" class="form-control" autocomplete="off">
                                    <span class="text text-danger" id="exam_error"></span>
                                </div>
                                <div class="form-group col-xs-12 col-sm-3 col-md-3 col-lg-3">
                                    <label for="exam_section_ids"><?php echo $this->lang->line('section'); ?><small class="req"> *</small></label>
                                    <select id="exam_section_ids" name="section_ids[]" class="form-control select2" multiple="multiple" style="width: 100%;">
                                    </select>
                                    <span class="text text-danger" id="section_ids_error"></span>
                                </div>
                                <div class="form-group col-xs-12 col-sm-3 col-md-3 col-lg-3">
                                    <label for="session_id"><?php echo $this->lang->line('session') ?><small class="req"> *</small></label>
                                    <select id="session_id" name="session_id" class="form-control">
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <?php
                                        foreach ($sessionlist as $session) {
                                        ?>
                                            <option value="<?php echo $session['id']; ?>" <?php echo set_select('session_id', 'session_id', (($current_session == $session['id']) ? true : false)); ?>><?php echo $session['session']; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                    <span class="text text-danger" id="session_id_error"></span>
                                </div>
                                <?php
                                if ($examgroup->exam_type == "average_passing") {
                                ?>
                                    <div class="clearfix"></div>
                                    <div class="form-group col-xs-12 col-sm-9 col-md-9 col-lg-9">
                                        <label for="passing_percentage"><?php echo $this->lang->line('exam_passing_percentage'); ?><small class="req"> *</small></label>
                                        <input type="text" class="form-control" id="passing_percentage" name="passing_percentage" autocomplete="off">
                                        <span class="text text-danger" id="passing_percentage_error"></span>
                                    </div>
                                <?php
                                }
                                ?>
                                <div class="clearfix"></div>
                                <?php if ($this->rbac->hasPrivilege('exam_publish', 'can_view')) { ?>

                                    <div class="col-sm-2 col-md-2 col-lg-2">
                                        <div class="form-group">
                                            <div class="checkbox-inline">
                                                <label>
                                                    <input type="checkbox" value="1" name="is_active"> <?php echo $this->lang->line('publish'); ?>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                <?php } ?>

                                <div class="col-sm-2 col-md-2 col-lg-2">
                                    <div class="form-group">
                                        <div class="checkbox-inline">
                                            <label>
                                                <input type="checkbox" value="1" name="is_publish" autocomplete="off"> <?php echo $this->lang->line('publish_result'); ?>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-8 col-md-8 col-lg-8">
                                    <div class="form-group">
                                        <label class="radio-inline"><input type="radio" value="1" name="use_exam_roll_no" checked="checked"><?php echo $this->lang->line('admit_card_roll_no') ?> </label>
                                        <label class="radio-inline"><input type="radio" value="0" name="use_exam_roll_no"><?php echo $this->lang->line('profile_roll_no') ?> </label>
                                    </div>
                                </div>

                                <div class="col-sm-12 col-lg-12 col-md-12">
                                    <div class="">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('marksheet_template'); ?></label><small class="req"> *</small>
                                        <select id="marksheet" name="marksheet" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($marksheetlist as $marksheet) {
                                            ?>
                                                <option value="<?php echo $marksheet->id ?>" <?php
                                                                                                if (set_value('marksheet') == $marksheet->id) {
                                                                                                    echo "selected=selected";
                                                                                                }
                                                                                                ?>><?php echo $marksheet->template; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                        <span class="text text-danger" id="marksheet_error"></span>
                                    </div>
                                </div>

                                <div class="clearfix"></div>
                                <div class="form-group col-xs-12 col-sm-12 col-md-12 col-lg-12 mt10">
                                    <label for="description"><?php echo $this->lang->line('description') ?></label>
                                    <textarea class="form-control" name="description" id="description"></textarea>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary" id="load" data-loading-text="<i class='fa fa-spinner fa-spin '></i> <?php echo $this->lang->line('saving'); ?>"><?php echo $this->lang->line('save') ?></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="addSubject" class="modal fade" role="dialog">
        <div class="modal-dialog modal-xl">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"><?php echo $this->lang->line('add_exam_subject'); ?></h4>
                </div>
                <div class="modal-body subject-body">
                </div>
            </div>
        </div>
    </div>

    <div id="examconnectModal" class="modal fade" role="dialog">
        <div class="col-lg-12">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                        <h4 class="modal-title" id="myModalLabel"> <?php echo $this->lang->line('link_exam'); ?></h4>
                    </div>
                    <div class="modal-body examconnectModalBody">

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="delmodal modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title" id="myModalLabel"><?php echo $this->lang->line('confirmation'); ?></h4>
                </div>
                <div class="modal-body">
                    <p><?php echo $this->lang->line('are_you_sure_want_to_delete') ?> <b class="invoice_no"></b> <?php echo $this->lang->line('record_this_action_is_irreversible'); ?></p>
                    <p><?php echo $this->lang->line('do_you_want_to_proceed') ?></p>
                    <p class="debug-url"></p>
                    <input type="hidden" name="del_itemid" class="del_itemid" value="">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                    <a class="btn btn-danger btn-ok"><?php echo $this->lang->line('delete'); ?></a>
                </div>
            </div>
        </div>
    </div>

    <div id="subjectmarkModal" class="modal fade modalmark" role="dialog">
        <div class="modal-dialog modal-xl">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"> <?php echo $this->lang->line('exam_subject'); ?></h4>
                </div>
                <div class="modal-body">

                </div>
            </div>
        </div>
    </div>

    <div id="teacherRemarkModal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-xl">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"><?php echo $this->lang->line('teacher_remark'); ?></h4>
                </div>
                <div class="modal-body">
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->

    <div id="subjectModal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title subjectmodal_header"></h4>
                </div>
                <div class="modal-body">
                    <form role="form" id="searchStudentForm" action="<?php echo site_url('admin/examgroup/subjectstudent') ?>" method="post" class="mb10">
                        <input type="hidden" name="subject_id" value="0" class="subject_id">
                        <input type="hidden" name="teachersubject_id" value="0" class="teachersubject_id">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('class'); ?><small class="req"> *</small></label>
                                    <select autofocus="" id="class_id" name="class_id" class="form-control">
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <?php
                                        foreach ($classlist as $class) {
                                        ?>
                                            <option value="<?php echo $class['id'] ?>" <?php
                                                                                        if (set_value('class_id') == $class['id']) {
                                                                                            echo "selected=selected";
                                                                                        }
                                                                                        ?>><?php echo $class['class'] ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                </div><!--./form-group-->
                            </div>

                            <div class="col-sm-4">
                                <div class="form-group">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?><small class="req"> *</small></label>
                                        <select id="section_id" name="section_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
                                </div><!--./form-group-->
                            </div>

                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('session'); ?><small class="req"> *</small></label>
                                    <select id="session_id" name="session_id" class="form-control">
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <?php
                                        foreach ($sessionlist as $session) {
                                        ?>
                                            <option value="<?php echo $session['id'] ?>" <?php echo set_select('session_id', 'session_id', (($current_session == $session['id']) ? true : false)); ?>><?php echo $session['session'] ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div><!--./form-group-->
                            </div>

                            <div class="col-sm-12">
                                <div class="form-group">
                                    <button type="submit" name="search" value="search_filter" class="btn btn-primary pull-right btn-sm checkbox-toggle"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <div class="examheight100 relative">
                        <div id="examfade"></div>
                        <div id="exammodal">
                            <img id="loader" src="<?php echo base_url() ?>/backend/images/loading_blue.gif" />
                        </div>
                        <div class="marksEntryForm">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="allotStudentModal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-xl">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"> <?php echo $this->lang->line('exam_students'); ?></h4>
                </div>
                <div class="modal-body">
                    <form role="form" id="allotStudentForm" action="<?php echo site_url('admin/examgroup/examstudent') ?>" method="post">
                        <input type="hidden" name="exam_id" value="0" class="exam_group_class_batch_exam_id">
                        <div class="row">
                            <div class="col-sm-12 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('class'); ?></label><small class="req"> *</small>
                                    <select id="allot_class_id" name="class_id" class="form-control">
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <?php
                                        foreach ($classlist as $class) {
                                        ?>
                                            <option value="<?php echo $class['id'] ?>" <?php
                                                                                        if (set_value('class_id') == $class['id']) {
                                                                                            echo "selected=selected";
                                                                                        }
                                                                                        ?>><?php echo $class['class'] ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('section'); ?></label><small class="req"> *</small>
                                    <select id="allot_section_id" name="section_id" class="form-control select2">
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <button type="submit" name="search" value="search_filter" class="btn btn-primary pull-right btn-sm checkbox-toggle"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                            </div>
                        </div>
                    </form><br>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="scroll-area-fullheight">
                                <div class="studentAllotForm">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="studentRankModal" class="modal fade modalmark" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-xl">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" autocomplete="off">×</button>
                    <h4 class="modal-title"><?php echo $this->lang->line('student_exam_rank'); ?> : <b class="exam_title"></b></h4>
                </div>

                <div class="modal-body minheight260">

                    <div class="modal_loader_div" style="display: none;"></div>

                    <div class="modal-body-inner">

                    </div>

                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        $(document).ready(function() {
            all_records();
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {

            $('#studentRankModal').modal({
                backdrop: 'static',
                keyboard: false,
                show: false
            });

            $('.delmodal').modal({
                backdrop: 'static',
                keyboard: false,
                show: false
            })
            $('#confirm-delete').on('show.bs.modal', function(e) {
                var data = $(e.relatedTarget).data();
                $('.del_itemid', this).val("").val(data.id);
                $('.invoice_no', this).html(data.exam);
            });

            $('#confirm-delete').on('click', '.btn-ok', function(e) {
                var $modalDiv = $(e.delegateTarget);
                var id = $('.del_itemid').val();

                $.ajax({
                    type: "post",
                    url: '<?php echo site_url("admin/examgroup/deleteExam") ?>',
                    dataType: 'JSON',
                    data: {
                        'id': id
                    },
                    beforeSend: function() {
                        $modalDiv.addClass('modalloading');
                    },
                    success: function(data) {
                        if (data.status == 1) {
                            successMsg(data.message);
                            all_records();

                        } else {
                            errorMsg(data.message);
                        }
                    },
                    complete: function() {
                        $('.delmodal').modal('hide');
                        $modalDiv.removeClass('modalloading');

                    }
                });
            });
        });
    </script>

    <script type="text/javascript">
        var batch_subjects = "";
        var x = 1;
        var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy', 'M' => 'MM']) ?>';

        var date_format_time = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'DD', 'm' => 'MM', 'Y' => 'YYYY', 'M' => 'MMM']) ?>';
        var defaultExamClassId = <?php echo (int) ($examgroup->class_id ?? 0); ?>;
        var examGroupType = '<?php echo strtolower(trim((string) ($examgroup->exam_type ?? ''))); ?>';
        var isSchoolGradingExamGroup = (
            examGroupType === 'school_grade' ||
            examGroupType === 'school_based_grading' ||
            examGroupType === 'grading' ||
            (examGroupType.indexOf('school') !== -1 && examGroupType.indexOf('grade') !== -1)
        );

        $(document).ready(function() {
            $('#examconnectModal,#subjectmarkModal,#allotStudentModal,#teacherRemarkModal').modal({
                backdrop: 'static',
                keyboard: false,
                show: false
            });

            $('.date').datepicker({
                format: date_format,
                autoclose: true
            });

            $('.datetime').datetimepicker();
            $('#examModalButton').click(function() {
                reset_exm_form();
                loadAvailableClassesForExam(defaultExamClassId || '', []);
                $('#examModal').modal({
                    backdrop: 'static',
                    keyboard: false
                });
            });

            if ($.fn.select2) {
                $('#exam_section_ids').select2({
                    dropdownParent: $('#examModal'),
                    placeholder: '<?php echo $this->lang->line('select'); ?>',
                    allowClear: true,
                    width: '100%'
                });
            }

            function loadExamSectionsByClass(class_id, selected_section_ids) {
                var $sectionSelect = $('#exam_section_ids');
                $sectionSelect.empty().val(null).trigger('change');
                if (!class_id) {
                    return;
                }
                $.ajax({
                    type: "GET",
                    url: base_url + "sections/getByClass",
                    data: {'class_id': class_id},
                    dataType: "json",
                    beforeSend: function() {
                        $sectionSelect.addClass('dropdownloading');
                    },
                    success: function(data) {
                        if ($.isArray(data) && data.length > 0) {
                            var selectedMap = {};
                            if ($.isArray(selected_section_ids)) {
                                $.each(selected_section_ids, function(_, sid) {
                                    selectedMap[String(sid)] = true;
                                });
                            }
                            $.each(data, function(i, obj) {
                                var secId = String(obj.section_id);
                                var option = new Option(obj.section, secId, false, !!selectedMap[secId]);
                                $sectionSelect.append(option);
                            });
                            $sectionSelect.trigger('change');
                        }
                    },
                    error: function() {
                        $sectionSelect.empty().val(null).trigger('change');
                    },
                    complete: function() {
                        $sectionSelect.removeClass('dropdownloading');
                    }
                });
            }

            function loadAvailableClassesForExam(selected_class_id, selected_section_ids) {
                var $classSelect = $('#exam_class_id');
                var exam_group_id = $('#examgroup_id').val();
                var session_id = $('#formadd select[name=session_id]').val();
                var exam_id = parseInt($("#formadd input[name=exam_id]").val(), 10) || 0;

                $classSelect.html('<option value=""><?php echo $this->lang->line('select'); ?></option>');
                $('#exam_section_ids').empty().val(null).trigger('change');

                if (!exam_group_id || !session_id) {
                    return;
                }

                $.ajax({
                    type: "POST",
                    url: base_url + "admin/examgroup/getAvailableClasses",
                    data: {
                        'exam_group_id': exam_group_id,
                        'session_id': session_id,
                        'exam_id': exam_id
                    },
                    dataType: "json",
                    beforeSend: function() {
                        $classSelect.addClass('dropdownloading');
                    },
                    success: function(res) {
                        var list = (res && $.isArray(res.classes)) ? res.classes : [];
                        if (list.length === 0) {
                            $classSelect.append('<option value="" disabled="disabled">No classes available</option>');
                        } else {
                            var selectedFound = false;
                            $.each(list, function(i, cls) {
                                var cid = String(cls.id);
                                var isSel = (selected_class_id && String(selected_class_id) === cid);
                                if (isSel) {
                                    selectedFound = true;
                                }
                                $classSelect.append($('<option></option>').val(cid).text(cls.class).prop('selected', isSel));
                            });
                            if (selectedFound) {
                                loadExamSectionsByClass(selected_class_id, selected_section_ids || []);
                            }
                        }
                    },
                    error: function() {
                        $classSelect.html('<option value=""><?php echo $this->lang->line('select'); ?></option>');
                    },
                    complete: function() {
                        $classSelect.removeClass('dropdownloading');
                    }
                });
            }

            $('#exam_class_id').on('change', function() {
                $('#class_id_error').html('');
                var class_id = $(this).val();
                loadExamSectionsByClass(class_id, []);
            });
            $('#formadd input[name=exam]').on('input', function() {
                $('#exam_error').html('');
            });
            $('#formadd select[name=session_id]').on('change', function() {
                $('#class_id_error').html('');
                $('#session_id_error').html('');
                var currentClassId = $('#exam_class_id').val();
                loadAvailableClassesForExam(currentClassId, []);
            });
            $('#examgroup_id').on('change', function() {
                $('#class_id_error').html('');
                loadAvailableClassesForExam('', []);
            });

            $('#examModal').on('hidden.bs.modal', function() {
                reset_exm_form();
                $("span[id$='_error']").html("");
            });

            function reset_exm_form() {
                var current_session = $('#current_session').val();
                $('#formadd')[0].reset();
                $('#exam_class_id').val('');
                $('#exam_section_ids').empty().val(null).trigger('change');
                $("#formadd input[name=exam]").val('');
                $("#formadd input[name=exam_id]").val(0);
                $('#session_id').val(current_session);
                $("#formadd select[name=marksheet]").val("").trigger("change");
            }

            $(document).on('click', '.editexamModalButton', function(e) {

                reset_exm_form();
                var exam_id = $(this).data('exam_id');
                $.ajax({
                    type: "POST",
                    url: base_url + "admin/examgroup/getExamByID",
                    data: {
                        'exam_id': exam_id
                    },
                    dataType: "json",
                    beforeSend: function() {
                        $('#formadd')[0].reset();
                    },
                    success: function(data) {
                        $("#formadd select[name=session_id]").val(data.exam.session_id);
                        $("#formadd input[name=exam]").val(data.exam.exam);
                        $("#formadd input[name=date_from]").val(data.exam.date_from);
                        $("#formadd input[name=exam_id]").val(data.exam.id);
                        $("#formadd input[name=date_to]").val(data.exam.date_to);
                        var inferredClassId = defaultExamClassId ? String(defaultExamClassId) : ((data.exam && data.exam.inferred_class_id) ? String(data.exam.inferred_class_id) : "");
                        var inferredSections = (data.exam && $.isArray(data.exam.inferred_section_ids)) ? data.exam.inferred_section_ids : [];
                        loadAvailableClassesForExam(inferredClassId, inferredSections);
                        $("#formadd textarea[name=description]").val(data.exam.description);

                        var savedMarksheet = (data.exam && data.exam.marksheet_id !== null && data.exam.marksheet_id !== undefined) ?
                            String(data.exam.marksheet_id) :
                            "";
                        $("#formadd select[name=marksheet]").val(savedMarksheet).trigger("change");

                        if (data.exam.exam_group_type == "average_passing") {
                            $("#formadd input[name=passing_percentage]").val(data.exam.passing_percentage);
                        }
                        if (data.exam.is_active == 1) {

                            $("#formadd input[name=is_active]").prop('checked', true);
                        }

                        $("#formadd input[name=use_exam_roll_no][value='" + data.exam.use_exam_roll_no + "']").prop("checked", true);
                        if (data.exam.is_publish == 1) {

                            $("#formadd input[name=is_publish]").prop('checked', true);
                        }

                        $('#examModal').modal('show');
                    },
                    complete: function() {

                    }
                });
            });

            $(document).on('click', '#subjectModalButton', function(e) {
                batch_subjects = "";
                x = 1;
                $('.subject-body').html('');
                var class_batch_id = $(this).data('class_batch_id');
                var exam_id = $(this).data('exam_id');
                var exam_group_id = $('#examgroup_id').val();

                $('#addSubject').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $.ajax({
                    type: "POST",
                    url: base_url + "admin/examgroup/getexamSubjects",
                    data: {
                        'exam_group_id': exam_group_id,
                        'class_batch_id': class_batch_id,
                        'exam_id': exam_id
                    },
                    dataType: "json",
                    beforeSend: function() {
                        $('.subject-body').html();
                    },
                    success: function(data) {
                        var s = data.subject_page;
                        $('.subject-body').html("").html(s);
                        var tmp_row = $('#item_table');
                        $('.datepicker_init', tmp_row).datetimepicker({
                            format: date_format_time,
                            showTodayButton: true,
                            ignoreReadonly: true
                        });

                        $('.datepicker_init_time', tmp_row).datetimepicker({
                            format: 'HH:mm:ss',
                            showTodayButton: true,
                            ignoreReadonly: true
                        });

                        batch_subjects = data.batch_subject_dropdown;
                        if (data.exam_subjects_count > 0) {
                            x = data.exam_subjects_count + 1;
                        }

                    },
                    complete: function() {

                    }
                });
            });

            function getSectionByClass(class_id, section_id) {
                if (class_id != 0 && class_id !== "") {
                    $('#section_id').html("");
                    var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
                    $.ajax({
                        type: "POST",
                        url: base_url + "admin/batchsubject/getSectionByClass",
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
                                if (section_id == obj.class_section_id) {
                                    sel = "selected";
                                }
                                div_data += "<option value=" + obj.class_section_id + " " + sel + ">" + obj.section + "</option>";
                            });
                            $('#section_id').append(div_data);
                        },
                        complete: function() {
                            $('#section_id').removeClass('dropdownloading');
                        }
                    });
                }
            }

            function getBatchByClassSection(section_id, batch_id) {
                if (section_id != "") {
                    $('#batch_id').html("");
                    var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';

                    $.ajax({
                        type: "POST",
                        url: base_url + "admin/batchsubject/getBatchByClassSection",
                        data: {
                            'class_section_id': section_id
                        },
                        dataType: "JSON",
                        beforeSend: function() {
                            $('#batch_id').addClass('dropdownloading');
                        },
                        success: function(data) {
                            $.each(data, function(i, obj) {
                                var sel = "";
                                if (batch_id == obj.batch_id) {
                                    sel = "selected";
                                }
                                div_data += "<option value=" + obj.id + " " + sel + ">" + obj.batch_name + "</option>";
                            });
                            $('#batch_id').append(div_data);
                        },
                        complete: function() {
                            $('#batch_id').removeClass('dropdownloading');
                        }
                    });
                }
            }
        });

        $('#examconnectModal').on('show.bs.modal', function(e) {
            $('.examconnectModalBody').html("");
            var examgroup_id = $(e.relatedTarget).data('examgroup_id');
            $.ajax({
                type: "POST",
                url: base_url + "admin/examgroup/connectexams",
                data: {
                    'examgroup_id': examgroup_id
                },
                dataType: "JSON",
                beforeSend: function() {

                },
                success: function(data) {
                    $('.examconnectModalBody').html(data.exam_page);
                },
                error: function(xhr) {
                    alert("<?php echo $this->lang->line('error_occurred_please_try_again'); ?>");
                },
                complete: function() {

                }
            });
        });

        $("#formadd").submit(function(e) {
            e.preventDefault();
            $("span[id$='_error']").html("");
            var form = $(this);
            var url = form.attr('action');
            var submit_button = $(this).find(':submit');
            var post_params = $(this).serializeArray();
            post_params.push({
                name: 'exam_group_id',
                value: $('#examgroup_id').val()
            });

            $.ajax({
                type: "POST",
                url: url,
                data: post_params,
                dataType: "JSON",
                beforeSend: function() {
                    submit_button.button('loading');
                },
                success: function(data) {

                    if (!data.status) {
                        $.each(data.error, function(index, value) {
                            var errorDiv = '#' + index + '_error';
                            $(errorDiv).empty().append(value);
                        });
                    } else if (data.status) {

                        $('#exam_class_id').val('');
                        $('#exam_section_ids').empty().val(null).trigger('change');
                        $('#formadd')[0].reset();
                        successMsg(data.message);
                        $('#examModal').modal('hide');
                        all_records();
                    }
                },
                error: function(xhr) {
                    submit_button.button('reset');
                    alert("<?php echo $this->lang->line('error_occurred_please_try_again'); ?>");
                },
                complete: function() {
                    submit_button.button('reset');
                }
            });
        });
    </script>

    <script type="text/javascript">
        $('.datepicker_init').datetimepicker({
            format: date_format_time,
            reReadonly: true
        });

        function hideExamListRestrictedActions() {
            var $tbl = $('#exam_tbl');
            if (!$tbl.length) return;

            // Remove Assign Exam, Exam Marks, and Teacher Remarks buttons from examlist table rows
            $tbl.find('tbody tr').each(function() {
                var $row = $(this);
                $row.find('a, button').each(function() {
                    var $el = $(this);
                    var dataTarget = String($el.attr('data-target') || '').toLowerCase();
                    var titleText = String($el.attr('title') || $el.attr('data-original-title') || '').toLowerCase();
                    var hasAssign = $el.hasClass('assignStudent') || dataTarget.indexOf('allotstudentmodal') !== -1 || titleText.indexOf('assign') !== -1 || titleText.indexOf('student') !== -1;
                    var hasMarks = $el.hasClass('examMarksSubject') || dataTarget.indexOf('subjectmodal') !== -1 || dataTarget.indexOf('subjectmarkmodal') !== -1 || titleText.indexOf('mark') !== -1;
                    var hasRemark = $el.hasClass('examTeacherReamark') || dataTarget.indexOf('teacherremarkmodal') !== -1 || titleText.indexOf('remark') !== -1;

                    if (hasAssign || hasMarks || hasRemark) {
                        $el.remove();
                    }
                });
            });
        }

        function all_records() {
            var grpId = $('#examgroup_id').val();
            if (!grpId) return;
            $.ajax({
                type: "POST",
                url: base_url + "admin/examgroup/getexam",
                data: {
                    examgroup_id: grpId
                },
                dataType: "JSON",
                beforeSend: function() {

                },
                success: function(data) {
                    $('#exam_tbl').find('tbody').empty().append(data.exam_page);
                    hideExamListRestrictedActions();
                },
                error: function(xhr) {
                    alert("<?php echo $this->lang->line('error_occurred_please_try_again'); ?>");
                },
                complete: function() {

                }
            });
        }
    </script>
    <script>
        $(document).on('submit', '.ssaddSubject', function(e) {

            e.preventDefault();
            var form = $(this);
            var subsubmit_button = $(this).find(':submit');
            var formdata = form.serializeArray();
            formdata.push({
                name: 'examgroup_id',
                value: $('#examgroup_id').val()
            });
            $.ajax({
                type: "POST",
                url: form.attr('action'),
                data: formdata,
                dataType: "JSON",
                beforeSend: function() {
                    subsubmit_button.button('loading');
                },
                success: function(response) {
                    if (response.status == 0) {
                        var message = "";
                        $.each(response.error, function(index, value) {

                            message += value;
                        });
                        errorMsg(message);

                    } else {
                        all_records();
                        successMsg(response.message);
                        $('#addSubject').modal('hide');
                    }
                },
                error: function(xhr) {
                    alert("<?php echo $this->lang->line('error_occurred_please_try_again'); ?>");
                    subsubmit_button.button('reset');
                },
                complete: function() {
                    subsubmit_button.button('reset');
                }
            });
        });
    </script>
    <script>
        $(document).on('click', '.add', function() {
            var formAttr = $(this).closest('.box').find('form.ssaddSubject').data('isSchoolGrading');
            var isSchoolGradingRow = (typeof formAttr !== 'undefined') ?
                (String(formAttr) === '1') :
                isSchoolGradingExamGroup;

            var html = '';
            html += '<tr>';
            html += '<td width="150"><select name="subject_' + x + '" class="form-control item_unit tddm200">' + batch_subjects + '</select></td>';
            html += '<td><div class="input-group datepicker_init"><input type="text" name="date_from_' + x + '" class="form-control"/><span class="input-group-addon" id="basic-addon2"><i class="fa fa-calendar"></i></span></div></td>';
            html += '<td><div class="input-group datepicker_init_time"><input type="text" name="time_from' + x + '" class="form-control"/><span class="input-group-addon" id="basic-addon2"><i class="fa fa-clock-o"></i></span></div></td>';
            html += '<td><input type="text" name="duration' + x + '" class="form-control duration" value="0"/></td>';
            html += '<td><input type="number" name="credit_hours' + x + '" class="form-control credit_hours" value="0"/></td>';
            html += '<td class=""><input type="text" name="room_no_' + x + '" class="form-control room_no" /></td>';
            if (!isSchoolGradingRow) {
                html += '<td class=""><input type="number" name="max_marks_' + x + '" class="form-control max_marks" /></td>';
                html += '<td class=""><input type="hidden" name="rows[]" value="' + x + '"> <input name="prev_row[' + x + ']" type="hidden" value="0"><input type="number" name="min_marks_' + x + '" class="form-control min_marks" /></td>';
            } else {
                html += '<input type="hidden" name="rows[]" value="' + x + '"> <input name="prev_row[' + x + ']" type="hidden" value="0"><input type="hidden" name="max_marks_' + x + '" class="max_marks" value="0" /><input type="hidden" name="min_marks_' + x + '" class="min_marks" value="0" />';
            }
            html += '<td class="text-center" style="vertical-align: middle; cursor: pointer;"><span class="btn btn-primary remove fa fa-times mt5"></span></td></tr>';
            var tmp_row = $('#item_table').append(html);

            $('.datepicker_init', tmp_row).datetimepicker({
                format: date_format_time,
                showTodayButton: true,
                ignoreReadonly: true
            });

            $('.datepicker_init_time', tmp_row).datetimepicker({
                format: 'HH:mm:ss',
                showTodayButton: true,
                ignoreReadonly: true
            });
            x++;
        });

        $(document).on('click', '.remove', function() {
            $(this).closest('tr').remove();
        });

        $('#insert_form').on('submit', function(event) {
            event.preventDefault();
            var error = '';
            $('.item_name').each(function() {
                var count = 1;
                if ($(this).val() == '') {
                    error += "<p>Enter Item Name at " + count + " Row</p>";
                    return false;
                }
                count = count + 1;
            });

            $('.item_quantity').each(function() {
                var count = 1;
                if ($(this).val() == '') {
                    error += "<p>Enter Item Quantity at " + count + " Row</p>";
                    return false;
                }
                count = count + 1;
            });

            $('.item_unit').each(function() {
                var count = 1;
                if ($(this).val() == '') {
                    error += "<p>Select Unit at " + count + " Row</p>";
                    return false;
                }
                count = count + 1;
            });

            var form_data = $(this).serialize();
            if (error == '') {
                $.ajax({
                    url: "insert.php",
                    method: "POST",
                    data: form_data,
                    success: function(data) {
                        if (data == 'ok') {
                            $('#item_table').find("tr:gt(0)").remove();
                            $('#error').html('<div class="alert alert-success"><?php echo $this->lang->line('item_details_saved'); ?></div>');
                        }
                    }
                });
            } else {
                $('#error').html('<div class="alert alert-danger">' + error + '</div>');
            }
        });
    </script>
    <script type="text/javascript">
        $(document).on('submit', 'form#connectExamForm', function(e) {

            e.preventDefault();
            var form = $(this);
            var sub_connect_exam = $("button[type=submit]:focus");
            var formdata = form.serializeArray();
            formdata.push({
                name: "action",
                value: sub_connect_exam.attr('name')
            });
            $.ajax({
                type: "POST",
                url: form.attr('action'),
                data: formdata,
                dataType: "JSON",
                beforeSend: function() {
                    sub_connect_exam.button('loading');
                    $('.error_connection').html("");
                },
                success: function(response) {

                    if (response.status == 0) {
                        $('.error_connection').html($('<div>', {
                            class: 'alert alert-info',
                            text: response.message
                        }));
                    } else {
                        successMsg(response.message);
                        $('#examconnectModal').modal('hide');
                    }
                    sub_connect_exam.button('reset');
                },
                error: function(xhr) {

                    alert("<?php echo $this->lang->line('error_occurred_please_try_again'); ?>");
                    sub_connect_exam.button('reset');

                },
                complete: function() {
                    sub_connect_exam.button('reset');
                }
            });
        });
        $(document).on('click', '#ckbCheckAll', function(e) {
            $(".checkBoxExam").prop('checked', $(this).prop('checked'));
        });

        $(document).on('click', '.examTeacherReamark', function() {
            var $this = $(this);
            console.log("sdfsfs");
            var recordid = $this.data('recordid');
            $.ajax({
                type: 'POST',
                url: baseurl + "admin/examgroup/getTeacherRemarkByExam",
                data: {
                    'recordid': recordid
                },
                dataType: 'JSON',
                beforeSend: function() {
                    $this.button('loading');
                },
                success: function(data) {
                    $('#teacherRemarkModal .modal-body').html(data.subject_page);
                    $('#teacherRemarkModal').modal('show');
                    $this.button('reset');
                },
                error: function(xhr) {
                    alert("<?php echo $this->lang->line('error_occurred_please_try_again'); ?>");
                    $this.button('reset');
                },
                complete: function() {
                    $this.button('reset');
                }
            });
        });

        $(document).on('click', '.examMarksSubject', function() {
            var $this = $(this);
            var recordid = $this.data('recordid');
            $('input[name=recordid]').val(recordid);
            $.ajax({
                type: 'POST',
                url: baseurl + "admin/examgroup/getSubjectByExam",
                data: {
                    'recordid': recordid
                },
                dataType: 'JSON',
                beforeSend: function() {
                    $this.button('loading');
                },
                success: function(data) {
                    $('#subjectmarkModal .modal-body').html(data.subject_page);
                    $('#subjectmarkModal').modal('show');
                    $this.button('reset');
                },
                error: function(xhr) {
                    alert("<?php echo $this->lang->line('error_occurred_please_try_again'); ?>");
                    $this.button('reset');
                },
                complete: function() {
                    $this.button('reset');
                }
            });
        });
    </script>
    <script type="text/javascript">
        var originalSubjectModalClassOptions = '';
        $(document).ready(function() {
            originalSubjectModalClassOptions = $('#subjectModal #class_id').html();
            $('#subjectModal').modal({
                backdrop: 'static',
                keyboard: false,
                show: false
            })
        });

        $('#subjectModal').on('shown.bs.modal', function(e) {
            var $trigger = $(e.relatedTarget);
            var subject_id = $trigger.data('subject_id');
            var subject_name = $trigger.data('subject_name');
            var teachersubject_id = $trigger.data('teachersubject_id');
            var exam_class_id = $trigger.data('exam_class_id');
            var exam_class_name = $trigger.data('exam_class_name');
            var exam_session_id = $trigger.data('exam_session_id');
            $('.subjectmodal_header').html("").html(subject_name);
            $('.marksEntryForm').html("");
            $('.subject_id').val("").val(subject_id);
            $('.teachersubject_id').val("").val(teachersubject_id);
            $(e.currentTarget).find('input[name="subject_name"]').val(subject_name);

            var $classSelect = $('#subjectModal #class_id');
            var $sectionSelect = $('#subjectModal #section_id');
            var $sessionSelect = $('#subjectModal #session_id');

            if (exam_class_id) {
                $classSelect.empty().append($('<option>', {
                    value: exam_class_id,
                    text: exam_class_name || '',
                    selected: true
                }));
                $classSelect.val(String(exam_class_id));
                getSectionByClass(exam_class_id, '', $sectionSelect);
            } else if (originalSubjectModalClassOptions) {
                $classSelect.html(originalSubjectModalClassOptions).val('');
                $sectionSelect.find('option').not(':first').remove();
            }

            var target_session = exam_session_id ? exam_session_id : $('#current_session').val();
            $sessionSelect.val(String(target_session));
        })

        $('#subjectModal').on('hidden.bs.modal', function() {
            $('.subjectmodal_header').html("");
            $('.marksEntryForm').html("");
            $('.subject_id').val("");
            $("#searchStudentForm").find('input:text,select,textarea').val('');
            if (originalSubjectModalClassOptions) {
                $('#subjectModal #class_id').html(originalSubjectModalClassOptions).val('');
            }
            $('#subjectModal #section_id').find('option').not(':first').remove();
            $('#subjectModal #session_id > option[selected="selected"]').removeAttr('selected');
        });

        $(document).on('change', '#class_id', function(e) {
            $('#section_id').html("");
            var class_id = $(this).val();
            var selector = $(this).closest("div.modal-body").find('#section_id');
            getSectionByClass(class_id, section_id, selector);
        });

        function getSectionByClass(class_id, section_id, selector) {
            if (class_id != "") {
                selector.html("");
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
                        selector.addClass('dropdownloading');
                    },
                    success: function(data) {
                        $.each(data, function(i, obj) {
                            var sel = "";
                            if (section_id == obj.section_id) {
                                sel = "selected";
                            }
                            div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section + "</option>";
                        });
                        selector.append(div_data);
                    },
                    complete: function() {
                        selector.removeClass('dropdownloading');
                    }
                });
            }
        }

        $("form#searchStudentForm").on('submit', (function(e) {
            e.preventDefault();
            var form = $(this);
            var $this = form.find("button[type=submit]:focus");
            var url = form.attr('action');
            $.ajax({
                url: url,
                type: "POST",
                data: new FormData(this),
                dataType: 'json',
                contentType: false,
                cache: false,
                processData: false,
                beforeSend: function() {
                    $this.button('loading');
                    $('#examfade,#exammodal').css({
                        'display': 'block'
                    });
                },
                success: function(res) {

                    $('#examfade,#exammodal').css({
                        'display': 'none'
                    });
                    if (res.status == "0") {
                        $('.marksEntryForm').html('');
                        var message = "";
                        $.each(res.error, function(index, value) {

                            message += value;
                        });
                        errorMsg(message);
                    } else {

                        $('.marksEntryForm').html(res.page);
                        $('.marksEntryForm').find('.dropify').dropify();
                        $('.marksEntryForm').find('table').DataTable({
                            paging: false,
                            dom: '<" dt-layout-row d-flex align-items-center justify-content-between mb-2"' +
                                '<"dt-layout-cell dt-layout-start pl-0 "f>' +
                                '<"dt-layout-cell dt-layout-end text-end"l>' +
                                '>' +
                                'rt' +
                                '<" dt-layout-row d-flex align-items-center justify-content-between mt-2"' +
                                '<"dt-layout-cell dt-layout-start "i>' +
                                '<"dt-layout-cell dt-layout-end  text-end"p>' +
                                '>',
                            "lengthChange": true,
                            "columnDefs": [{
                                targets: [-1, 6, 7],
                                orderable: false,
                                className: 'dt-body-right dt-head-right'
                            }]
                        });

                    }
                },
                error: function(xhr) {
                    alert("<?php echo $this->lang->line('error_occurred_please_try_again'); ?>");
                    $this.button('reset');
                    $('#examfade,#exammodal').css({
                        'display': 'none'
                    });
                },
                complete: function() {
                    $this.button('reset');
                    $('#examfade,#exammodal').css({
                        'display': 'none'
                    });
                }

            });
        }));
    </script>
    <script type="text/javascript">
        $.validator.addMethod("uniqueUserName", function(value, element, options) {
                var max_mark = $('#max_mark').val();
                return parseFloat(value) <= parseFloat(max_mark);
            },
            "Invalid Marks"
        );

        $(document).ready(function() {

            $(document).on('submit', 'form#assign_form1111', function(event) {
                event.preventDefault();
                $('form#assign_form1111').validate({
                    debug: true,
                    errorClass: 'error text text-danger',
                    validClass: 'success',
                    errorElement: 'span',
                    highlight: function(element, errorClass, validClass) {
                        $(element).parent().addClass(errorClass);
                    },
                    unhighlight: function(element, errorClass, validClass) {
                        $(element).parent().removeClass(errorClass);
                    }
                });

                $('.marksssss').each(function() {
                    $(this).rules("add", {
                        required: true,
                        uniqueUserName: true,
                        messages: {
                            required: '<?php echo $this->lang->line("required"); ?>',
                        }
                    });
                });

                if ($('form#assign_form1111').validate().form()) {
                    var $this = $('.allot-fees');
                    $.ajax({
                        type: "POST",
                        dataType: 'Json',
                        url: $("#assign_form1111").attr('action'),
                        data: $("#assign_form1111").serialize(),
                        beforeSend: function() {
                            $this.button('loading');

                        },
                        success: function(data) {
                            $this.button('reset');
                            if (data.status == "fail") {
                                var message = "";
                                $.each(data.error, function(index, value) {

                                    message += value;
                                });
                                errorMsg(message);
                            } else {
                                successMsg(data.message);
                                $('#subjectModal').modal('hide');
                            }
                        },
                        complete: function() {
                            $this.button('reset');
                        }
                    });
                } else {
                    console.log("does not validate");
                }
            })

        });
    </script>
    <script type="text/javascript">
        function loadAllotSectionsForClass(class_id) {
            var $sectionSelect = $('#allot_section_id');
            var $placeholder = $sectionSelect.find('option:first').clone();
            $sectionSelect.empty().append($placeholder).val('').trigger('change');
            if (!class_id) {
                return;
            }
            $.ajax({
                type: 'GET',
                url: base_url + 'sections/getByClass',
                data: {'class_id': class_id},
                dataType: 'json',
                success: function(sections) {
                    if ($.isArray(sections)) {
                        $.each(sections, function(_, section) {
                            $sectionSelect.append(new Option(section.section, section.section_id));
                        });
                        $sectionSelect.trigger('change');
                    }
                }
            });
        }

        $(document).on('change', '#allot_class_id', function() {
            loadAllotSectionsForClass($(this).val());
        });

        $(document).on('click', '.assignStudent', function() {
            var $button = $(this);
            var examid = $button.data('examid');
            var classId = parseInt($button.attr('data-class-id'), 10) || 0;
            var $classSelect = $('#allot_class_id');
            var $sectionSelect = $('#allot_section_id');

            if (typeof $classSelect.data('all-class-options') === 'undefined') {
                $classSelect.data('all-class-options', $classSelect.html());
            }
            if ($.fn.select2 && !$sectionSelect.hasClass('select2-hidden-accessible')) {
                $sectionSelect.select2({
                    dropdownParent: $('#allotStudentModal'),
                    placeholder: '<?php echo $this->lang->line('select'); ?>',
                    allowClear: true,
                    width: '100%',
                    minimumResultsForSearch: 0
                });
            }

            if (classId) {
                var $classOption = $classSelect.find('option[value="' + classId + '"]').first().clone();
                if ($classOption.length) {
                    $classSelect.empty().append($classOption);
                }
            } else {
                $classSelect.html($classSelect.data('all-class-options'));
                $classSelect.val('');
            }
            $('.exam_group_class_batch_exam_id').val(examid);
            $classSelect.val(classId ? String(classId) : '').trigger('change');
            $('#allotStudentModal').modal('show');
        });

        $("form#allotStudentForm").on('submit', (function(e) {
            e.preventDefault();
            var form = $(this);
            var $this = form.find("button[type=submit]:focus");
            var url = form.attr('action');
            $.ajax({
                url: url,
                type: "POST",
                data: new FormData(this),
                dataType: 'json',
                contentType: false,
                cache: false,
                processData: false,
                beforeSend: function() {
                    $this.button('loading');
                },
                success: function(res) {

                    if (res.status == 1) {
                        $('.studentAllotForm').html(res.page);

                    } else {
                        var message = "";
                        $.each(res.error, function(index, value) {

                            message += value;
                        });

                        errorMsg(message);

                    }

                },
                error: function(xhr) {
                    alert("<?php echo $this->lang->line('error_occurred_please_try_again'); ?>");
                    $this.button('reset');
                },
                complete: function() {
                    $this.button('reset');
                }
            });
        }));

        $(document).on('submit', 'form#allot_exam_student', function(e) {

            e.preventDefault();
            var form = $(this);
            var $this = form.find("button[type=submit]:focus");
            var url = form.attr('action');
            $.ajax({
                url: url,
                type: "POST",
                data: new FormData(this),
                dataType: 'json',
                contentType: false,
                cache: false,
                processData: false,
                beforeSend: function() {
                    $this.button('loading');
                },
                success: function(res) {
                    if (res.status == 1) {
                        successMsg(res.message);
                        $('#allotStudentModal').modal('hide');

                    } else {
                        errorMsg(res.message);
                    }

                    $this.button('reset');
                },
                error: function(xhr) {
                    alert("<?php echo $this->lang->line('error_occurred_please_try_again'); ?>");
                    $this.button('reset');
                },
                complete: function() {
                    $this.button('reset');
                }

            });
        });

        $(document).on('submit', 'form#remark_form', function(e) {

            e.preventDefault();
            var form = $(this);
            var $this = form.find("button[type=submit]:focus");
            var url = form.attr('action');
            $.ajax({
                url: url,
                type: "POST",
                data: new FormData(this),
                dataType: 'json',
                contentType: false,
                cache: false,
                processData: false,
                beforeSend: function() {
                    $this.button('loading');
                },
                success: function(res) {
                    if (res.status == 1) {
                        successMsg(res.message);
                        $('#teacherRemarkModal').modal('hide');

                    } else {
                        errorMsg(res.message);
                    }

                    $this.button('reset');
                },
                error: function(xhr) {
                    alert("<?php echo $this->lang->line('error_occurred_please_try_again'); ?>");
                    $this.button('reset');
                },
                complete: function() {
                    $this.button('reset');
                }

            });
        });

        $('#allotStudentModal').on('hidden.bs.modal', function() {
            var $classSelect = $('#allot_class_id');
            var $sectionSelect = $('#allot_section_id');
            if (typeof $classSelect.data('all-class-options') !== 'undefined') {
                $classSelect.html($classSelect.data('all-class-options'));
            }
            $classSelect.val('').trigger('change');
            $sectionSelect.empty().append(new Option('<?php echo $this->lang->line('select'); ?>', '')).val('').trigger('change');
            $('#allotStudentModal').find('div.studentAllotForm').html("");
            $("span[id$='_error']").html("");
        });

        $(document).on('click', '.select_all', function(e) {

            if (this.checked) {
                $(this).closest('div.table-responsive').find('[type=checkbox]').prop('checked', true);
            } else {
                $(this).closest('div.table-responsive').find('[type=checkbox]').prop('checked', false);
            }
        });

        $(document).ready(function() {
            $('body').tooltip({
                selector: "[data-toggle=tooltip]",
                container: "body"
            });
        });

        $(document).on('click', '.attendance_chk', function() {
            if ($(this).prop("checked") == true) {
                console.log("Checkbox is checked.");
                $(this).closest('tr').find('.marksssss').val("0");
                $(this).closest('tr').find('.marksssss').prop("disabled", true);

            } else if ($(this).prop("checked") == false) {
                $(this).closest('tr').find('.marksssss').val("");
                $(this).closest('tr').find('.marksssss').prop("disabled", false);
            }
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $(document).on('click', "#btnSubmit", function(event) {
                event.preventDefault();
                var file_data = $('#my-file-selector').prop('files')[0];
                var form_data = new FormData();
                form_data.append('file', file_data);

                $.ajax({
                    url: baseurl + "/admin/examgroup/uploadfile",
                    type: 'POST',
                    dataType: 'JSON',
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        $('#examfade,#exammodal').css({
                            'display': 'block'
                        });
                    },
                    success: function(data) {
                        $('#fileUploadForm')[0].reset();
                        if (data.status == "0") {
                            var message = "";
                            $.each(data.error, function(index, value) {
                                message += value;
                            });
                            errorMsg(message);
                        } else {
                            var arr = [];
                            $.each(data.student_marks, function(index) {
                                var s = JSON.parse(data.student_marks[index]);
                                arr.push({
                                    adm_no: s.adm_no,
                                    attendence: s.attendence,
                                    marks: s.marks,
                                    note: s.note
                                });
                            });

                            $.each(arr, function(index, value) {
                                let adm_no_csv = (value.adm_no || '').toString().trim().normalize('NFC');
                                let note = value.note || '';
                                let marks = value.marks || '';

                                let $match = $('tr[data-adm_no]').filter(function() {
                                    let domAdmNo = ($(this).data('adm_no') || '').toString().trim().normalize('NFC');
                                    return domAdmNo === adm_no_csv;
                                });

                                if ($match.length) {

                                    $match.find('td input.note').val(note);

                                    if (value.attendence == 0) {
                                        $match.find('td input.attendance_chk').prop("checked", true);
                                        $match.find('td input.marksssss').val(0);
                                    } else {
                                        $match.find('td input.attendance_chk').prop("checked", false);
                                        $match.find('td input.marksssss').val(marks);
                                    }

                                }
                            });

                            successMsg("<?php echo $this->lang->line('csv_file_uploaded_successfully') ?>");
                            $(".dropify-clear").trigger('click');
                        }
                    },
                    error: function(xhr) {
                        alert("<?php echo $this->lang->line('error_occurred_please_try_again'); ?>");
                        $('#examfade,#exammodal').css({
                            'display': 'none'
                        });
                    },
                    complete: function() {
                        $('#fileUploadForm')[0].reset();
                        $('#examfade,#exammodal').css({
                            'display': 'none'
                        });
                    }
                });
            });
        });
    </script>

    <script type="text/javascript">
        $("#studentRankModal").on("show.bs.modal", function(e) {
            var link = $(e.relatedTarget);
            let exam_name = link.data('examName');

            $('#studentRankModal .exam_title').html(exam_name);
            let exam_id = link.data('exam_id');
            getRankData(exam_id);
        });

        const getRankData = (exam_id) => {

            $.ajax({
                url: baseurl + 'admin/examresult/examrank',
                type: "POST",
                data: {
                    "exam_id": exam_id
                },
                dataType: 'json',
                beforeSend: function() {

                    $('#studentRankModal .modal-body .modal-body-inner').html("");
                    $('#studentRankModal .modal-body .modal_loader_div').css("display", "block");

                },
                success: function(data) {
                    $('#studentRankModal .modal-body .modal-body-inner').html(data.page);
                    $('#studentRankModal .modal-body .modal_loader_div').fadeOut(400);
                },
                error: function(xhr) {
                    alert("<?php echo $this->lang->line('error_occurred_please_try_again'); ?>");

                },
                complete: function() {

                }
            });
        }

        $(document).on('submit', '.updaterank', function(e) {
            e.preventDefault();
            let form = $(this);
            let frm_submit_button = $(this).find(':submit');
            let formdata = form.serializeArray();
            let exam_id = (frm_submit_button.data('examId'));
            $.ajax({
                type: "POST",
                url: form.attr('action'),
                data: formdata,
                dataType: "JSON",
                beforeSend: function() {
                    frm_submit_button.button('loading');
                },
                success: function(response) {
                    if (response.status == 0) {
                        var message = "";
                        $.each(response.error, function(index, value) {

                            message += value;
                        });
                        errorMsg(message);

                    } else {

                        successMsg(response.message);
                        getRankData(exam_id);

                    }
                },
                error: function(xhr) {
                    alert("<?php echo $this->lang->line('error_occurred_please_try_again'); ?>");
                    frm_submit_button.button('reset');
                },
                complete: function() {
                    frm_submit_button.button('reset');
                }
            });
        });
    </script>
<?php } ?>

<script type="text/javascript">
    $(document).ready(function() {
        if ($.fn.select2) {
            $('#filter_exam_group_id').select2();
        }
        $('#filter_exam_group_id').on('change', function() {
            var grpType = $(this).find('option:selected').data('exam-type') || '';
            $('#filter_exam_type').val(grpType);
        });
    });
</script>


<script type="text/javascript">
    // Inline Publish Exam / Publish Result toggles.
    $(document).on('change', '.js-exam-status-toggle', function () {
        var $toggle = $(this);
        var previousValue = !$toggle.prop('checked');
        var newValue = $toggle.prop('checked') ? 1 : 0;
        var examId = parseInt($toggle.data('exam-id'), 10);
        var field = $toggle.data('field');

        if (!examId || $.inArray(field, ['is_active', 'is_publish']) === -1) {
            $toggle.prop('checked', previousValue);
            errorMsg('Invalid exam status request.');
            return;
        }

        $.ajax({
            type: 'POST',
            url: base_url + 'admin/examgroup/updateExamPublishStatus',
            dataType: 'JSON',
            data: {
                exam_id: examId,
                field: field,
                value: newValue
            },
            beforeSend: function () {
                $toggle.prop('disabled', true);
                $toggle.closest('td').addClass('exam-status-saving');
            },
            success: function (response) {
                if (response && response.status == 1) {
                    $toggle.prop('checked', parseInt(response.value, 10) === 1);
                    successMsg(response.message);
                } else {
                    $toggle.prop('checked', previousValue);
                    errorMsg((response && response.message) ? response.message : 'Unable to update exam status.');
                }
            },
            error: function (xhr) {
                $toggle.prop('checked', previousValue);
                console.error('Exam status update failed:', xhr.status, xhr.responseText);
                errorMsg('Unable to update status. Please try again.');
            },
            complete: function () {
                $toggle.prop('disabled', false);
                $toggle.closest('td').removeClass('exam-status-saving');
            }
        });
    });
</script>