<?php
session_start();
include "cofig.php";



// ✅ Fetch All Pickup Requests
$result = $conn->query("SELECT * FROM pickup_requests ORDER BY submitted_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Pickup Requests - Smart E-Waste</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
</head>
<body style="padding:30px; background:#f0f2f5;">

<!-- ✅ Back Button -->
<a href="admin.php" class="btn btn-secondary mb-3">&larr; Back to Dashboard</a>

<h2 class="mb-4">Pickup Requests</h2>

<table id="pickupTable" class="table table-bordered table-hover bg-white">
<thead class="table-dark">
<tr>
    <th>Name</th>
    <th>Phone</th>
    <th>City</th>
    <th>Item Type</th>
    <th>Qty</th>
    <th>Pickup Date</th>
    <th>Time</th>
    <th>Status</th>
    <th style="width:200px;">Action</th>
</tr>
</thead>

<tbody>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['city']; ?></td>
    <td><?php echo $row['item_type']; ?></td>
    <td><?php echo $row['item_quantity']; ?></td>
    <td><?php echo $row['preferred_date']; ?></td>
    <td><?php echo $row['preferred_time_slot']; ?></td>

    <td>
        <?php if($row['status']=="pending"): ?>
            <span class="badge bg-warning">Pending</span>
        <?php elseif($row['status']=="accepted"): ?>
            <span class="badge bg-success">Accepted</span>
        <?php elseif($row['status']=="completed"): ?>
            <span class="badge bg-info">Completed</span>
        <?php else: ?>
            <span class="badge bg-danger">Rejected</span>
        <?php endif; ?>
    </td>

    <td>
        <?php if($row['status']=="pending"): ?>
            <a href="update_status.php?id=<?php echo $row['id']; ?>&status=accepted" class="btn btn-success btn-sm">Accept</a>
            <a href="update_status.php?id=<?php echo $row['id']; ?>&status=rejected" class="btn btn-danger btn-sm">Reject</a>

        <?php elseif($row['status']=="accepted"): ?>
            <form action="complete_request.php?id=<?php echo $row['id']; ?>" method="POST" style="display:flex; gap:6px;">
                <input type="number" name="weight" step="0.1" min="0.1" class="form-control form-control-sm" style="width:80px;" placeholder="KG" required>
                <button type="submit" class="btn btn-primary btn-sm">Complete</button>
            </form>

        <?php elseif($row['status']=="completed"): ?>
            <span class="text-info fw-bold">Bill Sent ✔</span>

        <?php else: ?>
            <span class="text-danger fw-bold">Rejected</span>

        <?php endif; ?>
    </td>

</tr>
<?php endwhile; ?>
</tbody>
</table>

<!-- ✅ DataTable JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#pickupTable').DataTable({
        "pageLength": 8
    });
});
</script>

</body>
</html>
