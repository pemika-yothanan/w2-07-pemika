<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรแกรมคำนวณพื้นที่สามเหลี่ยม</title>

    <style>
        
        body {
            background-color: #fff0f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: 'Tahoma', sans-serif;
        }

        .result-card {
            background-color: #ffffff;  
            width: 400px;               
            padding: 30px;              
            border-radius: 16px;        
            box-shadow: 0px 8px 24px rgba(234, 84, 85, 0.1); 
            border: 2px solid #fcc2d7;  
            border-top: 8px solid #ff85a2; 
            text-align: center;         
        }

        .title-text {
            color: #d6336c;             
            font-size: 24px;
            margin-bottom: 20px;        
        }

        .info-text {
            color: #495057;           
            font-size: 16px;
            margin: 10px 0;             
            background-color: #fff5f5;  
            padding: 8px;               
            border-radius: 8px;         
        }

        .area-result {
            margin-top: 25px;
            padding: 15px;
            background-color: #fff0f6;  
            border: 2px dashed #ff85a2; 
            border-radius: 10px;
            font-size: 20px;
            color: #c2255c;            
            font-weight: bold;
        }

        .back-link {
            display: inline-block;      
            margin-top: 25px;
            padding: 10px 20px;
            background-color: #ff85a2;  
            color: white;               
            text-decoration: none;      
            border-radius: 8px;        
            font-weight: bold;
            transition: background-color 0.2s; 
        }

        .back-link:hover {
            background-color: #e64980;  
        }

        .error-text {
            color: #fa5252;
            font-weight: bold;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

    <div class="result-card">
        
        <h2 class="title-text">ผลลัพธ์การคำนวณ</h2>

        <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
                $base = floatval($_POST['base']);
                $height = floatval($_POST['height']);

                $area = 0.5 * $base * $height;

                echo "<p class='info-text'>ความยาวฐาน: <b>" . $base . "</b> เซนติเมตร</p>";
                echo "<p class='info-text'>ความสูง: <b>" . $height . "</b> เซนติเมตร</p>";
                echo "<div class='area-result'>พื้นที่สามเหลี่ยมที่ได้คือ: <br> " . number_format($area, 2) . " ตารางเซนติเมตร</div>";
            } else {
                echo "<p class='error-text'>ข้อผิดพลาด: ไม่พบข้อมูลสำหรับการคำนวณ</p>";
        }
        ?>

        <a href="index.php" class="back-link">กลับไปหน้าแรก</a>

    </div>

</body>
</html>