<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1204, initial-scale=1.0">
    <title>PHP Built-in Function ฟังก์ชันที่มีำร้อมใช้ใน php</title>
</head>
<body>
    <h1>PHP Built-in Function ฟังก์ชันที่มีพร้อมใช้ใน php</h1>
    <h2>ทดสอบการใช้ Function data</h2>
    <?php
        echo"วันนี้วันที่" . date("d/m/Y"). "<br>";
        echo"เวลาปัจจุบัน" . date("H/i/sa"). "<br>";
        echo"วันที่เป็นวัน" . date( "l"). "<br>";

    ?>
    <h2>ทดสอบการใช้ function date_diff</h2>
<?php
    $date1 = date_create("2005-08-21");   
    $date2 = date_create("2025-12-11");   

    $diff = date_diff($date1, $date2);    

    echo "จำนวนวันระหว่างวันที่ 21 สิงหาคม 2005 ถึง 11 ธันวาคม 2025 คือ"
        . $diff->days . "วัน<br>";

    echo "หรือเท่ากับ" . $diff->y . "ปี,"
                        . $diff->m . "เดือน,"
                        . $diff->d . "วัน<br>";
?>

    <h2>ทดสอบการใช้ Math function</h2>
    <?php
    $num1 = 10;
    $num2 = 15.3;
    $pi = 3.14159;
    echo"ค่าปัดขึ้นของ $num1 คือ".ceil($num1)  ."<br>";
    echo"ค่าปัดลงของ $num2 คือ".floor($num2)  ."<br>";
    echo"ค่าของ pi ปัดเป็นทศนิยม 2 ตำแหน่ง  คือ".round($pi, 2)  ."<br>";
    echo "ค่าของ pi คือ".pi() ."<br>";
    echo "ค่ายกกำลัง 3 ของ 5 คือ".pow(5,3) ."<br>";
    echo "ค่ารากสองของ 49 คือ".sqrt(49) ."<br>";
    echo "ค่าสุ่มระหว่าง 1 ถึง 100 คือ".rand(1,100) ."<br>";
    echo "ค่าสุ่มระหว่าง 50 ถึง 150 คือ".rand(2,100) ."<br>";
    echo "ค่าสุ่มคือ ".rand() ."<br>";
    echo "ค่าสูงสุดในชุดตัวเลข (3, 7, 2, 9, 4)".max(7, 2, 9, 4) ."<br>";
    echo "ค่าสูงสุดในชุดตัวเลข (3, 7, 2, 9, 4)".max(7, 2, 9, 4) ."<br>";
    ?>

   <h2>ทดสอบการใช้ String Function</h2>
<?php
    $str = "Hello PHP Function";
    echo "ความยาวของสตริง '$str' คือ " . strlen($str) . "ตัวอักษร<br>";
    echo "สตริง '$str' เมื่อเเปลงเป็นตัวพิมพ์ใหญ่ทั้งหมด คือ " . strtoupper($str) . "<br>";
    echo "สตริง '$str' เมื่อเเปลงเป็นตัวพิมพ์เล็กทั้งหมด คือ " . strtolower($str) . "<br>";
    echo "สตริง '$str' เมื่อเเปลงเป็นตัวพิมพ์ใหญ๋ตัวเเรก คือ " . ucfirst($str) . "<br>";
    echo "สตริง '$str' เมื่อเเปลงเป็นตัวพิมพ์ใหญ่ทุกคำ คือ " . ucwords($str) . "<br>";
    $substr = "PHP";
    echo "ตำแหน่งของคำว่า '$substr' ในสตริง '$str' คือ " . strpos($str, $substr) . "<br>";
    $replace = str_replace("Function", "ฟังก์ชัน", $str);
    echo "เมื่อแทนที่คำว่า 'Function' ด้วย 'ฟังก์ชัน' จะได้สตริงใหม่คือ '$replace'<br>";
    $str2  = "   PHP     Function        with        spaces";
    echo "สตริงก่อนลบช่องว่างด้านหน้าและด้านหลัง: " . $str2 . "<br>";
    echo "สตริงหลังลบช่องว่างด้านหน้าและด้านหลัง: " . trim($str2) . "<br>";
?>

<?php myFooter("Jiraporn Laemee"); ?>
</body>
</html>

<?php
function myFooter($myname) {
    echo "<footer><hr>";
    echo "<p>PHP Built-in Function Example &copy; 2024</p>";
    echo "<p>สร้างโดย : jiraporn laemee</p>";
    echo "</footer>";
}
?>
