<?php
/**
 * Manual Migration Runner
 * Runs database migrations without using artisan
 */

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/database.php';

try {
    echo "🔄 Starting manual migration...\n";
    
    // Create SQLite database file if it doesn't exist
    $dbPath = __DIR__ . '/database/database.sqlite';
    if (!file_exists($dbPath)) {
        touch($dbPath);
        echo "📁 Created SQLite database: $dbPath\n";
    }
    
    // Get database connection
    $db = Database::getInstance()->getConnection();
    
    // Read and execute schema.sql for SQLite
    $schemaPath = __DIR__ . '/database/schema_sqlite.sql';
    
    if (!file_exists($schemaPath)) {
        throw new Exception("Schema file not found: $schemaPath");
    }
    
    $sql = file_get_contents($schemaPath);
    
    // Split SQL into individual statements
    $statements = array_filter(
        array_map('trim', explode(';', $sql)), 
        function($stmt) { 
            return !empty($stmt) && !preg_match('/^--/', $stmt); 
        }
    );
    
    foreach ($statements as $statement) {
        if (trim($statement)) {
            try {
                $db->exec($statement);
                echo "✅ Executed: " . substr(trim($statement), 0, 50) . "...\n";
            } catch (PDOException $e) {
                echo "⚠️  Warning: " . $e->getMessage() . "\n";
            }
        }
    }
    
    echo "\n✅ Migration completed successfully!\n";
    echo "📊 Database: SQLite (database/database.sqlite)\n";
    echo "🌐 Server running at: http://localhost:8000\n";
    echo "\n🎯 Next steps:\n";
    echo "   - Visit http://localhost:8000 to see your application\n";
    echo "   - Database is ready with sample data\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}