<?php
// crypto_vulnerable/data_transmission.php
// VULNERABILITY: Sensitive data sent over HTTP (not HTTPS)

session_start();

$submitted_data = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted_data = [
        'card_number' => $_POST['card_number'] ?? '',
        'cvv' => $_POST['cvv'] ?? '',
        'expiry' => $_POST['expiry'] ?? '',
        'password' => $_POST['password'] ?? ''
    ];
}

// Check if current connection is HTTPS
$is_https = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
$protocol = $is_https ? 'HTTPS' : 'HTTP';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Transmission - Vulnerable</title>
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
        .protocol-status {
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 18px;
        }
        .http-status {
            background-color: #ffe7e7;
            border: 2px solid #dc3545;
            color: #dc3545;
        }
        .https-status {
            background-color: #d4edda;
            border: 2px solid #28a745;
            color: #28a745;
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
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .network-diagram {
            background-color: #fff;
            border: 1px solid #ddd;
            padding: 20px;
            margin: 15px 0;
            border-radius: 5px;
            font-family: monospace;
            font-size: 14px;
        }
        .http-data {
            color: #dc3545;
        }
        .https-data {
            color: #28a745;
        }
        .submitted-data {
            background-color: #ffe7e7;
            border: 1px solid #dc3545;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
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
        ⚠️ <strong>VULNERABILITY:</strong> Sensitive data transmitted without HTTPS!
    </div>

    <h2>🔓 Insecure Data Transmission</h2>
    
    <p><a href="index.php">← Back to Lab Index</a></p>

    <!-- Current Protocol Status -->
    <div class="protocol-status <?php echo $is_https ? 'https-status' : 'http-status'; ?>">
        <?php if ($is_https): ?>
            🔒 You are currently using <strong>HTTPS</strong> (Secure)
        <?php else: ?>
            ⚠️ You are currently using <strong>HTTP</strong> (NOT Secure!)
        <?php endif; ?>
    </div>

    <!-- Payment Form -->
    <div class="card">
        <h3>💳 Payment Form (Demo)</h3>
        <p>This form sends sensitive data. Watch what happens!</p>
        
        <form method="POST">
            <div class="form-group">
                <label>Credit Card Number:</label>
                <input type="text" name="card_number" placeholder="4532-0151-1283-0366" required>
            </div>
            <div class="form-group">
                <label>CVV:</label>
                <input type="text" name="cvv" placeholder="123" required>
            </div>
            <div class="form-group">
                <label>Expiry:</label>
                <input type="text" name="expiry" placeholder="12/27" required>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" placeholder="Your password" required>
            </div>
            <button type="submit">Submit Payment</button>
        </form>
    </div>

    <?php if ($submitted_data): ?>
    <!-- Submitted Data -->
    <div class="submitted-data">
        <h3>🚨 Data You Just Submitted (Visible to attackers on HTTP!)</h3>
        <table>
            <tr>
                <th>Field</th>
                <th>Value Sent</th>
            </tr>
            <tr>
                <td>Credit Card</td>
                <td><?php echo htmlspecialchars($submitted_data['card_number']); ?></td>
            </tr>
            <tr>
                <td>CVV</td>
                <td><?php echo htmlspecialchars($submitted_data['cvv']); ?></td>
            </tr>
            <tr>
                <td>Expiry</td>
                <td><?php echo htmlspecialchars($submitted_data['expiry']); ?></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><?php echo htmlspecialchars($submitted_data['password']); ?></td>
            </tr>
        </table>
    </div>
    <?php endif; ?>

    <!-- Network Diagram -->
    <div class="card">
        <h3>📡 How Data Travels Over Network</h3>
        
        <h4>HTTP (Unencrypted):</h4>
        <div class="network-diagram">
            <span class="http-data">
            You  →  [card=4532015112830366&cvv=123]  →  Anyone can read  →  Server<br><br>
            ☠️ Attackers on same WiFi, ISP, or anywhere in between can see everything!
            </span>
        </div>
        
        <h4>HTTPS (Encrypted):</h4>
        <div class="network-diagram">
            <span class="https-data">
            You  →  [xK9#mP2$encrypted...]  →  Can't read  →  Server<br><br>
            ✅ Even if intercepted, data is unreadable without encryption key!
            </span>
        </div>
    </div>

    <!-- Attack Scenarios -->
    <div class="card">
        <h3>🎯 Where Attackers Can Intercept HTTP Traffic</h3>
        <table>
            <tr>
                <th>Location</th>
                <th>Attack Method</th>
            </tr>
            <tr>
                <td>Coffee shop WiFi</td>
                <td>Packet sniffing (Wireshark)</td>
            </tr>
            <tr>
                <td>Same network</td>
                <td>ARP spoofing / Man-in-the-middle</td>
            </tr>
            <tr>
                <td>Compromised router</td>
                <td>Traffic monitoring</td>
            </tr>
            <tr>
                <td>ISP level</td>
                <td>Deep packet inspection</td>
            </tr>
            <tr>
                <td>Malicious hotspot</td>
                <td>"Evil twin" WiFi attack</td>
            </tr>
        </table>
    </div>

    <div class="vulnerability-box">
        <h4>🎯 What's Wrong With HTTP?</h4>
        <ul>
            <li>Data sent in plain text over network</li>
            <li>Anyone between you and server can read it</li>
            <li>Passwords, credit cards, all visible</li>
            <li>No way to verify server identity</li>
            <li>Data can be modified in transit</li>
        </ul>
        
        <h4>✅ How to Fix:</h4>
        <ul>
            <li>Enable HTTPS on all pages (not just login)</li>
            <li>Get SSL/TLS certificate (free from Let's Encrypt)</li>
            <li>Redirect all HTTP to HTTPS</li>
            <li>Use HSTS header to force HTTPS</li>
            <li>Use secure cookies (Secure flag)</li>
        </ul>
    </div>
</body>
</html>
