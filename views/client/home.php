<?php 
$page_title = "Trang chủ - Cõi Âm Escape Room";
require_once __DIR__ . '/../partials/application/AppHeader.php'; 
?>



<!-- Splash Screen Intro -->
<div id="splash-screen" class="fixed inset-0 z-[100] bg-black flex flex-col items-center justify-center transition-opacity duration-[1200ms] opacity-100">
    <img src="/public/img/dc50a8f6-0cdd-49ae-b70f-55a440797dd7.jpg" alt="Escape Room Logo" class="w-64 md:w-96 opacity-0 transition-opacity duration-[1000ms] ease-in-out" id="splash-logo">
</div>

<!-- Navigation -->
<nav id="mainNav" class="absolute top-0 left-0 w-full flex flex-col md:flex-row items-center justify-between p-4 z-50 bg-gradient-to-b from-black/80 to-transparent transition-opacity duration-[1500ms] opacity-0">
    <div class="bg-black p-2 rounded-xl shadow-[0_0_15px_rgba(255,0,0,0.4)] mb-4 md:mb-0">
        <img src="/public/img/dc50a8f6-0cdd-49ae-b70f-55a440797dd7.jpg" alt="Logo" class="h-10 md:h-16 object-contain">
    </div>
    
    <div class="flex flex-wrap justify-center items-center gap-2 md:gap-4">
        <!-- Placeholder for Rooms link -->
        <a href="#rooms" class="px-3 py-2 md:px-5 md:py-2 border border-[#8b0000] text-[#ff0000] hover:bg-[#8b0000] hover:text-white transition-colors text-xs md:text-base font-bold uppercase tracking-wider">PHÒNG CHƠI</a>
        
        <!-- Placeholder for Pricing link -->
        <a href="/views/room/bang_gia.php" class="px-3 py-2 md:px-5 md:py-2 border border-[#8b0000] text-[#ff0000] hover:bg-[#8b0000] hover:text-white transition-colors text-xs md:text-base font-bold uppercase tracking-wider">BẢNG GIÁ</a>
        
        <!-- Placeholder for Booking link -->
        <a href="/views/room/booking.php" class="px-3 py-2 md:px-5 md:py-2 border border-[#8b0000] text-[#ff0000] hover:bg-[#8b0000] hover:text-white transition-colors text-xs md:text-base font-bold uppercase tracking-wider">ĐẶT PHÒNG</a>
        
        <div class="h-6 w-[1px] bg-[#8b0000]/50 mx-1 hidden md:block"></div>

        <a href="/views/auth/login.php" class="px-3 py-2 md:px-5 md:py-2 border border-[#8b0000] text-[#ff0000] hover:bg-[#8b0000] hover:text-white transition-colors text-xs md:text-base font-bold">ĐĂNG NHẬP</a>
        <a href="/views/auth/register.php" class="px-3 py-2 md:px-5 md:py-2 bg-[#8b0000] text-white hover:bg-[#550000] transition-colors font-bold text-xs md:text-base">ĐĂNG KÝ</a>
    </div>
</nav>

<!-- Hero Section -->
<section id="hero-section" class="h-screen w-full flex flex-col items-center justify-center text-center p-4 relative bg-cover bg-center bg-no-repeat transition-opacity duration-[1500ms] ease-in-out opacity-0"
style="background-image: url('/public/img/3016dd4f-16c8-4510-899f-32b6033fb73a.jpg');">

    <div class="absolute inset-0 bg-black/60"></div>

    <div class="relative z-10 flex flex-col items-center justify-center mt-10 px-4 w-full">
        <h2 id="slogan" class="text-3xl md:text-5xl lg:text-7xl text-[#ff0000] tracking-widest uppercase mb-16 opacity-0 translate-y-10 text-center"
            style="font-family: 'Nosifer', cursive; text-shadow: 0 0 20px rgba(255,0,0,0.9), 0 0 40px rgba(139,0,0,0.8), 2px 2px 5px rgba(0,0,0,0.9);">
            Trải nghiệm vượt xa điện ảnh
        </h2>
        
        <button id="showRoomsBtn" class="px-10 py-5 border-2 border-[#ff0000] text-[#ff0000] bg-black/60 hover:bg-[#8b0000] hover:text-white transition-all duration-500 text-xl md:text-2xl font-bold tracking-[0.2em] uppercase shadow-[0_0_15px_rgba(255,0,0,0.5)] hover:shadow-[0_0_25px_rgba(255,0,0,0.8)] opacity-0">
            PHÒNG CHƠI
        </button>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-24 bg-black flex justify-center px-4 relative overflow-hidden">
    <!-- Subtle Background Element -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-red-900/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-4xl w-full text-center relative z-10">
        <h2 class="text-white text-xs md:text-sm font-bold tracking-[0.5em] uppercase mb-10 border-b border-red-600/30 pb-4 inline-block">BẢN SẮC CÕI ÂM</h2>
        <p class="text-white text-xl md:text-2xl lg:text-3xl leading-relaxed uppercase tracking-[0.2em] italic" style="font-family: 'Nosifer', cursive; text-shadow: 0 0 15px rgba(255,255,255,0.1);">
            "Tham gia trò chơi, người chơi sẽ đóng vai là nhân vật có không gian và cốt truyện có sẵn với nhiều thử thách đầy kịch tính."
        </p>
    </div>
