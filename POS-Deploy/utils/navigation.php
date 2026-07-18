<?php
    $currentPage = basename($_SERVER['PHP_SELF']);
?>
<link rel="stylesheet" href="css/utils/navigation.css<?php echo "?".time()?>">
<section class="sidebar">
    <div class="nav-sidebar-button-container">
        <ul>
            <li><a href="dashboard.php" class="<?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>" aria-disabled="true" role="link">
                <svg viewBox="0 0 24 24"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Dashboard
            </a></li>
            <li class="product-management-disabler"><a href="product.management.php" class="<?php echo ($currentPage == 'product.management.php') ? 'active' : ''; ?>" aria-disabled="true" role="link">
                <svg viewBox="0 0 24 24"><line x1="16.5" y1="9.4" x2="7.5" y2="4.21"/><polygon points="12 22.08 12 12 3 6.92 3 17.08 12 22.08"/><polygon points="12 12 21 6.92 21 17.08 12 22.08"/><polygon points="12 2 21 6.92 12 12 3 6.92 12 2"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                Inventory
            </a></li>
            <li><a href="pos.php" class="<?php echo ($currentPage == 'pos.php') ? 'active' : ''; ?>" aria-disabled="true" role="link">
                <svg viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                POS
            </a></li>
            <li><a href="employee.management.php" class="<?php echo ($currentPage == 'employee.management.php') ? 'active' : ''; ?>" aria-disabled="true" role="link">
                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                Employee
            </a></li>
            <li><a href="logs.history.php" class="<?php echo ($currentPage == 'logs.history.php') ? 'active' : ''; ?>" aria-disabled="true" role="link">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Logs & History
            </a></li>
            <li><a href="logout.php" aria-disabled="true" role="link">
                <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Log Out
            </a></li>
        </ul>
    </div>
</section>