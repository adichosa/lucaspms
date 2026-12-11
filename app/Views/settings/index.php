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
                                    <div class="container-fluid pt-4">
                                        <?php if (session()->getFlashdata('success')): ?>
                                            <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
                                        <?php endif; ?>
                                        <?php if (session()->getFlashdata('error')): ?>
                                            <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
                                        <?php endif; ?>
                                        <?php foreach ((array) (session()->getFlashdata('errors') ?? []) as $error): ?>
                                            <div class="alert alert-danger"><?= esc($error) ?></div>
                                        <?php endforeach; ?>

                                        <?php if (!empty($canEditTenant)): ?>
                                            <form action="<?= base_url('settings/save-tenant') ?>" method="post" enctype="multipart/form-data">
                                                <?= csrf_field() ?>
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label for="company_name" class="form-label">Workspace name</label>
                                                        <input id="company_name" name="company_name" class="form-control" maxlength="150" required value="<?= esc(old('company_name', $tenant['company_name'] ?? '')) ?>">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="tenant_email" class="form-label">Email</label>
                                                        <input id="tenant_email" type="email" name="email" class="form-control" maxlength="100" value="<?= esc(old('email', $tenant['email'] ?? '')) ?>">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="contact_number" class="form-label">Contact number</label>
                                                        <input id="contact_number" name="contact_number" class="form-control" maxlength="30" value="<?= esc(old('contact_number', $tenant['contact_number'] ?? '')) ?>">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="address" class="form-label">Address</label>
                                                        <textarea id="address" name="address" class="form-control" rows="2" maxlength="500"><?= esc(old('address', $tenant['address'] ?? '')) ?></textarea>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="tenant_logo" class="form-label">Workspace logo</label>
                                                        <input id="tenant_logo" type="file" name="logo" class="form-control" accept="image/jpeg,image/png,image/webp">
                                                        <div class="form-text">JPEG, PNG, or WebP; up to 1 MB. Leave blank to keep the current logo.</div>
                                                        <?php if (!empty($tenant['logo_path'])): ?>
                                                            <img class="mt-2 border rounded p-1" src="<?= esc(base_url('tenant-branding/logo?v=' . rawurlencode($tenant['logo_path']))) ?>" alt="Current workspace logo" style="max-width:160px;max-height:90px;object-fit:contain">
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="tenant_letterhead" class="form-label">Report letterhead</label>
                                                        <input id="tenant_letterhead" type="file" name="letterhead" class="form-control" accept="image/jpeg,image/png,image/webp">
                                                        <div class="form-text">JPEG, PNG, or WebP; up to 3 MB. Recommended dimensions: 800×120 to 2400×600 px.</div>
                                                        <?php if (!empty($tenant['letterhead_path'])): ?>
                                                            <img class="mt-2 border rounded p-1" src="<?= esc(base_url('tenant-branding/letterhead?v=' . rawurlencode($tenant['letterhead_path']))) ?>" alt="Current report letterhead" style="max-width:100%;max-height:100px;object-fit:contain">
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-12">
                                                        <button type="submit" class="btn btn-primary">Save workspace information</button>
                                                    </div>
                                                </div>
                                            </form>
                                        <?php else: ?>
                                            <p class="text-muted">Only the tenant administrator can change workspace information.</p>
                                            <dl class="row">
                                                <dt class="col-sm-3">Workspace</dt><dd class="col-sm-9"><?= esc($tenant['company_name'] ?? '') ?></dd>
                                                <dt class="col-sm-3">Email</dt><dd class="col-sm-9"><?= esc($tenant['email'] ?? '') ?></dd>
                                                <dt class="col-sm-3">Contact number</dt><dd class="col-sm-9"><?= esc($tenant['contact_number'] ?? '') ?></dd>
                                                <dt class="col-sm-3">Address</dt><dd class="col-sm-9"><?= esc($tenant['address'] ?? '') ?></dd>
                                            </dl>
                                        <?php endif; ?>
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


