<?php
// update_case.php
include 'db_connect.php'; // database connection

// Get case info safely
$case_id = $_POST['case_id'] ?? '';
$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$case_date = $_POST['case_date'] ?? '';
$status = $_POST['status'] ?? '';

if (empty($case_id)) {
    die("Error: case_id is missing.");
}

$conn->begin_transaction();

try {
    /** -------------------------------
     * 1. Update case
     * ------------------------------- */
    $stmt = $conn->prepare("UPDATE cases SET title=?, description=?, case_date=?, status=? WHERE case_id=?");
    $stmt->bind_param("sssss", $title, $description, $case_date, $status, $case_id);
    $stmt->execute();
    $stmt->close();

    /** -------------------------------
 * 2. Update suspects
 * ------------------------------- */
if (!empty($_POST['suspect_id']) && is_array($_POST['suspect_id'])) {
    foreach ($_POST['suspect_id'] as $i => $suspect_id) {
        $name = $_POST['suspect_name'][$i] ?? '';
        $age = intval($_POST['suspect_age'][$i] ?? 0);
        $gender = $_POST['suspect_gender'][$i] ?? '';
        $s_status = $_POST['suspect_status'][$i] ?? '';

        if (trim($suspect_id) === '' || trim($name) === '') continue;

        // Check if suspect exists
        $check = $conn->prepare("SELECT 1 FROM suspect WHERE suspect_id=? AND case_id=?");
        $check->bind_param("ss", $suspect_id, $case_id);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;
        $check->close();

        if ($exists) {
            // Update existing suspect
            $stmtSuspect = $conn->prepare("UPDATE suspect 
                SET name=?, age=?, gender=?, status=? 
                WHERE suspect_id=? AND case_id=?");
            $stmtSuspect->bind_param("sissss", $name, $age, $gender, $s_status, $suspect_id, $case_id);
            $stmtSuspect->execute();
            $stmtSuspect->close();
        } else {
            // Insert new suspect
            $stmtSuspect = $conn->prepare("INSERT INTO suspect (suspect_id, case_id, name, age, gender, status) 
                                           VALUES (?, ?, ?, ?, ?, ?)");
            $stmtSuspect->bind_param("sssiss", $suspect_id, $case_id, $name, $age, $gender, $s_status);
            $stmtSuspect->execute();
            $stmtSuspect->close();
        }
    }
}


    /** -------------------------------
     * 3. Update evidence
     * ------------------------------- */
    if (!empty($_POST['evidence_id']) && is_array($_POST['evidence_id'])) {
        foreach ($_POST['evidence_id'] as $i => $evidence_id) {
            $type = $_POST['evidence_type'][$i] ?? '';
            $desc = $_POST['evidence_description'][$i] ?? '';
            $date = $_POST['evidence_date'][$i] ?? '';

            if (trim($type) === '') continue;

            if (!empty($evidence_id)) {
                // Update existing evidence
                $stmtEvidence = $conn->prepare("UPDATE evidence 
                    SET type=?, description=?, collected_date=? 
                    WHERE evidence_id=? AND case_id=?");
                $stmtEvidence->bind_param("sssss", $type, $desc, $date, $evidence_id, $case_id);
                $stmtEvidence->execute();
                $stmtEvidence->close();
            } else {
                // Insert new evidence (with ID)
                $new_id = $_POST['evidence_id'][$i]; // get from form input
                $stmtEvidence = $conn->prepare("INSERT INTO evidence (evidence_id, case_id, type, description, collected_date) 
                                                VALUES (?, ?, ?, ?, ?)");
                $stmtEvidence->bind_param("sssss", $new_id, $case_id, $type, $desc, $date);
                $stmtEvidence->execute();
                $stmtEvidence->close();
            }
        }
    }

    $conn->commit();
    header("Location: view_case.php?msg=Case updated successfully");
    exit;

} catch (Exception $e) {
    $conn->rollback();
    echo "Update failed: " . $e->getMessage();
}

$conn->close();
?>
