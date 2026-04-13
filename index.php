<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$pdo = getPDO();
$flash = getFlash();

$errors = [];
$editStudent = null;

if (isset($_GET['edit']) && ctype_digit($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM students WHERE id = :id');
    $stmt->execute([':id' => (int) $_GET['edit']]);
    $editStudent = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : null;
        $studentNo = trim($_POST['student_no'] ?? '');
        $fullName = trim($_POST['full_name'] ?? '');
        $course = trim($_POST['course'] ?? '');
        $yearLevel = trim($_POST['year_level'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($studentNo === '') {
            $errors[] = 'Student number is required.';
        }
        if ($fullName === '') {
            $errors[] = 'Full name is required.';
        }
        if ($course === '') {
            $errors[] = 'Course is required.';
        }
        if ($yearLevel === '') {
            $errors[] = 'Year level is required.';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid email address is required.';
        }

        if (empty($errors)) {
            try {
                if ($id) {
                    $stmt = $pdo->prepare('
                        UPDATE students 
                        SET student_no = :student_no, full_name = :full_name, course = :course, year_level = :year_level, email = :email 
                        WHERE id = :id
                    ');
                    $stmt->execute([
                        ':student_no' => $studentNo,
                        ':full_name' => $fullName,
                        ':course' => $course,
                        ':year_level' => $yearLevel,
                        ':email' => $email,
                        ':id' => $id,
                    ]);
                    redirectWithMessage('index.php', 'success', 'Student record updated successfully.');
                } else {
                    $stmt = $pdo->prepare('
                        INSERT INTO students (student_no, full_name, course, year_level, email) 
                        VALUES (:student_no, :full_name, :course, :year_level, :email)
                    ');
                    $stmt->execute([
                        ':student_no' => $studentNo,
                        ':full_name' => $fullName,
                        ':course' => $course,
                        ':year_level' => $yearLevel,
                        ':email' => $email,
                    ]);
                    redirectWithMessage('index.php', 'success', 'New student record added successfully.');
                }
            } catch (PDOException $e) {
                if ((int) $e->getCode() === 23000) {
                    $errors[] = 'Student number or email already exists.';
                } else {
                    $errors[] = 'Database error: ' . $e->getMessage();
                }
            }
        }

        $editStudent = [
            'id' => $id,
            'student_no' => $studentNo,
            'full_name' => $fullName,
            'course' => $course,
            'year_level' => $yearLevel,
            'email' => $email,
        ];
    }
}

if (isset($_GET['delete']) && ctype_digit($_GET['delete'])) {
    $deleteId = (int) $_GET['delete'];

    try {
        $pdo->beginTransaction();

        // Delete selected student
        $stmt = $pdo->prepare('DELETE FROM students WHERE id = :id');
        $stmt->execute([':id' => $deleteId]);

        // Renumber remaining IDs
        $stmt = $pdo->prepare('UPDATE students SET id = id - 1 WHERE id > :id');
        $stmt->execute([':id' => $deleteId]);

        // Reset AUTO_INCREMENT
        $stmt = $pdo->query('SELECT COUNT(*) AS total FROM students');
        $total = (int) $stmt->fetch()['total'];
        $nextId = $total + 1;

        $pdo->exec("ALTER TABLE students AUTO_INCREMENT = $nextId");

        $pdo->commit();
        redirectWithMessage('index.php', 'success', 'Student record deleted successfully.');
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        redirectWithMessage('index.php', 'error', 'Failed to delete student record.');
    }
}

$stmt = $pdo->query('SELECT * FROM students ORDER BY id ASC');
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(APP_NAME); ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <div class="topbar">
            <div>
                <h1><?php echo e(APP_NAME); ?></h1>
                <p class="subtitle">PHP + MySQL CRUD with secure login and PDO prepared statements</p>
            </div>
            <a class="logout-btn" href="logout.php">Logout</a>
        </div>

        <?php if ($flash): ?>
            <div class="alert <?php echo e($flash['type']); ?>"><?php echo e($flash['message']); ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="grid-layout">
            <div class="card">
                <h2><?php echo $editStudent ? 'Update Student' : 'Add New Student'; ?></h2>
                <form method="POST" action="index.php">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="<?php echo e((string)($editStudent['id'] ?? '')); ?>">

                    <label for="student_no">Student Number</label>
                    <input type="text" id="student_no" name="student_no" required value="<?php echo e((string)($editStudent['student_no'] ?? '')); ?>">

                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" required value="<?php echo e((string)($editStudent['full_name'] ?? '')); ?>">

                    <label for="course">Course</label>
                    <input type="text" id="course" name="course" required value="<?php echo e((string)($editStudent['course'] ?? '')); ?>">

                    <label for="year_level">Year Level</label>
                    <select id="year_level" name="year_level" required>
                        <option value="">Select Year Level</option>
                        <?php foreach (['1st Year', '2nd Year', '3rd Year', '4th Year'] as $year): ?>
                            <option value="<?php echo e($year); ?>" <?php echo (($editStudent['year_level'] ?? '') === $year) ? 'selected' : ''; ?>>
                                <?php echo e($year); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required value="<?php echo e((string)($editStudent['email'] ?? '')); ?>">

                    <div class="form-actions">
                        <button type="submit"><?php echo $editStudent ? 'Update Record' : 'Add Record'; ?></button>
                        <?php if ($editStudent): ?>
                            <a class="secondary-btn" href="index.php">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="card">
                <h2>Student Records</h2>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Student No.</th>
                                <th>Full Name</th>
                                <th>Course</th>
                                <th>Year Level</th>
                                <th>Email</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($students)): ?>
                                <tr>
                                    <td colspan="7" class="empty">No student records yet.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($students as $student): ?>
                                    <tr>
                                        <td><?php echo e((string) $student['id']); ?></td>
                                        <td><?php echo e($student['student_no']); ?></td>
                                        <td><?php echo e($student['full_name']); ?></td>
                                        <td><?php echo e($student['course']); ?></td>
                                        <td><?php echo e($student['year_level']); ?></td>
                                        <td><?php echo e($student['email']); ?></td>
                                        <td class="actions">
                                            <a class="edit-btn" href="index.php?edit=<?php echo e((string) $student['id']); ?>">Update</a>
                                            <a class="delete-btn" href="index.php?delete=<?php echo e((string) $student['id']); ?>" onclick="return confirm('Delete this student record?');">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>