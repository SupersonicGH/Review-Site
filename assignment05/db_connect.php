<?php
//remove ".." before submitting
$credits = "../home/ad/ju997222/credentials/db-credentials.txt";

$file = fopen($credits, "r");

$contents = fread($file, filesize($credits));

fclose($file);

$config = parse_ini_string($contents);

//print_r($config);
$mysqli = new mysqli("127.0.0.1", $config["DB_USERNAME"], $config["DB_PASSWORD"], $config["DB_NAME"]);
if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ")" . $mysqli->connect_error;
    exit();
} else {
    //print("connected to MySQL");
}
//$mysqli->close();
?>