<?php
include '../PHP/dbConnection.php';

//$uploadDirectory = DIR . '/uploads/';
session_start();
// $admin_id = $_SESSION[ 'admin_name' ];

// if ( !isset( $admin_id ) ) {
//     header( 'location:login.php' );
// }

// if ( isset( $_POST[ 'logout' ] ) ) {
//     session_destroy();
//     header( 'location:login.php' );
// }
;

//ADDING PRODUCTS TO DATABASE
if (isset($_POST['add_product'])) {

    $product_name = mysqli_real_escape_string($conn, $_POST['Product_name']);
    $product_price = mysqli_real_escape_string($conn, $_POST['Price']);
    $product_Type = mysqli_real_escape_string($conn, $_POST['Type']);
    $product_Seller = mysqli_real_escape_string($conn, $_POST['Seller_id']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);

    $code = mysqli_real_escape_string($conn, rand());
    if (isset($_POST['Status'])) {
        $product_Status = mysqli_real_escape_string($conn, $_POST['Status']);
        // Rest of your code here
    }
    // Check if a file was uploaded
    if ($_FILES['image']['error'] === 4) {
        echo "<script> alert('Image does not exist')</script>";
    } else {
        $fileName1 = $_FILES['image1']['name'];
        $fileName2 = $_FILES['image2']['name'];
        $fileName3 = $_FILES['image3']['name'];
        $fileName4 = $_FILES['image4']['name'];
        $fileSize = $_FILES['image1']['size'];

        $tmpName1 = $_FILES['image1']['tmp_name'];
        $tmpName2 = $_FILES['image2']['tmp_name'];
        $tmpName3 = $_FILES['image3']['tmp_name'];
        $tmpName4 = $_FILES['image4']['tmp_name'];

        $validImageExsention = ['jpg', 'jpeg', 'png', 'webp'];
        $imageExtension1 = explode('.', $fileName1);
        $imageExtension2 = explode('.', $fileName2);
        $imageExtension3 = explode('.', $fileName3);
        $imageExtension4 = explode('.', $fileName4);
        $imageExtension1 = strtolower(end($imageExtension1));
        $imageExtension2 = strtolower(end($imageExtension2));
        $imageExtension3 = strtolower(end($imageExtension3));
        $imageExtension4 = strtolower(end($imageExtension4));
        if (!in_array($imageExtension1, $validImageExsention)) {
            echo "<script> alert('Invalid Image Extension');</script>";
        } else if ($fileSize > 100000000) {
            echo "<script>alert('Image Size is too Large');</script>";
        } else {
            $newImageName1 = uniqid();
            $newImageName1 .= '.' . $imageExtension1;

            $newImageName2 = uniqid();
            $newImageName2 .= '.' . $imageExtension2;

            $newImageName3 = uniqid();
            $newImageName3 .= '.' . $imageExtension3;

            $newImageName4 = uniqid();
            $newImageName4 .= '.' . $imageExtension4;

            move_uploaded_file($tmpName1, '../img/' . $newImageName1);
            move_uploaded_file($tmpName2, '../img/' . $newImageName2);
            move_uploaded_file($tmpName3, '../img/' . $newImageName3);
            move_uploaded_file($tmpName4, '../img/' . $newImageName4);

            $query = "INSERT INTO product ( Product_name , Price , Type , Seller_id, Status ,image,category )
                    VALUES ('$product_name', '$product_price', '$product_Type','$code','','$newImageName1','$category')" or die('query failed');

            mysqli_query($conn, $query);

            $select_products = mysqli_query($conn, 'SELECT * FROM product ') or die('query failed');
            if (mysqli_num_rows($select_products) > 0) {
                while ($fetch_products = mysqli_fetch_assoc($select_products)) {
                    $id = $fetch_products['Product_id'];
                }
            }
            $query1 = "INSERT INTO moreimage ( Product_id , image1 , image2 , image3, image4 )
                    VALUES ('$id', '$newImageName1', '$newImageName2','$newImageName3','$newImageName4')" or die('query failed');

            mysqli_query($conn, $query1);

            $query2="INSERT INTO category(category_id ,category_title) VALUES('$categoryid','$categorytitle')" or die('query failed');

            mysqli_query($conn, $query2);

            echo "<script>
                    alert('Successfully Added');
                    document.location.href='uploadProduct.php';
                    </script>";

        }

    }
} else {
    echo 'Please select an image to upload.';
}

//DELETING PRODUCTS TO DATABASE
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $select_delete_image = mysqli_query($conn, "SELECT image FROM product WHERE Product_id='$delete_id'") or
        die('query_failed');
    $fetch_delete_image = mysqli_fetch_assoc($select_delete_image);
    unlink('../img/' . $fetch_delete_image['image']);

    mysqli_query($conn, "DELETE FROM product WHERE Product_id='$delete_id' ") or die('query failed');

    header('location:uploadProduct.php');
}

