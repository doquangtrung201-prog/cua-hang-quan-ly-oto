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
    <link rel="stylesheet" href="css/testform.css">
    <title>CarLux - Thêm đơn hàng</title>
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
                        <li><a href="#" class="active">Thêm đơn hàng mới</a></li>
                    </ul>
                </div>
            </div>
            <br>
            <div class="form-container">
      <form class="form" method="POST">
      <div class="flex">
        <div class="form-group">
          <label>Tên khách hàng</label>
          <input type="text" name="customer_name" placeholder="Nhập tên khách hàng" required>
        </div>

        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" placeholder="Nhập email" required>
        </div>
      </div>

      <div class="flex">
        <div class="form-group">
          <label>Số điện thoại</label>
          <input type="text" name="contact" placeholder="Nhập số điện thoại" required>
        </div>

        <div class="form-group">
          <label>Thành phố</label>
          <input type="text" name="city" placeholder="Nhập thành phố" required>
        </div>
      </div>

      <div class="flex">
        <div class="form-group">
          <label>Tỉnh/Thành phố</label>
          <input type="text" name="state" placeholder="Nhập tỉnh/thành" required>
        </div>

        <div class="form-group">
          <label>Tên xe</label>
          <input type="text" name="carname" placeholder="Nhập tên xe" required>
        </div>
      </div>

      <div class="flex">
        <div class="form-group">
          <label>Thương hiệu</label>
          <input type="text" name="brand" placeholder="Nhập thương hiệu" required>
        </div>

        <div class="form-group">
          <label>Loại nhiên liệu</label>
          <select name="fueltype" required>
              <option value="Xăng">Xăng</option>
              <option value="Điện">Điện</option>
          </select>
        </div>
      </div>

      <div class="flex">
        <div class="form-group">
          <label>Giá</label>
          <input type="text" name="price" placeholder="Nhập giá" required>
        </div>

        <div class="form-group">
          <label>Ngày đặt</label>
          <input type="date" name="booking_date" value="<?php echo date('Y-m-d'); ?>" required>
        </div>
      </div>

      <div class="flex">
        <div class="form-group">
          <label>Trạng thái</label>
          <select name="status" required>
              <option value="pending">Chờ duyệt</option>
              <option value="approved">Đã duyệt</option>
          </select>
        </div>
      </div>

        <input class="form-submit-btn" type="submit" name="add" value="Thêm đơn hàng">
    </form>
    </div>
        </main>
    </div>
    <div class="space"></div>
    <script src="js/admin.js"></script>
    <script src="js/time.js"></script>
</body>
</html>

<?php
if (isset($_POST['add'])){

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
  
  if(empty($customer_name) || empty($email) || empty($contact) || empty($carname) || empty($price))
  {
    ?>
      <script>
      const Toast = Swal.mixin({
          toast: true,
          position: "top",
          showConfirmButton: false,
          timer: 4000,
          timerProgressBar: true,
        });
        Toast.fire({
          icon: "warning",
          title:"Vui lòng chú ý!",
          text: "Các trường bắt buộc không được để trống."
        });
        </script>
      <?php
  }
  else {
      $q1="INSERT INTO `bookings`(customer_name, email, contact, city, state, carname, brand, fueltype, price, booking_date, status) 
           VALUES('$customer_name', '$email', '$contact', '$city', '$state', '$carname', '$brand', '$fueltype', '$price', '$booking_date', '$status')";
      $result = mysqli_query($con, $q1);
      
      if($result) {
          ?>
          <script>
              document.addEventListener('DOMContentLoaded', function() {
                  Swal.fire({
                  icon: 'success',
                  text: 'Đã thêm đơn hàng mới thành công!',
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
}
?>
