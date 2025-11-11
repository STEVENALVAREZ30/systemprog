<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management - Blue Life Water Station</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/order.css">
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
            <a href="dashboard.php" class="menu-item">
                <i class="fas fa-th-large"></i>
                <span>Dashboard</span>
            </a>
            <a href="order.php" class="menu-item active">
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

        <!-- Order Management Content -->
        <div class="dashboard-container">
            <div class="order-header">
                <h1>Order Management</h1>
                <button class="export-btn">
                    <i class="fas fa-download"></i> Export Orders
                </button>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <label>Filter by status:</label>
                <select class="status-filter">
                    <option>All Orders</option>
                    <option>Delivered</option>
                    <option>Pending</option>
                    <option>Cancelled</option>
                </select>
            </div>

            <!-- Order List Table -->
            <div class="order-table-container">
                <h2>Order List</h2>
                <table class="order-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Amount</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="order-id">ORD-001</td>
                            <td class="customer-info">
                                <div class="customer-name">Sarah Duterte</div>
                                <div class="customer-email">sarah@email.com</div>
                            </td>
                            <td>5 gallons</td>
                            <td class="amount">₱250</td>
                            <td class="datetime">
                                <div>2025-11-08</div>
                                <div>10:30 AM</div>
                            </td>
                            <td>
                                <span class="status-badge delivered">delivered</span>
                            </td>
                            <td class="actions">
                                <button class="action-btn confirm-btn">
                                    <i class="fas fa-check"></i>
                                </button>
                                <button class="action-btn cancel-btn">
                                    <i class="fas fa-times"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td class="order-id">ORD-002</td>
                            <td class="customer-info">
                                <div class="customer-name">Juan Dela Cruz</div>
                                <div class="customer-email">juan@email.com</div>
                            </td>
                            <td>2 gallons</td>
                            <td class="amount">₱100</td>
                            <td class="datetime">
                                <div>2025-11-08</div>
                                <div>11:35 AM</div>
                            </td>
                            <td>
                                <span class="status-badge pending">pending</span>
                            </td>
                            <td class="actions">
                                <button class="action-btn confirm-btn">
                                    <i class="fas fa-check"></i>
                                </button>
                                <button class="action-btn cancel-btn">
                                    <i class="fas fa-times"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
