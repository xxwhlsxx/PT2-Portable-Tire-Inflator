
<?php

$host = $_SERVER['HTTP_HOST'];
$scriptPath = $_SERVER['SCRIPT_NAME'];
$fileName = basename($scriptPath);
$directoryPath = str_replace($fileName, "", $scriptPath);

$baseUrl = "http://" . $host . $directoryPath;

define('BASE_URL', $baseUrl);

?>
