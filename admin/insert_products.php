<?php
include("./db.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Products</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            flex-direction: column;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        h2 {
            margin-bottom: 1rem;
            font-size: 1.5rem;
            font-weight: 600;
        }

        form input,
        select {
            border-radius: .5rem;
            width: 100%;
            margin-bottom: 1rem;
            display: block;
            padding: .5rem 1.5rem;
            border: 2px solid gray;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <h2>Insert Products</h2>
    <form action="#" method="post" enctype="multipart/form-data">
        <input type="text" placeholder="Enter product name" name="pro_name">
        <input type="text" placeholder="Enter product keyword" name="pro_key">
        <input type="text" placeholder="Enter product Description " name="pro_des">
        <select name="pro_cat">
            <?php
            $query = "SELECT * FROM cat";
            $data = mysqli_query($conn, $query);

            while ($result = mysqli_fetch_assoc($data)) {
                $cat_name = $result["cat_name"];
                $cat_id = $result["cat_id"];
                echo "<option value='$cat_id'>$cat_name</option>";
            }
            ?>
        </select>
        <select name="pro_bra">
            <?php
            $query = "SELECT * FROM bra";
            $data = mysqli_query($conn, $query);

            while ($result = mysqli_fetch_assoc($data)) {
                $bra_name = $result["bra_name"];
                $bra_id = $result["bra_id"];
                echo "<option value='$bra_id'>$bra_name</option>";
            }
            ?>

        </select>
        <input type="file" name="pro_img1">
        <input type="file" name="pro_img2">
        <input type="file" name="pro_img3">
        <input type="text" name="pro_price" placeholder="Enter Price">
        <input type="submit" value="Insert_products" name="all_pro">
    </form>
</body>

</html>
<?php
if (isset($_POST['all_pro'])) {
    // error_reporting(0);
    // // Store data in Variable
    $pro_name = $_POST['pro_name'];
    $pro_key = $_POST['pro_key'];
    $pro_des = $_POST['pro_des'];
    $pro_cat = $_POST['pro_cat'];
    $pro_bra = $_POST['pro_bra'];
    $pro_price = $_POST['pro_price'];
    $pro_status = "true";

    // // store images
    $image1 = $_FILES['pro_img1']['name'];
    $image2 = $_FILES['pro_img2']['name'];
    $image3 = $_FILES['pro_img3']['name'];

    $temp1 = $_FILES['pro_img1']['tmp_name'];
    $temp2 = $_FILES['pro_img2']['tmp_name'];
    $temp3 = $_FILES['pro_img3']['tmp_name'];


    // // images stora in images folder
    move_uploaded_file($temp1, "./images/$image1");
    move_uploaded_file($temp2, "./images/$image2");
    move_uploaded_file($temp3, "./images/$image3");



    $query = "INSERT INTO `products`(pro_id, pro_name, pro_key, pro_des, cat_id, bra_id, img1, img2, img3, price, date, pro_status) VALUES ('','$pro_name','$pro_key','$pro_des','$pro_cat','$pro_bra','$image1','$image2','$image3','$pro_price',NOW(),'$pro_status')";
    $result = mysqli_query($conn, $query);

    // $query = "INSERT INTO `products`(`pro_id`, `pro_name`, `pro_key`, `pro_des`, `cat_id`, `bra_id`, `img1`, `img2`, `img3`, `price`, `date`, `pro_status`) VALUES ('','$pro_name','$pro_key','$pro_des','$pro_cat','$pro_bra','$image1','$image2','$image3','$pro_price',NOW(),'$pro_status')";
    // $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script> alert('Data Inserted ')</script>";
    }
}



?>