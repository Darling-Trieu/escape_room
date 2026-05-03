<?php 
$page_title = "Bệnh Viện BH - Escape Room";
require_once __DIR__ . '/../partials/application/AppHeader.php'; 
?>
<link href="https://fonts.googleapis.com/css2?family=Creepster&family=Nosifer&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../public/css/main.css">

<div class="overlay"></div>

<div class="container-room">

    <!-- TITLE -->
    <div class="title">
        <h1>BLOOD HOSPITAL</h1>
        <p>Tiếng khóc trong đêm. Bạn có dám tìm hiểu sự thật?</p>
    </div>

    <!-- MAIN -->
    <div class="main">

        <!-- LEFT -->
        <div class="left">
            <img src="../../public/img/Screenshot 2026-04-24 170302.png"> 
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
                <p>Cốt truyện xoay quanh một bệnh viện bị bỏ hoang ở ngoại thành. Nơi đây từng xảy ra rất nhiều hiện tượng kỳ lạ, và mọi người truyền tai nhau rằng bệnh viện này đang bị ma ám.</p>
                <p>Các bạn sẽ vào vai một nhóm vlogger. Một thành viên trong nhóm đã bị lạc tại đây.</p>
                <p>Nhiệm vụ của các bạn là tìm lại người bạn của mình, đồng thời ghi lại những nội dung mới cho kênh.</p>
            </div>

            <div class="card">
                <h2>☠️ LUẬT SINH TỒN</h2>
                <p><strong>1.</strong> Các bạn tuyệt đối không được tương tác vật lý hoặc có hành vi xúc phạm NPC, và không được chặn cửa, cản trở NPC di chuyển.</p>
                <p><strong>2.</strong> Những đồ vật hoặc ổ khóa có dán logo “Real” thì các bạn không cần giải, có thể bỏ qua để tiết kiệm thời gian.</p>
                <p><strong>3.</strong> Khi gặp hiện tượng tâm linh bí ẩn, các bạn phải ngay lập tức đứng vào vòng tròn kết giới để được bảo vệ.</p>
                <p><strong>4.</strong> <em>Lưu ý:</em> Vòng tròn này chỉ được kích hoạt khi các bạn đã tìm đủ 5 vật tế.</p>
            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../partials/application/AppFooter.php'; ?>
