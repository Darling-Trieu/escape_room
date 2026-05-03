<?php 
$page_title = "Đặt phòng - Cõi Âm Escape Room";
require_once __DIR__ . '/../partials/application/AppHeader.php'; 
?>

<div class="relative min-h-screen w-full bg-black text-white overflow-x-hidden">
    <div class="relative z-10 container mx-auto px-4 py-20 flex flex-col items-center">

        <!-- Back -->
        <div class="w-full max-w-5xl mb-12">
            <a href="/views/client/home.php" 
               class="inline-flex items-center text-white border-b border-white hover:text-red-500 hover:border-red-500 transition-all font-bold uppercase text-xs tracking-[0.2em] pb-1">
                <span class="mr-2">←</span> QUAY LẠI TRANG CHỦ
            </a>
        </div>

        <!-- Title -->
        <h1 class="text-6xl md:text-8xl text-red-600 mb-6 text-center"
            style="font-family: 'Nosifer', cursive; filter: drop-shadow(0 0 10px rgba(255,0,0,0.5));">
            ĐẶT PHÒNG
        </h1>

        <p class="text-white mb-6 tracking-[0.4em] uppercase text-xs text-center font-light">
            LIÊN HỆ TRỰC TIẾP ĐỂ GIỮ CHỖ NHANH NHẤT
        </p>
        
        <p class="text-red-600 mb-16 tracking-[0.2em] uppercase text-[10px] text-center font-bold">
            MỞ CỬA: 09H00 TỚI 22H00 | TẤT CẢ CÁC NGÀY TRONG TUẦN
        </p>

        <!-- Main Booking Method -->
        <div class="w-full max-w-4xl border-2 border-red-600 p-12 bg-black text-center mb-16 relative">
            <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-red-600 px-6 py-1 text-xs font-bold uppercase tracking-[0.3em] text-white whitespace-nowrap">
                PHƯƠNG THỨC ĐẶT PHÒNG
            </div>
            
            <p class="text-[#ff0000] text-lg font-bold mb-8 uppercase tracking-widest">
                Phòng chơi tại REAL ESCAPE phù hợp với các đội chơi từ 2-8 người
            </p>

            <h2 class="text-2xl md:text-3xl font-bold mb-8 tracking-widest uppercase">LIÊN HỆ QUA FANPAGE</h2>
            <p class="text-white/60 mb-10 text-sm tracking-wide leading-relaxed uppercase">
                Quý khách vui lòng nhắn tin trực tiếp cho đội ngũ Cõi Âm tại Facebook<br>để kiểm tra lịch trống và nhận tư vấn nhanh nhất.
            </p>
            <div class="flex flex-col md:flex-row justify-center gap-6 mb-12">
                <a href="https://www.facebook.com/RealEscapeRoomSaiGon" target="_blank" class="inline-flex items-center px-10 py-5 bg-red-600 text-white font-bold tracking-[0.3em] hover:bg-white hover:text-red-600 transition-all uppercase text-sm border-2 border-red-600 group">
                    GỬI TIN NHẮN FANPAGE
                </a>
                <a href="tel:0902698362" class="inline-flex items-center px-10 py-5 border-2 border-white text-white font-bold tracking-[0.3em] hover:bg-red-600 hover:border-red-600 transition-all uppercase text-sm">
                    HOTLINE: 0902698362
                </a>
            </div>

            <!-- Detailed Notes -->
            <div class="text-left bg-white/5 p-8 border-l-2 border-red-600">
                <h4 class="text-red-600 font-bold uppercase tracking-widest mb-4 text-xs">LƯU Ý QUAN TRỌNG:</h4>
                <div class="space-y-6 text-white/70 text-[10px] md:text-xs tracking-widest uppercase leading-loose">
                    <p>
                        * Để tránh sai sót, khách hàng vui lòng kiểm tra thông tin phòng chơi trước khi đặt phòng! Khi đến giờ của suất chơi mà nhóm mình không đến chơi hoặc tới trễ mà không liên hệ lại với REAL thì suất đặt của bạn sẽ bị huỷ.
                    </p>
                    <p>
                        * Nhóm vui lòng kiểm tra thông tin yêu cầu đặt phòng qua Messenger nếu đặt phòng qua Fanpage hoặc đợi cuộc gọi xác nhận từ nhân viên khi đặt phòng qua Hotline. 
                    </p>
                    <p>
                        * Nếu chưa nhận được tin nhắn xác nhận từ REAL, bạn có thể gọi lại qua hotline <span class="text-white font-bold">0902698362</span> để được hỗ trợ.
                    </p>
                </div>
            </div>
        </div>

        <!-- Locations -->
        <h3 class="text-white text-xl font-light tracking-[0.5em] mb-12 uppercase">CÁC CƠ SỞ CỦA CÕI ÂM</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 w-full max-w-5xl">
            
            <!-- CS 1 -->
            <div class="border border-white/20 p-10 bg-black flex flex-col items-center hover:border-red-600 transition-all duration-500">
                <div class="text-red-600 text-3xl mb-6">📍</div>
                <h4 class="text-white font-bold tracking-widest mb-4 uppercase">CƠ SỞ 1</h4>
                <p class="text-white/60 text-sm tracking-widest text-center leading-relaxed">
                    170D/6 PHAN ĐĂNG LƯU,<br>PHƯỜNG 3, QUẬN PHÚ NHUẬN
                </p>
            </div>

            <!-- CS 2 -->
            <div class="border border-white/20 p-10 bg-black flex flex-col items-center hover:border-red-600 transition-all duration-500">
                <div class="text-red-600 text-3xl mb-6">📍</div>
                <h4 class="text-white font-bold tracking-widest mb-4 uppercase">CƠ SỞ 2</h4>
                <p class="text-white/60 text-sm tracking-widest text-center leading-relaxed">
                    SỐ 662/3 SƯ VẠN HẠNH,<br>PHƯỜNG 12, QUẬN 10
                </p>
            </div>

        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../partials/application/AppFooter.php'; ?>
