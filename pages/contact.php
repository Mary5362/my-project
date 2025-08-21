<?php

include '../partials/header.php';

$name = $_POST['u'];
$email = $_POST['e'];

echo "your name is : ".$name. " and your email is : ".$email;

?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow mt- mb-3">
                <div class="card-header bg-primary"><h3>Contact Form</h3></div>
                <div class="card-body">
                    <form action="home.php" method="POST">
                <div class="form-group mb-2">
                    <label for="" class="fw-bold">username</label>
                    <input type="text" class="form-control" placeholder="enter username" name="u">
                </div>
                <div class="form-group mb-2">
                    <label for="" class="fw-bold">email</label>
                    <input type="email" class="form-control" placeholder="email" name="e">
                </div>
                <div class="form-group mb-2">
                    <label for="" class="fw-bold">Message</label>
                    <textarea name="" id="" class="form-control"></textarea>
                </div>
                <div class="form-group mb-2">
                    <button type="submit" class="btn btn-primary ">SUBMIT</button>
                    <button type="clear" class="btn btn-danger">CLEAR</button>                
                </div>
                </form>

                </div>
            </div>
        </div>
    </div>
</div>


<!-- footer -->
<?php 

include '../partials/footer.php';

?>

