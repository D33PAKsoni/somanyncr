<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($image['title']); ?> - Image Gallery</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --maroon: #800020;
            --maroon-light: #a0002a;
            --maroon-dark: #600018;
            --gold: #FFD700;
            --gold-light: #FFED4E;
            --gold-dark: #DAA520;
        }

        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .image-viewer {
            padding: 2rem 0;
        }

        .back-btn {
            background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon-dark) 100%);
            color: var(--gold);
            border: none;
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            margin-bottom: 2rem;
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(128,0,32,0.3);
            color: var(--gold-light);
        }

        .image-display {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .main-image {
            width: 100%;
            height: auto;
            max-height: 70vh;
            object-fit: contain;
            display: block;
        }

        .image-details {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .image-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--maroon-dark);
            margin-bottom: 1rem;
        }

        .image-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            margin-bottom: 1.5rem;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .meta-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--maroon-dark);
            font-size: 1.1rem;
        }

        .meta-content {
            flex: 1;
        }

        .meta-label {
            font-size: 0.9rem;
            color: #6c757d;
            font-weight: 500;
        }

        .meta-value {
            font-weight: 600;
            color: var(--maroon-dark);
            font-size: 1.1rem;
        }

        .image-description {
            color: #495057;
            line-height: 1.6;
            font-size: 1.1rem;
        }

        .category-badge {
            background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon-dark) 100%);
            color: var(--gold);
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .lightbox {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            cursor: pointer;
        }

        .lightbox-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            max-width: 90%;
            max-height: 90%;
        }

        .lightbox img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .lightbox-close {
            position: absolute;
            top: 20px;
            right: 30px;
            color: white;
            font-size: 3rem;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .lightbox-close:hover {
            color: var(--gold);
        }

        .zoom-hint {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(128,0,32,0.9);
            color: var(--gold);
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            opacity: 0;
            animation: fadeInOut 3s ease-in-out;
        }

        @keyframes fadeInOut {
            0%, 100% { opacity: 0; }
            50% { opacity: 1; }
        }

        @media (max-width: 768px) {
            .image-meta {
                flex-direction: column;
                gap: 1rem;
            }
            
            .image-title {
                font-size: 1.5rem;
            }
            
            .image-details {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container image-viewer">
        <a href="<?php echo base_url('gallery'); ?>" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Back to Gallery
        </a>

        <div class="row">
            <div class="col-lg-8">
                <div class="image-display">
                    <img src="<?php echo base_url($image['image_path']); ?>" 
                         alt="<?php echo htmlspecialchars($image['title']); ?>"
                         class="main-image"
                         onclick="openLightbox(this.src)">
                    <div class="zoom-hint">
                        <i class="fas fa-search-plus me-2"></i>
                        Click to zoom
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="image-details">
                    <div class="category-badge">
                        <?php echo ucfirst(str_replace('_', ' ', $image['category'])); ?>
                    </div>
                    
                    <h1 class="image-title"><?php echo htmlspecialchars($image['title']); ?></h1>
                    
                    <div class="image-meta">
                        <div class="meta-item">
                            <div class="meta-icon">
                                <i class="fas fa-calendar"></i>
                            </div>
                            <div class="meta-content">
                                <div class="meta-label">Date Added</div>
                                <div class="meta-value">
                                    <?php echo date('M d, Y', strtotime($image['created_at'])); ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="meta-item">
                            <div class="meta-icon">
                                <i class="fas fa-tag"></i>
                            </div>
                            <div class="meta-content">
                                <div class="meta-label">Category</div>
                                <div class="meta-value">
                                    <?php echo ucfirst(str_replace('_', ' ', $image['category'])); ?>
                                </div>
                            </div>
                        </div>
                        
                        <?php if (!empty($image['photographer'])): ?>
                        <div class="meta-item">
                            <div class="meta-icon">
                                <i class="fas fa-camera"></i>
                            </div>
                            <div class="meta-content">
                                <div class="meta-label">Photographer</div>
                                <div class="meta-value"><?php echo htmlspecialchars($image['photographer']); ?></div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (!empty($image['description'])): ?>
                    <div class="image-description">
                        <?php echo nl2br(htmlspecialchars($image['description'])); ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Lightbox -->
    <div id="lightbox" class="lightbox" onclick="closeLightbox()">
        <span class="lightbox-close">&times;</span>
        <div class="lightbox-content">
            <img id="lightbox-img" src="" alt="">
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        function openLightbox(src) {
            document.getElementById('lightbox').style.display = 'block';
            document.getElementById('lightbox-img').src = src;
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            document.getElementById('lightbox').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close lightbox with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLightbox();
            }
        });

        // Prevent lightbox from closing when clicking on the image
        document.getElementById('lightbox-img').addEventListener('click', function(e) {
            e.stopPropagation();
        });
    </script>
</body>
</html>