<?php
require 'vendor/autoload.php';
use Google\Client;

$client = new Client();

try {
    $client->setApplicationName("FitTrack Test");
    echo "<h3>✅ Google API Client Loaded Successfully!</h3>";
    echo "<p>Application Name set successfully.</p>";
} catch (Exception $e) {
    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
}
?>
