<?php
// crypto_vulnerable/weak_hashing.php
// VULNERABILITY: Using MD5 for password hashing

session_start();

// VULNERABILITY: MD5 hashed passwords (easily cracked)
$users_database = [
    ['id' => 1, 'username' => 'admin', 'password_hash' => '0192023a7bbd73250516f069df18b500', 'original' => 'admin123'],
    ['id' => 2, 'username' => 'john_doe', 'password_hash' => '482c811da5d5b4bc6d497ffa98491e38', 'original' => 'password123'],
    ['id' => 3, 'username' => 'jane_smith', 'password_hash' => '5f4dcc3b5aa765d61d8327deb882cf99', 'original' => 'password'],
    ['id' => 4, 'username' => 'bob_wilson', 'password_hash' => 'e10adc3949ba59abbe56e057f20f883e', 'original' => '123456'],
];

$crack_result = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hash_to_crack'])) {
    $hash = trim($_POST['hash_to_crack']);
    
    // Common passwords to try (rainbow table simulation)
    $common_passwords = [
        'password', 'password123', '123456', 'admin', 'admin123',
        'letmein', 'welcome', 'monkey', 'dragon', 'master',
        'qwerty', 'login', 'abc123', 'iloveyou', 'sunshine'
    ];
    
    foreach ($common_passwords as $pwd) {
        if (md5($pwd) === $hash) {
            $crack_result = "✅ CRACKED! The password is: <strong>$pwd</strong>";
            break;
        }
    }
    
    if (!$crack_result) {
        $crack_result = "❌ Not found in common password list. Try an online MD5 database.";
    }
}

$demo_hash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password_to_hash'])) {
    $pwd = $_POST['password_to_hash'];
    $demo_hash = md5($pwd);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Weak Hashing (MD5) - Vulnerable</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
        }
        .warning-banner {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .card {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .database-view {
            background-color: #ffe7e7;
            border: 1px solid #dc3545;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #dc3545;
            color: white;
        }
        .hash-column {
            font-family: monospace;
            font-size: 12px;
            background-color: #fff3cd;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-family: monospace;
        }
        button {
            background-color: #dc3545;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .result {
            padding: 15px;
            border-radius: 4px;
            margin-top: 15px;
            background-color: #d4edda;
        }
        .comparison-table {
            margin-top: 20px;
        }
        .comparison-table th {
            background-color: #333;
        }
        .secure {
            color: #28a745;
        }
        .insecure {
            color: #dc3545;
        }
        .vulnerability-box {
            background-color: #ffe7e7;
            border: 1px solid #cc0000;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        a {
            color: #007bff;
        }
        code {
            background-color: #e9ecef;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="warning-banner">
        ⚠️ <strong>VULNERABILITY:</strong> MD5 is NOT secure for password hashing!
    </div>

    <h2>🔓 Weak Hashing (MD5)</h2>
    
    <p><a href="index.php">← Back to Lab Index</a></p>

    <!-- Database View with MD5 Hashes -->
    <div class="database-view">
        <h3>📊 Database View (MD5 Hashed Passwords)</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Password Hash (MD5)</th>
            </tr>
            <?php foreach ($users_database as $user): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo htmlspecialchars($user['username']); ?></td>
                <td class="hash-column"><?php echo $user['password_hash']; ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p style="margin-top: 10px;">
            These look secure, right? They're hashed! But watch what happens when we try to crack them...
        </p>
    </div>

    <!-- MD5 Cracker Demo -->
    <div class="card">
        <h3>🔨 MD5 Hash Cracker (Simulation)</h3>
        <p>Paste any MD5 hash from above and try to crack it:</p>
        
        <form method="POST">
            <div class="form-group">
                <label>MD5 Hash to Crack:</label>
                <input type="text" name="hash_to_crack" placeholder="e.g., 5f4dcc3b5aa765d61d8327deb882cf99" required>
            </div>
            <button type="submit">Crack Hash</button>
        </form>
        
        <?php if ($crack_result): ?>
            <div class="result">
                <?php echo $crack_result; ?>
            </div>
        <?php endif; ?>
        
        <p style="margin-top: 15px; font-size: 14px;">
            <strong>Try these hashes:</strong><br>
            <code>5f4dcc3b5aa765d61d8327deb882cf99</code> (jane_smith)<br>
            <code>e10adc3949ba59abbe56e057f20f883e</code> (bob_wilson)
        </p>
    </div>

    <!-- Hash Generator -->
    <div class="card">
        <h3>🔧 MD5 Hash Generator</h3>
        <p>See how MD5 hashing works:</p>
        
        <form method="POST">
            <div class="form-group">
                <label>Password to Hash:</label>
                <input type="text" name="password_to_hash" placeholder="Type any password">
            </div>
            <button type="submit">Generate MD5 Hash</button>
        </form>
        
        <?php if ($demo_hash): ?>
            <div class="result">
                <strong>MD5 Hash:</strong> <code><?php echo $demo_hash; ?></code>
            </div>
        <?php endif; ?>
    </div>

    <!-- Comparison Table -->
    <div class="card">
        <h3>📊 Hashing Algorithm Comparison</h3>
        <table class="comparison-table">
            <tr>
                <th>Algorithm</th>
                <th>Speed</th>
                <th>Security</th>
                <th>Use For Passwords?</th>
            </tr>
            <tr>
                <td>MD5</td>
                <td>Very Fast (billions/sec)</td>
                <td class="insecure">❌ Broken</td>
                <td class="insecure">❌ NEVER</td>
            </tr>
            <tr>
                <td>SHA1</td>
                <td>Very Fast</td>
                <td class="insecure">❌ Broken</td>
                <td class="insecure">❌ NEVER</td>
            </tr>
            <tr>
                <td>SHA256</td>
                <td>Fast</td>
                <td>⚠️ OK for data</td>
                <td class="insecure">❌ Too fast</td>
            </tr>
            <tr>
                <td>bcrypt</td>
                <td>Slow (intentionally)</td>
                <td class="secure">✅ Secure</td>
                <td class="secure">✅ YES</td>
            </tr>
            <tr>
                <td>Argon2</td>
                <td>Slow (intentionally)</td>
                <td class="secure">✅ Secure</td>
                <td class="secure">✅ YES (Best)</td>
            </tr>
        </table>
    </div>

    <div class="vulnerability-box">
        <h4>🎯 What's Wrong With MD5?</h4>
        <ul>
            <li>It's too fast — attackers can try billions of hashes per second</li>
            <li>Rainbow tables exist — pre-computed hashes for millions of passwords</li>
            <li>No salt — same password always produces same hash</li>
            <li>Online databases can crack most MD5 hashes instantly</li>
        </ul>
        
        <h4>✅ How to Fix:</h4>
        <ul>
            <li>Use <code>password_hash()</code> in PHP (uses bcrypt by default)</li>
            <li>Use <code>password_verify()</code> to check passwords</li>
            <li>Each password gets unique salt automatically</li>
        </ul>
    </div>
</body>
</html>
