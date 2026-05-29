<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

$sqlFile = __DIR__ . '/rndtd_novopack.sql';
$sql = file_get_contents($sqlFile);

// Remove MySQL comments and settings
$lines = explode("\n", $sql);
$cleanedLines = [];

foreach ($lines as $line) {
    $line = trim($line);
    // Skip MySQL-specific settings and comments
    if (empty($line) || 
        substr($line, 0, 2) === '--' ||
        substr($line, 0, 2) === '/*' ||
        strpos($line, 'SET ') === 0 ||
        strpos($line, 'START TRANSACTION') === 0 ||
        strpos($line, 'COMMIT') === 0 ||
        strpos($line, '/*!') === 0) {
        continue;
    }
    $cleanedLines[] = $line;
}

$cleanedSql = implode("\n", $cleanedLines);

// Split by semicolon
$statements = array_filter(
    array_map('trim', explode(';', $cleanedSql)),
    function($s) { return !empty($s); }
);

$count = 0;
foreach ($statements as $statement) {
    try {
        // Fix MySQL data types for SQLite
        $statement = str_replace('bigint(20) UNSIGNED', 'INTEGER', $statement);
        $statement = str_replace('varchar(255)', 'TEXT', $statement);
        $statement = str_replace('text', 'TEXT', $statement);
        $statement = str_replace('int(10) UNSIGNED', 'INTEGER', $statement);
        $statement = str_replace('ENGINE=InnoDB', '', $statement);
        $statement = preg_replace('/AUTO_INCREMENT=\d+/', '', $statement);
        $statement = preg_replace('/COLLATE=\w+/', '', $statement);
        
        DB::statement($statement);
        $count++;
        echo "✓ Executed statement $count\n";
    } catch (Exception $e) {
        echo "✗ Error: " . $e->getMessage() . "\n";
        echo "  Statement: " . substr($statement, 0, 100) . "...\n";
    }
}

echo "\nDatabase imported! Executed $count statements.\n";
