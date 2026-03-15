<?php 
    require_once('inc/header.php');
    require_once('products.php');
?>

<!-- Header-->
<header class="bg-dark py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="text-center text-white">
            <h1 class="display-4 fw-bolder">Shop in style</h1>
            <p class="lead fw-normal text-white-50 mb-0">With this shop hompeage template</p>
        </div>
    </div>
</header>
<!-- Section-->
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row">
            <div class="col-12">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Product</th>
                            <th scope="col">Price</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Total</th>
                            <th scope="col">Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                            <?php
                                $cart = $_SESSION['cart'] ?? [];
                                $grand_total = 0;
                                foreach($cart as $id => $qty)
                                {
                                    if(isset($products[$id]))
                                    {
                                        $name = $products[$id]['name'];
                                        $price = $products[$id]['price'];
                                        $total = $price * $qty;
                                        $grand_total += $total;
                                    }
                            ?>
                            <tr>
                               <th scope="row">1</th>
                                <td><?php echo $name ?></td>
                                <td><?php echo $price ?></td>
                                <td>
                                    <input type="number" value= <?php echo $qty ?> >
                                </td>
                                <td><?php echo $total ?> </td>
                                <td>
                                    <a href="delete_from_cart.php? id = $id" class="btn btn-danger">Delete</a>
                                </td>
                            </tr>
                            <?php }?>
                            <tr>
                            <td colspan="2">
                                Tatal Price
                            </td>
                            <td colspan="3">
                                <h3><?php echo $grand_total ?></h3>
                            </td>
                            <td>
                                <a href="checkout.php" class="btn btn-primary">Checkout</a>
                            </td>
                        </tr>

                    </table>
            </div>
        </div>
    </div>
</section>
<?php require_once('inc/footer.php'); ?>