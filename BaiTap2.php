
<!-- 
Yêu cầu:
Tách key/value bằng explode và list.

Ép kiểu điểm sang số nguyên.

Tính tổng các điểm và in ra:
} -->
<?php
$scores = [
  "toan=7",
  "ly=8",
  "hoa=9"
];
$sum = 0;
$data = [];
foreach($scores as $score){
    list($key, $value) = explode('=', $score);
    $data[$key] = (int)$value;
    echo "Đã tách: $key = $value<br>";
    if($value > 0){
        $sum += $value;
    }
}
echo"Kết quả của 3 môn sau khi tách: $sum";
?>