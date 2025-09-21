<?php
// php/donate.php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'donor') {
    header('Location: ../assets/donate.php?status=access');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $donor_id = (int)$_SESSION['user_id'];
    $blood_group = trim($_POST['blood_group'] ?? '');
    $units = (int)($_POST['units'] ?? 0);
    $donation_date = date('Y-m-d');

    if ($units <= 0 || $blood_group === '') {
        header('Location: ../assets/donate.php?status=error&code=invalid_input');
        exit;
    }

    $conn->begin_transaction();
    try {
        // 1) Insert into donations table (try units, then quantity)
        $stmt = $conn->prepare("INSERT INTO donations (donor_id, blood_group, units, donation_date) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param('isis', $donor_id, $blood_group, $units, $donation_date);
            $ok = $stmt->execute();
            $stmt->close();
        } else {
            $ok = false;
        }

        if (!$ok) {
            // Fallback to 'quantity' column if 'units' doesn't exist
            $stmt2 = $conn->prepare("INSERT INTO donations (donor_id, blood_group, quantity, donation_date) VALUES (?, ?, ?, ?)");
            if ($stmt2) {
                $stmt2->bind_param('isis', $donor_id, $blood_group, $units, $donation_date);
                $ok = $stmt2->execute();
                $stmt2->close();
            }
        }

        if (!$ok) {
            throw new Exception('donations_insert_failed');
        }

        // 2) Update inventory (prefer units, fallback to quantity)
        $stmtUp = $conn->prepare("UPDATE blood_inventory SET units = units + ? WHERE blood_group = ?");
        $usedUnitsCol = true;
        if ($stmtUp) {
            $stmtUp->bind_param('is', $units, $blood_group);
            $stmtUp->execute();
            $affected = $stmtUp->affected_rows;
            $stmtUp->close();
        } else {
            // Try with quantity column
            $stmtUp2 = $conn->prepare("UPDATE blood_inventory SET quantity = quantity + ? WHERE blood_group = ?");
            $usedUnitsCol = false;
            if ($stmtUp2) {
                $stmtUp2->bind_param('is', $units, $blood_group);
                $stmtUp2->execute();
                $affected = $stmtUp2->affected_rows;
                $stmtUp2->close();
            } else {
                $affected = 0;
            }
        }

        if ($affected === 0) {
            // Insert new row into inventory
            if ($usedUnitsCol) {
                $stmtIns = $conn->prepare("INSERT INTO blood_inventory (blood_group, units) VALUES (?, ?)");
            } else {
                $stmtIns = $conn->prepare("INSERT INTO blood_inventory (blood_group, quantity) VALUES (?, ?)");
            }
            if ($stmtIns) {
                $stmtIns->bind_param('si', $blood_group, $units);
                $stmtIns->execute();
                $stmtIns->close();
            } else {
                throw new Exception('inventory_insert_failed');
            }
        }

        $conn->commit();
        header('Location: ../assets/donate.php?status=success');
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        $code = urlencode($e->getMessage());
        header("Location: ../assets/donate.php?status=error&code=$code");
        exit;
    }
}
?>