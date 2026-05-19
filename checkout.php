<?php
session_start();

include '../includes/db.php';

?>

<!DOCTYPE html>
<html>
<head>

    <title>Checkout</title>

    <style>

        body{
            font-family: Arial;
            background:#f4f4f4;
        }

        .container{
            width:70%;
            margin:auto;
            background:white;
            padding:30px;
            margin-top:50px;
            border-radius:10px;
        }

        h1{
            text-align:center;
        }

        form{
            display:flex;
            flex-direction:column;
        }

        input, textarea{
            padding:10px;
            margin-bottom:15px;
            font-size:16px;
        }

        button{
            background:green;
            color:white;
            border:none;
            padding:12px;
            font-size:18px;
            cursor:pointer;
        }

        button:hover{
            background:darkgreen;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Checkout</h1>

    <form action="" method="POST">

        <input
            type="text"
            name="fullname"
            placeholder="Full Name"
            required
        >

        <input
            type="email"
            name="email"
            placeholder="Email"
            required
        >

        <input
            type="text"
            name="address"
            placeholder="Address"
            required
        >

        <input
            type="text"
            name="city"
            placeholder="City"
            required
        >

        <input
            type="text"
            name="pincode"
            placeholder="Pincode"
            required
        >

        <textarea
            name="notes"
            placeholder="Order Notes"
        ></textarea>

        <button type="submit" name="place_order">
            Place Order
        </button>

    </form>

</div>

</body>
</html>