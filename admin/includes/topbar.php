<header class="topbar">
    <div class="topbar-left">
        <button class="mobile-menu" type="button" onclick="toggleSidebar()">☰</button>
        <div class="page-title">
            <h2><?= htmlspecialchars($page_title ?? 'Admin') ?></h2>
            <p><?= htmlspecialchars($page_subtitle ?? 'Smart School Management System') ?></p>
        </div>
    </div>
    <div class="topbar-user">
        <div class="user-avatar">
            <?= htmlspecialchars(strtoupper(substr($_SESSION['fullname'] ?? 'A', 0, 1))) ?>
        </div>
        <div class="user-info">
            <strong><?= htmlspecialchars($_SESSION['fullname'] ?? 'Administrator') ?></strong>
            <span>Administrator</span>
        </div>
    </div>
</header>
