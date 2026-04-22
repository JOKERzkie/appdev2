<?php
require 'db.php';
$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_number = strtoupper(trim($_POST['student_number']));
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course'] ?? '');
    $year_level = trim($_POST['year_level'] ?? '');
    $section = trim($_POST['section'] ?? '');

    $sql = "INSERT INTO students (student_number, fname, lname, email, course, year_level, section)
            VALUES (:student_number, :fname, :lname, :email, :course, :year_level, :section)";
    $stmt = $pdo->prepare($sql);
    
    try {
        if ($stmt->execute([
            'student_number' => $student_number,
            'fname' => $fname,
            'lname' => $lname,
            'email' => $email,
            'course' => $course,
            'year_level' => $year_level,
            'section' => $section,
        ])) {
            $successMessage = "Student added successfully!";
        }
    } catch (PDOException $e) {
        $errorMessage = "Unable to add student. Student number or email may already exist.";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <style>
        :root {
            --bg: #0f172a;
            --card: #111827;
            --text: #e5e7eb;
            --primary: #3b82f6;
            --success: #16a34a;
            --danger: #dc2626;
            --border: #1f2937;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: radial-gradient(circle at top, #1e293b, var(--bg));
            color: var(--text);
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 20px;
        }
        .card {
            width: 100%;
            max-width: 720px;
            background: rgba(17, 24, 39, 0.95);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
            animation: slideUp 0.4s ease;
        }
        h1 { margin-top: 0; margin-bottom: 14px; }
        .row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
        input {
            width: 100%;
            padding: 11px;
            border-radius: 10px;
            border: 1px solid #374151;
            background: #0b1220;
            color: #f3f4f6;
            outline: none;
            transition: border-color 0.2s ease, transform 0.15s ease;
        }
        input:focus {
            border-color: var(--primary);
            transform: translateY(-1px);
        }
        .actions {
            display: flex;
            gap: 10px;
            margin-top: 16px;
        }
        .btn {
            border: none;
            border-radius: 10px;
            padding: 11px 14px;
            color: #fff;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.15s ease, opacity 0.15s ease;
        }
        .btn:hover { transform: translateY(-1px); opacity: 0.95; }
        .btn-save { background: var(--success); }
        .btn-back { background: var(--primary); }
        .alert {
            padding: 10px 12px;
            border-radius: 10px;
            margin-bottom: 12px;
        }
        .ok { background: rgba(22, 163, 74, 0.2); border: 1px solid rgba(22, 163, 74, 0.5); }
        .err { background: rgba(220, 38, 38, 0.2); border: 1px solid rgba(220, 38, 38, 0.5); }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @media (max-width: 700px) {
            body { padding: 12px; }
            .card { padding: 16px; border-radius: 12px; }
            .row { grid-template-columns: 1fr; }
            .actions {
                flex-direction: column;
            }
            .actions .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Add New Student</h1>

        <?php if ($successMessage): ?>
            <div class="alert ok"><?= htmlspecialchars($successMessage) ?></div>
        <?php endif; ?>
        <?php if ($errorMessage): ?>
            <div class="alert err"><?= htmlspecialchars($errorMessage) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="row">
                <input type="text" name="student_number" placeholder="Student Number" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="fname" placeholder="First Name" required>
                <input type="text" name="lname" placeholder="Last Name" required>
                <input type="text" name="course" placeholder="Course">
                <input type="text" name="year_level" placeholder="Year Level">
                <input type="text" name="section" placeholder="Section">
            </div>
            <div class="actions">
                <button class="btn btn-save" type="submit">Save Student</button>
                <a class="btn btn-back" href="index.php">Back to List</a>
            </div>
        </form>
    </div>
</body>
</html>