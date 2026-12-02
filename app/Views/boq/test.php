<?= $this->extend('main') ?>
<?= $this->section('content') ?>
<input type="number" id="col_count" placeholder="Columns">
<button id="generate">Generate</button>


<table class="table table-bordered" id="dynamic-table">
    <thead>
        <tr id="table-head"></tr>
    </thead>
    <tbody></tbody>
</table>





<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {

    $('#generate').on('click', function () {
        let count = parseInt($('#col_count').val());
        let headRow = $('#table-head');
        let bodyRow = $('#table-row');

        headRow.html('');
        bodyRow.html('');

        for (let i = 0; i < count; i++) {
            headRow.append(`
                <th contenteditable="true" class="editable-header">
                    Column ${i + 1}
                </th>
            `);

        }
    });

    function getHeaders() {
        let headers = [];

        $('.editable-header').each(function () {
            headers.push($(this).text().trim());
        });

        return headers;
    }


});
</script>
<?= $this->endSection() ?>