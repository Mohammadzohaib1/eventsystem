<?php
require_once __DIR__ . '/includes/auth.php';

// Already logged in? Redirect to appropriate dashboard
if (isAdmin()) { header('Location: admin/dashboard.php'); exit; }
if (isStudent()) { header('Location: student/portal.php'); exit; }

$pageTitle = 'SENS — Login';
require_once __DIR__ . '/includes/header.php';
?>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-primary-50 via-white to-accent-50 px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-primary-600 rounded-2xl mb-4 shadow-lg shadow-primary-200">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            </div>
            <h1 class="text-3xl font-extrabold text-gray-900">Smart Event Notification</h1>
            <p class="mt-2 text-gray-500">Sign in to your university portal</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl shadow-gray-200/50 p-8">
            <form id="loginForm" class="space-y-5">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="you@university.edu"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition text-sm">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Enter your password"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition text-sm">
                </div>

                <div id="login-error" class="hidden text-sm text-red-600 bg-red-50 p-3 rounded-xl"></div>

                <button type="submit" id="loginBtn"
                        class="w-full py-3 bg-primary-600 text-white font-semibold rounded-xl hover:bg-primary-700 focus:ring-4 focus:ring-primary-200 transition text-sm">
                    Sign In
                </button>
            </form>

            <div class="mt-6 border-t border-gray-100 pt-5">
                <p class="text-xs text-gray-400 text-center mb-3">Demo Accounts</p>
                <div class="grid grid-cols-2 gap-3">
                    <button onclick="fillDemo('admin@university.edu','admin123')"
                            class="py-2.5 px-3 bg-primary-50 text-primary-700 text-xs font-medium rounded-lg hover:bg-primary-100 transition text-center">
                        Admin Login
                    </button>
                    <button onclick="fillDemo('ali@student.edu','student123')"
                            class="py-2.5 px-3 bg-accent-50 text-accent-700 text-xs font-medium rounded-lg hover:bg-accent-100 transition text-center">
                        Student Login
                    </button>
                </div>
            </div>
        </div>

        <p class="text-center text-xs text-gray-400 mt-6">&copy; 2025 SENS — University Smart Notification System</p>
    </div>
</div>

<script>
function fillDemo(email, pass) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = pass;
}

document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = document.getElementById('loginBtn');
    const errBox = document.getElementById('login-error');
    errBox.classList.add('hidden');
    btn.disabled = true;
    btn.textContent = 'Signing in...';

    const formData = new FormData(this);

    try {
        const res = await fetch('api/login.php', { method: 'POST', body: formData });
        const data = await res.json();
        if (data.success) {
            window.location.href = data.redirect;
        } else {
            errBox.textContent = data.message;
            errBox.classList.remove('hidden');
        }
    } catch (err) {
        errBox.textContent = 'Network error. Please try again.';
        errBox.classList.remove('hidden');
    }

    btn.disabled = false;
    btn.textContent = 'Sign In';
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
