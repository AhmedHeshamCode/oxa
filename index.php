<?php
$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Get all .txt files
$files = glob($uploadDir . '*.txt');

// Sort by modification time (newest first)
usort($files, function($a, $b) {
    return filemtime($b) - filemtime($a);
});

function formatSize($bytes) {
    if ($bytes >= 1048576) return number_format($bytes / 1048576, 2) . ' MB';
    if ($bytes >= 1024) return number_format($bytes / 1024, 2) . ' KB';
    return $bytes . ' B';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OXACODE | DATABASE</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="brand">OXACODE</div>
            <nav>
                <a href="index.php" class="active">DATABASE</a>
                <a href="admin.php">ACCESS TERMINAL</a>
            </nav>
        </header>

        <section class="hero">
            <h1>PRIVATE DATABASE</h1>
            <p>SECURE TEXT ARCHIVE // ACCESS GRANTED</p>
        </section>

        <section class="file-grid">
            <?php if (empty($files)): ?>
                <div style="grid-column: 1/-1; text-align: center; color: #555; font-family: var(--font-mono);">
                    <i class="fas fa-folder-open" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                    <p>NO FILES DETECTED IN SECTOR</p>
                </div>
            <?php else: ?>
                <?php foreach ($files as $file): 
                    $filename = basename($file);
                    $size = formatSize(filesize($file));
                    $date = date("Y-m-d H:i", filemtime($file));
                ?>
                <div class="file-card">
                    <div>
                        <div class="file-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="file-name"><?php echo htmlspecialchars($filename); ?></div>
                        <div class="file-meta">
                            <span><?php echo $size; ?></span>
                            <span><?php echo $date; ?></span>
                        </div>
                    </div>
                    <a href="<?php echo $file; ?>" download class="btn">
                        <i class="fas fa-download"></i> DOWNLOAD
                    </a>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </div>
    
    <script>
        // Subtle Mouse parallax effect
        document.addEventListener('mousemove', (e) => {
            const x = (window.innerWidth - e.pageX) / 100;
            const y = (window.innerHeight - e.pageY) / 100;
            document.body.style.backgroundPosition = `${x}px ${y}px`;
        });
    </script>
</body>
</html>
