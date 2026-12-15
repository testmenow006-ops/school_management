<?php
$status          = 'documents';
$admin_session   = $this->session->userdata('admin');
$currency_symbol = $admin_session['currency_symbol'];
?>
<div class="content-wrapper">
    <div class="row">
        <div>
            <a id="sidebarCollapse" class="studentsideopen"><i class="fa fa-navicon"></i></a>
            <aside class="studentsidebar">
                <div class="stutop" id="">
                    <!-- Create the tabs -->
                    <div class="studentsidetopfixed">
                        <p class="classtap"><?php echo $student["class"]; ?> <a href="#" data-toggle="control-sidebar" class="studentsideclose"><i class="fa fa-times"></i></a></p>
                        <ul class="nav nav-justified studenttaps">
                            <?php foreach ($class_section as $skey => $svalue) {
                            ?>
                                <li <?php
                                    if ($student["section_id"] == $svalue["section_id"]) {
                                        echo "class='active'";
                                    }
                                    ?>><a href="#section<?php echo $svalue["section_id"] ?>" data-toggle="tab"><?php print_r($svalue["section"]); ?></a></li>
                            <?php } ?>
                        </ul>
                    </div>
                    <!-- Tab panes -->
                    <div class="tab-content pb20">
                        <?php foreach ($class_section as $skey => $snvalue) {
                        ?>
                            <div class="tab-pane <?php
                                                    if ($student["section_id"] == $snvalue["section_id"]) {
                                                        echo "active";
                                                    }
                                                    ?>" id="section<?php echo $snvalue["section_id"]; ?>">
                                <?php
                                foreach ($studentlistbysection as $stkey => $stvalue) {
                                    if ($stvalue['section_id'] == $snvalue["section_id"]) {
                                ?>
                                        <div class="studentname">
                                            <a class="" href="<?php echo base_url() . "student/view/" . $stvalue["id"] ?>">
                                                <div class="icon">
                                                    <?php if ($sch_setting->student_photo) {
                                                    ?>
                                                        <img src="<?php
                                                                    if (!empty($stvalue["image"])) {
                                                                        echo $this->media_storage->getImageURL($stvalue["image"]);
                                                                    } else {
                                                                        if ($student['gender'] == 'Female') {
                                                                            echo $this->media_storage->getImageURL("uploads/student_images/default_female.jpg");
                                                                        } elseif ($student['gender'] == 'Male') {
                                                                            echo $this->media_storage->getImageURL("uploads/student_images/default_male.jpg");
                                                                        }
                                                                    }
                                                                    ?>" alt="">
                                                    <?php } ?>
                                                </div>
                                                <div class="student-tittle"><?php echo $this->customlib->getFullName($stvalue['firstname'], $stvalue['middlename'], $stvalue['lastname'], $sch_setting->middlename, $sch_setting->lastname); ?></div>
                                            </a>
                                        </div>
                                <?php
                                    }
                                }
                                ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </aside>
        </div>
        <!-- /.control-sidebar -->
    </div>
    <section class="content">
        <div class="row">
            <div class="col-lg-3 col-md-4 col-sm-12">
                <div class="box box-primary transparent_bg" <?php
                                                            if ($student["is_active"] == "no") {
                                                                echo "style='background-color:#f0dddd;'";
                                                            }
                                                            ?>>
                    <div class="box box-widget widget-user-2 mb0">
                        <div class="widget-user-header bg-gray-light overflow-hidden">
                            <div class="widget-user-image">
                                <?php if ($sch_setting->student_photo) {
                                    if (!empty($student["image"])) {
                                        $image_url = $this->media_storage->getImageURL($student["image"]);
                                    } else {
                                        if ($student['gender'] == 'Female') {
                                            $image_url = $this->media_storage->getImageURL("uploads/student_images/default_female.jpg");
                                        } else {
                                            $image_url = $this->media_storage->getImageURL("uploads/student_images/default_male.jpg");
                                        }
                                    }
                                ?>
                                    <img class="profile-user-img img-responsive img-rounded" src="<?php echo $image_url; ?>" alt="User profile picture">
                                <?php } ?>
                            </div>
                            <h3 class="widget-user-username"><?php echo $this->customlib->getFullName($student['firstname'], $student['middlename'], $student['lastname'], $sch_setting->middlename, $sch_setting->lastname); ?></h3>
                            <h5 class="widget-user-desc mb5"><?php echo $this->lang->line('admission_no'); ?> <span class="text-aqua"><?php echo $student['admission_no']; ?></span></h5>
                            <?php if ($sch_setting->roll_no) { ?>
                                <h5 class="widget-user-desc"><?php echo $this->lang->line('roll_number'); ?> <span class="text-aqua"><?php echo $student['roll_no']; ?></h5>
                            <?php } ?>
                        </div>
                    </div>
                    <ul class="nav nav-tabs theme-shadow iconnav">
                        <?php if ($student["is_active"] == "yes") {
                        ?>
                            <?php
                            if ($this->rbac->hasPrivilege('disable_student', 'can_view')) {
                            ?>
                                <li class="pull-right dropdown rtl-dropdown">
                                    <a href="#" class="dropdown-toggle" type="button" data-toggle="dropdown"><i class="fa fa-ellipsis-v"></i></a>
                                    <ul class="dropdown-menu">
                                        <li><a style="cursor: pointer;" onclick="send_password()"><?php echo $this->lang->line('send_student_password'); ?></a></li>
                                        <li><a style="cursor: pointer;" onclick="send_parent_password()"> <?php echo $this->lang->line('send_parent_password'); ?></a></li>
                                    </ul>
                                </li>
                                <li class="">
                                    <a style="cursor: pointer;" onclick="disable_student('<?php echo $student["id"] ?>')" class="text-red" data-toggle="tooltip" data-placement="bottom" title="<?php echo $this->lang->line("student_logout_and_disable"); ?>">
                                        <i class="fa fa-thumbs-o-down"></i>
                                    </a>
                                </li>
                            <?php
                            }
                            if ($this->rbac->hasPrivilege('student_login_credential_report', 'can_view')) {
                            ?>
                                <li class="">
                                    <a href="#" class="schedule_modal" data-toggle="tooltip" data-placement="bottom" title="<?php echo $this->lang->line('login_details'); ?>"><i class="fa fa-key"></i>
                                    </a>
                                </li>
                            <?php
                            }
                            ?>
                            <?php if ($this->module_lib->hasActive('fees_collection')) { ?>
                                <li class="">
                                    <a href="<?php echo site_url('studentfee/addfee/' . $student["student_session_id"]) ?>" data-toggle="tooltip" data-placement="bottom" title="<?php echo $this->lang->line('collect_fees'); ?>"><b><?php echo $currency_symbol; ?> </b>
                                    </a>
                                </li>
                            <?php } ?>
                            <?php
                            if ($this->rbac->hasPrivilege('student', 'can_edit')) {
                            ?>
                                <li class="">
                                    <a href="<?php echo base_url() . "student/edit/" . $student["id"] ?>" class="" data-toggle="tooltip" data-placement="bottom" title="<?php echo $this->lang->line('edit'); ?>"><i class="fa fa-pencil"></i>
                                    </a>
                                </li>
                            <?php
                            }
                        } else {
                            ?>
                            <li class="">
                                <a href="#" onclick="enable('<?php echo $student["id"] ?>')" class="text-green" data-placement="bottom" data-toggle="tooltip" title="<?php echo $this->lang->line('enable'); ?>">
                                    <i class="fa fa-thumbs-o-up"></i><?php ?>
                                </a>
                            </li>
                        <?php } ?>
                        <li class="">
                            <a type="button" class="btn btn-xs print_student_details shadow-none" data-student_id="<?php echo $student['id'] ?>" data-student_name="<?php echo $this->customlib->getFullName($student['firstname'], $student['middlename'], $student['lastname'], $sch_setting->middlename, $sch_setting->lastname); ?>" data-admission_no="<?php echo $student['admission_no']; ?>" data-action="download" data-placement="bottom" data-toggle="tooltip" data-original-title="<?php echo $this->lang->line('print'); ?>" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i>" autocomplete="off"><i class="fa fa-print"></i></a>
                        </li>
                    </ul>
                    <div class="box-body box-profile pt0 bg-white">
                        <ul class="list-group list-group-unbordered">
                            <?php
                            if ($student['is_active'] == 'no') {
                            ?>
                                <li class="list-group-item listnoback">
                                    <b><?php echo $this->lang->line('disable_reason'); ?></b> <span class="pull-right text-aqua"><?php if (!empty($reason_data['reason'])) {
                                                                                                                                        echo $reason_data['reason'];
                                                                                                                                    } ?></span>
                                </li>
                                <li class="list-group-item listnoback">
                                    <b><?php echo $this->lang->line('disable_note'); ?></b> <span class="pull-right text-aqua"><?php echo $student['dis_note'] ?></span>
                                </li>
                                <li class="list-group-item listnoback">
                                    <b><?php echo $this->lang->line('disable_date'); ?></b> <span class="pull-right text-aqua"><?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['disable_at'])); ?></span>
                                </li>
                            <?php } ?>
                            <li class="list-group-item listnoback border0">
                                <b><?php echo $this->lang->line('class'); ?></b> <a class="pull-right text-aqua"><?php echo $student['class'] . " (" . $session . ")"; ?></a>
                            </li>
                            <li class="list-group-item listnoback">
                                <b><?php echo $this->lang->line('section'); ?></b> <a class="pull-right text-aqua"><?php echo $student['section']; ?></a>
                            </li>
                            <li class="list-group-item listnoback">
                                <b><?php echo $this->lang->line('gender'); ?></b> <a class="pull-right text-aqua"><?php echo $this->lang->line(strtolower((string) $student['gender'])); ?></a>
                            </li>
                            <?php if ($sch_setting->rte) { ?>
                                <li class="list-group-item listnoback">
                                    <b><?php echo $this->lang->line('rte'); ?></b> <a class="pull-right text-aqua"><?php if ($student['rte']) {
                                                                                                                        echo $this->lang->line(strtolower($student['rte']));
                                                                                                                    } ?></a>
                                </li>
                            <?php } ?>
                            <?php if ($sch_setting->student_barcode == 1) { ?>
                                <li class="list-group-item listnoback">
                                    <b><?php echo $this->lang->line('barcode'); ?></b>
                                    <?php if (file_exists("uploads/student_id_card/barcodes/" . $student['id'] . ".png")) { ?>
                                        <a class="pull-right text-aqua" href="<?php echo $this->media_storage->getImageURL('uploads/student_id_card/barcodes/' . $student['id'] . '.png'); ?>" target="_blank">
                                            <img class="h-36" src="<?php echo $this->media_storage->getImageURL('uploads/student_id_card/barcodes/' . $student['id'] . '.png'); ?>" width="auto" height="auto" /></a>
                                    <?php } ?>
                                </li>
                            <?php } ?>
                            <?php if ($sch_setting->student_barcode == 1) { ?>
                                <li class="list-group-item listnoback">
                                    <b><?php echo $this->lang->line('qrcode'); ?></b>
                                    <?php if (file_exists("./uploads/student_id_card/qrcode/" . $student['id'] . ".png")) { ?>
                                        <a class="pull-right text-aqua" href="<?php echo $this->media_storage->getImageURL('uploads/student_id_card/qrcode/' . $student['id'] . '.png'); ?>" target="_blank">
                                            <img class="h-50 qrcodeimg" src="<?php echo $this->media_storage->getImageURL('uploads/student_id_card/qrcode/' . $student['id'] . '.png'); ?>" width="auto" height="auto" /></a>
                                    <?php } ?>
                                </li>
                            <?php } ?>
                            <?php
                            if ($this->module_lib->hasModule('behaviour_records')) {
                                if ($this->rbac->hasPrivilege('behaviour_records_assign_incident', 'can_view')) {
                            ?>
                                    <li class="list-group-item listnoback">
                                        <b><?php echo $this->lang->line('behaviour_score'); ?></b> <a class="pull-right text-aqua"><?php echo $student['total_points']; ?></a>
                                    </li>
                            <?php
                                }
                            }
                            ?>
                        </ul>
                    </div>
                </div>
                <?php
                if (!empty($siblings)) {
                ?>
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"><?php echo $this->lang->line('sibling'); ?></h3>
                        </div>
                        <?php
                        foreach ($siblings as $sibling_key => $sibling_value) {
                        ?>
                            <div class="box-widget widget-user-2">
                                <div class="widget-user-header bg-gray-light overflow-hidden">
                                    <div class="widget-user-image">
                                        <img class="profile-user-img img-responsive img-rounded" src="<?php
                                                                                                        if (!empty($sibling_value->image)) {
                                                                                                            echo $this->media_storage->getImageURL($sibling_value->image);
                                                                                                        } else {
                                                                                                            if ($sibling_value->gender == 'Female') {
                                                                                                                echo $this->media_storage->getImageURL("uploads/student_images/default_female.jpg");
                                                                                                            } else {
                                                                                                                echo $this->media_storage->getImageURL("uploads/student_images/default_male.jpg");
                                                                                                            }
                                                                                                        }
                                                                                                        ?>" alt="<?php echo $this->lang->line('user_avatar'); ?>">
                                    </div>
                                    <h4 class="widget-user-username"><a href="<?php echo site_url('student/view/' . $sibling_value->id) ?>"><?php echo $this->customlib->getFullName($sibling_value->firstname, $sibling_value->middlename, $sibling_value->lastname, $sch_setting->middlename, $sch_setting->lastname); ?></a></h4>
                                    <h5 class="widget-user-desc mb5"><?php echo $this->lang->line('admission_no'); ?> <span class="text-aqua"><?php echo $sibling_value->admission_no; ?></span></h5>
                                    <?php if ($sch_setting->roll_no) { ?>
                                        <h5 class="widget-user-desc"><?php echo $this->lang->line('roll_number'); ?> <span class="text-aqua"><?php echo $sibling_value->roll_no; ?></h5>
                                    <?php } ?>
                                </div>
                                <div class="box-body pt0">
                                    <div class="no-padding">
                                        <ul class="list-group list-group-unbordered">
                                            <li class="list-group-item">
                                                <b><?php echo $this->lang->line('class'); ?></b> <a class="pull-right text-aqua"><?php echo $sibling_value->class; ?></a>
                                            </li>
                                            <li class="list-group-item">
                                                <b><?php echo $this->lang->line('section'); ?></b> <a class="pull-right text-aqua"><?php echo $sibling_value->section; ?></a>
                                            </li>
                                            <li class="list-group-item listnoback">
                                                <b><?php echo $this->lang->line('gender'); ?></b> <a class="pull-right text-aqua"><?php echo $this->lang->line(strtolower($sibling_value->gender)); ?></a>
                                            </li>
                                            <?php if ($sibling_value->rte) { ?>
                                                <li class="list-group-item listnoback">
                                                    <b><?php echo $this->lang->line('rte'); ?></b> <a class="pull-right text-aqua">
                                                        <?php echo $this->lang->line(strtolower($sibling_value->rte)); ?></a>
                                                </li>
                                            <?php } ?>
                                            <?php
                                            if ($sch_setting->student_barcode == 1) {
                                            ?>
                                                <li class="list-group-item listnoback">
                                                    <b><?php echo $this->lang->line('barcode'); ?></b>
                                                    <?php if (file_exists("./uploads/student_id_card/barcodes/" . $sibling_value->id . ".png")) { ?>
                                                        <a class="pull-right text-aqua">
                                                            <img class="h-36" src="<?php echo $this->media_storage->getImageURL('uploads/student_id_card/barcodes/' . $sibling_value->id . ".png"); ?>" width="auto" height="auto" /></a>
                                                    <?php } ?>
                                                </li>
                                            <?php }
                                            if ($sch_setting->student_barcode == 1) { ?>
                                                <li class="list-group-item listnoback">
                                                    <b><?php echo $this->lang->line('qrcode'); ?></b>
                                                    <?php if (file_exists("./uploads/student_id_card/qrcode/" . $sibling_value->id . ".png")) { ?>
                                                        <a class="pull-right text-aqua" href="<?php echo $this->media_storage->getImageURL('uploads/student_id_card/qrcode/' . $sibling_value->id . '.png'); ?>" target="_blank">
                                                            <img class="h-50 qrcodeimg" src="<?php echo $this->media_storage->getImageURL('uploads/student_id_card/qrcode/' . $sibling_value->id . ".png"); ?>" width="auto" height="auto" /></a>
                                                    <?php } ?>
                                                </li>
                                            <?php }
                                            ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                <?php
                }
                ?>
            </div>
            <div class="col-lg-9 col-md-8 col-sm-12">
                <div class="nav-tabs-custom theme-shadow">
                    <ul class="nav nav-tabs">
                        <li class="active"><a href="#activity" data-toggle="tab" aria-expanded="true"><?php echo $this->lang->line('profile'); ?></a></li>
                        <?php
                        if ($this->module_lib->hasActive('fees_collection')) {
                            if (($this->rbac->hasPrivilege('collect_fees', 'can_view') ||
                                $this->rbac->hasPrivilege('search_fees_payment', 'can_view') ||
                                $this->rbac->hasPrivilege('search_due_fees', 'can_view') ||
                                $this->rbac->hasPrivilege('fees_statement', 'can_view') ||
                                $this->rbac->hasPrivilege('balance_fees_report', 'can_view') ||
                                $this->rbac->hasPrivilege('fees_carry_forward', 'can_view') ||
                                $this->rbac->hasPrivilege('fees_master', 'can_view') ||
                                $this->rbac->hasPrivilege('fees_group', 'can_view') ||
                                $this->rbac->hasPrivilege('fees_type', 'can_view') ||
                                $this->rbac->hasPrivilege('fees_discount', 'can_view') ||
                                $this->rbac->hasPrivilege('accountants', 'can_view') ||
                                $this->rbac->hasPrivilege('student_timeline', 'can_view')
                            )) {
                        ?>
                                <li class=""><a href="#fee" data-toggle="tab" aria-expanded="true"><?php echo $this->lang->line('fees'); ?></a></li>
                        <?php
                            }
                        }
                        ?>
                        <?php if ($this->module_lib->hasActive('examination')) { ?>
                            <li><a href="#exam" data-toggle="tab" aria-expanded="true"><?php echo $this->lang->line('exam'); ?></a></li>
                        <?php } ?>
                        <?php
                        if ($this->module_lib->hasModule('cbseexam')) {
                        ?>
                            <li class=""><a href="#cbseexam" data-toggle="tab" aria-expanded="true"><?php echo $this->lang->line('cbse_exam'); ?></a></li>
                        <?php
                        }
                        ?>
                        <?php if ($this->module_lib->hasActive('student_attendance')) {
                            if (!$sch_setting->attendence_type) {
                        ?>
                                <li class=""><a href="#attendance" data-toggle="tab" aria-expanded="true"><?php echo $this->lang->line('attendance'); ?></a>
                                </li>
                        <?php
                            }
                        }
                        ?>
                        <?php if ($sch_setting->upload_documents) {
                        ?>
                            <li class=""><a href="#documents" data-toggle="tab" aria-expanded="true"><?php echo $this->lang->line('documents'); ?></a></li>
                        <?php
                        } ?>
                        <?php if ($this->rbac->hasPrivilege('student_timeline', 'can_view')) { ?>
                            <li class=""><a href="#timelineh" data-toggle="tab" aria-expanded="true"><?php echo $this->lang->line('timeline') ?></a></li>
                        <?php } ?>
                        <?php if ($this->module_lib->hasActive('examination')) { ?>
                            <li class=""><a href="#download_marksheet" data-toggle="tab" aria-expanded="true"><?php echo !empty($this->lang->line('download_marksheet')) ? $this->lang->line('download_marksheet') : 'Download Marksheet'; ?></a></li>
                        <?php } ?>
                        <?php
                        if ($this->module_lib->hasModule('behaviour_records')) {
                            if ($this->rbac->hasPrivilege('behaviour_records_assign_incident', 'can_view')) {
                        ?>
                                <li class=""><a href="#incident" data-toggle="tab" aria-expanded="true"><?php echo $this->lang->line('student_behaviour'); ?></a></li>
                        <?php
                            }
                        }
                        ?>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="activity">
                            <div class="tshadow mb25 bozero">
                                <div class="table-responsive around10 pt0">
                                    <table class="table3 table-hover table-striped tmb0">
                                        <tbody>
                                            <?php if ($sch_setting->admission_date) {
                                            ?>
                                                <tr>
                                                    <td width="35%"><?php echo $this->lang->line('admission_date'); ?></td>
                                                    <td class="col-md-5">
                                                        <?php
                                                        if (!empty($student['admission_date'])) {
                                                            echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat(date("Y-m-d", strtotime($student['admission_date']))));
                                                        }
                                                        ?></td>
                                                </tr>
                                            <?php } ?>
                                            <tr>
                                                <td><?php echo $this->lang->line('date_of_birth'); ?></td>
                                                <td><?php
                                                    if (!empty($student['dob']) && $student['dob'] != '0000-00-00') {
                                                        echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['dob']));
                                                    }
                                                    ?></td>
                                            </tr>
                                            <?php if ($sch_setting->category) {
                                            ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('category'); ?></td>
                                                    <td>
                                                        <?php
                                                        foreach ($category_list as $value) {
                                                            if ($student['category_id'] == $value['id']) {
                                                                echo $value['category'];
                                                            }
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->mobile_no) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('mobile_number'); ?></td>
                                                    <td><?php echo $student['mobileno']; ?></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->cast) {
                                            ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('caste'); ?></td>
                                                    <td><?php echo $student['cast']; ?></td>
                                                </tr>
                                            <?php
                                            }
                                            if ($sch_setting->religion) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('religion'); ?></td>
                                                    <td><?php echo $student['religion']; ?></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->student_email) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('email'); ?></td>
                                                    <td><?php echo $student['email']; ?></td>
                                                </tr>
                                            <?php }
                                            ?>
                                            <?php
                                            $cutom_fields_data = get_custom_table_values($student['id'], 'students');
                                            if (!empty($cutom_fields_data)) {
                                                foreach ($cutom_fields_data as $field_key => $field_value) {
                                            ?>
                                                    <tr>
                                                        <td><?php echo $field_value->name; ?></td>
                                                        <td>
                                                            <?php
                                                            if (is_string($field_value->field_value) && is_array(json_decode($field_value->field_value, true)) && (json_last_error() == JSON_ERROR_NONE)) {
                                                                $field_array = json_decode($field_value->field_value);
                                                                echo "<ul class='student_custom_field'>";
                                                                foreach ($field_array as $each_key => $each_value) {
                                                                    echo "<li>" . $each_value . "</li>";
                                                                }
                                                                echo "</ul>";
                                                            } else {
                                                                $display_field = $field_value->field_value;
                                                                if ($field_value->type == "link") {
                                                                    $display_field = "<a href=" . $field_value->field_value . " target='_blank'>" . $field_value->field_value . "</a>";
                                                                }
                                                                echo $display_field;
                                                            }
                                                            ?>
                                                        </td>
                                                    </tr>
                                                <?php
                                                }
                                            }
                                            if ($sch_setting->student_note) {
                                                ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('note'); ?></td>
                                                    <td><?php echo $student['note']; ?></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tshadow mb25 bozero">
                                <h3 class="pagetitleh2"><?php echo $this->lang->line('address'); ?></h3>
                                <div class="table-responsive around10 pt0">
                                    <table class="table3 table-hover table-striped tmb0">
                                        <tbody>
                                            <?php if ($sch_setting->current_address) { ?>
                                                <tr>
                                                    <td width="35%"><?php echo $this->lang->line('current_address'); ?></td>
                                                    <td class="col-md-5"><?php echo $student['current_address']; ?></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->permanent_address) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('permanent_address'); ?></td>
                                                    <td><?php echo $student['permanent_address']; ?></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tshadow mb25 bozero">
                                <?php if (($sch_setting->father_name) || ($sch_setting->father_phone) || ($sch_setting->father_occupation) || ($sch_setting->father_pic) || ($sch_setting->mother_name) || ($sch_setting->mother_phone) || ($sch_setting->mother_occupation) || ($sch_setting->mother_pic) || ($sch_setting->guardian_name) || ($sch_setting->guardian_occupation) || ($sch_setting->guardian_relation) || ($sch_setting->guardian_phone) || ($sch_setting->guardian_email) || ($sch_setting->guardian_pic) || ($sch_setting->guardian_address)) {
                                ?>
                                    <h3 class="pagetitleh2"><?php echo $this->lang->line('parent_guardian_detail'); ?> </h3>
                                    <div class="table-responsive around10 pt10">
                                        <table class="table3 table-hover table-striped tmb0">
                                            <?php if ($sch_setting->father_name) {
                                            ?>
                                                <tr>
                                                    <td width="35%"><?php echo $this->lang->line('father_name'); ?></td>
                                                    <td class="col-md-5"><?php echo $student['father_name']; ?></td>
                                                    <td rowspan="3"><img class="profile-user-img img-responsive img-rounded" src="<?php
                                                                                                                                    if (!empty($student["father_pic"])) {
                                                                                                                                        echo $this->media_storage->getImageURL($student["father_pic"]);
                                                                                                                                    } else {
                                                                                                                                        echo $this->media_storage->getImageURL("uploads/student_images/no_image.png");
                                                                                                                                    }
                                                                                                                                    ?>"></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->father_phone) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('father_phone'); ?></td>
                                                    <td><?php echo $student['father_phone']; ?></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->father_occupation) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('father_occupation'); ?></td>
                                                    <td><?php echo $student['father_occupation']; ?></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->mother_name) {
                                            ?>
                                                <tr class="bordertop">
                                                    <td><?php echo $this->lang->line('mother_name'); ?></td>
                                                    <td><?php echo $student['mother_name']; ?></td>
                                                    <td rowspan="3"><img class="profile-user-img img-responsive img-rounded" src="<?php
                                                                                                                                    if (!empty($student["mother_pic"])) {
                                                                                                                                        echo $this->media_storage->getImageURL($student["mother_pic"]);
                                                                                                                                    } else {
                                                                                                                                        echo $this->media_storage->getImageURL("uploads/student_images/no_image.png");
                                                                                                                                    }
                                                                                                                                    ?>"></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->mother_phone) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('mother_phone'); ?></td>
                                                    <td><?php echo $student['mother_phone']; ?></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->mother_occupation) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('mother_occupation'); ?></td>
                                                    <td><?php echo $student['mother_occupation']; ?></td>
                                                </tr>
                                            <?php } ?>
                                            <tr class="bordertop">
                                                <td><?php if ($sch_setting->guardian_name) { ?><?php echo $this->lang->line('guardian_name');
                                                                                            } ?></td>
                                                <td><?php if ($sch_setting->guardian_name) { ?><?php echo $student['guardian_name'];
                                                                                            } ?></td>
                                                <td rowspan="3">
                                                    <?php if ($sch_setting->guardian_pic) {
                                                    ?><img class="profile-user-img img-responsive img-rounded" src="<?php
                                                                                                                    if (!empty($student["guardian_pic"])) {
                                                                                                                        echo $this->media_storage->getImageURL($student["guardian_pic"]);
                                                                                                                    } else {
                                                                                                                        echo $this->media_storage->getImageURL("uploads/student_images/no_image.png");
                                                                                                                    }
                                                                                                                    ?>"> <?php } ?></td>
                                            </tr>
                                            <?php if ($sch_setting->guardian_email) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('guardian_email'); ?></td>
                                                    <td><?php echo $student['guardian_email']; ?></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->guardian_relation) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('guardian_relation'); ?></td>
                                                    <td><?php echo $student['guardian_relation']; ?></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->guardian_phone) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('guardian_phone'); ?></td>
                                                    <td><?php echo $student['guardian_phone']; ?></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->guardian_occupation) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('guardian_occupation'); ?></td>
                                                    <td><?php echo $student['guardian_occupation']; ?></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->guardian_address) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('guardian_address'); ?></td>
                                                    <td><?php echo $student['guardian_address']; ?></td>
                                                </tr>
                                            <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php } ?>
                            </div>
                            <?php if ($sch_setting->route_list) {
                            ?>
                                <?php
                                if ($this->module_lib->hasActive('transport')) {
                                    if ($student['pickup_point_name'] != '') {
                                ?>
                                        <div class="tshadow mb25  bozero">
                                            <h3 class="pagetitleh2"><?php echo $this->lang->line('route_details'); ?></h3>
                                            <div class="table-responsive around10 pt0">
                                                <table class="table3 table-hover table-striped tmb0">
                                                    <tbody>
                                                        <tr>
                                                            <td width="35%"><?php echo $this->lang->line('pick_up_point'); ?></td>
                                                            <td class="col-md-5"><?php echo $student['pickup_point_name']; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td><?php echo $this->lang->line('route'); ?></td>
                                                            <td><?php echo $student['route_title']; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td><?php echo $this->lang->line('vehicle_number'); ?></td>
                                                            <td><?php echo $student['vehicle_no']; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td><?php echo $this->lang->line('driver_name'); ?></td>
                                                            <td><?php echo $student['driver_name']; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td><?php echo $this->lang->line('driver_contact'); ?></td>
                                                            <td><?php echo $student['driver_contact']; ?></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                            <?php
                                    }
                                }
                            }
                            ?>
                            <?php if ($sch_setting->hostel_id) {
                                if ($this->module_lib->hasActive('hostel')) {
                                    if ($student['hostel_room_id'] != 0) {
                            ?>
                                        <div class="tshadow mb25  bozero">
                                            <h3 class="pagetitleh2"><?php echo $this->lang->line('hostel_details'); ?></h3>
                                            <div class="table-responsive around10 pt0">
                                                <table class="table3 table-hover table-striped tmb0">
                                                    <tbody>
                                                        <tr>
                                                            <td width="35%"><?php echo $this->lang->line('hostel'); ?></td>
                                                            <td><?php echo $student['hostel_name']; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td><?php echo $this->lang->line('room_no'); ?></td>
                                                            <td><?php echo $student['room_no']; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td><?php echo $this->lang->line('room_type'); ?></td>
                                                            <td><?php echo $student['room_type']; ?></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                            <?php
                                    }
                                }
                            }
                            ?>
                            <div class="tshadow mb25  bozero">
                                <h3 class="pagetitleh2"><?php echo $this->lang->line('miscellaneous_details'); ?></h3>
                                <div class="table-responsive around10 pt0">
                                    <table class="table3 table-hover table-striped tmb0">
                                        <tbody>
                                            <?php if ($sch_setting->is_blood_group) { ?>
                                                <tr>
                                                    <td width="35%"><?php echo $this->lang->line('blood_group'); ?></td>
                                                    <td class="col-md-5"><?php echo $student['blood_group']; ?></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->is_student_house) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('house'); ?></td>
                                                    <td><?php echo $student['house_name']; ?></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->student_height) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('height'); ?></td>
                                                    <td><?php echo $student['height']; ?></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->student_weight) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('weight'); ?></td>
                                                    <td><?php echo $student['weight']; ?></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->measurement_date) {
                                            ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('measurement_date'); ?></td>
                                                    <td><?php
                                                        if (!empty($student['measurement_date']) && $student['measurement_date'] != '0000-00-00') {
                                                            echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['measurement_date']));
                                                        }
                                                        ?></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->previous_school_details) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('previous_school_details'); ?></td>
                                                    <td><?php echo $student['previous_school']; ?></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->national_identification_no) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('national_identification_number'); ?></td>
                                                    <td class="col-md-5"><?php echo $student['adhar_no']; ?></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->local_identification_no) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('local_identification_number'); ?></td>
                                                    <td><?php echo $student['samagra_id']; ?></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->bank_account_no) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('bank_account_number'); ?></td>
                                                    <td><?php echo $student['bank_account_no']; ?></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->ifsc_code) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('bank_name'); ?></td>
                                                    <td><?php echo $student['bank_name']; ?></td>
                                                </tr>
                                            <?php }
                                            if ($sch_setting->ifsc_code) { ?>
                                                <tr>
                                                    <td><?php echo $this->lang->line('ifsc_code'); ?></td>
                                                    <td><?php echo $student['ifsc_code']; ?></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <?php if ($this->module_lib->hasModule('behaviour_records')) {
                        ?>
                            <div class="tab-pane" id="incident">
                                <div class="no-border table-responsive overflow-visible-lg">
                                    <div class="download_label"><?php echo $this->lang->line('student_behaviour'); ?></div>
                                    <table class="table table-striped table-bordered table-hover example">
                                        <thead>
                                            <tr>
                                                <th><?php echo $this->lang->line('title'); ?></th>
                                                <th><?php echo $this->lang->line('point'); ?></th>
                                                <th><?php echo $this->lang->line('date'); ?></th>
                                                <th><?php echo $this->lang->line('description'); ?></th>
                                                <th><?php echo $this->lang->line('assign_by'); ?></th>
                                                <th class="noExport"><?php echo $this->lang->line('action'); ?></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($assignstudent)) {
                                                foreach ($assignstudent as $assignstudent_value) {
                                                    $staff_id = '';
                                                    if ($assignstudent_value['staff_employee_id'] != "") {
                                                        $staff_id = ' (' . $assignstudent_value['staff_employee_id'] . ')';
                                                    }
                                                    $pointclass = '';
                                                    if ($assignstudent_value['point'] < 0) {
                                                        $pointclass = 'danger';
                                                    }
                                            ?>
                                                    <tr class="<?php echo $pointclass; ?>">
                                                        <td><?php echo $assignstudent_value['title'] ?></td>
                                                        <td><?php echo $assignstudent_value['point'] ?></td>
                                                        <td><?php echo $this->customlib->dateformat($assignstudent_value['created_at']) ?></td>
                                                        <td width="40%"> <?php echo $assignstudent_value['description'] ?></td>
                                                        <td> <?php
                                                                if ($superadmin_visible == 'disabled') {
                                                                    if ($staffrole->id == 7) {
                                                                        echo $assignstudent_value['staff_name'] . ' ' . $assignstudent_value['staff_surname'] . $staff_id;
                                                                    } elseif ($assignstudent_value['role_id'] != 7) {
                                                                        echo $assignstudent_value['staff_name'] . ' ' . $assignstudent_value['staff_surname'] . $staff_id;
                                                                    }
                                                                } else {
                                                                    echo $assignstudent_value['staff_name'] . ' ' . $assignstudent_value['staff_surname'] . $staff_id;
                                                                }
                                                                ?></td>
                                                        <td>
                                                            <a class="btn btn-default  btn-xs comments relative overflow-inherit" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo $this->lang->line('comment'); ?>" data-record-id="<?php echo $assignstudent_value['id'] ?>">
                                                                <?php if ($assignstudent_value['totalcomments']['totalcomments'] != '0') { ?><span class="comment-badges"><?php echo $assignstudent_value['totalcomments']['totalcomments']; ?></span><?php } ?><i class="fa fa-comment"></i> </a>
                                                        </td>
                                                    </tr>
                                            <?php
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php } ?>
                        <?php
                        if ($this->module_lib->hasModule('cbseexam')) {  ?>
                            <div class="tab-pane" id="cbseexam">
                                <div class="dt-buttons btn-group pull-right miusDM42">
                                    <a class="btn btn-default btn-xs dt-button no_print border0" id="print" data-toggle="tooltip" data-placement="bottom" title="Print" onclick="printDivCbse()"><i class="fa fa-print"></i></a>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <?php
                                        if (!empty($exams)) {
                                            foreach ($exams as $exam_key => $exam_value) {
                                                $total_marks = 0;
                                                $total_max_marks = 0;
                                        ?>
                                                <div class="shadow-sm mb30">
                                                    <h3 class="pagetitleh2 mt10 border-b-none pl-5"><?php echo  $exam_value->name; ?></h3>
                                                    <div class="table-responsive">
                                                        <?php
                                                        if (!empty($exam_value->subjects)) {
                                                        ?>
                                                            <table class="table table-bordered table-b mb0">
                                                                <tbody>
                                                                    <tr>
                                                                        <td class="bolds">
                                                                            <?php echo $this->lang->line('subject'); ?>
                                                                        </td>
                                                                        <?php
                                                                        foreach ($exam_value->exam_assessments as $exam_assessment_key => $exam_assessment_value) {
                                                                        ?>
                                                                            <td class="text-center bolds">
                                                                                <?php $assessment_code = ($exam_assessment_value->code == "") ? "" : " (" . $exam_assessment_value->code . ")"; ?>
                                                                                <?php echo $exam_assessment_value->name . $assessment_code; ?>
                                                                                <br />
                                                                                (<?php echo $this->lang->line('max'); ?> <?php echo $exam_assessment_value->maximum_marks; ?>)
                                                                            </td>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                        <td class="bolds">
                                                                            <?php echo $this->lang->line('total'); ?>
                                                                        </td>
                                                                    </tr>
                                                                    <?php
                                                                    foreach ($exam_value->subjects as $subject_key => $subject_value) {
                                                                        $subject_total = 0;
                                                                    ?>
                                                                        <tr>
                                                                            <td>
                                                                                <?php $subject_code = ($subject_value->subject_code == "") ? "" : " (" . $subject_value->subject_code . ")"; ?>
                                                                                <?php echo $subject_value->subject_name . $subject_code; ?>
                                                                            </td>
                                                                            <?php
                                                                            foreach ($exam_value->exam_assessments as $exam_assessment_key => $exam_assessment_value) {
                                                                            ?>
                                                                                <td class="text-center">
                                                                                    <?php
                                                                                    $assessment_exists =  find_subject_assessment_exists($exam_value->exam_subject_assessments, $subject_value->id, $exam_assessment_value->id);
                                                                                    if ($assessment_exists) {
                                                                                        $assessment_array = findAssessmentValue($subject_value->subject_id, $exam_assessment_value->id, $exam_value);
                                                                                        echo ($assessment_array['is_absent']) ? $this->lang->line('abs') : $assessment_array['marks'];
                                                                                        if ($assessment_array['marks'] == "N/A") {
                                                                                            $assessment_array['marks'] = 0;
                                                                                        }
                                                                                        $subject_total += $assessment_array['marks'];
                                                                                        $total_max_marks += $assessment_array['maximum_marks'];
                                                                                        $total_marks += $assessment_array['marks'];
                                                                                    } else {
                                                                                        echo "<b>xx</b>";
                                                                                    }
                                                                                    ?>
                                                                                </td>
                                                                            <?php
                                                                            }
                                                                            ?>
                                                                            <td class="bolds">
                                                                                <?php echo  two_digit_float($subject_total); ?>
                                                                            </td>
                                                                        </tr>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </tbody>
                                                            </table>
                                                        <?php
                                                        }
                                                        if ($total_max_marks > 0) {
                                                            $exam_percentage = getPercent($total_max_marks, $total_marks);
                                                        } else {
                                                            $exam_percentage = 0;
                                                        }
                                                        ?>
                                                        <table class="table table-bordered table-b mb0 bg-gray-light">
                                                            <tr>
                                                                <td class="bolds"><?php echo $this->lang->line('total_marks'); ?> : <?php echo $total_marks . "/" . $total_max_marks; ?></td>
                                                                <td class="bolds"><?php echo $this->lang->line('percentage'); ?> (%) : <?php echo $exam_percentage; ?></td>
                                                                <td class="bolds"><?php echo $this->lang->line('grade'); ?> : <?php echo getGrade($exam_value->grades, $exam_percentage); ?></td>
                                                                <td class="bolds"><?php echo $this->lang->line('rank'); ?> : <?php echo $exam_value->rank; ?></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            <?php
                                            }
                                        } else {
                                            ?>
                                            <div class="alert alert-info">
                                                <?php echo $this->lang->line('no_exam_assigned'); ?>
                                            </div>
                                        <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                        <div class="tab-pane" id="fee">
                            <?php
                            if (empty($student_due_fee) && empty($student_discount_fee) && empty($transport_fees)) {
                            ?>
                                <div class="alert alert-danger">
                                    <?php echo $this->lang->line('no_record_found'); ?>
                                </div>
                            <?php
                            } else {
                            ?>
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped">
                                        <thead>
                                            <tr>
                                                <th><?php echo $this->lang->line('fees'); ?></th>
                                                <th class="text text-left"><?php echo $this->lang->line('due_date'); ?></th>
                                                <th class="text text-left"><?php echo $this->lang->line('status'); ?></th>
                                                <th class="text text-right"><?php echo $this->lang->line('amount'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                                <th class="text text-left"><?php echo $this->lang->line('payment_id'); ?></th>
                                                <th class="text text-left"><?php echo $this->lang->line('mode'); ?></th>
                                                <th class="text text-left"><?php echo $this->lang->line('date'); ?></th>
                                                <th class="text text-right"><?php echo $this->lang->line('discount'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                                <th class="text text-right"><?php echo $this->lang->line('fine'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                                <th class="text text-right"><?php echo $this->lang->line('paid'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                                <th class="text text-right"><?php echo $this->lang->line('balance'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $total_amount           = 0;
                                            $total_deposite_amount  = 0;
                                            $total_fine_amount      = 0;
                                            $total_discount_amount  = 0;
                                            $total_balance_amount   = 0;
                                            $alot_fee_discount      = 0;
                                            $total_fees_fine_amount = 0;
                                            foreach ($student_due_fee as $key => $fee) {
                                                foreach ($fee->fees as $fee_key => $fee_value) {
                                                    $fee_paid          = 0;
                                                    $fee_discount      = 0;
                                                    $fee_fine          = 0;
                                                    $alot_fee_discount = 0;
                                                    $fees_fine_amount = 0;
                                                    if (!empty($fee_value->amount_detail)) {
                                                        $fee_deposits = json_decode(($fee_value->amount_detail));
                                                        foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                            $fee_paid     = $fee_paid + $fee_deposits_value->amount;
                                                            $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                                                            $fee_fine     = $fee_fine + $fee_deposits_value->amount_fine;
                                                        }
                                                    }
                                                    $total_amount           = $total_amount + $fee_value->amount;
                                                    $total_discount_amount  = $total_discount_amount + $fee_discount;
                                                    $total_deposite_amount  = $total_deposite_amount + $fee_paid;
                                                    $total_fine_amount      = $total_fine_amount + $fee_fine;
                                                    $feetype_balance        = $fee_value->amount - ($fee_paid + $fee_discount);
                                                    if ($feetype_balance < 0) {
                                                        $feetype_balance = 0;
                                                    }
                                                    $total_balance_amount   = $total_balance_amount + $feetype_balance;
                                            ?>
                                                    <?php if ($fee_value->due_date) {
                                                        if ($feetype_balance > 0 && strtotime($fee_value->due_date) < strtotime(date('Y-m-d'))) {
                                                    ?>
                                                            <tr class="danger font12">
                                                            <?php
                                                        } else {
                                                            ?>
                                                            <tr class="dark-gray">
                                                        <?php
                                                        }
                                                    }
                                                        ?>
                                                        <td>
                                                            <?php
                                                            if ($fee_value->is_system) {
                                                                echo $this->lang->line($fee_value->type) . " (" . $this->lang->line($fee_value->code) . ")";
                                                            } else {
                                                                echo $fee_value->type . " (" . $fee_value->code . ")";
                                                            }
                                                            ?>
                                                        </td>
                                                        <td class="text text-left">
                                                            <?php
                                                            if ($fee_value->due_date != "0000-00-00" && $fee_value->due_date) {
                                                                echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_value->due_date));
                                                            }
                                                            ?>
                                                        </td>
                                                        <td class="text text-left">
                                                            <?php
                                                            if ($feetype_balance == 0) {
                                                            ?><span class="label label-success"><?php echo $this->lang->line('paid'); ?></span><?php
                                                                                                                                            } else if (!empty($fee_value->amount_detail)) {
                                                                                                                                                ?><span class="label label-warning"><?php echo $this->lang->line('partial'); ?></span><?php
                                                                                                                                                                                                                                    } else {
                                                                                                                                                                                                                                        ?><span class="label label-danger"><?php echo $this->lang->line('unpaid'); ?></span><?php
                                                                                                                                                                                                                                                                                                                        }
                                                                                                                                                                                                                                                                                                                            ?>
                                                        </td>
                                                        <td class="text text-right"><?php echo amountFormat($fee_value->amount);
                                                                                    if (($fee_value->due_date != "0000-00-00" && $fee_value->due_date != null) && (strtotime($fee_value->due_date) < strtotime(date('Y-m-d')))) {
                                                                                        if ($fee_value->fine_type == 'cumulative') {
                                                                                            $date1 = date_create("$fee_value->due_date");
                                                                                            $date2 = date_create(date('Y-m-d'));
                                                                                            $diff = date_diff($date1, $date2);
                                                                                            $due_days = $diff->format("%a");
                                                                                            if ($this->customlib->get_cumulative_fine_amount($fee_value->fee_groups_feetype_id, $due_days)) {
                                                                                                $due_fine_amount = $this->customlib->get_cumulative_fine_amount($fee_value->fee_groups_feetype_id, $due_days);
                                                                                            } else {
                                                                                                $due_fine_amount = 0;
                                                                                            }
                                                                                            $fees_fine_amount       = $due_fine_amount;
                                                                                            $total_fees_fine_amount = $total_fees_fine_amount + $due_fine_amount;
                                                                                        } else if ($fee_value->fine_type == 'fix' || $fee_value->fine_type == 'percentage') {
                                                                                            $fees_fine_amount       = $fee_value->fine_amount;
                                                                                            $total_fees_fine_amount = $total_fees_fine_amount + $fee_value->fine_amount;
                                                                                        }
                                                                                    ?>
                                                                <span data-toggle="popover" class="text text-danger detail_popover"><?php echo " + " . amountFormat($fees_fine_amount); ?></span>
                                                                <div class="fee_detail_popover" style="display: none">
                                                                    <?php if ($fees_fine_amount != "") { ?>
                                                                        <p class="text text-danger"><?php echo $this->lang->line('fine'); ?></p>
                                                                    <?php } ?>
                                                                </div>
                                                            <?php } ?>
                                                        </td>
                                                        <td class="text text-left"></td>
                                                        <td class="text text-left"></td>
                                                        <td class="text text-left"></td>
                                                        <td class="text text-right"><?php echo amountFormat($fee_discount); ?></td>
                                                        <td class="text text-right"><?php echo amountFormat($fee_fine); ?></td>
                                                        <td class="text text-right"><?php echo amountFormat($fee_paid); ?></td>
                                                        <td class="text text-right"><?php
                                                                                    if ($feetype_balance > 0) {
                                                                                        echo amountFormat($feetype_balance);
                                                                                    }
                                                                                    ?>
                                                        </td>
                                                            </tr>
                                                            <?php
                                                            if (!empty($fee_value->amount_detail)) {
                                                                $fee_deposits = json_decode(($fee_value->amount_detail));
                                                                foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                            ?>
                                                                    <tr class="white-td">
                                                                        <td class="text-left"></td>
                                                                        <td class="text-left"></td>
                                                                        <td class="text-left"></td>
                                                                        <td class="text-right"><img src="<?php echo base_url(); ?>backend/images/table-arrow.png" alt="" /></td>
                                                                        <td class="text text-left">
                                                                            <a href="#" data-toggle="popover" class="detail_popover"> <?php echo $fee_value->student_fees_deposite_id . "/" . $fee_deposits_value->inv_no; ?></a>
                                                                            <div class="fee_detail_popover" style="display: none">
                                                                                <?php if ($fee_deposits_value->description == "") { ?>
                                                                                    <p class="text text-danger"><?php echo $this->lang->line('no_description'); ?></p>
                                                                                <?php } else { ?>
                                                                                    <p class="text text-info"><?php echo $fee_deposits_value->description; ?></p>
                                                                                <?php } ?>
                                                                            </div>
                                                                        </td>
                                                                        <td class="text text-left"><?php echo $this->lang->line(strtolower($fee_deposits_value->payment_mode)); ?></td>
                                                                        <td class="text text-center">
                                                                            <?php
                                                                            if (($fee_deposits_value->date != "0000-00-00" && $fee_deposits_value->date != null)) {
                                                                                echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_deposits_value->date));
                                                                            }
                                                                            ?>
                                                                        </td>
                                                                        <td class="text text-right"><?php echo amountFormat($fee_deposits_value->amount_discount); ?></td>
                                                                        <td class="text text-right"><?php echo amountFormat($fee_deposits_value->amount_fine); ?></td>
                                                                        <td class="text text-right"><?php echo amountFormat($fee_deposits_value->amount); ?></td>
                                                                        <td></td>
                                                                    </tr>
                                                            <?php
                                                                }
                                                            }
                                                            ?>
                                                    <?php
                                                }
                                            }
                                                    ?>
                                                    <?php
                                                    if (!empty($transport_fees)) {
                                                        foreach ($transport_fees as $transport_fee_key => $transport_fee_value) {
                                                            $fee_paid         = 0;
                                                            $fee_discount     = 0;
                                                            $fee_fine         = 0;
                                                            $fees_fine_amount = 0;
                                                            $feetype_balance  = 0;
                                                            if (!empty($transport_fee_value->amount_detail)) {
                                                                $fee_deposits = json_decode(($transport_fee_value->amount_detail));
                                                                foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                                    $fee_paid     = $fee_paid + $fee_deposits_value->amount;
                                                                    $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                                                                    $fee_fine     = $fee_fine + $fee_deposits_value->amount_fine;
                                                                }
                                                            }
                                                            $feetype_balance = $transport_fee_value->fees - ($fee_paid + $fee_discount);
                                                            if (($transport_fee_value->due_date != "0000-00-00" && $transport_fee_value->due_date != null) && (strtotime($transport_fee_value->due_date) < strtotime(date('Y-m-d')))) {
                                                                $fees_fine_amount       = is_null($transport_fee_value->fine_percentage) ? $transport_fee_value->fine_amount : percentageAmount($transport_fee_value->fees, $transport_fee_value->fine_percentage);
                                                                $total_fees_fine_amount = $total_fees_fine_amount + $fees_fine_amount;
                                                            }
                                                            $total_amount += $transport_fee_value->fees;
                                                            $total_discount_amount += $fee_discount;
                                                            $total_deposite_amount += $fee_paid;
                                                            $total_fine_amount += $fee_fine;
                                                            $total_balance_amount += $feetype_balance;
                                                            if (strtotime($transport_fee_value->due_date) < strtotime(date('Y-m-d'))) {
                                                    ?>
                                                                <tr class="danger font12">
                                                                <?php
                                                            } else {
                                                                ?>
                                                                <tr class="dark-gray">
                                                                <?php
                                                            }
                                                                ?>
                                                                <td align="left"><?php echo $this->lang->line('transport_fees') . " (" . $this->lang->line(strtolower($transport_fee_value->month)) . ")"; ?></td>
                                                                <td align="left" class="text text-left"><?php echo $this->customlib->dateformat($transport_fee_value->due_date); ?></td>
                                                                <td align="left" class="text text-left width85">
                                                                    <?php
                                                                    if ($feetype_balance == 0) {
                                                                    ?><span class="label label-success"><?php echo $this->lang->line('paid'); ?></span><?php
                                                                                                                                                    } else if (!empty($transport_fee_value->amount_detail)) {
                                                                                                                                                        ?><span class="label label-warning"><?php echo $this->lang->line('partial'); ?></span><?php
                                                                                                                                                                                                                                            } else {
                                                                                                                                                                                                                                                ?><span class="label label-danger"><?php echo $this->lang->line('unpaid'); ?></span><?php
                                                                                                                                                                                                                                                                                                                                }
                                                                                                                                                                                                                                                                                                                                    ?>
                                                                </td>
                                                                <td class="text text-right"><?php echo amountFormat($transport_fee_value->fees);
                                                                                            if (($transport_fee_value->due_date != "0000-00-00" && $transport_fee_value->due_date != null) && (strtotime($transport_fee_value->due_date) < strtotime(date('Y-m-d')))) {
                                                                                                $tr_fine_amount = $transport_fee_value->fine_amount;
                                                                                                if ($transport_fee_value->fine_type != "" && $transport_fee_value->fine_type == "percentage") {
                                                                                                    $tr_fine_amount = percentageAmount($transport_fee_value->fees, $transport_fee_value->fine_percentage);
                                                                                                }
                                                                                            ?>
                                                                        <span data-toggle="popover" class="text text-danger detail_popover"><?php echo " + " . amountFormat($tr_fine_amount); ?></span>
                                                                        <div class="fee_detail_popover" style="display: none">
                                                                            <p class="text text-danger"><?php echo $this->lang->line('fine'); ?></p>
                                                                        </div>
                                                                    <?php } ?>
                                                                </td>
                                                                <td class="text text-left"></td>
                                                                <td class="text text-left"></td>
                                                                <td class="text text-left"></td>
                                                                <td class="text text-right"><?php echo amountFormat($fee_discount); ?></td>
                                                                <td class="text text-right"><?php echo amountFormat($fee_fine); ?></td>
                                                                <td class="text text-right"><?php echo amountFormat($fee_paid); ?></td>
                                                                <td class="text text-right"><?php
                                                                                            if ($feetype_balance > 0) {
                                                                                                echo amountFormat($feetype_balance);
                                                                                            }
                                                                                            ?>
                                                                </td>
                                                                </tr>
                                                                <?php
                                                                if (!empty($transport_fee_value->amount_detail)) {
                                                                    $fee_deposits = json_decode(($transport_fee_value->amount_detail));
                                                                    foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                                ?>
                                                                        <tr class="white-td">
                                                                            <td align="left"></td>
                                                                            <td align="left"></td>
                                                                            <td align="left"></td>
                                                                            <td class="text-right"><img src="<?php echo base_url(); ?>backend/images/table-arrow.png" alt="" /></td>
                                                                            <td class="text text-left">
                                                                                <a href="#" data-toggle="popover" class="detail_popover"> <?php echo $transport_fee_value->student_fees_deposite_id . "/" . $fee_deposits_value->inv_no; ?></a>
                                                                                <div class="fee_detail_popover" style="display: none">
                                                                                    <?php if ($fee_deposits_value->description == "") { ?>
                                                                                        <p class="text text-danger"><?php echo $this->lang->line('no_description'); ?></p>
                                                                                    <?php } else { ?>
                                                                                        <p class="text text-info"><?php echo $fee_deposits_value->description; ?></p>
                                                                                    <?php } ?>
                                                                                </div>
                                                                            </td>
                                                                            <td class="text text-left"><?php echo $this->lang->line(strtolower($fee_deposits_value->payment_mode)); ?></td>
                                                                            <td class="text text-left">
                                                                                <?php
                                                                                if (($fee_deposits_value->date != "0000-00-00" && $fee_deposits_value->date != null)) {
                                                                                    echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($fee_deposits_value->date));
                                                                                }
                                                                                ?>
                                                                            </td>
                                                                            <td class="text text-right"><?php echo amountFormat($fee_deposits_value->amount_discount); ?></td>
                                                                            <td class="text text-right"><?php echo amountFormat($fee_deposits_value->amount_fine); ?></td>
                                                                            <td class="text text-right"><?php echo amountFormat($fee_deposits_value->amount); ?></td>
                                                                            <td></td>
                                                                        </tr>
                                                                <?php
                                                                    }
                                                                }
                                                                ?>
                                                        <?php
                                                        }
                                                    }
                                                        ?>
                                                        <tr class="box box-solid total-bg">
                                                            <td></td>
                                                            <td class="text text-right" colspan="2">Grand Total </td>
                                                            <td class="text text-right">
                                                                <?php echo $currency_symbol . amountFormat($total_amount) . "<span data-toggle='popover' class='text text-danger detail_popover'>+" . amountFormat($total_fees_fine_amount) . "</span>"; ?>
                                                                <div class="fee_detail_popover" style="display: none">
                                                                    <?php if ($total_fees_fine_amount != "") { ?>
                                                                        <p class="text text-danger"><?php echo $this->lang->line('fine'); ?></p>
                                                                    <?php } ?>
                                                                </div>
                                                            </td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td class="text text-right"><?php echo ($currency_symbol . amountFormat($total_discount_amount + $alot_fee_discount)); ?></td>
                                                            <td class="text text-right"><?php echo ($currency_symbol . amountFormat($total_fine_amount)); ?></td>
                                                            <td class="text text-right"><?php echo ($currency_symbol . amountFormat($total_deposite_amount)); ?></td>
                                                            <td class="text text-right"><?php echo ($currency_symbol . amountFormat($total_balance_amount - $alot_fee_discount)); ?></td>
                                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="tab-pane" id="documents">
                            <div class="timeline-header no-border">
                                <?php if ($this->session->flashdata('msg') != '') { ?>
                                    <div class="alert alert-success">
                                        <?php
                                        echo $this->session->flashdata('msg');
                                        $this->session->unset_userdata('msg');
                                        ?>
                                    </div>
                                <?php } ?>
                                <div class="d-xl-flex justify-content-lg-end gap-1">
                                    <?php if ($this->rbac->hasPrivilege('student', 'can_add')) { ?>
                                        <button type="button" data-student-session-id="<?php echo $student['student_session_id'] ?>" class="btn btn-xs btn-primary myTransportFeeBtn mb5"> <i class="fa fa-upload"></i> <?php echo $this->lang->line('upload_documents'); ?></button>
                                    <?php } ?>
                                    <?php
                                    $userdata = $this->customlib->getUserData();
                                    if ($googledrivepickersetting['is_enable'] == "enabled" && $userdata["role_id"] == 7) { ?>
                                        <button id="google_drive" onclick="opengoogledrivemodel()" class="btn btn-xs btn-primary mb5"> <i class="fa fa-upload"></i> <?php echo $this->lang->line('upload_through_google_drive'); ?></button>
                                    <?php }
                                    if ($googledrivepickersetting['is_enable'] == "enabled" && $googledrivepickersetting['is_staff'] == "enabled" && $userdata["role_id"] != 7) { ?>
                                        <button id="google_drive" onclick="opengoogledrivemodel()" class="btn btn-xs btn-primary mb5"> <i class="fa fa-upload"></i> <?php echo $this->lang->line('upload_through_google_drive'); ?></button>
                                    <?php } ?>
                                </div>
                                <div class="table-responsive" style="clear: both;">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th><?php echo $this->lang->line('title'); ?></th>
                                                <th><?php echo $this->lang->line('file_name'); ?></th>
                                                <th class="mailbox-date text-right"><?php echo $this->lang->line('action'); ?></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (empty($student_doc)) {
                                            ?>
                                                <tr>
                                                    <td colspan="5" class="text-danger text-center"><?php echo $this->lang->line('no_record_found'); ?></td>
                                                </tr>
                                                <?php
                                            } else {
                                                foreach ($student_doc as $value) {
                                                ?>
                                                    <tr>
                                                        <td><?php echo $value['title']; ?></td>
                                                        <td><?php echo $this->media_storage->fileview($value['doc']); ?></td>
                                                        <td class="mailbox-date pull-right white-space-nowrap">
                                                            <a href="<?php echo site_url('student/download/' . $value['student_id'] . "/" . $value['id']); ?>" class="btn btn-primary btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('download'); ?>">
                                                                <i class="fa fa-download"></i>
                                                            </a>
                                                            <?php if ($this->rbac->hasPrivilege('student', 'can_delete')) { ?>
                                                                <a href="<?php echo base_url(); ?>student/doc_delete/<?php echo $value['id'] . "/" . $value['student_id']; ?>" class="btn btn-primary btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('delete_confirm') ?>');">
                                                                    <i class="fa fa-remove"></i>
                                                                </a>
                                                            <?php } ?>
                                                        </td>
                                                    </tr>
                                            <?php
                                                }
                                            }
                                            ?>
                                            <tr class="laoder hide">
                                                <td colspan="3">
                                                    <center><img src="<?php echo base_url() . '/backend/images/loading.gif' ?>"></center>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="timelineh">
                            <div>
                                <?php if ($this->rbac->hasPrivilege('student_timeline', 'can_add')) { ?>
                                    <button type="button" id="myTimelineButton" class="btn btn-sm btn-primary pull-right"><i class="fa fa-plus"></i> <?php echo $this->lang->line('add') ?></button>
                                <?php } ?>
                            </div>
                            <br />
                            <div class="timeline-header no-border">
                                <div id="timeline_list">
                                    <?php
                                    if (empty($timeline_list)) {
                                    ?>
                                        <br />
                                        <div class="alert alert-info"><?php echo $this->lang->line("no_record_found") ?></div>
                                    <?php } else {
                                    ?>
                                        <ul class="timeline timeline-inverse">
                                            <?php
                                            foreach ($timeline_list as $key => $value) {
                                            ?>
                                                <li class="time-label">
                                                    <span class="bg-blue">
                                                        <?php
                                                        if (!empty($value['timeline_date'])) {
                                                            echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat(date("Y-m-d", strtotime($value['timeline_date']))));
                                                        }
                                                        ?>
                                                    </span>
                                                </li>
                                                <li>
                                                    <i class="fa fa-list-alt bg-blue"></i>
                                                    <div class="timeline-item">
                                                        <?php if ($this->rbac->hasPrivilege('student_timeline', 'can_delete')) { ?>
                                                            <span class="time"><a class="defaults-c text-right" data-toggle="tooltip" onclick="delete_timeline('<?php echo $value['id']; ?>')" data-original-title="<?php echo $this->lang->line('delete'); ?>"><i class="fa fa-trash"></i></a></span>
                                                        <?php } ?>
                                                        <?php if ($this->rbac->hasPrivilege('student_timeline', 'can_edit')) { ?>
                                                            <span class="time">
                                                                <a data-toggle="tooltip" class="pull-right edit_timeline defaults-c text-right" data-id="<?php echo $value["id"]; ?>" data-original-title="<?php echo $this->lang->line('edit'); ?>"><i class="fa fa-pencil"></i></a>
                                                            </span>
                                                        <?php } ?>
                                                        <?php if (!empty($value["document"])) { ?>
                                                            <span class="time"><a class="defaults-c text-right" style="color:#0084B4" data-toggle="tooltip" href="<?php echo base_url() . "admin/timeline/download/" . $value["id"]; ?>" data-original-title="<?php echo $this->lang->line('download'); ?>"><i class="fa fa-download"></i></a></span>
                                                        <?php } ?>
                                                        <h3 class="timeline-header text-aqua text-break"> <?php echo $value['title']; ?> </h3>
                                                        <div class="timeline-body text-break">
                                                            <?php echo $value['description']; ?>
                                                        </div>
                                                    </div>
                                                </li>
                                            <?php } ?>
                                            <li><i class="fa fa-clock-o bg-blue"></i></li>
                                        <?php } ?>
                                        </ul>
                                </div>
                            </div>
                        </div>

                        <?php if ($this->module_lib->hasActive('examination')) { ?>
                            <div class="tab-pane" id="download_marksheet">
                                <?php if (empty($exam_result)) { ?>
                                    <div class="alert alert-danger">
                                        <?php echo $this->lang->line('no_record_found'); ?>
                                    </div>
                                <?php } else {
                                    $dm_fullname = $this->customlib->getFullName(
                                        $student['firstname'],
                                        $student['middlename'],
                                        $student['lastname'],
                                        $sch_setting->middlename,
                                        $sch_setting->lastname
                                    );
                                    if (!empty($student["image"])) {
                                        $dm_photo = $this->media_storage->getImageURL($student["image"]);
                                    } else {
                                        $dm_photo = ($student['gender'] == 'Female')
                                            ? $this->media_storage->getImageURL("uploads/student_images/default_female.jpg")
                                            : $this->media_storage->getImageURL("uploads/student_images/default_male.jpg");
                                    }
                                    $dm_school_name    = !empty($sch_setting->name) ? $sch_setting->name : 'School Name';
                                    $dm_school_address = !empty($sch_setting->address) ? $sch_setting->address : '';
                                    $dm_school_phone   = !empty($sch_setting->phone) ? $sch_setting->phone : '';
                                    $dm_school_email   = !empty($sch_setting->email) ? $sch_setting->email : '';
                                    $dm_school_logo    = !empty($sch_setting->image) ? $this->media_storage->getImageURL("uploads/school_content/logo/" . $sch_setting->image) : '';
                                ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th width="8%">#</th>
                                                    <th><?php echo $this->lang->line('exam'); ?></th>
                                                    <th><?php echo !empty($this->lang->line('exam_group')) ? $this->lang->line('exam_group') : 'Exam Group'; ?></th>
                                                    <th><?php echo $this->lang->line('exam_type'); ?></th>
                                                    <th class="text-right" width="22%"><?php echo $this->lang->line('action'); ?></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($exam_result as $dm_index => $dm_exam) {
                                                    $dm_ex_type       = !empty($dm_exam->exam_type) ? $dm_exam->exam_type : 'marks';
                                                    $dm_ex_type_label = ucwords(strtolower(str_replace('_', ' ', trim((string) $dm_ex_type))));
                                                    $dm_exam_group    = !empty($dm_exam->name) ? (string) $dm_exam->name : '-';
                                                    $dm_tpl_id        = isset($dm_exam->resolved_marksheet_id) ? (string) $dm_exam->resolved_marksheet_id : '';
                                                    $dm_tpl_name      = isset($dm_exam->resolved_marksheet_name) ? (string) $dm_exam->resolved_marksheet_name : '';
                                                    $dm_tpl_key       = isset($dm_exam->selected_marksheet_template)
                                                        ? (string) $dm_exam->selected_marksheet_template
                                                        : (($dm_ex_type === 'school_grade_system') ? 'preset:preprimary_class_report' : 'default_marksheet');
                                                    $dm_student_ex_id = isset($dm_exam->exam_group_class_batch_exam_student_id) ? (string) $dm_exam->exam_group_class_batch_exam_student_id : '';
                                                    $dm_exam_id       = isset($dm_exam->exam_group_class_batch_exam_id) ? (string) $dm_exam->exam_group_class_batch_exam_id : '';
                                                    $dm_group_id      = isset($dm_exam->exam_group_id) ? (string) $dm_exam->exam_group_id : '';
                                                ?>
                                                    <tr>
                                                        <td><?php echo ($dm_index + 1); ?></td>
                                                        <td><strong><?php echo htmlspecialchars($dm_exam->exam); ?></strong></td>
                                                        <td><?php echo htmlspecialchars($dm_exam_group); ?></td>
                                                        <td><?php echo htmlspecialchars($dm_ex_type_label); ?></td>
                                                        <td class="text-right">
                                                            <button type="button"
                                                                class="btn btn-default btn-xs"
                                                                data-exam-type="<?php echo htmlspecialchars($dm_ex_type); ?>"
                                                                data-marksheet-id="<?php echo htmlspecialchars($dm_tpl_id); ?>"
                                                                data-marksheet-name="<?php echo htmlspecialchars($dm_tpl_name); ?>"
                                                                data-marksheet-template="<?php echo htmlspecialchars($dm_tpl_key); ?>"
                                                                data-exam-student-id="<?php echo htmlspecialchars($dm_student_ex_id); ?>"
                                                                data-exam-id="<?php echo htmlspecialchars($dm_exam_id); ?>"
                                                                data-exam-group-id="<?php echo htmlspecialchars($dm_group_id); ?>"
                                                                onclick="printSingleExam(<?php echo (int) $dm_index; ?>, this)">
                                                                <i class="fa fa-print"></i> <?php echo $this->lang->line('print'); ?>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div style="display:none;">
                                        <?php ob_start(); ?>
                                        <div class="marksheet-school-header">
                                            <div class="marksheet-logo-col">
                                                <?php if (!empty($dm_school_logo)) { ?>
                                                    <img src="<?php echo $dm_school_logo; ?>" alt="School Logo" class="marksheet-school-logo">
                                                <?php } ?>
                                            </div>
                                            <div class="marksheet-school-info">
                                                <h2 class="marksheet-school-name"><?php echo htmlspecialchars($dm_school_name); ?></h2>
                                                <?php if (!empty($dm_school_address)) { ?>
                                                    <p class="marksheet-school-meta"><?php echo htmlspecialchars($dm_school_address); ?></p>
                                                <?php } ?>
                                                <?php if (!empty($dm_school_phone) || !empty($dm_school_email)) { ?>
                                                    <p class="marksheet-school-meta">
                                                        <?php echo htmlspecialchars(implode(' | ', array_filter([$dm_school_phone, $dm_school_email]))); ?>
                                                    </p>
                                                <?php } ?>
                                                <div class="marksheet-doc-badge">
                                                    <?php echo strtoupper($this->lang->line('exam_result')); ?>
                                                    <?php if (!empty($session)) { ?>
                                                        &bull; <?php echo $this->lang->line('session'); ?>: <?php echo htmlspecialchars($session); ?>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                            <div class="marksheet-photo-col">
                                                <?php if ($sch_setting->student_photo) { ?>
                                                    <img src="<?php echo $dm_photo; ?>" alt="<?php echo htmlspecialchars($dm_fullname); ?>" class="marksheet-student-photo">
                                                <?php } ?>
                                            </div>
                                        </div>

                                        <table class="marksheet-student-box">
                                            <tbody>
                                                <tr>
                                                    <td class="ms-label"><?php echo $this->lang->line('student_name'); ?></td>
                                                    <td class="ms-val"><strong><?php echo htmlspecialchars($dm_fullname); ?></strong></td>
                                                    <td class="ms-label"><?php echo $this->lang->line('admission_no'); ?></td>
                                                    <td class="ms-val"><?php echo htmlspecialchars($student['admission_no']); ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="ms-label"><?php echo $this->lang->line('class'); ?></td>
                                                    <td class="ms-val"><?php echo htmlspecialchars($student['class']); ?></td>
                                                    <td class="ms-label"><?php echo $this->lang->line('section'); ?></td>
                                                    <td class="ms-val"><?php echo htmlspecialchars($student['section']); ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="ms-label"><?php echo $this->lang->line('roll_number'); ?></td>
                                                    <td class="ms-val"><?php echo !empty($student['roll_no']) ? htmlspecialchars($student['roll_no']) : '-'; ?></td>
                                                    <td class="ms-label"><?php echo $this->lang->line('father_name'); ?></td>
                                                    <td class="ms-val"><?php echo !empty($student['father_name']) ? htmlspecialchars($student['father_name']) : '-'; ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <?php $dm_header_and_student = ob_get_clean(); ?>

                                        <?php ob_start(); ?>
                                        <div class="marksheet-footer">
                                            <div class="ms-sign-box">
                                                <div class="ms-sign-line"></div>
                                                <p class="ms-sign-title"><?php echo $this->lang->line('date'); ?>: <?php echo date($this->customlib->getSchoolDateFormat()); ?></p>
                                            </div>
                                            <div class="ms-sign-box">
                                                <div class="ms-sign-line"></div>
                                                <p class="ms-sign-title"><?php echo !empty($this->lang->line('class_teacher')) ? $this->lang->line('class_teacher') : 'Class Teacher'; ?></p>
                                            </div>
                                            <div class="ms-sign-box">
                                                <div class="ms-sign-line"></div>
                                                <p class="ms-sign-title"><?php echo !empty($this->lang->line('principal')) ? $this->lang->line('principal') : 'Principal'; ?></p>
                                            </div>
                                        </div>
                                        <?php $dm_sign_footer = ob_get_clean(); ?>

                                        <div id="all_exams_print_container">
                                            <div class="marksheet-wrapper">
                                                <?php echo $dm_header_and_student; ?>

                                                <?php foreach ($exam_result as $dm_index => $dm_exam) {
                                                    ob_start();
                                                ?>
                                                    <div class="marksheet-exam-block">
                                                        <h4 class="marksheet-exam-title"><?php echo !empty($dm_exam->name) ? $dm_exam->name : ''; ?></h4>
                                                        <?php if (!empty($dm_exam->exam_result) && $dm_exam->exam_result['exam_connection'] == 0 && !empty($dm_exam->exam_result['result'])) {
                                                            $eqp = 0;
                                                            $ech = 0;
                                                            $egt = 0;
                                                            $eot = 0;
                                                            $eps = 1;
                                                            $eas = 0;
                                                        ?>
                                                            <table class="marksheet-marks-table">
                                                                <thead>
                                                                    <th><?php echo $this->lang->line('subject'); ?></th>
                                                                    <?php if ($dm_exam->exam_type == "gpa") { ?>
                                                                        <th><?php echo $this->lang->line('grade_point'); ?></th>
                                                                        <th><?php echo $this->lang->line('credit_hours'); ?></th>
                                                                        <th><?php echo $this->lang->line('quality_points'); ?></th>
                                                                    <?php } elseif ($dm_exam->exam_type != "school_grade_system") { ?>
                                                                        <th><?php echo $this->lang->line('max_marks'); ?></th>
                                                                        <?php if ($dm_exam->exam_type != "average_passing") { ?>
                                                                            <th><?php echo $this->lang->line('min_marks'); ?></th>
                                                                        <?php } ?>
                                                                        <th><?php echo $this->lang->line('marks_obtained'); ?></th>
                                                                    <?php } ?>
                                                                    <?php if ($dm_exam->exam_type == "coll_grade_system" || $dm_exam->exam_type == "school_grade_system" || in_array($dm_exam->exam_type, array("activity_based_class_1_2", "marks_grades_remarks_class_3_5", "subject_marks_grades_remarks_class_3_5"), true)) { ?>
                                                                        <th><?php echo $this->lang->line('grade'); ?></th>
                                                                    <?php } ?>
                                                                    <?php if ($dm_exam->exam_type == "basic_system") { ?>
                                                                        <th><?php echo $this->lang->line('result'); ?></th>
                                                                    <?php } ?>
                                                                    <th><?php echo $this->lang->line('note'); ?></th>
                                                                </thead>
                                                                <tbody>
                                                                    <?php foreach ($dm_exam->exam_result['result'] as $res_row) {
                                                                        $egt += (float) $res_row->max_marks;
                                                                        $eot += (float) $res_row->get_marks;
                                                                        $pct = ((float) $res_row->max_marks > 0) ? (((float) $res_row->get_marks * 100) / (float) $res_row->max_marks) : 0;
                                                                        if ((float) $res_row->get_marks < (float) $res_row->min_marks) {
                                                                            $eps = 0;
                                                                        }
                                                                    ?>
                                                                        <tr>
                                                                            <td><?php echo $res_row->name . ($res_row->code ? ' (' . $res_row->code . ')' : ''); ?></td>
                                                                            <?php if ($dm_exam->exam_type != "gpa" && $dm_exam->exam_type != "school_grade_system") { ?>
                                                                                <td><?php echo $res_row->max_marks; ?></td>
                                                                                <?php if ($dm_exam->exam_type != "average_passing") { ?>
                                                                                    <td><?php echo $res_row->min_marks; ?></td>
                                                                                <?php } ?>
                                                                                <td>
                                                                                    <?php
                                                                                    echo $res_row->get_marks;
                                                                                    if ($res_row->attendence == "absent") {
                                                                                        $eas = 1;
                                                                                        echo "&nbsp;" . $this->lang->line('abs');
                                                                                    }
                                                                                    ?>
                                                                                </td>
                                                                            <?php } elseif ($dm_exam->exam_type == "gpa") {
                                                                                $pt = findGradePoints($exam_grade, $dm_exam->exam_type, $pct);
                                                                                $ech += (float) $res_row->credit_hours;
                                                                                $qp_val = (float) $res_row->credit_hours * (float) $pt;
                                                                                $eqp += $qp_val;
                                                                            ?>
                                                                                <td><?php echo two_digit_float($pt); ?></td>
                                                                                <td><?php echo $res_row->credit_hours; ?></td>
                                                                                <td><?php echo two_digit_float($qp_val); ?></td>
                                                                            <?php } ?>
                                                                            <?php if ($dm_exam->exam_type == "school_grade_system") { ?>
                                                                                <td>
                                                                                    <?php
                                                                                    $stored_grade = isset($res_row->grade) ? trim((string) $res_row->grade) : '';
                                                                                    echo html_escape($stored_grade !== '' ? $stored_grade : findExamGrade($exam_grade, $dm_exam->exam_type, $pct));
                                                                                    ?>
                                                                                </td>
                                                                            <?php } elseif ($dm_exam->exam_type == "coll_grade_system") { ?>
                                                                                <td><?php echo findExamGrade($exam_grade, $dm_exam->exam_type, $pct); ?></td>
                                                                            <?php } elseif (in_array($dm_exam->exam_type, array("activity_based_class_1_2", "marks_grades_remarks_class_3_5", "subject_marks_grades_remarks_class_3_5"), true)) {
                                                                                if (strtolower(trim((string) ($res_row->attendence ?? ''))) === 'absent') {
                                                                                    $ab_grade = 'ABS';
                                                                                } elseif (is_numeric($res_row->get_marks) && (float) $res_row->max_marks > 0) {
                                                                                    $ab_grade = findExamGrade($exam_grade, $dm_exam->exam_type, $pct);
                                                                                } else {
                                                                                    $ab_grade = '—';
                                                                                }
                                                                                ?>
                                                                                <td><?php echo html_escape($ab_grade !== '' ? $ab_grade : '—'); ?></td>
                                                                            <?php } ?>
                                                                            <?php if ($dm_exam->exam_type == "basic_system") { ?>
                                                                                <td>
                                                                                    <?php if ((float) $res_row->get_marks < (float) $res_row->min_marks) { ?>
                                                                                        <span class="label label-danger ms-badge-fail"><?php echo $this->lang->line('fail'); ?></span>
                                                                                    <?php } else { ?>
                                                                                        <span class="label label-success ms-badge-pass"><?php echo $this->lang->line('pass'); ?></span>
                                                                                    <?php } ?>
                                                                                </td>
                                                                            <?php } ?>
                                                                            <td><?php echo $res_row->note; ?></td>
                                                                        </tr>
                                                                    <?php } ?>
                                                                </tbody>
                                                            </table>

                                                            <?php if ($dm_exam->exam_type != "school_grade_system") { ?>
                                                                <div class="marksheet-summary-grid">
                                                                    <?php if ($dm_exam->exam_type != "gpa") {
                                                                        $exam_pct = ($egt > 0) ? ($eot * 100) / $egt : 0;
                                                                        $passed = ($dm_exam->exam_type == "average_passing")
                                                                            ? ($dm_exam->passing_percentage <= $exam_pct)
                                                                            : (!$eas && $eps);
                                                                    ?>
                                                                        <div class="ms-sum-cell">
                                                                            <h5 class="description-header"><?php echo $this->lang->line('grand_total'); ?> : <span class="description-text"><?php echo $egt; ?></span></h5>
                                                                        </div>
                                                                        <div class="ms-sum-cell">
                                                                            <h5 class="description-header"><?php echo $this->lang->line('total_obtain_marks'); ?> : <span class="description-text"><?php echo $eot; ?></span></h5>
                                                                        </div>
                                                                        <div class="ms-sum-cell">
                                                                            <h5 class="description-header"><?php echo $this->lang->line('percentage'); ?> : <span class="description-text"><?php echo two_digit_float($exam_pct); ?>%</span></h5>
                                                                        </div>
                                                                        <div class="ms-sum-cell">
                                                                            <h5 class="description-header"><?php echo $this->lang->line('rank'); ?> : <span class="description-text"><?php echo $dm_exam->rank; ?></span></h5>
                                                                        </div>
                                                                        <div class="ms-sum-cell">
                                                                            <h5 class="description-header">
                                                                                <?php echo $this->lang->line('result'); ?> :
                                                                                <span class="description-text">
                                                                                    <span class="label <?php echo $passed ? 'label-success ms-badge-pass' : 'label-danger ms-badge-fail'; ?>" style="margin-right:5px;">
                                                                                        <?php echo $this->lang->line($passed ? 'pass' : 'fail'); ?>
                                                                                    </span>
                                                                                    <?php echo $this->lang->line('division') . " : " . findExamDivision($marks_division, $exam_pct); ?>
                                                                                </span>
                                                                            </h5>
                                                                        </div>
                                                                    <?php } elseif ($dm_exam->exam_type == "gpa") { ?>
                                                                        <div class="ms-sum-cell">
                                                                            <h5 class="description-header"><?php echo $this->lang->line('credit_hours'); ?> : <span class="description-text"><?php echo $ech; ?></span></h5>
                                                                        </div>
                                                                        <div class="ms-sum-cell">
                                                                            <h5 class="description-header"><?php echo $this->lang->line('rank'); ?> : <span class="description-text"><?php echo $dm_exam->rank; ?></span></h5>
                                                                        </div>
                                                                        <div class="ms-sum-cell">
                                                                            <h5 class="description-header"><?php echo $this->lang->line('quality_points'); ?> : <span class="description-text">
                                                                                    <?php
                                                                                    if ($ech <= 0 || $egt <= 0) {
                                                                                        echo "--";
                                                                                    } else {
                                                                                        $gp_pct = ($eot * 100) / $egt;
                                                                                        echo $eqp . "/" . $ech . '=' . two_digit_float($eqp / $ech) . " [" . findExamGrade($exam_grade, $dm_exam->exam_type, $gp_pct) . "]";
                                                                                    }
                                                                                    ?>
                                                                                </span></h5>
                                                                        </div>
                                                                    <?php } ?>
                                                                </div>
                                                            <?php } ?>
                                                        <?php } else { ?>
                                                            <div class="alert alert-info"><?php echo $this->lang->line('no_record_found'); ?></div>
                                                        <?php } ?>
                                                    </div>
                                                    <?php
                                                    $single_exam_html = ob_get_clean();
                                                    echo $single_exam_html;
                                                    $dm_ex_type       = !empty($dm_exam->exam_type) ? $dm_exam->exam_type : 'marks';
                                                    $dm_ex_type_label = ucwords(strtolower(str_replace('_', ' ', trim((string) $dm_ex_type))));
                                                    $dm_exam_group    = !empty($dm_exam->name) ? (string) $dm_exam->name : '-';
                                                    $dm_tpl_key       = isset($dm_exam->selected_marksheet_template)
                                                        ? (string) $dm_exam->selected_marksheet_template
                                                        : (($dm_ex_type === 'school_grade_system') ? 'preset:preprimary_class_report' : 'default_marksheet');
                                                    ?>
                                                    <div id="single_exam_print_<?php echo (int) $dm_index; ?>"
                                                        data-exam-type="<?php echo htmlspecialchars($dm_ex_type); ?>"
                                                        data-marksheet-template="<?php echo htmlspecialchars($dm_tpl_key); ?>">
                                                        <div class="marksheet-wrapper tpl-<?php echo preg_replace('/[^a-zA-Z0-9_-]/', '', $dm_tpl_key); ?>">
                                                            <?php echo $dm_header_and_student; ?>
                                                            <?php echo $single_exam_html; ?>
                                                            <?php echo $dm_sign_footer; ?>
                                                        </div>
                                                    </div>
                                                <?php } ?>

                                                <?php echo $dm_sign_footer; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } ?>

                        <?php
                        if (!$sch_setting->attendence_type) {
                        ?>
                            <div class="tab-pane" id="attendance">
                                <div class="row">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col20per">
                                        <div class="staffprofile">
                                            <h5><?php echo $this->lang->line('total_present'); ?></h5>
                                            <h4><?php echo !empty($countAttendance[1]) ? $countAttendance[1] : "0"; ?></h4>
                                            <div class="icon"><i class="fa fa-check-square-o"></i></div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col20per">
                                        <div class="staffprofile">
                                            <h5><?php echo $this->lang->line('total_late'); ?></h5>
                                            <h4><?php echo !empty($countAttendance[3]) ? $countAttendance[3] : "0"; ?></h4>
                                            <div class="icon"><i class="fa  fa-check-square-o"></i></div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col20per">
                                        <div class="staffprofile">
                                            <h5><?php echo $this->lang->line('total_absent'); ?></h5>
                                            <h4><?php echo !empty($countAttendance[4]) ? $countAttendance[4] : "0"; ?></h4>
                                            <div class="icon"><i class="fa  fa-check-square-o"></i></div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col20per">
                                        <div class="staffprofile">
                                            <h5><?php echo $this->lang->line('total_half_day'); ?></h5>
                                            <h4><?php echo !empty($countAttendance[6]) ? $countAttendance[6] : "0"; ?></h4>
                                            <div class="icon"><i class="fa  fa-check-square-o"></i></div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col20per">
                                        <div class="staffprofile">
                                            <h5><?php echo $this->lang->line('total_holiday'); ?></h5>
                                            <h4><?php echo !empty($countAttendance[5]) ? $countAttendance[5] : "0"; ?></h4>
                                            <div class="icon"><i class="fa  fa-check-square-o"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-sm-12">
                                        <div class="halfday pull-right">
                                            <?php
                                            foreach ($attendencetypeslist as $key_type => $value_type) {
                                            ?>
                                                <b>
                                                    <?php
                                                    $att_type = str_replace(" ", "_", strtolower($value_type['type']));
                                                    echo $this->lang->line($att_type) . ": " . $value_type['key_value'] . "";
                                                    ?>
                                                </b>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="download_label"><?php echo $this->lang->line('student_attendance_report'); ?> <?php echo $student["firstname"] . " " . $student["lastname"] . ' (' . $student["admission_no"] . ')'; ?></div>
                                    <div id="ajaxattendance" class="table-responsive">
                                        <table class="table table-bordered table-hover example">
                                            <thead>
                                                <tr>
                                                    <th class="dt-body-left dt-head-left"><?php echo $this->lang->line('date_month'); ?></th>
                                                    <?php foreach ($monthlist as $monthkey => $monthvalue) { ?>
                                                        <th><?php echo $monthvalue; ?></th>
                                                    <?php } ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $j = 1;
                                                for ($i = 1; $i <= 31; $i++) {
                                                    $start_year = date('Y-m-d', strtotime($session_year_start));
                                                    $start_year = date('Y-m', strtotime($start_year));
                                                    $start_year = date('Y-m-d', strtotime($start_year . '-' . $j));
                                                ?>
                                                    <tr>
                                                        <td class="dt-body-left dt-head-left"><?php echo $i; ?></td>
                                                        <?php
                                                        $display = true;
                                                        foreach ($monthlist as $monthkey => $monthvalue) {
                                                        ?>
                                                            <td>
                                                                <?php
                                                                if ($display) {
                                                                    if (array_key_exists($start_year, $resultlist)) {
                                                                        if (!empty($resultlist[$start_year]['key'])) {
                                                                            echo ($resultlist[$start_year]['key']);
                                                                        }
                                                                    }
                                                                }
                                                                $display = true;
                                                                $temp_next_month = date('m', strtotime('+1 month', strtotime($start_year)));
                                                                $keys  = array_keys($monthlist);
                                                                $index = array_search($monthkey, $keys);
                                                                if (count($monthlist) > $index + 1) {
                                                                    $mm = date('m', strtotime($keys[$index + 1]));
                                                                    if ($mm == $temp_next_month) {
                                                                        $start_year = date('Y-m', strtotime('+1 month', strtotime($start_year)));
                                                                        $start_year = date('Y-m-d', strtotime($start_year . '-' . $j));
                                                                    } else {
                                                                        $display = false;
                                                                    }
                                                                }
                                                                echo "<br/>";
                                                                ?>
                                                            </td>
                                                        <?php } ?>
                                                    </tr>
                                                <?php
                                                    $j++;
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                        <div class="tab-pane" id="exam">
                            <div id="visible">
                                <center>
                                    <h4 class="hide" id="exam_student_name"><?php echo $this->customlib->getFullName($student['firstname'], $student['middlename'], $student['lastname'], $sch_setting->middlename, $sch_setting->lastname); ?> (<?php echo $student["class"]; ?>) </h4>
                                </center>
                                <div class="download_label">
                                    <?php echo $this->lang->line('exam_result'); ?>
                                </div>
                                <?php
                                if (empty($exam_result)) {
                                ?>
                                    <div class="alert alert-danger">
                                        <?php echo $this->lang->line('no_record_found'); ?>
                                    </div>
                                <?php
                                }
                                if (!empty($exam_result)) {
                                ?>
                                    <div class="dt-buttons btn-group pull-right miusDM42">
                                        <a class="btn btn-default btn-xs dt-button no_print border0" id="print" data-toggle="tooltip" data-placement="bottom" title="<?php echo $this->lang->line('print'); ?>" onclick="printDiv()"><i class="fa fa-print"></i></a>
                                    </div>
                                    <?php
                                    foreach ($exam_result as $exam_key => $exam_value) {
                                    ?>
                                        <div class="tshadow mb25">
                                            <h4 class="pagetitleh">
                                                <?php
                                                echo !empty($exam_value->name) ? $exam_value->name : '';
                                                ?>
                                            </h4>
                                            <?php
                                            if (!empty($exam_value->exam_result)) {
                                                if ($exam_value->exam_result['exam_connection'] == 0) {
                                                    if (!empty($exam_value->exam_result['result'])) {
                                                        $exam_quality_points = 0;
                                                        $exam_total_points   = 0;
                                                        $exam_credit_hour    = 0;
                                                        $exam_grand_total    = 0;
                                                        $exam_get_total      = 0;
                                                        $exam_pass_status    = 1;
                                                        $exam_absent_status  = 0;
                                                        $total_exams         = 0;
                                            ?>
                                                        <div class="table-responsive">
                                                            <table class="table table-striped table-hover ptt10" id="headerTable">
                                                                <thead>
                                                                    <th><?php echo $this->lang->line('subject'); ?></th>
                                                                    <?php
                                                                    if ($exam_value->exam_type == "gpa") {
                                                                    ?>
                                                                        <th><?php echo $this->lang->line('grade_point'); ?></th>
                                                                        <th><?php echo $this->lang->line('credit_hours'); ?></th>
                                                                        <th><?php echo $this->lang->line('quality_points'); ?></th>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                    <?php
                                                                    if ($exam_value->exam_type != "gpa" && $exam_value->exam_type != "school_grade_system") {
                                                                    ?>
                                                                        <th><?php echo $this->lang->line('max_marks'); ?></th>
                                                                        <?php
                                                                        if ($exam_value->exam_type != "average_passing") {
                                                                        ?>
                                                                            <th><?php echo $this->lang->line('min_marks'); ?></th>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                        <th><?php echo $this->lang->line('marks_obtained'); ?></th>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                    <?php
                                                                    if ($exam_value->exam_type != "gpa") {
                                                                    ?>
                                                                        <th><?php echo $this->lang->line('grade'); ?> </th>
                                                                    <?php
                                                                    }
                                                                    if ($exam_value->exam_type == "basic_system") {
                                                                    ?>
                                                                        <th>
                                                                            <?php echo $this->lang->line('result'); ?>
                                                                        </th>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                    <th><?php echo $this->lang->line('note'); ?></th>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                    if (!empty($exam_value->exam_result['result'])) {
                                                                        $total_exams = 1;
                                                                        foreach ($exam_value->exam_result['result'] as $exam_result_key => $exam_result_value) {
                                                                            $row_max = (float) $exam_result_value->max_marks;
                                                                            $row_min = (float) $exam_result_value->min_marks;
                                                                            $row_get = (float) $exam_result_value->get_marks;
                                                                            $exam_grand_total = $exam_grand_total + $row_max;
                                                                            $exam_get_total   = $exam_get_total + $row_get;
                                                                            $percentage_grade = ($row_max > 0) ? ($row_get * 100) / $row_max : 0;
                                                                            if ($row_get < $row_min) {
                                                                                $exam_pass_status = 0;
                                                                            }
                                                                    ?>
                                                                            <tr>
                                                                                <td>
                                                                                    <?php echo ($exam_result_value->name); ?>
                                                                                    <?php if ($exam_result_value->code) {
                                                                                        echo ' (' . $exam_result_value->code . ')';
                                                                                    } ?>
                                                                                </td>
                                                                                <?php
                                                                                if ($exam_value->exam_type != "gpa" && $exam_value->exam_type != "school_grade_system") {
                                                                                ?>
                                                                                    <td><?php echo ($exam_result_value->max_marks); ?></td>
                                                                                    <?php
                                                                                    if ($exam_value->exam_type != "average_passing") {
                                                                                    ?>
                                                                                        <td><?php echo ($exam_result_value->min_marks); ?></td>
                                                                                    <?php
                                                                                    }
                                                                                    ?>
                                                                                    <td>
                                                                                        <?php
                                                                                        echo $exam_result_value->get_marks;
                                                                                        if ($exam_result_value->attendence == "absent") {
                                                                                            $exam_absent_status = 1;
                                                                                            echo "&nbsp;" . $this->lang->line('abs');
                                                                                        }
                                                                                        ?>
                                                                                    </td>
                                                                                <?php
                                                                                } elseif ($exam_value->exam_type == "gpa") {
                                                                                ?>
                                                                                    <td>
                                                                                        <?php
                                                                                        $point             = findGradePoints($exam_grade, $exam_value->exam_type, $percentage_grade);
                                                                                        $exam_total_points = $exam_total_points + $point;
                                                                                        echo two_digit_float($point);
                                                                                        ?>
                                                                                    </td>
                                                                                    <td> <?php
                                                                                            echo $exam_result_value->credit_hours;
                                                                                            $exam_credit_hour = $exam_credit_hour + (float) $exam_result_value->credit_hours;
                                                                                            ?></td>
                                                                                    <td><?php
                                                                                        echo two_digit_float((float) $exam_result_value->credit_hours * $point);
                                                                                        $exam_quality_points = $exam_quality_points + ((float) $exam_result_value->credit_hours * $point);
                                                                                        ?></td>
                                                                                <?php
                                                                                }
                                                                                ?>
                                                                                <?php
                                                                                if ($exam_value->exam_type == "school_grade_system") {
                                                                                ?>
                                                                                    <td>
                                                                                        <?php
                                                                                        $stored_grade = isset($exam_result_value->grade) ? trim((string) $exam_result_value->grade) : '';
                                                                                        echo html_escape($stored_grade !== '' ? $stored_grade : findExamGrade($exam_grade, $exam_value->exam_type, $percentage_grade));
                                                                                        ?>
                                                                                    </td>
                                                                                <?php
                                                                                } elseif ($exam_value->exam_type == "coll_grade_system") {
                                                                                ?>
                                                                                    <td><?php echo findExamGrade($exam_grade, $exam_value->exam_type, $percentage_grade); ?></td>
                                                                                <?php
                                                                                } elseif ($exam_value->exam_type != "gpa") {
                                                                                    if (strtolower(trim((string) ($exam_result_value->attendence ?? ''))) === 'absent') {
                                                                                        $ab_grade = 'ABS';
                                                                                    } elseif (is_numeric($exam_result_value->get_marks) && $row_max > 0) {
                                                                                        $ab_grade = findExamGrade($exam_grade, $exam_value->exam_type, $percentage_grade);
                                                                                    } else {
                                                                                        $ab_grade = '—';
                                                                                    }
                                                                                ?>
                                                                                    <td><?php echo html_escape($ab_grade !== '' ? $ab_grade : '—'); ?></td>
                                                                                <?php
                                                                                }
                                                                                if ($exam_value->exam_type == "basic_system") {
                                                                                ?>
                                                                                    <td>
                                                                                        <?php
                                                                                        if ($row_get < $row_min) {
                                                                                        ?>
                                                                                            <label class="label label-danger" style="margin-right: 5px;"><?php echo $this->lang->line('fail') ?></label>
                                                                                        <?php
                                                                                        } else {
                                                                                        ?>
                                                                                            <label class="label label-success" style="margin-right: 5px;"><?php echo $this->lang->line('pass') ?></label>
                                                                                        <?php
                                                                                        }
                                                                                        ?>
                                                                                    </td>
                                                                                <?php
                                                                                }
                                                                                ?>
                                                                                <td><?php echo ($exam_result_value->note); ?></td>
                                                                            </tr>
                                                                    <?php
                                                                        }
                                                                    }
                                                                    ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="bgtgray">
                                                                    <?php
                                                                    if ($exam_value->exam_type != "gpa" && $exam_value->exam_type != "school_grade_system") {
                                                                        $exam_percentage = ($exam_grand_total > 0) ? ($exam_get_total * 100) / $exam_grand_total : 0;
                                                                    ?>
                                                                        <div class="col-sm-2 col-lg-2 col-md-2 border-right">
                                                                            <div class="description-block">
                                                                                <h5 class="description-header"><?php echo $this->lang->line('grand_total'); ?> : <span class="description-text"><?php echo $exam_grand_total; ?></span></h5>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-3 col-lg-3 col-md-3 border-right">
                                                                            <div class="description-block">
                                                                                <h5 class="description-header"><?php echo $this->lang->line('total_obtain_marks'); ?> : <span class="description-text"><?php echo $exam_get_total; ?></span></h5>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-3 col-lg-2 col-md-3">
                                                                            <div class="description-block">
                                                                                <h5 class="description-header"><?php echo $this->lang->line('percentage') ?> : <span class="description-text">
                                                                                        <?php echo two_digit_float($exam_percentage); ?>
                                                                                    </span>
                                                                                </h5>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-1 pull ">
                                                                            <div class="description-block">
                                                                                <h5 class="description-header"><?php echo $this->lang->line('rank'); ?> : <span class="description-text"><?php echo $exam_value->rank; ?></span></h5>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-4 col-lg-4 col-md-4 border-right">
                                                                            <div class="description-block">
                                                                                <h5 class="description-header"><?php echo $this->lang->line('result') ?> :<span class="description-text">
                                                                                        <?php
                                                                                        if ($total_exams) {
                                                                                            if ($exam_value->exam_type == "average_passing") {
                                                                                                if ($exam_value->passing_percentage <= $exam_percentage) {
                                                                                                    echo "<span class='label bg-green' style='margin-right: 5px;'>" . $this->lang->line('pass') . "</span>";
                                                                                                } else {
                                                                                                    echo "<span class='label label-danger' style='margin-right: 5px;'>" . $this->lang->line('fail') . "</span>";
                                                                                                }
                                                                                                echo $this->lang->line('division') . " : " . findExamDivision($marks_division, $exam_percentage);
                                                                                            } else {
                                                                                                if ($exam_absent_status) {
                                                                                                    echo "<span class='label label-danger' style='margin-right: 5px;'>" . $this->lang->line('fail') . "</span>";
                                                                                                } else {
                                                                                                    if ($exam_pass_status) {
                                                                                                        echo "<span class='label bg-green' style='margin-right: 5px;'>" . $this->lang->line('pass') . "</span>";
                                                                                                    } else {
                                                                                                        echo "<span class='label label-danger' style='margin-right: 5px;'>" . $this->lang->line('fail') . "</span>";
                                                                                                    }
                                                                                                    echo $this->lang->line('division') . " : " . findExamDivision($marks_division, $exam_percentage);
                                                                                                }
                                                                                            }
                                                                                        }
                                                                                        ?>
                                                                                    </span></h5>
                                                                            </div>
                                                                        </div>
                                                                    <?php
                                                                    } elseif ($exam_value->exam_type == "gpa") {
                                                                    ?>
                                                                        <div class="col-sm-3">
                                                                            <div class="description-block">
                                                                                <h5 class="description-header"><?php echo $this->lang->line('credit_hours'); ?> : <span class="description-text"><?php echo $exam_credit_hour; ?></span></h5>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-3 pull ">
                                                                            <div class="description-block">
                                                                                <h5 class="description-header"><?php echo $this->lang->line('rank'); ?> : <span class="description-text"><?php echo $exam_value->rank; ?></span></h5>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-5">
                                                                            <div class="description-block">
                                                                                <h5 class="description-header"><?php echo $this->lang->line('quality_points'); ?> : <span class="description-text">
                                                                                        <?php
                                                                                        if ($exam_credit_hour <= 0 || $exam_grand_total <= 0) {
                                                                                            echo "--";
                                                                                        } else {
                                                                                            $exam_grade_percentage = ($exam_get_total * 100) / $exam_grand_total;
                                                                                            echo $exam_quality_points . "/" . $exam_credit_hour . '=' . two_digit_float($exam_quality_points / $exam_credit_hour) . " [" . findExamGrade($exam_grade, $exam_value->exam_type, $exam_grade_percentage) . "]";
                                                                                        }
                                                                                        ?>
                                                                                    </span>
                                                                                </h5>
                                                                            </div>
                                                                        </div>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                        </div>
                                    <?php
                                                    }
                                                } elseif ($exam_value->exam_result['exam_connection'] == 1) {
                                                    $exam_connected_exam = ($exam_value->exam_result['exam_result']['exam_result_' . $exam_value->exam_group_class_batch_exam_id]);
                                                    if (!empty($exam_connected_exam)) {
                                                        $exam_quality_points = 0;
                                                        $exam_total_points   = 0;
                                                        $exam_credit_hour    = 0;
                                                        $exam_grand_total    = 0;
                                                        $exam_get_total      = 0;
                                                        $exam_pass_status    = 1;
                                                        $exam_absent_status  = 0;
                                                        $total_exams         = 0;
                                    ?>
                                        <table class="table table-striped ">
                                            <thead>
                                                <th><?php echo $this->lang->line('subject') ?></th>
                                                <?php if ($exam_value->exam_type == "gpa") { ?>
                                                    <th><?php echo $this->lang->line('grade_point') ?> </th>
                                                    <th><?php echo $this->lang->line('credit_hours') ?></th>
                                                    <th><?php echo $this->lang->line('quality_points'); ?></th>
                                                <?php } ?>
                                                <?php if ($exam_value->exam_type != "gpa" && $exam_value->exam_type != "school_grade_system") { ?>
                                                    <th><?php echo $this->lang->line('max_marks'); ?></th>
                                                    <?php if ($exam_value->exam_type != "average_passing") { ?>
                                                        <th><?php echo $this->lang->line('min_marks') ?></th>
                                                    <?php } ?>
                                                    <th><?php echo $this->lang->line('marks_obtained'); ?> </th>
                                                <?php } ?>
                                                <?php if ($exam_value->exam_type == "coll_grade_system" || $exam_value->exam_type == "school_grade_system") { ?>
                                                    <th><?php echo $this->lang->line('grade'); ?></th>
                                                <?php } ?>
                                                <?php if ($exam_value->exam_type == "basic_system") { ?>
                                                    <th><?php echo $this->lang->line('result'); ?></th>
                                                <?php } ?>
                                                <th><?php echo $this->lang->line('note') ?></th>
                                            </thead>
                                            <tbody>
                                                <?php
                                                        if (!empty($exam_connected_exam)) {
                                                            $total_exams = 1;
                                                            foreach ($exam_connected_exam as $exam_result_key => $exam_result_value) {
                                                                $row_max = (float) $exam_result_value->max_marks;
                                                                $row_min = (float) $exam_result_value->min_marks;
                                                                $row_get = (float) $exam_result_value->get_marks;
                                                                $exam_grand_total = $exam_grand_total + $row_max;
                                                                $exam_get_total   = $exam_get_total + $row_get;
                                                                $percentage_grade = ($row_max > 0) ? ($row_get * 100) / $row_max : 0;
                                                                if ($row_get < $row_min) {
                                                                    $exam_pass_status = 0;
                                                                }
                                                ?>
                                                        <tr>
                                                            <td><?php echo ($exam_result_value->name); ?> <?php if ($exam_result_value->code) {
                                                                                                                echo ' (' . $exam_result_value->code . ')';
                                                                                                            } ?></td>
                                                            <?php if ($exam_value->exam_type != "gpa" && $exam_value->exam_type != "school_grade_system") { ?>
                                                                <td><?php echo ($exam_result_value->max_marks); ?></td>
                                                                <?php if ($exam_value->exam_type != "average_passing") { ?>
                                                                    <td><?php echo ($exam_result_value->min_marks); ?></td>
                                                                <?php } ?>
                                                                <td>
                                                                    <?php
                                                                    echo $exam_result_value->get_marks;
                                                                    if ($exam_result_value->attendence == "absent") {
                                                                        $exam_absent_status = 1;
                                                                        echo "&nbsp; " . $this->lang->line('abs');
                                                                    }
                                                                    ?>
                                                                </td>
                                                            <?php } elseif ($exam_value->exam_type == "gpa") { ?>
                                                                <td>
                                                                    <?php
                                                                    $point             = findGradePoints($exam_grade, $exam_value->exam_type, $percentage_grade);
                                                                    $exam_total_points = $exam_total_points + $point;
                                                                    echo two_digit_float($point);
                                                                    ?>
                                                                </td>
                                                                <td> <?php
                                                                        echo $exam_result_value->credit_hours;
                                                                        $exam_credit_hour = $exam_credit_hour + (float) $exam_result_value->credit_hours;
                                                                        ?></td>
                                                                <td><?php
                                                                    echo two_digit_float((float) $exam_result_value->credit_hours * $point);
                                                                    $exam_quality_points = $exam_quality_points + ((float) $exam_result_value->credit_hours * $point);
                                                                    ?></td>
                                                            <?php } ?>
                                                            <?php if ($exam_value->exam_type == "school_grade_system") { ?>
                                                                <td>
                                                                    <?php
                                                                    $stored_grade = isset($exam_result_value->grade) ? trim((string) $exam_result_value->grade) : '';
                                                                    echo html_escape($stored_grade !== '' ? $stored_grade : findExamGrade($exam_grade, $exam_value->exam_type, $percentage_grade));
                                                                    ?>
                                                                </td>
                                                            <?php } elseif ($exam_value->exam_type == "coll_grade_system") { ?>
                                                                <td><?php echo findExamGrade($exam_grade, $exam_value->exam_type, $percentage_grade); ?></td>
                                                            <?php } ?>
                                                            <?php if ($exam_value->exam_type == "basic_system") { ?>
                                                                <td>
                                                                    <?php if ($row_get < $row_min) { ?>
                                                                        <label class="label label-danger" style="margin-right: 5px;"><?php echo $this->lang->line('fail') ?></label>
                                                                    <?php } else { ?>
                                                                        <label class="label label-success" style="margin-right: 5px;"><?php echo $this->lang->line('pass') ?></label>
                                                                    <?php } ?>
                                                                </td>
                                                            <?php } ?>
                                                            <td><?php echo ($exam_result_value->note); ?></td>
                                                        </tr>
                                                <?php
                                                            }
                                                        }
                                                ?>
                                            </tbody>
                                        </table>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="bgtgray">
                                                    <?php
                                                        if ($exam_value->exam_type != "gpa" && $exam_value->exam_type != "school_grade_system") {
                                                            $exam_percentage = ($exam_grand_total > 0) ? ($exam_get_total * 100) / $exam_grand_total : 0;
                                                    ?>
                                                        <div class="col-sm-2 col-lg-2 col-md-2 border-right no-print">
                                                            <div class="description-block">
                                                                <h5 class="description-header"><?php echo $this->lang->line('grand_total'); ?> : <span class="description-text"><?php echo $exam_grand_total; ?></span></h5>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-3 border-right no-print">
                                                            <div class="description-block">
                                                                <h5 class="description-header"><?php echo $this->lang->line('total_obtain_marks'); ?> : <span class="description-text"><?php echo $exam_get_total; ?></span></h5>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-3 col-lg-2 col-md-3 pull no-print">
                                                            <div class="description-block">
                                                                <h5 class="description-header"> <?php echo $this->lang->line('percentage') ?> : <span class="description-text">
                                                                        <?php echo two_digit_float($exam_percentage); ?>
                                                                    </span></h5>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-3 col-lg-1 col-md-3 pull ">
                                                            <div class="description-block">
                                                                <h5 class="description-header"><?php echo $this->lang->line('rank'); ?> : <span class="description-text"><?php echo $exam_value->rank; ?></span></h5>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4 col-lg-4 col-md-4 border-right no-print">
                                                            <div class="description-block">
                                                                <h5 class="description-header"><?php echo $this->lang->line('result'); ?> :<span class="description-text">
                                                                        <?php
                                                                        if ($total_exams) {
                                                                            if ($exam_value->exam_type == "average_passing") {
                                                                                if ($exam_value->passing_percentage <= $exam_percentage) {
                                                                                    echo "<span class='label bg-green' style='margin-right: 5px;'>" . $this->lang->line('pass') . "</span>";
                                                                                } else {
                                                                                    echo "<span class='label label-danger' style='margin-right: 5px;'>" . $this->lang->line('fail') . "</span>";
                                                                                }
                                                                            } else {
                                                                                if ($exam_absent_status) {
                                                                                    echo "<span class='label label-danger' style='margin-right: 5px;'>" . $this->lang->line('fail') . "</span>";
                                                                                } else {
                                                                                    if ($exam_pass_status) {
                                                                                        echo "<span class='label bg-green' style='margin-right: 5px;'>" . $this->lang->line('pass') . "</span>";
                                                                                    } else {
                                                                                        echo "<span class='label label-danger' style='margin-right: 5px;'>" . $this->lang->line('fail') . "</span>";
                                                                                    }
                                                                                }
                                                                            }
                                                                            echo $this->lang->line('division') . " : " . findExamDivision($marks_division, $exam_percentage);
                                                                        }
                                                                        ?>
                                                                    </span></h5>
                                                            </div>
                                                        </div>
                                                    <?php
                                                        } elseif ($exam_value->exam_type == "gpa") {
                                                    ?>
                                                        <div class="col-sm-3 col-lg-3 col-md-3 pull">
                                                            <div class="description-block">
                                                                <h5 class="description-header">
                                                                    <?php echo $this->lang->line('credit_hours'); ?> :
                                                                    <span class="description-text"><?php echo $exam_credit_hour; ?></span>
                                                                </h5>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-3 pull ">
                                                            <div class="description-block">
                                                                <h5 class="description-header"><?php echo $this->lang->line('rank'); ?> : <span class="description-text"><?php echo $exam_value->rank; ?></span></h5>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-5 pull">
                                                            <div class="description-block">
                                                                <h5 class="description-header">
                                                                    <?php echo $this->lang->line('quality_points'); ?> :<span class="description-text">
                                                                        <?php
                                                                        if ($exam_credit_hour <= 0 || $exam_grand_total <= 0) {
                                                                            echo "--";
                                                                        } else {
                                                                            $exam_grade_percentage = ($exam_get_total * 100) / $exam_grand_total;
                                                                            echo $exam_quality_points . "/" . $exam_credit_hour . '=' . two_digit_float($exam_quality_points / $exam_credit_hour) . " [" . findExamGrade($exam_grade, $exam_value->exam_type, $exam_grade_percentage) . "]";
                                                                        }
                                                                        ?>
                                                                    </span>
                                                                </h5>
                                                            </div>
                                                        </div>
                                                <?php }
                                                    }
                                                ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tshadow mb25">
                                            <h4 class="pagetitleh">
                                                <?php echo $this->lang->line('consolidated_result'); ?>
                                            </h4>
                                            <?php
                                                    $consolidate_exam_result            = false;
                                                    $consolidate_exam_result_percentage = false;
                                                    if ($exam_value->exam_type == "coll_grade_system") {
                                            ?>
                                                <table class="table table-striped ">
                                                    <thead>
                                                        <th><?php echo $this->lang->line('exam') ?></th>
                                                        <?php foreach ($exam_value->exam_result['exams'] as $each_exam_key => $each_exam_value) { ?>
                                                            <th><?php echo $each_exam_value->exam; ?></th>
                                                        <?php } ?>
                                                        <th><?php echo $this->lang->line('consolidate') ?></th>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td><?php echo $this->lang->line('marks_obtained'); ?></td>
                                                            <?php
                                                            $consolidate_get_total            = 0;
                                                            $consolidate_get_total_percentage = 0;
                                                            $consolidate_max_total            = 0;
                                                            if (!empty($exam_value->exam_result['exams'])) {
                                                                $consolidate_exam_result = "pass";
                                                                foreach ($exam_value->exam_result['exams'] as $each_exam_key => $each_exam_value) {
                                                            ?>
                                                                    <td>
                                                                        <?php
                                                                        $consolidate_each    = getCalculatedExam($exam_value->exam_result['exam_result'], $each_exam_value->id);
                                                                        $exam_get_percentage = ($consolidate_each->max_marks > 0) ? ($consolidate_each->get_marks * 100) / $consolidate_each->max_marks : 0;
                                                                        $consolidate_get_percentage_mark = getConsolidateRatio($exam_value->exam_result['exam_connection_list'], $each_exam_value->id, $consolidate_each->get_marks, $exam_get_percentage);
                                                                        if ($consolidate_each->exam_status == "fail") {
                                                                            $consolidate_exam_result = "fail";
                                                                        }
                                                                        echo $consolidate_get_percentage_mark['exam_consolidate_marks'] . " (" . $consolidate_get_percentage_mark['exam_weightage'] . "%)";
                                                                        $consolidate_get_total_percentage += ($consolidate_get_percentage_mark['exam_consolidate_percentage']);
                                                                        $consolidate_get_total += ($consolidate_get_percentage_mark['exam_consolidate_marks']);
                                                                        $consolidate_max_total += ($consolidate_each->max_marks);
                                                                        ?>
                                                                    </td>
                                                            <?php }
                                                            } ?>
                                                            <td>
                                                                <?php
                                                                echo two_digit_float($consolidate_get_total_percentage) . " [" . findExamGrade($exam_grade, $exam_value->exam_type, $consolidate_get_total_percentage) . "]";
                                                                $consolidate_exam_result_percentage = $consolidate_get_total_percentage;
                                                                ?>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            <?php
                                                    } elseif ($exam_value->exam_type == "basic_system" || $exam_value->exam_type == "average_passing") {
                                            ?>
                                                <table class="table table-striped ">
                                                    <thead>
                                                        <th><?php echo $this->lang->line('exam'); ?></th>
                                                        <?php foreach ($exam_value->exam_result['exams'] as $each_exam_key => $each_exam_value) { ?>
                                                            <th><?php echo $each_exam_value->exam; ?></th>
                                                        <?php } ?>
                                                        <th><?php echo $this->lang->line('consolidate'); ?></th>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td><?php echo $this->lang->line('marks_obtained'); ?></td>
                                                            <?php
                                                            $consolidate_get_total            = 0;
                                                            $consolidate_max_total            = 0;
                                                            $consolidate_get_total_percentage = 0;
                                                            if (!empty($exam_value->exam_result['exams'])) {
                                                                $consolidate_exam_result = "pass";
                                                                foreach ($exam_value->exam_result['exams'] as $each_exam_key => $each_exam_value) {
                                                            ?>
                                                                    <td>
                                                                        <?php
                                                                        $consolidate_each = getCalculatedExam($exam_value->exam_result['exam_result'], $each_exam_value->id);
                                                                        $exam_get_percentage = ($consolidate_each->max_marks > 0) ? ($consolidate_each->get_marks * 100) / $consolidate_each->max_marks : 0;
                                                                        $consolidate_get_percentage_mark = getConsolidateRatio($exam_value->exam_result['exam_connection_list'], $each_exam_value->id, $consolidate_each->get_marks, $exam_get_percentage);
                                                                        if ($exam_value->exam_type == "average_passing") {
                                                                            if ($each_exam_value->passing_percentage > $exam_get_percentage) {
                                                                                $consolidate_exam_result = "fail";
                                                                            }
                                                                        } elseif ($consolidate_each->exam_status == "fail") {
                                                                            $consolidate_exam_result = "fail";
                                                                        }
                                                                        echo two_digit_float($consolidate_get_percentage_mark['exam_consolidate_marks']) . " (" . $consolidate_get_percentage_mark['exam_weightage'] . "%)";
                                                                        $consolidate_get_total += ($consolidate_get_percentage_mark['exam_consolidate_marks']);
                                                                        $consolidate_get_total_percentage += ($consolidate_get_percentage_mark['exam_consolidate_percentage']);
                                                                        $consolidate_max_total += ($consolidate_each->max_marks);
                                                                        ?>
                                                                    </td>
                                                            <?php }
                                                            } ?>
                                                            <td>
                                                                <?php
                                                                echo two_digit_float($consolidate_get_total_percentage) . " [" . findExamGrade($exam_grade, $exam_value->exam_type, $consolidate_get_total_percentage) . "]";
                                                                $consolidate_exam_result_percentage = $consolidate_get_total_percentage;
                                                                ?>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            <?php
                                                    } elseif ($exam_value->exam_type == "gpa") {
                                            ?>
                                                <table class="table table-striped ">
                                                    <thead>
                                                        <th><?php echo $this->lang->line('exam') ?></th>
                                                        <?php foreach ($exam_value->exam_result['exams'] as $each_exam_key => $each_exam_value) { ?>
                                                            <th><?php echo $each_exam_value->exam; ?></th>
                                                        <?php } ?>
                                                        <th><?php echo $this->lang->line('consolidate'); ?></th>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td><?php echo $this->lang->line('marks_obtained') ?></td>
                                                            <?php
                                                            $consolidate_get_total      = 0;
                                                            $consolidate_subjects_total = 0;
                                                            foreach ($exam_value->exam_result['exams'] as $each_exam_key => $each_exam_value) {
                                                            ?>
                                                                <td>
                                                                    <?php
                                                                    $consolidate_each = getCalculatedExamGradePoints($exam_value->exam_result['exam_result'], $each_exam_value->id, $exam_grade, $exam_value->exam_type);
                                                                    $consolidate_exam_result = ($consolidate_each->return_credit_hours > 0) ? ($consolidate_each->return_quality_point / $consolidate_each->return_credit_hours) : 0;
                                                                    $consolidate_get_percentage_mark = getConsolidateRatio($exam_value->exam_result['exam_connection_list'], $each_exam_value->id, $consolidate_exam_result, 100);
                                                                    echo two_digit_float($consolidate_get_percentage_mark['exam_consolidate_marks']) . " (" . $consolidate_get_percentage_mark['exam_weightage'] . "%)";
                                                                    $consolidate_get_total += ($consolidate_get_percentage_mark['exam_consolidate_marks']);
                                                                    $consolidate_subjects_total += $consolidate_each->total_exams;
                                                                    ?>
                                                                </td>
                                                            <?php } ?>
                                                            <td>
                                                                <?php
                                                                $consolidate_percentage_grade = ($consolidate_get_total * 100) / 10;
                                                                $consolidate_exam_result_percentage = $consolidate_percentage_grade;
                                                                echo (two_digit_float($consolidate_get_total, 2, '.', '')) . " [" . findExamGrade($exam_grade, $exam_value->exam_type, $consolidate_percentage_grade) . "]";
                                                                ?>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            <?php
                                                    }
                                                    if ($consolidate_exam_result) {
                                            ?>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="bgtgray">
                                                            <?php if ($exam_value->exam_type != "gpa" && $exam_value->exam_type != "school_grade_system") { ?>
                                                                <div class="col-sm-3 pull no-print">
                                                                    <div class="description-block">
                                                                        <h5 class="description-header"><?php echo $this->lang->line('result') ?> :
                                                                            <span class="description-text">
                                                                                <?php if ($consolidate_exam_result == "pass") { ?>
                                                                                    <span class='label label-success' style="margin-right: 5px;"><?php echo $this->lang->line('pass'); ?></span>
                                                                                <?php } else { ?>
                                                                                    <span class='label label-danger' style="margin-right: 5px;"><?php echo $this->lang->line('fail'); ?></span>
                                                                                <?php } ?>
                                                                            </span>
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                            <?php } ?>
                                                            <?php if ($consolidate_exam_result_percentage) { ?>
                                                                <div class="col-sm-3 border-right no-print">
                                                                    <div class="description-block">
                                                                        <h5 class="description-header"><?php echo $this->lang->line('division'); ?> :<span class="description-text">
                                                                                <?php echo findExamDivision($marks_division, $consolidate_exam_result_percentage); ?>
                                                                            </span></h5>
                                                                    </div>
                                                                </div>
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                </div>
                                        </div>
                    <?php }
                                                }
                                            }
                                        }
                                    } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- student incident comments -->
<div class="modal fade" id="commentmodel" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content modal-media-content">
            <div class="modal-header modal-media-header">
                <div>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="box-title"><?php echo $this->lang->line('comments'); ?></h4>
                </div>
            </div>
            <div class="">
                <div class="modal-body pt0 pb0 relative bg-e6">
                    <form id="formadd" method="post" class="ptt10 mb10 place-italic" enctype="multipart/form-data">
                        <input type="hidden" name="student_incident_id" id="student_incident_id">
                        <div class="clearfix">
                            <div class="d-flex justify-content-between gap-1">
                                <textarea name="comment" cols="10" rows="2" placeholder="<?php echo $this->lang->line('type_your_comment'); ?>" class="form-control resize-auto border-radius-1 max-height-40"></textarea>
                                <button type="submit" class="btn btn-primary pr10 overflow-inherit max-height-40" id="submit" data-loading-text="<i class='fa fa-spinner fa-spin '></i> <?php echo $this->lang->line('please_wait'); ?>"><?php echo $this->lang->line('send') ?></button>
                            </div>
                        </div>
                    </form>
                    <div class="scroll-area-inside">
                        <ul class="user-progress">
                            <div id="messagedetails"></div>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $('.comments').click(function() {
        var student_incident_id = $(this).attr('data-record-id');
        $('#student_incident_id').val(student_incident_id);
        $('#commentmodel').modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
        getmessage(student_incident_id);
    })
    $("#formadd").on('submit', (function(e) {
        e.preventDefault();
        var student_incident_id = $('#student_incident_id').val();
        var $this = $(this).find("button[type=submit]:focus");
        $.ajax({
            url: "<?php echo site_url("behaviour/studentincidentcomments/addmessage"); ?>",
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
                if (res.status == "fail") {
                    var message = "";
                    $.each(res.error, function(index, value) {
                        message += value;
                    });
                    errorMsg(message);
                } else {
                    successMsg(res.message);
                    $('#formadd')[0].reset();
                    getmessage(student_incident_id);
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

    function getmessage(student_incident_id) {
        $('#messagedetails').html('');
        $.ajax({
            url: "<?php echo site_url("behaviour/studentincidentcomments/getmessage"); ?>",
            type: "POST",
            data: {
                student_incident_id: student_incident_id
            },
            dataType: 'json',
            success: function(res) {
                if (res.status == "success") {
                    $('#messagedetails').html(res.page);
                } else {
                    $('#messagedetails').html('');
                }
            }
        });
    }

    function delete_comment(id, student_incident_id) {
        if (confirm("<?php echo $this->lang->line('delete_confirm'); ?>") == true) {
            $.ajax({
                url: "<?php echo site_url("behaviour/studentincidentcomments/delete_comment"); ?>",
                type: "POST",
                data: {
                    id: id
                },
                success: function(res) {
                    getmessage(student_incident_id);
                }
            });
        }
    }
</script>
<script type="text/javascript">
    $("#myTimelineButton").click(function() {
        $("#reset").click();
        $('.transport_fees_title').html("<b><?php echo $this->lang->line('add_timeline'); ?></b>");
        $(".dropify-clear").click();
        $('#myTimelineModal').modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
    });
    $(".myTransportFeeBtn").click(function() {
        $("span[id$='_error']").html("");
        $('#transport_amount').val("");
        $('#transport_amount_discount').val("0");
        $('#transport_amount_fine').val("0");
        var student_session_id = $(this).data("student-session-id");
        $('.transport_fees_title').html("<b><?php echo $this->lang->line('upload_documents'); ?></b>");
        $('#transport_student_session_id').val(student_session_id);
        $('#myTransportFeesModal').modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
    });
</script>
<div class="modal fade" id="myTimelineModal" role="dialog">
    <div class="modal-dialog modal-sm400">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title title transport_fees_title"></h4>
            </div>
            <div class="">
                <div class="">
                    <form id="timelineform" name="timelineform" method="post" enctype="multipart/form-data">
                        <div class="modal-body pb0">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div id='timeline_hide_show' class="row">
                                <input type="hidden" name="student_id" value="<?php echo $student["id"] ?>" id="student_id">
                                <div class=" col-md-12">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('title'); ?></label><small class="req"> *</small>
                                        <input id="timeline_title" name="timeline_title" placeholder="" type="text" class="form-control" />
                                        <span class="text-danger"><?php echo form_error('timeline_title'); ?></span>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('date'); ?></label><small class="req"> *</small>
                                        <input id="timeline_date" value="<?php echo set_value('timeline_date', date($this->customlib->getSchoolDateFormat())); ?>" name="timeline_date" placeholder="" type="text" class="form-control date" />
                                        <span class="text-danger"><?php echo form_error('timeline_date'); ?></span>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('description'); ?></label>
                                        <textarea id="timeline_desc" name="timeline_desc" placeholder="" class="form-control"></textarea>
                                        <span class="text-danger"><?php echo form_error('description'); ?></span>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('attach_document'); ?></label>
                                        <div class=""><input id="timeline_doc_id" name="timeline_doc" placeholder="" type="file" class="filestyle form-control" data-height="40" value="<?php echo set_value('timeline_doc'); ?>" />
                                            <span class="text-danger"><?php echo form_error('timeline_doc'); ?></span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="labeltopmb0"><?php echo $this->lang->line('visible_to_this_person'); ?></label>
                                        <input class="valign-top" id="visible_check" checked="checked" name="visible_check" value="yes" placeholder="" type="checkbox" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-info pull-right" id="submit" data-loading-text="<i class='fa fa-spinner fa-spin '></i> <?php echo $this->lang->line('please_wait'); ?>"><?php echo $this->lang->line('save') ?></button>
                            <button type="reset" id="reset" style="display: none" class="btn btn-info pull-right"><?php echo $this->lang->line('reset'); ?></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="myTransportFeesModal" role="dialog">
    <div class="modal-dialog modal-sm400">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title title text-center transport_fees_title"></h4>
            </div>
            <div class="">
                <div class="">
                    <div class="">
                        <input type="hidden" class="form-control" id="transport_student_session_id" value="0" readonly="readonly" />
                        <form id="form1" name="employeeform" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="modal-body">
                                <div id='upload_documents_hide_show'>
                                    <input type="hidden" name="student_id" value="<?php echo $student_doc_id; ?>" id="student_id">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('title'); ?><small class="req"> *</small></label>
                                        <input id="first_title" name="first_title" placeholder="" type="text" class="form-control" value="<?php echo set_value('first_title'); ?>" />
                                        <span class="text-danger"><?php echo form_error('first_title'); ?></span>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('documents'); ?><small class="req"> *</small></label>
                                        <div class="">
                                            <input id="first_doc_id" name="first_doc[]" placeholder="" type="file" class="filestyle form-control" data-height="40" value="<?php echo set_value('first_doc'); ?>" multiple />
                                            <span class="text-danger"><?php echo form_error('first_doc'); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer" style="clear:both">
                                <button type="submit" class="btn btn-info pull-right" id="submit" data-loading-text="<i class='fa fa-spinner fa-spin '></i> <?php echo $this->lang->line('please_wait'); ?>"><?php echo $this->lang->line('save') ?></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="google_drive_model" role="dialog">
    <div class="modal-dialog modal-sm400">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title title text-center"><?php echo $this->lang->line('upload_through_google_drive'); ?></h4>
            </div>
            <div class="">
                <div class="">
                    <div class="">
                        <form role="form" class="validateTitle" method="post" action="<?php echo base_url('student/searchvalidationtitle'); ?>">
                            <div class="modal-body">
                                <div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('title'); ?><small class="req"> *</small></label>
                                        <input id="image_first_title" name="image_first_title" placeholder="" type="text" class="form-control" value="<?php echo set_value('image_first_title'); ?>" />
                                        <span class="text-danger error_image_first_title"><?php echo form_error('image_first_title'); ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer" style="clear:both">
                                <button type="submit" id="authorize_button" class="btn btn-xs btn-primary "> <i class="fa fa-upload"></i> <?php
                                                                                                                                            echo $this->lang->line('upload_documents'); ?></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="scheduleModal" class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title_logindetail"></h4>
            </div>
            <div class="modal-body_logindetail">
            </div>
            <div class="modal-footer clearboth">
                <button type="button" class="btn btn-primary" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="disable_modal" tabindex="-1" role="dialog" aria-labelledby="evaluation" style="padding-left: 0 !important">
    <div class="modal-dialog " role="document">
        <div class="modal-content modal-media-content">
            <div class="modal-header modal-media-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="box-title"><?php echo $this->lang->line('disable_student') ?></h4>
            </div>
            <form role="form" id="disable_form" method="post" enctype="multipart/form-data" action="">
                <div class="modal-body pb0">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="pwd"><?php echo $this->lang->line('reason'); ?></label><small class="req"> *</small>
                                <input type="hidden" name="student_id" id="disstudent_id">
                                <select class="form-control" name="reason" id="reason">
                                    <option value=""><?php echo $this->lang->line('select') ?></option>
                                    <?php
                                    foreach ($reason as $value) {
                                    ?>
                                        <option value="<?php echo $value['id'] ?>"><?php echo $value['reason'] ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="pwd"><?php echo $this->lang->line('date'); ?><small class="req"> *</small></label>
                                <input name="disable_date" id="disable_date" class="form-control date" value="<?php echo date($this->customlib->getSchoolDateFormat()); ?>" type="text" readonly="readonly" />
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="pwd"><?php echo $this->lang->line('note'); ?></label>
                                <textarea name="note" id="note" class="form-control"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    <button class="btn btn-info pull-right" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Please wait" value=""><?php echo $this->lang->line('save'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="edittimelineModal" role="dialog">
    <div class="modal-dialog modal-sm400">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><?php echo $this->lang->line('edit_timeline'); ?></h4>
            </div>
            <form id="edittimelineform" name="timelineform" method="post" action="<?php echo base_url() . "admin/timeline/add_staff_timeline" ?>" enctype="multipart/form-data">
                <div class="modal-body pb0">
                    <?php echo $this->customlib->getCSRF(); ?>
                    <div id="edittimelinedata"></div>
                </div>
                <div class="modal-footer" style="clear:both">
                    <button type="submit" class="btn btn-info pull-right" id="submit" data-loading-text="<i class='fa fa-spinner fa-spin '></i> <?php echo $this->lang->line('please_wait'); ?>"><?php echo $this->lang->line('save') ?></button>
                    <button type="reset" id="reset" style="display: none" class="btn btn-info pull-right"><?php echo $this->lang->line('reset'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function(e) {
        $('#myTransportFeesModal').on('hidden.bs.modal', function() {
            $(this).find('form').trigger('reset');
            $(".dropify-clear").click();
        })
    });
    $("#timelineform").on('submit', (function(e) {
        e.preventDefault();
        var $this = $(this).find("button[type=submit]:focus");
        $.ajax({
            url: "<?php echo site_url("admin/timeline/add") ?>",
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
                if (res.status == "fail") {
                    var message = "";
                    $.each(res.error, function(index, value) {
                        message += value;
                    });
                    errorMsg(message);
                } else {
                    successMsg(res.message);
                    window.location.reload(true);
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

    function delete_timeline(id) {
        var student_id = $("#student_id").val();
        if (confirm('<?php echo $this->lang->line("delete_confirm") ?>')) {
            $.ajax({
                url: '<?php echo base_url(); ?>admin/timeline/delete_timeline/',
                type: 'post',
                data: {
                    id: id
                },
                dataType: 'JSON',
                success: function(res) {
                    if (res.status == 'success') {
                        successMsg(res.message);
                        window.location.reload(true);
                    }
                },
                error: function() {
                    alert("<?php echo $this->lang->line('fail'); ?>");
                }
            });
        }
    }

    function disable_student(id) {
        if (confirm("<?php echo $this->lang->line('are_you_sure_you_want_to_disable_this_student') ?>")) {
            $('#disstudent_id').val(id);
            $('#disable_modal').modal('show');
            $('#note').val('');
            $('#reason').val('');
        }
    }
    $("#disable_form").on('submit', (function(e) {
        e.preventDefault();
        var id = $('#disstudent_id').val();
        var $this = $(this).find("button[type=submit]:focus");
        $.ajax({
            url: "<?php echo site_url("student/disable_reason") ?>",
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
                if (res.status == "fail") {
                    var message = "";
                    $.each(res.error, function(index, value) {
                        message += value;
                    });
                    errorMsg(message);
                } else {
                    successMsg(res.message);
                    window.location.reload(true);
                }
            },
            error: function(xhr) {
                alert("<?php echo $this->lang->line('error_occurred_please_try_again') ?>");
                $this.button('reset');
            },
            complete: function() {
                $this.button('reset');
            }
        });
    }));

    function disable(id) {
        if (confirm("<?php echo $this->lang->line('are_you_sure_you_want_to_disable_this_student') ?>")) {
            var student_id = '<?php echo $student["id"] ?>';
            $.ajax({
                type: "post",
                url: base_url + "student/getUserLoginDetails",
                data: {
                    'student_id': student_id
                },
                dataType: "json",
                success: function(response) {
                    var userid = response.id;
                    changeStatus(userid, 'no', 'student');
                }
            });
        } else {
            return false;
        }
    }

    function enable(id, status, role) {
        if (confirm("<?php echo $this->lang->line('are_you_sure_you_want_to_enable_this_record'); ?>")) {
            var student_id = '<?php echo $student["id"] ?>';
            $.ajax({
                type: "post",
                url: base_url + "student/getUserLoginDetails",
                data: {
                    'student_id': student_id
                },
                dataType: "json",
                success: function(response) {
                    var userid = response.id;
                    changeStatus(userid, 'yes', 'student');
                }
            });
            $.ajax({
                type: "post",
                url: base_url + "student/enablestudent/" + student_id,
                data: {
                    'student_id': student_id
                },
                dataType: "json",
                success: function(data) {
                    window.location.reload(true);
                }
            });
        } else {
            return false;
        }
    }

    function changeStatus(rowid, status = 'no', role = 'student') {
        var base_url = '<?php echo base_url() ?>';
        $.ajax({
            type: "POST",
            url: base_url + "admin/users/changeStatus",
            data: {
                'id': rowid,
                'status': status,
                'role': role
            },
            dataType: "json",
            success: function(data) {
                successMsg(data.msg);
            }
        });
    }
    $(document).ready(function() {
        $.extend($.fn.dataTable.defaults, {
            searching: false,
            ordering: false,
            paging: false,
            bSort: false,
            info: false
        });
    });

    function send_password() {
        var base_url = '<?php echo base_url() ?>';
        var student_session_id = '<?php echo $student['student_session_id']; ?>';
        var student_id = '<?php echo $student['id']; ?>';
        var username = '<?php echo $student['username']; ?>';
        var password = '<?php echo $student['password']; ?>';
        var contact_no = '<?php echo $student['mobileno']; ?>';
        var email = '<?php echo $student['email']; ?>';
        var admission_no = '<?php echo $student['admission_no']; ?>';
        $.ajax({
            type: "post",
            url: base_url + "student/sendpassword",
            data: {
                student_id: student_id,
                username: username,
                password: password,
                contact_no: contact_no,
                email: email,
                admission_no: admission_no,
                student_session_id: student_session_id
            },
            success: function(response) {
                successMsg('<?php echo $this->lang->line('message_successfully_sent'); ?>');
            }
        });
    }

    function send_parent_password() {
        var base_url = '<?php echo base_url() ?>';
        var student_id = '<?php echo $student['id']; ?>';
        var student_session_id = '<?php echo $student['student_session_id']; ?>';
        var username = '<?php echo $guardian_credential['username']; ?>';
        var password = '<?php echo $guardian_credential['password']; ?>';
        var contact_no = '<?php echo $student['guardian_phone']; ?>';
        var email = '<?php echo $student['guardian_email']; ?>';
        var admission_no = '<?php echo $student['admission_no']; ?>';
        $.ajax({
            type: "post",
            url: base_url + "student/send_parent_password",
            data: {
                student_id: student_id,
                username: username,
                password: password,
                contact_no: contact_no,
                email: email,
                admission_no: admission_no,
                student_session_id: student_session_id
            },
            success: function(response) {
                successMsg('<?php echo $this->lang->line('message_successfully_sent'); ?>');
            }
        });
    }
    $(document).on('click', '.schedule_modal', function() {
        $('.modal-title_logindetail').html("");
        $('.modal-title_logindetail').html("<?php echo $this->lang->line('login_details'); ?>");
        var base_url = '<?php echo base_url() ?>';
        var student_id = '<?php echo $student["id"] ?>';
        var student_name = '<?php echo $this->customlib->getFullName($student["firstname"], $student["middlename"], $student["lastname"], $sch_setting->middlename, $sch_setting->lastname); ?>';
        $.ajax({
            type: "post",
            url: base_url + "student/getlogindetail",
            data: {
                'student_id': student_id
            },
            dataType: "json",
            success: function(response) {
                var data = "";
                data += '<div class="col-md-12">';
                data += '<div class="table-responsive pb10">';
                data += '<p class="lead text text-center ptt10">' + student_name + '</p>';
                data += '<table class="table table-hover">';
                data += '<thead>';
                data += '<tr>';
                data += '<th>' + "<?php echo $this->lang->line('user_type'); ?>" + '</th>';
                data += '<th class="text text-center">' + "<?php echo $this->lang->line('username'); ?>" + '</th>';
                data += '<th class="text text-center">' + "<?php echo $this->lang->line('password'); ?>" + '</th>';
                data += '</tr>';
                data += '</thead>';
                data += '<tbody>';
                $.each(response, function(i, obj) {
                    data += '<tr>';
                    data += '<td><b>' + (obj.role) + '</b></td>';
                    data += '<input type=hidden name=userid id=userid value=' + obj.id + '>';
                    data += '<td class="text text-center">' + obj.username + '</td> ';
                    data += '<td class="text text-center">' + obj.password + '</td> ';
                    data += '</tr>';
                });
                data += '</tbody>';
                data += '</table>';
                data += '<b class="lead text bs-text-primary" style="font-size:14px;padding-left: 5px;"> ' + "<?php echo $this->lang->line('login_url'); ?>" + ': ' + base_url + 'site/userlogin</b>';
                data += '</div>  ';
                data += '</div>  ';
                $('.modal-body_logindetail').html(data);
                $("#scheduleModal").modal('show');
            }
        });
    });

    function firstToUpperCase(str) {
        return str.substr(0, 1).toUpperCase() + str.substr(1);
    }
    $(document).ready(function() {
        getExamResult();
        $('.detail_popover').popover({
            placement: 'right',
            title: '',
            trigger: 'hover',
            container: 'body',
            html: true,
            content: function() {
                return $(this).closest('td').find('.fee_detail_popover').html();
            }
        });
    });
    $(document).ready(function() {
        $('#disable_modal,#scheduleModal').modal({
            backdrop: 'static',
            keyboard: false,
            show: false
        });
    });

    function getExamResult(student_session_id) {
        if (student_session_id != "") {
            $('.examgroup_result').html("");
            $.ajax({
                type: "POST",
                url: baseurl + "admin/examresult/getStudentCurrentResult",
                data: {
                    'student_session_id': 17
                },
                dataType: "JSON",
                beforeSend: function() {},
                success: function(data) {
                    $('.examgroup_result').html(data.result);
                },
                complete: function() {}
            });
        }
    }
</script>
<script type="text/javascript">
    $(document).on('change', '#exam_group_id', function() {
        var exam_group_id = $(this).val();
        if (exam_group_id != "") {
            $('#exam_id').html("");
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "POST",
                url: baseurl + "admin/examgroup/getExamsByExamGroup",
                data: {
                    'exam_group_id': exam_group_id
                },
                dataType: "JSON",
                beforeSend: function() {
                    $('#exam_id').addClass('dropdownloading');
                },
                success: function(data) {
                    console.log(data);
                    $.each(data.result, function(i, obj) {
                        div_data += "<option value=" + obj.id + ">" + obj.exam + "</option>";
                    });
                    $('#exam_id').append(div_data);
                },
                complete: function() {
                    $('#exam_id').removeClass('dropdownloading');
                }
            });
        }
    });
    $("form#form_examgroup").submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var url = form.attr('action');
        var submit_button = $("button[type=submit]");
        $.ajax({
            type: "POST",
            url: url,
            dataType: 'JSON',
            data: form.serialize(),
            beforeSend: function() {
                submit_button.button('loading');
            },
            success: function(data) {
                $('.examgroup_result').html(data.result);
            },
            error: function(xhr) {
                alert("<?php echo $this->lang->line('error_occurred_please_try_again') ?>");
                submit_button.button('reset');
            },
            complete: function() {
                submit_button.button('reset');
            }
        });
    });
    $("#form1").on('submit', (function(e) {
        e.preventDefault();
        var $this = $(this).find("button[type=submit]:focus");
        $.ajax({
            url: "<?php echo site_url("student/create_doc") ?>",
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
                if (res.status == "fail") {
                    var message = "";
                    $.each(res.error, function(index, value) {
                        message += value;
                    });
                    errorMsg(message);
                } else {
                    successMsg(res.message);
                    window.location.reload(true);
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
</script>
<script>
    $('.edit_timeline').click(function() {
        $('#edittimelineModal').modal('show');
        var id = $(this).attr('data-id');
        $.ajax({
            url: "<?php echo site_url("admin/timeline/getstudentsingletimeline") ?>",
            type: "POST",
            data: {
                id: id
            },
            dataType: 'json',
            success: function(response) {
                console.log(response);
                $('#edittimelinedata').html(response.page);
            }
        });
    })
    $("#edittimelineform").on('submit', (function(e) {
        e.preventDefault();
        var $this = $(this).find("button[type=submit]:focus");
        $.ajax({
            url: "<?php echo site_url("admin/timeline/editstudenttimeline") ?>",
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
                if (res.status == "fail") {
                    var message = "";
                    $.each(res.error, function(index, value) {
                        message += value;
                    });
                    errorMsg(message);
                } else {
                    successMsg(res.message);
                    window.location.reload(true);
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

    function ajax_attendance(id, year) {
        var base_url = '<?php echo base_url() ?>';
        $.ajax({
            url: base_url + 'student/ajax_attendance/',
            type: 'POST',
            data: {
                id: id,
                year: year
            },
            success: function(result) {
                $("#ajaxattendance").html(result);
            }
        });
    }
</script>
<script type="text/javascript">
    function openMarksheetPrintWindow(htmlContent, docTitle) {
        var printWindow = window.open('', '_blank', 'width=960,height=720,scrollbars=yes');
        if (!printWindow) {
            window.print();
            return;
        }

        var styles = `
        <style>
            * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            @page { size: A4 portrait; margin: 12mm; }
            body { font-family: "DejaVu Sans", "Segoe UI", Arial, sans-serif; font-size: 12px; color: #1f2937; margin: 0; padding: 0; background: #fff; }
            .marksheet-wrapper { width: 100%; border: 2px solid #1e3a5f; padding: 16px 18px; background: #fff; }
            .marksheet-school-header { display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #1e3a5f; padding-bottom: 12px; margin-bottom: 12px; gap: 12px; }
            .marksheet-logo-col, .marksheet-photo-col { width: 82px; flex: 0 0 82px; text-align: center; }
            .marksheet-school-logo { max-width: 76px; max-height: 76px; object-fit: contain; }
            .marksheet-student-photo { width: 72px; height: 84px; object-fit: cover; border: 1.5px solid #374151; border-radius: 3px; }
            .marksheet-school-info { flex: 1; text-align: center; }
            .marksheet-school-name { margin: 0 0 4px 0; font-size: 20px; font-weight: 700; color: #1e3a5f; }
            .marksheet-school-meta { margin: 2px 0; font-size: 11px; color: #4b5563; }
            .marksheet-doc-badge { display: inline-block; margin-top: 6px; padding: 3px 12px; font-size: 11px; font-weight: 700; background: #1e3a5f; color: #fff; border-radius: 2px; }
            .marksheet-student-box { width: 100%; border-collapse: collapse; margin-bottom: 14px; font-size: 11.5px; }
            .marksheet-student-box td { border: 1px solid #9ca3af; padding: 6px 9px; }
            .marksheet-student-box td.ms-label { background: #f1f5f9; font-weight: 600; color: #1e3a5f; width: 17%; }
            .marksheet-student-box td.ms-val { width: 33%; color: #111827; }
            .marksheet-exam-block { margin-bottom: 14px; page-break-inside: avoid; break-inside: avoid; }
            .marksheet-exam-title { margin: 0 0 8px 0; padding: 6px 10px; background: #e2e8f0; border-left: 4px solid #1e3a5f; font-size: 13.5px; font-weight: 700; color: #0f172a; }
            .marksheet-marks-table { width: 100%; border-collapse: collapse; margin-bottom: 8px; font-size: 11.5px; }
            .marksheet-marks-table th, .marksheet-marks-table td { border: 1px solid #9ca3af; padding: 6px 8px; text-align: left; }
            .marksheet-marks-table th { background: #1e3a5f; color: #fff; font-weight: 600; }
            .marksheet-marks-table tbody tr:nth-child(even) { background: #f8fafc; }
            .marksheet-summary-grid { display: flex; flex-wrap: wrap; border: 1px solid #9ca3af; background: #f8fafc; width: 100%; }
            .ms-sum-cell { flex: 1 1 0; min-width: 130px; border-right: 1px solid #cbd5e1; padding: 7px 8px; text-align: center; }
            .ms-sum-cell:last-child { border-right: none; }
            .description-header { margin: 0; font-size: 11px; font-weight: 700; color: #1e3a5f; }
            .description-text { font-weight: 600; color: #111827; }
            .label { display: inline-block; padding: 2px 6px; font-size: 10px; font-weight: 700; border-radius: 2px; color: #fff; }
            .label-success, .ms-badge-pass { background-color: #15803d !important; color: #fff !important; }
            .label-danger, .ms-badge-fail { background-color: #b91c1c !important; color: #fff !important; }
            .marksheet-footer { display: flex; justify-content: space-between; align-items: flex-end; margin-top: 38px; padding-top: 10px; gap: 24px; page-break-inside: avoid; break-inside: avoid; }
            .ms-sign-box { flex: 1; text-align: center; }
            .ms-sign-line { border-top: 1px solid #374151; width: 75%; margin: 0 auto 5px auto; }
            .ms-sign-title { margin: 0; font-size: 11px; font-weight: 600; color: #1f2937; }
        </style>
        `;

        printWindow.document.open();
        printWindow.document.write('<!DOCTYPE html><html><head><title>' + (docTitle || 'Marksheet') + '</title>' + styles + '</head><body>' + htmlContent + '</body></html>');
        printWindow.document.close();

        printWindow.onload = function() {
            printWindow.focus();
            printWindow.print();
            setTimeout(function() {
                printWindow.close();
            }, 300);
        };
    }

    function printSingleExam(examIndex, btnEl) {
        var target = document.getElementById('single_exam_print_' + examIndex);

        var marksheetId = btnEl ? (btnEl.getAttribute('data-marksheet-id') || '') : '';
        var examStudentId = btnEl ? (btnEl.getAttribute('data-exam-student-id') || '') : '';
        var examId = btnEl ? (btnEl.getAttribute('data-exam-id') || '') : '';
        var examGroupId = btnEl ? (btnEl.getAttribute('data-exam-group-id') || '') : '';
        var examType = btnEl ? (btnEl.getAttribute('data-exam-type') || '').toLowerCase().trim() : '';

        var marksheetTemplate = marksheetId;

        var studentId = "<?php echo isset($student['id']) ? (int) $student['id'] : 0; ?>";

        // Pre-Secondary Examination Marksheet dedicated template override.
        if (examType === 'pre_secondary_marksheet') {
            marksheetTemplate = 'preset:pre_secondary_marksheet';
        } else if (
            examType === 'activity_based_class_1_2' ||
            examType === 'marks_grades_remarks_class_3_5' ||
            examType === 'subject_marks_grades_remarks_class_3_5'
        ) {
            marksheetTemplate = 'preset:activity_based_class_1_2';
        }

        // School grading preset fallback.
        if (!marksheetTemplate && examType === 'school_grade_system') {
            marksheetTemplate =
                (btnEl && btnEl.getAttribute('data-marksheet-template')) ||
                'preset:preprimary_class_report';
        }

        function fallbackToLocalPrint() {
            if (target) {
                openMarksheetPrintWindow(target.innerHTML, 'Exam Marksheet');
            }
        }

        // Validate required request data.
        if (!marksheetTemplate || !examStudentId || !examId || !examGroupId) {
            fallbackToLocalPrint();
            return;
        }

        // Open tab immediately to prevent popup blocking.
        var pdfWindow = window.open('about:blank', '_blank');

        if (!pdfWindow) {
            alert('Please allow pop-ups to open the marksheet PDF.');
            return;
        }

        var $btn = $(btnEl);

        $.ajax({
            type: 'POST',
            url: baseurl + 'admin/examresult/pdftmarksheet',

            data: {
                marksheet_template: marksheetTemplate,
                type: 'download',
                exam_group_class_batch_exam_student_id: examStudentId,
                student_id: studentId,
                post_exam_id: examId,
                post_exam_group_id: examGroupId
            },

            xhr: function() {
                var xhr = new XMLHttpRequest();
                xhr.responseType = 'blob';
                return xhr;
            },

            beforeSend: function() {
                if ($btn.length && typeof $btn.button === 'function') {
                    $btn.button('loading');
                }
            },

            success: function(blobData) {

                var pdfBlob = (blobData instanceof Blob) ?
                    blobData :
                    new Blob([blobData], {
                        type: 'application/pdf'
                    });

                // Verify PDF response before opening.
                var reader = new FileReader();

                reader.onload = function() {

                    if (reader.result !== '%PDF-') {
                        pdfWindow.close();
                        fallbackToLocalPrint();
                        return;
                    }

                    var pdfUrl = window.URL.createObjectURL(pdfBlob);

                    pdfWindow.location.href = pdfUrl;

                    setTimeout(function() {
                        window.URL.revokeObjectURL(pdfUrl);
                    }, 60000);
                };

                reader.onerror = function() {
                    pdfWindow.close();
                    fallbackToLocalPrint();
                };

                reader.readAsText(pdfBlob.slice(0, 5));
            },

            error: function() {

                if (pdfWindow && !pdfWindow.closed) {
                    pdfWindow.close();
                }

                fallbackToLocalPrint();
            },

            complete: function() {
                if ($btn.length && typeof $btn.button === 'function') {
                    $btn.button('reset');
                }
            }
        });
    }

    function getAllExamsPrintHtml(target) {
        // The container also holds hidden per-exam print copies. Remove them
        // from the combined print output to prevent duplicate pages.
        var printClone = target.cloneNode(true);
        printClone.querySelectorAll('[id^="single_exam_print_"]').forEach(function(element) {
            element.remove();
        });
        return printClone.innerHTML;
    }

    function printAllExams() {
        var target = document.getElementById('all_exams_print_container');
        if (!target) {
            return;
        }
        openMarksheetPrintWindow(getAllExamsPrintHtml(target), 'All Exams Marksheet');
    }

    function printDiv() {
        var studentId = "<?php echo isset($student['id']) ? (int) $student['id'] : 0; ?>";
        var studentSessionId = "<?php echo isset($student['student_session_id']) ? (int) $student['student_session_id'] : 0; ?>";
        if (!studentId) {
            return;
        }
        var pdfWindow = window.open('about:blank', '_blank');
        if (!pdfWindow) {
            alert('Please allow pop-ups to open the consolidated marksheet PDF.');
            return;
        }
        $.ajax({
            type: 'POST',
            url: baseurl + 'admin/examresult/consolidated_pdf',
            data: {
                student_id: studentId,
                student_session_id: studentSessionId,
                type: 'preview'
            },
            xhr: function() {
                var xhr = new XMLHttpRequest();
                xhr.responseType = 'blob';
                return xhr;
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'application/pdf'
                });
                var pdfUrl = window.URL.createObjectURL(blob);
                pdfWindow.location = pdfUrl;
            },
            error: function() {
                pdfWindow.close();
                alert('Unable to generate consolidated marksheet PDF.');
            }
        });
    }

    function printDivCbse() {
        document.getElementById("cbseexam").style.display = "none";
        var divElements = document.getElementById('cbseexam').innerHTML;
        var oldPage = document.body.innerHTML;
        document.body.innerHTML =
            "<html><head><title></title></head><body>" +
            divElements + "</body>";
        window.print();
        document.body.innerHTML = oldPage;
        location.reload(true);
    }
</script>
<script type="text/javascript">
    $(document).on('click', '.print_student_details', function() {
        let $button_ = $(this);
        var student_id = "<?php echo $student["id"] ?>";
        var admission_no = $(this).attr('data-admission_no');
        var student_name = $(this).attr('data-student_name');
        $.ajax({
            type: 'POST',
            url: baseurl + 'student/printStudentDetails',
            data: {
                'student_id': student_id
            },
            beforeSend: function() {
                $button_.button('loading');
            },
            xhr: function() {
                var xhr = new XMLHttpRequest();
                xhr.responseType = 'blob';
                return xhr;
            },
            success: function(data, jqXHR, response) {
                var blob = new Blob([data], {
                    type: 'application/pdf'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = student_name + '_' + admission_no + '.pdf';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                $button_.button('reset');
            },
            error: function(xhr, status, error) {
                console.error("Error occurred:", status, error);
                $button_.button('reset');
            },
            complete: function() {
                $button_.button('reset');
            }
        });
    });
</script>
<?php
function findGradePoints($exam_grade, $exam_type, $percentage)
{
    foreach ($exam_grade as $exam_grade_key => $exam_grade_value) {
        if ($exam_grade_value['exam_key'] == $exam_type) {
            if (!empty($exam_grade_value['exam_grade_values'])) {
                foreach ($exam_grade_value['exam_grade_values'] as $grade_key => $grade_value) {
                    if ($grade_value->mark_from >= $percentage && $grade_value->mark_upto <= $percentage) {
                        return $grade_value->point;
                    }
                }
            }
        }
    }
    return 0;
}
function findExamGrade($exam_grade, $exam_type, $percentage)
{
    foreach ($exam_grade as $exam_grade_key => $exam_grade_value) {
        if ($exam_grade_value['exam_key'] == $exam_type) {
            if (!empty($exam_grade_value['exam_grade_values'])) {
                foreach ($exam_grade_value['exam_grade_values'] as $grade_key => $grade_value) {
                    if ($grade_value->mark_from >= $percentage && $grade_value->mark_upto <= $percentage) {
                        return $grade_value->name;
                    }
                }
            }
        }
    }
    return "";
}
function findExamDivision($marks_division, $percentage)
{
    if (!empty($marks_division)) {
        foreach ($marks_division as $division_key => $division_value) {
            if ($division_value->percentage_from >= $percentage && $division_value->percentage_to <= $percentage) {
                return $division_value->name;
            }
        }
    }
    return "";
}
function getConsolidateRatio($exam_connection_list, $examid, $get_marks, $exam_get_percentage)
{
    if (!empty($exam_connection_list)) {
        foreach ($exam_connection_list as $exam_connection_key => $exam_connection_value) {
            if ($exam_connection_value->exam_group_class_batch_exams_id == $examid) {
                return [
                    'exam_weightage'      => $exam_connection_value->exam_weightage,
                    'exam_consolidate_marks'      => ($get_marks * $exam_connection_value->exam_weightage) / 100,
                    'exam_consolidate_percentage' => ($exam_get_percentage * $exam_connection_value->exam_weightage) / 100
                ];
            }
        }
    }
    return 0;
}
function getCalculatedExamGradePoints($array, $exam_id, $exam_grade, $exam_type)
{
    $object               = new stdClass();
    $return_total_points  = 0;
    $return_total_exams   = 0;
    $return_max_marks     = 0;
    $return_quality_point = 0;
    $return_get_marks     = 0;
    $return_credit_hours  = 0;
    if (!empty($array)) {
        if (!empty($array['exam_result_' . $exam_id])) {
            foreach ($array['exam_result_' . $exam_id] as $exam_key => $exam_value) {
                $return_total_exams++;
                $row_max = (float) $exam_value->max_marks;
                $row_get = (float) $exam_value->get_marks;
                $percentage_grade    = ($row_max > 0) ? ($row_get * 100) / $row_max : 0;
                $point               = findGradePoints($exam_grade, $exam_type, $percentage_grade);
                $return_total_points = $return_total_points + $point;
                $return_quality_point += ($point * (float) $exam_value->credit_hours);
                $return_credit_hours += (float) $exam_value->credit_hours;
                $return_max_marks += $row_max;
                $return_get_marks += $row_get;
            }
        }
    }
    $object->total_max_marks      = $return_max_marks;
    $object->total_get_marks      = $return_get_marks;
    $object->total_points         = $return_total_points;
    $object->total_exams          = $return_total_exams;
    $object->return_quality_point = $return_quality_point;
    $object->return_credit_hours  = $return_credit_hours;
    return $object;
}
function getCalculatedExam($array, $exam_id)
{
    $object              = new stdClass();
    $return_max_marks    = 0;
    $return_get_marks    = 0;
    $return_credit_hours = 0;
    $return_exam_status  = false;
    if (!empty($array)) {
        $return_exam_status = 'pass';
        if (!empty($array['exam_result_' . $exam_id])) {
            foreach ($array['exam_result_' . $exam_id] as $exam_key => $exam_value) {
                if ((float) $exam_value->get_marks < (float) $exam_value->min_marks || $exam_value->attendence != "present") {
                    $return_exam_status = "fail";
                }
                $return_max_marks    = $return_max_marks + ((float) $exam_value->max_marks);
                $return_get_marks    = $return_get_marks + ((float) $exam_value->get_marks);
                $return_credit_hours = $return_credit_hours + ((float) $exam_value->credit_hours);
            }
        }
    }
    $object->credit_hours = $return_credit_hours;
    $object->get_marks    = $return_get_marks;
    $object->max_marks    = $return_max_marks;
    $object->exam_status  = $return_exam_status;
    return $object;
}
//-----------CBSE Exam start----------------------
function find_subject_assessment_exists($subject_assessments, $cbse_exam_timetable_id, $cbse_exam_assessment_type_id)
{
    if (!empty($subject_assessments)) {
        foreach ($subject_assessments as $key => $value) {
            if ($value->id == $cbse_exam_timetable_id) {
                if (!empty($value->subject_assessments)) {
                    foreach ($value->subject_assessments as $askey => $asvalue) {
                        if ($asvalue->cbse_exam_timetable_id == $cbse_exam_timetable_id  && $asvalue->cbse_exam_assessment_type_id == $cbse_exam_assessment_type_id) {
                            return true;
                            break;
                        }
                    }
                }
            }
        }
    }
    return false;
}
function getGrade($grade_array, $Percentage)
{
    if (!empty($grade_array)) {
        foreach ($grade_array as $grade_key => $grade_value) {
            if ($grade_value->minimum_percentage <= $Percentage) {
                return $grade_value->name;
                break;
            } elseif (($grade_value->minimum_percentage >= $Percentage && $grade_value->maximum_percentage <= $Percentage)) {
                return $grade_value->name;
                break;
            }
        }
    }
    return "-";
}
function findAssessmentValue($find_subject_id, $find_cbse_exam_assessment_type_id, $student_value)
{
    $return_array = [
        'maximum_marks' => "",
        'marks' => "",
        'note' => "",
        'is_absent' => "",
    ];
    if (property_exists($student_value, 'subjects')) {
        if (array_key_exists($find_subject_id, $student_value->exam_data['subjects'])) {
            $result_array = ($student_value->exam_data['subjects'][$find_subject_id]['exam_assessments'][$find_cbse_exam_assessment_type_id]);
            $return_array = [
                'maximum_marks' => $result_array['maximum_marks'],
                'marks' => is_null($result_array['marks']) ? "N/A" : $result_array['marks'],
                'note' => $result_array['note'],
                'is_absent' => $result_array['is_absent'],
            ];
        }
    }
    return $return_array;
}
//-----------CBSE Exam End----------------------
?>
<script>
    $(document).on('submit', '.validateTitle', function(e) {
        e.preventDefault();
        var $this = $("button[type=submit][clicked=true]");
        var form = $(this);
        var url = form.attr('action');
        var form_data = form.serializeArray();
        $.ajax({
            url: url,
            type: "POST",
            dataType: 'JSON',
            data: form_data,
            success: function(response) {
                if (!response.status) {
                    $.each(response.error, function(key, value) {
                        $('.error_' + key).html(value);
                    });
                } else {
                    handleAuthClick();
                }
            },
            error: function() {},
            complete: function() {}
        });
    });
</script>
<!--======================ADD GOOGLE DRIVE============================-->
<script type="text/javascript">
    const SCOPES = 'https://www.googleapis.com/auth/drive.file';
    const CLIENT_ID = '<?php echo $googledrivepickersetting['client_id']; ?>';
    const API_KEY = '<?php echo $googledrivepickersetting['api_key']; ?>';
    const APP_ID = '<?php echo $googledrivepickersetting['project_number']; ?>';
    let tokenClient;
    let accessToken = null;
    let pickerInited = false;
    let gisInited = false;
    document.getElementById('authorize_button').style.visibility = 'hidden';

    function gapiLoaded() {
        gapi.load('client:picker', initializePicker);
    }
    async function initializePicker() {
        await gapi.client.load('https://www.googleapis.com/discovery/v1/apis/drive/v3/rest');
        pickerInited = true;
        maybeEnableButtons();
    }

    function gisLoaded() {
        if (!CLIENT_ID || String(CLIENT_ID).trim() === '') {
            return;
        }
        if (typeof google === 'undefined' || !google.accounts || !google.accounts.oauth2) {
            return;
        }
        tokenClient = google.accounts.oauth2.initTokenClient({
            client_id: CLIENT_ID,
            scope: SCOPES,
            callback: '',
        });
        gisInited = true;
        maybeEnableButtons();
    }

    function maybeEnableButtons() {
        if (pickerInited && gisInited) {
            document.getElementById('authorize_button').style.visibility = 'visible';
        }
    }

    function handleAuthClick() {
        $("#google_drive_model").modal("hide");
        tokenClient.callback = async (response) => {
            if (response.error !== undefined) {
                throw (response);
            }
            accessToken = response.access_token;
            document.getElementById('authorize_button').innerText = 'Refresh';
            await createPicker();
        };
        if (accessToken === null) {
            tokenClient.requestAccessToken({
                prompt: 'consent'
            });
        } else {
            tokenClient.requestAccessToken({
                prompt: ''
            });
        }
    }

    function createPicker() {
        const view = new google.picker.View(google.picker.ViewId.DOCS);
        view.setMimeTypes(
            'image/png,image/jpeg,image/jpg,' +
            'application/pdf,' +
            'application/msword,' +
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document,' +
            'application/vnd.ms-excel,' +
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        );
        const picker = new google.picker.PickerBuilder()
            .enableFeature(google.picker.Feature.NAV_HIDDEN)
            .enableFeature(google.picker.Feature.MULTISELECT_ENABLED)
            .setDeveloperKey(API_KEY)
            .setAppId(APP_ID)
            .setOAuthToken(accessToken)
            .addView(view)
            .addView(new google.picker.DocsUploadView())
            .setCallback(pickerCallback)
            .build();
        picker.setVisible(true);
        console.log("accessToken-> " + accessToken);
    }
    async function pickerCallback(data) {
        if (data.action === google.picker.Action.PICKED) {
            let text = `Google Picker response: \n${JSON.stringify(data, null, 2)}\n`;
            const document = data[google.picker.Response.DOCUMENTS][0];
            const fileId = document[google.picker.Document.ID];
            const res = await gapi.client.drive.files.get({
                'fileId': fileId,
                'fields': '*',
            });
            text += `Drive API response for first document: \n${JSON.stringify(res.result, null, 2)}\n`;
            storefile(data);
        }
    }
</script>
<script async defer src="https://apis.google.com/js/api.js" onload="gapiLoaded()"></script>
<script async defer src="https://accounts.google.com/gsi/client" onload="gisLoaded()"></script>
</body>

</html>
<script>
    function opengoogledrivemodel() {
        $("#image_first_title").val("");
        $("#google_drive_model").modal("show");
    }

    function storefile(data) {
        var first_title = $("#image_first_title").val();
        var student_id = "<?php echo $student['id'] ?>";
        $.ajax({
            url: base_url + 'student/save_image',
            type: 'POST',
            dataType: "JSON",
            data: {
                data: data,
                accessToken: accessToken,
                first_title: first_title,
                student_id: student_id
            },
            beforeSend: function() {
                $(".laoder").removeClass("hide");
            },
            success: function(res) {
                if (res.status == "fail") {
                    let message = "";
                    $.each(res.error, function(i, val) {
                        message += val;
                    });
                    errorMsg(message);
                } else {
                    successMsg(res.message);
                    location.reload();
                }
            },
            error: function(xhr, status, error) {
                errorMsg("Something went wrong. Please try again.");
            },
            complete: function() {
                $(".laoder").addClass("hide");
            }
        });
    }
</script>
<!--======================ADD GOOGLE DRIVE============================-->