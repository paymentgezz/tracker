<!DOCTYPE html>
<html>
<head>
    <title>Pelacak IP by GZZPL</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 600px; 
            margin: 50px auto; 
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        input, button {
            padding: 10px;
            margin: 5px;
            font-size: 16px;
        }
        input {
            width: 200px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        button {
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            background: #e8f5e8;
            border-radius: 5px;
        }
        .error {
            background: #ffe8e8;
            color: #d63031;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🌍 Pelacak IP Sederhana</h2>
        
        <form method="POST">
            <input type="text" name="ip" placeholder="Contoh: 8.8.8.8" required>
            <button type="submit">Lacak IP</button>
        </form>

        <?php
        if ($_POST) {
            $ip = $_POST['ip'];
            
            // Validasi IP
            if (!filter_var($ip, FILTER_VALIDATE_IP)) {
                echo '<div class="error">IP tidak valid!</div>';
            } else {
                // Ambil data dari API
                $data = json_decode(file_get_contents("http://ip-api.com/json/$ip"), true);
                
                if ($data['status'] == 'success') {
                    echo '<div class="result">';
                    echo '<h3>Hasil untuk: ' . $ip . '</h3>';
                    echo '<p><strong>Negara:</strong> ' . $data['country'] . '</p>';
                    echo '<p><strong>Kota:</strong> ' . $data['city'] . '</p>';
                    echo '<p><strong>ISP:</strong> ' . $data['isp'] . '</p>';
                    echo '<p><strong>Lokasi:</strong> ' . $data['lat'] . ', ' . $data['lon'] . '</p>';
                    echo '</div>';
                } else {
                    echo '<div class="error">Gagal melacak IP!</div>';
                }
            }
        }
        ?>
    </div>
</body>
</html>