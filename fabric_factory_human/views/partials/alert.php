<?php if (!empty($message ?? '')): ?>
    <div class="alert alert-<?php echo h($type ?? 'info'); ?>">
        <?php echo h($message); ?>
    </div>
<?php endif; ?>
