<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM students");
$students = $stmt->fetchAll();
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <style>
        :root {
            --bg: #0f172a;
            --card: #111827;
            --text: #e5e7eb;
            --muted: #9ca3af;
            --primary: #3b82f6;
            --danger: #ef4444;
            --success: #22c55e;
            --border: #1f2937;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: radial-gradient(circle at top, #1e293b, var(--bg));
            color: var(--text);
            min-height: 100vh;
            padding: 24px;
            animation: fadeIn 0.5s ease;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(17, 24, 39, 0.95);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }
        h1 {
            margin: 0;
            font-size: 24px;
        }
        .btn {
            display: inline-block;
            padding: 10px 14px;
            border-radius: 10px;
            text-decoration: none;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: transform 0.15s ease, opacity 0.15s ease;
            font-size: 14px;
        }
        .btn:hover { transform: translateY(-1px); opacity: 0.95; }
        .btn-add { background: var(--success); }
        .btn-edit { background: var(--primary); }
        .btn-delete { background: var(--danger); }
        .table-wrap {
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid var(--border);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--card);
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            font-size: 14px;
            white-space: nowrap;
        }
        th { color: #cbd5e1; background: #0b1220; }
        tr {
            opacity: 0;
            transform: translateY(8px);
            animation: rowIn 0.4s ease forwards;
        }
        tr:nth-child(2) { animation-delay: 0.03s; }
        tr:nth-child(3) { animation-delay: 0.06s; }
        tr:nth-child(4) { animation-delay: 0.09s; }
        tr:nth-child(5) { animation-delay: 0.12s; }
        tr:nth-child(6) { animation-delay: 0.15s; }
        .actions {
            display: flex;
            gap: 8px;
        }
        .empty {
            color: var(--muted);
            text-align: center;
            padding: 24px;
        }
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .modal {
            width: 100%;
            max-width: 420px;
            background: #111827;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 18px;
            animation: popIn 0.2s ease;
        }
        .modal h3 { margin: 0 0 10px; }
        .modal p { margin: 0 0 16px; color: #cbd5e1; }
        .modal-actions { display: flex; justify-content: flex-end; gap: 8px; }
        .btn-cancel { background: #374151; }
        @media (max-width: 900px) {
            body { padding: 14px; }
            .container { padding: 14px; }
            .top-bar {
                flex-direction: column;
                align-items: stretch;
            }
            .top-bar .btn {
                text-align: center;
                width: 100%;
            }
        }
        @media (max-width: 700px) {
            .table-wrap {
                overflow: visible;
                border: none;
            }
            table, tbody, tr, td {
                display: block;
                width: 100%;
            }
            tr:first-child {
                display: none;
            }
            tr {
                margin-bottom: 12px;
                border: 1px solid var(--border);
                border-radius: 12px;
                background: var(--card);
                padding: 8px 10px;
            }
            td {
                display: flex;
                justify-content: space-between;
                gap: 12px;
                align-items: center;
                border-bottom: 1px solid var(--border);
                white-space: normal;
                padding: 10px 4px;
            }
            td:last-child {
                border-bottom: none;
            }
            td::before {
                content: attr(data-label);
                color: #94a3b8;
                font-weight: 600;
                min-width: 120px;
            }
            .actions {
                width: 100%;
                justify-content: flex-end;
                flex-wrap: wrap;
            }
            .actions .btn {
                padding: 8px 10px;
            }
            .empty {
                text-align: left;
            }
            .empty::before {
                content: "";
                display: none;
            }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes rowIn {
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes popIn {
            from { transform: scale(0.95); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <h1>Student Management</h1>
            <a class="btn btn-add" href="create.php">+ Add Student</a>
        </div>

        <div class="table-wrap">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Student Number</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Year Level</th>
                    <th>Section</th>
                    <th>Actions</th>
                </tr>
                <?php if (empty($students)): ?>
                    <tr><td class="empty" colspan="9">No students found.</td></tr>
                <?php else: ?>
                    <?php foreach ($students as $s): ?>
                    <tr>
                        <td data-label="ID"><?= $s['id'] ?></td>
                        <td data-label="Student Number"><?= htmlspecialchars($s['student_number']) ?></td>
                        <td data-label="First Name"><?= htmlspecialchars($s['fname']) ?></td>
                        <td data-label="Last Name"><?= htmlspecialchars($s['lname']) ?></td>
                        <td data-label="Email"><?= htmlspecialchars($s['email']) ?></td>
                        <td data-label="Course"><?= htmlspecialchars($s['course']) ?></td>
                        <td data-label="Year Level"><?= htmlspecialchars($s['year_level']) ?></td>
                        <td data-label="Section"><?= htmlspecialchars($s['section']) ?></td>
                        <td data-label="Actions">
                            <div class="actions">
                                <a class="btn btn-edit" href="edit.php?id=<?= $s['id'] ?>">Edit</a>
                                <button
                                    class="btn btn-delete js-delete-btn"
                                    data-id="<?= $s['id'] ?>"
                                    data-name="<?= htmlspecialchars($s['fname'] . ' ' . $s['lname']) ?>"
                                    type="button"
                                >
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <div class="modal-backdrop" id="deleteModal">
        <div class="modal">
            <h3>Confirm Delete</h3>
            <p id="deleteMessage">Are you sure you want to delete this student?</p>
            <div class="modal-actions">
                <button class="btn btn-cancel" id="cancelDelete" type="button">Cancel</button>
                <a class="btn btn-delete" id="confirmDelete" href="#">Yes, Delete</a>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('deleteModal');
        const confirmDelete = document.getElementById('confirmDelete');
        const deleteMessage = document.getElementById('deleteMessage');
        const cancelDelete = document.getElementById('cancelDelete');
        const deleteButtons = document.querySelectorAll('.js-delete-btn');

        deleteButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const studentId = button.getAttribute('data-id');
                const studentName = button.getAttribute('data-name');
                deleteMessage.textContent = `Delete ${studentName}? This action cannot be undone.`;
                confirmDelete.setAttribute('href', `delete.php?id=${studentId}`);
                modal.style.display = 'flex';
            });
        });

        cancelDelete.addEventListener('click', () => {
            modal.style.display = 'none';
        });

        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });
    </script>
</body>
</html>