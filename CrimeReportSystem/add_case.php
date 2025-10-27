<?php
include "db_connect.php";   // database connection

$message = "";  // initialize message variable

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Collect case data
    $case_id = $_POST['case_id'];   
    $title = $_POST['title'];
    $description = $_POST['description'];
    $case_date = $_POST['case_date'];
    $status = $_POST['status'];

    // Insert into cases
    $sql_case = "INSERT INTO cases (case_id, title, description, case_date, status) 
                 VALUES ('$case_id', '$title', '$description', '$case_date', '$status')";

    if ($conn->query($sql_case) === TRUE) {
        
        // --- Handle evidence upload ---
        $evidence_id = $_POST['evidence_id'];   
        $evidence_type = $_POST['evidence_type'];
        $evidence_description = $_POST['evidence_description'];
        $collected_date = $_POST['collected_date'];

        $photo_path = null;
        if (isset($_FILES['evidence_photo']) && $_FILES['evidence_photo']['error'] == UPLOAD_ERR_OK) {
            $upload_dir = "uploads/";
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $file_name = time() . "_" . basename($_FILES['evidence_photo']['name']);
            $target_file = $upload_dir . $file_name;

            if (move_uploaded_file($_FILES['evidence_photo']['tmp_name'], $target_file)) {
                $photo_path = $target_file;
            }
        }

        $sql_evidence = "INSERT INTO evidence (evidence_id, case_id, type, description, collected_date, photo) 
                         VALUES ('$evidence_id', '$case_id', '$evidence_type', '$evidence_description', '$collected_date', '$photo_path')";
        $conn->query($sql_evidence);

        // Insert suspect
        $suspect_id = $_POST['suspect_id'];   
        $suspect_name = $_POST['suspect_name'];
        $suspect_age = $_POST['suspect_age'];
        $suspect_gender = isset($_POST['suspect_gender']) ? $_POST['suspect_gender'] : '';
        $suspect_status = $_POST['suspect_status'];

        $sql_suspect = "INSERT INTO suspect (suspect_id, case_id, name, age, gender, status) 
                        VALUES ('$suspect_id', '$case_id', '$suspect_name', '$suspect_age', '$suspect_gender', '$suspect_status')";
        $conn->query($sql_suspect);

        $message = "✅ New Case, Evidence (with photo) & Suspect Added Successfully!";
    } else {
        $message = "❌ Error: " . $sql_case . "<br>" . $conn->error;
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Case Submission</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .message {
            padding: 20px 30px;
            border-radius: 8px;
            background: #e0ffe0; /* greenish background for success */
            color: #006600;
            font-weight: bold;
            font-size: 18px;
            text-align: center;
        }
        .error {
            background: #ffe0e0; /* reddish background for error */
            color: #990000;
        }
    </style>
</head>
<body>
    <?php if (!empty($message)) : ?>
        <div class="message <?php if(strpos($message,'Error') !== false) echo 'error'; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
</body>
</html>
