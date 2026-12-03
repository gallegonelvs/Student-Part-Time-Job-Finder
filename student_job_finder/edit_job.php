<?php
include 'config.php';

// Get the job by ID
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM jobs WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $job = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$job) {
        die("Job not found!");
    }
}

// Update the job when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE jobs SET title=?, description=?, location=?, pay_rate=?, schedule=?, contact_number=?, email=? WHERE id=?");
$stmt->execute([
    $_POST['title'],
    $_POST['description'],
    $_POST['location'],
    $_POST['pay_rate'],
    $_POST['schedule'],
    $_POST['contact_number'],
    $_POST['email'],
    $_POST['id']
]);

    
    header("Location: jobs.php?updated=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Job</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">🎓 Student Job Finder</a>
        </div>
    </nav>

    <div class="container">
        <h1 class="mb-4">Edit Job</h1>
        <a href="jobs.php" class="btn btn-secondary mb-4">← Back to Jobs</a>

        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $job['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label">Job Title *</label>
                        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($job['title']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description *</label>
                        <textarea name="description" rows="4" class="form-control" required><?= htmlspecialchars($job['description']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location *</label>
                        <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($job['location']) ?>" required>
                    </div>
                    <div class="row">
    <div class="mb-3 col-md-6">
        <label class="form-label">Pay Rate (₱) *</label>
        <input type="number" step="0.01" name="pay_rate" class="form-control" value="<?= $job['pay_rate'] ?>" required>
    </div>
    <div class="mb-3 col-md-6">
        <label class="form-label">Schedule *</label>
        <input type="text" name="schedule" class="form-control" value="<?= htmlspecialchars($job['schedule']) ?>" required>
    </div>
</div>

<div class="row">
    <div class="mb-3 col-md-6">
        <label class="form-label">📞 Contact Number *</label>
        <input type="text" name="contact_number" class="form-control" value="<?= htmlspecialchars($job['contact_number']) ?>" required>
    </div>
    <div class="mb-3 col-md-6">
        <label class="form-label">📧 Email Address *</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($job['email']) ?>" required>
    </div>
</div>

                    <button type="submit" class="btn btn-primary">Update Job</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
