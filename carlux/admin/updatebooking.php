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
    <title>CarLux - Cập nhật đơn hàng</title>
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
                        <li><a href="bookings.php">
                            Đơn đặt hàng
                            </a></li>
                        /
                        <li><a href="#" class="active">Cập nhật đơn hàng</a></li>
                    </ul>
                </div>
            </div>
            <br>
            
            <section class="checkout-form">
                <form method="POST">
                <?php
                if(isset($_GET['id'])){
                    $id = $_GET['id'];
                    mysqli_select_db($con, "carlux");
                    $edit_query = mysqli_query($con, "SELECT * FROM `bookings` WHERE id = $id");
                    if(mysqli_num_rows($edit_query) > 0){
                        while($fetch_edit = mysqli_fetch_assoc($edit_query)){
                ?>
                <div class="flex">
                    <div class="inputBox">
                        <span>Tên khách hàng</span>
                        <input type="text" name="customer_name" value="<?php echo $fetch_edit['customer_name']; ?>" required>
                    </div>

                    <div class="inputBox">
                        <span>Email</span>
                        <input type="email" name="email" value="<?php echo $fetch_edit['email']; ?>" required>
                    </div>

                    <div class="inputBox">
                        <span>Số điện thoại</span>
                        <input type="text" name="contact" value="<?php echo $fetch_edit['contact']; ?>" required>
                    </div>

                    <div class="inputBox">
                        <span>Thành phố</span>
                        <input type="text" name="city" value="<?php echo $fetch_edit['city']; ?>" required>
                    </div>

                    <div class="inputBox">
                        <span>Tỉnh/Thành phố</span>
                        <input type="text" name="state" value="<?php echo $fetch_edit['state']; ?>" required>
                    </div>

                    <div class="inputBox">
                        <span>Tên xe</span>
                        <input type="text" name="carname" value="<?php echo $fetch_edit['carname']; ?>" required>
                    </div>

                    <div class="inputBox">
                        <span>Thương hiệu</span>
                        <input type="text" name="brand" value="<?php echo $fetch_edit['brand']; ?>" required>
                    </div>

                    <div class="inputBox">
                        <span>Loại nhiên liệu</span>
                        <select name="fueltype" required>
                            <option value="Xăng" <?php if($fetch_edit['fueltype'] == 'Xăng') echo 'selected'; ?>>Xăng</option>
                            <option value="Điện" <?php if($fetch_edit['fueltype'] == 'Điện') echo 'selected'; ?>>Điện</option>
                        </select>
                    </div>

                    <div class="inputBox">
                        <span>Giá</span>
                        <input type="text" name="price" value="<?php echo $fetch_edit['price']; ?>" required>
                    </div>

                    <div class="inputBox">
                        <span>Ngày đặt</span>
                        <input type="date" name="booking_date" value="<?php echo date('Y-m-d', strtotime($fetch_edit['booking_date'])); ?>" required>
                    </div>

                    <div class="inputBox">
                        <span>Trạng thái</span>
                        <select name="status" required>
                            <option value="pending" <?php if($fetch_edit['status'] == 'pending') echo 'selected'; ?>>Chờ duyệt</option>
                            <option value="approved" <?php if($fetch_edit['status'] == 'approved') echo 'selected'; ?>>Đã duyệt</option>
                        </select>
                    </div>
                </div>
                <input type="submit" value="Lưu thay đổi" name="update" class="btn">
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
if (isset($_POST['update'])){
    $id = $_GET['id'];
    $customer_name = $_POST['customer_name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $carname = $_POST['carname'];
    $brand = $_POST['brand'];
    $fueltype = $_POST['fueltype'];
    $price = $_POST['price'];
    $booking_date = $_POST['booking_date'];
    $status = $_POST['status'];

    mysqli_select_db($con, "carlux");
    
    $q1 = "UPDATE `bookings` SET 
            customer_name='$customer_name', 
            email='$email', 
            contact='$contact', 
            city='$city', 
            state='$state', 
            carname='$carname', 
            brand='$brand', 
            fueltype='$fueltype', 
            price='$price', 
            booking_date='$booking_date', 
            status='$status' 
           WHERE id = $id";
    
    $result = mysqli_query($con, $q1);
    
    if($result) {
        ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                icon: 'success',
                text: 'Cập nhật đơn hàng thành công!',
                showConfirmButton: false,
                timer: 2000
                }).then(() => {
                window.location.href = 'bookings.php';
                });
            });
        </script>
        <?php
    } else {
        ?>
        <script>
            Swal.fire({
            icon: 'error',
            title:'Rất tiếc!',
            text: 'Đã có lỗi xảy ra!',
            showConfirmButton: false,
            timer:4000
            });
        </script>
        <?php
    }
}
?>
