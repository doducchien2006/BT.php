<?php
$docs  = file('data.txt', FILE_IGNORE_NEW_LINES); 
$data = [];
foreach ($docs as $doc) {
    list($key, $value) = explode('=', $doc); 
    $data[$key] = (int)$value; 
}
echo"A = ". $data['A']."<br>";
echo"B = ". $data['B']."<br>";
$chuyendiem = 15;
echo"Số điểm cần chuyển là: $chuyendiem"."<br>";
    if($data['A'] >=$chuyendiem){
        $data['A'] -= $chuyendiem;
        $data['B'] += $chuyendiem; 
        echo "B + $chuyendiem = " . ($data['B'])."<br>";
        echo" Số điểm đã chuyển từ A sang B:$chuyendiem <br>";
    }
    else{
        echo "Số điểm không đủ để chuyển";
    }
$ghi = "A=" . $data['A'] . "\n" . "B=" . $data['B'];
file_put_contents('data.txt',$ghi);
if($data['A'] >=$chuyendiem){
echo "Sau khi chuyển điểm"."<br>";
echo "A = ".$data['A']."<br>";
echo "B = ".$data['B']."<br>"; 
}
?>