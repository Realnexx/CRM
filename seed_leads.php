<?php
require_once 'config/app.php';
require_once 'config/database.php';

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Check if leads table has data
$result = $mysqli->query("SELECT COUNT(*) as count FROM leads");
$row = $result->fetch_assoc();

if ($row['count'] == 0) {
    echo "Inserting dummy data...\n";
    // Matching schema: name, email, phone, source, status, notes
    $sql = "INSERT INTO leads (name, email, phone, source, status, notes) VALUES 
    ('Alexander Grant', 'alex.grant@techflow.io', '0912345678', 'LinkedIn', 'new', 'Very interested in our Pro package.'),
    ('Sarah Jenkins', 's.jenkins@bluehorizon.com', '0922334455', 'Website', 'contacted', 'Requested a demo via the landing page.'),
    ('Marcus Vance', 'marcus@vancegroup.net', '0933445566', 'Referral', 'negotiation', 'Reviewing the proposal. Possible Q4 close.'),
    ('Elena Rossi', 'e.rossi@lumehouse.com', '0944556677', 'Facebook', 'new', 'Social media inquiry about CRM scaling.'),
    ('David Choi', 'david.choi@k-global.com', '0955667788', 'Google', 'contacted', 'Follow-up call scheduled for next Tuesday.')";
    
    if ($mysqli->query($sql)) {
        echo "Data inserted successfully.\n";
    } else {
        echo "Error inserting data: " . $mysqli->error . "\n";
    }
} else {
    echo "Leads table already has " . $row['count'] . " records.\n";
}

$mysqli->close();
