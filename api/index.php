<?php
phpinfo();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kalkulator Umur Super Cepat</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .container {
      background: #fff;
      padding: 25px 30px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      width: 340px;
      text-align: center;
    }
    input[type="text"], button {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 16px;
    }
    button {
      background-color: #007bff;
      color: white;
      border: none;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background-color: #0056b3;
    }
    .hasil {
      margin-top: 20px;
      font-size: 18px;
      font-weight: bold;
      color: #333;
    }
    .note {
      font-size: 14px;
      color: #777;
      margin-top: 5px;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Kalkulator Umur Super Cepat</h2>
  <form method="POST">
    <label for="tanggal_lahir">Masukkan Tanggal Lahir:</label>
    <input type="text" name="tanggal_lahir" id="tanggal_lahir" placeholder="contoh: 25082022" required maxlength="8" autofocus>
    <div class="note">Format: DDMMYYYY (tanpa tanda /)</div>
    <button type="submit" name="hitung">Hitung Umur</button>
  </form>

  <?php
  if (isset($_POST['hitung'])) {
      $input = trim($_POST['tanggal_lahir']);

      if (preg_match('/^\d{8}$/', $input)) {
          $hari = substr($input, 0, 2);
          $bulan = substr($input, 2, 2);
          $tahun = substr($input, 4, 4);

          $tanggal_lahir = "$tahun-$bulan-$hari";
          $tanggal_sekarang = date("Y-m-d");

          $lahir = DateTime::createFromFormat('Y-m-d', $tanggal_lahir);
          $sekarang = new DateTime($tanggal_sekarang);

          if ($lahir && $lahir->format('Y-m-d') === $tanggal_lahir) {
              $umur = $sekarang->diff($lahir);
              echo "<div class='hasil'>";
              echo "Umur: " . $umur->y . " tahun, " . $umur->m . " bulan, " . $umur->d . " hari";
              echo "</div>";
          } else {
              echo "<div class='hasil' style='color:red;'>Tanggal tidak valid!</div>";
          }
      } else {
          echo "<div class='hasil' style='color:red;'>Format harus 8 angka (DDMMYYYY)</div>";
      }
  }
  ?>
</div>

<script>
  // Auto fokus saat halaman dibuka
  const input = document.getElementById("tanggal_lahir");
  input.focus();

  // Kalau user tekan "/", langsung fokus ke input
  document.addEventListener("keydown", (e) => {
    if (e.key === "/") {
      e.preventDefault(); // biar gak ngetik / di tempat lain
      input.focus();
      input.select(); // langsung siap ketik ulang
    }
  });
</script>

</body>
</html>


