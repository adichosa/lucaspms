<?= $this->extend('main') ?>
<?= $this->section('styles') ?>
<style>
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    
        
        <div class="row g-3 mb-3" >           
            <div class="col-12 col-md-12">
                <div class="p-3   h-100" >
                    
                    <div class="row">
                        <div class="col-md-12">
                            



                            <ul class="nav nav-tabs">
                                <li class="nav-item">
                                    <button type="button"
                                            class="nav-link active"
                                            data-bs-toggle="tab"
                                            data-bs-target="#general">
                                        General
                                    </button>
                                </li>

                                <li class="nav-item">
                                    <button type="button"
                                            class="nav-link"
                                            data-bs-toggle="tab"
                                            data-bs-target="#forms">
                                        Forms
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="general">
                                    <div class="tab-pane fade show active" id="general">
                                        <div class="container-fluid pt-5">
                                            <div class="row">

                                                <div class="col-12 col-md-12">
                                                    <!-- <div class="form-group">
                                                        <label>Form Name</label>
                                                        <input type="text" class="form-control" value="JO" readonly>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="forms">
                                    <div class="container-fluid pt-3">
                                        <div id="" class="form-text pb-2">
                                            Set the current ISO form details below.
                                        </div>

                                        <form action="" method="post" id="formsForm">
                                            <?php if(session()->getFlashdata('success')): ?>

                                            <div class="alert alert-success alert-dismissible fade show">
                                                <?= session()->getFlashdata('success') ?>
                                                <button type="button" class="close" data-dismiss="alert">
                                                    <span>&times;</span>
                                                </button>
                                            </div>

                                            <?php endif; ?>

                                            <div class="row">
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        <label>Form Name</label>
                                                        <input type="text" class="form-control" name="form[]" value="JO" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        <label>Revision No.</label>
                                                        <input type="text" name="rev_no[]" class="form-control" value="<?=@$forms['jo']['rev_no']?>">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        <label>Document No.</label>
                                                        <input type="text" name="doc_no[]" class="form-control" value="<?=@$forms['jo']['doc_no']?>">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        <label>Effectivity Date</label>
                                                        <input type="date" name="eff_date[]" class="form-control" value="<?=@$forms['jo']['eff_date']?>">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="text" class="form-control" name="form[]" value="RS" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="text" name="rev_no[]" class="form-control" value="<?=@$forms['rs']['rev_no']?>">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="text" name="doc_no[]" class="form-control" value="<?=@$forms['rs']['doc_no']?>">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="date" name="eff_date[]" class="form-control" value="<?=@$forms['rs']['eff_date']?>">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="text" class="form-control" name="form[]" value="PO" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="text" name="rev_no[]" class="form-control" value="<?=@$forms['po']['rev_no']?>">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="text" name="doc_no[]" class="form-control" value="<?=@$forms['po']['doc_no']?>">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="date" name="eff_date[]" class="form-control" value="<?=@$forms['po']['eff_date']?>">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="text" class="form-control" name="form[]" value="RIR" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="text" name="rev_no[]" class="form-control" value="<?=@$forms['rir']['rev_no']?>">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="text" name="doc_no[]" class="form-control" value="<?=@$forms['rir']['doc_no']?>">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="date" name="eff_date[]" class="form-control" value="<?=@$forms['rir']['eff_date']?>">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="text" class="form-control" name="form[]" value="WRS" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="text" name="rev_no[]" class="form-control" value="<?=@$forms['wrs']['rev_no']?>">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="text" name="doc_no[]" class="form-control" value="<?=@$forms['wrs']['doc_no']?>">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="date" name="eff_date[]" class="form-control" value="<?=@$forms['wrs']['eff_date']?>">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="text" class="form-control" name="form[]" value="Stock Cards" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="text" name="rev_no[]" class="form-control" value="<?=@$forms['stock-cards']['rev_no']?>">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="text" name="doc_no[]" class="form-control" value="<?=@$forms['stock-cards']['doc_no']?>">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="date" name="eff_date[]" class="form-control" value="<?=@$forms['stock-cards']['eff_date']?>">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-12 col-md-3">
                                                    <div class="form-group">
                                                        <button type="submit" class="btn btn-success btnSave ">Save</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>

                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>   
                </div>
            </div>
        </div>

       
   

   
    
<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>


$(document).ready(function() {
    $('#formsForm').on('submit', function(e) {

        e.preventDefault();
        console.log('Saving forms settings....');
        let data = $(this).serialize();
       
        console.log('Data', data);
      

        $.ajax({
            url: '<?=base_url("/settings/saveforms")?>',
            type: 'POST',
            data: data,
            dataType: 'json',

            beforeSend: function() {
                $('button[type=submit]').prop('disabled', true);
            },

            success: function(response) {
                if(response.status){

                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message
                    });

                }else{

                    $('.text-danger').remove();

                    if (!response.status) {

                        $.each(response.errors, function(key, value){
                            let parts = key.split('.');
                            let field = parts[0];
                            let index = parts[1];

                            $('input[name="'+field+'[]"]').eq(index)
                                .after('<small class="text-danger">'+value+'</small>');
                        });
                    }

                }
            },

            error: function(xhr) {
                $('button[type=submit]').prop('disabled', false);
                // alert('Something went wrong.');

                Swal.fire({
                        icon: 'error',
                        title: 'Oppss...',
                        text: response.message
                    });
            }

            
        });
        $('button[type=submit]').prop('disabled', false);
    });
});

</script>
<?= $this->endSection() ?>


