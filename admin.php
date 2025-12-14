<?php
session_start();

// SECURITY: Use Environment Variable for Password (Vercel compatible)
// Default fallback is 'oxacode123' if not set in Vercel.
$adminPassword = getenv('ADMIN_PASSWORD') ?: 'oxacode123';
$uploadDir = 'uploads/';
$message = '';
$msgType = '';

// Handle Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// Handle Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    // SECURITY: hash_equals prevents timing attacks
    if (hash_equals($adminPassword, $_POST['password'])) {
        $_SESSION['logged_in'] = true;
        // Regenerate session ID to prevent session fixation
        session_regenerate_id(true);
    } else {
        $message = "ACCESS DENIED - INVALID CREDENTIALS";
        $msgType = "error";
    }
}

// Check Auth
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;

// Handle Upload
if ($isLoggedIn && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];
    $fileName = basename($file['name']);

    // SECURITY: Sanitize filename to remove weird characters
    $fileName = preg_replace("/[^a-zA-Z0-9\._-]/", "", $fileName);

    $targetPath = $uploadDir . $fileName;
    $fileType = strtolower(pathinfo($targetPath, PATHINFO_EXTENSION));

    // VALIDATION: Check file size (Max 5MB)
    if ($file['size'] > 5000000) {
        $message = "ERROR: FILE TOO LARGE (MAX 5MB)";
        $msgType = "error";
    } elseif ($fileType != "txt") {
        $message = "ERROR: ONLY TEXT FILES (.txt) PERMITTED";
        $msgType = "error";
    } else {
        if (!is_dir($uploadDir))
            mkdir($uploadDir, 0777, true);

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            $message = "FILE UPLOAD SUCCESSFUL: " . $fileName;
            $msgType = "success";
        } else {
            $message = "UPLOAD FAILED - SERVER ERROR (Permissions?)";
            $msgType = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OXACODE | ADMIN ACCESS</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php if (!$isLoggedIn): ?>
            <!-- LOGIN SCREEN -->
            <div class="login-container">
                <div class="brand" style="text-align: center; margin-bottom: 2rem; font-size: 2.5rem;">ADMIN</div>

                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $msgType; ?>"><?php echo $message; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">ENTER PASSWORD</label>
                        <input type="password" name="password" class="form-input" placeholder="••••••••" required autofocus>
                    </div>
                    <button type="submit" class="btn btn-upload">AUTHENTICATE</button>
                    <a href="index.php"
                        style="display: block; text-align: center; margin-top: 1.5rem; color: #666; font-size: 0.8rem;">&larr;
                        RETURN TO PUBLIC TERMINAL</a>
                </form>
            </div>
        <?php else: ?>
            <!-- DASHBOARD SCREEN -->
            <header>
                <div class="brand">ADMIN</div>
                <nav>
                    <a href="index.php">VIEW SITE</a>
                    <a href="?logout=1" style="color: #ff5555;">LOGOUT</a>
                </nav>
            </header>

            <div class="hero">
                <h1>UPLOAD PROTOCOL</h1>
                <p>SECURE FILE TRANSMISSION ACTIVE</p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $msgType; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="upload-zone" id="drop-zone">
                    <i class="fas fa-cloud-upload-alt"
                        style="font-size: 4rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                    <h3>DRAG FILE or CLICK TO BROWSE</h3>
                    <p>Supported Format: .txt</p>
                    <input type="file" name="file" id="file-input" style="display: none;" accept=".txt"
                        onchange="this.form.submit()">
                </div>
            </form>

            <script>
                const dropZone = document.getElementById('drop-zone');
                const fileInput = document.getElementById('file-input');

                dropZone.addEventListener('click', () => fileInput.click());

                dropZone.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    dropZone.classList.add('dragover');
                });

                dropZone.addEventListener('dragleave', () => {
                    dropZone.classList.remove('dragover');
                });

                dropZone.addEventListener('drop', (e) => {
                    e.preventDefault();
                    dropZone.classList.remove('dragover');
                    fileInput.files = e.dataTransfer.files;
                    document.querySelector('form').submit();
                });
            </script>
        <?php endif; ?>
    </div>
</body>

</html>