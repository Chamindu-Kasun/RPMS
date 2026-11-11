<?php
namespace App\Core;

// Global PDO class - Handles database connection and provides a single shared PDO instance for the application.
use PDO;

// Database connection class
class Database
{
    // Holds the single, shared database connection
    private static ?PDO $connection = null;

    public static function connection(array $db): PDO
    {
        // Only connect if haven't already 
        if (self::$connection === null) {
            
            // Build the connection string 
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                $db['host'], $db['port'], $db['name'], $db['charset']
            );

            // Create the PDO connection 
            self::$connection = new PDO($dsn, $db['user'], $db['password'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw errors 
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Return data as key=>value arrays
                PDO::ATTR_EMULATE_PREPARES   => false,                  // Use true prepared statements (stops SQL injection)
            ]);
        }
        
        // Return the active connection
        return self::$connection;
    }
}