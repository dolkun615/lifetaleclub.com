<?php
// crypto_protected/secure_encryption.php
// PROTECTED: Sensitive data properly encrypted

session_start();

// PROTECTION: Encryption key from environment (simulated)
define('ENCRYPTION_KEY', 'ThisIsA32ByteKeyForAES256Crypto!'); // In real app: getenv('ENCRYPTION_KEY')

// PROTECTION: Encrypt function using AES-256-GCM
function encrypt_data($data) {
    $iv = random_bytes(12); // GCM uses 12-byte IV
    $tag = '';
    $encrypted = openssl_encrypt($data, 'aes-256-gcm', ENCRYPTION_KEY, OPENSSL_RAW_DATA, $iv, $tag);
    return base64_encode($iv . $tag . $encrypted);
}

// PROTECTION: Decrypt function
function decrypt_data($encrypted_data) {
    $data = base64_decode($encrypted_data);
    $iv = substr($data, 0, 12);
    $tag = substr($data, 12, 16);
    $encrypted = substr($data, 28);
    return openssl_decrypt($encrypted, 'aes-256-gcm', ENCRYPTION_KEY, OPENSSL_RAW_DATA, $iv, $tag);
}

// PROTECTION: Mask function for display
function mask_card($card) {
    return '**** **** **** ' . substr($card, -4);
}

function mask_ssn($ssn) {
    return '***-**-' . substr($ssn, -4);
}

// Customer data with encryption
$customer_database = [
    [
        'id' => 1,
        'name' => 'John Doe',
        'email' => 'john@email.com',
        'credit_card_encrypted' => encrypt_data('4532015112830366'),
        'credit_card_masked' => '**** **** **** 0366',
        'ssn_encrypted' => encrypt_data('123-45-6789'),
        'ssn_masked' => '***-**-6789',
    ],
    [
        'id' => 2,
        'name' => 'Jane Smith',
        'email' => 'jane@email.com',
        'credit_card_encrypted' => encrypt_data('4716182333661786'),
        'credit_card_masked' => '**** **** **** 1786',
        'ssn_encrypted' => encrypt_data('987-65-4321'),
        'ssn_masked' => '***-**-4321',
    ],
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Encrypted Sensitive Data - Protected</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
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
        .database-view {
            background-color: #d4edda;
            border: 2px solid #28a745;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 14px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #28a745;
            color: white;
        }
        .encrypted {
            font-family: monospace;
            font-size: 10px;
            background-color: #e8f5e9;
            word-break: break-all;
        }
        .masked {
            background-color: #fff3cd;
        }
        .comparison {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .bad-example {
            background-color: #ffe7e7;
            border: 1px solid #dc3545;
            padding: 15px;
            border-radius: 5px;
        }
        .good-example {
            background-color: #d4edda;
            border: 1px solid #28a745;
            padding: 15px;
            border-radius: 5px;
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
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="protected-banner">
        🛡️ <strong>PROTECTED:</strong> Sensitive data encrypted with AES-256-GCM!
    </div>

    <h2>🔐 Encrypted Sensitive Data</h2>
    
    <p><a href="index.php">← Back to Lab Index</a></p>

    <!-- Encrypted Database View -->
    <div class="database-view">
        <h3>📊 Database View (What attacker sees after breach)</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Credit Card (Encrypted)</th>
                <th>SSN (Encrypted)</th>
            </tr>
            <?php foreach ($customer_database as $customer): ?>
            <tr>
                <td><?php echo $customer['id']; ?></td>
                <td><?php echo htmlspecialchars($customer['name']); ?></td>
                <td class="encrypted"><?php echo htmlspecialchars($customer['credit_card_encrypted']); ?></td>
                <td class="encrypted"><?php echo htmlspecialchars($customer['ssn_encrypted']); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p style="margin-top: 10px; color: #155724;">
            ✅ <strong>SECURE:</strong> Even if database is breached, attacker sees only encrypted gibberish!
        </p>
    </div>

    <!-- User View (Masked Data) -->
    <div class="card">
        <h3>👤 User Dashboard View (Masked for Display)</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Credit Card (Masked)</th>
                <th>SSN (Masked)</th>
            </tr>
            <?php foreach ($customer_database as $customer): ?>
            <tr>
                <td><?php echo $customer['id']; ?></td>
                <td><?php echo htmlspecialchars($customer['name']); ?></td>
                <td class="masked"><?php echo $customer['credit_card_masked']; ?></td>
                <td class="masked"><?php echo $customer['ssn_masked']; ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p style="margin-top: 10px;">
            ✅ Users see masked data — only last 4 digits displayed for verification.
        </p>
    </div>

    <!-- Comparison -->
    <div class="card">
        <h3>📊 Unencrypted vs Encrypted Storage</h3>
        <div class="comparison">
            <div class="bad-example">
                <h4>❌ Bad: Unencrypted</h4>
                <table>
                    <tr><th>Field</th><th>Value</th></tr>
                    <tr><td>Credit Card</td><td>4532015112830366</td></tr>
                    <tr><td>SSN</td><td>123-45-6789</td></tr>
                </table>
                <p style="margin-top: 10px;">Attacker reads everything instantly!</p>
            </div>
            <div class="good-example">
                <h4>✅ Good: Encrypted</h4>
                <table>
                    <tr><th>Field</th><th>Value</th></tr>
                    <tr><td>Credit Card</td><td><code>xK9#mP2$nQ8...</code></td></tr>
                    <tr><td>SSN</td><td><code>Rt7yBnMp9x...</code></td></tr>
                </table>
                <p style="margin-top: 10px;">Useless without encryption key!</p>
            </div>
        </div>
    </div>

    <div class="protection-box">
        <h4>🛡️ Best Practices for Sensitive Data:</h4>
        <ul>
            <li>✅ Encrypt sensitive data at rest (AES-256-GCM)</li>
            <li>✅ Never store CVV codes (PCI-DSS violation)</li>
            <li>✅ Use tokenization for credit cards when possible</li>
            <li>✅ Mask data for display (show only last 4 digits)</li>
            <li>✅ Store encryption keys separately from data</li>
            <li>✅ Use secure key management (HSM, KMS)</li>
            <li>✅ Encrypt data in transit (HTTPS)</li>
        </ul>
    </div>
</body>
</html>
