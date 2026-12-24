<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowX - Login</title>
    <link rel="stylesheet" href="styles.css">
    <script src="theme.js" defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
        }
        
        .auth-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
            padding: 40px;
        }
        
        .auth-card h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            /* display: block; */
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }
        
        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
        }
        
        .toggle-form {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        
        .toggle-form a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }
        
        .toggle-form a:hover {
            text-decoration: underline;
        }
        
        .message {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            display: none;
        }
        
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            display: block;
        }
        
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            display: block;
        }
        
        .hidden {
            display: none;
        }

        .remember-option {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            color: #555;
            font-size: 14px;
            cursor: pointer;
        }

        .remember-option input[type="checkbox"] {
            appearance: auto;
            width: 18px;
            height: 18px;
            margin: 0;
            padding: 0;
            accent-color: #667eea;
            flex: 0 0 18px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <!-- Login Form -->
            <div id="loginForm">
                <h1>Login to FlowX</h1>
                <div id="loginMessage" class="message"></div>
                
                <form id="form-login">
                    <div class="form-group">
                        <label for="username">Username or Email</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>

                    <label class="remember-option" for="remember-me">
                        <input type="checkbox" id="remember-me" name="remember_me" value="1">
                     </label>
                    
                    <button type="submit" class="btn-login">Login</button>
                </form>
                
                <div class="toggle-form">
                    Don't have an account? <a onclick="toggleForms()">Sign up</a>
                </div>
            </div>
            
            <!-- Register Form -->
            <div id="registerForm" class="hidden">
                <h1>Create FlowX Account</h1>
                <div id="registerMessage" class="message"></div>
                
                <form id="form-register">
                    <div class="form-group">
                        <label for="reg-username">Username</label>
                        <input type="text" id="reg-username" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="reg-email">Email</label>
                        <input type="email" id="reg-email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="reg-password">Password</label>
                        <input type="password" id="reg-password" name="password" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="full-name">Full Name</label>
                        <input type="text" id="full-name" name="full_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                    
                    <button type="submit" class="btn-login">Sign Up</button>
                </form>
                
                <div class="toggle-form">
                    Already have an account? <a onclick="toggleForms()">Login</a>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function toggleForms() {
            document.getElementById('loginForm').classList.toggle('hidden');
            document.getElementById('registerForm').classList.toggle('hidden');
            document.getElementById('loginMessage').innerHTML = '';
            document.getElementById('registerMessage').innerHTML = '';
        }

        if (new URLSearchParams(window.location.search).get('mode') === 'register') {
            toggleForms();
        }
        
        // Login Form Handler
        document.getElementById('form-login').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData();
            formData.append('action', 'login');
            formData.append('username', document.getElementById('username').value);
            formData.append('password', document.getElementById('password').value);
            if (document.getElementById('remember-me').checked) {
                formData.append('remember_me', '1');
            }
            
            fetch('auth.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const messageDiv = document.getElementById('loginMessage');
                if (data.success) {
                    messageDiv.className = 'message success';
                    messageDiv.innerHTML = data.message;
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 1500);
                } else {
                    messageDiv.className = 'message error';
                    messageDiv.innerHTML = data.message;
                }
            })
            .catch(error => {
                document.getElementById('loginMessage').className = 'message error';
                document.getElementById('loginMessage').innerHTML = 'An error occurred. Please try again.';
            });
        });
        
        // Register Form Handler
        document.getElementById('form-register').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData();
            formData.append('action', 'register');
            formData.append('username', document.getElementById('reg-username').value);
            formData.append('email', document.getElementById('reg-email').value);
            formData.append('password', document.getElementById('reg-password').value);
            formData.append('full_name', document.getElementById('full-name').value);
            formData.append('phone', document.getElementById('phone').value);
            
            fetch('auth.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const messageDiv = document.getElementById('registerMessage');
                if (data.success) {
                    messageDiv.className = 'message success';
                    messageDiv.innerHTML = data.message;
                    setTimeout(() => {
                        toggleForms();
                    }, 2000);
                } else {
                    messageDiv.className = 'message error';
                    messageDiv.innerHTML = data.message;
                }
            })
            .catch(error => {
                document.getElementById('registerMessage').className = 'message error';
                document.getElementById('registerMessage').innerHTML = 'An error occurred. Please try again.';
            });
        });
    </script>
</body>
</html>
