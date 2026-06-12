<aside class="sidebar">
    <div class="sidebar-header">
        <h2><?php echo h(APP_NAME); ?></h2>
        <p class="user-info">مرحباً: <?php echo h($_SESSION['user_name'] ?? ''); ?></p>
    </div>

    <nav class="sidebar-nav">
        <ul>
            <li><a href="<?php echo PUBLIC_URL; ?>/dashboard.php"><i class="fas fa-chart-line"></i> لوحة التحكم</a></li>

            <?php if (($_SESSION['user_role'] ?? '') === 'Administrator' || ($_SESSION['user_role'] ?? '') === 'FactoryManager'): ?>
            <li class="nav-section">إدارة المستخدمين</li>
            <li><a href="<?php echo PUBLIC_URL; ?>/users/index.php"><i class="fas fa-users"></i> عرض المستخدمين</a></li>
            <li><a href="<?php echo PUBLIC_URL; ?>/users/add.php"><i class="fas fa-user-plus"></i> إضافة مستخدم</a></li>
            <?php endif; ?>

            <li class="nav-section">إدارة المخزون</li>
            <li><a href="<?php echo PUBLIC_URL; ?>/inventory/fabrics.php"><i class="fas fa-box"></i> الأقمشة</a></li>
            <li><a href="<?php echo PUBLIC_URL; ?>/inventory/add_fabric.php"><i class="fas fa-plus"></i> إضافة قماش</a></li>
            <li><a href="<?php echo PUBLIC_URL; ?>/inventory/suppliers.php"><i class="fas fa-truck"></i> الموردين</a></li>
            <li><a href="<?php echo PUBLIC_URL; ?>/inventory/add_supplier.php"><i class="fas fa-plus"></i> إضافة مورد</a></li>
            <li><a href="<?php echo PUBLIC_URL; ?>/inventory/fabric_suppliers.php"><i class="fas fa-link"></i> ربط الموردين</a></li>
            <li><a href="<?php echo PUBLIC_URL; ?>/inventory/stock_movements.php"><i class="fas fa-arrows-alt"></i> حركة المخزون</a></li>
            <li><a href="<?php echo PUBLIC_URL; ?>/inventory/add_movement.php"><i class="fas fa-plus"></i> إضافة حركة</a></li>
            <li>
                <a href="<?php echo PUBLIC_URL; ?>/inventory/low_stock.php">
                    <i class="fas fa-triangle-exclamation"></i> المخزون المنخفض
                    <?php if ($globalLowStockCount > 0): ?>
                        <span class="nav-badge nav-badge-warning"><?php echo (int) $globalLowStockCount; ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <li class="nav-section">الإنتاج</li>
            <li><a href="<?php echo PUBLIC_URL; ?>/production/production_lines.php"><i class="fas fa-industry"></i> خطوط الإنتاج</a></li>
            <li><a href="<?php echo PUBLIC_URL; ?>/production/add_production_line.php"><i class="fas fa-plus"></i> إضافة خط</a></li>
            <li><a href="<?php echo PUBLIC_URL; ?>/production/production_orders.php"><i class="fas fa-list"></i> أوامر الإنتاج</a></li>
            <li><a href="<?php echo PUBLIC_URL; ?>/production/add_production_order.php"><i class="fas fa-plus"></i> إضافة أمر</a></li>
            <li><a href="<?php echo PUBLIC_URL; ?>/production/finished_products.php"><i class="fas fa-check"></i> المنتجات النهائية</a></li>
            <li><a href="<?php echo PUBLIC_URL; ?>/production/add_finished_product.php"><i class="fas fa-plus"></i> إضافة منتج</a></li>

            <li class="nav-section">التقارير والإحصائيات</li>
            <li><a href="<?php echo PUBLIC_URL; ?>/reports/index.php"><i class="fas fa-file-pdf"></i> التقارير</a></li>
            <li><a href="<?php echo PUBLIC_URL; ?>/reports/custom.php"><i class="fas fa-plus"></i> إنشاء تقرير</a></li>
            <li><a href="<?php echo PUBLIC_URL; ?>/inventory/waste_tracking.php"><i class="fas fa-trash"></i> تتبع الهدر</a></li>
            <li><a href="<?php echo PUBLIC_URL; ?>/inventory/add_waste.php"><i class="fas fa-plus"></i> إضافة هدر</a></li>
            <li><a href="<?php echo PUBLIC_URL; ?>/returns.php"><i class="fas fa-undo"></i> المرتجعات</a></li>
            <li><a href="<?php echo PUBLIC_URL; ?>/add_return.php"><i class="fas fa-plus"></i> إضافة مرتجع</a></li>
            <li>
                <a href="<?php echo PUBLIC_URL; ?>/notifications/index.php">
                    <i class="fas fa-bell"></i> التنبيهات
                    <?php if ($globalUnreadNotifications > 0): ?>
                        <span class="nav-badge"><?php echo (int) $globalUnreadNotifications; ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <?php if (($_SESSION['user_role'] ?? '') === 'Administrator'): ?>
            <li class="nav-section">الإعدادات</li>
            <li><a href="<?php echo PUBLIC_URL; ?>/settings.php"><i class="fas fa-cog"></i> إعدادات النظام</a></li>
            <?php endif; ?>

            <li class="nav-logout">
                <a href="<?php echo PUBLIC_URL; ?>/logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
            </li>
        </ul>
    </nav>
</aside>
