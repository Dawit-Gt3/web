<nav class="navbar glass">
    <div class="container nav-content">
        <a href="index.php" class="logo">Nexa<span>Mart</span></a>
        <div class="search-bar">
            <input type="text" id="live-search" placeholder="Search products..." autocomplete="off">
            <button><i class="fas fa-search"></i></button>
            <div id="search-results" class="glass search-dropdown"></div>
        </div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="search.php">Shop</a>
            <div class="cart-icon">
                <a href="cart.php">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="badge" id="cart-count">0</span>
                </a>
            </div>
            <?php if (isLoggedIn()): ?>
                <div class="user-dropdown">
                    <a href="profile.php" class="user-btn"><i class="fas fa-user"></i> <?php echo explode(' ', $_SESSION['user_name'])[0]; ?></a>
                    <div class="dropdown-content glass">
                        <a href="profile.php"><i class="fas fa-id-card"></i> Profile</a>
                        <a href="orders.php"><i class="fas fa-box"></i> Orders</a>
                        <a href="wishlist.php"><i class="fas fa-heart"></i> Wishlist</a>
                        <?php if (isAdmin()): ?>
                            <a href="admin/dashboard.php"><i class="fas fa-cog"></i> Admin</a>
                        <?php endif; ?>
                        <hr>
                        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn-login-nav">Login</a>
            <?php endif; ?>
            <button onclick="toggleTheme()" class="theme-toggle"><i class="fas fa-moon"></i></button>
        </div>
    </div>
</nav>

<style>
.navbar {
    position: sticky;
    top: 0;
    z-index: 1000;
    padding: 15px 0;
    margin-bottom: 30px;
}
.nav-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.logo {
    font-size: 1.5rem;
    font-weight: 800;
    text-decoration: none;
    color: var(--text-main);
}
.logo span { color: var(--primary); }
.search-bar {
    position: relative;
    flex: 1;
    max-width: 500px;
    margin: 0 30px;
    display: flex;
}
.search-bar input {
    width: 100%;
    padding: 10px 20px;
    border-radius: 20px 0 0 20px;
    border: 1px solid var(--glass-border);
    background: var(--glass-bg);
    color: var(--text-main);
}
.search-bar button {
    padding: 10px 20px;
    border-radius: 0 20px 20px 0;
    border: none;
    background: var(--primary);
    color: white;
    cursor: pointer;
}
.search-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    z-index: 100;
    display: none;
    margin-top: 10px;
    border-radius: 10px;
    overflow: hidden;
}
.nav-links {
    display: flex;
    align-items: center;
    gap: 20px;
}
.nav-links a {
    text-decoration: none;
    color: var(--text-main);
    font-weight: 500;
}
.badge {
    background: var(--secondary);
    color: white;
    font-size: 0.7rem;
    padding: 2px 6px;
    border-radius: 50%;
    position: relative;
    top: -10px;
    left: -8px;
}
.user-dropdown {
    position: relative;
    display: inline-block;
}
.dropdown-content {
    display: none;
    position: absolute;
    right: 0;
    min-width: 160px;
    border-radius: 10px;
    padding: 10px 0;
    margin-top: 10px;
}
.dropdown-content a {
    display: block;
    padding: 10px 20px;
}
.dropdown-content a:hover {
    background: var(--glass-bg);
}
.user-dropdown:hover .dropdown-content {
    display: block;
}
.theme-toggle {
    background: none;
    border: none;
    cursor: pointer;
    color: var(--text-main);
    font-size: 1.2rem;
}
</style>
