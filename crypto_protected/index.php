<?php
// crypto_protected/index.php
// Main page with links to protected examples

session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cryptographic Protection Lab - Secure</title>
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
        .card h3 {
            margin-top: 0;
        }
        a.button {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        a.button:hover {
            background-color: #218838;
        }
        .protection-list {
            background-color: #d4edda;
            border: 1px solid #28a745;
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
    <div class="protected-banner">
        🛡️ <strong>PROTECTED:</strong> This lab demonstrates proper cryptographic practices!
    </div>

    <h1>🔐 Cryptographic Protection Lab</h1>

    <div class="card">
        <h3>1. Secure Password Storage (bcrypt)</h3>
        <p>See how passwords should be hashed with bcrypt.</p>
        <a href="secure_passwords.php" class="button">View Example</a>
    </div>

    <div class="card">
        <h3>2. Secure Hashing Comparison</h3>
        <p>Compare MD5 vs bcrypt and see why bcrypt is secure.</p>
        <a href="secure_hashing.php" class="button">View Example</a>
    </div>

    <div class="card">
        <h3>3. Environment Variables for Secrets</h3>
        <p>See how to properly store API keys and credentials.</p>
        <a href="secure_secrets.php" class="button">View Example</a>
    </div>

    <div class="card">
        <h3>4. Encrypted Sensitive Data</h3>
        <p>See how credit cards and SSN should be encrypted.</p>
        <a href="secure_encryption.php" class="button">View Example</a>
    </div>

    <div class="card">
        <h3>5. Strong Encryption (AES-256)</h3>
        <p>See proper encryption with AES-256-GCM.</p>
        <a href="strong_encryption.php" class="button">View Example</a>
    </div>

    <div class="card">
        <h3>6. Secure Data Transmission (HTTPS)</h3>
        <p>See why HTTPS is essential for all sensitive data.</p>
        <a href="secure_transmission.php" class="button">View Example</a>
    </div>

    <div class="protection-list">
        <h4>🛡️ Protections Demonstrated:</h4>
        <ul>
            <li>✅ Passwords hashed with bcrypt (automatic salt)</li>
            <li>✅ Secrets stored in environment variables</li>
            <li>✅ Sensitive data encrypted with AES-256</li>
            <li>✅ Strong encryption algorithms only</li>
            <li>✅ HTTPS for all data transmission</li>
            <li>✅ Proper key management</li>
        </ul>
    </div>
</body>
</html>
