<!DOCTYPE html>
<html>
<head>
    <title>Login - User Management System</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 40px; 
            background-color: #f5f5f5; 
        }
        .container {
            max-width: 400px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 { 
            text-align: center; 
            color: #333; 
            margin-bottom: 30px; 
        }
        .form-group { 
            margin-bottom: 20px; 
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .error { 
            color: #d32f2f; 
            background: #ffebee;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
            border: 1px solid #ffcdd2;
        }
        .success {
            color: #388e3c;
            background: #e8f5e8;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
            border: 1px solid #c8e6c9;
        }
        button { 
            width: 100%;
            padding: 12px; 
            background: #2196f3; 
            color: white; 
            border: none; 
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        button:hover { 
            background: #1976d2; 
        }
        .register-link {
            text-align: center;
            margin-top: 20px;
        }
        .register-link a {
            color: #2196f3;
            text-decoration: none;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
        .password-container {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #666;
            font-size: 14px;
            padding: 0;
            width: 20px;
            height: 20px;
        }
        .password-toggle:hover {
            color: #333;
        }
        .validation-message {
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }
        .validation-success {
            color: #28a745;
        }
        .validation-error {
            color: #dc3545;
        }
        .form-group input.valid {
            border-color: #28a745;
        }
        .form-group input.invalid {
            border-color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        
        <?php if(session()->getFlashdata('error')): ?>
            <div class="error"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        
        <?php if(session()->getFlashdata('success')): ?>
            <div class="success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        
        <form method="post" action="/login" id="loginForm" novalidate>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" 
                       required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                       title="Please enter a valid email address">
                <span class="validation-message" id="email-validation"></span>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <div class="password-container">
                    <input type="password" id="password" name="password" 
                           required minlength="1" title="Please enter your password">
                    <button type="button" class="password-toggle" onclick="togglePassword('password')">👁️</button>
                </div>
                <span class="validation-message" id="password-validation"></span>
            </div>
            
            <button type="submit">Login</button>
        </form>
        
        <div class="register-link">
            <a href="/register">Don't have an account? Register here</a>
        </div>
    </div>

    <script>
        // Password toggle functionality
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const toggle = field.nextElementSibling;
            
            if (field.type === 'password') {
                field.type = 'text';
                toggle.textContent = '🙈';
            } else {
                field.type = 'password';
                toggle.textContent = '👁️';
            }
        }

        // Validation on form submit and user interaction
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('loginForm');
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            
            let formSubmitted = false;

            // Function to validate a field
            function validateField(field, validationId) {
                const value = field.value;
                const validation = document.getElementById(validationId);
                
                if (validationId === 'email-validation') {
                    const emailRegex = /^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/i;
                    
                    if (!value) {
                        validation.textContent = 'Email is required';
                        validation.className = 'validation-message validation-error';
                        field.className = 'invalid';
                    } else if (!emailRegex.test(value)) {
                        validation.textContent = 'Please enter a valid email address';
                        validation.className = 'validation-message validation-error';
                        field.className = 'invalid';
                    } else {
                        validation.textContent = '✓ Email is valid';
                        validation.className = 'validation-message validation-success';
                        field.className = 'valid';
                    }
                } else if (validationId === 'password-validation') {
                    if (value.length === 0) {
                        validation.textContent = 'Password is required';
                        validation.className = 'validation-message validation-error';
                        field.className = 'invalid';
                    } else {
                        validation.textContent = '✓ Password entered';
                        validation.className = 'validation-message validation-success';
                        field.className = 'valid';
                    }
                }
            }

            // Validate on input only after form has been submitted or user has interacted
            [email, password].forEach(field => {
                field.addEventListener('input', function() {
                    if (formSubmitted) {
                        const validationId = field.id + '-validation';
                        validateField(field, validationId);
                    }
                });
                
                field.addEventListener('blur', function() {
                    if (formSubmitted) {
                        const validationId = field.id + '-validation';
                        validateField(field, validationId);
                    }
                });
            });

            // Form submission validation
            form.addEventListener('submit', function(e) {
                formSubmitted = true;
                let isValid = true;
                
                // Validate all fields
                validateField(email, 'email-validation');
                validateField(password, 'password-validation');
                
                // Check if all fields are valid
                [email, password].forEach(field => {
                    if (!field.checkValidity()) {
                        isValid = false;
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    // Focus on first invalid field
                    const firstInvalid = form.querySelector('.invalid');
                    if (firstInvalid) {
                        firstInvalid.focus();
                    }
                }
            });
        });
    </script>
</body>
</html>
