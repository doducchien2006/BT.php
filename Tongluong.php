    <?php
    $staffs = file('nhanvien.txt', FILE_IGNORE_NEW_LINES);
    $data = [];
    $sum = 0;

    foreach($staffs as $staff){
        list($name, $salary) = explode('=', $staff);
        $data[$name] = $salary;
        echo "Tiền lương của từng nhân viên là: $name = $salary <br>";
        if($salary > 0){
            $sum += $salary;
        }
    }
    echo "<br><b>Tổng tiền lương tháng của nhân viên là: $sum</b>";
    ?>
