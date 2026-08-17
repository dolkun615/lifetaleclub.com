<?php
// crypto_protected/secure_hashing.php
// PROTECTED: Comparison of weak vs strong hashing

session_start();

$test_password = $_POST['test_password'] ?? 'password123';

// Generate hashes for comparison
$md5_hash = md5($test_password);
$sha1_hash = sha1($test_password);
$sha256_hash = hash('sha256', $test_password);
$bcrypt_hash = password_hash($test_password, PASSWORD_BCRYPT);
$bcrypt_hash2 = password_hash($test_password, PASSWORD_BCRYPT);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Secure Hashing Comparison - Protected</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
        }
        .protected-banner {
            background-color: #d4edda;
            border: 1px solid #28a745;
            color: #155724;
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
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input {
            width: 300px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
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
            background-color: #333;
            color: white;
        }
        .hash-value {
            font-family: monospace;
            font-size: 11px;
            word-break: break-all;
        }
        .insecure {
            background-color: #ffe7e7;
        }
        .secure {
            background-color: #d4edda;
        }
        .status-bad {
            color: #dc3545;
            font-weight: bold;
        }
        .status-good {
            color: #28a745;
            font-weight: bold;
        }
        .comparison-box {
            background-color: #e7f3ff;
            border: 1px solid #007bff;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .protection-box {
            background-color: #d4edda;
            border: 1px solid #28a745;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        a {
            color: #28a745;
        }
        code {
            background-color: #e9ecef;
            padding: 2px 6px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="protected-banner">
        🛡️ <strong>PROTECTED:</strong> Always use bcrypt or Argon2 for passwords!
    </div>

    <h2>🔐 Hashing Algorithm Comparison</h2>
    
    <p><a href="index.php">← Back to Lab Index</a></p>

    <!-- Password Input -->
    <div class="card">
        <h3>🔧 Hash Generator</h3>
        <form method="POST">
            <div class="form-group">
                <label>Enter password to hash:</label>
                <input type="text" name="test_password" value="<?php echo htmlspecialchars($test_password); ?>">
                <button type="submit">Generate Hashes</button>
            </div>
        </form>
    </div>

    <!-- Hash Comparison Table -->
    <div class="card">
        <h3>📊 Hash Results for "<?php echo htmlspecialchars($test_password); ?>"</h3>
        <table>
            <tr>
                <th>Algorithm</th>
                <th>Hash Output</th>
                <th>Length</th>
                <th>Status</th>
            </tr>
            <tr class="insecure">
                <td>MD5</td>
                <td class="hash-value"><?php echo $md5_hash; ?></td>
                <td>32 chars</td>
                <td class="status-bad">❌ INSECURE</td>
            </tr>
            <tr class="insecure">
                <td>SHA1</td>
                <td class="hash-value"><?php echo $sha1_hash; ?></td>
                <td>40 chars</td>
                <td class="status-bad">❌ INSECURE</td>
            </tr>
            <tr class="insecure">
                <td>SHA256</td>
                <td class="hash-value"><?php echo $sha256_hash; ?></td>
                <td>64 chars</td>
                <td class="status-bad">⚠️ NOT FOR PASSWORDS</td>
            </tr>
            <tr class="secure">
                <td>bcrypt (1st)</td>
                <td class="hash-value"><?php echo $bcrypt_hash; ?></td>
                <td>60 chars</td>
                <td class="status-good">✅ SECURE</td>
            </tr>
            <tr class="secure">
                <td>bcrypt (2nd)</td>
                <td class="hash-value"><?php echo $bcrypt_hash2; ?></td>
                <td>60 chars</td>
                <td class="status-good">✅ SECURE</td>
            </tr>
        </table>
    </div>

    <!-- Key Observation -->
    <div class="comparison-box">
        <h3>🔍 Key Observation</h3>
        <p><strong>MD5, SHA1, SHA256:</strong> Same password always produces the SAME hash.</p>
        <p><strong>bcrypt:</strong> Same password produces DIFFERENT hashes each time (due to random salt)!</p>
        <p>This is why rainbow tables work against MD5 but NOT against bcrypt.</p>
    </div>

    <!-- Why Each Algorithm -->
    <div class="card">
        <h3>📊 Algorithm Analysis</h3>
        <table>
            <tr>
                <th>Algorithm</th>
                <th>Speed</th>
                <th>Salt</th>
                <th>Use Case</th>
            </tr>
            <tr>
                <td>MD5</td>
                <td>Very Fast (bad)</td>
                <td>❌ None</td>
                <td>File checksums only (NOT passwords)</td>
            </tr>
            <tr>
                <td>SHA1</td>
                <td>Very Fast (bad)</td>
                <td>❌ None</td>
                <td>Legacy systems (avoid)</td>
            </tr>
            <tr>
                <td>SHA256</td>
                <td>Fast (bad for passwords)</td>
                <td>❌ None built-in</td>
                <td>Data integrity, signatures</td>
            </tr>
            <tr>
                <td>bcrypt</td>
                <td>Slow (good!)</td>
                <td>✅ Automatic</td>
                <td>✅ PASSWORD HASHING</td>
            </tr>
            <tr>
                <td>Argon2</td>
                <td>Slow (good!)</td>
                <td>✅ Automatic</td>
                <td>✅ PASSWORD HASHING (newest)</td>
            </tr>
        </table>
    </div>

    <div class="protection-box">
        <h4>🛡️ Rules for Password Hashing:</h4>
        <ul>
            <li>✅ ALWAYS use <code>password_hash()</code> and <code>password_verify()</code></li>
            <li>✅ Use <code>PASSWORD_BCRYPT</code> or <code>PASSWORD_ARGON2ID</code></li>
            <li>❌ NEVER use MD5, SHA1, or SHA256 for passwords</li>
            <li>❌ NEVER create your own hashing scheme</li>
            <li>❌ NEVER store passwords in plain text</li>
        </ul>
    </div>
</body>
</html>
