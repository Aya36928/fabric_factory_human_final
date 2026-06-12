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
                <label for="line_id">خط الإنتاج *</label>
                <select id="line_id" name="line_id" required>
                    <option value="">اختر خط إنتاج</option>
                    <?php foreach ($productionLines as $line): ?>
                        <option value="<?php echo (int) $line['line_id']; ?>" <?php echo (string) $line['line_id'] === (string) $formData['line_id'] ? 'selected' : ''; ?>>
                            <?php echo h($line['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="fabric_id">القماش *</label>
                <select id="fabric_id" name="fabric_id" required>
                    <option value="">اختر قماش</option>
                    <?php foreach ($fabrics as $fabric): ?>
                        <option value="<?php echo (int) $fabric['fabric_id']; ?>" <?php echo (string) $fabric['fabric_id'] === (string) $formData['fabric_id'] ? 'selected' : ''; ?>>
                            <?php echo h($fabric['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="quantity">الكمية *</label>
                <input type="number" id="quantity" name="quantity" min="1" required value="<?php echo h((string) $formData['quantity']); ?>">
            </div>

            <div class="form-group">
                <label for="start_date">تاريخ البدء *</label>
                <input type="datetime-local" id="start_date" name="start_date" required value="<?php echo h(format_datetime_local($formData['start_date'])); ?>">
            </div>
        </div>

        <div class="form-row full">
            <div class="form-group">
                <label for="end_date">تاريخ الانتهاء</label>
                <input type="datetime-local" id="end_date" name="end_date" value="<?php echo h(format_datetime_local($formData['end_date'])); ?>">
            </div>
        </div>

        <div class="form-row full">
            <div class="form-group">
                <label for="status">الحالة</label>
                <select id="status" name="status">
                    <option value="pending" <?php echo $formData['status'] === 'pending' ? 'selected' : ''; ?>>قيد الانتظار</option>
                    <option value="in_progress" <?php echo $formData['status'] === 'in_progress' ? 'selected' : ''; ?>>جارٍ التنفيذ</option>
                    <option value="completed" <?php echo $formData['status'] === 'completed' ? 'selected' : ''; ?>>مكتمل</option>
                    <option value="cancelled" <?php echo $formData['status'] === 'cancelled' ? 'selected' : ''; ?>>ملغى</option>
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
