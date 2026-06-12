<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-plus"></i> إضافة حركة مخزون جديدة</h1>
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
                <label for="fabric_id">القماش *</label>
                <select id="fabric_id" name="fabric_id" required>
                    <option value="">اختر قماش</option>
                    <?php foreach ($fabrics as $fabric): ?>
                        <option value="<?php echo (int) $fabric['fabric_id']; ?>" <?php echo (string) $fabric['fabric_id'] === (string) $formData['fabric_id'] ? 'selected' : ''; ?>>
                            <?php echo h($fabric['name']); ?> (الكمية: <?php echo format_number_value($fabric['quantity']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="type">نوع الحركة *</label>
                <select id="type" name="type" required>
                    <option value="">اختر النوع</option>
                    <option value="IN" <?php echo $formData['type'] === 'IN' ? 'selected' : ''; ?>>إدخال (IN)</option>
                    <option value="OUT" <?php echo $formData['type'] === 'OUT' ? 'selected' : ''; ?>>إخراج (OUT)</option>
                    <option value="WASTE" <?php echo $formData['type'] === 'WASTE' ? 'selected' : ''; ?>>هدر (WASTE)</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="quantity">الكمية *</label>
                <input type="number" id="quantity" name="quantity" min="1" required value="<?php echo h($formData['quantity']); ?>">
            </div>

            <div class="form-group">
                <label for="date">التاريخ والوقت *</label>
                <input type="datetime-local" id="date" name="date" required value="<?php echo h($formData['date']); ?>">
            </div>
        </div>

        <div class="form-row full">
            <div class="form-group">
                <label for="note">التفاصيل</label>
                <textarea id="note" name="note" rows="4"><?php echo h($formData['note']); ?></textarea>
            </div>
        </div>

        <div class="btn-group right">
            <a href="<?php echo h($backUrl); ?>" class="btn btn-secondary">
                <i class="fas fa-times"></i> إلغاء
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> حفظ
            </button>
        </div>
    </form>
</div>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
