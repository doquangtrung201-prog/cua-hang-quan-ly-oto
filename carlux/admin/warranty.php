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
    <title>CarLux - Quản lý bảo hành</title>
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
                        <li><a href="#" class="active">Yêu cầu bảo hành</a></li>
                    </ul>
                </div>
            </div>

            <br><br>
            <table id="vehicle-table" class="table" >
                <thead>
                  <tr>
                    <th>Khách hàng</th>
                    <th>Email</th>
                    <th>Liên hệ</th>
                    <th>Thông tin xe</th>
                    <th>Mô tả vấn đề</th>
                    <th>Ngày yêu cầu</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                mysqli_select_db($con, "carlux");
                $q1 = "SELECT * FROM `warranty` ORDER BY request_date DESC";
                $result = mysqli_query($con, $q1);
                if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
                ?>

                  <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['contact']; ?></td>
                    <td><?php echo $row['car_name']; ?></td>
                    <td><?php echo $row['message']; ?></td>
                    <td><?php echo $row['request_date']; ?></td>
                    <td>
                        <?php 
                        if($row['status'] == 'pending') {
                            echo '<span style="color: orange; font-weight: bold;">Chờ xử lý</span>';
                        } else {
                            echo '<span style="color: green; font-weight: bold;">Đã phê duyệt</span>';
                        }
                        ?>
                    </td>
                    <td>
                        <?php if($row['status'] == 'pending') { ?>
                        <a href="warranty.php?approve=<?php echo $row['id']; ?>" class="update-btn"><span class="material-symbols-outlined">check_circle</span></a> 
                        <?php } ?>
                        <a href="warranty.php?delete=<?php echo $row['id']; ?>" class="delete-btn"><span class="material-symbols-outlined">delete</span></a>
                    </td>
                  </tr>
                  <?php
                  }    
                  } else {
                      echo "<tr><td colspan='8' class='text-center'>Không có yêu cầu bảo hành nào.</td></tr>";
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
// Handle Approval
if(isset($_GET['approve'])){
   $id = $_GET['approve'];
   mysqli_select_db($con, "carlux");
   $q1 = "UPDATE `warranty` SET status='approved' WHERE id = $id";
   $result = mysqli_query($con, $q1);
   if($result){
    echo '<script>window.location.href="warranty.php";</script>';
   }
}

// Handle Deletion
if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];
    mysqli_select_db($con, "carlux");
    $q1 = "DELETE FROM `warranty` WHERE id = $delete_id";
    $result = mysqli_query($con, $q1);
    if($result){
        ?>
            <script>
                Swal.fire({
                    icon: "success",
                    title: "Đã xóa!",
                    text: "Yêu cầu bảo hành đã được xóa.",
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "warranty.php";
                });
            </script>
            <?php
    }
}
?>
