<?php
require 'db.php';
$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: index.php");
    exit;
}

// Fetch current data
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    header("Location: index.php");
    exit;
}

$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_number = strtoupper(trim($_POST['student_number']));
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course'] ?? '');
    $year_level = trim($_POST['year_level'] ?? '');
    $section = trim($_POST['section'] ?? '');

    $sql = "UPDATE students
            SET student_number = ?, fname = ?, lname = ?, email = ?, course = ?, year_level = ?, section = ?
            WHERE id = ?";
    try {
        $pdo->prepare($sql)->execute([$student_number, $fname, $lname, $email, $course, $year_level, $section, $id]);
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        $errorMessage = "Unable to update student. Student number or email may already exist.";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <style>
        :root {
            --bg: #0f172a;
            --card: #111827;
            --text: #e5e7eb;
            --primary: #3b82f6;
            --warning: #f59e0b;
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
        .btn-update { background: var(--warning); }
        .btn-back { background: var(--primary); }
        .alert {
            padding: 10px 12px;
            border-radius: 10px;
            margin-bottom: 12px;
            background: rgba(220, 38, 38, 0.2);
            border: 1px solid rgba(220, 38, 38, 0.5);
        }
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
        <h1>Edit Student</h1>

        <?php if ($errorMessage): ?>
            <div class="alert"><?= htmlspecialchars($errorMessage) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="row">
                <input type="text" name="student_number" value="<?= htmlspecialchars($student['student_number']) ?>" required>
                <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>
                <input type="text" name="fname" value="<?= htmlspecialchars($student['fname']) ?>" required>
                <input type="text" name="lname" value="<?= htmlspecialchars($student['lname']) ?>" required>
                <input type="text" name="course" value="<?= htmlspecialchars($student['course']) ?>">
                <input type="text" name="year_level" value="<?= htmlspecialchars($student['year_level']) ?>">
                <input type="text" name="section" value="<?= htmlspecialchars($student['section']) ?>">
            </div>
            <div class="actions">
                <button class="btn btn-update" type="submit">Update Student</button>
                <a class="btn btn-back" href="index.php">Back to List</a>
            </div>
        </form>
    </div>
</body>
</html>