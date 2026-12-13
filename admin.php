<?php
session_start();
include "cofig.php";



// ✅ Dashboard Counts
$stmt = $conn->prepare("SELECT COUNT(*) AS c FROM pickup_requests");
$stmt->execute();
$total = $stmt->get_result()->fetch_assoc()['c'] ?? 0;
$stmt->close();

$today = date("Y-m-d");
$stmt = $conn->prepare("SELECT COUNT(*) AS c FROM pickup_requests WHERE DATE(submitted_at) = ?");
$stmt->bind_param("s", $today);
$stmt->execute();
$todayCount = $stmt->get_result()->fetch_assoc()['c'] ?? 0;
$stmt->close();

$month = date("m");
$year = date("Y");
$stmt = $conn->prepare("SELECT COUNT(*) AS c FROM pickup_requests WHERE MONTH(submitted_at) = ? AND YEAR(submitted_at) = ?");
$stmt->bind_param("ss", $month, $year);
$stmt->execute();
$monthCount = $stmt->get_result()->fetch_assoc()['c'] ?? 0;
$stmt->close();

// ✅ Status Counts
$pendingCount = $conn->query("SELECT COUNT(*) AS c FROM pickup_requests WHERE LOWER(status)='pending'")->fetch_assoc()['c'] ?? 0;
$completedCount = $conn->query("SELECT COUNT(*) AS c FROM pickup_requests WHERE LOWER(status)='completed'")->fetch_assoc()['c'] ?? 0;

// ✅ PROFIT & REVENUE CALCULATIONS
// Total Revenue (all completed pickups)
$totalRevenue = $conn->query("SELECT SUM(total_price) AS revenue FROM pickup_requests WHERE LOWER(status)='completed'")->fetch_assoc()['revenue'] ?? 0;

// Total Profit (all completed pickups)
$totalProfit = $conn->query("SELECT SUM(profit_amount) AS profit FROM pickup_requests WHERE LOWER(status)='completed'")->fetch_assoc()['profit'] ?? 0;

// Today's Revenue
$todayRevenue = $conn->query("SELECT SUM(total_price) AS revenue FROM pickup_requests WHERE LOWER(status)='completed' AND DATE(updated_at)='$today'")->fetch_assoc()['revenue'] ?? 0;

// Today's Profit
$todayProfit = $conn->query("SELECT SUM(profit_amount) AS profit FROM pickup_requests WHERE LOWER(status)='completed' AND DATE(updated_at)='$today'")->fetch_assoc()['profit'] ?? 0;

// This Month's Revenue
$monthRevenue = $conn->query("SELECT SUM(total_price) AS revenue FROM pickup_requests WHERE LOWER(status)='completed' AND MONTH(updated_at)='$month' AND YEAR(updated_at)='$year'")->fetch_assoc()['revenue'] ?? 0;

// This Month's Profit
$monthProfit = $conn->query("SELECT SUM(profit_amount) AS profit FROM pickup_requests WHERE LOWER(status)='completed' AND MONTH(updated_at)='$month' AND YEAR(updated_at)='$year'")->fetch_assoc()['profit'] ?? 0;

// Total Weight Collected
$totalWeight = $conn->query("SELECT SUM(weight_kg) AS weight FROM pickup_requests WHERE LOWER(status)='completed'")->fetch_assoc()['weight'] ?? 0;

// ✅ Latest 5 pickups
$latest = $conn->query("SELECT * FROM pickup_requests ORDER BY submitted_at DESC LIMIT 5");

