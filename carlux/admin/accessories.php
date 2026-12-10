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
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="css/table.css">
    <title>CarLux - Quản lý phụ kiện</title>
</head>

<body>

   <?php @include 'header.php'; ?>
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
                        <li><a href="#" class="active">Danh sách phụ kiện</a></li>
                    </ul>
                </div>
            </div>

            <br><br>
            <a href='addaccessory.php' class="addbtn">Thêm phụ kiện mới</a><br><br>
            <table id="vehicle-table" class="table" >
                <thead>
                  <tr>
                    <th>Ảnh</th>
                    <th>Tên phụ kiện</th>
                    <th>Giá (VNĐ)</th>
                    <th>Ngày thêm</th>
                    <th>Hành động</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                mysqli_select_db($con, "carlux");
                $q1 = "SELECT * FROM `accessories` ORDER BY id DESC";
                $result = mysqli_query($con, $q1);
                if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
                ?>

                  <tr>
                    <td><img src="vehicleimg/<?php echo $row['image']; ?>" height="60" width="80" style="object-fit: cover; border-radius: 5px;"></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['price']; ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                        <a href="updateaccessory.php?id=<?php echo $row['id']; ?>" class="update-btn"><span class="material-symbols-outlined">edit</span></a> 
                        <a href="accessories.php?delete=<?php echo $row['id']; ?>" class="delete-btn"><span class="material-symbols-outlined">delete</span></a>
                    </td>
                  </tr>
                  <?php
                  }    
                  } else {
                      echo "<tr><td colspan='5' class='text-center'>Chưa có phụ kiện nào.</td></tr>";
                  }
               ?>
                </tbody>
                </table>
        </main>
    </div>
    <script src="js/admin.js"></script>
    <script src="js/time.js"></script>
</body>
</html>

<?php
// Handle Deletion
if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];
    mysqli_select_db($con, "carlux");
    
    // Optional: Delete physical file
    $check_img = mysqli_query($con, "SELECT image FROM `accessories` WHERE id = $delete_id");
    $img_row = mysqli_fetch_assoc($check_img);
    if($img_row) {
        unlink("vehicleimg/" . $img_row['image']);
    }

    $q1 = "DELETE FROM `accessories` WHERE id = $delete_id";
    $result = mysqli_query($con, $q1);
    if($result){
        ?>
            <script>
                Swal.fire({
                    icon: "success",
                    title: "Đã xóa!",
                    text: "Phụ kiện đã được xóa thành công.",
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "accessories.php";
                });
            </script>
            <?php
    }
}
?>
