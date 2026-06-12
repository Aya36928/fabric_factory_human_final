<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <h1><i class="fas fa-cog"></i> إعدادات النظام</h1>
</div>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i> <?php echo h($error); ?>
    </div>
<?php endif; ?>

<?php if ($success !== ''): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?php echo h($success); ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-building"></i> معلومات المصنع</h2>
    </div>

    <form method="POST" id="settingsForm">
        <div class="form-row">
            <div class="form-group">
                <label for="factory_name">اسم المصنع *</label>
                <input type="text" id="factory_name" name="factory_name" required value="<?php echo h($settings['factory_name'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="factory_email">البريد الإلكتروني *</label>
                <input type="email" id="factory_email" name="factory_email" required value="<?php echo h($settings['factory_email'] ?? ''); ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="factory_phone">رقم الهاتف</label>
                <input type="text" id="factory_phone" name="factory_phone" value="<?php echo h($settings['factory_phone'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="factory_address">العنوان</label>
                <input type="text" id="factory_address" name="factory_address" value="<?php echo h($settings['factory_address'] ?? ''); ?>">
            </div>
        </div>

        <div class="btn-group right">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> حفظ الإعدادات
            </button>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-info-circle"></i> معلومات النظام</h2>
    </div>

    <table>
        <tr>
            <td><strong>إصدار النظام:</strong></td>
            <td><?php echo h($systemInfo['version']); ?></td>
        </tr>
        <tr>
            <td><strong>تاريخ التثبيت:</strong></td>
            <td><?php echo h($systemInfo['installed_at']); ?></td>
        </tr>
        <tr>
            <td><strong>عدد المستخدمين:</strong></td>
            <td><?php echo format_number_value($systemInfo['users_count']); ?></td>
        </tr>
        <tr>
            <td><strong>عدد الأقمشة:</strong></td>
            <td><?php echo format_number_value($systemInfo['fabrics_count']); ?></td>
        </tr>
        <tr>
            <td><strong>عدد الموردين:</strong></td>
            <td><?php echo format_number_value($systemInfo['suppliers_count']); ?></td>
        </tr>
        <tr>
            <td><strong>عدد خطوط الإنتاج:</strong></td>
            <td><?php echo format_number_value($systemInfo['production_lines_count']); ?></td>
        </tr>
    </table>
</div>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-database"></i> النسخ الاحتياطية</h2>
    </div>

    <p>يمكنك إنشاء نسخة احتياطية من قاعدة البيانات بالنقر على الزر أدناه.</p>

    <div class="btn-group">
        <button class="btn btn-primary" type="button" onclick="alert('سيتم إضافة وظيفة النسخ الاحتياطي قريباً')">
            <i class="fas fa-download"></i> إنشاء نسخة احتياطية
        </button>
    </div>
</div>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
