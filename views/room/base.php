<?php 
$page_title = "Tầng Hầm Base - Escape Room";
require_once __DIR__ . '/../partials/application/AppHeader.php'; 
?>
<link href="https://fonts.googleapis.com/css2?family=Creepster&family=Nosifer&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../public/css/main.css">

<div class="overlay"></div>

<div class="container-room">

    <!-- TITLE -->
    <div class="title">
        <h1>BASEMENT</h1>
        <p>Tiếng thét trong bóng tối. Bạn có thể trốn thoát?</p>
    </div>

    <!-- MAIN -->
    <div class="main">

        <!-- LEFT -->
        <div class="left">
            <img src="../../public/img/Screenshot 2026-04-24 170325.png"> 
            <div class="card-thongtin">
                <h2>THÔNG TIN PHÒNG</h2>
                <p><strong>Độ khó:</strong> ⭐⭐⭐⭐</p>
                <p><strong>Thời gian:</strong> 60 phút</p>
                <p><strong>Số người:</strong> 2 - 6 Người</p>

                <button class="btn">ĐẶT PHÒNG NGAY</button>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="right">

            <div class="card">
                <h2>⚰️ CỐT TRUYỆN</h2>
                <p>Các bạn sẽ nhập vai thành một nhóm nạn nhân bị bắt cóc bởi một tên quản giáo trại tâm thần.</p>
                <p>Tên quản giáo này bị ám ảnh bởi tra tấn và bạo lực, nên hắn đã bắt mọi người đến đây.</p>
                <p>Khi tỉnh dậy, các bạn phát hiện mình đang ở trong một căn hầm tối tăm và bẩn thỉu. Nhiệm vụ của các bạn là phải tự giải thoát cho bản thân và cả đồng đội.</p>
            </div>

            <div class="card">
                <h2>☠️ LUẬT SINH TỒN</h2>
                <p><strong>1.</strong> Các bạn tuyệt đối không gây tiếng động hoặc làm ồn.</p>
                <p><strong>2.</strong> Hãy cố gắng giải các thử thách để tiết kiệm thời gian.</p>
                <p><strong>3.</strong> Tên quản giáo không phải lúc nào cũng xuất hiện, nên hắn sẽ không dễ dàng phát hiện các bạn nếu di chuyển cẩn thận.</p>
                <p><strong>4.</strong> Tuyệt đối không để tên sát nhân bắt được. Nếu bị bắt, các bạn sẽ bị giữ lại và phải chờ đồng đội đến giải cứu.</p>
            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../partials/application/AppFooter.php'; ?>
