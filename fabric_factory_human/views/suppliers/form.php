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
                <label for="name">اسم المورد *</label>
                <input type="text" id="name" name="name" required value="<?php echo h($formData['name']); ?>">
            </div>

            <div class="form-group">
                <label for="contact">رقم الهاتف *</label>
                <input type="text" id="contact" name="contact" required value="<?php echo h($formData['contact']); ?>">
            </div>
        </div>

        <div class="form-row full">
            <div class="form-group">
                <label for="address">العنوان *</label>
                <input type="text" id="address" name="address" required value="<?php echo h($formData['address']); ?>">
            </div>
        </div>

        <div class="form-row full">
            <div class="form-group">
                <label for="business_type">نوع النشاط *</label>
                <input type="text" id="business_type" name="business_type" required value="<?php echo h($formData['business_type']); ?>">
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
