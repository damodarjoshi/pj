<?php
function logEvent($message, $level = 'INFO') {
    $logFile = 'app_log.txt';
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[$timestamp] [$level] $message";

    $fh = fopen($logFile, 'a') or die("Unable to open log file!");

    if($fh===false){
        fwrite($fh,"Cannot poen file");
        return false;

}
fwrite($fh,$logEntry);
    fclose($fh);
    return true;
}

logEvent("User logedin successfully.".get_current_user(), 'INFO');
logEvent("Database connection failed.", 'ERROR');

echo file_get_contents('app_log.txt');
?>