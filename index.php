<?php
$user = "Gabriel"; 
$pagbati = "Hello, " . $user; 

$offer = [
    "item" => "Acer Laptop",
    "quantity" => 2,
    "normal_price" => 35000,
    "discounted_price" => 32000
];


$reg_price = $offer['quantity'] * $offer['normal_price'];
$offer_price = $offer['quantity'] * $offer['discounted_price'];
$saving = $reg_price - $offer_price;

require('header.php');
?>

    <body>
    <div class = "greet">
        <h1><?php echo $pagbati; ?></h1>
    </div>

    <div class = "lappic">
        <img src = "img/laptop.jpg">
    </div>

    <div class = "lower">
        <h3>We have an amazing offer for you!</h3>
        <p><strong>Acer Laptop:</strong> A very powerful laptop that will
        provide you all of your needs and exceed your expectations.</p>

        <p>Buy <?php echo $offer['quantity']; ?> of the <?php echo $offer['item']; ?> for an amazing deal!</p>
        <p>Regular Price: $<?php echo $reg_price; ?></p>
        <p>Discounted Price: $<?php echo $offer_price; ?></p>
        <p>You save: $<?php echo $saving; ?>!</p>
    </div>

    </body>

</html>

<?php include ('footer.php') ?>
