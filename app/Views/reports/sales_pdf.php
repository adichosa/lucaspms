<!DOCTYPE html>
<html>
<head>
<style>

@page {
    margin: 120px 50px 80px 50px;
}

body {
    font-family: Arial, sans-serif;
}

header {
    position: fixed;
    top: -100px;
    left: 0px;
    right: 0px;
    height: 80px;
    text-align: center;
    border-bottom: 1px solid #000;
    line-height:1em;
}

footer {
    position: fixed;
    bottom: -60px;
    left: 0px;
    right: 0px;
    height: 40px;
    text-align: left;
    border-top: 1px solid #000;
    font-size: 10px;
}

.pagenum:before {
    content: counter(page);
}

</style>
    <link rel="icon" type="image/x-icon" href="<?= base_url('public/images/favicon.ico') ?>?v=2">
</head>

<body>

<header>
    <h2>Company Sales Report</h2>
    <p>March 2026</p>
</header>

<footer>
    Page <span class="pagenum"></span>
</footer>

<main>
    <table width="100%" border="1" cellspacing="0" cellpadding="5">
        <thead>
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>

        <?php for($i=1;$i<=100;$i++): ?>
        <tr>
            <td>Product <?= $i ?></td>
            <td><?= rand(1,10) ?></td>
            <td><?= toMoney(rand(100,500)) ?></td>
        </tr>
        <?php endfor ?>

        </tbody>
    </table>
</main>

</body>
</html>