// ✅ Recent contact messages
$recentMessages = 0;
if ($conn->query("SHOW TABLES LIKE 'contact_messages'")->num_rows > 0) {
    $stmt = $conn->prepare("SELECT COUNT(*) AS c FROM contact_messages WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
    $stmt->execute();
    $recentMessages = $stmt->get_result()->fetch_assoc()['c'] ?? 0;
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - GreenCycle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            color: #333;
        }

        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #4a7c59 0%, #3d6a4b 100%);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding-top: 20px;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .sidebar .logo-section {
            padding: 20px 25px;
            margin-bottom: 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar .logo-section h4 {
            color: white;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.5rem;
        }

        .sidebar .logo-section p {
            color: #b2dfb5;
            font-size: 0.85rem;
            margin: 5px 0 0 0;
        }

        .sidebar .nav-section {
            padding: 0 15px;
        }

        .sidebar .nav-section h6 {
            color: #b2dfb5;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 15px 15px 10px 15px;
            font-weight: 600;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #e8f5e9;
            padding: 14px 20px;
            text-decoration: none;
            font-size: 15px;
            border-radius: 10px;
            margin-bottom: 5px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar a i {
            font-size: 18px;
            width: 20px;
            text-align: center;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            transform: translateX(5px);
        }

        .sidebar a.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
        }

        .top-navbar {
            position: fixed;
            top: 0;
            left: 260px;
            right: 0;
            background: white;
            padding: 20px 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 999;
        }

        .top-navbar h5 {
            color: #333;
            font-weight: 600;
            margin: 0;
        }

        .top-navbar .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .top-navbar .user-info .avatar {
            width: 40px;
            height: 40px;
            background: #4a7c59;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .main-content {
            margin-left: 260px;
            margin-top: 80px;
            padding: 30px;
            min-height: calc(100vh - 80px);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .stat-card.primary {
            border-left-color: #4a7c59;
        }

        .stat-card.warning {
            border-left-color: #ff9800;
        }

        .stat-card.success {
            border-left-color: #28a745;
        }

        .stat-card.info {
            border-left-color: #17a2b8;
        }

        .stat-card.danger {
            border-left-color: #dc3545;
        }

        .stat-card.purple {
            border-left-color: #9c27b0;
        }

        .stat-card.gold {
            border-left-color: #ffc107;
        }

        .stat-card .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }

        .stat-card.primary .stat-icon {
            background: rgba(74, 124, 89, 0.1);
            color: #4a7c59;
        }

        .stat-card.warning .stat-icon {
            background: rgba(255, 152, 0, 0.1);
            color: #ff9800;
        }

        .stat-card.success .stat-icon {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }

        .stat-card.info .stat-icon {
            background: rgba(23, 162, 184, 0.1);
            color: #17a2b8;
        }

        .stat-card.danger .stat-icon {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        .stat-card.purple .stat-icon {
            background: rgba(156, 39, 176, 0.1);
            color: #9c27b0;
        }

        .stat-card.gold .stat-icon {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
        }

        .stat-card h6 {
            color: #666;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .stat-card h2 {
            color: #333;
            font-weight: 700;
            font-size: 2rem;
            margin: 0;
        }

        .stat-card .currency {
            color: #4a7c59;
            font-size: 1.8rem;
            font-weight: 700;
        }

        /* Profit Section Styling */
        .section-header {
            background: linear-gradient(135deg, #4a7c59 0%, #3d6a4b 100%);
            color: white;
            padding: 20px 30px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(74, 124, 89, 0.3);
        }

        .section-header h3 {
            margin: 0;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-header p {
            margin: 5px 0 0 0;
            opacity: 0.9;
            font-size: 0.95rem;
        }

        .table-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-top: 30px;
        }

        .table-section h4 {
            color: #4a7c59;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table {
            margin: 0;
        }

        .table thead th {
            background: #f8f9fa;
            color: #333;
            font-weight: 600;
            border: none;
            padding: 15px;
            font-size: 0.9rem;
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f0f0f0;
        }

        .table tbody tr:hover {
            background: #f8f9fa;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.8rem;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .action-btn {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .action-btn:hover {
            border-color: #4a7c59;
            color: #4a7c59;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(74, 124, 89, 0.2);
        }

        .action-btn i {
            font-size: 2rem;
        }

        .btn-accept {
            padding: 5px 15px;
            font-size: 0.85rem;
            border-radius: 20px;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content,
            .top-navbar {
                margin-left: 0;
                left: 0;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo-section">
            <h4>
                <i class="fas fa-recycle"></i>
                GreenCycle
            </h4>
            <p>Admin Panel</p>
        </div>

        <div class="nav-section">
            <h6>Main Menu</h6>
            <a href="admin.php" class="active">
                <i class="fas fa-chart-line"></i>
                Dashboard
            </a>
            <a href="admin_pickup_requests.php">
                <i class="fas fa-truck"></i>
                Pickup Requests
            </a>
            <a href="admin_messages.php">
                <i class="fas fa-envelope"></i>
                Contact Messages
            </a>
            <a href="admin_users.php">
                <i class="fas fa-dollar-sign"></i>
                Profit Details
            </a>
             <a href="profile.php">
                <i class="fas fa-user"></i>
                Profile
            </a>
        </div>

        <div class="nav-section">
            <h6>Settings</h6>
            <a href="admin_settings.php">
                <i class="fas fa-cog"></i>
                Settings
            </a>
            <a href="logout.php">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </div>
    </div>

    <!-- Top Navbar -->
    <div class="top-navbar">
        <h5>Dashboard Overview</h5>
        <div class="user-info">
            <span>Welcome, Admin</span>
            <div class="avatar">A</div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        
        <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card primary">
                <div class="stat-icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <h6>Total Requests</h6>
                <h2><?php echo htmlspecialchars($total); ?></h2>
            </div>

            <div class="stat-card warning">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h6>Today's Requests</h6>
                <h2><?php echo htmlspecialchars($todayCount); ?></h2>
            </div>

            <div class="stat-card success">
                <div class="stat-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h6>This Month</h6>
                <h2><?php echo htmlspecialchars($monthCount); ?></h2>
            </div>

            <div class="stat-card info">
                <div class="stat-icon">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <h6>Pending</h6>
                <h2><?php echo htmlspecialchars($pendingCount); ?></h2>
            </div>

            <div class="stat-card danger">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h6>Completed</h6>
                <h2><?php echo htmlspecialchars($completedCount); ?></h2>
            </div>

            <div class="stat-card purple">
                <div class="stat-icon">
                    <i class="fas fa-weight"></i>
                </div>
                <h6>Total E-Waste Collected</h6>
                <h2><?php echo number_format($totalWeight, 2); ?> <small style="font-size:1rem;">KG</small></h2>
            </div>
        </div>

        <!-- Profit & Revenue Section -->
        <div class="section-header">
            <h3>
                <i class="fas fa-chart-line"></i>
                Revenue & Profit Analysis
            </h3>
            <p>Track your business performance and earnings</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card success">
                <div class="stat-icon">
                    <i class="fas fa-rupee-sign"></i>
                </div>
                <h6>Total Revenue</h6>
                <h2 class="currency">₹<?php echo number_format($totalRevenue, 2); ?></h2>
            </div>

            <div class="stat-card gold">
                <div class="stat-icon">
                    <i class="fas fa-sack-dollar"></i>
                </div>
                <h6>Total Profit</h6>
                <h2 class="currency">₹<?php echo number_format($totalProfit, 2); ?></h2>
            </div>

            <div class="stat-card info">
                <div class="stat-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <h6>Today's Revenue</h6>
                <h2 class="currency">₹<?php echo number_format($todayRevenue, 2); ?></h2>
            </div>

            <div class="stat-card warning">
                <div class="stat-icon">
                    <i class="fas fa-chart-pie"></i>
                </div>
                <h6>Today's Profit</h6>
                <h2 class="currency">₹<?php echo number_format($todayProfit, 2); ?></h2>
            </div>

            <div class="stat-card primary">
                <div class="stat-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h6>This Month's Revenue</h6>
                <h2 class="currency">₹<?php echo number_format($monthRevenue, 2); ?></h2>
            </div>

            <div class="stat-card success">
                <div class="stat-icon">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <h6>This Month's Profit</h6>
                <h2 class="currency">₹<?php echo number_format($monthProfit, 2); ?></h2>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="admin_pickup_requests.php" class="action-btn">
                <i class="fas fa-plus-circle"></i>
                <span>View All Requests</span>
            </a>
            <a href="admin_messages.php" class="action-btn">
                <i class="fas fa-inbox"></i>
                <span>Check Messages</span>
            </a>
            <a href="admin_users.php" class="action-btn">
                <i class="fas fa-dollar-sign"></i>
                <span>Profit Details</span>
            </a>
            <a href="viewreport.php" class="action-btn">
                <i class="fas fa-chart-bar"></i>
                <span>View Reports</span>
            </a>
        </div>

        <!-- Latest Pickup Requests Table -->
        <div class="table-section">
            <h4>
                <i class="fas fa-list"></i>
                Latest Pickup Requests
            </h4>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>City</th>
                            <th>Item Type</th>
                            <th>Preferred Date</th>
                            <th>Time Slot</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($latest && $latest->num_rows > 0): ?>
                            <?php while($row = $latest->fetch_assoc()): 
                            $status = strtolower($row['status']);
                            ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                <td><?php echo htmlspecialchars($row['city']); ?></td>
                                <td>
                                    <span class="badge bg-info">
                                        <?php echo htmlspecialchars($row['item_type'] ?? 'N/A'); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($row['preferred_date']); ?></td>
                                <td>
                                    <span class="badge bg-primary">
                                        <?php echo htmlspecialchars($row['preferred_time_slot']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php 
                                    if($status == 'accepted'):
                                        $badgeClass = 'bg-success';
                                    elseif($status == 'completed'):
                                        $badgeClass = 'bg-secondary';
                                    else:
                                        $badgeClass = 'bg-warning';
                                    endif;
                                    ?>
                                    <span class="badge <?php echo $badgeClass; ?>">
                                        <?php echo ucfirst(htmlspecialchars($status)); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($status == 'pending'): ?>
                                        <a href="accept_request.php?id=<?php echo $row['id']; ?>" 
                                           class="btn btn-success btn-accept btn-sm"
                                           onclick="return confirm('Accept this pickup request?');">
                                            <i class="fas fa-check"></i> Accept
                                        </a>
                                        <a href="cancel_request.php?id=<?php echo $row['id']; ?>" 
                                           class="btn btn-danger btn-accept btn-sm"
                                           onclick="return confirm('Cancel this pickup request?');">
                                            <i class="fas fa-times"></i> Cancel
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">
                                            <i class="fas fa-check-circle"></i> <?php echo ucfirst($status); ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted">No pickup requests yet</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="text-center mt-3">
                <a href="admin_pickup_requests.php" class="btn btn-outline-success">
                    View All Requests <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

