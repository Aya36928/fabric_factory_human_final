<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <h1>ترحيل كلمات المرور</h1>
</div>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i> <?php echo h($error); ?>
    </div>
<?php else: ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        تم تحديث <?php echo format_number_value($updated); ?> كلمة مرور إلى صيغة مشفرة. احذف هذا الملف بعد تشغيله مرة واحدة.
    </div>
<?php endif; ?>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
