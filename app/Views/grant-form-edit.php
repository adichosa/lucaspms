<?= $this->extend('main') ?>
<?= $this->section('styles') ?>
<style></style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <?php if(session()->get('role_id')==1 || session()->get('role_id')==4){      ?>
    <form action="" method="post" id="joEditableForm">

        <div class="row g-3 mb-3">
            <div class="col-12">
                <div class="p-3 border rounded h-100">

                    <div class="row align-items-end">

                        <div class="col-md-4">
                            <div class="p-2">
                                <label class="form-label d-block">Form</label>

                                <div class="d-flex flex-wrap gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="form" id="formJO" value="JO" required>
                                        <label class="form-check-label" for="formJO">JO</label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="form" id="formRS" value="RS">
                                        <label class="form-check-label" for="formRS">RS</label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="form" id="formPO" value="PO">
                                        <label class="form-check-label" for="formPO">PO</label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="form" id="formRIR" value="RIR">
                                        <label class="form-check-label" for="formRIR">RIR</label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="form" id="formWRS" value="WRS">
                                        <label class="form-check-label" for="formWRS">WRS</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="p-2">
                                <label for="project" class="form-label">Project</label>
                                
                                    <select class="form-select" name="project" id="project" style="width:100%"></select>
                                    
                               
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="p-2">
                                <label for="control_no" class="form-label d-block">Control No.</label>
                                <input type="text" class="form-control" id="control_no" name="control_no">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="p-2">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="editable" name="editable">
                                    <label class="form-check-label" for="editable">
                                        Allow Editing
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="p-2">
                                <button type="button" class="btn btn-success btn-md btnSave">
                                    Set
                                </button>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>

       
    </form>   
   <?php }else{ ?>
    <div class="alert alert-danger" role="alert">
        You do not have permission to access this page.
    </div>
    <?php } ?>

    
    

    

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>



    


    $(document).ready(function() {
      
        $('.btnSave').on('click', function() {
            console.log('Save button pressed!');

            // $('.btnSave').prop('disabled', true);
            
            

            var e = $('#joEditableForm').serializeArray();           

           

            console.log(e);
            // return;
            
            $.ajax({
                url: "<?= base_url('users/update-editable'); ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(e),
                success: function(res) {

                    console.log("res",res);
                    if (res.status === 'success') {
                        alert('Editable status updated successfully.');
                        console.log("success");
                        // window.location.href = "<?= base_url('jo/'); ?>";

                    } else {
                        alert('Save failed. '+ res.msg);
                    }
                }
            });
            // $('.btnSave').prop('disabled', false);
        });
        
    }); 

    $('#project').select2({
            placeholder: 'Search or select project',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("projects/get-projects")?>', // your backend endpoint
                dataType: 'json',
                // delay: 250,
                
                data: function (params) {
                    return {
                    search: params.term // search term from user input
                    };
                },
                processResults: function (data) {
                    return {
                    results: data.map(project => ({
                        id: project.id,
                        text: project.code
                    }))
                    };
                },
                cache: true
            }
        });

</script>
<?= $this->endSection() ?>


