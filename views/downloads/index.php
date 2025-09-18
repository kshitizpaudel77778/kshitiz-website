<?php include 'views/layouts/header.php'; ?>

<main style="padding-top: 100px;">
    <section class="section">
        <div class="container">
            <div class="text-center mb-4">
                <h1>Downloads</h1>
                <p>Free software, tools, and resources for developers</p>
            </div>
            
            <!-- Downloads Grid -->
            <div class="grid grid-2">
                <?php if (!empty($downloads)): ?>
                    <?php foreach ($downloads as $download): ?>
                        <div class="card">
                            <div style="display: flex; align-items: center; margin-bottom: 1rem;">
                                <div style="font-size: 2rem; margin-right: 1rem;">
                                    <?php 
                                    $ext = pathinfo($download['file_name'], PATHINFO_EXTENSION);
                                    echo match(strtolower($ext)) {
                                        'zip', 'rar', '7z' => '📦',
                                        'pdf' => '📄',
                                        'apk' => '📱',
                                        'exe', 'msi' => '💻',
                                        'jpg', 'jpeg', 'png', 'gif' => '🖼️',
                                        default => '📁'
                                    };
                                    ?>
                                </div>
                                <div>
                                    <h3 class="card-title" style="margin-bottom: 0.25rem;">
                                        <?php echo htmlspecialchars($download['title']); ?>
                                    </h3>
                                    <div class="card-meta">
                                        <?php echo htmlspecialchars($download['category']); ?> • 
                                        <?php echo $downloadModel->formatFileSize($download['file_size']); ?> •
                                        <?php echo $download['download_count']; ?> downloads
                                    </div>
                                </div>
                            </div>
                            
                            <p class="card-excerpt"><?php echo htmlspecialchars($download['description']); ?></p>
                            
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: auto;">
                                <div style="color: var(--text-secondary); font-size: 0.875rem;">
                                    Added: <?php echo date('M j, Y', strtotime($download['created_at'])); ?>
                                </div>
                                <a href="<?php echo SITE_URL; ?>?page=downloads&download=<?php echo $download['id']; ?>" 
                                   class="btn btn-primary">
                                    ⬇️ Download
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="card text-center" style="grid-column: 1 / -1;">
                        <h3>No Downloads Available</h3>
                        <p>Downloads will be available here once uploaded.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'views/layouts/footer.php'; ?>