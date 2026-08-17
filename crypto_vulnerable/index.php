<?php
// crypto_vulnerable/index.php
// Main page with links to different vulnerable examples

session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cryptographic Failures Lab - Vulnerable</title>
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
        .card h3 {
            margin-top: 0;
        }
        a.button {
            display: inline-block;
            background-color: #dc3545;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        a.button:hover {
            background-color: #c82333;
        }
        .vulnerability-list {
            background-color: #ffe7e7;
            border: 1px solid #cc0000;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        code {
            background-color: #e9ecef;
            padding: 2px 6px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="warning-banner">
        ⚠️ <strong>WARNING:</strong> This lab demonstrates cryptographic failures. Do NOT use these practices in real applications!
    </div>

    <h1>🔓 Cryptographic Failures Lab</h1>

    <div class="card">
        <h3>1. Plain Text Passwords</h3>
        <p>See how passwords stored in plain text can be easily compromised.</p>
        <a href="plaintext_passwords.php" class="button">View Example</a>
    </div>

    <div class="card">
        <h3>2. Weak Hashing (MD5)</h3>
        <p>See why MD5 is not secure for password hashing.</p>
        <a href="weak_hashing.php" class="button">View Example</a>
    </div>

    <div class="card">
        <h3>3. Hardcoded Secrets</h3>
        <p>See the dangers of putting API keys and passwords in source code.</p>
        <a href="hardcoded_secrets.php" class="button">View Example</a>
    </div>

    <div class="card">
        <h3>4. Missing Encryption</h3>
        <p>See sensitive data stored without any encryption.</p>
        <a href="missing_encryption.php" class="button">View Example</a>
    </div>

    <div class="card">
        <h3>5. Weak Encryption</h3>
        <p>See how weak encryption algorithms can be broken.</p>
        <a href="weak_encryption.php" class="button">View Example</a>
    </div>

    <div class="card">
        <h3>6. Data Transmission (HTTP vs HTTPS)</h3>
        <p>See the difference between secure and insecure data transmission.</p>
        <a href="data_transmission.php" class="button">View Example</a>
    </div>

    <div class="vulnerability-list">
        <h4>🎯 Vulnerabilities to Find:</h4>
        <ul>
            <li>Passwords stored in plain text</li>
            <li>MD5 hashing (easily cracked)</li>
            <li>API keys hardcoded in source code</li>
            <li>Credit card numbers unencrypted</li>
            <li>Weak DES encryption</li>
            <li>Sensitive data sent over HTTP</li>
        </ul>
    </div>
</body>
</html>
