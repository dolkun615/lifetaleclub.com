<?php
// crypto_vulnerable/weak_encryption.php
// VULNERABILITY: Using weak/broken encryption algorithms

session_start();

// VULNERABILITY: Using weak DES encryption
function weak_encrypt_des($data, $key) {
    // DES is broken - 56-bit key can be cracked in hours
    $key = substr(str_pad($key, 8, "\0"), 0, 8); // DES needs 8-byte key
    $encrypted = openssl_encrypt($data, 'DES-ECB', $key, 0);
    return $encrypted;
}

function weak_decrypt_des($data, $key) {
    $key = substr(str_pad($key, 8, "\0"), 0, 8);
    $decrypted = openssl_decrypt($data, 'DES-ECB', $key, 0);
    return $decrypted;
}

// Demo data
$secret_message = "Credit Card: 4532-0151-1283-0366";
$weak_key = "weakkey1";

$encrypted_des = weak_encrypt_des($secret_message, $weak_key);
$decrypted_des = weak_decrypt_des($encrypted_des, $weak_key);

// Show what strong encryption looks like
function strong_encrypt_aes($data, $key) {
    $iv = openssl_random_pseudo_bytes(16);
    $encrypted = openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv);
    return base64_encode($iv . $encrypted);
}

$strong_key = "ThisIsA32ByteKeyForAES256Crypto!";
$encrypted_aes = strong_encrypt_aes($secret_message, $strong_key);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Weak Encryption - Vulnerable</title>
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
        .weak-crypto {
            background-color: #ffe7e7;
            border: 1px solid #dc3545;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .strong-crypto {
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
        }
    </style>
</head>
<body>
    <div class="warning-banner">
        ⚠️ <strong>VULNERABILITY:</strong> Using weak/broken encryption algorithms!
    </div>

    <h2>🔓 Weak Encryption (DES)</h2>
    
    <p><a href="index.php">← Back to Lab Index</a></p>

    <!-- Original Data -->
    <div class="card">
        <h3>📝 Original Sensitive Data</h3>
        <div class="data-box">
            <?php echo htmlspecialchars($secret_message); ?>
        </div>
    </div>

    <!-- Weak Encryption Demo -->
    <div class="weak-crypto">
        <h3>❌ Weak Encryption (DES-ECB)</h3>
        
        <div class="label">Key Used:</div>
        <div class="data-box"><?php echo $weak_key; ?> (only 8 bytes!)</div>
        
        <div class="label">Encrypted Result:</div>
        <div class="data-box"><?php echo $encrypted_des; ?></div>
        
        <div class="label">Decrypted Back:</div>
        <div class="data-box"><?php echo $decrypted_des; ?></div>
        
        <p style="color: #dc3545; margin-top: 15px;">
            ⚠️ <strong>Problem:</strong> DES uses only 56-bit key — can be cracked in hours with modern hardware!
        </p>
    </div>

    <!-- Strong Encryption Demo -->
    <div class="strong-crypto">
        <h3>✅ Strong Encryption (AES-256-CBC)</h3>
        
        <div class="label">Key Used:</div>
        <div class="data-box"><?php echo $strong_key; ?> (32 bytes)</div>
        
        <div class="label">Encrypted Result:</div>
        <div class="data-box"><?php echo $encrypted_aes; ?></div>
        
        <p style="color: #28a745; margin-top: 15px;">
            ✅ <strong>Secure:</strong> AES-256 uses 256-bit key — would take billions of years to crack!
        </p>
    </div>

    <!-- Comparison Table -->
    <div class="card">
        <h3>📊 Encryption Algorithm Comparison</h3>
        <table>
            <tr>
                <th>Algorithm</th>
                <th>Key Size</th>
                <th>Status</th>
                <th>Time to Crack</th>
            </tr>
            <tr>
                <td>DES</td>
                <td>56 bits</td>
                <td class="insecure">❌ Broken</td>
                <td>Hours</td>
            </tr>
            <tr>
                <td>3DES</td>
                <td>168 bits</td>
                <td class="insecure">⚠️ Deprecated</td>
                <td>Years (but slow)</td>
            </tr>
            <tr>
                <td>RC4</td>
                <td>Variable</td>
                <td class="insecure">❌ Broken</td>
                <td>Days</td>
            </tr>
            <tr>
                <td>AES-128</td>
                <td>128 bits</td>
                <td class="secure">✅ Secure</td>
                <td>Billions of years</td>
            </tr>
            <tr>
                <td>AES-256</td>
                <td>256 bits</td>
                <td class="secure">✅ Secure (Best)</td>
                <td>Longer than universe age</td>
            </tr>
        </table>
    </div>

    <!-- ECB vs CBC -->
    <div class="card">
        <h3>📊 ECB vs CBC Mode</h3>
        <table>
            <tr>
                <th>Mode</th>
                <th>How It Works</th>
                <th>Security</th>
            </tr>
            <tr>
                <td>ECB (Electronic Codebook)</td>
                <td>Each block encrypted independently</td>
                <td class="insecure">❌ Patterns visible</td>
            </tr>
            <tr>
                <td>CBC (Cipher Block Chaining)</td>
                <td>Each block depends on previous</td>
                <td class="secure">✅ Patterns hidden</td>
            </tr>
            <tr>
                <td>GCM (Galois/Counter Mode)</td>
                <td>Encryption + authentication</td>
                <td class="secure">✅ Best choice</td>
            </tr>
        </table>
    </div>

    <div class="vulnerability-box">
        <h4>🎯 What's Wrong With Weak Encryption?</h4>
        <ul>
            <li>DES 56-bit key can be brute-forced in hours</li>
            <li>ECB mode reveals patterns in data</li>
            <li>Short keys = easier to crack</li>
            <li>Old algorithms have known vulnerabilities</li>
        </ul>
        
        <h4>✅ How to Fix:</h4>
        <ul>
            <li>Use AES-256 for encryption</li>
            <li>Use GCM or CBC mode (never ECB)</li>
            <li>Generate random IV for each encryption</li>
            <li>Use proper key derivation (PBKDF2, Argon2)</li>
            <li>Keep encryption libraries updated</li>
        </ul>
    </div>
</body>
</html>
