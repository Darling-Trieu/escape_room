<?php 
$page_title = "Khách Sạn The Shining - Escape Room";
require_once __DIR__ . '/../partials/application/AppHeader.php'; 
?>
<link href="https://fonts.googleapis.com/css2?family=Creepster&family=Nosifer&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../public/css/main.css">

<div class="overlay"></div>

<div class="container-room">

    <!-- TITLE -->
    <div class="title">
        <h1>THE SHINING</h1>
        <p>Bí ẩn đằng sau ánh hào quang. Bạn có dám khám phá?</p>
    </div>

    <!-- MAIN -->
    <div class="main">

        <!-- LEFT -->
        <div class="left">
            <img src="../../public/img/Screenshot 2026-04-24 170311.png"> 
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
                <p>Vào những năm 1973, giới quý tộc Sài Gòn luôn truyền tai nhau về “The Shining”, một khách sạn xa hoa bậc nhất thời bấy giờ.</p>
                <p>Tương truyền, khách sạn được thành lập bởi Ái Nhi — một đại minh tinh lừng danh với giọng hát cuốn hút, làm say đắm lòng người. Ở thời kỳ đỉnh cao, Ái Nhi thường tổ chức những bữa tiệc thượng lưu hằng năm dành cho giới siêu giàu. Điều này càng khiến danh tiếng của cô và khách sạn vang xa hơn bao giờ hết.</p>
                <p>Tuy nhiên, vào sinh nhật lần thứ 27, Ái Nhi được phát hiện đã qua đời ngay trong chính khách sạn của mình.</p>
                <p>Hóa thân thành đội dọn vệ sinh được chủ khách sạn thuê để chuẩn bị cho buổi tiệc thường niên sắp tới, các bạn vô tình làm trái những chỉ dẫn nghiêm ngặt. Từ đó, những sự thật kinh hoàng liên tiếp được hé lộ…</p>
            </div>

            <div class="card">
                <h2>☠️ LUẬT SINH TỒN</h2>
                <p><strong>1.</strong> Các bạn tuyệt đối không được tương tác vật lý hoặc có hành vi xúc phạm NPC, và không được chặn cửa không cho NPC di chuyển.</p>
                <p><strong>2.</strong> Những đồ vật hoặc ổ khóa có dán logo “Real” thì các bạn không cần giải, có thể bỏ qua để tiết kiệm thời gian.</p>
                <p><strong>3.</strong> Trong khách sạn, các bạn sẽ gặp một “người bạn” khác. Nhân vật này có thể hỗ trợ các bạn trong quá trình thực hiện nhiệm vụ.</p>
            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../partials/application/AppFooter.php'; ?>
