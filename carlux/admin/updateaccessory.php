<?php
error_reporting(0);
session_start();
$admin = $_SESSION['admin_email'];
if(!isset($admin)){
   header('location:adminlogin.php');
}
@include 'config.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="images/logo1.png">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="css/updateform.css">
    <title>CarLux - Cập nhật phụ kiện</title>
</head>

<body>
<?php @include 'header.php';?>
    <div class="content">  
        <main>
            <div class="header">
                <div class="left">
                    THỜI GIAN
                        <div class="digital_clock "></div>
                        <ul class="navbar-nav ml-auto">
                            <li class="nav-item dropdown no-arrow d-sm-none">
                                <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-search fa-fw"></i>
                                </a>
                            <div class="topbar-divider d-none d-sm-block"></div>
                    <ul class="breadcrumb">
                    <li><a href="#">
                        Bảng điều khiển
                            </a></li>
                        /
                        <li><a href="accessories.php">
                            Phụ kiện
                            </a></li>
                        /
                        <li><a href="#" class="active">Cập nhật phụ kiện</a></li>
                    </ul>
                </div>
            </div>
            <br>
            
            <section class="checkout-form">
                <form method="POST" enctype="multipart/form-data">
                <?php
                if(isset($_GET['id'])){
                    $id = $_GET['id'];
                    mysqli_select_db($con, "carlux");
                    $edit_query = mysqli_query($con, "SELECT * FROM `accessories` WHERE id = $id");
                    if(mysqli_num_rows($edit_query) > 0){
                        while($fetch_edit = mysqli_fetch_assoc($edit_query)){
                ?>
                <center>
                    <img src="vehicleimg/<?php echo $fetch_edit['image']; ?>" height="150" style="border-radius: 10px; margin-bottom: 20px;">
                </center>
                
                <div class="flex">
                    <div class="inputBox">
                        <span>Tên phụ kiện</span>
                        <input type="text" name="name" value="<?php echo $fetch_edit['name']; ?>" required>
                    </div>

                    <div class="inputBox">
                        <span>Giá (VNĐ)</span>
                        <input type="text" name="price" value="<?php echo $fetch_edit['price']; ?>" required>
                    </div>

                    <div class="inputBox">
                        <span>Thay đổi ảnh (Để trống nếu giữ nguyên)</span>
                        <input type="file" name="image" accept="image/png, image/jpg, image/jpeg, image/webp">
                    </div>
                </div>
                <input type="submit" value="Lưu thay đổi" name="update_accessory" class="btn">
                <?php
                        }
                    }
                }
                ?>
                </form>
            </section>
        </main>
    </div>
    <div class="space"></div>
    <script src="js/admin.js"></script>
    <script src="js/time.js"></script>
</body>
</html>

<?php
if (isset($_POST['update_accessory'])){
    $id = $_GET['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    
    mysqli_select_db($con, "carlux");

    // Check if new image is uploaded
    $image = $_FILES['image']['name'];
    if(!empty($image)) {
        $file_local = $_FILES['image']['tmp_name'];
        $folder = "vehicleimg/";
        
        // Delete old image
        $check_old = mysqli_query($con, "SELECT image FROM `accessories` WHERE id = $id");
        $old_row = mysqli_fetch_assoc($check_old);
        if($old_row) {
            unlink($folder . $old_row['image']);
        }
        
        move_uploaded_file($file_local, $folder . $image);
        $q1 = "UPDATE `accessories` SET name='$name', price='$price', image='$image' WHERE id = $id";
    } else {
        $q1 = "UPDATE `accessories` SET name='$name', price='$price' WHERE id = $id";
    }
    
    $result = mysqli_query($con, $q1);
    
    if($result) {
        ?>
        <script>
            Swal.fire({
                icon: 'success',
                text: 'Cập nhật phụ kiện thành công!',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                window.location.href = 'accessories.php';
            });
        </script>
        <?php
    } else {
        ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Rất tiếc!',
                text: 'Đã có lỗi xảy ra!',
            });
        </script>
        <?php
    }
}
?>
