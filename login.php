<?php include 'inc/headers.php'; ?>
<?php include 'inc/nav.php'; ?>


<div class="container my-5" style="max-width: 500px;">
    <h2 class="mb-4 text-center">Login</h2>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?php 
            echo $_SESSION['success'];
            unset($_SESSION['success']);
            ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['errors'])): ?>
        <div class="alert alert-danger">
            <?php 
            foreach ($_SESSION['errors'] as $error) {
                echo "<p class='mb-0'>$error</p>";
            }
            unset($_SESSION['errors']);
            ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="handlers/handlelogin.php">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
</div>

