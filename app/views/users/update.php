<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update User</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-green-50 flex items-center justify-center">

  <div class="w-full max-w-md bg-white rounded-xl shadow p-8">
    <h2 class="text-2xl font-bold text-center text-green-700 mb-6">Update User</h2>

    <form action="<?=site_url('users/update/'.$user['id'])?>" method="POST" class="space-y-5">
      <div>
        <label class="block text-gray-700 mb-1" for="first_name">First Name</label>
        <input type="text" name="first_name" id="first_name" value="<?= html_escape($user['first_name'])?>" required
               class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-green-300" />
      </div>
      <div>
        <label class="block text-gray-700 mb-1" for="last_name">Last Name</label>
        <input type="text" name="last_name" id="last_name" value="<?= html_escape($user['last_name'])?>" required
               class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-green-300" />
      </div>
      <div>
        <label class="block text-gray-700 mb-1" for="email">Email</label>
        <input type="email" name="email" id="email" value="<?= html_escape($user['email'])?>" required
               class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-green-300" />
      </div>
      <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white font-semibold py-2 rounded transition">
        Update
      </button>
    </form>
  </div>

</body>
</html>