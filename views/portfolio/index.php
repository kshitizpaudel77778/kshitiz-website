<?php include 'views/layouts/header.php'; ?>

<main style="padding-top: 100px;">
    <section class="section">
        <div class="container">
            <div class="text-center mb-4">
                <h1>Portfolio</h1>
                <p>Showcase of my web development and technical projects</p>
            </div>
            
            <!-- Categories Filter -->
            <?php if (!empty($categories)): ?>
                <div class="text-center mb-4">
                    <div style="display: inline-flex; gap: 1rem; flex-wrap: wrap;">
                        <a href="<?php echo SITE_URL; ?>?page=portfolio" class="btn btn-secondary">All Categories</a>
                        <?php foreach ($categories as $category): ?>
                            <a href="<?php echo SITE_URL; ?>?page=portfolio&category=<?php echo urlencode($category); ?>" 
                               class="btn btn-secondary"><?php echo htmlspecialchars($category); ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Projects Grid -->
            <div class="grid grid-2">
                <?php if (!empty($projects)): ?>
                    <?php foreach ($projects as $project): ?>
                        <div class="card">
                            <?php if ($project['image']): ?>
                                <img src="<?php echo SITE_URL . '/assets/uploads/portfolio/' . $project['image']; ?>" 
                                     alt="<?php echo htmlspecialchars($project['title']); ?>" class="card-image">
                            <?php endif; ?>
                            <div class="card-meta"><?php echo htmlspecialchars($project['category']); ?></div>
                            <h3 class="card-title"><?php echo htmlspecialchars($project['title']); ?></h3>
                            <p class="card-excerpt"><?php echo htmlspecialchars($project['description']); ?></p>
                            
                            <?php if ($project['technologies']): ?>
                                <div class="mb-3">
                                    <strong>Technologies:</strong>
                                    <div style="margin-top: 0.5rem;">
                                        <?php 
                                        $techs = explode(',', $project['technologies']);
                                        foreach ($techs as $tech): 
                                        ?>
                                            <span style="display: inline-block; background: var(--accent-color); color: white; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem; margin-right: 0.5rem; margin-bottom: 0.5rem;">
                                                <?php echo htmlspecialchars(trim($tech)); ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <div style="display: flex; gap: 1rem; margin-top: auto;">
                                <?php if ($project['project_url']): ?>
                                    <a href="<?php echo htmlspecialchars($project['project_url']); ?>" target="_blank" class="btn btn-primary" style="flex: 1;">
                                        🌐 Live Demo
                                    </a>
                                <?php endif; ?>
                                <?php if ($project['github_url']): ?>
                                    <a href="<?php echo htmlspecialchars($project['github_url']); ?>" target="_blank" class="btn btn-secondary">
                                        💻 GitHub
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="card text-center" style="grid-column: 1 / -1;">
                        <h3>No Projects Found</h3>
                        <p>Projects will be displayed here once added.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'views/layouts/footer.php'; ?>
```# Kshitiz Portfolio Website - Complete Project

## 📁 Project Structure