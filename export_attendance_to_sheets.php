<?php
require 'vendor/autoload.php';
include 'db_connect.php'; // database connection

use Google\Client as Google_Client;
use Google\Service\Sheets as Google_Service_Sheets;

// Google API setup
putenv('GOOGLE_APPLICATION_CREDENTIALS=' . __DIR__ . '/credentials.json');

$client = new Google_Client();
$client->useApplicationDefaultCredentials();
$client->addScope(Google_Service_Sheets::SPREADSHEETS);
$service = new Google_Service_Sheets($client);

// Your Google Sheet ID
$spreadsheetId = 'YOUR_SHEET_ID_HERE'; // 🔹 Replace this with your real sheet ID

// ===== FETCH ATTENDANCE DATA FROM MYSQL =====
$sql = "
    SELECT 
        m.name, 
        a.attendance_date, 
        a.check_in_time, 
        a.status
    FROM attendance a
    JOIN members m ON a.member_id = m.member_id
    ORDER BY a.attendance_date DESC
";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $data = [];

    // Add column headers (optional)
    $data[] = ['Member Name', 'Date', 'Check In Time', 'Status'];

    while ($row = $result->fetch_assoc()) {
        $data[] = [$row['name'], $row['attendance_date'], $row['check_in_time'], $row['status']];
    }

    // ===== CLEAR OLD DATA IN SHEET =====
    $clearRange = "Sheet1!A1:D";
    $service->spreadsheets_values->clear(
        $spreadsheetId,
        $clearRange,
        new Google_Service_Sheets_ClearValuesRequest()
    );

    // ===== APPEND NEW DATA =====
    $body = new Google_Service_Sheets_ValueRange(['values' => $data]);
    $params = ['valueInputOption' => 'RAW'];

    $service->spreadsheets_values->append($spreadsheetId, "Sheet1!A1", $body, $params);

    echo "<h3>✅ Attendance data exported successfully to Google Sheets!</h3>";
} else {
    echo "<p>No attendance records found.</p>";
}

$conn->close();
?>
        <?= htmlspecialchars($member['membership_status']) ?></p>
        <p><strong>Membership End:</strong> <?= htmlspecialchars($member['membership_end'] ?: 'N/A') ?></p>
      </div>
    </div>
  </div>

  <!-- Additional dashboard sections can go here -->