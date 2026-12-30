<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon">S</div>
        <div class="logo-text">
            <h3>Smart School</h3>
            <span>Management System</span>
        </div>
    </div>

    <div class="sidebar-section">Main Menu</div>
    <ul class="sidebar-menu">
        <li><a href="../dashboard.php" class="<?= ($active_menu ?? '') === 'dashboard' ? 'active' : '' ?>"><span class="menu-icon">⌂</span>Dashboard</a></li>
        <li><a href="../students/list.php" class="<?= ($active_menu ?? '') === 'students' ? 'active' : '' ?>"><span class="menu-icon">🎓</span>Students</a></li>
        <li><a href="../teachers/list.php" class="<?= ($active_menu ?? '') === 'teachers' ? 'active' : '' ?>"><span class="menu-icon">👨‍🏫</span>Teachers</a></li>
        <li><a href="../parents/list.php" class="<?= ($active_menu ?? '') === 'parents' ? 'active' : '' ?>"><span class="menu-icon">👨‍👩‍👧</span>Parents</a></li>
        <li><a href="../classes/list.php" class="<?= ($active_menu ?? '') === 'classes' ? 'active' : '' ?>"><span class="menu-icon">🏫</span>Classes</a></li>
        <li><a href="../subjects/list.php" class="<?= ($active_menu ?? '') === 'subjects' ? 'active' : '' ?>"><span class="menu-icon">📚</span>Subjects</a></li>
    </ul>

    <div class="sidebar-section">Communication</div>
    <ul class="sidebar-menu">
        <li><a href="../announcements/list.php" class="<?= ($active_menu ?? '') === 'announcements' ? 'active' : '' ?>"><span class="menu-icon">📢</span>Announcements</a></li>
        <li><a href="../notices/list.php" class="<?= ($active_menu ?? '') === 'notices' ? 'active' : '' ?>"><span class="menu-icon">🔔</span>Notices</a></li>
    </ul>

    <div class="sidebar-section">Reports</div>
    <ul class="sidebar-menu">
        <li><a href="../reports/student_report.php"><span class="menu-icon">📊</span>Student Report</a></li>
        <li><a href="../reports/attendance_report.php"><span class="menu-icon">📈</span>Attendance</a></li>
    </ul>

    <div class="sidebar-bottom">
        <ul class="sidebar-menu">
            <li><a href="../../auth/logout.php" class="logout-link"><span class="menu-icon">↪</span>Logout</a></li>
        </ul>
    </div>
</aside>
