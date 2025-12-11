<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Built-in Function ฟังก์ชันพร้อมใช้ใน php</title>
</head>
<body>
    <h1>PHP Built-in Function ฟังก์ชันพร้อมใช้ใน php</h1>
    <h2>ทดสอบการใช้ function date()</h2>
    <?php  
        echo"วันนี้วันที่". date("d/m/y") ."<br>";
        echo "เวลาปัจจุบัน". date("H:i:sa") ."<br>";
        echo "วันนี้เป็นวัน". date(" l");
    ?>
    <h2>ทดสอบการใช้ function date_diff</h2>
    <?php  
    $date1 = date_create("2005-12-21");
    $date2 = date_create($datetime = 'now');
    $diff = date_diff($date1, $date2);
    echo "จำนวนวันระหว่างวันที่ 21 มกราคม 2005 ถึง 12 มิถุนายน 2025 คือ". $diff->days. "วัน<br>";
    echo "หรือเท่ากับ ". $diff->y ."ปี," . $diff->m . "เดือน," . $diff->d . "วัน<br>";
    ?>
    <h2>ทดสอบการใช้ match function</h2>
    <?php 
        $num1 = 10.3;
        $num2 = 15.7;
        $pi = 3.14159;
        echo "ค่าปัดขึ้นเอง $num1 คือ " .ceil($num1)."<br>"; 
        echo "ค่าปัดลงของ $num2 คือ ".ceil($num2)."<br>";
        echo "ค่าของ pi ปัดเป็นทศนิยม 2 ตำแหน่ง คือ " . round($pi,2) ."<br>";
        echo "ค่าของ pi คือ " . pi() ."<br>";
        echo "ค่ายกกำลัง 3 ของ 5 คือ " .pow(5,3) ."<br>"; 
        echo "ค่ารากที่สองของ 49 คือ " . sqrt(49) ."<br>";
        echo "ค่าสุ่มระหว่าง 1 ถึง 100 คือ " . rand(1,100) ."<br>";
        echo "ค่าสุ่มระหว่าง 50 ถึง 150 คือ " . rand(50,150) ."<br>";
        echo "ค่าสุ่ม คือ " . rand() ."<br>";
        $arr = array(3,5,1,8,2);
        echo "ค่าสูงสุดใน Array คือ ". max($arr) ."<br>";
        echo "ค่าต่ำสุดใน Array คือ ". min($arr) ."<br>";
    ?>
    <h2>ทดสอบการใช้ String Function</h2>
<?php 
    $str = "PHP Built-in Function ฟังก์ชันพร้อมใช้ใน php"; 
    echo "ความยาวของสตริง '$str' คือ " . strlen($str) ." ตัวอักษร<br>";
    echo "สตริง '$str' เมื่อแปลงเป็นตัวพิมพ์ใหญ่ทั้งหมด คือ " . strtoupper($str) . "<br>";
    echo "สตริง '$str' เมื่อแปลงเป็นตัวพิมพ์เล็กทั้งหมด คือ " . strtolower($str) . "<br>";
    echo "สตริง '$str' เมื่อแปลงเป็นตัวพิมพ์ใหญ่ตัวแรก คือ " . ucfirst($str) . "<br>";
    echo "สตริง '$str' เมื่อแปลงเป็นตัวพิมพ์ใหญ่ทุกคำ คือ " . ucwords($str) . "<br>";

    $substr = "PHP";
    echo "ตำแหน่งของคำว่า '$substr' ในสตริง '$str' คือ " . strpos($str, $substr) . "<br>";

    $replace = str_replace("Function","ฟังก์ชัน", $str);
    echo "เมื่อแทนคำว่า 'Function' ด้วย 'ฟังก์ชัน' จะได้สตริงใหม่คือ '$replace'<br>";

    $str2 = "   PHP     Function    with    Spaces  ";
    echo "สตริงก่อนลบช่องว่างด้านหน้าและด้านหลัง: '" . $str2 ."'<br>";
    echo "สตริงหลังลบช่องว่างด้านหน้าและด้านหลัง: '" . trim($str2) ."'<br>";
    ?>
    <?php myFooter("Amonkung"); //เรียกใช้ function ?>
</body>
</html>

<?php  
    function myFooter($myname){
        echo "<footer><hr>";
        echo "<center><p>PHP Built-in Function Example &copy; 2024</center></p>";
        echo "<center><p>สร้างโดย: $myname</center></p>";
        echo "</footer>";
    }
?>