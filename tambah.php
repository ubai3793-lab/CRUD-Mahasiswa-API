<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
            line-height: 1.5;
            padding: 32px 16px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
            padding: 28px;
        }

        .header {
            margin-bottom: 24px;
        }

        .header h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0f172a;
        }

        .header p {
            font-size: 0.9rem;
            color: #64748b;
            margin-top: 2px;
        }

        .alert {
            display: none;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 0.925rem;
        }

        .alert ul {
            margin-top: 6px;
            padding-left: 18px;
        }

        .alert-success {
            background-color: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background-color: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 10px 12px;
            font-size: 0.95rem;
            font-family: inherit;
            color: #1e293b;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input[type="text"]:focus,
        input[type="email"]:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 24px;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            padding: 10px 18px;
            font-size: 0.925rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }

        .btn:active {
            transform: translateY(1px);
        }

        .btn-primary {
            background-color: #2563eb;
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
        }

        .btn-primary:disabled {
            background-color: #93c5fd;
            cursor: not-allowed;
        }

        .btn-secondary {
            background-color: #e2e8f0;
            color: #334155;
        }

        .btn-secondary:hover {
            background-color: #cbd5e1;
        }
    </style>
</head>
<body>
    <main class="container">
        <div class="header">
            <h1>Tambah Mahasiswa</h1>
            <p>Isi formulir berikut untuk menambahkan data mahasiswa baru</p>
        </div>

        <div id="alertBox" class="alert" role="alert"></div>

        <form id="tambahForm" novalidate>
            <div class="form-group">
                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim" maxlength="20" placeholder="Contoh: 2024001" required>
            </div>

            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" maxlength="100" placeholder="Contoh: Budi Santoso" required>
            </div>

            <div class="form-group">
                <label for="jurusan">Jurusan</label>
                <input type="text" id="jurusan" name="jurusan" maxlength="100" placeholder="Contoh: Teknik Informatika" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" maxlength="100" placeholder="Contoh: budi@example.com" required>
            </div>

            <div class="form-actions">
                <button type="submit" id="btnSimpan" class="btn btn-primary">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </main>

    <script>
        const API_URL = 'http://localhost/CRD_mahasiswa/api/mahasiswa.php';

        const form = document.getElementById('tambahForm');
        const btnSimpan = document.getElementById('btnSimpan');
        const alertBox = document.getElementById('alertBox');

        function showAlert(type, message, errors = null) {
            alertBox.className = 'alert ' + (type === 'success' ? 'alert-success' : 'alert-error');
            alertBox.innerHTML = '';

            const messageText = document.createElement('div');
            messageText.textContent = message;
            alertBox.appendChild(messageText);

            if (errors && typeof errors === 'object') {
                const list = document.createElement('ul');
                Object.values(errors).forEach((errMsg) => {
                    const item = document.createElement('li');
                    item.textContent = errMsg;
                    list.appendChild(item);
                });
                alertBox.appendChild(list);
            }

            alertBox.style.display = 'block';
        }

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const payload = {
                nim: document.getElementById('nim').value.trim(),
                nama: document.getElementById('nama').value.trim(),
                jurusan: document.getElementById('jurusan').value.trim(),
                email: document.getElementById('email').value.trim()
            };

            btnSimpan.disabled = true;
            btnSimpan.textContent = 'Menyimpan...';
            alertBox.style.display = 'none';

            try {
                const response = await fetch(API_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();

                if (!response.ok || result.status !== 'success') {
                    showAlert(
                        'error',
                        result.message || 'Gagal menambahkan data mahasiswa.',
                        result.errors || null
                    );
                    btnSimpan.disabled = false;
                    btnSimpan.textContent = 'Simpan';
                    return;
                }

                showAlert('success', (result.message || 'Data mahasiswa berhasil ditambahkan.') + ' Mengalihkan ke halaman utama...');

                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 1200);
            } catch (error) {
                showAlert('error', 'Terjadi kesalahan koneksi ke API: ' + error.message);
                btnSimpan.disabled = false;
                btnSimpan.textContent = 'Simpan';
            }
        });
    </script>
</body>
</html>
