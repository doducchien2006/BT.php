<!-- $lines = [
  "name=Chien",
  "age=22",
  "city=Ha Noi"
]; -->
<!-- Dùng foreach, explode, và list để chuyển thành mảng: -->
<?php
$lines = [
  "name=Chien",
  "age=22",
  "city=Ha Noi"
];
$data = [];
foreach($lines as $line ){
    list($key, $value) = explode('=', $line);
    $data[$key] = $value;
    echo"Sau khi tach: $key => $value <br>";
}

?>
