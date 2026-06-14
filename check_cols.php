<?php
$c = new mysqli('localhost', 'root', '', 'reyal_crm');
$res = $c->query('DESCRIBE users');
$cols = [];
while($r = $res->fetch_assoc()) $cols[] = $r['Field'];
echo implode(',', $cols);
