<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Jobs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">🎓 Student Job Finder</a>
        </div>
    </nav>

    <div class="container">
        <h1 class="mb-4">💼 Available Part-Time Jobs</h1>
        <a href="index.php" class="btn btn-secondary mb-4">← Back to Home</a>

        <div class="alert alert-info mb-4">
            💡 <strong>How to apply:</strong> Contact the employer directly or send an email — include the job title in your message!
        </div>

        <div class="row">
            <?php
            $stmt = $pdo->query("SELECT * FROM jobs ORDER BY created_at DESC");
            $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if (count($jobs) > 0):
                foreach ($jobs as $job):
            ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($job['title']) ?></h5>
                        <h6 class="text-muted mb-2">📍 <?= htmlspecialchars($job['location']) ?></h6>
                        <p class="card-text"><?= nl2br(htmlspecialchars($job['description'])) ?></p>
                        <p><strong>💰 ₱<?= number_format($job['pay_rate'], 2) ?></strong> / hour</p>
                        <p class="text-muted">🕒 <?= htmlspecialchars($job['schedule']) ?></p>
                        <hr>
                        <p class="mb-1"><strong>📞 Contact:</strong> 
                            <a href="tel:<?= htmlspecialchars($job['contact_number']) ?>"><?= htmlspecialchars($job['contact_number']) ?></a>
                        </p>
                        <p class="mb-0"><strong>📧 Email:</strong> 
                            <a href="mailto:<?= htmlspecialchars($job['email']) ?>"><?= htmlspecialchars($job['email']) ?></a>
                        </p>
                    </div>
                </div>
            </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center py-4">
                        <h5>No jobs available yet.</h5>
                        <p class="mb-0">Please check back soon!</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="text-center mt-5 py-3 bg-light">
        <p>Student Part-Time Job Finder © 2026</p>
    </footer>
</body>
</html>
