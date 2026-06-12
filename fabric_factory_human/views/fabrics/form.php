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
                <label for="name">اسم القماش *</label>
                <input type="text" id="name" name="name" required value="<?php echo h($formData['name']); ?>">
            </div>

            <div class="form-group">
                <label for="type">نوع القماش *</label>
                <input type="text" id="type" name="type" required value="<?php echo h($formData['type']); ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="quantity">الكمية الحالية</label>
                <input type="number" id="quantity" name="quantity" min="0" value="<?php echo h((string) $formData['quantity']); ?>">
            </div>

            <div class="form-group">
                <label for="unit_price">سعر الوحدة (شيكل) *</label>
                <input type="number" id="unit_price" name="unit_price" step="0.01" required value="<?php echo h((string) $formData['unit_price']); ?>">
            </div>
        </div>

        <div class="form-row full">
            <div class="form-group">
                <label for="minimum_quantity">الحد الأدنى للكمية</label>
                <input type="number" id="minimum_quantity" name="minimum_quantity" min="0" value="<?php echo h((string) $formData['minimum_quantity']); ?>">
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
