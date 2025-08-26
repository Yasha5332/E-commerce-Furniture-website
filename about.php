<!-- clone push -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <?php include('css.php'); ?>

</head>

<body>
    <?php
    // session_start();

    // if (!isset($_SESSION['username'])) {
    //     header('Location: login.php');
    //     exit();
    // }
    ?>

    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>

    <?php include('navbar.php'); ?>

    <!-- heading section start -->

    <section class="heading">
        <h3>our shop</h3>
        <p><a href="index.php">home</a> / <span>about</span></p>
    </section>

    <!-- heading section end -->



    <!-- about section start -->

    <section class="about">
 
        <div class="image">
            <img src="image/about-img.jpg" alt="">
        </div>

        <div class="content">
            <span>welcome to our shop</span>
            <h3>We transform your home into something truly astonishing.</h3>
            <p>At our core, we believe your home should be a reflection of your style, comfort, and creativity. That's why we're dedicated to making your home more astonishing blending elegance, functionality, and personal charm into every space. From <br> eye-catching furniture to thoughtful design touches, we help transform your house into a place that truly feels like home. With a focus on quality and detail, we create environments that not only look stunning but feel uniquely yours.</p>
                    </div>
 
    </section>

    <!-- about section end -->


    <!-- services section start -->

    <section class="services">

        <h1 class="title"> <span>our services</span> <a href="./service_create.php">Add New Service >></a></h1>

        <div class="box-container">
<?php
            require_once 'connection.php'; // This should set $connection

            $query  = "SELECT * FROM service";
            $result = mysqli_query($connection, $query);

            while ($service = mysqli_fetch_assoc($result)) {
            ?>
            <div class="box">
                <img src="<?php echo $service["image"];?>" alt="">
                <h3><?php echo $service["name"];?></h3>
                <p><?php echo $service["description"];?></p>
            </div>
<?php
    }
?>

        </div>

    </section>

    <!-- services section end -->






    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>