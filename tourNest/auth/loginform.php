<?php
include '../include/database.php';
session_start();

// If the user is already logged in, redirect them to the dashboard.
if (isset($_SESSION['user_id'])) {
    header("Location: ../dashboard/index.php");
    exit();
}

$is_invalid = false; // Variable to tell the user the login is invalid.

// Check if the form has been submitted using the POST request method.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
 
    // --- CHANGE 1: SECURITY - USE PREPARED STATEMENTS ---
    // This is the secure way to query the database and prevent SQL injection.
    // We explicitly select the columns we need, including the profile picture.
    $sql = "SELECT id, full_name, password_hash, profile_picture FROM users WHERE email = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $_POST["email"]);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // Check if a user was found with that email.
    if ($user) {
        // Verify that the submitted password matches the hashed password in the database.
        if (password_verify($_POST["password"], $user["password_hash"])) {
            
            // --- CHANGE 2: FUNCTIONALITY - STORE PROFILE PICTURE IN SESSION ---
            // The password is correct, so we create the session for the user.
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['full_name'];
            
            // This is the crucial new line.
            // It stores the profile picture URL in the session.
            // The '??' operator ensures it defaults to an empty string if the user has no picture.
            $_SESSION['user_profile_pic'] = $user['profile_picture'] ?? '';

            // Redirect to the main dashboard.
            header("Location: ../dashboard/index.php");
            exit();
        }
    }
    
    // If the user was not found or the password was incorrect, set the invalid flag.
    $is_invalid = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - TourNest</title>
 <link rel="stylesheet" href="loginstyles.css">
  <style>
    /* Password visibility eye button */
    .password-group { position: relative; }
    .toggle-password {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: transparent;
      border: none;
      cursor: pointer;
      font-size: 1.1rem;
      line-height: 1;
      padding: 4px;
    }
    .toggle-password:focus { outline: 2px solid #9ca3af; outline-offset: 2px; border-radius: 6px; }
    /* Simple error styling */
    .error-message {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        padding: 10px 12px;
        border-radius: 10px;
        font-weight: 600;
        margin-bottom: 10px;
        text-align: center;
    }
  </style>
</head>
<body>

 <div class="wrapper">
    <h2>Login</h2>
    
    <?php if(isset($_GET['signup']) && $_GET['signup'] === 'success'): ?>
      <div style="background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;padding:10px 12px;border-radius:10px;font-weight:600;margin-bottom:10px; text-align:center;">
        Account created successfully. Please log in.
      </div>
    <?php endif; ?>

    <?php if($is_invalid): ?>
        <div class="error-message">Invalid email or password.</div>
    <?php endif; ?>

    <div class="header">Sign in to your Account</div>
	
	<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" novalidate>
       <div class="input-group">
        <label for="email">Email:</label>
         <!-- Repopulate the email on failed login attempt -->
        <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"> <br>
    </div>
        <div class="input-group password-group">
          <label for="password">Password:</label>
          <input type="password" id="password" name="password" required>
          <button type="button" id="togglePassword" class="toggle-password" aria-label="Show password" title="Show/Hide Password">👁️</button>
          <br>
        </div>
    <button type="submit" class="btn">Login</button>
    </form>
    <div class="link"> <a href="#">Forgot Password?</a></div>
    <div class="link">Dont have an account? <a href="signup.html">Register</a></div>
</div>

<script>
  (function(){
    const input = document.getElementById('password');
    const btn = document.getElementById('togglePassword');
    if (!input || !btn) return;
    btn.addEventListener('click', function(){
      const isPassword = input.type === 'password';
      input.type = isPassword ? 'text' : 'password';
      this.textContent = isPassword ? '🙈' : '👁️';
      this.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
    });
  })();
</script>

<!-- Code injected by live-server -->
<script>
	// <![CDATA[  <-- For SVG support
	if ('WebSocket' in window) {
		(function () {
			function refreshCSS() {
				var sheets = [].slice.call(document.getElementsByTagName("link"));
				var head = document.getElementsByTagName("head")[0];
				for (var i = 0; i < sheets.length; ++i) {
					var elem = sheets[i];
					var parent = elem.parentElement || head;
					parent.removeChild(elem);
					var rel = elem.rel;
					if (elem.href && typeof rel != "string" || rel.length == 0 || rel.toLowerCase() == "stylesheet") {
						var url = elem.href.replace(/(&|\?)_cacheOverride=\d+/, '');
						elem.href = url + (url.indexOf('?') >= 0 ? '&' : '?') + '_cacheOverride=' + (new Date().valueOf());
					}
					parent.appendChild(elem);
				}
			}
			var protocol = window.location.protocol === 'http:' ? 'ws://' : 'wss://';
			var address = protocol + window.location.host + window.location.pathname + '/ws';
			var socket = new WebSocket(address);
			socket.onmessage = function (msg) {
				if (msg.data == 'reload') window.location.reload();
				else if (msg.data == 'refreshcss') refreshCSS();
			};
			if (sessionStorage && !sessionStorage.getItem('IsThisFirstTime_Log_From_LiveServer')) {
				console.log('Live reload enabled.');
				sessionStorage.setItem('IsThisFirstTime_Log_From_LiveServer', true);
			}
		})();
	}
	else {
		console.error('Upgrade your browser. This Browser is NOT supported WebSocket for Live-Reloading.');
	}
	// ]]>
</script>
</body>
</html>
