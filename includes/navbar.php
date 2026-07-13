<?php
$current_page = basename($_SERVER['PHP_SELF']);
$menus = getMenus();
$cart_count = getCartCount();
$is_logged_in = isLoggedIn();
$is_admin = isAdmin();
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/shool/index.php">
            <i class="fas fa-store"></i> فروشگاه
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" href="/shool/index.php">
                        <i class="fas fa-home"></i> خانه
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'products.php' ? 'active' : ''; ?>" href="/shool/products.php">
                        <i class="fas fa-box"></i> محصولات
                    </a>
                </li>
                <?php foreach($menus as $menu): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="menu-<?php echo $menu['id']; ?>" role="button" data-bs-toggle="dropdown">
                        <?php echo $menu['name']; ?>
                    </a>
                    <ul class="dropdown-menu">
                        <?php 
                        $submenus = getSubMenus($menu['id']);
                        foreach($submenus as $submenu): 
                        ?>
                        <li><a class="dropdown-item" href="/shool/<?php echo $submenu['link']; ?>"><?php echo $submenu['name']; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <?php endforeach; ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'about.php' ? 'active' : ''; ?>" href="/shool/about.php">
                        <i class="fas fa-info-circle"></i> درباره ما
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'contact.php' ? 'active' : ''; ?>" href="/shool/contact.php">
                        <i class="fas fa-envelope"></i> تماس با ما
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link position-relative" href="/shool/cart.php">
                        <i class="fas fa-shopping-cart"></i>
                        <?php if($cart_count > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?php echo $cart_count; ?>
                        </span>
                        <?php endif; ?>
                    </a>
                </li>
                
                <?php if($is_logged_in): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user"></i> حساب کاربری
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/shool/user/dashboard.php"><i class="fas fa-tachometer-alt"></i> داشبورد</a></li>
                        <li><a class="dropdown-item" href="/shool/user/profile.php"><i class="fas fa-edit"></i> ویرایش مشخصات</a></li>
                        <li><a class="dropdown-item" href="/shool/user/products.php"><i class="fas fa-box"></i> محصولات من</a></li>
                        <li><a class="dropdown-item" href="/shool/user/transactions.php"><i class="fas fa-receipt"></i> تراکنش‌ها</a></li>
                        <?php if($is_admin): ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="/shool/admin/dashboard.php"><i class="fas fa-shield-alt"></i> پنل مدیریت</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="/shool/logout.php"><i class="fas fa-sign-out-alt"></i> خروج</a></li>
                    </ul>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'login.php' ? 'active' : ''; ?>" href="/shool/login.php">
                        <i class="fas fa-sign-in-alt"></i> ورود
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'register.php' ? 'active' : ''; ?>" href="/shool/register.php">
                        <i class="fas fa-user-plus"></i> ثبت‌نام
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>