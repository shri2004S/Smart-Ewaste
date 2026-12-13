<!DOCTYPE html>
<html>
<head>
    <title>Item Pricing</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e8f5e4;
            margin: 0;
            padding: 0;
        }

        .box {
            width: 550px;
            margin: 60px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 2px solid #3a7a33;
            box-shadow: 0 5px 15px rgba(0, 80, 20, 0.2);
            animation: fade 0.8s ease-in-out;
        }

        @keyframes fade {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            background: #3a7a33;
            padding: 14px;
            color: white;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        th {
            text-align: left;
            padding: 12px;
            background: #cceac5;
            font-size: 15px;
            border-radius: 6px;
        }

        td {
            background: #f7fff5;
            padding: 12px;
            border-radius: 6px;
            font-size: 15px;
        }

        tr:hover td {
            background: #d8f5cd;
            transition: 0.3s;
        }

        .note {
            margin-top: 10px;
            text-align: center;
            font-size: 14px;
            color: #355b2f;
            font-weight: bold;
        }

        .btn-back {
            display: block;
            width: 100%;
            text-align: center;
            margin-top: 20px;
            background: #3a7a33;
            color: white;
            padding: 12px;
            border-radius: 6px;
            font-size: 16px;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: #285723;
        }
    </style>

</head>
<body>

<div class="box">
    <h2>📦 Item Pricing</h2>

    <table>
        <tr>
            <th>Item Type</th>
            <th>Price (₹)</th>
        </tr>

        <tr>
            <td>Smartphones & Tablets</td>
            <td>₹ 1200</td>
        </tr>

        <tr>
            <td>Laptops & Computers</td>
            <td>₹ 2500</td>
        </tr>

        <tr>
            <td>TVs & Monitors</td>
            <td>₹ 1800</td>
        </tr>

        <tr>
            <td>Small Appliances (Microwave, etc.)</td>
            <td>₹ 700</td>
        </tr>

        <tr>
            <td>Cables, Chargers, & Accessories</td>
            <td>₹ 150</td>
        </tr>

        <tr>
            <td>Other</td>
            <td>₹ 300</td>
        </tr>
    </table>

    <div class="note">
        * Prices may vary depending on the condition and quality of the item.
    </div>

    <a href="indexx.php" class="btn-back">⬅ Back</a>

</div>

</body>
</html>
