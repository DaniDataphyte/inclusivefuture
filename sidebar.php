<?php
/**
 * Sidebar template.
 *
 * @package InclusiveFuture
 */

if (! is_active_sidebar('sidebar-1')) {
    return;
}
?>
<aside class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <?php dynamic_sidebar('sidebar-1'); ?>
</aside>
