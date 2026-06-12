<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="<?php echo h($headingIcon); ?>"></i> <?php echo h($headingTitle); ?></h1>
    </div>
    <a href="<?php echo h($backUrl); ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-right"></i> العودة
    </a>
</div>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i> <?php echo h($error); ?>
    </div>
<?php endif; ?>

<div class="card">
    <form method="POST" action="<?php echo h($formAction); ?>">
        <div class="form-row">
            <div class="form-group">
                <label for="name">اسم المستخدم *</label>
                <input type="text" id="name" name="name" required value="<?php echo h($formData['name']); ?>">
            </div>

            <div class="form-group">
                <label for="email">البريد الإلكتروني *</label>
                <input type="email" id="email" name="email" required value="<?php echo h($formData['email']); ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="password">كلمة المرور<?php echo $submitLabel === 'حفظ' ? ' *' : ' الجديدة'; ?></label>
                <input type="password" id="password" name="password" <?php echo $submitLabel === 'حفظ' ? 'required' : ''; ?>>
            </div>

            <div class="form-group">
                <label for="role">الدور *</label>
                <select id="role" name="role" required>
                    <option value="">اختر الدور</option>
                    <option value="Administrator" <?php echo $formData['role'] === 'Administrator' ? 'selected' : ''; ?>>مدير</option>
                    <option value="FactoryManager" <?php echo $formData['role'] === 'FactoryManager' ? 'selected' : ''; ?>>مدير مصنع</option>
                    <option value="DeputyManager" <?php echo $formData['role'] === 'DeputyManager' ? 'selected' : ''; ?>>نائب مدير</option>
                    <option value="Accountant" <?php echo $formData['role'] === 'Accountant' ? 'selected' : ''; ?>>محاسب</option>
                </select>
            </div>
        </div>

        <div class="btn-group right">
            <a href="<?php echo h($backUrl); ?>" class="btn btn-secondary">
                <i class="fas fa-times"></i> إلغاء
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> <?php echo h($submitLabel); ?>
            </button>
        </div>
    </form>
</div>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
