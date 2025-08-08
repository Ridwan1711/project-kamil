<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Tabungan Siswa'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .glass-effect {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn-hover {
            transition: all 0.3s ease;
        }

        .btn-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen p-4">
    <!-- Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-white opacity-10 rounded-full floating"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white opacity-10 rounded-full floating"
            style="animation-delay: -1.5s;"></div>
        <div class="absolute top-1/2 left-1/4 w-40 h-40 bg-white opacity-5 rounded-full floating"
            style="animation-delay: -0.5s;"></div>
    </div>

    <!-- Main Container -->
    <div class="relative z-10 w-full max-w-md">
        <!-- Logo and Title -->
        <div class="text-center mb-8">
            <div
                class="inline-flex items-center justify-center w-20 h-20 bg-white rounded-full shadow-2xl mb-6 floating">
                <img src="./unnamed.jpg" alt="logo" class="w-full h-full object-cover">
            </div>
            <h1 class="text-4xl font-bold text-white mb-2">Tabungan Siswa</h1>
            <p class="text-blue-100 text-lg">Sistem Manajemen Tabungan Digital</p>
        </div>
        
        <!-- Content -->
        <div class="container">
            <?php
            // Check if user is already logged in
            session_start();
            if (isset($_SESSION["auth"]) && $_SESSION["auth"] === true) {
                // User is logged in, redirect to dashboard
                header("Location: app.php");
                exit();
            }
            
            // Check if content variable is set (for register and lupa pages)
            if (isset($content) && !empty($content)) {
                echo $content;
            } else {
                // Load the login view by default
                include 'views/auth/login.php';
            }
            ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="fixed bottom-4 left-1/2 transform -translate-x-1/2 text-center">
        <p class="text-blue-100 text-sm">
            &copy; <?php echo date('Y'); ?> Tabungan Siswa. All rights reserved.
        </p>
    </footer>

    <style>
        /* Custom form styling */
        .login-form {
            background: transparent;
            padding: 0;
            border-radius: 0;
            box-shadow: none;
            width: 100%;
            text-align: left;
        }

        .login-form h2 {
            display: none;
        }

        .input-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }

        .input-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: white;
            font-size: 0.875rem;
        }

        .input-group input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 0.75rem;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .input-group input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .input-group input:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.5);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
        }

        .login-button {
            width: 100%;
            padding: 0.875rem 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 0.75rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .login-button:active {
            transform: translateY(0);
        }

        /* Error styling */
        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fecaca;
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.875rem;
        }

        /* Success styling */
        .success-message {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #bbf7d0;
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.875rem;
        }

        /* Responsive adjustments */
        @media (max-width: 640px) {
            .glass-effect {
                margin: 0 1rem;
            }
        }
    </style>

    <script>
        // Add floating animation to elements
        document.addEventListener('DOMContentLoaded', function () {
            // Add input focus effects
            const inputs = document.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('focus', function () {
                    this.parentElement.classList.add('input-focus');
                });

                input.addEventListener('blur', function () {
                    this.parentElement.classList.remove('input-focus');
                });
            });

            // Add button hover effects
            const buttons = document.querySelectorAll('button');
            buttons.forEach(button => {
                button.classList.add('btn-hover');
            });

            // Add loading animation
            setTimeout(() => {
                document.querySelector('.glass-effect').style.opacity = '1';
                document.querySelector('.glass-effect').style.transform = 'translateY(0)';
            }, 100);
        });

        // Show success/error messages with animation
        function showMessage(message, type = 'success') {
            const messageDiv = document.createElement('div');
            messageDiv.className = type === 'success' ? 'success-message' : 'error-message';
            messageDiv.textContent = message;

            const form = document.querySelector('.login-form');
            form.insertBefore(messageDiv, form.firstChild);

            setTimeout(() => {
                messageDiv.remove();
            }, 5000);
        }
    </script>
</body>

</html>