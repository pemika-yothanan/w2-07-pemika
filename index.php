<!DOCTYPE html>
<html lang="th">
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

        .form-card {
            background-color: #ffffff;  
            width: 400px;               
            padding: 35px 30px;        
            border-radius: 16px;        
            box-shadow: 0px 8px 24px rgba(234, 84, 85, 0.1); 
            border: 2px solid #fcc2d7;  
            border-top: 8px solid #ff85a2; 
        }

        .form-card h1 {
            text-align: center;        
            color: #d6336c;             
            font-size: 24px;            
            margin-top: 0;
            margin-bottom: 25px;        
        }

        .form-card label {
            display: block;             
            font-size: 15px;
            font-weight: bold;          
            color: #495057;             
            margin-bottom: 8px;         
        }

        .form-card input[type="number"] {
            width: 100%;                
            padding: 12px;              
            border: 2px solid #dee2e6;  
            border-radius: 8px;         
            font-size: 16px;
            box-sizing: border-box;     
            margin-bottom: 20px;        
            transition: all 0.2s ease-in-out; 
        }

        .form-card input[type="number"]:focus {
            border-color: #ff85a2;      
            background-color: #fff5f5;  
            outline: none;              
        }

        .form-card button[type="submit"] {
            width: 100%;
            padding: 14px;
            background-color: #ff85a2;  
            color: white;              
            font-size: 16px;
            font-weight: bold;
            border: none;               
            border-radius: 8px;         
            cursor: pointer;           
            transition: background-color 0.2s; 
        }

        .form-card button[type="submit"]:hover {
            background-color: #e64980;  
        }
    </style>

</head>

<body>

    <div class="form-card">
        
        <h1>โปรแกรมคำนวณพื้นที่สามเหลี่ยม ✨</h1>

        <form action="result.php" method="POST">
            <label for="base">ความยาวฐาน (ซม.):</label>
            <input type="number" step="any" name="base" id="base" required placeholder="ตัวอย่าง: 12.5">

            <label for="height">ความสูง (ซม.):</label>
            <input type="number" step="any" name="height" id="height" required placeholder="ตัวอย่าง: 8">

            <button type="submit">คำนวณพื้นที่</button>
        </form>

    </div>

</body>
</html>