if (isset($_POST['update_product'])) {
    $update_id = $_POST['update_id'];
    $update_name = $_POST['update_name'];
    $update_price = $_POST['update_price'];
    $update_detail = $_POST['update_detail'];
    $update_category = $_POST['update_category'];
    $update_image = $_FILES['update_image']['name'];
    $update_image_tmp_name = $_FILES['update_image']['tmp_name'];
    $update_image_folder = '../img/' . $update_image;

    $update_query = mysqli_query($conn, "UPDATE product SET Product_id ='$update_id', Product_name ='$update_name',
    Price ='$update_price',Type='$update_detail' , image ='$update_image',category ='$update_category' WHERE Product_id = '$update_id'") or
        die('query failed');
    if ($update_query) {
        move_uploaded_file($update_image_tmp_name, $update_image_folder);
        header('location:uploadProduct.php');
    }
}

?>

<style type='text/css'>
    <?php
    include './CSS/aura.css';
    ?>
</style>
<!DOCTYPE htmL>
<html lang='en'>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.θ'>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css'>
    <link rel='stylesheet' type='text/css' href='./CSS/aura.css'>
    <title>admin pannel</title>
</head>

<body>
    
    <?php
    if (isset($message)) {
        foreach ($message as $message) {
            echo

                '<div class="message">
                <span>' . $message . '</span>
                <i class="bi bi-x-circle" onclick="this.parentElement.remove()"></i>
                </div> ';
        }
    }
    ?>

    <section class='add-products form-container'>
        <form method='POST' action='' enctype='multipart/form-data'>
            <div class='input-field'>
                <label>product name</label>
                <input type=' text' name='Product_name' required>
            </div>
            <div class='input-field'>
                <label>product price</label>
                <input type=' text' name='Price' required>
            </div>
            <div class='input-field'>
                <label>product detail</label>
                <textarea name='Type' required></textarea>
            </div>
           

  </div>
            <div class=' input-field'>
                <label>product image1</label>
                <input type='file' name='image1' accept='image/jpg, image/jpeg, image/png, image/webp' required>
            </div>
            <div class=' input-field'>
                <label>product image2</label>
                <input type='file' name='image2' accept='image/jpg, image/jpeg, image/png, image/webp' required>
            </div>
            <div class=' input-field'>
                <label>product image3</label>
                <input type='file' name='image3' accept='image/jpg, image/jpeg, image/png, image/webp' required>
            </div>
            <div class=' input-field'>
                <label>product image4</label>
                <input type='file' name='image4' accept='image/jpg, image/jpeg, image/png, image/webp' required><br>
                <label>Category</label>
            </div>

            <select  name="category" required>
                        <option value="" disabled selected hidden>Select your category</option>
                        <option value="home decoration">home decoration</option>
                        <option value="clothes">clothes</option>
                        <option value="jewellery">jewellery</option>
                        <option value="gifts & cards">gifts & cards</option>
                        <option value="soap">soap</option>
                        <option value="stationary">stationary</option>
                        
                    </select>
            <input type='submit' name='add_product' value='add product' class='btn'>
        </form>

    </section>

    <div class='line4'></div>
    <section class='show-products'>
        <div class='box-container'>
            <?php
            $select_products = mysqli_query($conn, 'SELECT * FROM product ') or die('query failed');
            if (mysqli_num_rows($select_products) > 0) {
                while ($fetch_products = mysqli_fetch_assoc($select_products)) {
                    ?>
                    <div class='box'>
                        <img src="../img/<?php echo htmlspecialchars($fetch_products['image']); ?>">
                        <p>Price :
                            <?php echo $fetch_products['Price'];
                            ?> Tk
                        </p>
                        <h4>
                            <?php echo $fetch_products['Product_name'];
                            ?>
                        </h4>
                        <details>
                            <?php echo $fetch_products['Type'];
                            ?>
                        </details>
                        <p>
                            <?php echo $fetch_products['category'];
                            ?>
                        </p>

                        <a href="uploadProduct.php?edit=<?php echo $fetch_products['Product_id']; ?>" class='edit'>edit</a>
                        <a href="uploadProduct.php?delete=<?php echo $fetch_products['Product_id']; ?>" class='delete' onclick="
                        return confirm('want to delete this product');">delete</a>
                    </div>
                    <?php
                }

            } else {
                echo '<div class="empty"><p>no products added yet!</p></div>';
            }
            ?>
        </div>
    </section>
    <div class='line'></div>
    <section class='update-container'>
        <?php
        if (isset($_GET['edit'])) {
            $edit_id = $_GET['edit'];
            $edit_query = mysqli_query($conn, "SELECT * FROM product WHERE Product_id = '$edit_id' ") or
                die('query failed');
            if (mysqli_num_rows($edit_query) > 0) {
                while ($fetch_edit = mysqli_fetch_assoc($edit_query)) {
                    ?>
                    <form method='POST' enctype='multipart/form-data'>
                        <img src="../img/<?php echo $fetch_edit['image']; ?> ">
                        <input type='hidden' name='update_id' value="<?php echo $fetch_edit['Product_id']; ?> ">
                        <input type='text' name='update_name' value="<?php echo $fetch_edit['Product_name']; ?> ">
                        <input type='text' name='update_price' min='0' value="<?php echo $fetch_edit['Price']; ?> ">
                        <textarea name='update_detail'><?php echo $fetch_edit['Type'];
                        ?> </textarea>
                        <input type='file' name='update_image' accept='img/jpg, img/jpeg, img/png, img/webp'>
                        <input type='submit' name='update_product' value='update' class='edit'>
                        <input type='reset' name='' value='cancel' class='option-btn btn' id='close-form'>
                    </form>
                    <?php
                }

            }
            echo "<script>document.querySelector('.update-container').style.display='block'</script>";

        }

        ?>
    </section>
    <div class='' style='height: 100vh;'></div>
    <script type='text/javascript' src='script.js'></script>
</body>

</html>