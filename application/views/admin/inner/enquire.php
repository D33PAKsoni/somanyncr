
<div class="card">
<div class="card-header  d-flex justify-content-between align-items-center">
        <h3 class="card-title">Record</h3>
    </div>
    <br><br>
    <a href="<?= base_url('ExportController/memberExportCSV')?>">
                            <button type="button" class="btn  btn-primary" style="float: right; color: #ffffff; background-color: #2f68f7; border-color: #2f68f7; margin-right: 20px;">Export Excel File <i class="icon-download"></i></button>
                        </a>
    <!-- /.card-header -->
    <div class="card-body">
    <div class="table-responsive">
        <table id="example12" class="table table-bordered table-striped">
        </table>
        </div>
    </div>
</div>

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
            "data": "class",
            "title": "Passout"
        },
        
        {
            "data": "email",
            "title": "Email"
        },

        {
            "data": "phone",
            "title": "Phone"
        },
       
        {
            "data": "school",
            "title": "Course"
        },
       
        {
            "data": "message",
            "title": "Message"
        },
        {
            "data": "add_date",
            "title": "Date"
        },
        {
                "data": "action",
                "title": "Action"
            }   

    ];
    var _url = "<?= base_url(''.$redirect.'/get_ajax') ?>";

    Server_data_table_('example12', '', '' + _url + '', columns);
}
document.addEventListener('DOMContentLoaded', function() {

    _table();
}, false);

function delete_(token_key) {
        if (confirm("Are Your Sure want to delete this")) {
            var url_ = "<?= base_url('' . $redirect . '/Delete') ?>";
            delete_row(token_key, url_, again_draw);
        }
    }
</script>