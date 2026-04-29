<?php
// Configuration
$servername = "localhost";
$username = "Shubham";
$password = "Shubham";
$dbname = "fmoji";

// Connect to Database
$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/**
 * Execute a query with prepared statements securely.
 * 
 * @param string $sql The SQL query with ? placeholders
 * @param string $types A string containing the types of the parameters (e.g. "iss")
 * @param array $params An array of parameters
 * @return mysqli_result|bool Returns a result set for SELECT, true/false for others.
 */
function db_query($sql, $types = "", $params = []) {
    global $conn;
    
    // If no parameters are provided, just run the query normally.
    if(empty($params)) {
        return mysqli_query($conn, $sql);
    }
    
    $stmt = mysqli_prepare($conn, $sql);
    if($stmt === false) {
        die("MySQL Prepare Error: " . mysqli_error($conn) . " Query: " . $sql);
    }
    
    // Bind the parameters dynamically
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    
    if(!mysqli_stmt_execute($stmt)) {
        die("MySQL Execute Error: " . mysqli_stmt_error($stmt));
    }
    
    $result = mysqli_stmt_get_result($stmt);
    
    // For queries like INSERT, UPDATE, DELETE, get_result returns false.
    // If there is no error, it means the query executed successfully.
    if($result === false) {
         if(mysqli_stmt_errno($stmt) === 0) {
             return true;
         }
         return false;
    }
    
    return $result;
}
?>
