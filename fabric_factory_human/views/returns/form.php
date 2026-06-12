<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="<?php echo h($headingIcon); ?>"></i> <?php echo h($headingTitle); ?></h1>
    </div>
    <a href="<?php echo h($returnsBaseUrl . '/returns.php'); ?>" class="btn btn-secondary">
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
                <label for="fabric_id">القماش *</label>
                <select id="fabric_id" name="fabric_id" required>
                    <option value="">اختر قماش</option>
                    <?php foreach ($fabrics as $fabric): ?>
                        <option value="<?php echo (int) $fabric['fabric_id']; ?>" <?php echo (string) $fabric['fabric_id'] === (string) $formData['fabric_id'] ? 'selected' : ''; ?>>
                            <?php echo h($fabric['name']); ?> (المخزون الحالي: <?php echo format_number_value($fabric['quantity']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="quantity">الكمية *</label>
                <input type="number" id="quantity" name="quantity" min="1" required value="<?php echo h($formData['quantity']); ?>">
            </div>
        </div>

        <div class="form-row full">
            <div class="form-group">
                <label for="reason">السبب</label>
                <textarea id="reason" name="reason" rows="4"><?php echo h($formData['reason']); ?></textarea>
            </div>
        </div>

        <div class="form-row full">
            <div class="form-group">
                <label for="date">التاريخ *</label>
                <input type="date" id="date" name="date" required value="<?php echo h($formData['date']); ?>">
            </div>
        </div>

        <div class="btn-group right">
            <a href="<?php echo h($returnsBaseUrl . '/returns.php'); ?>" class="btn btn-secondary">
                <i class="fas fa-times"></i> إلغاء
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> <?php echo h($submitLabel); ?>
            </button>
        </div>
    </form>
</div>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
