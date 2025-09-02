<!DOCTYPE html>
<html>
<head>
    <title>Create User - User Management System</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 40px; 
            background-color: #f5f5f5; 
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        h2 { 
            color: #333; 
            margin: 0;
        }
        .back-btn {
            background: #6c757d;
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }
        .back-btn:hover {
            background: #5a6268;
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
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
            flex: 1;
        }
        .btn-primary {
            background: #28a745;
            color: white;
        }
        .btn-primary:hover {
            background: #218838;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #5a6268;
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
        <div class="header">
            <h2>Create New User</h2>
            <a href="/users" class="back-btn">← Back to Users</a>
        </div>
        
        <?php if(session()->getFlashdata('error')): ?>
            <div class="error"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        
        <?php if(session()->getFlashdata('success')): ?>
            <div class="success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        
        <?php if(isset($error)): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="post" action="/create" id="createForm" novalidate>
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" value="<?= old('username') ?>" 
                       required minlength="3" maxlength="20" pattern="[a-zA-Z0-9_]+"
                       title="Username must be 3-20 characters, letters, numbers, and underscores only">
                <span class="validation-message" id="username-validation"></span>
                <?php if (isset($errors['username'])): ?>
                    <div class="error" style="margin-top: 5px; padding: 5px; font-size: 12px;"><?= $errors['username'] ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?= old('email') ?>" 
                       required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                       title="Please enter a valid email address">
                <span class="validation-message" id="email-validation"></span>
                <?php if (isset($errors['email'])): ?>
                    <div class="error" style="margin-top: 5px; padding: 5px; font-size: 12px;"><?= $errors['email'] ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <div class="password-container">
                    <input type="password" id="password" name="password" 
                           required minlength="6" maxlength="50"
                           pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d@$!%*?&]{6,}$"
                           title="Password must be at least 6 characters with uppercase, lowercase, and number">
                    <button type="button" class="password-toggle" onclick="togglePassword('password')">👁️</button>
                </div>
                <span class="validation-message" id="password-validation"></span>
                <?php if (isset($errors['password'])): ?>
                    <div class="error" style="margin-top: 5px; padding: 5px; font-size: 12px;"><?= $errors['password'] ?></div>
                <?php endif; ?>
            </div>
            
            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Create User</button>
                <a href="/users" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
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
            const form = document.getElementById('createForm');
            const username = document.getElementById('username');
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            
            let formSubmitted = false;

            // Function to validate a field
            function validateField(field, validationId) {
                const value = field.value;
                const validation = document.getElementById(validationId);
                
                if (validationId === 'username-validation') {
                    if (value.length < 3) {
                        validation.textContent = 'Username must be at least 3 characters';
                        validation.className = 'validation-message validation-error';
                        field.className = 'invalid';
                    } else if (value.length > 20) {
                        validation.textContent = 'Username must be less than 20 characters';
                        validation.className = 'validation-message validation-error';
                        field.className = 'invalid';
                    } else if (!/^[a-zA-Z0-9_]+$/.test(value)) {
                        validation.textContent = 'Username can only contain letters, numbers, and underscores';
                        validation.className = 'validation-message validation-error';
                        field.className = 'invalid';
                    } else {
                        validation.textContent = '✓ Username is valid';
                        validation.className = 'validation-message validation-success';
                        field.className = 'valid';
                    }
                } else if (validationId === 'email-validation') {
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
                    if (value.length < 6) {
                        validation.textContent = 'Password must be at least 6 characters';
                        validation.className = 'validation-message validation-error';
                        field.className = 'invalid';
                    } else if (!/(?=.*[a-z])/.test(value)) {
                        validation.textContent = 'Password must contain at least one lowercase letter';
                        validation.className = 'validation-message validation-error';
                        field.className = 'invalid';
                    } else if (!/(?=.*[A-Z])/.test(value)) {
                        validation.textContent = 'Password must contain at least one uppercase letter';
                        validation.className = 'validation-message validation-error';
                        field.className = 'invalid';
                    } else if (!/(?=.*\d)/.test(value)) {
                        validation.textContent = 'Password must contain at least one number';
                        validation.className = 'validation-message validation-error';
                        field.className = 'invalid';
                    } else {
                        validation.textContent = '✓ Password is strong';
                        validation.className = 'validation-message validation-success';
                        field.className = 'valid';
                    }
                }
            }

            // Validate on input only after form has been submitted or user has interacted
            [username, email, password].forEach(field => {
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
                validateField(username, 'username-validation');
                validateField(email, 'email-validation');
                validateField(password, 'password-validation');
                
                // Check if all fields are valid
                [username, email, password].forEach(field => {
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
