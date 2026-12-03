<?php
session_start();
include 'config.php';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_password'])) {
    if ($_POST['admin_password'] === '123456') {
        $_SESSION['is_employer'] = true;
    } else {
        $error = "❌ Incorrect password!";
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    unset($_SESSION['is_employer']);
    session_destroy();
    header("Location: employer_dashboard.php");
    exit;
}

// If not logged in, show login form
if (!isset($_SESSION['is_employer'])):
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employer Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">🎓 Student Job Finder</a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h3 class="card-title text-center mb-4">🔒 Employer Area</h3>
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger text-center"><?= $error ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Enter Password to Access</label>
                                <input type="password" name="admin_password" class="form-control" placeholder="Type password here" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Enter Dashboard</button>
                            <p class="text-center small text-muted mt-3">Demo password: 123456</p>
                            <div class="text-center mt-3">
                                <a href="index.php" class="btn btn-sm btn-secondary">← Back to Homepage</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php
exit;
endif;

// === BELOW THIS = LOGGED IN DASHBOARD ===
// Handle job posting
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
    $stmt = $pdo->prepare("INSERT INTO jobs (title, description, location, pay_rate, schedule, contact_number, email) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['title'],
        $_POST['description'],
        $_POST['location'],
        $_POST['pay_rate'],
        $_POST['schedule'],
        $_POST['contact_number'],
        $_POST['email']
    ]);
    $success = "✅ Job posted successfully!";
}

// Handle delete
if (isset($_GET['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM jobs WHERE id = ?");
    $stmt->execute([$_GET['delete_id']]);
    header("Location: employer_dashboard.php");
    exit;
}

// Fetch all jobs
$stmt = $pdo->query("SELECT * FROM jobs ORDER BY created_at DESC");
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employer Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">🎓 Student Job Finder — Employer Dashboard</a>
            <div>
                <a href="index.php" class="btn btn-light btn-sm">🏠 Student Home</a>
                <a href="?logout=1" class="btn btn-outline-light btn-sm ms-2">🚪 Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <div class="card mb-5">
            <div class="card-body">
                <h5 class="card-title mb-3">➕ Post a New Job</h5>
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Job Title *</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Location *</label>
                            <input type="text" name="location" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description *</label>
                        <textarea name="description" rows="3" class="form-control" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Pay Rate (₱) *</label>
                            <input type="number" step="0.01" name="pay_rate" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Schedule *</label>
                            <input type="text" name="schedule" class="form-control" placeholder="e.g. Weekends" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">📞 Contact # *</label>
                            <input type="text" name="contact_number" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">📧 Email *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Post Job</button>
                </form>
            </div>
        </div>

        <h4 class="mb-3">📋 All Job Listings</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Title</th>
                        <th>Location</th>
                        <th>Pay</th>
                        <th>Contact</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($jobs) > 0): ?>
                        <?php foreach ($jobs as $job): ?>
                        <tr>
                            <td><?= htmlspecialchars($job['title']) ?></td>
                            <td><?= htmlspecialchars($job['location']) ?></td>
                            <td>₱<?= number_format($job['pay_rate'], 2) ?></td>
                            <td><?= htmlspecialchars($job['contact_number']) ?></td>
                            <td>
                                <a href="edit_job.php?id=<?= $job['id'] ?>" class="btn btn-sm btn-warning">✏️ Edit</a>
                                <a href="employer_dashboard.php?delete_id=<?= $job['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this job?')">🗑️ Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">No jobs posted yet. Be the first to post above!</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="text-center mt-5 py-3 bg-light">
        <p>Student Part-Time Job Finder © 2026</p>
    </footer>
</body>
</html>
