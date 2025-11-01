<?php if ($view_for == 'add') { ?>


<!-- general form elements -->
<div class="card card-primary">
    <form role="form" id="state_form" action="<?= base_url(''.$redirect.'/save_ajax') ?>" method="POST" enctype="multipart/form-data">
        <div class="card-body">
        <input type="hidden" name="id" id='id' value="<?= $edit_data != "" ? $edit_data['id'] : "" ?>" class="" />
        <div class="form-row">
        <?php foreach($input_field as $_field){?>
            <div class="form-group  col-md-<?= $_field['grid_']?> " style=''>
                <label for="<?= $_field['value']?>"><?= $_field['title']?></label>
                <input id="<?= $_field['id']?>" name='<?= $_field['value']?>' type="<?= $_field['type']?>" class="form-control" value="<?= $edit_data != "" ? $edit_data[$_field['value']] : "" ?>">
            </div>
            <?php }?>
           
            <div class="form-group  col-md-6">
                        <label class="form-label" for='roleID'>Role</label>
                        <div class="" id='roleID_div'>
                            <select class="form-control" id='roleID' name='roleID'>
                            </select>
                        </div>
                    </div>
                    <div class="form-group  col-md-6" >
                        <label class="form-label" for='orgID'>Organization</label>
                        <div class="" id='orgID_div'>
                            <select class="form-control" id='orgID' name='orgID'>
                            </select>
                        </div>
                    </div>
                    </div>
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
            <button class="btn btn-primary"  type="button" value="Submit" onclick="ajax_save('state_form', page_red);">Submit</button>
        </div>
    </form>

</div>


<?php } else { ?>

<div class="card">
    <div class="card-header  d-flex justify-content-between align-items-center">
        <h3 class="card-title">Record</h3>
        <a href="<?= base_url('admin/user/add')?>" class="btn btn-sm btn-primary"> <i class="fa fa-plus" aria-hidden="true"></i>Add New</a>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table id="example12" class="table table-bordered table-striped">
        </table>
    </div>
</div>

<?php } ?>

<script>
function _table() {

    var columns = [{
                "data": "sr_no",
                "title": "#",
            },
            {
                "data": "name",
                "title": "Name"
            },
            {
                "data": "email",
                "title": "Email"
            },
            {
                "data": "roleID",
                "title": "Role"
            },
            {
                "data": "org_name",
                "title": "org"
            },
            {
                "data": "isActive",
                "title": "Login Status"
            },
            {
                "data": "action",
                "title": "Action"
            }
    ];
    var _url = "<?= base_url(''.$redirect.'/get_ajax') ?>";
    // function Server_data_table_(table_id, long, base_url, columns, $data_, other_event, using_id, div_hight, key_up_down_event, _search_focus, space_key_event,order_by) 

    Server_data_table_('example12', '', '' + _url + '', columns,'','','','','','','','asc');
}
document.addEventListener('DOMContentLoaded', function() {
    // $('#response_message').modal('show');
    $('#state_form').on('submit', () => {
        return false;
    });

    _table();
    $('#state_form').keypress((e) => {

        // Enter key corresponds to number 13
        if (e.which === 13) {
            <?php if (!empty($edit_data['id'])) { ?>
                ajax_save('state_form', page_red);
            <?php } else { ?>
                ajax_save('state_form', page_red);
            <?php } ?>
            console.log('form submitted');
        }
    })
    get_roleID();
    get_orgID();
}, false);

function page_red() {
    window.setTimeout(function() {
        var url_ = "<?= base_url(''.$redirect.'') ?>";
        window.location.href = url_;
    }, 1000);
}

function get_roleID() {
var $u = {
    BaseUrl: "<?= base_url('admin/user/get_role') ?>",
    value: {
        "value": '<?= !empty($edit_data['roleID'])? $edit_data['roleID'] : "" ?>'

    },
    setId: 'roleID_div',
};
get_Component($u);
}
function get_orgID() {
var $u = {
    BaseUrl: "<?= base_url('admin/user/get_org') ?>",
    value: {
        "value": '<?= !empty($edit_data['orgID'])? $edit_data['orgID'] : "" ?>'
    },
    setId: 'orgID_div',
};
get_Component($u);
}
function status_update(token_key) {
    var url_ = "<?= base_url(''.$redirect.'/toggle') ?>";
    changeStatus(token_key, url_);
}
function delete_(token_key) {
    if (confirm("Are Your Sure want to delete this")) {
        var url_ = "<?= base_url(''.$redirect.'/Delete') ?>";
        delete_row(token_key, url_, again_draw);
    }
}
</script>