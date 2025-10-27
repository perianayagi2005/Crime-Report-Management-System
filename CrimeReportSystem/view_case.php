<?php
include 'db_connect.php';

// Success message
if (isset($_GET['msg'])) {
    echo "<div style='
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        font-family: Arial, sans-serif;
        font-size: 50px;
        font-weight: bold;
        color: green;
        text-align: center;
    '>" . htmlspecialchars($_GET['msg']) . "</div>";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $case_id = $_POST['case_id'] ?? '';
    $case_date = $_POST['case_date'] ?? '';

    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Case Details</title>
        <style>
            body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 20px; }
            .container { width: 80%; margin: auto; }
            h2, h3 { background: #007bff; color: white; padding: 10px; border-radius: 5px; }
            .card { background: white; padding: 15px; margin: 15px 0; border-radius: 8px; box-shadow: 0 0 8px rgba(0,0,0,0.1); }
            table { width: 100%; border-collapse: collapse; margin-top: 10px; }
            th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
            th { background: #007bff; color: white; }
            .no-data { color: red; font-weight: bold; }
        </style>
    </head>
    <body>
    <div class='container'>";

    if (!empty($case_id)) {
        // --- Fetch Case by ID ---
        $case_sql = "SELECT * FROM cases WHERE case_id = ?";
        $stmt = $conn->prepare($case_sql);
        $stmt->bind_param("s", $case_id);
        $stmt->execute();
        $case_result = $stmt->get_result();
        
        if ($case_result->num_rows > 0) {
            while ($case = $case_result->fetch_assoc()) {
                include 'view_case_details.php'; // ✅ reuse block for details
            }
        } else {
            echo "<p class='no-data'>No case found with that ID.</p>";
        }
    } elseif (!empty($case_date)) {
        // --- Fetch Cases by Date ---
        $case_sql = "SELECT * FROM cases WHERE case_date = ?";
        $stmt = $conn->prepare($case_sql);
        $stmt->bind_param("s", $case_date);
        $stmt->execute();
        $case_result = $stmt->get_result();

        if ($case_result->num_rows > 0) {
            echo "<h2>Cases on $case_date</h2>";
            while ($case = $case_result->fetch_assoc()) {
                include 'view_case_details.php'; // ✅ reuse block for details
            }
        } else {
            echo "<p class='no-data'>No cases found on $case_date.</p>";
        }
    } else {
        echo "<p class='no-data'>Please enter Case ID or Case Date.</p>";
    }

    echo "</div></body></html>";
}
?>
