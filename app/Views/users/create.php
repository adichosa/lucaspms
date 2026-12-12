<?= $this->extend('main') ?>

<?= $this->section('styles') ?>
<style>
  

</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>




<?php


if (GotAccess('Manage Users') == 'd-none'){
    header("location:".base_url('logout/'));
    die();
}
?>

    <form action="" method="post" id="userForm">
        <div class="row g-3 mb-3">
            <!-- Left column -->
            <div class="col-12 col-md-6">
                <div class="p-3 border rounded h-100">
                    <div class="row mb-3">
                        <label for="name_suffix" class="col-sm-4 col-form-label">Name Suffix</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="name_suffix" name="name_suffix" placeholder="Enter suffix ex.: Jr, I, II, III,..">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="fullname" class="col-sm-4 col-form-label">Full Name</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Enter fullname">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="username" class="col-sm-4 col-form-label">Username</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="username" name="username" placeholder="Enter username">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="title_prefix" class="col-sm-4 col-form-label">Title Prefix</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="title_prefix" name="title_prefix" placeholder="Enter suffix ex.: Dr., Engr,..">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="title_suffix" class="col-sm-4 col-form-label">Title Suffix</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="title_suffix" name="title_suffix" placeholder="Enter suffix ex.: CPA, RN, MBA,..">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="title_suffix" class="col-sm-4 col-form-label">Position</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="position" name="position" placeholder="">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="email" class="col-sm-4 col-form-label">Email</label>
                        <div class="col-sm-8">
                          <input type="email" class="form-control" id="email" name="email" placeholder="Enter email">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="status" class="col-sm-4 col-form-label">Status</label>
                        <div class="col-sm-8">
                            <select id="status" name="status" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right column -->
            <div class="col-12 col-md-6">
                <div class="p-3 border rounded h-100 d-flex flex-column justify-content-between">
                    <div class="row mb-3">
                        <label for="username" class="col-sm-4 col-form-label">Role</label>
                        <div class="col-sm-8">
                            <select id="role" name="role" class="form-select">
                                <?php foreach ($roles as $key => $value) {?>
                                    <option value="<?=$value['id']?>"><?=$value['name']?></option>
                                <?php }?>

                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="passwrd" class="col-sm-4 col-form-label">Password</label>
                        <div class="col-sm-8">
                          <input type="password" class="form-control" id="passwrd" name="passwrd" placeholder="">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="verify_pass" class="col-sm-4 col-form-label">Verify Password</label>
                        <div class="col-sm-8">
                          <input type="password" class="form-control" id="verify_pass" name="verify_pass" placeholder="">
                        </div>
                    </div>
                    <div class="row mb-3"><label for="" class="col-sm-4 col-form-label">&nbsp;</label><div class="col-sm-4">&nbsp;</div></div>
                    <div class="row mb-3"><label for="" class="col-sm-4 col-form-label">&nbsp;</label><div class="col-sm-4">&nbsp;</div></div>
                    <div class="row mb-3"><label for="" class="col-sm-4 col-form-label">&nbsp;</label><div class="col-sm-4">&nbsp;</div></div>
                    <div class="row mb-3"><label for="" class="col-sm-4 col-form-label">&nbsp;</label><div class="col-sm-4">&nbsp;</div></div>

                </div>
            </div>
        </div>
    </form>

    <div class="row g-3 mb-3">
        <!-- Left column -->
        <div class="col-12 col-md-12">
            <div class="p-3 border rounded h-100">
                <h5 class="mb-3">Access Rights</h5>
                <p class="small text-muted">Below you can grant user role's access rights to all pages.</p>
                                   
                    <?=view('users/create-priv',[])?>
                
                
            </div>
        </div>
    </div>


    <br />
    <button type="submit" class="btn btn-success btnSave <?=GotAccess('Manage Users',0,0,1)?>">Save</button>
    <a href="<?= base_url('users') ?>" class="btn btn-secondary">Cancel</a>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
    $(function(){
    });

    $(document).ready(function() {     
        $('#role').on('change', function() {
            console.log("Role has changed to "+ $(this).val());

            
            if ($(this).val() == 1 || ($(this).val() == 2)){
                $('.access-right-select').val(  'read/write' ).trigger("change");
            }else if ($(this).val() == 3){
                $('.access-right-select').val(  'read' ).trigger("change");
            }else{
                $('.access-right-select').val(  'none' ).trigger("change");
            }
            
            
            
        });

        $('.btnSave').on('click', function() {
            console.log('Save button pressed!');

            //save access rights
            let rows = [];
            $('#accessrightTable tbody tr').each(function() {
                const row = $(this);
                rows.push({                    
                    form: row.find('.form').attr('data-form-key') || row.find('.form').text().trim(),
                    access_right: row.find('.access-right-select').val(),
                   
                });
            });

            var user = $('#userForm').serializeArray();

            user.push({ name: "access_rights", value: rows});

            console.log(user);

            $.ajax({
                url: "<?= base_url('users/store'); ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(user),
                success: function(res) {
                    console.log("res",res);

                    if (res.status === 'success') {
                        console.log("success");
                        window.location.href = "<?= base_url('users/'); ?>";
                    } else {
                        alert('Save failed. '+ res.msg);
                    }
                }
            });
        });
                
        

        //Populate access right table with pages
        <?php
        $formLabels = [
            'BOQ' => 'BOQ — Bill of Quantities',
            'JO' => 'JO — Job Order',
            'PO' => 'PO — Purchase Order',
            'RIR' => 'RIR — Receiving and Inspection Report',
            'RS' => 'RS — Requisition Slip',
            'WRS' => 'WRS — Withdrawal Request Slip',
        ];
        ?>
        <?php foreach ($forms as $key => $form) {?>
            var formKey = <?= json_encode((string) $form['name'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
            var formLabel = <?= json_encode($formLabels[$form['name']] ?? $form['name'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
            var newRow = `
            <tr data-id="—" class="new-row">
                <td contenteditable="false" class="form"></td>
                <td>${createDropdown()}</td>
                
            </tr>`;
            $('#accessrightTable tbody').prepend(newRow);
            $('#accessrightTable tbody tr').first().find('.form')
                .attr('data-form-key', formKey)
                .text(formLabel);
        <?php }?>

        
        $("#role").val('3').trigger('change'); //set default to viewer
    });

    function createDropdown(selectedValue = '') {
        let html = `<select class="form-select form-select-sm access-right-select">`;
        
        html += `<option value="none" ${'none' === selectedValue ? 'selected' : ''}>None</option>`;
        html += `<option value="read" ${'read' === selectedValue ? 'selected' : ''}>Read</option>`;
        html += `<option value="read/write" ${'read/write' === selectedValue ? 'selected' : ''}>Read/Write</option>`;
        

        html += `</select>`;
        return html;
    }  
</script>
<?= $this->endSection() ?>


