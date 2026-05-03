<?php 
$page_title = "Đăng nhập - Escape Room";
require_once __DIR__ . '/../partials/application/AppHeader.php'; 
?>
<div class="flex-1 flex items-center justify-center w-full bg-background p-4">
    <!-- Card Container -->
    <div class="w-full max-w-sm rounded-xl border border-border bg-card text-card-foreground shadow-sm">
        
        <!-- Card Header -->
        <div class="flex flex-col space-y-1.5 p-6 pb-4">
            <h3 class="font-semibold tracking-tight text-2xl text-center">Đăng nhập</h3>
            <p class="text-sm text-muted-foreground text-center">
                Nhập email của bạn để tiếp tục
            </p>
        </div>

        <!-- Card Content -->
        <div class="p-6 pt-0">
            <!-- Error Message Alert -->
            <?php if (isset($error) && !empty($error)): ?>
                <div class="mb-4 rounded-md bg-destructive/15 p-3 text-sm text-destructive flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form action="" method="POST" class="space-y-4">
                
                <!-- Email -->
                <div class="space-y-2">
                    <label for="email" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
                        Email
                    </label>
                    <input type="email" name="email" id="email" 
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50" 
                        placeholder="admin@escaperoom.com" required>
                </div>

                <!-- Password -->
                <div class="space-y-2">
                    <label for="password" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
                        Mật khẩu
                    </label>
                    <input type="password" name="password" id="password" 
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50" 
                        placeholder="••••••••" required>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center space-x-2">
                    <input type="checkbox" name="remember" id="remember" 
                        class="peer h-4 w-4 shrink-0 rounded-sm border border-primary ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 text-primary accent-primary cursor-pointer">
                    <label for="remember" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70 cursor-pointer">
                        Ghi nhớ đăng nhập
                    </label>
                </div>

                <!-- Submit -->
                <button type="submit" name="btn_login" 
                    class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2 w-full mt-2">
                    Đăng nhập
                </button>
            </form>
        </div>

        <!-- Card Footer -->
        <div class="flex flex-col items-center justify-center space-y-3 p-6 pt-0">
            <a href="forgot.php" class="text-sm font-medium text-primary hover:underline text-center">
                Bạn quên mật khẩu?
            </a>
            <p class="text-sm text-muted-foreground text-center">
                Chưa có tài khoản? 
                <a href="register.php" class="text-primary font-medium hover:underline">
                    Đăng ký
                </a>
            </p>
        </div>
        
    </div>
</div>
<?php require_once __DIR__ . '/../partials/application/AppFooter.php'; ?>
