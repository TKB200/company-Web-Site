<?php
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
  header('Location: index.php'); exit;
}
function clean($s){return trim(substr(filter_var($s, FILTER_SANITIZE_STRING),0,1000));}
$name = clean($_POST['name'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
$message = clean($_POST['message'] ?? '');
if(!$name || !$email || !$message){
  header('Location: index.php?success=0'); exit;
}
$log = sprintf("[%s] %s <%s>\n%s\n---\n", date('c'), $name, $email, $message);
$file = __DIR__ . '/storage/messages.txt';
file_put_contents($file, $log, FILE_APPEND | LOCK_EX);
// Optionally: mail() can be added here if configured on server
header('Location: index.php?success=1'); exit;
