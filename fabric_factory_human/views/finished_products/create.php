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
                <label for="name">اسم المنتج *</label>
                <input type="text" id="name" name="name" required value="<?php echo h($formData['name']); ?>">
            </div>

            <div class="form-group">
                <label for="quantity">الكمية *</label>
                <input type="number" id="quantity" name="quantity" min="1" required value="<?php echo h((string) $formData['quantity']); ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="order_id">أمر الإنتاج *</label>
                <select id="order_id" name="order_id" required>
                    <option value="">اختر أمر إنتاج</option>
                    <?php foreach ($orders as $order): ?>
                        <option value="<?php echo (int) $order['order_id']; ?>" <?php echo (string) $order['order_id'] === (string) $formData['order_id'] ? 'selected' : ''; ?>>
                            #<?php echo (int) $order['order_id']; ?> - <?php echo h($order['fabric_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="production_date">تاريخ الإنتاج</label>
                <input type="date" id="production_date" name="production_date" value="<?php echo h($formData['production_date']); ?>">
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
