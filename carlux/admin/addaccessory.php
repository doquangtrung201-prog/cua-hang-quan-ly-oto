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
    <title>CarLux - Thêm phụ kiện</title>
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
                        <li><a href="#" class="active">Thêm phụ kiện mới</a></li>
                    </ul>
                </div>
            </div>
            <br>
            <div class="form-container">
      <form class="form" method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <label>Tên phụ kiện</label>
          <input type="text" name="name" placeholder="Nhập tên phụ kiện" required>
        </div>

        <div class="form-group">
          <label>Giá (VNĐ)</label>
          <input type="text" name="price" placeholder="Nhập giá" required>
        </div>

        <div class="form-group">
          <label>Hình ảnh phụ kiện</label>
          <input type="file" accept="image/png, image/jpg, image/jpeg, image/webp" name="image" required>
        </div>

        <input class="form-submit-btn" type="submit" name="add_accessory" value="Thêm phụ kiện">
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
if (isset($_POST['add_accessory'])){
  $name = $_POST['name'];
  $price = $_POST['price'];

  $image = $_FILES['image']['name'];
  $file_local = $_FILES['image']['tmp_name'];
  $folder = "vehicleimg/";

  if(move_uploaded_file($file_local, $folder . $image)) {
      mysqli_select_db($con, "carlux");
      
      $q1 = "INSERT INTO `accessories` (name, price, image) VALUES ('$name', '$price', '$image')";
      $result = mysqli_query($con, $q1);
      
      if($result) {
          ?>
          <script>
              Swal.fire({
                  icon: 'success',
                  text: 'Đã thêm phụ kiện mới thành công!',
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
                  text: 'Đã có lỗi xảy ra khi lưu vào database!',
              });
          </script>
          <?php
      }
  } else {
      ?>
      <script>
          Swal.fire({
              icon: 'error',
              title: 'Lỗi tải ảnh!',
              text: 'Không thể tải ảnh lên máy chủ.',
          });
      </script>
      <?php
  }
}
?>
