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
#createClassListTable th.order-col,
#createClassListTable td.class-order-cell {
    text-align: left !important;
    width: 75px;
}
#createClassListTable td.class-order-cell .order-number {
    display: inline-block;
    text-align: left !important;
    float: none !important;
}
#createClassListTable th.action-col {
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
                        <form id="form1" action="<?php echo site_url('classes/createClass'); ?>" method="post" accept-charset="utf-8">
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
                                <?php if(!empty($vehroute)){ ?>
                                    <input type="hidden" name="id" value="<?php echo $vehroute['id']; ?>">
                                    <input type="hidden" name="pre_class_id" value="<?php echo $vehroute['id']; ?>">
                                <?php } ?>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?></label><small class="req"> *</small>
                                    <input autofocus="" id="class" name="class" placeholder="" type="text" class="form-control"  value="<?php echo $vehroute['class'] ?? set_value('class'); ?>" />
                                    <span class="text-danger"><?php echo form_error('class'); ?></span>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('class_order'); ?></label>
                                    <input autofocus="" id="class_order" name="class_order" placeholder="" type="text" class="form-control"  value="<?php echo $vehroute['class_order'] ?? set_value('class_order'); ?>" />
                                    <span class="text-danger"><?php echo form_error('class_order'); ?></span>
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
                            <a href="<?php echo base_url(); ?>classes/createClass" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> <?php echo $this->lang->line('add_class'); ?></a>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive mailbox-messages overflow-visible">
                            <div class="download_label"><?php echo $this->lang->line('class_list'); ?></div>
                            <table id="createClassListTable" class="table table-striped table-bordered table-hover" data-export-title="<?php echo $this->lang->line('class_list');?>">
                                <thead>
                                    <tr>
                                        <th class="order-col" style="text-align: left !important;">Order</th>
                                        <th><?php echo $this->lang->line('class'); ?></th>
                                        <th class="action-col noExport" style="text-align: right !important;"><?php echo $this->lang->line('action'); ?></th>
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
                                            <td class="mailbox-date pull-right">
                                                <?php
                                                if ($this->rbac->hasPrivilege('class', 'can_edit')) {
                                                    ?>  
                                                    <a href="<?php echo base_url(); ?>classes/createClass/<?php echo (int) $vehroute->id; ?>" class="btn btn-primary btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                    <?php
                                                }
                                                if ($this->rbac->hasPrivilege('class', 'can_delete')) {
                                                    ?>  
                                                    <a href="<?php echo base_url(); ?>classes/delete/<?php echo (int) $vehroute->id; ?>" class="btn btn-primary btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('deleting_class'); ?>');">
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
    var currentOrderedIds = <?php echo json_encode(isset($ordered_ids) ? $ordered_ids : array()); ?>;
    var dtInstance = null;

    function refreshOrderNumbers() {
        $('#createClassListTable tbody tr[data-class-id]').each(function (idx) {
            $(this).find('.order-number').text(idx + 1);
        });
    }

    function applyRowOrderToDom(orderedIds) {
        if (!Array.isArray(orderedIds) || !orderedIds.length) return;

        var $tbody = $('#createClassListTable tbody');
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
        if ($.fn.DataTable.isDataTable('#createClassListTable')) {
            $('#createClassListTable').DataTable().destroy();
        }
        dtInstance = $('#createClassListTable').DataTable({
            order: [],
            bSort: false,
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

    function isSameOrder(a, b) {
        if (!Array.isArray(a) || !Array.isArray(b) || a.length !== b.length) return false;
        for (var i = 0; i < a.length; i++) {
            if (parseInt(a[i], 10) !== parseInt(b[i], 10)) return false;
        }
        return true;
    }

    function syncOrderFromServer() {
        $.ajax({
            url: "<?php echo site_url('classes/get_ordered_ids'); ?>",
            type: "GET",
            dataType: "json",
            cache: false,
            success: function (res) {
                if (res && res.status === 'success' && Array.isArray(res.ordered_ids) && res.ordered_ids.length) {
                    if (!isSameOrder(currentOrderedIds, res.ordered_ids)) {
                        currentOrderedIds = res.ordered_ids;
                        renderOrderedRows(currentOrderedIds);
                    }
                }
            }
        });
    }

    $(document).ready(function () {
        setTimeout(function () {
            if (Array.isArray(currentOrderedIds) && currentOrderedIds.length) {
                renderOrderedRows(currentOrderedIds);
            } else {
                initCleanTable();
                refreshOrderNumbers();
            }
        }, 0);

        setInterval(function () {
            if (!document.hidden) {
                syncOrderFromServer();
            }
        }, 3000);

        $(window).on('focus', syncOrderFromServer);
    });
})();
</script>