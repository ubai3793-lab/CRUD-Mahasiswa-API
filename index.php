<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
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
            max-width: 960px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
            padding: 28px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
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

        .btn-primary {
            display: inline-block;
            text-decoration: none;
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 10px 18px;
            font-size: 0.925rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
        }

        .btn-primary:active {
            transform: translateY(1px);
        }

        .alert {
            display: none;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 0.925rem;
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

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-action {
            display: inline-block;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            padding: 6px 12px;
            font-size: 0.85rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .btn-edit {
            background-color: #f59e0b;
            color: #ffffff;
        }

        .btn-edit:hover {
            background-color: #d97706;
        }

        .btn-delete {
            background-color: #ef4444;
            color: #ffffff;
        }

        .btn-delete:hover {
            background-color: #dc2626;
        }

        .btn-delete:disabled {
            background-color: #fca5a5;
            cursor: not-allowed;
        }

        .table-wrapper {
            overflow-x: auto;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.95rem;
        }

        thead {
            background-color: #f8fafc;
        }

        th {
            padding: 12px 16px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #475569;
            border-bottom: 1px solid #e2e8f0;
        }

        td {
            padding: 13px 16px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background-color: #f8fafc;
        }

        .status-cell {
            text-align: center;
            color: #64748b;
            padding: 28px 16px;
        }
    </style>
</head>
<body>
    <main class="container">
        <div class="header">
            <div>
                <h1>Data Mahasiswa</h1>
                <p>Daftar mahasiswa yang diambil dari REST API</p>
            </div>
            <a href="tambah.php" id="btnTambah" class="btn-primary">
                + Tambah Mahasiswa
            </a>
        </div>

        <div id="alertBox" class="alert" role="alert"></div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="mahasiswaTableBody">
                    <tr>
                        <td colspan="6" class="status-cell">Memuat data mahasiswa...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

    <script>
        const API_URL = 'http://localhost/CRD_mahasiswa/api/mahasiswa.php';

        const tableBody = document.getElementById('mahasiswaTableBody');
        const alertBox = document.getElementById('alertBox');

        function showAlert(type, message) {
            alertBox.className = 'alert ' + (type === 'success' ? 'alert-success' : 'alert-error');
            alertBox.textContent = message;
            alertBox.style.display = 'block';
        }

        function setTableStatus(message) {
            tableBody.innerHTML = '';
            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 6;
            cell.className = 'status-cell';
            cell.textContent = message;
            row.appendChild(cell);
            tableBody.appendChild(row);
        }

        async function handleDelete(mahasiswa, deleteButton) {
            const confirmed = confirm(
                `Apakah Anda yakin ingin menghapus data mahasiswa "${mahasiswa.nama}" (NIM: ${mahasiswa.nim})?`
            );

            if (!confirmed) {
                return;
            }

            deleteButton.disabled = true;
            deleteButton.textContent = 'Menghapus...';
            alertBox.style.display = 'none';

            try {
                const response = await fetch(`${API_URL}?id=${encodeURIComponent(mahasiswa.id)}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (!response.ok || result.status !== 'success') {
                    throw new Error(result.message || 'Gagal menghapus data mahasiswa.');
                }

                showAlert('success', result.message || 'Data mahasiswa berhasil dihapus.');
                await loadMahasiswa();
            } catch (error) {
                showAlert('error', 'Terjadi kesalahan: ' + error.message);
                deleteButton.disabled = false;
                deleteButton.textContent = 'Hapus';
            }
        }

        function renderMahasiswa(daftarMahasiswa) {
            if (!Array.isArray(daftarMahasiswa) || daftarMahasiswa.length === 0) {
                setTableStatus('Belum ada data mahasiswa.');
                return;
            }

            tableBody.innerHTML = '';

            daftarMahasiswa.forEach((mhs) => {
                const row = document.createElement('tr');

                const fields = [mhs.id, mhs.nim, mhs.nama, mhs.jurusan, mhs.email];
                fields.forEach((value) => {
                    const cell = document.createElement('td');
                    cell.textContent = value ?? '-';
                    row.appendChild(cell);
                });

                const actionCell = document.createElement('td');
                const actionGroup = document.createElement('div');
                actionGroup.className = 'action-buttons';

                const editLink = document.createElement('a');
                editLink.href = `edit.php?id=${encodeURIComponent(mhs.id)}`;
                editLink.className = 'btn-action btn-edit';
                editLink.textContent = 'Edit';

                const deleteButton = document.createElement('button');
                deleteButton.type = 'button';
                deleteButton.className = 'btn-action btn-delete';
                deleteButton.textContent = 'Hapus';
                deleteButton.addEventListener('click', () => handleDelete(mhs, deleteButton));

                actionGroup.appendChild(editLink);
                actionGroup.appendChild(deleteButton);
                actionCell.appendChild(actionGroup);
                row.appendChild(actionCell);

                tableBody.appendChild(row);
            });
        }

        async function loadMahasiswa() {
            try {
                const response = await fetch(API_URL, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (!response.ok || result.status !== 'success') {
                    throw new Error(result.message || 'Gagal mengambil data mahasiswa.');
                }

                renderMahasiswa(result.data);
            } catch (error) {
                setTableStatus('Data tidak dapat dimuat.');
                showAlert('error', 'Terjadi kesalahan: ' + error.message);
            }
        }

        document.addEventListener('DOMContentLoaded', loadMahasiswa);
    </script>
</body>
</html>
