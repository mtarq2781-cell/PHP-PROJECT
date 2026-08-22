<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

 include 'inc/headers.php'; 
 include 'inc/nav.php'; ?>


<div class="container my-5" style="max-width: 600px;">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title mb-0">User Profile</h3>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="fw-bold text-muted">Name:</label>
                <p class="fs-5 mb-0"><?php echo htmlspecialchars($user['name']); ?></p>
            </div>
            <hr>
            <div class="mb-3">
                <label class="fw-bold text-muted">Email:</label>
                <p class="fs-5 mb-0"><?php echo htmlspecialchars($user['email']); ?></p>
            </div>
            <div class="mt-4">
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </div>
</div>
