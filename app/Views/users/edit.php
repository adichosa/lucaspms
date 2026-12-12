<?= $this->extend('main') ?>

<?= $this->section('styles') ?>
<style>
  

</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>




<?php
// echo "<pre>";
//     var_dump(session()->get() );
//     echo "</pre>";
//     die();
?>

    <form action="" method="post" id="userForm">
        <div class="row g-3 mb-3">
            <!-- Left column -->
            <div class="col-12 col-md-6">
                <div class="p-3 border rounded h-100">
                    <div class="row mb-3">
                        <label for="name_suffix" class="col-sm-4 col-form-label">Name Suffix</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="name_suffix" name="name_suffix" 
                                value="<?=$user['name_suffix']?>"
                                placeholder="Enter suffix ex.: Jr, I, II, III,..">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="fullname" class="col-sm-4 col-form-label">Full Name</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="fullname" name="fullname" value="<?=$user['fullname']?>" placeholder="Enter fullname">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="title_prefix" class="col-sm-4 col-form-label">Title Prefix</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="title_prefix" name="title_prefix" 
                                value="<?=$user['title_prefix']?>"
                                placeholder="Enter suffix ex.: Dr., Engr,..">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="title_suffix" class="col-sm-4 col-form-label">Title Suffix</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="title_suffix" name="title_suffix" 
                                value="<?=$user['title_suffix']?>"
                                placeholder="Enter suffix ex.: CPA, RN, MBA,..">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="title_suffix" class="col-sm-4 col-form-label">Position</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="position" name="position" 
                          value="<?=$user['position']?>"
                          placeholder="">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="username" class="col-sm-4 col-form-label">Username</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="username" name="username" value="<?=$user['username']?>" placeholder="Enter username">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="email" class="col-sm-4 col-form-label">Email</label>
                        <div class="col-sm-8">
                          <input type="email" class="form-control" id="email" name="email" value="<?=$user['email']?>" placeholder="Enter email">
                        </div>
                    </div>
                    <?php if(session()->get('role_id')==1 || session()->get('role_id')==4){      ?>
                    <div class="row mb-3">
                        <label for="status" class="col-sm-4 col-form-label">Status</label>
                        <div class="col-sm-8">
                            <select id="status" name="status" class="form-select">
                                <option value="active" <?=('active'==$user['status'])?'selected':''?>>Active</option>
                                <option value="inactive" <?=('inactive'==$user['status'])?'selected':''?>>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <?php }?>
                </div>
            </div>

            <!-- Right column -->
            <div class="col-12 col-md-6">
                <div class="p-3 border rounded h-100 d-flex flex-column justify-content-between">

                    <?php if(session()->get('role_id')==1 || session()->get('role_id')==4){      ?>
                    <div class="row mb-3">
                        
                        <div class="col-sm-8">
                          <a href="<?= base_url('users/grant-form-edit/') ?>" class="btn btn-primary">Grant Edit Access to Forms</a>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="username" class="col-sm-4 col-form-label">Role</label>
                        <div class="col-sm-8">
                          <!-- <input type="text" class="form-control" id="username" name="username" placeholder="Enter username"> -->
                          <!-- <label for="role" class="form-label">Status</label> -->
                            <select id="role" name="role" class="form-select">

                                <?php foreach ($roles as $key => $value) {?>
                                    <option value="<?=$value['id']?>" <?=($value['id']==$user['role_id'])?'selected':''?>><?=$value['name']?></option>
                                <?php }?>

                            </select>
                        </div>
                    </div>

                    
                    <?php }?>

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
                    
                    <div class="row mb-3"><div class="col-sm-12"><p class="small text-muted">NOTE: Leave password field empty if no changes have been made.</p></div></div>
                </div>
            </div>
        </div>
    </form>
    
    <?php if(session()->get('role_id')==1 || session()->get('role_id')==4){      ?>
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
    <?php }?>


    <br />
    <button type="submit" class="btn btn-success btnSave">Save</button>
    <?php if(session()->get('role_id')==1 || session()->get('role_id')==4){      ?>
        <a href="<?= base_url('users') ?>" class="btn btn-secondary">Cancel</a>
    <?php }else{?>
        <a href="<?= base_url('') ?>" class="btn btn-secondary">Cancel</a>
    <?php }?>
    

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
            console.log("User",user);

            $.ajax({
                url: "<?= base_url('users/update/'.$user['id']); ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(user),
                success: function(res) {
                    console.log("res",res);

                    if (res.status === 'success') {
                        console.log("success");

                        <?php if (session()->get('role_id')==1 || session()->get('role_id')==4){  ?>
                            window.location.href = "<?= base_url('users/'); ?>";
                        <?php }else{ ?>
                            alert('The system will log you out in order for the changes to take effect.');
                            window.location.href = "<?= base_url('logout/'); ?>";
                        <?php }?>
                    } else {
                        alert('Save failed.');
                    }
                }
            });
        });
        
        
        <?php
        $access_rights = unserialize($user['access_rights']);
        $formLabels = [
            'BOQ' => 'BOQ — Bill of Quantities',
            'JO' => 'JO — Job Order',
            'PO' => 'PO — Purchase Order',
            'RIR' => 'RIR — Receiving and Inspection Report',
            'RS' => 'RS — Requisition Slip',
            'WRS' => 'WRS — Withdrawal Request Slip',
        ];
        ?>

        //Populate access right table with pages
        <?php foreach ($forms as $key => $form) {?>
            var formKey = <?= json_encode((string) $form['name'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
            var formLabel = <?= json_encode($formLabels[$form['name']] ?? $form['name'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
            var newRow = `<tr data-id="—" class="new-row">`;
                newRow += `<td contenteditable="false" class="form"></td>`;
                
                
                <?php
                if (!empty($access_rights)){
                    foreach ($access_rights as $key2 => $ac) {
                        if ($form['name']==$ac->form){
                            ?>
                                newRow += `<td>${createDropdown('<?=@$ac->access_right?>')}</td>`;
                            <?php
                        }else{
                            ?>
                            // newRow += `<td></td>`;
                            <?php
                        }
                    }
                }else{?>
                    newRow += `<td>${createDropdown('none')}</td>`;
                <?php }
                ?>
                
                newRow += `</tr>`;
            $('#accessrightTable tbody').prepend(newRow);
            $('#accessrightTable tbody tr').first().find('.form')
                .attr('data-form-key', formKey)
                .text(formLabel);
        <?php }?>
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


