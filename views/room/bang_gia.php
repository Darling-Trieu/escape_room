<?php 
$page_title = "Bảng giá - Cõi Âm Escape Room";
require_once __DIR__ . '/../partials/application/AppHeader.php'; 
?>

<div class="relative min-h-screen w-full bg-black text-white overflow-x-hidden">
    <!-- Pure Black Background, No Noise/Gradients -->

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
            BẢNG GIÁ
        </h1>

        <p class="text-white mb-16 tracking-[0.4em] uppercase text-xs text-center font-light">
            GIÁ VÉ THEO TỪNG CHẾ ĐỘ TRẢ NGHIỆM
        </p>

        <!-- ================== PRICING CARDS ================== -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full max-w-6xl">

            <!-- Card 1: 1 Hour -->
            <div class="border border-white/20 p-10 bg-black flex flex-col items-center hover:border-red-600 transition-all duration-500 group">
                <h3 class="text-white text-xl font-light tracking-[0.3em] mb-8 uppercase">1 GIỜ TRẢ NGHIỆM</h3>
                <div class="space-y-6 w-full mb-10">
                    <div class="flex justify-between items-center border-b border-white/10 pb-4">
                        <span class="text-white/50 text-xs tracking-widest uppercase">Thứ 2 - Thứ 5</span>
                        <span class="text-2xl font-bold text-white">169K</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-white/10 pb-4">
                        <span class="text-white/50 text-xs tracking-widest uppercase">Thứ 6 - CN</span>
                        <span class="text-2xl font-bold text-white">189K</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-white/10 pb-4">
                        <span class="text-white/50 text-xs tracking-widest uppercase">Ngày Lễ</span>
                        <span class="text-2xl font-bold text-red-600">199K</span>
                    </div>
                </div>
                <div class="text-[10px] text-white/30 uppercase tracking-[0.2em] mb-8">Giá áp dụng cho 1 người</div>
                <a href="/views/room/booking.php" class="w-full py-4 border border-white text-white text-center font-bold tracking-[0.2em] hover:bg-white hover:text-black transition-all uppercase text-xs">Đặt Chỗ Ngay</a>
            </div>

            <!-- Card 2: 2 Hour Combo -->
            <div class="border-2 border-red-600 p-10 bg-black flex flex-col items-center relative shadow-[0_0_30px_rgba(255,0,0,0.1)]">
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-red-600 px-6 py-1 text-[10px] font-bold uppercase tracking-[0.3em] text-white">SIÊU TIẾT KIỆM</div>
                <h3 class="text-red-600 text-xl font-bold tracking-[0.3em] mb-8 uppercase">COMBO 2 TIẾNG</h3>
                <div class="space-y-6 w-full mb-10">
                    <div class="flex justify-between items-center border-b border-white/10 pb-4">
                        <span class="text-white/50 text-xs tracking-widest uppercase">Thứ 2 - CN</span>
                        <span class="text-3xl font-bold text-white">269K</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-white/10 pb-4">
                        <span class="text-white/50 text-xs tracking-widest uppercase">Ngày Lễ</span>
                        <span class="text-3xl font-bold text-red-600">289K</span>
                    </div>
                </div>
                <div class="text-[10px] text-white/30 uppercase tracking-[0.2em] mb-8 italic">Phổ biến cho nhóm muốn phá đảo</div>
                <a href="/views/room/booking.php" class="w-full py-4 bg-red-600 text-white text-center font-bold tracking-[0.2em] hover:bg-white hover:text-black hover:border-white transition-all uppercase text-xs border border-red-600">Đặt Chỗ Ngay</a>
            </div>

            <!-- Card 3: Modes -->
            <div class="border border-white/20 p-10 bg-black flex flex-col items-center hover:border-white transition-all duration-500">
                <h3 class="text-white text-xl font-light tracking-[0.3em] mb-8 uppercase">CHẾ ĐỘ CHƠI</h3>
                <div class="space-y-8 w-full">
                    <div class="text-center">
                        <div class="text-white font-bold tracking-widest mb-2 text-sm">13+ EXPERIENCE</div>
                        <div class="text-white/40 text-[10px] tracking-widest">KHÔNG NHÂN VẬT PHỤ • KHÔNG HIỆU ỨNG</div>
                    </div>
                    <div class="border-t border-white/10 w-full"></div>
                    <div class="text-center">
                        <div class="text-red-600 font-bold tracking-widest mb-2 text-sm">18+ FULL HORROR</div>
                        <div class="text-white/40 text-[10px] tracking-widest uppercase">NHÂN VẬT PHỤ • HIỆU ỨNG TỐI ĐA</div>
                    </div>
                </div>
                <div class="mt-auto pt-10 w-full text-center">
                    <p class="text-white/30 text-[9px] uppercase tracking-[0.2em] leading-relaxed">
                        Mọi chế độ đều được hỗ trợ gợi ý<br>tận tình từ quản trò
                    </p>
                </div>
            </div>

        </div>

        <!-- NOTE -->
        <div class="mt-24 border-2 border-red-600 p-10 max-w-6xl w-full bg-black relative">
            <!-- Floating Title -->
            <div class="absolute -top-4 left-8 bg-red-600 px-4 py-1 text-xs font-bold uppercase tracking-[0.3em] text-white">
                QUY ĐỊNH CHUNG
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="flex items-start">
                    <span class="text-red-600 text-2xl mr-4 mt-[-4px]">†</span>
                    <p class="text-white text-xs tracking-[0.15em] uppercase leading-relaxed font-bold">
                        ÁP DỤNG GIÁ THEO TỪNG KHUNG NGÀY CỐ ĐỊNH TRÊN HỆ THỐNG.
                    </p>
                </div>
                <div class="flex items-start">
                    <span class="text-red-600 text-2xl mr-4 mt-[-4px]">†</span>
                    <p class="text-white text-xs tracking-[0.15em] uppercase leading-relaxed font-bold">
                        VUI LÒNG ĐẾN TRƯỚC 15 PHÚT ĐỂ LÀM THỦ TỤC VÀ NHẬN PHÒNG.
                    </p>
                </div>
                <div class="flex items-start">
                    <span class="text-red-600 text-2xl mr-4 mt-[-4px]">†</span>
                    <p class="text-white text-xs tracking-[0.15em] uppercase leading-relaxed font-bold">
                        BẮT BUỘC ĐẶT CỌC TRƯỚC ĐỂ ĐƯỢC GIỮ SUẤT CHƠI CHÍNH THỨC.
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../partials/application/AppFooter.php'; ?>