<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Authentication</title>
    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .auth-container {
            max-width: 440px;
        }
        .input-field {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            transition: all 0.15s ease-in-out;
        }
        .input-field:focus {
            border-color: #4f46e5;
            ring: 2px;
            ring-color: #4f46e5;
            outline: none;
        }
        .btn-primary {
            background-color: #4f46e5;
            color: white;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            font-weight: 600;
            transition: background-color 0.15s ease-in-out;
        }
        .btn-primary:hover {
            background-color: #4338ca;
        }
        .tab-button.active {
            border-bottom: 2px solid #4f46e5;
            color: #4f46e5;
            font-weight: 600;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="auth-container bg-white p-8 rounded-xl shadow-2xl w-full">
        <h2 class="text-3xl font-bold text-gray-900 text-center mb-6">User Authentication</h2>

        <!-- Tab Controls -->
        <div class="flex border-b border-gray-200 mb-6">
            <button id="tab-login-btn" onclick="showTab('login')" class="tab-button px-4 py-2 text-lg text-gray-600 active focus:outline-none">
                Login
            </button>
            <button id="tab-register-btn" onclick="showTab('register')" class="tab-button px-4 py-2 text-lg text-gray-600 focus:outline-none">
                Register
            </button>
        </div>

        <!-- Success/Error Messages (will be displayed regardless of tab) -->
        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded" role="alert">
                <p class="font-bold">Please correct the following errors:</p>
                <ul class="list-disc list-inside text-sm mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <!-- Login Form (Tab Content) -->
        <div id="tab-login" class="tab-content space-y-4">
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="login_email" class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input id="login_email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                           class="input-field">
                </div>

                <div>
                    <label for="login_password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input id="login_password" type="password" name="password" required autocomplete="current-password"
                           class="input-field">
                </div>

                <!-- CAPTCHA INPUT -->
                <div>
                    <label for="login_captcha" class="block text-sm font-medium text-gray-700">
                        Captcha: {{ $num1 }} + {{ $num2 }} = ?
                    </label>
                    <!-- Using type="number" to ensure the field only accepts numeric input and for better mobile keyboard support -->
                    <input id="login_captcha" type="number" name="captcha" required autocomplete="off"
                           class="input-field">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full btn-primary">
                        Log In
                    </button>
                </div>
            </form>
        </div>

        <!-- Registration Form (Tab Content) -->
        <div id="tab-register" class="tab-content space-y-4 hidden">
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="register_name" class="block text-sm font-medium text-gray-700">Name</label>
                    <input id="register_name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name"
                           class="input-field">
                </div>

                <div>
                    <label for="register_email" class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input id="register_email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                           class="input-field">
                </div>

                <div>
                    <label for="register_password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input id="register_password" type="password" name="password" required autocomplete="new-password"
                           class="input-field">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                           class="input-field">
                </div>

                <!-- CAPTCHA INPUT -->
                <div>
                    <label for="register_captcha" class="block text-sm font-medium text-gray-700">
                        Captcha: {{ $num1 }} + {{ $num2 }} = ?
                    </label>
                    <!-- Using type="number" -->
                    <input id="register_captcha" type="number" name="captcha" required autocomplete="off"
                           class="input-field">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full btn-primary">
                        Register
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showTab(tabId) {
            // Hide all tab content
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
            });
            // Deactivate all tab buttons
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('active');
            });

            // Show the selected tab content
            document.getElementById(`tab-${tabId}`).classList.remove('hidden');
            // Activate the selected tab button
            document.getElementById(`tab-${tabId}-btn`).classList.add('active');

            // Store the active tab in local storage
            localStorage.setItem('activeAuthTab', tabId);
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Check for validation errors. If errors exist, show the form that was submitted.
            // In Laravel, errors are often associated with the form that was submitted.
            // Since we use old('input') and we know the captcha error occurred, we assume it was the login form
            // unless we have specific old inputs for registration fields.
            const hasRegistrationInput = document.getElementById('register_name').value || document.getElementById('register_password').value;
            const hasLoginInput = document.getElementById('login_email').value;
            
            let activeTab = localStorage.getItem('activeAuthTab') || 'login';

            // Override with logic if validation failed
            if (hasRegistrationInput && !hasLoginInput) {
                activeTab = 'register';
            } else if (hasLoginInput && !hasRegistrationInput) {
                activeTab = 'login';
            } else if ({{ $errors->any() ? 'true' : 'false' }}) {
                // If errors but no distinguishing input, default to login
                activeTab = 'login';
            }
            
            showTab(activeTab);
        });
    </script>
</body>
</html>