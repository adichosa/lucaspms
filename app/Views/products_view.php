<!DOCTYPE html>
<html>
<head>
  <title>Editable Table with Category Lookup (Select2) - CodeIgniter 4</title>
  <link rel="stylesheet" href="<?=base_url('public/css/bootstrap@5.3.2/bootstrap.min.css')?>">
  <link href="<?=base_url('public/css/select2.min.css')?>" rel="stylesheet" />
  <script src="<?=base_url('public/js/jquery/jquery-3.7.1.min.js')?>"></script>
  <script src="<?=base_url('public/js/select2.min.js')?>"></script>

  <style>
    .select2-container--bootstrap5 .select2-selection {
      min-height: 32px;
      border: 1px solid #ced4da;
    }
    .select2-selection__arrow {
      top: 3px !important;
    }
  </style>
</head>
<body class="p-4">

<div class="container">
  

  <div class="mb-3 d-flex justify-content-end gap-2">
    <button id="addRowBtn" class="btn btn-primary btn-sm">Add Row</button>
    <button id="saveAllBtn" class="btn btn-success btn-sm">Save All</button>
    <button id="deleteSelectedBtn" class="btn btn-danger btn-sm">Delete Selected</button>
  </div>

  <table class="table table-bordered align-middle" id="productTable">
    <thead class="">
      <tr>
        <th><input type="checkbox" id="selectAll"></th>
        <th>ID</th>
        <th>Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Quantity</th>
      </tr>
    </thead>
    <tbody></tbody>
    <tfoot class="table-secondary">
    <tr>
      <th colspan="4" class="text-end">Total:</th>
      <th id="totalPrice" colspan="2">0.00</th>
    </tr>
  </tfoot>
  </table>
</div>

<script>
$(document).ready(function() {
  const productNames = <?= json_encode($names) ?>;

  function createDropdown(selectedValue = '') {
    let html = `<select class="form-select form-select-sm name-select">`;
    productNames.forEach(name => {
      html += `<option value="${name}" ${name === selectedValue ? 'selected' : ''}>${name}</option>`;
    });
    html += `</select>`;
    return html;
  }

  function createCategoryDropdown(selectedId = null) {
    return `<select class="form-select form-select-sm category-select" data-selected="${selectedId ?? ''}"></select>`;
  }

  // Load data
  function loadData() {
    $.getJSON("<?= base_url('products/fetch'); ?>", function(data) {
      let html = '';
      data.forEach(row => {
        // html += `
        //   <tr data-id="${row.id}">
        //     <td><input type="checkbox" class="row-check"></td>
        //     <td>${row.id}</td>
        //     <td>${createDropdown(row.name)}</td>
        //     <td>${createCategoryDropdown(row.category_id)}</td>
        //     <td contenteditable="true" class="price">${row.price}</td>
        //     <td contenteditable="true" class="quantity">${row.quantity}</td>
        //   </tr>`;

          html += `
          <tr data-id="${row.id}">
            <td><input type="checkbox" class="row-check"></td>
            <td>${row.id}</td>
            
            <td contenteditable="true" class="price">${row.name}</td>
            <td>${createCategoryDropdown(row.category_id)}</td>
            <td contenteditable="true" class="price">${row.price}</td>
            <td contenteditable="true" class="quantity">${row.quantity}</td>
          </tr>`;
      });
      $('#productTable tbody').html(html);
      initSelect2();
      updateTotal();
    });
  }

  loadData();

  // Initialize Select2 for all category dropdowns
  function initSelect2() {
    $('.category-select').each(function() {
      const $select = $(this);
      const selected = $select.data('selected');

      // $select.select2({
      //   theme: 'bootstrap5',
      //   ajax: {
      //     url: "<?= base_url('products/categories'); ?>",
      //     dataType: 'json',
          
      //     processResults: data => data,
          
          
      //   }
      // }); 


      $select.select2({
            placeholder: 'Search or select product',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("products/categories")?>', // your backend endpoint
                dataType: 'json',
                // delay: 250,
                
                data: function (params) {
                    return {
                    search: params.term // search term from user input
                    };
                },
                processResults: function (data) {
                    return {
                    results: data.map(item => ({
                        id: item.id,
                        text: item.name
                    }))
                    };
                },
                cache: true
            }
        });

      if (selected) {
        $.getJSON("<?= base_url('products/categories'); ?>", function(data) {
          const found = data.results.find(c => c.id == selected);
          if (found) {
            const option = new Option(found.text, found.id, true, true);
            // $select.append(option).trigger('change');
             $select.append(option);
          }
        });
      }
    });
  }



  // Select/Deselect all
  $('#selectAll').on('change', function() {
    $('.row-check').prop('checked', this.checked);
  });

  // Add new row
  $('#addRowBtn').click(function() {
    const newRow = `
      <tr data-id="—" class="new-row">
        <td><input type="checkbox" class="row-check"></td>
        <td>—</td>
        <td>${createDropdown()}</td>
        <td>${createCategoryDropdown()}</td>
        <td contenteditable="true" class="price"></td>
        <td contenteditable="true" class="quantity"></td>
      </tr>`;
    $('#productTable tbody').prepend(newRow);
    initSelect2();
    updateTotal();
  });

  // Save all rows
  $('#saveAllBtn').click(function() {
    let rows = [];
    $('#productTable tbody tr').each(function() {
      const row = $(this);
      rows.push({
        id: row.data('id'),
        name: row.find('.name-select').val(),
        category_id: row.find('.category-select').val(),
        price: row.find('.price').text().trim(),
        quantity: row.find('.quantity').text().trim()
      });
    });

    $.ajax({
      url: "<?= base_url('products/saveAll'); ?>",
      method: "POST",
      contentType: "application/json",
      data: JSON.stringify(rows),
      success: function(res) {
        if (res.status === 'success') {
          alert('All changes saved successfully!');
          loadData();
        } else {
          alert('Save failed.');
        }
      }
    });
  });

  // Delete selected rows
  $('#deleteSelectedBtn').click(function() {
    let selectedIds = [];

    $('#productTable tbody tr').each(function() {
      if ($(this).find('.row-check').is(':checked')) {
        let id = $(this).data('id');
        if (id !== '—') selectedIds.push(id);
        else $(this).remove();
      }
    });

    if (selectedIds.length === 0) {
      alert('Please select rows to delete.');
      return;
    }

    if (!confirm('Delete selected rows?')) return;

    $.ajax({
      url: "<?= base_url('products/deleteSelected'); ?>",
      method: "POST",
      contentType: "application/json",
      data: JSON.stringify(selectedIds),
      success: function(res) {
        if (res.status === 'success') {
          alert('Selected rows deleted successfully!');
          loadData();
          updateTotal();
        } else {
          alert('Delete failed.');
        }
      }
    });
  });
});

$(document).on('input', '.price, .quantity', function() {
    updateTotal();
  });

function updateTotal() {
    let total = 0;
    $('#productTable tbody tr').each(function() {
      const price = parseFloat($(this).find('.price').text()) || 0;
      const quantity = parseFloat($(this).find('.quantity').text()) || 0;
      total += price * quantity;
    });
    $('#totalPrice').text(total.toFixed(2));
  }
</script>

</body>
</html>
