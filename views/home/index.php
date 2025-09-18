<?php include 'views/layouts/header.php'; ?>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Hi, I'm Kshitiz Paudel</h1>
                <p>Turning ideas into clean code and smart solutions.</p>
                <p>Web Developer & Technical Support Specialist</p>
                <div class="cta-buttons">
                    <a href="<?php echo SITE_URL; ?>?page=portfolio" class="btn btn-primary">View My Work</a>
                    <a href="<?php echo SITE_URL; ?>?page=contact" class="btn btn-outline">Get In Touch</a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="section">
        <div class="container">
            <div class="grid grid-2" style="align-items: center;">
                <div>
                    <h2>About Me</h2>
                    <p>I'm a passionate web developer and technical support specialist with expertise in creating modern, responsive websites and applications. With a strong foundation in both front-end and back-end technologies, I help businesses and individuals bring their digital ideas to life.</p>
                    
                    <div class="grid" style="grid-template-columns: repeat(2, 1fr); gap: 1rem; margin: 2rem 0;">
                        <div>
                            <h4>🚀 Experience</h4>
                            <p>5+ years in web development and technical support</p>
                        </div>
                        <div>
                            <h4>💼 Projects</h4>
                            <p>50+ successful projects delivered</p>
                        </div>
                        <div>
                            <h4>⭐ Client Satisfaction</h4>
                            <p>98% client satisfaction rate</p>
                        </div>
                        <div>
                            <h4>🛠️ Technologies</h4>
                            <p>Modern web technologies and frameworks</p>
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    <img src="<?php echo SITE_URL; ?>/assets/images/profile.jpg" alt="Kshitiz Paudel" 
                         style="width: 300px; height: 300px; border-radius: 50%; object-fit: cover; border: 5px solid var(--primary-color);"
                         onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjMwMCIgdmlld0JveD0iMCAwIDMwMCAzMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIzMDAiIGhlaWdodD0iMzAwIiBmaWxsPSIjM0I4MkY2Ii8+Cjx0ZXh0IHg9IjE1MCIgeT0iMTYwIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSJ3aGl0ZSIgZm9udC1zaXplPSI0OCIgZm9udC1mYW1pbHk9IkludGVyLCBzYW5zLXNlcmlmIj5LUDwvdGV4dD4KPHR3eHQgeD0iMTUwIiB5PSIyMDAiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGZpbGw9IndoaXRlIiBmb250LXNpemU9IjE4IiBmb250LWZhbWlseT0iSW50ZXIsIHNhbnMtc2VyaWYiPldlYiBEZXZlbG9wZXI8L3RleHQ+Cjwvc3ZnPgo='">
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section class="section" style="background: var(--bg-secondary);">
        <div class="container">
            <div class="text-center mb-4">
                <h2>Skills & Technologies</h2>
                <p>Technologies and tools I work with</p>
            </div>
            
            <div class="grid grid-3">
                <div class="card text-center">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🌐</div>
                    <h3>Frontend</h3>
                    <p>HTML5, CSS3, JavaScript, Bootstrap, React, Vue.js</p>
                </div>
                <div class="card text-center">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">⚙️</div>
                    <h3>Backend</h3>
                    <p>PHP, Node.js, Python, MySQL, PostgreSQL, MongoDB</p>
                </div>
                <div class="card text-center">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🛠️</div>
                    <h3>Tools & Others</h3>
                    <p>Git, Docker, AWS, cPanel, Linux, Photoshop</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Projects -->
    <section class="section">
        <div class="container">
            <div class="text-center mb-4">
                <h2>Featured Projects</h2>
                <p>Some of my recent work</p>
            </div>
            
            <div class="grid grid-2">
                <?php if (!empty($featuredProjects)): ?>
                    <?php foreach (array_slice($featuredProjects, 0, 4) as $project): ?>
                        <div class="card">
                            <?php if ($project['image']): ?>
                                <img src="<?php echo SITE_URL . '/assets/uploads/portfolio/' . $project['image']; ?>" 
                                     alt="<?php echo htmlspecialchars($project['title']); ?>" class="card-image"
                                     onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjIwMCIgdmlld0JveD0iMCAwIDQwMCAyMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSI0MDAiIGhlaWdodD0iMjAwIiBmaWxsPSIjRjNGNEY2Ii8+Cjx0ZXh0IHg9IjIwMCIgeT0iMTEwIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSIjNkI3MjgwIiBmb250LXNpemU9IjE2IiBmb250LWZhbWlseT0iSW50ZXIsIHNhbnMtc2VyaWYiPlByb2plY3QgSW1hZ2U8L3RleHQ+Cjwvc3ZnPgo='">
                            <?php endif; ?>
                            <h3 class="card-title"><?php echo htmlspecialchars($project['title']); ?></h3>
                            <p class="card-meta"><?php echo htmlspecialchars($project['category']); ?></p>
                            <p class="card-excerpt"><?php echo htmlspecialchars($project['description']); ?></p>
                            <?php if ($project['technologies']): ?>
                                <div class="mb-3">
                                    <small><strong>Tech:</strong> <?php echo htmlspecialchars($project['technologies']); ?></small>
                                </div>
                            <?php endif; ?>
                            <div style="display: flex; gap: 1rem;">
                                <?php if ($project['project_url']): ?>
                                    <a href="<?php echo htmlspecialchars($project['project_url']); ?>" target="_blank" class="btn btn-primary" style="flex: 1;">View Project</a>
                                <?php endif; ?>
                                <?php if ($project['github_url']): ?>
                                    <a href="<?php echo htmlspecialchars($project['github_url']); ?>" target="_blank" class="btn btn-secondary">GitHub</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="card text-center" style="grid-column: 1 / -1;">
                        <h3>No Projects Yet</h3>
                        <p>Projects will be displayed here once added.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="text-center mt-4">
                <a href="<?php echo SITE_URL; ?>?page=portfolio" class="btn btn-primary">View All Projects</a>
            </div>
        </div>
    </section>

    <!-- Latest Blog Posts -->
    <section class="section" style="background: var(--bg-secondary);">
        <div class="container">
            <div class="text-center mb-4">
                <h2>Latest Blog Posts</h2>
                <p>Thoughts, tutorials, and insights</p>
            </div>
            
            <div class="grid grid-3">
                <?php if (!empty($latestPosts)): ?>
                    <?php foreach ($latestPosts as $post): ?>
                        <div class="card">
                            <?php if ($post['featured_image']): ?>
                                <img src="<?php echo SITE_URL . '/assets/uploads/blog/' . $post['featured_image']; ?>" 
                                     alt="<?php echo htmlspecialchars($post['title']); ?>" class="card-image"
                                     onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjIwMCIgdmlld0JveD0iMCAwIDQwMCAyMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSI0MDAiIGhlaWdodD0iMjAwIiBmaWxsPSIjRjNGNEY2Ii8+Cjx0ZXh0IHg9IjIwMCIgeT0iMTEwIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSIjNkI3MjgwIiBmb250LXNpemU9IjE2IiBmb250LWZhbWlseT0iSW50ZXIsIHNhbnMtc2VyaWYiPkJsb2cgUG9zdDwvdGV4dD4KPHN2Zz4K'">
                            <?php endif; ?>
                            <div class="card-meta">
                                <?php echo htmlspecialchars($post['category']); ?> • 
                                <?php echo date('M j, Y', strtotime($post['created_at'])); ?>
                            </div>
                            <h3 class="card-title"><?php echo htmlspecialchars($post['title']); ?></h3>
                            <p class="card-excerpt"><?php echo htmlspecialchars($post['excerpt'] ?? substr(strip_tags($post['content']), 0, 150) . '...'); ?></p>
                            <a href="<?php echo SITE_URL; ?>?page=blog&slug=<?php echo $post['slug']; ?>" class="btn btn-primary">Read More</a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="card text-center" style="grid-column: 1 / -1;">
                        <h3>No Blog Posts Yet</h3>
                        <p>Blog posts will be displayed here once published.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="text-center mt-4">
                <a href="<?php echo SITE_URL; ?>?page=blog" class="btn btn-primary">View All Posts</a>
            </div>
        </div>
    </section>
</main>

<?php include 'views/layouts/footer.php'; ?>