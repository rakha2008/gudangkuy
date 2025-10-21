<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // 🔹 Cek apakah username sudah ada
    $cek = $conn->query("SELECT * FROM users WHERE username='$user'");
    if ($cek->num_rows > 0) {
        echo "<script>alert('Username sudah digunakan! Silakan pilih username lain.'); window.location='register.php';</script>";
    } else {
        // Jika belum ada, baru insert
        $sql = "INSERT INTO users (username, email, password) VALUES ('$user','$email','$pass')";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='index.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register - Champion Gudang</title>
  <link rel="icon" type="image/png" href="assets/logo2.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://unpkg.com/lucide-static/font/lucide.css">
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-900 via-gray-800 to-black font-sans">

  <!-- Card Container -->
  <div class="flex bg-white/10 backdrop-blur-lg border border-white/20 shadow-2xl rounded-2xl overflow-hidden w-full max-w-3xl">
    
    <!-- Left: Form -->
    <div class="w-1/2 p-8 text-white flex flex-col justify-center">
      <h2 class="text-2xl font-bold text-red-500 mb-6 text-center">Register Champion Gudang</h2>

      <form method="POST" class="space-y-5">
        
        <!-- Username -->
        <div>
          <label class="block text-sm font-medium mb-1">Username</label>
          <div class="flex items-center bg-white/10 rounded-lg border border-white/20">
            <i class="lucide lucide-user ml-3 text-gray-300"></i>
            <input type="text" name="username" required
              class="w-full px-3 py-2 bg-transparent focus:outline-none text-white placeholder-gray-400 text-sm" 
              placeholder="Masukkan username">
          </div>
        </div>

        <!-- Email -->
        <div>
          <label class="block text-sm font-medium mb-1">Email</label>
          <div class="flex items-center bg-white/10 rounded-lg border border-white/20">
            <i class="lucide lucide-mail ml-3 text-gray-300"></i>
            <input type="email" name="email" required
              class="w-full px-3 py-2 bg-transparent focus:outline-none text-white placeholder-gray-400 text-sm" 
              placeholder="Masukkan email">
          </div>
        </div>

        <!-- Password -->
        <div>
          <label class="block text-sm font-medium mb-1">Password</label>
          <div class="flex items-center bg-white/10 rounded-lg border border-white/20">
            <i class="lucide lucide-lock ml-3 text-gray-300"></i>
            <input type="password" name="password" required
              class="w-full px-3 py-2 bg-transparent focus:outline-none text-white placeholder-gray-400 text-sm" 
              placeholder="Masukkan password">
          </div>
        </div>

        <!-- Button -->
        <button type="submit" 
          class="w-full bg-red-600 py-2 rounded-lg font-semibold shadow-lg hover:bg-red-700 transition transform hover:scale-[1.02] text-sm">
          Register
        </button>
      </form>

      <!-- Login Link -->
      <p class="text-center text-xs text-gray-300 mt-4">
        Sudah punya akun? 
        <a href="index.php" class="text-red-400 font-semibold hover:underline">Login</a>
      </p>
    </div>

    <!-- Right: Logo -->
    <div class="w-1/2 flex items-center justify-center bg-gradient-to-br from-gray-800 to-gray-900 p-6">
      <img src="assets/logo2.png" alt="Logo Champion" class="w-75 h-75 object-contain">
    </div>

  </div>

</body>
</html>
