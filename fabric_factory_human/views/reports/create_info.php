<?php require_once VIEWS_PATH . '/layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-wand-magic-sparkles"></i> آلية توليد التقارير</h1>
        <p class="breadcrumb">هذه الصفحة تشرح كيف يتم إنشاء التقارير تلقائياً من بنية قاعدة البيانات.</p>
    </div>
    <a href="<?php echo PUBLIC_URL; ?>/reports/index.php" class="btn btn-primary">
        <i class="fas fa-arrow-left"></i> العودة إلى التقارير
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-diagram-project"></i> كيف يعمل النظام؟</h2>
    </div>
    <div class="notes-list">
        <div class="note-item">يقرأ النظام جميع الجداول والأعمدة من <code>information_schema</code> عند فتح صفحة التقارير.</div>
        <div class="note-item">يكتشف الحقول الرقمية مثل <code>amount</code> و<code>quantity</code> ويستخدمها في الإجماليات والملخصات.</div>
        <div class="note-item">يكتشف الحقول الزمنية مثل <code>date</code> و<code>created_at</code> لتفعيل فلاتر التاريخ وتقارير الخط الزمني.</div>
        <div class="note-item">يحاول فهم العلاقات من المفاتيح الخارجية أو من أسماء الحقول مثل <code>user_id</code> و<code>supplier_id</code>.</div>
        <div class="note-item">ينشئ تلقائياً تقارير تفصيلية، وتقارير مجمعة زمنياً، وتقارير مجمعة حسب المستخدم أو الحالة أو المورد عندما تكون البيانات مناسبة.</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-code"></i> مثال عملي</h2>
    </div>
    <pre class="code-block"><code>$engine = new ReportEngine($conn);
$reports = $engine->getAvailableReports();
$reportData = $engine->executeReport($reports[0]['id'], [
    'start_date' => '2026-01-01',
    'end_date' => '2026-12-31',
]);</code></pre>
</div>

<?php require_once VIEWS_PATH . '/layout/footer.php'; ?>
