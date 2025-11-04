<?php
require 'vendor/autoload.php';
include 'db_connect.php'; // your database connection file

// Google API setup
putenv('GOOGLE_APPLICATION_CREDENTIALS=google-credentials.json');

$client = new Google_Client();
$client->useApplicationDefaultCredentials();
$client->addScope(Google_Service_Sheets::SPREADSHEETS);
$service = new Google_Service_Sheets($client);

// Your Google Sheet ID
$spreadsheetId = 'YOUR_SHEET_ID_HERE';

// ===== FETCH ATTENDANCE DATA FROM MYSQL =====
$sql = "
    SELECT m.name, a.date, a.time_in, a.status
    FROM attendance a
    JOIN members m ON a.member_id = m.member_id
    ORDER BY a.date DESC
";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $data = [];

    // Loop through each record
    while ($row = $result->fetch_assoc()) {
        $data[] = [$row['name'], $row['date'], $row['time_in'], $row['status']];
    }

    // ===== CLEAR OLD DATA IN SHEET =====
    $clearRange = "Sheet1!A2:D";
    $service->spreadsheets_values->clear(
        $spreadsheetId,
        $clearRange,
        new Google_Service_Sheets_ClearValuesRequest()
    );

    // ===== APPEND NEW DATA =====
    $body = new Google_Service_Sheets_ValueRange(['values' => $data]);
    $params = ['valueInputOption' => 'RAW'];

    $service->spreadsheets_values->append($spreadsheetId, "Sheet1!A2", $body, $params);

    echo "<h3>✅ Attendance data exported successfully!</h3>";
} else {
    echo "<p>No attendance records found.</p>";
}

$conn->close();
?>