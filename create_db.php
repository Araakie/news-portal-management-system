<?php
try {
    $dbh = new PDO('mysql:host=127.0.0.1', 'root', '');
    $dbh->exec('CREATE DATABASE IF NOT EXISTS db_portal_berita;');
    echo "Database check successful.\n";
} catch (Exception $e) {
    echo "Could not connect to MySQL: " . $e->getMessage() . "\n";
}
