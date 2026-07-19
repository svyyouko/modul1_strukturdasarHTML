<?php
// 1. Inisialisasi variabel untuk menampung nilai input dan status pesan
$nama = $email = $instansi = $pesan = "";
$pesan_error = "";
$data_valid  = false;

// 2. Memeriksa apakah form dikirimkan menggunakan metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // TAMBAHKAN ?? "" (Null Coalescing) AGAR BEBAS WARNING DI PHP 8+
    $nama     = trim($_POST["nama"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $instansi = trim($_POST["instansi"] ?? "");
    $pesan    = trim($_POST["pesan"] ?? "");

    // 3. VALIDASI SERVER-SIDE: Memeriksa apakah ada kolom yang dibiarkan kosong
    if (empty($nama) || empty($email) || empty($instansi) || empty($pesan)) {
        $pesan_error = "⚠️ Mohon maaf, seluruh kolom (Nama, Email, Asal Instansi, dan Pesan) wajib diisi!";
    } else {
        // 4. MENCEGAH XSS: Membersihkan karakter khusus sebelum ditampilkan
        $nama_bersih     = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
        $email_bersih    = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
        $instansi_bersih = htmlspecialchars($instansi, ENT_QUOTES, 'UTF-8');
        $pesan_bersih    = htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8');
        
        // Menandai bahwa seluruh data sudah lolos validasi
        $data_valid = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Digital</title>
    
    <!-- 5. CSS INTERNAL UNTUK PERATURAN TATA LETAK & DESAIN -->
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background: linear-gradient(135deg, #e0c3fc 0%, #8ec5fc 100%);
            color: #333;
            margin: 0;
            padding: 40px 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            padding: 35px 40px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #2c3e50;
            margin-top: 0;
            margin-bottom: 8px;
        }
        .subtitle {
            text-align: center;
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 25px;
            border-bottom: 2px solid #ed8f03;
            padding-bottom: 15px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #34495e;
            font-size: 14px;
        }
        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1.5px solid #dcdfe6;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
            background-color: #fafbfc;
        }
        input[type="text"]:focus,
        input[type="email"]:focus,
        textarea:focus {
            border-color: #ed8f03;
            background-color: #fff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(237, 143, 3, 0.15);
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        .btn-submit {
            width: 100%;
            background-color: #ed8f03;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 10px;
        }
        .btn-submit:hover {
            background-color: #d67f02;
        }
        /* Kotak Peringatan Error */
        .alert-error {
            background-color: #fde8e8;
            color: #c81e1e;
            padding: 15px;
            border-left: 5px solid #e24c4c;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        /* Kotak Hasil Output (Sukses) */
        .result-box {
            margin-top: 35px;
            background-color: #f8fefae6;
            border: 1px solid #a3e4d7;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(39, 174, 96, 0.05);
        }
        .result-box h3 {
            color: #27ae60;
            margin-top: 0;
            margin-bottom: 15px;
            border-bottom: 1px dashed #a3e4d7;
            padding-bottom: 10px;
        }
        .result-table {
            width: 100%;
            border-collapse: collapse;
        }
        .result-table td {
            padding: 10px 0;
            border-bottom: 1px solid #e8f8f2;
            vertical-align: top;
        }
        .result-table tr:last-child td {
            border-bottom: none;
        }
        .label-cell {
            font-weight: bold;
            color: #2c3e50;
            width: 35%;
        }
        .quote-pesan {
            font-style: italic;
            color: #555;
            background: #fff;
            padding: 10px 15px;
            border-left: 3px solid #27ae60;
            border-radius: 4px;
            margin: 0;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Buku Tamu Digital</h2>
    <div class="subtitle">Silakan tinggalkan pesan dan kesan Anda pada form di bawah ini</div>

    <!-- Menampilkan pesan error jika ada kolom yang kosong -->
    <?php if (!empty($pesan_error)): ?>
        <div class="alert-error">
            <?php echo $pesan_error; ?>
        </div>
    <?php endif; ?>

    <!-- Form Self-Processing: Mengirim data ke file ini sendiri menggunakan metode POST -->
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        
        <div class="form-group">
            <label for="nama">Nama Lengkap:</label>
            <!-- Fitur value="..." untuk mempertahankan teks yang sudah diketik jika terjadi error -->
            <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap Anda..." value="<?php echo htmlspecialchars($nama); ?>">
        </div>

        <div class="form-group">
            <label for="email">Alamat Email:</label>
            <input type="email" id="email" name="email" placeholder="contoh: nama@email.com" value="<?php echo htmlspecialchars($email); ?>">
        </div>

        <div class="form-group">
            <label for="instansi">Asal Instansi / Kota:</label>
            <input type="text" id="instansi" name="instansi" placeholder="Contoh: Universitas / Perusahaan / Kota Asal" value="<?php echo htmlspecialchars($instansi); ?>">
        </div>

        <div class="form-group">
            <label for="pesan">Pesan & Kesan:</label>
            <textarea id="pesan" name="pesan" placeholder="Tuliskan pesan, saran, atau kesan Anda di sini..."><?php echo htmlspecialchars($pesan); ?></textarea>
        </div>

        <button type="submit" class="btn-submit">Kirim Pesan Sekarang</button>
    </form>

    <!-- 6. BAGIAN OUTPUT: Menampilkan data jika seluruh input valid -->
    <?php if ($data_valid): ?>
        <div class="result-box">
            <h3>✅ Terima Kasih, Pesan Anda Telah Diterima!</h3>
            <table class="result-table">
                <tr>
                    <td class="label-cell">Nama Lengkap</td>
                    <td>: <?php echo $nama_bersih; ?></td>
                </tr>
                <tr>
                    <td class="label-cell">Email</td>
                    <td>: <?php echo $email_bersih; ?></td>
                </tr>
                <tr>
                    <td class="label-cell">Asal / Instansi</td>
                    <td>: <?php echo $instansi_bersih; ?></td>
                </tr>
                <tr>
                    <td class="label-cell">Pesan & Kesan</td>
                    <td>
                        <div class="quote-pesan">
                            "<?php echo nl2br($pesan_bersih); ?>"
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    <?php endif; ?>
</div>

</body>
</html>