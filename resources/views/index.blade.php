<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Education History</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;

            background:
                radial-gradient(circle at top left, rgba(255, 90, 120, 0.15), transparent 25%),
                radial-gradient(circle at bottom right, rgba(255, 180, 120, 0.12), transparent 25%),
                linear-gradient(135deg,
                    #120203 0%,
                    #25070d 25%,
                    #4a1020 55%,
                    #6e1831 80%,
                    #8b2342 100%);
        }

        /* SIDEBAR */

        .sidebar {
            width: 240px;
            height: 100vh;

            position: fixed;
            left: 0;
            top: 0;

            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);

            border-right: 1px solid rgba(255, 255, 255, 0.1);

            padding: 30px 20px;

            z-index: 1000;

            transition: 0.4s;
        }

        .sidebar.close {
            width: 90px;
        }

        .sidebar.close nav a {
            opacity: 0;
            pointer-events: none;
        }

        .sidebar.close+.main-content {
            margin-left: 90px;
            width: calc(100% - 90px);
        }

        .main-content {
            margin-left: 240px;
            width: calc(100% - 240px);

            padding: 40px;

            transition: 0.4s;
        }

        .menu-toggle {
            font-size: 34px;
            color: #ffd7b4;

            text-align: center;

            margin-bottom: 50px;

            cursor: pointer;
        }

        .sidebar nav {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .sidebar nav a {
            text-decoration: none;
            color: #ffd7b4;

            padding: 14px 18px;
            border-radius: 14px;

            background: rgba(255, 255, 255, 0.05);

            border: 1px solid rgba(255, 255, 255, 0.08);

            transition: all 0.3s ease;
        }

        .sidebar nav a:hover {
            background: rgba(255, 255, 255, 0.12);

            transform: translateX(5px);
        }

        /* HEADER */

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;

            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 48px;
            color: #ffd7b4;
        }

        /* BUTTON */

        .add-btn {
            padding: 14px 22px;

            border-radius: 14px;

            background: rgba(255, 255, 255, 0.08);

            border: 1px solid rgba(255, 255, 255, 0.15);

            color: #ffd7b4;
            font-weight: 500;

            cursor: pointer;

            transition: 0.3s;
        }

        .add-btn:hover {
            transform: translateY(-3px);
        }

        /* SUCCESS */

        .success {
            margin-bottom: 25px;
            padding: 15px;

            border-radius: 14px;

            background: rgba(34, 197, 94, 0.12);
            border: 1px solid rgba(34, 197, 94, 0.4);

            color: #d1fae5;
        }

        /* TABLE */

        .table-wrapper {
            overflow-x: auto;

            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);

            border-radius: 24px;

            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: rgba(255, 255, 255, 0.08);
        }

        thead th {
            padding: 22px;
            text-align: left;

            color: #ffd7b4;
        }

        tbody tr {
            transition: 0.3s;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        tbody tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        tbody td {
            padding: 22px;
            color: white;
        }

        /* ACTION BUTTON */

        .actions {
            display: flex;
            gap: 10px;
        }

        .edit-btn {
            padding: 9px 16px;
            border-radius: 10px;

            background: rgba(250, 204, 21, 0.15);
            border: 1px solid rgba(250, 204, 21, 0.3);

            color: #fde68a;

            cursor: pointer;
        }

        .delete-btn {
            padding: 9px 16px;
            border-radius: 10px;

            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);

            color: #fecaca;

            cursor: pointer;
        }

        .empty {
            text-align: center;
            padding: 30px;

            color: rgba(255, 255, 255, 0.7);
        }

        /* MODAL */

        .modal {
            position: fixed;
            inset: 0;

            background: rgba(0, 0, 0, 0.6);

            display: none;
            justify-content: center;
            align-items: center;

            z-index: 2000;
        }

        .modal-content {
            width: 90%;
            max-width: 500px;

            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(25px);

            border: 1px solid rgba(255, 255, 255, 0.1);

            border-radius: 25px;

            padding: 30px;

            position: relative;
        }

        .modal-content h2 {
            margin-bottom: 20px;
            color: #ffd7b4;
        }

        .modal-content form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .modal-content input {
            padding: 14px;
            border-radius: 12px;
            border: none;
            outline: none;

            background: rgba(255, 255, 255, 0.08);
            color: white;
        }

        .submit-btn {
            padding: 14px;
            border: none;
            border-radius: 12px;

            background: linear-gradient(135deg, #ff8a8a, #ff4d6d);

            color: white;
            font-weight: 600;

            cursor: pointer;
        }

        .close-btn {
            position: absolute;
            top: 15px;
            right: 20px;

            font-size: 30px;
            cursor: pointer;

            color: #ffd7b4;
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->

    <div class="sidebar close">

        <div class="menu-toggle">
            ☰
        </div>

        <nav>
            <a href="/home">Home</a>
            <a href="/about">About</a>
            <a href="/project">Project</a>
            <a href="/education">Education</a>
            <a href="/contact">Contact</a>
        </nav>

    </div>

    <!-- MAIN CONTENT -->

    <div class="main-content">

        <div class="header">

            <h1>Educational History</h1>

            <button class="add-btn" onclick="openAddModal()">
                + Add Data
            </button>

        </div>

        @if(session('success'))

            <div class="success">
                {{ session('success') }}
            </div>

        @endif

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Sekolah</th>
                        <th>Degree</th>
                        <th>Tahun Mulai</th>
                        <th>Tahun Selesai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($educations as $index => $edu)

                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td>{{ $edu->school_name }}</td>

                            <td>{{ $edu->degree }}</td>

                            <td>{{ $edu->start_year }}</td>

                            <td>
                                {{ $edu->end_year ?? 'Masih Berlangsung' }}
                            </td>

                            <td>

                                <div class="actions">

                                    <!-- EDIT -->

                                    <button class="edit-btn" onclick="openEditModal(
                                            '{{ $edu->id }}',
                                            '{{ $edu->school_name }}',
                                            '{{ $edu->degree }}',
                                            '{{ $edu->start_year }}',
                                            '{{ $edu->end_year }}'
                                        )">

                                        Edit

                                    </button>

                                    <!-- DELETE -->

                                    <form action="{{ route('education.destroy', $edu->id) }}" method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete-btn">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada data
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <!-- ADD MODAL -->

    <div class="modal" id="addModal">

        <div class="modal-content">

            <span class="close-btn" onclick="closeAddModal()">
                &times;
            </span>

            <h2>Add Educational Information</h2>

            <form action="{{ route('education.store') }}" method="POST">

                @csrf

                <input type="text" name="school_name" placeholder="Nama Sekolah" required>

                <input type="text" name="degree" placeholder="Degree" required>

                <input type="number" name="start_year" placeholder="Tahun Mulai" required>

                <input type="number" name="end_year" placeholder="Tahun Selesai">

                <button type="submit" class="submit-btn">
                    Simpan
                </button>

            </form>

        </div>

    </div>

    <!-- EDIT MODAL -->

    <div class="modal" id="editModal">

        <div class="modal-content">

            <span class="close-btn" onclick="closeEditModal()">
                &times;
            </span>

            <h2>Edit Data Pendidikan</h2>

            <form id="editForm" method="POST">

                @csrf
                @method('PUT')

                <input type="text" name="school_name" id="edit_school_name" placeholder="Nama Sekolah" required>

                <input type="text" name="degree" id="edit_degree" placeholder="Degree" required>

                <input type="number" name="start_year" id="edit_start_year" placeholder="Tahun Mulai" required>

                <input type="number" name="end_year" id="edit_end_year" placeholder="Tahun Selesai">

                <button type="submit" class="submit-btn">
                    Update
                </button>

            </form>

        </div>

    </div>

    <script>

        // SIDEBAR

        const toggle = document.querySelector('.menu-toggle');
        const sidebar = document.querySelector('.sidebar');

        toggle.onclick = () => {

            sidebar.classList.toggle('close');

            if (sidebar.classList.contains('close')) {

                toggle.innerHTML = '☰';

            } else {

                toggle.innerHTML = '|||';
            }
        }

        // ADD MODAL

        function openAddModal() {
            document.getElementById('addModal').style.display = 'flex';
        }

        function closeAddModal() {
            document.getElementById('addModal').style.display = 'none';
        }

        // EDIT MODAL

        function openEditModal(id, school, degree, start, end) {

            document.getElementById('editModal').style.display = 'flex';

            document.getElementById('edit_school_name').value = school;
            document.getElementById('edit_degree').value = degree;
            document.getElementById('edit_start_year').value = start;
            document.getElementById('edit_end_year').value = end;

            document.getElementById('editForm').action =
                '/education/' + id;
        }

        function closeEditModal() {

            document.getElementById('editModal').style.display = 'none';
        }

        // CLOSE WHEN CLICK OUTSIDE

        window.onclick = function (e) {

            const addModal = document.getElementById('addModal');
            const editModal = document.getElementById('editModal');

            if (e.target == addModal) {
                addModal.style.display = 'none';
            }

            if (e.target == editModal) {
                editModal.style.display = 'none';
            }
        }

    </script>

</body>

</html>