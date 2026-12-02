<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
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

        .alert-info {
            background-color: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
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

        input:disabled {
            background-color: #f8fafc;
            color: #94a3b8;
            cursor: not-allowed;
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
            <h1>Edit Mahasiswa</h1>
            <p>Ubah data mahasiswa lalu simpan perubahan</p>
        </div>

        <div id="alertBox" class="alert" role="alert"></div>

        <form id="editForm" novalidate>
            <div class="form-group">
                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim" maxlength="20" placeholder="Contoh: 2024001" required disabled>
            </div>

            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" maxlength="100" placeholder="Contoh: Budi Santoso" required disabled>
            </div>

            <div class="form-group">
                <label for="jurusan">Jurusan</label>
                <input type="text" id="jurusan" name="jurusan" maxlength="100" placeholder="Contoh: Teknik Informatika" required disabled>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" maxlength="100" placeholder="Contoh: budi@example.com" required disabled>
            </div>

            <div class="form-actions">
                <button type="submit" id="btnSimpan" class="btn btn-primary" disabled>Simpan Perubahan</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </main>

    <script>
        const API_URL = 'http://localhost/CRD_mahasiswa/api/mahasiswa.php';

        const params = new URLSearchParams(window.location.search);
        const mahasiswaId = params.get('id');

        const form = document.getElementById('editForm');
        const btnSimpan = document.getElementById('btnSimpan');
        const alertBox = document.getElementById('alertBox');
        const nimInput = document.getElementById('nim');
        const namaInput = document.getElementById('nama');
        const jurusanInput = document.getElementById('jurusan');
        const emailInput = document.getElementById('email');

        function showAlert(type, message, errors = null) {
            const typeClass = type === 'success'
                ? 'alert-success'
                : (type === 'info' ? 'alert-info' : 'alert-error');

            alertBox.className = 'alert ' + typeClass;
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

        function setFormEnabled(enabled) {
            nimInput.disabled = !enabled;
            namaInput.disabled = !enabled;
            jurusanInput.disabled = !enabled;
            emailInput.disabled = !enabled;
            btnSimpan.disabled = !enabled;
        }

        async function loadDetailMahasiswa() {
            if (!mahasiswaId || !/^\d+$/.test(mahasiswaId) || Number(mahasiswaId) < 1) {
                showAlert('error', 'ID mahasiswa pada URL tidak valid.');
                return;
            }

            showAlert('info', 'Memuat data mahasiswa...');

            try {
                const response = await fetch(`${API_URL}?id=${encodeURIComponent(mahasiswaId)}`, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (!response.ok || result.status !== 'success' || !result.data) {
                    throw new Error(result.message || 'Data mahasiswa tidak ditemukan.');
                }

                nimInput.value = result.data.nim ?? '';
                namaInput.value = result.data.nama ?? '';
                jurusanInput.value = result.data.jurusan ?? '';
                emailInput.value = result.data.email ?? '';

                alertBox.style.display = 'none';
                setFormEnabled(true);
            } catch (error) {
                showAlert('error', 'Gagal memuat data: ' + error.message);
            }
        }

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const payload = {
                nim: nimInput.value.trim(),
                nama: namaInput.value.trim(),
                jurusan: jurusanInput.value.trim(),
                email: emailInput.value.trim()
            };

            btnSimpan.disabled = true;
            btnSimpan.textContent = 'Menyimpan...';
            alertBox.style.display = 'none';

            try {
                const response = await fetch(`${API_URL}?id=${encodeURIComponent(mahasiswaId)}`, {
                    method: 'PUT',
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
                        result.message || 'Gagal memperbarui data mahasiswa.',
                        result.errors || null
                    );
                    btnSimpan.disabled = false;
                    btnSimpan.textContent = 'Simpan Perubahan';
                    return;
                }

                showAlert('success', (result.message || 'Data mahasiswa berhasil diperbarui.') + ' Mengalihkan ke halaman utama...');

                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 1200);
            } catch (error) {
                showAlert('error', 'Terjadi kesalahan koneksi ke API: ' + error.message);
                btnSimpan.disabled = false;
                btnSimpan.textContent = 'Simpan Perubahan';
            }
        });

        document.addEventListener('DOMContentLoaded', loadDetailMahasiswa);
    </script>
</body>
</html>
