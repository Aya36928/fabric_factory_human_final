<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-file-lines"></i> التقارير</h1>
        <p class="breadcrumb">مركز التقارير الخاص بإدارة المخزون والإنتاج في مصنع النسيج.</p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <h3>أنواع الأقمشة</h3>
        <div class="value"><?php echo format_number_value($inventoryCount); ?></div>
    </div>
    <div class="stat-card warning">
        <h3>المخزون المنخفض</h3>
        <div class="value"><?php echo format_number_value($lowStockCount); ?></div>
    </div>
    <div class="stat-card success">
        <h3>أوامر الإنتاج</h3>
        <div class="value"><?php echo format_number_value($productionOrdersCount); ?></div>
    </div>
    <div class="stat-card danger">
        <h3>سجلات المرتجعات</h3>
        <div class="value"><?php echo format_number_value($returnsCount); ?></div>
    </div>
</div>

<div class="chart-grid">
    <section class="chart-card">
        <div class="chart-card-head">
            <div>
                <h2>توزيع حركة المخزون</h2>
                <p>ملخص سريع لأنواع الحركات المسجلة في النظام.</p>
            </div>
            <span class="chart-pill">مباشر</span>
        </div>
        <div class="bar-chart-list">
            <?php if ($movementDistribution === []): ?>
                <p class="chart-empty">لا توجد بيانات كافية لعرض الرسم البياني.</p>
            <?php else: ?>
                <?php foreach ($movementDistribution as $row): ?>
                    <?php
                    $value = (int) $row['total'];
                    $width = max(8, (int) round(($value / $maxMovementValue) * 100));
                    $label = $movementLabels[$row['movement_type']] ?? $row['movement_type'];
                    ?>
                    <div class="bar-chart-row">
                        <div class="bar-chart-labels">
                            <span><?php echo h($label); ?></span>
                            <strong><?php echo format_number_value($value); ?></strong>
                        </div>
                        <div class="bar-chart-track">
                            <div class="bar-chart-fill" style="width: <?php echo $width; ?>%;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <section class="chart-card">
        <div class="chart-card-head">
            <div>
                <h2>حالة أوامر الإنتاج</h2>
                <p>عدد الأوامر في كل مرحلة تشغيلية.</p>
            </div>
            <span class="chart-pill">إنتاج</span>
        </div>
        <div class="bar-chart-list">
            <?php if ($productionStatusRows === []): ?>
                <p class="chart-empty">لا توجد أوامر إنتاج لعرضها حالياً.</p>
            <?php else: ?>
                <?php foreach ($productionStatusRows as $row): ?>
                    <?php
                    $value = (int) $row['total'];
                    $width = max(8, (int) round(($value / $maxProductionStatusValue) * 100));
                    $label = $productionStatusLabels[$row['status']] ?? $row['status'];
                    ?>
                    <div class="bar-chart-row">
                        <div class="bar-chart-labels">
                            <span><?php echo h($label); ?></span>
                            <strong><?php echo format_number_value($value); ?></strong>
                        </div>
                        <div class="bar-chart-track muted">
                            <div class="bar-chart-fill accent" style="width: <?php echo $width; ?>%;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <section class="chart-card">
        <div class="chart-card-head">
            <div>
                <h2>أعلى الأقمشة بالمخزون</h2>
                <p>أكثر الأصناف توفراً حالياً في المستودع.</p>
            </div>
            <span class="chart-pill">مخزون</span>
        </div>
        <div class="bar-chart-list">
            <?php if ($topFabrics === []): ?>
                <p class="chart-empty">لا توجد بيانات مخزون لعرضها.</p>
            <?php else: ?>
                <?php foreach ($topFabrics as $row): ?>
                    <?php $width = max(8, (int) round((((float) $row['quantity']) / $maxFabricQuantity) * 100)); ?>
                    <div class="bar-chart-row">
                        <div class="bar-chart-labels">
                            <span><?php echo h($row['name']); ?></span>
                            <strong><?php echo format_number_value($row['quantity'], 2); ?></strong>
                        </div>
                        <div class="bar-chart-track soft">
                            <div class="bar-chart-fill success" style="width: <?php echo $width; ?>%;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <section class="chart-card">
        <div class="chart-card-head">
            <div>
                <h2>اتجاه المرتجعات والهدر</h2>
                <p>مقارنة شهرية لآخر ستة أشهر.</p>
            </div>
            <span class="chart-pill">شهري</span>
        </div>
        <?php if ($monthlyRaw === []): ?>
            <p class="chart-empty">لا توجد بيانات زمنية كافية لعرض الاتجاهات.</p>
        <?php else: ?>
            <div class="trend-chart">
                <?php foreach ($monthlyRaw as $row): ?>
                    <?php
                    $returnsHeight = max(6, (int) round(((int) $row['returns_total'] / $maxMonthlyValue) * 100));
                    $wasteHeight = max(6, (int) round(((int) $row['waste_total'] / $maxMonthlyValue) * 100));
                    ?>
                    <div class="trend-group">
                        <div class="trend-columns">
                            <div class="trend-column returns" style="height: <?php echo $returnsHeight; ?>%;" title="مرتجعات: <?php echo (int) $row['returns_total']; ?>"></div>
                            <div class="trend-column waste" style="height: <?php echo $wasteHeight; ?>%;" title="هدر: <?php echo (int) $row['waste_total']; ?>"></div>
                        </div>
                        <div class="trend-label"><?php echo h($row['month_key']); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="trend-legend">
                <span><i class="legend-swatch returns"></i> المرتجعات</span>
                <span><i class="legend-swatch waste"></i> الهدر</span>
            </div>
        <?php endif; ?>
    </section>
</div>

<div class="card">
    <div class="reports-grid">
        <?php foreach ($reportCards as $card): ?>
            <article class="report-card">
                <div class="report-card-head">
                    <span class="report-badge"><i class="fas <?php echo h($card['icon']); ?>"></i></span>
                </div>
                <h3><?php echo h($card['title']); ?></h3>
                <p><?php echo h($card['description']); ?></p>
                <div class="btn-group">
                    <a href="<?php echo h($card['file']); ?>" class="btn btn-primary">
                        <i class="fas fa-eye"></i> عرض التقرير
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</div>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
