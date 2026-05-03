<?php 
$page_title = "Nghĩa Trang Ceme - Escape Room";
require_once __DIR__ . '/../partials/application/AppHeader.php'; 
?>
<link href="https://fonts.googleapis.com/css2?family=Creepster&family=Nosifer&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../public/css/main.css">

<div class="overlay"></div>

<div class="container-room">

    <!-- TITLE -->
    <div class="title">
        <h1>CEMETERY</h1>
        <p>Cánh cửa địa ngục đã mở. Bạn có dám bước vào?</p>
    </div>

    <!-- MAIN -->
    <div class="main">

        <!-- LEFT -->
        <div class="left">
            <img src="../../public/img/Screenshot 2026-04-24 170227.png"> 
            <div class="card-thongtin">
                <h2>THÔNG TIN PHÒNG</h2>
                <p><strong>Độ khó:</strong> ⭐⭐⭐⭐⭐</p>
                <p><strong>Thời gian:</strong> 60 phút</p>
                <p><strong>Số người:</strong> 2 - 6 Người</p>

                <button class="btn">ĐẶT PHÒNG NGAY</button>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="right">

            <div class="card">
                <h2>⚰️ CỐT TRUYỆN</h2>
                <p>Các bạn sẽ nhập vai vào một nhóm trộm mộ. Nhiệm vụ của mọi người hôm nay là đến khu nghĩa trang và tìm chiếc vòng tay được cất giấu tại đây.</p>
                <p>Theo những lời đồn, nơi này từng là nơi ở của hai chị em sống cùng ba mẹ. Không rõ vì lý do gì mà ngôi nhà này đã trở thành nghĩa trang như hiện tại. Ở đây có một bác quản trang tên là bác Tài.</p>
                <p>Để đột nhập, các bạn hãy cử một người giả danh làm người thay ca bảo vệ cho bác. Sau đó, người thay ca sẽ tìm cách đưa tất cả các thành viên còn lại vào trong và thực hiện nhiệm vụ ban đầu.</p>
            </div>

            <div class="card">
                <h2>☠️ LUẬT SINH TỒN</h2>
                <p><strong>1.</strong> Các bạn tuyệt đối không gây ồn ào hay làm náo loạn, và không cho người ngoài biết.</p>
                <p><strong>2.</strong> Một số thử thách không bắt buộc phải giải, các bạn có thể bỏ qua để tiết kiệm thời gian.</p>
                <p><strong>3.</strong> Bên trong nghĩa trang sẽ có những vong linh. Các bạn tuyệt đối không để họ chạm vào người. Nếu bị chạm, mỗi lần sẽ bị trừ 5 phút. Khi gặp nguy hiểm, các bạn phải ngay lập tức chạy về khu vực an toàn.</p>
                <p><strong>4.</strong> Tuyệt đối không được ở lại quá thời gian quy định. Nếu vi phạm, các bạn sẽ ngay lập tức bị đuổi ra khỏi nghĩa trang.</p>
            </div>

            

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../partials/application/AppFooter.php'; ?>