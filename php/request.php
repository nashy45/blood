<?php
// php/request.php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recipient') {
    header('Location: ../assets/request.php?status=access');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recipient_id = (int)$_SESSION['user_id'];
    $blood_group = trim($_POST['blood_group'] ?? '');
    $units = (int)($_POST['units'] ?? 0);
    $request_date = date('Y-m-d');

    if ($blood_group === '' || $units <= 0) {
        header('Location: ../assets/request.php?status=error&code=invalid_input');
        exit;
    }

    $conn->begin_transaction();
    try {
        // 1) Check inventory (prefer units column, fallback to quantity)
        $stmtInv = $conn->prepare('SELECT units FROM blood_inventory WHERE blood_group = ? LIMIT 1');
        $haveUnitsCol = true;
        $available = null;
        if ($stmtInv) {
            $stmtInv->bind_param('s', $blood_group);
            $stmtInv->execute();
            $res = $stmtInv->get_result();
            if ($res && $row = $res->fetch_assoc()) {
                $available = (int)$row['units'];
            } else {
                $available = null;
            }
            $stmtInv->close();
        } else {
            // Fallback to quantity
            $haveUnitsCol = false;
            $stmtInv2 = $conn->prepare('SELECT quantity FROM blood_inventory WHERE blood_group = ? LIMIT 1');
            if ($stmtInv2) {
                $stmtInv2->bind_param('s', $blood_group);
                $stmtInv2->execute();
                $res = $stmtInv2->get_result();
                if ($res && $row = $res->fetch_assoc()) {
                    $available = (int)$row['quantity'];
                }
                $stmtInv2->close();
            }
        }

        if ($available === null) {
            throw new Exception('notfound');
        }
        if ($available < $units) {
            throw new Exception('insufficient');
        }

        // 2) Insert request (prefer units, fallback to quantity)
        $stmtReq = $conn->prepare('INSERT INTO requests (recipient_id, blood_group, units, request_date, status) VALUES (?, ?, ?, ?, "approved")');
        $ok = false;
        if ($stmtReq) {
            $stmtReq->bind_param('isis', $recipient_id, $blood_group, $units, $request_date);
            $ok = $stmtReq->execute();
            $stmtReq->close();
        }
        if (!$ok) {
            $stmtReq2 = $conn->prepare('INSERT INTO requests (recipient_id, blood_group, quantity, request_date, status) VALUES (?, ?, ?, ?, "approved")');
            if ($stmtReq2) {
                $stmtReq2->bind_param('isis', $recipient_id, $blood_group, $units, $request_date);
                $ok = $stmtReq2->execute();
                $stmtReq2->close();
            }
        }
        if (!$ok) {
            throw new Exception('request_insert_failed');
        }

        // 3) Decrement inventory
        if ($haveUnitsCol) {
            $stmtUpd = $conn->prepare('UPDATE blood_inventory SET units = units - ? WHERE blood_group = ?');
        } else {
            $stmtUpd = $conn->prepare('UPDATE blood_inventory SET quantity = quantity - ? WHERE blood_group = ?');
        }
        if ($stmtUpd) {
            $stmtUpd->bind_param('is', $units, $blood_group);
            $stmtUpd->execute();
            if ($stmtUpd->affected_rows === 0) {
                $stmtUpd->close();
                throw new Exception('inventory_update_failed');
            }
            $stmtUpd->close();
        } else {
            throw new Exception('inventory_update_prepare_failed');
        }

        $conn->commit();
        header('Location: ../assets/request.php?status=success');
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        $code = urlencode($e->getMessage());
        // Map to friendly codes
        if ($code === 'notfound') {
            header('Location: ../assets/request.php?status=notfound');
        } elseif ($code === 'insufficient') {
            header('Location: ../assets/request.php?status=insufficient');
        } else {
            header("Location: ../assets/request.php?status=error&code=$code");
        }
        exit;
    }
}
?>