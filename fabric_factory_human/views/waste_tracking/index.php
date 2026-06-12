<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-trash"></i> تتبع الهدر والفاقد</h1>
    </div>
    <a href="<?php echo h(PUBLIC_URL . '/inventory/add_waste.php'); ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> إضافة هدر
    </a>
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
    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="ابحث عن هدر...">
        <button class="btn btn-secondary" onclick="exportTableToCSV('wasteTable', 'waste_tracking.csv')">
            <i class="fas fa-download"></i> تصدير
        </button>
    </div>

    <div class="table-responsive">
        <table id="wasteTable">
            <thead>
                <tr>
                    <th>اسم القماش</th>
                    <th>الكمية المفقودة</th>
                    <th>السبب</th>
                    <th>التاريخ</th>
                    <th>المستخدم</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($wasteRecords as $record): ?>
                    <tr>
                        <td><?php echo h($record['fabric_name']); ?></td>
                        <td><span class="badge badge-danger"><?php echo format_number_value($record['quantity']); ?></span></td>
                        <td><?php echo h(trim((string) $record['note']) !== '' ? $record['note'] : '-'); ?></td>
                        <td><?php echo h(date('Y-m-d H:i', strtotime((string) $record['date']))); ?></td>
                        <td><?php echo h($record['user_name']); ?></td>
                        <td>
                            <a href="<?php echo h(PUBLIC_URL . '/inventory/waste_tracking.php?delete=' . (int) $record['movement_id']); ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('هل تريد حذف هذا السجل؟')">
                                <i class="fas fa-trash"></i> حذف
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-chart-bar"></i> إحصائيات الهدر</h2>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>اسم القماش</th>
                    <th>إجمالي الهدر</th>
                    <th>عدد المرات</th>
                    <th>النسبة المئوية</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($statistics as $stat): ?>
                    <tr>
                        <td><?php echo h($stat['name']); ?></td>
                        <td><?php echo format_number_value($stat['total_waste']); ?></td>
                        <td><?php echo format_number_value($stat['waste_count']); ?></td>
                        <td><?php echo h((string) $stat['percentage']); ?>%</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
filterTable('searchInput', 'wasteTable');
</script>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
