<?php
// SECURE PING TOOL - Protected Against Command Injection
?>

<!DOCTYPE html>
<html>
<head>
    <title>Network Ping Tool - Secure</title>
    <style>
        body { font-family: Arial; max-width: 800px; margin: 50px auto; padding: 20px; }
        input { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; cursor: pointer; }
        .secure { background: #d4edda; padding: 15px; border: 1px solid #28a745; margin-bottom: 20px; }
        .output { background: #f8f9fa; padding: 20px; margin-top: 20px; border: 1px solid #ddd; font-family: monospace; white-space: pre-wrap; }
        .error { background: #f8d7da; padding: 15px; border: 1px solid #f5c6cb; color: #721c24; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="secure">
        ✅ <strong>SECURE:</strong> This tool is protected against Command Injection with proper input validation!
    </div>
    
    <h2>Network Ping Tool (Secure)</h2>
    <p>Enter an IP address or hostname to ping:</p>
    
    <form method="POST">
        <label>IP Address or Hostname:</label>
        <input type="text" name="ip" placeholder="e.g., 8.8.8.8 or google.com" 
               value="<?php echo isset($_POST['ip']) ? htmlspecialchars($_POST['ip']) : ''; ?>">
        <button type="submit">Ping</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ip'])) {
        $ip = $_POST['ip'];
        
        // DEFENSE #1: Input Validation - Allow only valid IP addresses and hostnames
        if (!filter_var($ip, FILTER_VALIDATE_IP) && !preg_match('/^[a-zA-Z0-9.-]+$/', $ip)) {
            echo "<div class='error'>";
            echo "<strong>❌ Invalid Input!</strong><br>";
            echo "Only valid IP addresses (e.g., 8.8.8.8) or hostnames (e.g., google.com) are allowed.<br>";
            echo "Special characters like ; & | are not permitted.";
            echo "</div>";
        } else {
            echo "<h3>Ping Results:</h3>";
            echo "<div class='output'>";
            
            // DEFENSE #2: Whitelist Approach - Use escapeshellarg() to escape the argument
            $safe_ip = escapeshellarg($ip);
            $command = "ping -c 4 " . $safe_ip;
            
            echo "<strong>Executing:</strong> $command\n\n";
            
            // DEFENSE #3: Use safer execution method
            $output = shell_exec($command . " 2>&1");
            
            if ($output === null) {
                echo "Error executing command.";
            } else {
                echo htmlspecialchars($output);
            }
            
            echo "</div>";
            
            // Show security info
            echo "<div class='secure' style='margin-top: 20px;'>";
            echo "<strong>🛡️ Security Measures Applied:</strong><br>";
            echo "1. Input validation: Only valid IPs and hostnames accepted<br>";
            echo "2. escapeshellarg() used to prevent command injection<br>";
            echo "3. htmlspecialchars() used to prevent XSS in output<br>";
            echo "</div>";
        }
    }
    ?>
    
    <hr>
    <h3>Example Usage:</h3>
    <ul>
        <li>8.8.8.8 (Google DNS)</li>
        <li>1.1.1.1 (Cloudflare DNS)</li>
        <li>google.com</li>
    </ul>
    
    <h3>Try These Attacks (They Will Fail):</h3>
    <ul>
        <li>8.8.8.8; ls -la</li>
        <li>8.8.8.8 && whoami</li>
        <li>8.8.8.8 | cat /etc/passwd</li>
    </ul>
</body>
</html>

