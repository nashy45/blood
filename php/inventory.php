<?php
// php/inventory.php
include 'db_connect.php';

// Prefer units column; if schema uses quantity, COALESCE will read from it
$sql = "SELECT blood_group, COALESCE(units, quantity) AS units, expiry_date FROM blood_inventory";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $bg = htmlspecialchars($row['blood_group']);
        $units = (int)$row['units'];
        $expiry = isset($row['expiry_date']) ? htmlspecialchars($row['expiry_date']) : '';
        echo "<tr>";
        echo "<td>{$bg}</td>";
        echo "<td>{$units}</td>";
        echo "<td>{$expiry}</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='3'>No inventory data available.</td></tr>";
}
?>