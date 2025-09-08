<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="http://localhost/quanlykhuvuichoi/Public/Css/bootstrap.min.css">
    <link rel="stylesheet" href="http://localhost/quanlykhuvuichoi/Public/Css./csstrangchu.css">
    <script src="http://localhost/quanlykhuvuichoi/Public/Js/jquery-3.3.1.slim.min.js"></script>
    <script src="http://localhost/quanlykhuvuichoi/Public/Js/popper.min.js"></script>
    <script src="http://localhost/quanlykhuvuichoi/Public/Js/bootstrap.min.js"></script>
</head>
<body>
    <div id="header">
        <ul id="theul">
            <li><a href="http://localhost/quanlykhuvuichoi/">Trang chủ</a></li>
            <li><a href="#">Loại vé</a></li>
            <li><a href="">Tour</a></li>
            <li><a href="">CONTACT</a></li>
            <li>
                <a href="">
                    More
                    <i class="nav-ar ti-angle-down"></i>                        
                </a>
                <ul class="subnav" >
                    <li style="display: block;"><a href="">Merchandise</a></li>
                    <li style="display: block;"><a href="">Extra</a></li>
                    <li style="display: block;"><a href="">Media</a></li>
                </ul>
            </li>
        </ul>
        <!--  -->
        <div class="logout">
            <a href="#" id="logout-link" class="btn-logout">ĐĂNG XUẤT</a>
        </div>
        <script>
            var logoutLink = document.getElementById("logout-link");
            var currentURL = window.location.href;

            logoutLink.href = "http://localhost/quanlykhuvuichoi/xulylogout.php?redirect=" + encodeURIComponent(currentURL);
        </script>
        <!--  -->
    </div>
        </div>
        <div class="row">
            <div class="menu_left1" style="width: 250px;">
                <div class="list-group">
                    <a style="background: #f8f1f1;font-weight:bold;text-align:left;" href = "#" class = "list-group-item btn btn-link" data-toggle="collapse" data-target="#target1">Quản lý tài khoản</a>
                    <div class="collapse" id="target1">
                        <a href = "#" class = "list-group-item">Đổi mật khẩu</a> 
                    </div>
                    <a style="background: #f8f1f1; font-weight:bold;text-align:left;" href = "#" class = "list-group-item btn btn-link" data-toggle="collapse" data-target="#target2">Quản lý vé</a>
                    <div class="collapse" id="target2">
                        <a href = "#" class = "list-group-item">Thẻ độc giả</a>
                        <a href = "#" class = "list-group-item">Gia hạn thẻ</a>
                        <a href = "#" class = "list-group-item">Mượn sách</a>
                        <a href = "#" class = "list-group-item">Trả sách</a>
                        <a href = "#" class = "list-group-item">Gia hạn mượn</a>
                    </div>
                    <a style="background:#f8f1f1;font-weight:bold;text-align:left;"#f8f1f1; href = "#" class = "list-group-item btn btn-link" data-toggle="collapse" data-target="#target3">Quản lý loại vé</a>
                    <div class="collapse" id="target3">
                        <a href = "http://localhost/quanlykhuvuichoi/themloaive_c" class = "list-group-item">Thêm loại vé</a>
                        <a href = "#" class = "list-group-item">Danh sách loại vé</a>
                    </div>
                    <a style="background:#f8f1f1;font-weight:bold;text-align:left;"#f8f1f1; href = "#" class = "list-group-item btn btn-link" data-toggle="collapse" data-target="#target4">Quản lý nhân viên</a>
                    <div class="collapse" id="target4">
                        <a href = "#" class = "list-group-item">Độc giả mượn sách quá hạn</a>
                        <a href = "#" class = "list-group-item">Sách</a>
                        <a href = "#" class = "list-group-item">Độc giả</a>
                    </div>
                    <a style="background:#f8f1f1;font-weight:bold;text-align:left;"#f8f1f1; href = "#" class = "list-group-item btn btn-link" data-toggle="collapse" data-target="#target5">Quản lý trò chơi</a>
                    <div class="collapse" id="target5">
                        <a href = "#" class = "list-group-item">Độc giả mượn sách quá hạn</a>
                        <a href = "#" class = "list-group-item">Sách</a>
                        <a href = "#" class = "list-group-item">Độc giả</a>
                    </div>
                    <a style="background:#f8f1f1;font-weight:bold;text-align:left;"#f8f1f1; href = "#" class = "list-group-item btn btn-link" data-toggle="collapse" data-target="#target6">Quản lý khách hàng</a>
                    <div class="collapse" id="target3">
                        <a href = "#" class = "list-group-item">Độc giả mượn sách quá hạn</a>
                        <a href = "#" class = "list-group-item">Sách</a>
                        <a href = "#" class = "list-group-item">Độc giả</a>
                    </div>
                    <a style="background:#f8f1f1;font-weight:bold;text-align:left;"#f8f1f1; href = "#" class = "list-group-item btn btn-link" data-toggle="collapse" data-target="#target7">Quản lý dịch vụ</a>
                    <div class="collapse" id="target3">
                        <a href = "#" class = "list-group-item">Thêm dịch vụ</a>
                        <a href = "#" class = "list-group-item">Danh sách dịch vụ</a>
                    </div>
                    <a style="background:#f8f1f1;font-weight:bold;text-align:left;"#f8f1f1; href = "#" class = "list-group-item btn btn-link" data-toggle="collapse" data-target="#target8">Quản lý chi tiết trò chơi</a>
                    <div class="collapse" id="target3">
                        <a href = "#" class = "list-group-item">Độc giả mượn sách quá hạn</a>
                        <a href = "#" class = "list-group-item">Sách</a>
                        <a href = "#" class = "list-group-item">Độc giả</a>
                    </div>
                    <a style="background:#f8f1f1;font-weight:bold;text-align:left;"#f8f1f1; href = "#" class = "list-group-item btn btn-link" data-toggle="collapse" data-target="#target9">Quản lý mặt bằng</a>
                    <div class="collapse" id="target3">
                        <a href = "#" class = "list-group-item">Độc giả mượn sách quá hạn</a>
                        <a href = "#" class = "list-group-item">Sách</a>
                        <a href = "#" class = "list-group-item">Độc giả</a>
                    </div>
                    <a style="background:#f8f1f1;font-weight:bold;text-align:left;"#f8f1f1; href = "#" class = "list-group-item btn btn-link" data-toggle="collapse" data-target="#target10">Quản lý khen thưởng</a>
                    <div class="collapse" id="target3">
                        <a href = "#" class = "list-group-item">Độc giả mượn sách quá hạn</a>
                        <a href = "#" class = "list-group-item">Sách</a>
                        <a href = "#" class = "list-group-item">Độc giả</a>
                    </div>
                    <a style="background:#f8f1f1;font-weight:bold;text-align:left;"#f8f1f1; href = "#" class = "list-group-item btn btn-link" data-toggle="collapse" data-target="#target11">Quản lý loại khen thưởng</a>
                    <div class="collapse" id="target3">
                        <a href = "#" class = "list-group-item">Độc giả mượn sách quá hạn</a>
                        <a href = "#" class = "list-group-item">Sách</a>
                        <a href = "#" class = "list-group-item">Độc giả</a>
                    </div>
                    <a style="background:#f8f1f1;font-weight:bold;text-align:left;"#f8f1f1; href = "#" class = "list-group-item btn btn-link" data-toggle="collapse" data-target="#target12">Quản lý vi phạm</a>
                    <div class="collapse" id="target3">
                        <a href = "#" class = "list-group-item">Độc giả mượn sách quá hạn</a>
                        <a href = "#" class = "list-group-item">Sách</a>
                        <a href = "#" class = "list-group-item">Độc giả</a>
                    </div>
                    <a style="background:#f8f1f1;font-weight:bold;text-align:left;"#f8f1f1; href = "#" class = "list-group-item btn btn-link" data-toggle="collapse" data-target="#target13">Quản lý loại vi phạm</a>
                    <div class="collapse" id="target3">
                        <a href = "#" class = "list-group-item">Độc giả mượn sách quá hạn</a>
                        <a href = "#" class = "list-group-item">Sách</a>
                        <a href = "#" class = "list-group-item">Độc giả</a>
                    </div>
                    <a style="background:#f8f1f1;font-weight:bold;text-align:left;"#f8f1f1; href = "#" class = "list-group-item btn btn-link" data-toggle="collapse" data-target="#target14">Thống kê doanh thu</a>
                    <div class="collapse" id="target3">
                        <a href = "#" class = "list-group-item">Độc giả mượn sách quá hạn</a>
                        <a href = "#" class = "list-group-item">Sách</a>
                        <a href = "#" class = "list-group-item">Độc giả</a>
                    </div>
                    <a style="background:#f8f1f1;font-weight:bold;text-align:left;"#f8f1f1; href = "#" class = "list-group-item btn btn-link" data-toggle="collapse" data-target="#target13">Thống kê lượt khách</a>
                    <div class="collapse" id="target3">
                        <a href = "#" class = "list-group-item">Độc giả mượn sách quá hạn</a>
                        <a href = "#" class = "list-group-item">Sách</a>
                        <a href = "#" class = "list-group-item">Độc giả</a>
                    </div>
                </div>
            </div>
            <div class="content1">
                    <?php 
                        include_once './MVC/Views/Pages/'.$data['page'].'.php';
                    ?>
            </div>
        </div>
    </div>
    
</body>
</html>