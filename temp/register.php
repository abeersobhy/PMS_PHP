<?php require_once('inc/header.php'); ?>
<!-- Header-->
<header class="bg-dark py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="text-center text-white">
            <h1 class="display-4 fw-bolder">Shop in style</h1>
            <h2 class="display-8 fw-bolder">Register</h2>
        </div>
    </div>
</header>
<!-- Section-->
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row">
            <div class="col-8 mx-auto">
                <form action="handle_register.php" method = "POST" class="form border my-2 p-3">
                    <div class="mb-3">
                        <div class="mb-3">
                            <label for="name">Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder = "Enter your name   ">
                        </div>
                        <div class="mb-3">
                            <label for="email">Email</label>
                            <input type="email" name="email" id="email" class="form-control" placeholder = "Enter your email   ">
                        </div>
                        <div class="mb-3">
                            <label for="password">Password</label>
                            <input type="password" name="password" id="password" class="form-control" placeholder = "Enter your password  ">                        </div>
                        <div class="mb-3">

                        <div class="mb-3">
                            <label for="confirm_password">Password</label>
                            <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder = "ReEnter your Password  ">                        </div>
                        <div class="mb-3">

                        <input type="submit" value="Register" id="" class="btn btn-success">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<?php require_once('inc/footer.php'); ?>
