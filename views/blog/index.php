<?php include 'views/layouts/header.php'; ?>

<main style="padding-top: 100px;">
    <section class="section">
        <div class="container">
            <div class="text-center mb-4">
                <h1>Blog</h1>
                <p>Articles, tutorials, and insights on web development and technology</p>
            </div>
            
            <!-- Categories Filter -->
            <?php if (!empty($categories)): ?>
                <div class="text-center mb-4">
                    <div style="display: inline-flex; gap: 1rem; flex-wrap: wrap;">
                        <a href="<?php echo SITE_URL; ?>?page=blog" class="btn btn-secondary">All</a>
                        <?php foreach ($categories as $category): ?>
                            <a href="<?php echo SITE_URL; ?>?page=blog&category=<?php echo urlencode($category); ?>" 
                               class="btn btn-secondary"><?php echo htmlspecialchars($category); ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Blog Posts Grid -->
            <div class="grid grid-2">
                <?php if (!empty($posts)): ?>
                    <?php foreach ($posts as $post): ?>
                        <article class="card">
                            <?php if ($post['featured_image']): ?>
                                <img src="<?php echo SITE_URL . '/assets/uploads/blog/' . $post['featured_image']; ?>" 
                                     alt="<?php echo htmlspecialchars($post['title']); ?>" class="card-image">
                            <?php endif; ?>
                            <div class="card-meta">
                                <?php echo htmlspecialchars($post['category']); ?> • 
                                <?php echo date('M j, Y', strtotime($post['created_at'])); ?> •
                                <?php echo $post['views']; ?> views
                            </div>
                            <h2 class="card-title">
                                <a href="<?php echo SITE_URL; ?>?page=blog&slug=<?php echo $post['slug']; ?>">
                                    <?php echo htmlspecialchars($post['title']); ?>
                                </a>
                            </h2>
                            <p class="card-excerpt"><?php echo htmlspecialchars($post['excerpt'] ?? substr(strip_tags($post['content']), 0, 200) . '...'); ?></p>
                            <?php if ($post['tags']): ?>
                                <div class="mb-3">
                                    <?php 
                                    $tags = explode(',', $post['tags']);
                                    foreach ($tags as $tag): 
                                    ?>
                                        <span style="display: inline-block; background: var(--primary-color); color: white; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem; margin-right: 0.5rem; margin-bottom: 0.5rem;">
                                            <?php echo htmlspecialchars(trim($tag)); ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <a href="<?php echo SITE_URL; ?>?page=blog&slug=<?php echo $post['slug']; ?>" class="btn btn-primary">Read More</a>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="card text-center" style="grid-column: 1 / -1;">
                        <h3>No Blog Posts Found</h3>
                        <p>Check back later for new content!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'views/layouts/footer.php'; ?>