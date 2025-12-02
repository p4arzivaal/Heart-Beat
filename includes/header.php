<header class="header">
    <div style="display: flex; align-items: center; gap: 15px;">
        <button id="mobile-toggle" onclick="toggleSidebar()" style="background: none; border: none; font-size: 24px; cursor: pointer; display: none; color: #334155;">
            ☰
        </button>
        
        <h1 class="header-title">Heart Beat Tracking System</h1>
    </div>
    
    <div class="header-right">
        <div class="user-info">
            <div class="user-name">
                <?php echo htmlspecialchars($_SESSION['user_name']); ?>
            </div>
            <div class="user-status desktop-only">
                <?php echo $_SESSION['user_gender']; ?> • <?php echo $_SESSION['user_umur']; ?> tahun
            </div>
        </div>
        <button class="logout-btn" onclick="logout()">Logout</button>
    </div>
</header>