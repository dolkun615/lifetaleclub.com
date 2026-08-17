<?php
// crypto_protected/secure_secrets.php
// PROTECTED: Secrets stored in environment variables

session_start();

// PROTECTION: In real application, secrets come from environment variables
// For demo, we simulate environment variables
$_ENV['DB_HOST'] = 'localhost';
$_ENV['DB_USER'] = 'app_user';
$_ENV['DB_PASS'] = '***HIDDEN***';
$_ENV['API_KEY'] = '***HIDDEN***';
$_ENV['STRIPE_SECRET'] = '***HIDDEN***';
$_ENV['AWS_ACCESS_KEY'] = '***HIDDEN***';
$_ENV['AWS_SECRET_KEY'] = '***HIDDEN***';

// PROTECTION: Function to get secrets (returns masked version for display)
function getSecret($name) {
    // In real app: return getenv($name);
    return '***HIDDEN FROM CODE***';
}

// PROTECTION: Function to check if secret is set (without revealing it)
function hasSecret($name) {
    return isset($_ENV[$name]) && !empty($_ENV[$name]);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Secure Secrets Management - Protected</title>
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
        .secrets-protected {
            background-color: #d4edda;
            border: 2px solid #28a745;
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
            color: #28a745;
        }
        .secret-value {
            background-color: #e8f5e9;
            padding: 5px 10px;
            border-radius: 3px;
            display: inline-block;
            margin-top: 5px;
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
        .code-block {
            background-color: #2d2d2d;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 13px;
            overflow-x: auto;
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
        .code-function {
            color: #dcdcaa;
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
    </style>
</head>
<body>
    <div class="protected-banner">
        🛡️ <strong>PROTECTED:</strong> Secrets stored in environment variables!
    </div>

    <h2>🔐 Secure Secrets Management</h2>
    
    <p><a href="index.php">← Back to Lab Index</a></p>

    <!-- Protected Secrets Display -->
    <div class="secrets-protected">
        <h3>🛡️ How Secrets Appear in Secure Application</h3>
        <p>Even if you view this source code, you won't see the actual secrets:</p>
        
        <div class="secret-item">
            <span class="secret-label">Database Password:</span><br>
            <span class="secret-value"><?php echo getSecret('DB_PASS'); ?></span>
        </div>
        
        <div class="secret-item">
            <span class="secret-label">API Key:</span><br>
            <span class="secret-value"><?php echo getSecret('API_KEY'); ?></span>
        </div>
        
        <div class="secret-item">
            <span class="secret-label">Stripe Secret:</span><br>
            <span class="secret-value"><?php echo getSecret('STRIPE_SECRET'); ?></span>
        </div>
        
        <div class="secret-item">
            <span class="secret-label">AWS Keys:</span><br>
            <span class="secret-value"><?php echo getSecret('AWS_ACCESS_KEY'); ?></span>
        </div>
    </div>

    <!-- Code Comparison -->
    <div class="card">
        <h3>📝 Code Comparison</h3>
        <div class="comparison">
            <div class="bad-example">
                <h4>❌ Bad: Hardcoded</h4>
                <div class="code-block">
<span class="code-comment">// NEVER DO THIS!</span>
<span class="code-keyword">$db_pass</span> = <span class="code-string">"SuperSecret123!"</span>;
<span class="code-keyword">$api_key</span> = <span class="code-string">"sk_live_abc123"</span>;
                </div>
            </div>
            <div class="good-example">
                <h4>✅ Good: Environment Variables</h4>
                <div class="code-block">
<span class="code-comment">// DO THIS!</span>
<span class="code-keyword">$db_pass</span> = <span class="code-function">getenv</span>(<span class="code-string">'DB_PASS'</span>);
<span class="code-keyword">$api_key</span> = <span class="code-function">getenv</span>(<span class="code-string">'API_KEY'</span>);
                </div>
            </div>
        </div>
    </div>

    <!-- Methods for Storing Secrets -->
    <div class="card">
        <h3>📊 Methods for Storing Secrets (Best to Worst)</h3>
        <table>
            <tr>
                <th>Method</th>
                <th>Security</th>
                <th>Use Case</th>
            </tr>
            <tr>
                <td>Secret Management Service (AWS Secrets Manager, HashiCorp Vault)</td>
                <td>⭐⭐⭐⭐⭐</td>
                <td>Enterprise/Production</td>
            </tr>
            <tr>
                <td>Environment Variables</td>
                <td>⭐⭐⭐⭐</td>
                <td>Most applications</td>
            </tr>
            <tr>
                <td>.env file (excluded from git)</td>
                <td>⭐⭐⭐</td>
                <td>Development</td>
            </tr>
            <tr>
                <td>Config file outside web root</td>
                <td>⭐⭐</td>
                <td>Legacy systems</td>
            </tr>
            <tr style="background-color: #ffe7e7;">
                <td>Hardcoded in source code</td>
                <td>❌</td>
                <td>NEVER</td>
            </tr>
        </table>
    </div>

    <!-- .env File Example -->
    <div class="card">
        <h3>📄 Using .env File (Development)</h3>
        <p><strong>.env file</strong> (add to .gitignore!):</p>
        <div class="code-block">
DB_HOST=localhost
DB_USER=app_user
DB_PASS=SuperSecretPassword123!
API_KEY=sk_live_abc123xyz789
STRIPE_SECRET=sk_live_51ABC123
        </div>
        
        <p style="margin-top: 15px;"><strong>PHP code:</strong></p>
        <div class="code-block">
<span class="code-comment">// Load .env file (using vlucas/phpdotenv library)</span>
<span class="code-keyword">$dotenv</span> = Dotenv\Dotenv::<span class="code-function">createImmutable</span>(__DIR__);
<span class="code-keyword">$dotenv</span>-><span class="code-function">load</span>();

<span class="code-comment">// Use secrets</span>
<span class="code-keyword">$db_pass</span> = <span class="code-function">getenv</span>(<span class="code-string">'DB_PASS'</span>);
        </div>
    </div>

    <div class="protection-box">
        <h4>🛡️ Best Practices for Secrets:</h4>
        <ul>
            <li>✅ Store secrets in environment variables</li>
            <li>✅ Add .env to .gitignore</li>
            <li>✅ Use different secrets for dev/staging/production</li>
            <li>✅ Rotate secrets regularly</li>
            <li>✅ Use secret management tools for production</li>
            <li>❌ NEVER commit secrets to git</li>
            <li>❌ NEVER hardcode secrets in source code</li>
            <li>❌ NEVER share secrets via email or chat</li>
        </ul>
    </div>
</body>
</html>
