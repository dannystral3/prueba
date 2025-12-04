<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Directorio de Usuarios</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            color: white;
            margin-bottom: 40px;
        }
        
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        .header p {
            font-size: 1.1em;
            opacity: 0.9;
        }
        
        .stats {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .stat-card {
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
            min-width: 150px;
        }
        
        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: #667eea;
        }
        
        .stat-label {
            color: #666;
            margin-top: 5px;
        }
        
        .table-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        th {
            padding: 20px;
            text-align: left;
            font-weight: 600;
            font-size: 0.95em;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        
        tbody tr {
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }
        
        tbody tr:hover {
            background: #f8f9ff;
            transform: scale(1.01);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.1);
        }
        
        td {
            padding: 18px 20px;
            color: #333;
        }
        
        .user-icon {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            color: white;
            font-weight: bold;
            margin-right: 10px;
            vertical-align: middle;
        }
        
        .name-cell {
            display: flex;
            align-items: center;
        }
        
        .username {
            color: #667eea;
            font-weight: 500;
        }
        
        .email {
            color: #555;
        }
        
        .city {
            display: inline-block;
            background: #e8ecff;
            padding: 6px 12px;
            border-radius: 20px;
            color: #667eea;
            font-size: 0.9em;
            font-weight: 500;
        }
        
        .loading {
            text-align: center;
            padding: 40px;
            color: white;
            font-size: 1.2em;
        }
        
        .error {
            background: #ff4757;
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin: 20px;
        }
        
        @media (max-width: 768px) {
            .header h1 {
                font-size: 1.8em;
            }
            
            table {
                font-size: 0.9em;
            }
            
            th, td {
                padding: 12px 10px;
            }
            
            .user-icon {
                width: 30px;
                height: 30px;
                line-height: 30px;
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 Directorio de Usuarios</h1>
            <p>Datos en tiempo real desde JSONPlaceholder API</p>
        </div>

        <?php
        // Función para consumir la API
        function getUsersFromAPI() {
            $url = 'https://jsonplaceholder.typicode.com/users';
            
            // Usar cURL para mayor control
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Accept: application/json',
                'User-Agent: PHP-API-Consumer'
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            
            if (curl_errno($ch)) {
                $error = curl_error($ch);
                curl_close($ch);
                throw new Exception("Error de conexión: " . $error);
            }
            
            curl_close($ch);
            
            if ($httpCode !== 200) {
                throw new Exception("Error HTTP: " . $httpCode);
            }
            
            $users = json_decode($response, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception("Error al decodificar JSON: " . json_last_error_msg());
            }
            
            return $users;
        }

        // Obtener iniciales del nombre
        function getInitials($name) {
            $parts = explode(' ', $name);
            if (count($parts) >= 2) {
                return strtoupper($parts[0][0] . $parts[1][0]);
            }
            return strtoupper(substr($name, 0, 2));
        }

        try {
            // Consumir la API
            $users = getUsersFromAPI();
            
            // Estadísticas
            $totalUsers = count($users);
            
            // Extraer ciudades correctamente
            $cities = array_map(function($user) {
                return $user['address']['city'];
            }, $users);
            $uniqueCities = count(array_unique($cities));
            
            // Extraer dominios de email
            $domains = array_map(function($user) {
                return explode('@', $user['email'])[1];
            }, $users);
            $uniqueDomains = count(array_unique($domains));
            
            ?>
            
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $totalUsers; ?></div>
                    <div class="stat-label">Usuarios</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $uniqueCities; ?></div>
                    <div class="stat-label">Ciudades</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $uniqueDomains; ?></div>
                    <div class="stat-label">Dominios</div>
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Usuario</th>
                            <th>Email</th>
                            <th>Ciudad</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td>
                                    <div class="name-cell">
                                        <span class="user-icon">
                                            <?php echo getInitials($user['name']); ?>
                                        </span>
                                        <?php echo htmlspecialchars($user['name']); ?>
                                    </div>
                                </td>
                                <td class="username">
                                    @<?php echo htmlspecialchars($user['username']); ?>
                                </td>
                                <td class="email">
                                    <?php echo htmlspecialchars($user['email']); ?>
                                </td>
                                <td>
                                    <span class="city">
                                        📍 <?php echo htmlspecialchars($user['address']['city']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
        <?php
        } catch (Exception $e) {
            echo '<div class="error">';
            echo '<strong>⚠️ Error:</strong> ' . htmlspecialchars($e->getMessage());
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>