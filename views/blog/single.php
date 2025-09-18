<?php include 'views/layouts/header.php'; ?>

<main style="padding-top: 100px;">
    <article class="section">
        <div class="container" style="max-width: 800px;">
            <?php if ($post['featured_image']): ?>
                <img src="<?php echo SITE_URL . '/assets/uploads/blog/' . $post['featured_image']; ?>" 
                     alt="<?php echo htmlspecialchars($post['title']); ?>" 
                     style="width: 100%; height: 400px; object-fit: cover; border-radius: var(--border-radius); margin-bottom: 2rem;">
            <?php endif; ?>
            
            <div class="text-center mb-4">
                <div style="color: var(--text-secondary); margin-bottom: 1rem;">
                    <?php echo htmlspecialchars($post['category']); ?> • 
                    <?php echo date('F j, Y', strtotime($post['created_at'])); ?> •
                    <?php echo $post['views']; ?> views
                </div>
                <h1><?php echo htmlspecialchars($post['title']); ?></h1>
            </div>
            
            <div class="blog-content" style="line-height: 1.8; font-size: 1.1rem;">
                <?php echo nl2br(htmlspecialchars($post['content'])); ?>
            </div>
            
            <?php if ($post['tags']): ?>
                <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid var(--border-color);">
                    <h4>Tags:</h4>
                    <div>
                        <?php 
                        $tags = explode(',', $post['tags']);
                        foreach ($tags as $tag): 
                        ?>
                            <span style="display: inline-block; background: var(--primary-color); color: white; padding: 0.5rem 1rem; border-radius: var(--border-radius); margin-right: 0.5rem; margin-bottom: 0.5rem;">
                                <?php echo htmlspecialchars(trim($tag)); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid var(--border-color); text-center;">
                <a href="<?php echo SITE_URL; ?>?page=blog" class="btn btn-primary">← Back to Blog</a>
                <a href="<?php echo SITE_URL; ?>?page=contact" class="btn btn-secondary">Contact Me</a>
            </div>
        </div>
    </article>
    
    <!-- Related Posts -->
    <?php if (!empty($relatedPosts)): ?>
        <section class="section" style="background: var(--bg-secondary);">
            <div class="container">
                <h2 class="text-center mb-4">Related Posts</h2>
                <div class="grid grid-3">
                    <?php foreach (array_slice($relatedPosts, 0, 3) as $relatedPost): ?>
                        <?php if ($relatedPost['id'] != $post['id']): ?>
                            <div class="card">
                                <?php if ($relatedPost['featured_image']): ?>
                                    <img src="<?php echo SITE_URL . '/assets/uploads/blog/' . $relatedPost['featured_image']; ?>" 
                                         alt="<?php echo htmlspecialchars($relatedPost['title']); ?>" class="card-image">
                                <?php endif; ?>
                                <h3 class="card-title">
                                    <a href="<?php echo SITE_URL; ?>?page=blog&slug=<?php echo $relatedPost['slug']; ?>">
                                        <?php echo htmlspecialchars($relatedPost['title']); ?>
                                    </a>
                                </h3>
                                <p class="card-excerpt"><?php echo htmlspecialchars(substr(strip_tags($relatedPost['content']), 0, 100) . '...'); ?></p>
                                <a href="<?php echo SITE_URL; ?>?page=blog&slug=<?php echo $relatedPost['slug']; ?>" class="btn btn-primary">Read More</a>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php include 'views/layouts/footer.php'; ?>