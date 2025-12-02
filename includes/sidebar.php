<?php
// Determine active page
$currentPage = $_GET['page'] ?? 'home';
?>

<div id="sidebar-overlay" onclick="toggleSidebar()" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 99;"></div>

<aside class="sidebar" id="sidebar">
    
    <button onclick="toggleSidebar()" class="mobile-close-btn" style="display: none; position: absolute; top: 10px; right: 15px; background: none; border: none; color: white; font-size: 20px; cursor: pointer;">✕</button>

    <div class="sidebar-logo" style="display: flex; flex-direction: column; align-items: center; padding: 15px 0;">
        <div class="logos-container" style="display: flex; justify-content: center; align-items: center; gap: 10px; margin-bottom: 10px; width: 100%;">
            <img src="images/uns.png" alt="UNS" style="width: 40px; height: auto; object-fit: contain;">
            <img src="images/logo-hmte.png" alt="HMTE" style="width: 45px; height: auto; object-fit: contain;">
            <img src="images/elsemar.png" alt="El Semar" style="width: 40px; height: auto; object-fit: contain;">
        </div>
        <div class="logo-text" style="text-align: center;">Heart Beat Tracker</div>
    </div>
    
    <nav class="nav-menu">
        <a href="dashboard.php?page=home" class="nav-item <?php echo $currentPage === 'home' ? 'active' : ''; ?>">
            <span class="nav-item-icon"></span> Home
        </a>
        <a href="dashboard.php?page=realtime" class="nav-item <?php echo $currentPage === 'realtime' ? 'active' : ''; ?>">
            <span class="nav-item-icon"></span> Real-time Monitor
        </a>
        <a href="dashboard.php?page=weekly" class="nav-item <?php echo $currentPage === 'weekly' ? 'active' : ''; ?>">
            <span class="nav-item-icon"></span> Weekly Data
        </a>
        <a href="dashboard.php?page=report" class="nav-item <?php echo $currentPage === 'report' ? 'active' : ''; ?>">
            <span class="nav-item-icon"></span> Medical Report
        </a>
        <a href="dashboard.php?page=export" class="nav-item <?php echo $currentPage === 'export' ? 'active' : ''; ?>">
            <span class="nav-item-icon"></span> Export Data
        </a>

        <a href="#" onclick="logout()" class="nav-item mobile-logout" style="display: none; color: #ffb3c6;">
            <span class="nav-item-icon"></span> Logout
        </a>
    </nav>
</aside>