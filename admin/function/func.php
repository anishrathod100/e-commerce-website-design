<?php
include('./admin/db.php');
//===============  product index.php========>
function items()
{
    global $conn;

    if (!isset($_GET['c_id'])) {
        if (!isset($_GET['b_id'])) {

            $query = "SELECT * FROM `products` ORDER BY rand() LIMIT 0,9";
            $result = mysqli_query($conn, $query);
            while ($data = mysqli_fetch_assoc($result)) {
                $pro_name =  $data['pro_name'];
                $pro_id =  $data['pro_id'];
                $price =  $data['price'];
                $pro_des =  $data['pro_des'];
                $img1 =  $data['img1'];
                echo " 
                    <div class='card'>
                        <img src='./admin/images/$img1' alt='$pro_name'>
                        <h1>$pro_name</h1>
                        <p>$pro_des</p>
                        <h3>price $price</h3>
                        <a href='#'> <button>Add to Cart</button></a>
                        <a href='product_details.php?p_id=$pro_id'> <button>View More</button></a>
                    </div>";
            }
        }
    }
}
// ===============Get all products===============>

function all_items()
{
    global $conn;

    if (!isset($_GET['c_id'])) {
        if (!isset($_GET['b_id'])) {

            $query = "SELECT * FROM `products` ORDER BY rand() ";
            $result = mysqli_query($conn, $query);
            while ($data = mysqli_fetch_assoc($result)) {
                $pro_name =  $data['pro_name'];
                $price =  $data['price'];
                $pro_des =  $data['pro_des'];
                $img1 =  $data['img1'];
                $pro_id =  $data['pro_id'];

                echo " 
                    <div class='card'>
                        <img src='./admin/images/$img1' alt='$pro_name'>
                        <h1>$pro_name</h1>
                        <p>$pro_des</p>
                        <h3>price $price</h3>
                        <a href=''> <button>Add to Cart</button></a>
                         <a href='product_details.php?p_id=$pro_id'> <button>View More</button></a>

                    </div>";
            }
        }
    }
}
// ============= Check for category ================>
function cat_items()
{
    global $conn;
    if (isset($_GET['c_id'])) {
        $c_id = $_GET['c_id'];
        $query = "SELECT * FROM `products` WHERE cat_id=$c_id";
        $result = mysqli_query($conn, $query);
        $notfound = mysqli_num_rows($result);
        if ($notfound == 0) {
            echo "<h2>This Category Item Not availble </h2>";
        }
        while ($data = mysqli_fetch_assoc($result)) {
            $pro_name =  $data['pro_name'];
            $price =  $data['price'];
            $pro_des =  $data['pro_des'];
            $img1 =  $data['img1'];
            $pro_id =  $data['pro_id'];

            echo " 
                    <div class='card'>
                        <img src='./admin/images/$img1' alt='$pro_name'>
                        <h1>$pro_name</h1>
                        <p>$pro_des</p>
                        <h3>price $price</h3>
                        <a href=''> <button>Add to Cart</button></a>
                         <a href='product_details.php?p_id=$pro_id'> <button>View More</button></a>

                    </div>";
        }
    }
}
// ==============Check for Brand========>
function bra_items()
{
    global $conn;
    if (isset($_GET['b_id'])) {
        $b_id = $_GET['b_id'];
        $query = "SELECT * FROM `products` WHERE bra_id=$b_id";
        $result = mysqli_query($conn, $query);
        $notfound = mysqli_num_rows($result);
        if ($notfound == 0) {
            echo "<h2>This Brand Item Not availble </h2>";
        }
        while ($data = mysqli_fetch_assoc($result)) {
            $pro_name =  $data['pro_name'];
            $price =  $data['price'];
            $pro_des =  $data['pro_des'];
            $img1 =  $data['img1'];
            $pro_id =  $data['pro_id'];

            echo " 
                    <div class='card'>
                        <img src='./admin/images/$img1' alt='$pro_name'>
                        <h1>$pro_name</h1>
                        <p>$pro_des</p>
                        <h3>price $price</h3>
                        <a href=''> <button>Add to Cart</button></a>
                         <a href='product_details.php?p_id=$pro_id'> <button>View More</button></a>

                    </div>";
        }
    }
}
// ==========Search products======================>
function search()
{
    if (isset($_GET['search_btn'])) {
        global $conn;
        $search_data = $_GET['search_data'];
        $query = "SELECT * FROM `products` WHERE pro_key like '%$search_data%' ";
        $result = mysqli_query($conn, $query);
        while ($data = mysqli_fetch_assoc($result)) {
            $pro_name =  $data['pro_name'];
            $price =  $data['price'];
            $pro_des =  $data['pro_des'];
            $img1 =  $data['img1'];
            $pro_id =  $data['pro_id'];

            echo " 
                    <div class='card'>
                        <img src='./admin/images/$img1' alt='$pro_name'>
                        <h1>$pro_name</h1>
                        <p>$pro_des</p>
                        <h3>price $price</h3>
                        <a href=''> <button>Add to Cart</button></a>
                         <a href='product_details.php?p_id=$pro_id'> <button>View More</button></a>

                    </div>";
        }
    }
}
// =================Product details==============>
function pro_details()
{
    global $conn;

    if (isset($_GET['p_id'])) {
        if (!isset($_GET['c_id'])) {
            if (!isset($_GET['b_id'])) {
                $pro_id = $_GET['p_id'];
                $query = "SELECT * FROM `products` where pro_id=$pro_id";
                $result = mysqli_query($conn, $query);
                while ($data = mysqli_fetch_assoc($result)) {
                    $pro_name =  $data['pro_name'];
                    $pro_id =  $data['pro_id'];
                    $price =  $data['price'];
                    $pro_des =  $data['pro_des'];
                    $img1 =  $data['img1'];
                    $img2 =  $data['img2'];
                    $img3 =  $data['img3'];
                    echo " 
                     <div class='card_details '>
                        <img src='./admin/images/$img1' alt='$pro_name'>
                        <h1>$pro_name</h1>
                        <p>$pro_des</p>
                        <h3>price $price</h3>
                        <input type='button' class='button' value='Buy Now'>
                    </div>
                    <div class='card_details'>
                        <img src='./admin/images/$img2' alt='$pro_name'>
                        </a>
                    </div>
                    <div class='card_details'>
                        <img src='./admin/images/$img3' alt='$pro_name'>
                    </div>";
                }
            }
        }
    }
}
