<?php
// crypto_protected/secure_transmission.php
// PROTECTED: Secure data transmission with HTTPS

session_start();

// Check current protocol
$is_https = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
$protocol = $is_https ? 'HTTPS' : 'HTTP';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Secure Data Transmission - Protected</title>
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
        .network-diagram {
            background-color: #fff;
            border: 1px solid #ddd;
            padding: 20px;
            margin: 15px 0;
            border-radius: 5px;
            font-family: monospace;
            font-size: 14px;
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
        .code-block {
            background-color: #2d2d2d;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 13px;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <div class="protected-banner">
        🛡️ <strong>PROTECTED:</strong> Always use HTTPS for sensitive data!
    </div>

    <h2>🔐 Secure Data Transmission</h2>
    
    <p><a href="index.php">← Back to Lab Index</a></p>

    <!-- Current Protocol Status -->
    <div class="protocol-status <?php echo $is_https ? 'https-status' : 'http-status'; ?>">
        <?php if ($is_https): ?>
            🔒 You are currently using <strong>HTTPS</strong> (Secure)
        <?php else: ?>
            ⚠️ You are currently using <strong>HTTP</strong> — In production, this page should force HTTPS!
        <?php endif; ?>
    </div>

    <!-- HTTP vs HTTPS Comparison -->
    <div class="card">
        <h3>📊 HTTP vs HTTPS</h3>
        <div class="comparison">
            <div class="bad-example">
                <h4>❌ HTTP (Insecure)</h4>
                <div class="network-diagram">
You → [password=secret123] → Attacker sees it! → Server
                </div>
                <ul>
                    <li>Data sent in plain text</li>
                    <li>Anyone can intercept</li>
                    <li>No server verification</li>
                    <li>Data can be modified</li>
                </ul>
            </div>
            <div class="good-example">
                <h4>✅ HTTPS (Secure)</h4>
                <div class="network-diagram">
You → [xK9#mP2$encrypted...] → Can't read! → Server
                </div>
                <ul>
                    <li>Data encrypted with TLS</li>
                    <li>Interception useless</li>
                    <li>Server identity verified</li>
                    <li>Tampering detected</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- How to Enforce HTTPS -->
    <div class="card">
        <h3>🔧 How to Enforce HTTPS</h3>
        
        <h4>1. PHP Redirect:</h4>
        <div class="code-block">
if (!isset($_SERVER['HTTPS']) || $_SERVER['HTTPS'] !== 'on') {
    header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
    exit;
}
        </div>
        
        <h4 style="margin-top: 15px;">2. Apache .htaccess:</h4>
        <div class="code-block">
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
        </div>
        
        <h4 style="margin-top: 15px;">3. HSTS Header (Force HTTPS):</h4>
        <div class="code-block">
header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        </div>
    </div>

    <!-- What HTTPS Protects -->
    <div class="card">
        <h3>🛡️ What HTTPS Protects</h3>
        <table>
            <tr>
                <th>Data Type</th>
                <th>Without HTTPS</th>
                <th>With HTTPS</th>
            </tr>
            <tr>
                <td>Passwords</td>
                <td>Visible to attackers</td>
                <td>Encrypted</td>
            </tr>
            <tr>
                <td>Credit Cards</td>
                <td>Visible to attackers</td>
                <td>Encrypted</td>
            </tr>
            <tr>
                <td>Session Cookies</td>
                <td>Can be stolen</td>
                <td>Protected</td>
            </tr>
            <tr>
                <td>Personal Info</td>
                <td>Exposed</td>
                <td>Encrypted</td>
            </tr>
            <tr>
                <td>API Tokens</td>
                <td>Can be hijacked</td>
                <td>Protected</td>
            </tr>
        </table>
    </div>

    <!-- Free HTTPS -->
    <div class="card">
        <h3>💰 Free HTTPS with Let's Encrypt</h3>
        <p>There's no excuse for not using HTTPS — it's free!</p>
        <div class="code-block">
# Install certbot
sudo apt install certbot python3-certbot-apache

# Get certificate (Apache)
sudo certbot --apache -d yourdomain.com

# Auto-renewal (already set up by certbot)
sudo certbot renew --dry-run
        </div>
    </div>

    <div class="protection-box">
        <h4>🛡️ HTTPS Best Practices:</h4>
        <ul>
            <li>✅ Use HTTPS on ALL pages (not just login)</li>
            <li>✅ Get free certificate from Let's Encrypt</li>
            <li>✅ Redirect all HTTP to HTTPS</li>
            <li>✅ Enable HSTS header</li>
            <li>✅ Use secure cookies (Secure flag)</li>
            <li>✅ Use TLS 1.2 or 1.3 (disable old versions)</li>
            <li>❌ Never send sensitive data over HTTP</li>
            <li>❌ Never ignore certificate warnings</li>
        </ul>
    </div>
</body>
</html>
