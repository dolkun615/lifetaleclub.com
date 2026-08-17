<?php
// crypto_vulnerable/hardcoded_secrets.php
// VULNERABILITY: Secrets hardcoded in source code

session_start();

// VULNERABILITY: All secrets hardcoded in source code
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'SuperSecretDBPassword123!');
define('DB_NAME', 'securebank');

define('API_KEY', 'sk-live-abc123xyz789secretkey');
define('STRIPE_SECRET', 'sk_live_51ABC123DEF456GHI789');
define('STRIPE_PUBLISHABLE', 'pk_live_51ABC123DEF456GHI789');

define('JWT_SECRET', 'my-super-secret-jwt-key-never-share-2026');
define('ENCRYPTION_KEY', 'AES256SecretKey!@#$%^&*()');

define('AWS_ACCESS_KEY', 'AKIAIOSFODNN7EXAMPLE');
define('AWS_SECRET_KEY', 'wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY');

define('SMTP_PASSWORD', 'EmailPassword2026!');
define('ADMIN_BACKDOOR', 'backdoor_access_2026');

// Simulated API call function
function makePayment($amount) {
    // VULNERABILITY: Secret used directly
    $stripe_key = STRIPE_SECRET;
    // In real code: $stripe = new \Stripe\StripeClient($stripe_key);
    return "Payment of $$amount processed with key: " . substr($stripe_key, 0, 20) . "...";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hardcoded Secrets - Vulnerable</title>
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
        .secrets-exposed {
            background-color: #ffe7e7;
            border: 2px solid #dc3545;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .secret-item {
            background-color: #fff;
            border: 1px solid #ddd;
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
            font-family: monospace;
        }
        .secret-label {
            font-weight: bold;
            color: #dc3545;
        }
        .secret-value {
            background-color: #ffcccc;
            padding: 5px 10px;
            border-radius: 3px;
            display: inline-block;
            margin-top: 5px;
        }
        .card {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .code-block {
            background-color: #2d2d2d;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 5px;
            font-family: monospace;
            overflow-x: auto;
            font-size: 13px;
        }
        .code-comment {
            color: #6a9955;
        }
        .code-string {
            color: #ce9178;
        }
        .code-keyword {
            color: #569cd6;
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
    </style>
</head>
<body>
    <div class="warning-banner">
        ⚠️ <strong>VULNERABILITY:</strong> Secrets hardcoded in source code!
    </div>

    <h2>🔓 Hardcoded Secrets</h2>
    
    <p><a href="index.php">← Back to Lab Index</a></p>

    <!-- Exposed Secrets -->
    <div class="secrets-exposed">
        <h3>🚨 Secrets Exposed in Source Code</h3>
        <p>If an attacker views this source file, they can see:</p>
        
        <div class="secret-item">
            <span class="secret-label">Database Password:</span><br>
            <span class="secret-value"><?php echo DB_PASS; ?></span>
        </div>
        
        <div class="secret-item">
            <span class="secret-label">Stripe Live Key:</span><br>
            <span class="secret-value"><?php echo STRIPE_SECRET; ?></span>
        </div>
        
        <div class="secret-item">
            <span class="secret-label">AWS Access Key:</span><br>
            <span class="secret-value"><?php echo AWS_ACCESS_KEY; ?></span>
        </div>
        
        <div class="secret-item">
            <span class="secret-label">AWS Secret Key:</span><br>
            <span class="secret-value"><?php echo AWS_SECRET_KEY; ?></span>
        </div>
        
        <div class="secret-item">
            <span class="secret-label">JWT Secret:</span><br>
            <span class="secret-value"><?php echo JWT_SECRET; ?></span>
        </div>
        
        <div class="secret-item">
            <span class="secret-label">Admin Backdoor:</span><br>
            <span class="secret-value"><?php echo ADMIN_BACKDOOR; ?></span>
        </div>
    </div>

    <!-- Source Code View -->
    <div class="card">
        <h3>📝 The Vulnerable Source Code</h3>
        <p>This is what the code looks like:</p>
        
        <div class="code-block">
<span class="code-comment">// VULNERABILITY: All secrets hardcoded in source code</span>
<span class="code-keyword">define</span>(<span class="code-string">'DB_PASS'</span>, <span class="code-string">'SuperSecretDBPassword123!'</span>);
<span class="code-keyword">define</span>(<span class="code-string">'API_KEY'</span>, <span class="code-string">'sk-live-abc123xyz789secretkey'</span>);
<span class="code-keyword">define</span>(<span class="code-string">'STRIPE_SECRET'</span>, <span class="code-string">'sk_live_51ABC123DEF456GHI789'</span>);
<span class="code-keyword">define</span>(<span class="code-string">'AWS_ACCESS_KEY'</span>, <span class="code-string">'AKIAIOSFODNN7EXAMPLE'</span>);
<span class="code-keyword">define</span>(<span class="code-string">'AWS_SECRET_KEY'</span>, <span class="code-string">'wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY'</span>);
        </div>
    </div>

    <!-- How Secrets Get Exposed -->
    <div class="card">
        <h3>🔍 How Hardcoded Secrets Get Exposed</h3>
        <table>
            <tr>
                <th>Scenario</th>
                <th>What Happens</th>
            </tr>
            <tr>
                <td>Code pushed to GitHub</td>
                <td>Secrets visible in public repository</td>
            </tr>
            <tr>
                <td>Developer leaves company</td>
                <td>They still know all secrets</td>
            </tr>
            <tr>
                <td>Backup file exposed (.bak)</td>
                <td>Attacker downloads and reads secrets</td>
            </tr>
            <tr>
                <td>Source code leaked</td>
                <td>All secrets compromised at once</td>
            </tr>
            <tr>
                <td>Error message shows code</td>
                <td>Stack trace reveals secrets</td>
            </tr>
        </table>
    </div>

    <div class="vulnerability-box">
        <h4>🎯 What's Wrong Here?</h4>
        <ul>
            <li>All secrets visible in source code</li>
            <li>Anyone with code access sees everything</li>
            <li>Secrets committed to version control</li>
            <li>Cannot change secrets without code deployment</li>
            <li>Same secrets across all environments (dev, staging, prod)</li>
        </ul>
        
        <h4>✅ How to Fix:</h4>
        <ul>
            <li>Use environment variables: <code>getenv('DB_PASS')</code></li>
            <li>Use secret management tools (AWS Secrets Manager, HashiCorp Vault)</li>
            <li>Use <code>.env</code> files (excluded from git)</li>
            <li>Different secrets for each environment</li>
            <li>Rotate secrets regularly</li>
        </ul>
    </div>
</body>
</html>
