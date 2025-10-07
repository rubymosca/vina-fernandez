<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .error { color: #e11d48; }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-green-50">

  <div class="w-full max-w-sm bg-white rounded-xl shadow p-8">
    <h1 class="text-2xl font-bold text-center text-green-700 mb-6">Register</h1>
    <?php if (isset($error)): ?>
      <p class="error text-center mb-4 text-sm"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" action="<?= site_url('register') ?>" class="space-y-5">
      <div>
        <label for="username" class="block text-gray-700 mb-1">Username</label>
        <input type="text" id="username" name="username" required
               class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-green-300" />
      </div>
      <div>
        <label for="email" class="block text-gray-700 mb-1">Email</label>
        <input type="email" id="email" name="email" required
               class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-green-300" />
      </div>
      <div>
        <label for="password" class="block text-gray-700 mb-1">Password</label>
        <input type="password" id="password" name="password" required
               class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-green-300" />
      </div>
      <div>
        <label for="role" class="block text-gray-700 mb-1">Role</label>
        <select id="role" name="role"
                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-green-300">
          <option value="user" selected>User</option>
          <option value="admin">Admin</option>
        </select>
      </div>
      <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white font-semibold py-2 rounded transition">
        Register
      </button>
    </form>

    <p class="text-center mt-6 text-gray-600 text-sm">Already have an account?
      <a href="<?= site_url('login') ?>" class="text-green-700 hover:underline font-semibold">Login here</a>
    </p>
  </div>

</body>
</html>