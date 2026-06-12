<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <h1><i class="fas fa-link"></i> ربط الموردين بالأقمشة</h1>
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
        <h2>إضافة ربط جديد</h2>
    </div>

    <form method="POST" action="<?php echo h(PUBLIC_URL . '/inventory/fabric_suppliers.php'); ?>">
        <div class="form-row">
            <div class="form-group">
                <label for="supplier_id">المورد *</label>
                <select id="supplier_id" name="supplier_id" required>
                    <option value="">اختر مورد</option>
                    <?php foreach ($suppliers as $supplier): ?>
                        <option value="<?php echo (int) $supplier['supplier_id']; ?>" <?php echo (string) $supplier['supplier_id'] === (string) $formData['supplier_id'] ? 'selected' : ''; ?>>
                            <?php echo h($supplier['name']); ?>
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

        <div class="btn-group right">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-plus"></i> إضافة الربط
            </button>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <h2>الروابط الموجودة</h2>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>اسم المورد</th>
                    <th>اسم القماش</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($links as $link): ?>
                    <tr>
                        <td><?php echo h($link['supplier_name']); ?></td>
                        <td><?php echo h($link['fabric_name']); ?></td>
                        <td>
                            <a href="<?php echo h(PUBLIC_URL . '/inventory/fabric_suppliers.php?delete_supplier=' . (int) $link['supplier_id'] . '&delete_fabric=' . (int) $link['fabric_id']); ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('هل تريد حذف هذا الربط؟')">
                                <i class="fas fa-trash"></i> حذف
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
