<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .error { color: #e11d48; }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-green-50">

  <div class="w-full max-w-sm bg-white rounded-xl shadow p-8">
    <h1 class="text-2xl font-bold text-center text-green-700 mb-6">Sign in</h1>
    <?php if (isset($error)): ?>
      <p class="error text-center mb-4 text-sm"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" action="<?= site_url('login') ?>" class="space-y-5">
      <div>
        <label for="username" class="block text-gray-700 mb-1">Username or Email</label>
        <input type="text" id="username" name="username" required
               class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-green-300" />
      </div>
      <div>
        <label for="password" class="block text-gray-700 mb-1">Password</label>
        <input type="password" id="password" name="password" required
               class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-green-300" />
      </div>
      <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white font-semibold py-2 rounded transition">
        Login
      </button>
    </form>

    <p class="text-center mt-6 text-gray-600 text-sm">Don't have an account?
      <a href="<?= site_url('register') ?>" class="text-green-700 hover:underline font-semibold">Register</a>
    </p>
  </div>

</body>
</html>