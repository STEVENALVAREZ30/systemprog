<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Blue Life Water Station</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="logo">
            <div class="logo-icon">
                <i class="fas fa-tint"></i>
            </div>
            <div class="logo-text">
                <span class="brand-name">BLUE LIFE</span>
                <span class="brand-subtitle">WATER STATION</span>
            </div>
        </div>

        <div class="user-profile">
            <div class="user-avatar">
                <i class="fas fa-user"></i>
            </div>
            <span class="user-role">STAFF</span>
        </div>

        <nav class="sidebar-menu">
            <a href="dashboard.php" class="menu-item active">
                <i class="fas fa-th-large"></i>
                <span>Dashboard</span>
            </a>
            <a href="order.php" class="menu-item">
                <i class="fas fa-file-alt"></i>
                <span>Orders</span>
            </a>
            <a href="sales-report.php" class="menu-item">
                <i class="fas fa-chart-line"></i>
                <span>Sales Report</span>
            </a>
            <a href="profile2.php" class="menu-item">
                <i class="fas fa-user-circle"></i>
                <span>Profile</span>
            </a>
        </nav>

        <button class="logout-btn">Logout</button>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Header -->
        <header class="header">
            <div class="header-left">
                <button class="menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="search-bar">
                    <input type="text" placeholder="search">
                    <button class="search-btn">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            <div class="header-right">
                <button class="notification-btn">
                    <i class="fas fa-bell"></i>
                </button>
                <div class="header-avatar">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <div class="dashboard-container">
            <div class="dashboard-header">
                <h1>Dashboard Overview</h1>
                <p>Welcome back! Here's what's happening today.</p>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card green">
                    <div class="stat-content">
                        <h3>Today Sales</h3>
                        <div class="stat-value">₱25,450</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i> +12.5%
                        </div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>

                <div class="stat-card blue">
                    <div class="stat-content">
                        <h3>Pending Orders</h3>
                        <div class="stat-value">23</div>
                        <div class="stat-info">8 new</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>

                <div class="stat-card purple">
                    <div class="stat-content">
                        <h3>Total Orders</h3>
                        <div class="stat-value">145k</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i> +8.2%
                        </div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>

                <div class="stat-card orange">
                    <div class="stat-content">
                        <h3>Active Customers</h3>
                        <div class="stat-value">89</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i> +0.45%
                        </div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="recent-orders">
                <h2>Recent Orders</h2>
                <div class="order-list">
                    <div class="order-item">
                        <div class="order-avatar blue-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="order-info">
                            <h4>Juan Dela Cruz</h4>
                            <p>ORD-001 • 4 gallons</p>
                        </div>
                        <div class="order-time">10 mins ago</div>
                        <span class="order-status pending">pending</span>
                    </div>

                    <div class="order-item">
                        <div class="order-avatar teal-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="order-info">
                            <h4>Sarah Duterte</h4>
                            <p>ORD-002 • 5 gallons</p>
                        </div>
                        <div class="order-time">25 mins ago</div>
                        <span class="order-status delivered">delivered</span>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
