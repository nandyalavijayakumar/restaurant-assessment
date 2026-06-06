<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Products</h2>

<div class="row">

<?php foreach($products as $id => $product): ?>

<div class="col-md-2">

    <div class="card p-3">

        <h5><?= $product['name'] ?></h5>

        <p>£<?= number_format($product['price'],2) ?></p>

        <a href="/cart/add/<?= $id ?>" class="btn btn-primary">
            Add
        </a>

    </div>

</div>

<?php endforeach; ?>

</div>

<hr>

<h2>Cart</h2>

<table class="table">

<tr>
    <th>Item</th>
    <th>Unit Price</th>
    <th>Qty</th>
    <th>Total</th>
    <th>Action</th>
</tr>

<?php

$grandTotal = 0;

foreach($cart as $id => $item):

$itemTotal = $item['price'] * $item['qty'];

$grandTotal += $itemTotal;

?>

<tr>

<td><?= $item['name'] ?></td>

<td>£<?= number_format($item['price'],2) ?></td>

<td>

<a href="/cart/decrease/<?= $id ?>" class="btn btn-sm btn-warning">-</a>

<?= $item['qty'] ?>

<a href="/cart/increase/<?= $id ?>" class="btn btn-sm btn-success">+</a>

</td>

<td>£<?= number_format($itemTotal,2) ?></td>

<td>
<a href="/cart/remove/<?= $id ?>" class="btn btn-danger">
Remove
</a>
</td>

</tr>

<?php endforeach; ?>

</table>

<?php

$tax = $grandTotal * (12.5 / 112.5);

?>

<div class="alert alert-info">

<h4>Total Incl Tax: £<?= number_format($grandTotal,2) ?></h4>

<h4>Tax Amount: £<?= number_format($tax,2) ?></h4>

</div>

</body>
</html>