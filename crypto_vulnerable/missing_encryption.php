<?php
// crypto_vulnerable/missing_encryption.php
// VULNERABILITY: Sensitive data stored without encryption

session_start();

// VULNERABILITY: Credit cards and SSN stored in plain text
$customer_database = [
    [
        'id' => 1,
        'name' => 'John Doe',
        'email' => 'john@email.com',
        'credit_card' => '4532015112830366',
        'cvv' => '123',
        'expiry' => '12/27',
        'ssn' => '123-45-6789',
        'bank_account' => '9876543210',
        'routing' => '021000021'
    ],
    [
        'id' => 2,
        'name' => 'Jane Smith',
        'email' => 'jane@email.com',
        'credit_card' => '4716182333661786',
        'cvv' => '456',
        'expiry' => '08/26',
        'ssn' => '987-65-4321',
        'bank_account' => '1234567890',
        'routing' => '021000021'
    ],
    [
        'id' => 3,
        'name' => 'Bob Wilson',
        'email' => 'bob@email.com',
        'credit_card' => '5425233430109903',
        'cvv' => '789',
        'expiry' => '03/28',
        'ssn' => '456-78-9012',
        'bank_account' => '5678901234',
        'routing' => '021000021'
    ],
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Missing Encryption - Vulnerable</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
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
        .database-view {
            background-color: #ffe7e7;
            border: 2px solid #dc3545;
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
            background-color: #dc3545;
            color: white;
        }
        .sensitive {
            background-color: #ffcccc;
            font-weight: bold;
        }
        .card {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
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
        code {
            background-color: #e9ecef;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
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
    </style>
</head>
<body>
    <div class="warning-banner">
        ⚠️ <strong>VULNERABILITY:</strong> Sensitive data stored without encryption!
    </div>

    <h2>🔓 Missing Encryption for Sensitive Data</h2>
    
    <p><a href="index.php">← Back to Lab Index</a></p>

    <!-- Unencrypted Database -->
    <div class="database-view">
        <h3>📊 Customer Database (UNENCRYPTED - What attacker sees after breach)</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Credit Card</th>
                <th>CVV</th>
                <th>Expiry</th>
                <th>SSN</th>
                <th>Bank Account</th>
            </tr>
            <?php foreach ($customer_database as $customer): ?>
            <tr>
                <td><?php echo $customer['id']; ?></td>
                <td><?php echo htmlspecialchars($customer['name']); ?></td>
                <td><?php echo htmlspecialchars($customer['email']); ?></td>
                <td class="sensitive"><?php echo $customer['credit_card']; ?></td>
                <td class="sensitive"><?php echo $customer['cvv']; ?></td>
                <td><?php echo $customer['expiry']; ?></td>
                <td class="sensitive"><?php echo $customer['ssn']; ?></td>
                <td class="sensitive"><?php echo $customer['bank_account']; ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p style="margin-top: 10px; color: #dc3545;">
            ⚠️ <strong>CRITICAL:</strong> Credit cards, CVVs, SSNs, and bank accounts are fully exposed!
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
                    <tr><td>Credit Card</td><td class="sensitive">4532015112830366</td></tr>
                    <tr><td>SSN</td><td class="sensitive">123-45-6789</td></tr>
                </table>
            </div>
            <div class="good-example">
                <h4>✅ Good: Encrypted</h4>
                <table>
                    <tr><th>Field</th><th>Value</th></tr>
                    <tr><td>Credit Card</td><td><code>aGVsbG8gd29ybGQ=...</code></td></tr>
                    <tr><td>SSN</td><td><code>Rt7yBnMpQxKs9...</code></td></tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Impact -->
    <div class="card">
        <h3>💥 Impact of This Breach</h3>
        <table>
            <tr>
                <th>Data Exposed</th>
                <th>What Attacker Can Do</th>
            </tr>
            <tr>
                <td>Credit Card + CVV</td>
                <td>Make fraudulent purchases immediately</td>
            </tr>
            <tr>
                <td>SSN</td>
                <td>Identity theft, open accounts in victim's name</td>
            </tr>
            <tr>
                <td>Bank Account</td>
                <td>Fraudulent transfers, drain accounts</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>Phishing attacks, account takeover</td>
            </tr>
        </table>
    </div>

    <div class="vulnerability-box">
        <h4>🎯 What's Wrong Here?</h4>
        <ul>
            <li>Credit card numbers stored in plain text</li>
            <li>CVV codes stored (should NEVER be stored)</li>
            <li>SSN/Social Security numbers unencrypted</li>
            <li>Bank account numbers exposed</li>
            <li>Single breach exposes everything</li>
        </ul>
        
        <h4>✅ How to Fix:</h4>
        <ul>
            <li>Encrypt sensitive data with AES-256</li>
            <li>NEVER store CVV codes (PCI-DSS violation)</li>
            <li>Tokenize credit cards (use payment processor tokens)</li>
            <li>Hash SSNs if only used for verification</li>
            <li>Use column-level encryption in database</li>
            <li>Store encryption keys separately from data</li>
        </ul>
    </div>
</body>
</html>
