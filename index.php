<!-- $lines = [
  "username=admin",
  "password=123456",
  "email=admin@example.com"
];  -->
<?php
$lines = [
  "username=admin",
  "password=123456",
  "email=admin@example.com"
];
$tach = [];
foreach($lines as $line){
    list($key, $value) = explode('=', $line);
    $tach[$key] = $value;
    echo"Sau khi tach: $key = $value <br>";
} 
?>