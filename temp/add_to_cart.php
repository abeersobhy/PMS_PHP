<?php
    session_start();
    if($_SERVER['REQUEST_METHOD'] == 'GET')
    {
        $product_id = $_GET['id'];
    }
    if(!isset($_SESSION['cart']))
    {
        $_SESSION['cart'] = [];
    }
    if(!isset($_SESSION['cart'][$product_id]))
    {
        $_SESSION['cart'][$product_id] = 1;
    }
    else
    {
        $_SESSION['cart'][$product_id]++;
    }
    header("Location:index.php");
    exit;
?>