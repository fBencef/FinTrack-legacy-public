<?php

include("_database.php"); //Moved database credentials to external file for data safety (gitignore)
function createConnection() {
    $isRemoteServer = false;
    
    if($isRemoteServer){
        $database = getRemoteServerDetails();

        $servername = $database[0];
        $username = $database[1];
        $password = $database[2];
        $dbname = $database[3];

        // Create connection
        global $conn;
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Check connection
        if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
        }
        
        $conn->set_charset("utf8");

        return $conn;
    }
    else {
        $database = getLocalServerDetails();

        $servername = $database[0];
        $username = $database[1];
        $password = $database[2];
        $dbname = $database[3];

        // Create connection
        global $conn;
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Check connection
        if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
        }
        //echo "Connected successfully";

        return $conn;
    }

}

?>