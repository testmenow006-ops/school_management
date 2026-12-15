<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>

<?php
if (!empty($vehroutelist) && is_array($vehroutelist) && !empty($ordered_ids) && is_array($ordered_ids)) {
    $posMap = array_flip(array_map('intval', $ordered_ids));
    usort($vehroutelist, function ($a, $b) use ($posMap) {
        $idA = (int) $a->id;
        $idB = (int) $b->id;
        $pa  = isset($posMap[$idA]) ? $posMap[$idA] : PHP_INT_MAX;
        $pb  = isset($posMap[$idB]) ? $posMap[$idB] : PHP_INT_MAX;
        if ($pa === $pb) {
            return $idA <=> $idB;
        }
        return $pa <=> $pb;
    });
}
?>

<style>
#classListTable th.order-col,
#classListTable td.class-order-cell {
    text-align: left !important;
    width: 75px;
}
#classListTable td.class-order-cell .order-number {
    display: inline-block;
    text-align: left !important;
    float: none !important;
}
#classListTable th.action-col {
    text-align: right !important;
    padding-right: 12px !important;
}
</style>

<div class="content-wrapper">

    <section class="content-header">
        <h1>
            <i class="fa fa-mortar-board"></i> <?php echo $this->lang->line('academics'); ?>     </h1>
    </section>

    <section class="content">
        <div class="row">
            <?php
            if ($this->rbac->hasPrivilege('class', 'can_add')) {
                ?>  
                <div class="col-md-4">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"><?php echo $this->lang->line('add_class'); ?></h3>
                        </div>
                        <form id="form1" action="<?php echo site_url('classes'); ?>" method="post" accept-charset="utf-8">
                            <div class="box-body">
                                <?php 
                                    if ($this->session->flashdata('msg')) { 
                                        echo $this->session->flashdata('msg');
                                        $this->session->unset_userdata('msg');
                                    } 
                                ?>
                                <?php
                                if (isset($error_message)) {
                                    echo "<div class='alert alert-danger'>" . $error_message . "</div>";
                                }
                                ?>
                                <?php echo $this->customlib->getCSRF(); ?>
                                <div class="form-group">
                                    <label for="class"><?php echo $this->lang->line('class'); ?></label><small class="req"> *</small>
                                    <select autofocus="" id="class" name="class_id" placeholder="Select Class" class="form-control">
                                        <option value="">Select Class </option>
                                        <?php
                                         foreach ($vehroutelist as $vehroute) {
                                            ?>
                                            <option value="<?php echo $vehroute->id; ?>" <?php echo set_select('class', $vehroute->class); ?>><?php echo $vehroute->class; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>

                                    <span class="text-danger"><?php echo form_error('class'); ?></span>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('sections'); ?></label><small class="req"> *</small>

                                    <?php
                                    foreach ($vehiclelist as $vehicle) {
                                        ?>
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="sections[]" value="<?php echo $vehicle['id'] ?>" <?php echo set_checkbox('sections[]', $vehicle['id']); ?> >&nbsp;&nbsp;<?php echo $vehicle['section'] ?>
                                            </label>
                                        </div>
                                        <?php
                                    }
                                    ?>

                                    <span class="text-danger"><?php echo form_error('sections[]'); ?></span>
                                </div>

                            </div>

                            <div class="box-footer">
                                <button type="submit" class="btn btn-info pull-right"><?php echo $this->lang->line('save'); ?></button>
                            </div>
                        </form>
                    </div>

                </div>
            <?php } ?>
            <div class="col-md-<?php
            if ($this->rbac->hasPrivilege('class', 'can_add')) {
                echo "8";
            } else {
                echo "12";
            }
            ?>">
                <div class="box box-primary">
                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix"><?php echo $this->lang->line('class_list'); ?></h3>
                        <div class="box-tools pull-right">
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive mailbox-messages overflow-visible">
                            <div class="download_label"><?php echo $this->lang->line('class_list'); ?></div>
                            <table id="classListTable" class="table table-striped table-bordered table-hover" data-export-title="<?php echo $this->lang->line('class_list');?>">
                                <thead>
                                    <tr>
                                        <th class="order-col" style="text-align: left !important;">Order</th>
                                        <th><?php echo $this->lang->line('class'); ?></th>
                                        <th><?php echo $this->lang->line('sections'); ?></th>
                                        <th class="action-col text-right noExport" style="text-align: right !important;"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $orderNum = 1;
                                    foreach ($vehroutelist as $vehroute) {
                                        ?>
                                        <tr data-class-id="<?php echo (int) $vehroute->id; ?>">
                                            <td class="class-order-cell" style="text-align: left !important;">
                                                <span class="order-number" style="float: none !important; text-align: left !important;"><?php echo $orderNum++; ?></span>
                                            </td>
                                            <td class="mailbox-name">
                                                <?php echo $vehroute->class; ?>
                                            </td>
                                            <td>
                                                <?php
                                                $vehicles = $vehroute->vehicles;
                                                if (!empty($vehicles)) {
                                                    foreach ($vehicles as $key => $value) {
                                                        echo "<div>" . $value->section . "</div>";
                                                    }
                                                }
                                                ?>
                                            </td>
                                            <td class="mailbox-date pull-right">
                                                <?php if ($this->rbac->hasPrivilege('class', 'can_edit')) { ?>
                                                    <button type="button" class="btn btn-default btn-xs move-order-btn" data-id="<?php echo (int) $vehroute->id; ?>" data-dir="up" data-toggle="tooltip" title="Move Up">
                                                        <i class="fa fa-arrow-up"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-default btn-xs move-order-btn" data-id="<?php echo (int) $vehroute->id; ?>" data-dir="down" data-toggle="tooltip" title="Move Down">
                                                        <i class="fa fa-arrow-down"></i>
                                                    </button>
                                                    <a href="<?php echo base_url(); ?>classes/edit/<?php echo (int) $vehroute->id; ?>" class="btn btn-primary btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                <?php } ?>
                                                <?php if ($this->rbac->hasPrivilege('class', 'can_delete')) { ?>
                                                    <a href="<?php echo base_url(); ?>classes/delete/<?php echo (int) $vehroute->id; ?>" class="btn btn-primary btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('deleting_class'); ?>');">
                                                        <i class="fa fa-remove"></i>
                                                    </a>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                        <?php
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

<script>
(function () {
    var initialOrderedIds = <?php echo json_encode(isset($ordered_ids) ? $ordered_ids : array()); ?>;
    var isBusy = false;
    var dtInstance = null;

    function refreshOrderNumbers() {
        $('#classListTable tbody tr[data-class-id]').each(function (idx) {
            $(this).find('.order-number').text(idx + 1);
        });
    }

    function applyRowOrderToDom(orderedIds) {
        if (!Array.isArray(orderedIds) || !orderedIds.length) return;

        var $tbody = $('#classListTable tbody');
        var rowMap = {};

        $tbody.find('tr[data-class-id]').each(function () {
            var id = parseInt($(this).attr('data-class-id'), 10);
            rowMap[id] = $(this);
        });

        orderedIds.forEach(function (id) {
            var numId = parseInt(id, 10);
            if (rowMap[numId]) {
                $tbody.append(rowMap[numId]);
            }
        });

        refreshOrderNumbers();
    }

    function initCleanTable() {
        if (!$.fn.DataTable) return;
        if ($.fn.DataTable.isDataTable('#classListTable')) {
            $('#classListTable').DataTable().destroy();
        }
        dtInstance = $('#classListTable').DataTable({
            order: [],
            pageLength: 50,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]]
        });
    }

    function renderOrderedRows(orderedIds) {
        if (!Array.isArray(orderedIds) || !orderedIds.length) return;

        if (dtInstance) {
            dtInstance.destroy();
            dtInstance = null;
        }

        applyRowOrderToDom(orderedIds);
        initCleanTable();
    }

    function getCsrfPair() {
        var $input = $('input[name="ci_csrf_token"]').first();
        if ($input.length) {
            return { name: $input.attr('name'), value: $input.val() };
        }
        return null;
    }

    function updateCsrfToken(hash) {
        if (hash) {
            $('input[name="ci_csrf_token"]').val(hash);
        }
    }

    $(document).ready(function () {
        setTimeout(function () {
            if (Array.isArray(initialOrderedIds) && initialOrderedIds.length) {
                renderOrderedRows(initialOrderedIds);
            } else {
                initCleanTable();
                refreshOrderNumbers();
            }
        }, 0);
    });

    $(document).on('click', '.move-order-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();

        if (isBusy) return;

        var $btn = $(this);
        var classId = parseInt($btn.attr('data-id'), 10);
        var direction = $btn.attr('data-dir');

        if (!classId || (direction !== 'up' && direction !== 'down')) return;

        $btn.tooltip('hide');

        var payload = {
            class_id: classId,
            direction: direction
        };
        var csrf = getCsrfPair();
        if (csrf && csrf.value) {
            payload[csrf.name] = csrf.value;
        }

        isBusy = true;
        $('.move-order-btn').prop('disabled', true);

        $.ajax({
            url: "<?php echo site_url('classes/reorder'); ?>",
            type: "POST",
            data: payload,
            dataType: "json",
            cache: false,
            success: function (res) {
                if (res && res.csrf_hash) {
                    updateCsrfToken(res.csrf_hash);
                }

                if (res && Array.isArray(res.ordered_ids) && res.ordered_ids.length) {
                    renderOrderedRows(res.ordered_ids);
                }

                if (res && res.status === 'success') {
                    if (typeof successMsg === 'function') {
                        successMsg(res.message || 'Class order updated');
                    }
                } else {
                    if (typeof errorMsg === 'function') {
                        errorMsg((res && res.message) || 'Could not update order');
                    }
                }
            },
            error: function () {
                if (typeof errorMsg === 'function') {
                    errorMsg('Error updating class order');
                }
            },
            complete: function () {
                isBusy = false;
                $('.move-order-btn').prop('disabled', false);
            }
        });
    });
})();
</script>