<?php
require_once 'config/database.php';
$db = Database::getInstance()->getConnection();
$result = $db->query("SHOW TABLES LIKE 'permissions'");
$exists = $result->num_rows > 0;
echo $exists ? "EXISTS" : "MISSING";
