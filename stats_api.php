<?php
header('Content-Type: application/json');
include "cofig.php";

/*
  Adjust these if your schema differs:
  - Table: pickup_requests
  - Date column: submitted_at
  - Amount column: total_price
  - Status values: 'completed' and 'pending'
*/

// Completed
$completed = (int) (mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) AS c FROM pickup_requests WHERE status='completed'"
))['c'] ?? 0);

// Pending (anything not completed)
$pending = (int) (mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) AS c FROM pickup_requests WHERE (status IS NULL OR status='' OR status<>'completed')"
))['c'] ?? 0);

// Total Revenue (completed only)
$total_revenue = (float) (mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COALESCE(SUM(total_price),0) AS total FROM pickup_requests WHERE status='completed'"
))['total'] ?? 0);

// This Month Revenue (by submitted_at month)
$this_month = (float) (mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COALESCE(SUM(total_price),0) AS mtotal
     FROM pickup_requests
     WHERE status='completed' 
       AND YEAR(submitted_at)=YEAR(CURDATE())
       AND MONTH(submitted_at)=MONTH(CURDATE())"
))['mtotal'] ?? 0);

// Monthly breakdown (last 12 months)
$monthlyQ = mysqli_query($conn,
   "SELECT DATE_FORMAT(submitted_at, '%b %Y') AS mlabel,
           COUNT(*) AS orders,
           COALESCE(SUM(total_price),0) AS revenue,
           YEAR(submitted_at) AS y,
           MONTH(submitted_at) AS m
    FROM pickup_requests
    WHERE status='completed'
    GROUP BY YEAR(submitted_at), MONTH(submitted_at)
    ORDER BY y DESC, m DESC
    LIMIT 12"
);

$labels = [];
$orders = [];
$revenues = [];
while($row = mysqli_fetch_assoc($monthlyQ)){
    $labels[]   = $row['mlabel'];
    $orders[]   = (int)$row['orders'];
    $revenues[] = (float)$row['revenue'];
}
// reverse to chronological left→right
$labels   = array_reverse($labels);
$orders   = array_reverse($orders);
$revenues = array_reverse($revenues);

echo json_encode([
    "completed"      => $completed,
    "pending"        => $pending,
    "total_revenue"  => $total_revenue,
    "this_month"     => $this_month,
    "labels"         => $labels,
    "orders"         => $orders,
    "revenues"       => $revenues
], JSON_UNESCAPED_UNICODE);
