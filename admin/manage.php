<?php
include('../admin/db.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<style>
    .image {
        width: 10%;
    }

    .image img {
        width: 100%;
    }

    .header .dis ul li a {
        padding: .6rem;
        border-radius: .5rem;
        background-color: gray;
        color: #fff;
        margin-top: 1rem;
    }

    .center {
        display: flex;
        justify-content: center;
        flex-direction: column;
        align-items: center;
        height: 100%;
    }
</style>

<body>
    <header class="header" style="background-color:gray;">
        <a href="" class="logo" style="color:white">Admin Dashboard</a>
        <nav class="navbar">
            <ul>
                <li><a href="" style="color:white">Welcome Gest</a></li>

            </ul>
        </nav>
    </header>
    <header class="header" style="margin-top: 6rem;">

        <div class=" image">
            <img src="../images/brand/1.png" alt="">
        </div>
        <nav class="navbar dis">
            <ul>
                <li><a href="insert_products.php">Insert_Pro</a></li>
                <li><a href="">View_Pro</a></li>
                <li><a href="manage.php?insert_cat">Insert_Cat</a></li>
                <li><a href="">View_Cat</a></li>
                <li><a href="manage.php?insert_bra">Insert_Bra</a></li>
                <li><a href="">View_Bra</a></li>
                <li><a href="">All_Oder</a></li>
                <li><a href="">All_Pay</a></li>
                <li><a href="">User_list</a></li>
                <li><a href="">Logout</a></li>
            </ul>
        </nav>
    </header>
    <div class="center">
        <?php

        if (isset($_GET["insert_cat"])) {
            include("../admin/insert_cat.php");
        }
        if (isset($_GET["insert_bra"])) {
            include("../admin/insert_bra.php");
        }

        if (isset($_POST['cat'])) {
            $cat_name = $_POST['cat_name'];
            $check = "SELECT * FROM cat WHERE cat_name='$cat_name'";
            $check_result = mysqli_query($conn, $check);
            $check_num = mysqli_num_rows($check_result);
            if ($check_num > 0) {
                echo "<script> alert('Category allready exist')</script>";
            } else {
                $query = "INSERT INTO cat (cat_id,cat_name) VALUES ('','$cat_name')";
                $result = mysqli_query($conn, $query);

                if ($result) {
                    echo "<script> alert('Category Insert')</script>";
                }
            }
        }

        if (isset($_POST['bra'])) {
            $bra_name = $_POST['bra_name'];
            $check = "SELECT * FROM bra WHERE bra_name='$bra_name'";
            $check_result = mysqli_query($conn, $check);
            $check_num = mysqli_num_rows($check_result);
            if ($check_num > 0) {
                echo "<script> alert('Brand allready exist')</script>";
            } else {
                $query = "INSERT INTO bra (bra_id,bra_name) VALUES ('','$bra_name')";
                $result = mysqli_query($conn, $query);

                if ($result) {
                    echo "<script> alert('Brands Insert')</script>";
                }
            }
        }

        ?>
    </div>
</body>

</html>