</section>

<!-- Rooms -->
<section id="rooms" class="py-20 px-4 md:px-12 bg-[#0a0a0a] border-t border-[#111]" style="display: none;">
    <h2 class="creepy-subtext text-5xl text-center mb-16 text-white">4 CĂN PHÒNG TỬ THẦN</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 max-w-7xl mx-auto">

        <!-- ROOM TEMPLATE -->
        <?php
        $rooms = [
            ["BỆNH VIỆN BỎ HOANG", "/views/room/bh.php", "Screenshot%202026-04-24%20170302.png"],
            ["TẦNG HẦM MÁU", "/views/room/base.php", "Screenshot%202026-04-24%20170325.png"],
            ["KHÁCH SẠN THE SHINING", "/views/room/ch.php", "Screenshot%202026-04-24%20170311.png"],
            ["NGHĨA TRANG CEME", "/views/room/ceme.php", "Screenshot%202026-04-24%20170227.png"]
        ];

        foreach ($rooms as $room):
        ?>
        <a href="<?= $room[1] ?>" class="blood-border bg-black relative overflow-hidden group flex flex-col h-[500px] reveal-room opacity-0 translate-y-10 transition-all duration-1000 ease-out">
            
            <div class="absolute inset-0 bg-cover bg-center transition-all duration-1000 group-hover:scale-110 opacity-60 group-hover:opacity-100 grayscale group-hover:grayscale-0"
            style="background-image: url('/public/img/<?= $room[2] ?>');"></div>

            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/80 to-transparent"></div>

            <div class="relative z-10 flex flex-col justify-end h-full p-6 text-left">
                <h3 class="creepy-subtext text-4xl mb-6 text-white group-hover:text-[#ff0000] transition-colors duration-500 text-center">
                    <?= $room[0] ?>
                </h3>

                <div class="w-full py-3 border border-white bg-black/50 text-white text-center font-bold tracking-widest text-lg">
                    XEM CHI TIẾT PHÒNG
                </div>
            </div>

        </a>
        <?php endforeach; ?>

    </div>
</section>

<?php require_once __DIR__ . '/../partials/application/AppFooter.php'; ?>

<!-- JS -->
<script>
document.addEventListener("DOMContentLoaded", function() {

    const splashScreen = document.getElementById('splash-screen');
    const splashLogo = document.getElementById('splash-logo');

    const hero = document.getElementById('hero-section');
    const nav = document.getElementById('mainNav');
    const slogan = document.getElementById('slogan');
    const btn = document.getElementById('showRoomsBtn');
    const roomsSection = document.getElementById('rooms');

    // 1. Splash Screen Animation
    setTimeout(() => {
        // Hiện logo lên giữa màn hình đen
        splashLogo?.classList.remove('opacity-0');
        splashLogo?.classList.add('opacity-100');

        // 2. Sau một khoảng thời gian, làm mờ LOGO trước (giữ màn hình đen)
        setTimeout(() => {
            if (splashLogo) {
                splashLogo.style.opacity = '0';
            }

            // 3. Sau khi logo mờ hẳn, bắt đầu làm mờ MÀN HÌNH ĐEN và hiện TRANG CHÍNH
            setTimeout(() => {
                splashScreen.style.opacity = '0';
                
                // Bắt đầu hiện Hero + Nav ngay lúc này để tạo hiệu ứng chồng lớp mượt mà
                hero?.classList.remove('opacity-0');
                hero?.classList.add('opacity-100');

                nav?.classList.remove('opacity-0');
                nav?.classList.add('opacity-100');

                // 4. Khi màn hình đen biến mất hoàn toàn, dọn dẹp và hiện chữ
                setTimeout(() => {
                    splashScreen.style.display = 'none';

                    setTimeout(() => {
                        if (slogan) {
                            slogan.style.transition = "all 2s ease";
                            slogan.style.opacity = "1";
                            slogan.style.transform = "translateY(0)";
                        }

                        if (btn) {
                            btn.style.transition = "opacity 2s ease";
                            btn.style.opacity = "1";
                        }
                    }, 500);

                }, 1200); // Trùng với duration-[1200ms] của splash-screen
            }, 1000); // Chờ logo mờ đi một chút
        }, 1500); // Logo hiển thị rõ trong 1.5s

    }, 100);

    // Show rooms
    btn?.addEventListener('click', function() {
        roomsSection.style.display = 'block';

        requestAnimationFrame(() => {
            roomsSection.scrollIntoView({ behavior: 'smooth' });
        });
    });

    // Reveal rooms animation
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.remove('opacity-0', 'translate-y-10');
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.reveal-room').forEach((room, index) => {
            room.style.transitionDelay = `${index * 150}ms`;
            observer.observe(room);
        });
    }

});
</script>