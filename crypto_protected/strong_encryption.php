<?php
// crypto_protected/strong_encryption.php
// PROTECTED: Strong encryption with AES-256-GCM

session_start();

// PROTECTION: Strong 32-byte key (256 bits)
$strong_key = 'ThisIsA32ByteKeyForAES256Crypto!';

// PROTECTION: AES-256-GCM encryption (authenticated encryption)
function secure_encrypt($data, $key) {
    $iv = random_bytes(12); // 12 bytes for GCM
    $tag = '';
    $encrypted = openssl_encrypt($data, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
    // Return IV + Tag + Encrypted data (all needed for decryption)
    return base64_encode($iv . $tag . $encrypted);
}

function secure_decrypt($encrypted_data, $key) {
    $data = base64_decode($encrypted_data);
    $iv = substr($data, 0, 12);
    $tag = substr($data, 12, 16);
    $encrypted = substr($data, 28);
    $decrypted = openssl_decrypt($encrypted, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
    return $decrypted;
}

// Demo data
$secret_message = "Credit Card: 4532-0151-1283-0366";

// Encrypt same message twice to show different ciphertexts
$encrypted1 = secure_encrypt($secret_message, $strong_key);
$encrypted2 = secure_encrypt($secret_message, $strong_key);

$decrypted1 = secure_decrypt($encrypted1, $strong_key);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Strong Encryption (AES-256-GCM) - Protected</title>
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
        .encryption-demo {
            background-color: #d4edda;
            border: 1px solid #28a745;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .data-box {
            background-color: #fff;
            border: 1px solid #ddd;
            padding: 15px;
            margin: 10px 0;
            border-radius: 4px;
            font-family: monospace;
            word-break: break-all;
        }
        .label {
            font-weight: bold;
            margin-bottom: 5px;
            color: #28a745;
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
            background-color: #28a745;
            color: white;
        }
        .secure {
            color: #28a745;
        }
        .insecure {
            color: #dc3545;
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
        🛡️ <strong>PROTECTED:</strong> Using AES-256-GCM (strongest encryption)!
    </div>

    <h2>🔐 Strong Encryption (AES-256-GCM)</h2>
    
    <p><a href="index.php">← Back to Lab Index</a></p>

    <!-- Encryption Demo -->
    <div class="encryption-demo">
        <h3>🔬 Encryption Demonstration</h3>
        
        <div class="label">Original Data:</div>
        <div class="data-box"><?php echo htmlspecialchars($secret_message); ?></div>
        
        <div class="label">Encrypted (1st time):</div>
        <div class="data-box"><?php echo $encrypted1; ?></div>
        
        <div class="label">Encrypted (2nd time - same data):</div>
        <div class="data-box"><?php echo $encrypted2; ?></div>
        
        <div class="label">Decrypted:</div>
        <div class="data-box"><?php echo htmlspecialchars($decrypted1); ?></div>
        
        <p style="margin-top: 15px; color: #155724;">
            ✅ <strong>Notice:</strong> Same data encrypted twice produces DIFFERENT ciphertexts (due to random IV)!
        </p>
    </div>

    <!-- Why AES-256-GCM -->
    <div class="card">
        <h3>📊 Why AES-256-GCM?</h3>
        <table>
            <tr>
                <th>Feature</th>
                <th>AES-256-GCM</th>
                <th>Why It Matters</th>
            </tr>
            <tr>
                <td>Key Size</td>
                <td class="secure">256 bits</td>
                <td>Impossible to brute force</td>
            </tr>
            <tr>
                <td>Mode</td>
                <td class="secure">GCM (Authenticated)</td>
                <td>Detects tampering</td>
            </tr>
            <tr>
                <td>IV (Nonce)</td>
                <td class="secure">Random 12 bytes</td>
                <td>Same plaintext → different ciphertext</td>
            </tr>
            <tr>
                <td>Authentication Tag</td>
                <td class="secure">16 bytes</td>
                <td>Verifies data integrity</td>
            </tr>
        </table>
    </div>

    <!-- Algorithm Comparison -->
    <div class="card">
        <h3>📊 Encryption Algorithm Comparison</h3>
        <table>
            <tr>
                <th>Algorithm</th>
                <th>Key Size</th>
                <th>Mode</th>
                <th>Status</th>
            </tr>
            <tr>
                <td>DES</td>
                <td>56 bits</td>
                <td>ECB</td>
                <td class="insecure">❌ Broken</td>
            </tr>
            <tr>
                <td>3DES</td>
                <td>168 bits</td>
                <td>CBC</td>
                <td class="insecure">⚠️ Deprecated</td>
            </tr>
            <tr>
                <td>AES-128-CBC</td>
                <td>128 bits</td>
                <td>CBC</td>
                <td class="secure">✅ Secure</td>
            </tr>
            <tr>
                <td>AES-256-CBC</td>
                <td>256 bits</td>
                <td>CBC</td>
                <td class="secure">✅ Secure</td>
            </tr>
            <tr>
                <td>AES-256-GCM</td>
                <td>256 bits</td>
                <td>GCM</td>
                <td class="secure">✅ Best (Authenticated)</td>
            </tr>
        </table>
    </div>

    <div class="protection-box">
        <h4>🛡️ Best Practices for Encryption:</h4>
        <ul>
            <li>✅ Use AES-256-GCM for authenticated encryption</li>
            <li>✅ Generate random IV for each encryption</li>
            <li>✅ Store IV with ciphertext (it's not secret)</li>
            <li>✅ Keep encryption keys secure (not in code)</li>
            <li>✅ Use proper key derivation (PBKDF2, Argon2)</li>
            <li>❌ Never use DES, RC4, or ECB mode</li>
            <li>❌ Never reuse IV with same key</li>
            <li>❌ Never create your own encryption scheme</li>
        </ul>
    </div>
</body>
</html>
