<?php 
$page_title = "Đổi mật khẩu - Escape Room";
require_once __DIR__ . '/../partials/application/AppHeader.php'; 
?>
<div class="flex-1 flex items-center justify-center w-full bg-background p-4">
    <!-- Card Container -->
    <div class="w-full max-w-sm rounded-xl border border-border bg-card text-card-foreground shadow-sm">
        
        <!-- Card Header -->
        <div class="flex flex-col space-y-1.5 p-6 pb-4">
            <h3 class="font-semibold tracking-tight text-2xl text-center">Đổi mật khẩu</h3>
            <p class="text-sm text-muted-foreground text-center">
                Vui lòng nhập mật khẩu hiện tại và mật khẩu mới
            </p>
        </div>

        <!-- Card Content -->
        <div class="p-6 pt-0">
            <!-- Messages -->
            <?php if (isset($error) && !empty($error)): ?>
                <div class="mb-4 rounded-md bg-destructive/15 p-3 text-sm text-destructive flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if (isset($success) && !empty($success)): ?>
                <div class="mb-4 rounded-md bg-emerald-500/15 p-3 text-sm text-emerald-500 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form action="" method="POST" class="space-y-4">
                
                <!-- Old Password -->
                <div class="space-y-2">
                    <label for="old_password" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
                        Mật khẩu hiện tại
                    </label>
                    <input type="password" name="old_password" id="old_password" 
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50" 
                        placeholder="••••••••" required>
                </div>

                <!-- New Password -->
                <div class="space-y-2">
                    <label for="password" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
                        Mật khẩu mới
                    </label>
                    <input type="password" name="password" id="password" 
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50" 
                        placeholder="••••••••" required>
                </div>

                <!-- Confirm Password -->
                <div class="space-y-2">
                    <label for="confirm_password" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
                        Xác nhận mật khẩu mới
                    </label>
                    <input type="password" name="confirm_password" id="confirm_password" 
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50" 
                        placeholder="••••••••" required>
                </div>

                <!-- Submit -->
                <button type="submit" name="btn_reset" 
                    class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2 w-full mt-2">
                    Đổi mật khẩu
                </button>
            </form>
        </div>

        <!-- Card Footer -->
        <div class="flex items-center justify-center p-6 pt-0">
            <a href="/" class="text-sm font-medium text-muted-foreground hover:text-primary transition-colors flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Quay về trang chủ
            </a>
        </div>
        
    </div>
</div>
<?php require_once __DIR__ . '/../partials/application/AppFooter.php'; ?>
