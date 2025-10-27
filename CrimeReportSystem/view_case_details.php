<?php
echo "<div class='card'>";
echo "<table>
        <tr><th>ID</th><td>{$case['case_id']}</td></tr>
        <tr><th>Title</th><td>{$case['title']}</td></tr>
        <tr><th>Description</th><td>{$case['description']}</td></tr>
        <tr><th>Date</th><td>{$case['case_date']}</td></tr>
        <tr><th>Status</th><td>{$case['status']}</td></tr>
      </table>";
echo "</div>";

// --- Fetch Evidence Details ---
$evidence_sql = "SELECT * FROM evidence WHERE case_id = ?";
$stmt = $conn->prepare($evidence_sql);
$stmt->bind_param("s", $case['case_id']);
$stmt->execute();
$evidence_result = $stmt->get_result();

echo "<h3>Evidence</h3>";
if ($evidence_result->num_rows > 0) {
    echo "<div class='card'><table>
            <tr><th>Evidence ID</th><th>Type</th><th>Description</th><th>Collected Date</th><th>Photo</th></tr>";
    while ($evidence = $evidence_result->fetch_assoc()) {
        echo "<tr>
                <td>{$evidence['evidence_id']}</td>
                <td>{$evidence['type']}</td>
                <td>{$evidence['description']}</td>
                <td>{$evidence['collected_date']}</td>
                <td>";
        
        // ✅ Display photo if available
        if (!empty($evidence['photo'])) {
            echo "<img src='{$evidence['photo']}' width='120' height='90' style='border-radius:5px;'>";
        } else {
            echo "No photo";
        }
        
        echo "</td>
              </tr>";
    }
    echo "</table></div>";
} else {
    echo "<p class='no-data'>No evidence found for this case.</p>";
}

// --- Fetch Suspect Details ---
$suspect_sql = "SELECT * FROM suspect WHERE case_id = ?";
$stmt = $conn->prepare($suspect_sql);
$stmt->bind_param("s", $case['case_id']);
$stmt->execute();
$suspect_result = $stmt->get_result();

echo "<h3>Suspects</h3>";
if ($suspect_result->num_rows > 0) {
    echo "<div class='card'><table>
            <tr><th>Suspect ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Status</th></tr>";
    while ($suspect = $suspect_result->fetch_assoc()) {
        echo "<tr>
                <td>{$suspect['suspect_id']}</td>
                <td>{$suspect['name']}</td>
                <td>{$suspect['age']}</td>
                <td>{$suspect['gender']}</td>
                <td>{$suspect['status']}</td>
              </tr>";
    }
    echo "</table></div>";
} else {
    echo "<p class='no-data'>No suspects found for this case.</p>";
}
?>
