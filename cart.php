<?php
session_start();

include '../includes/db.php';

/* Temporary user id */
$user_id = 1;

/* Add product to cart */
if (isset($_POST['add_to_cart'])) {

    $product_id = $_POST['product_id'];

    // Check product already exists
    $stmt = $conn->prepare("
        SELECT * FROM cart
        WHERE user_id = ? AND product_id = ?
    ");

    $stmt->execute([$user_id, $product_id]);

    $cart_item = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($cart_item) {

        // Update quantity
        $new_quantity = $cart_item['quantity'] + 1;

        $stmt = $conn->prepare("
            UPDATE cart
            SET quantity = ?
            WHERE user_id = ? AND product_id = ?
        ");

        $stmt->execute([
            $new_quantity,
            $user_id,
            $product_id
        ]);

    } else {

        // Insert product
        $stmt = $conn->prepare("
            INSERT INTO cart
            (user_id, product_id, quantity)
            VALUES (?, ?, ?)
        ");

        $stmt->execute([
            $user_id,
            $product_id,
            1
        ]);
    }
}

/* Remove product */
if (isset($_POST['remove_from_cart'])) {

    $product_id = $_POST['product_id'];

    $stmt = $conn->prepare("
        DELETE FROM cart
        WHERE user_id = ? AND product_id = ?
    ");

    $stmt->execute([
        $user_id,
        $product_id
    ]);
}

/* Update quantity */
if (isset($_POST['update_quantity'])) {

    $product_id = $_POST['product_id'];

    $quantity = $_POST['quantity'];

    $stmt = $conn->prepare("
        UPDATE cart
        SET quantity = ?
        WHERE user_id = ? AND product_id = ?
    ");

    $stmt->execute([
        $quantity,
        $user_id,
        $product_id
    ]);
}

/* Fetch cart products */
$stmt = $conn->prepare("
    SELECT
        cart.product_id,
        cart.quantity,
        products.name,
        products.price,
        products.image
    FROM cart
    JOIN products
    ON cart.product_id = products.id
    WHERE cart.user_id = ?
");

$stmt->execute([$user_id]);

$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>

<title>Cart</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
}

.container{
    width:80%;
    margin:auto;
    background:white;
    padding:20px;
    margin-top:40px;
}

.cart-item{
    display:flex;
    align-items:center;
    justify-content:space-between;
    border-bottom:1px solid #ddd;
    padding:20px 0;
}

.cart-item img{
    width:100px;
    height:100px;
    object-fit:cover;
}

.item-details{
    flex:1;
    margin-left:20px;
}

.item-actions{
    display:flex;
    gap:10px;
}

button{
    padding:8px 12px;
    border:none;
    background:#007bff;
    color:white;
    cursor:pointer;
}

.total{
    text-align:center;
    font-size:28px;
    font-weight:bold;
    margin-top:20px;
}

.actions{
    display:flex;
    justify-content:space-between;
    margin-top:30px;
}

.actions a{
    background:green;
    color:white;
    padding:10px 20px;
    text-decoration:none;
}

.quantity{
    width:60px;
    padding:5px;
}

</style>

</head>

<body>

<div class="container">

<h1 align="center">Your Cart</h1>

<?php

if (count($cart_items) > 0) {

    foreach ($cart_items as $item) {

        $subtotal =
        $item['price'] * $item['quantity'];

        $total += $subtotal;
?>

<div class="cart-item">

    <img
        src="../images/<?php echo $item['image']; ?>"
    >

    <div class="item-details">

        <h3>
            <?php echo $item['name']; ?>
        </h3>

        <p>
            $<?php echo $item['price']; ?>
            x
            <?php echo $item['quantity']; ?>
        </p>

    </div>

    <div class="item-actions">

        <form method="POST">

            <input
                type="hidden"
                name="product_id"
                value="<?php echo $item['product_id']; ?>"
            >

            <input
                type="number"
                name="quantity"
                value="<?php echo $item['quantity']; ?>"
                class="quantity"
                min="1"
            >

            <button
                type="submit"
                name="update_quantity"
            >
                Update
            </button>

        </form>

        <form method="POST">

            <input
                type="hidden"
                name="product_id"
                value="<?php echo $item['product_id']; ?>"
            >

            <button
                type="submit"
                name="remove_from_cart"
            >
                Remove
            </button>

        </form>

    </div>

</div>

<?php
    }
?>

<div class="total">

    Total:
    $<?php echo number_format($total, 2); ?>

</div>

<?php
} else {

    echo "<h3 align='center'>Cart is Empty</h3>";
}
?>

<div class="actions">

    <a href="../index.php">
        Back to Shop
    </a>

    <a href="checkout.php">
    Proceed to Checkout
</a>

</div>

</div>

</body>
</html>s