?>

<div class="container">
    <h1 class="page-title">Video Gallery</h1>
    
    <div class="stats-bar">
        <h3>Browse Our Collection</h3>
        <p>Total Videos: <strong><?php echo $total_videos; ?></strong> | 
           Page <strong><?php echo $current_page; ?></strong> of <strong><?php echo $total_pages; ?></strong></p>
    </div>

    <?php if (!empty($videos)): ?>
        <div class="video-grid">
            <?php foreach ($videos as $video): ?>
                <div class="video-card">
                    <a href="<?php echo base_url('video_gallery/view/' . $video['id']); ?>">
                        <div class="video-thumbnail">
                            <img src="<?php echo $video['thumbnail_url']; ?>" alt="<?php echo htmlspecialchars($video['title']); ?>">
                            <div class="play-overlay">
                                <i class="fas fa-play"></i>
                            </div>
                            <?php if (!empty($video['duration'])): ?>
                                <div class="duration-badge"><?php echo $video['duration']; ?></div>
                            <?php endif; ?>
                        </div>
                    </a>
                    
                    <div class="video-info">
                        <h3 class="video-title">
                            <a href="<?php echo base_url('video_gallery/view/' . $video['id']); ?>" style="text-decoration: none; color: inherit;">
                                <?php echo htmlspecialchars($video['title']); ?>
                            </a>
                        </h3>
                        
                        <?php if (!empty($video['description'])): ?>
                            <p class="video-description"><?php echo htmlspecialchars($video['description']); ?></p>
                        <?php endif; ?>
                        
                        <div class="video-meta">
                            <span class="view-count">
                                <i class="fas fa-eye"></i>
                                <?php echo number_format($video['views']); ?> views
                            </span>
                            <span class="upload-date">
                                <?php echo date('M j, Y', strtotime($video['created_at'])); ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($pagination)): ?>
            <div class="pagination-wrapper">
                <?php echo $pagination; ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="no-videos">
            <i class="fas fa-video" style="font-size: 3rem; margin-bottom: 20px;"></i>
            <p>No videos found in the gallery.</p>
        </div>
    <?php endif; ?>
</div>

<?php