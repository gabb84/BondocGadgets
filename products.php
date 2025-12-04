<?php
$user = "Gabriel"; 


$greet = "Hello!";
if (!empty($user)) {
    $greet = "Hello, " . $user . "!"; 
}

$product = "Acer Laptop Discounts";  
$cost = 10;  

$totals = []; 


for ($i = 1; $i <= 15; $i++) {
    $subtotal = $cost * $i;  
    $discount = ($cost / 100) * (4 * $i);  
    $totals[$i] = $subtotal - $discount;  
}

require('header.php');
?>

<div class = hello>
    <h1><?php echo $greet; ?> Welcome to our <?php echo $product; ?></h1>
</div>

<table class = "center" border="1">
    <thead>
        <tr>
            <th>Quantity</th>
            <th>Discounted Price</th>
        </tr>
    </thead>
    <tbody>
        <?php

        foreach ($totals as $quantity => $price):
        ?>
            <tr>
                <td>
                    <?php echo $quantity; ?> 
                    <?php echo ($quantity == 1) ? 'piece' : 'pieces'; ?> <
                </td>
                <td><?php echo number_format($price, 2); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>

<?php
require('footer.php');
?>
 