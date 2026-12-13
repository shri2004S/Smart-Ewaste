<!DOCTYPE html>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<html>
<head>
<style>
@font-face {
    font-family: 'DejaVu';
    src: url('dompdf/lib/fonts/DejaVuSans.ttf') format('truetype');
}
body { font-family: 'DejaVu', Arial, sans-serif; margin: 0; padding: 0; color:#333; }

.header {
    background: linear-gradient(90deg, #2e8b57, #4a7c59);
    padding: 20px;
    color: white;
    font-size: 24px;
    font-weight: bold;
}

.section-title { font-size: 17px; margin-top: 25px; margin-bottom: 8px; font-weight: bold; }

.details-box { padding: 8px 0; border-bottom: 1px solid #ddd; }

.table { width: 100%; border-collapse: collapse; margin-top: 15px; }
.table th { background:#e5f6e5; padding:10px; text-align:center; border:1px solid #ddd; font-weight: bold; }
.table td { padding:10px; text-align:center; border:1px solid #ddd; }

.total-box {
    margin-top: 20px; padding:15px;
    background: #e9f9e9; border:1px solid #4a7c59;
    font-size:19px; font-weight:bold; text-align:right;
    border-radius:10px;
}

.footer { margin-top: 35px; text-align:center; font-size:15px; color:#4a7c59; font-style: italic; }
</style>
</head>
<body>

<div class="header">GreenCycle - E-Waste Recycling Bill</div>

<div class="section-title">Customer Details</div>
<div class="details-box">Name: <?php echo $userNameValue; ?></div>
<div class="details-box">Phone: <?php echo $userPhoneValue; ?></div>
<div class="details-box">Email: <?php echo $userEmailValue; ?></div>

<div class="section-title">Pickup & Item Details</div>
<div class="details-box">Item Type: <b><?php echo $itemTypeValue; ?></b></div>
<div class="details-box">Pickup Date: <?php echo $pickupDateValue; ?></div>
<div class="details-box">Pickup Time: <?php echo $pickupTimeValue; ?></div>

<table class="table">
<tr>
    <th>Weight (KG)</th>
    <th>Rate per KG (₹)</th>
    <th>Total Amount (₹)</th>
</tr>
<tr>
    <td><?php echo $weightValue; ?> KG</td>
    <td>₹ <?php echo number_format($rateValue, 2); ?></td>
    <td>₹ <?php echo number_format($totalValue, 2); ?></td>
</tr>
</table>

<div class="total-box">Total Amount: ₹ <?php echo number_format($totalValue, 2); ?></div>

<div class="footer">🌱 Thank You for recycling with GreenCycle! 🌍</div>

</body>
</html>
