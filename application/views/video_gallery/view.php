?>

<div class="container">
    <?php if (!empty($video)): ?>
        <div style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.2); margin-bottom: 30px;">
            <div style="position: relative; padding-bottom: 56.25%; height: 0;">
                <video controls style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;" poster="<?php echo $video['thumbnail_url']; ?>">
                    <source src="<?php echo $video['video_url']; ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
            
            <div style="padding: 30px;">
                <h1 style="color: var(--maroon); font-size: 2rem; margin-bottom: 15px;">
                    <?php echo htmlspecialchars($video['title']); ?>
                </h1>
                
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; color: var(--text-light);">
                    <span><i class="fas fa-eye"></i> <?php echo number_format($video['views']); ?> views</span>
                    <span><i class="fas fa-calendar"></i> <?php echo date('F j, Y', strtotime($video['created_at'])); ?></span>
                </div>
                
                <?php if (!empty($video['description'])): ?>
                    <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 20px;">
                        <h3 style="color: var(--maroon); margin-bottom: 10px;">Description</h3>
                        <p style="line-height: 1.6; color: var(--text-dark);">
                            <?php echo nl2br(htmlspecialchars($video['description'])); ?>
                        </p>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($video['tags'])): ?>
                    <div style="margin-bottom: 20px;">
                        <h4 style="color: var(--maroon); margin-bottom: 10px;">Tags:</h4>
                        <?php 
                        $tags = explode(',', $video['tags']);
                        foreach ($tags as $tag): 
                        ?>
                            <span style="background: var(--gold); color: var(--maroon); padding: 5px 10px; border-radius: 15px; margin: 5px; display: inline-block; font-size: 0.9rem;">
                                <?php echo trim(htmlspecialchars($tag)); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <div style="text-align: center; margin-top: 30px;">
                    <a href="<?php echo base_url('video_gallery'); ?>" style="background: var(--maroon); color: white; padding: 12px 30px; border-radius: 25px; text-decoration: none; display: inline-block; transition: all 0.3s ease;">
                        <i class="fas fa-arrow-left"></i> Back to Gallery
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="no-videos">
            <p>Video not found.</p>
        </div>
    <?php endif; ?>
</div>

<?php