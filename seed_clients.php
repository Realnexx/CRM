<?php
require_once 'config/app.php';
require_once 'config/database.php';

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Check if clients table has data
$result = $mysqli->query("SELECT COUNT(*) as count FROM clients");
$row = $result->fetch_assoc();

if ($row['count'] == 0) {
    echo "Inserting client dummy data...\n";
    $sql = "INSERT INTO clients (company_name, contact_person, email, phone, website, address, status) VALUES 
    ('TechFlow Solutions', 'James Wilson', 'james@techflow.io', '0912345678', 'www.techflow.io', '123 Tech Lane, Silicon Valley', 'active'),
    ('Global Logistics', 'Sarah Miller', 'admin@globallogistics.com', '0922334455', 'www.globallogistics.com', '45 Shipping Way, Trade Port', 'active'),
    ('Nexus Media', 'Chris Evans', 'chris@nexusmedia.net', '0933445566', 'www.nexusmedia.net', '88 Creative St, Media City', 'inactive'),
    ('Apex Systems', 'Linda Garcia', 'linda@apexsys.com', '0944556677', 'www.apexsys.com', '12 Innovation Rd, Tech Park', 'active')";
    
    if ($mysqli->query($sql)) {
        echo "Client data inserted successfully.\n";
    } else {
        echo "Error inserting data: " . $mysqli->error . "\n";
    }
} else {
    echo "Clients table already has records.\n";
}

$mysqli->close();
