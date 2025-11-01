<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel=icon type=image/png href="<?= base_url('public/home/')?>assets/images/landings/fav.png">
    <title>Somany College | Image Gallery</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel=stylesheet href="<?= base_url('public/home/')?>assets/css/componentscss/header1.css">
    <link rel=stylesheet href="<?= base_url('public/home/')?>assets/css/componentscss/footer.css">
    <style>
        :root {
            --maroon: #800020;
            --maroon-light: #a0002a;
            --maroon-dark: #600018;
            --gold: #FFD700;
            --gold-light: #FFED4E;
            --gold-dark: #DAA520;
        }

        .gallery-container {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .gallery-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="rgba(255,215,0,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }

        .gallery-header h1 {
            position: relative;
            z-index: 2;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .nav-tabs {
            border: none;
            background: white;
            border-radius: 15px;
            padding: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            overflow-x: auto;
            white-space: nowrap;
        }

        .nav-tabs .nav-link {
            border: none;
            color: var(--maroon);
            font-weight: 600;
            padding: 12px 20px;
            margin: 0 5px;
            border-radius: 10px;
            transition: all 0.3s ease;
            position: relative;
            background: transparent;
        }

        .nav-tabs .nav-link:hover {
            background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold) 100%);
            color: var(--maroon-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,215,0,0.3);
        }

        .nav-tabs .nav-link.active {
            background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon-dark) 100%);
            color: var(--gold);
            box-shadow: 0 5px 15px rgba(128,0,32,0.3);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 3rem;
        }

        .image-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
        }

        .image-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(128,0,32,0.2);
        }

        .image-container {
            position: relative;
            height: 200px;
            overflow: hidden;
        }

        .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .image-card:hover .image-container img {
            transform: scale(1.1);
        }

        .image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon-dark) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .image-card:hover .image-overlay {
            opacity: 0.9;
        }

        .overlay-content {
            text-align: center;
            color: white;
            transform: translateY(20px);
            transition: transform 0.3s ease;
        }

        .image-card:hover .overlay-content {
            transform: translateY(0);
        }

        .overlay-content i {
            font-size: 2rem;
            color: var(--gold);
            margin-bottom: 10px;
        }

        .image-info {
            padding: 20px;
        }

        .image-title {
            font-weight: 600;
            color: var(--maroon-dark);
            margin-bottom: 5px;
            font-size: 1.1rem;
        }

        .image-category {
            color: var(--gold-dark);
            font-size: 0.9rem;
            font-weight: 500;
        }

        .pagination {
            margin-top: 3rem;
        }

        .pagination .page-link {
            color: var(--maroon);
            border: 2px solid var(--gold);
            background: white;
            margin: 0 3px;
            border-radius: 10px;
            padding: 10px 15px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .pagination .page-link:hover {
            background: var(--gold);
            color: var(--maroon-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,215,0,0.3);
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon-dark) 100%);
            border-color: var(--maroon);
            color: var(--gold);
            box-shadow: 0 5px 15px rgba(128,0,32,0.3);
        }

        .gallery-stats {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: space-between;
            column-gap: 10%;
        }
            .new-layout {
            display: flex;
            column-gap: 10%;
            align-items: center;
            justify-content: center;
        }

        .stats-number {
            font-size: 2em;
            font-weight: 700;
            color: var(--maroon);
        }

        .stats-label {
            font-size: 1em;
            color: var(--gold-dark);
            font-weight: 600;
        }

        .no-images {
            text-align: center;
            padding: 4rem 2rem;
            color: #6c757d;
        }

        .no-images i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: var(--gold);
        }

        @media (max-width: 768px) {
            .gallery-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 20px;
            }
            
            .nav-tabs {
                padding: 5px;
            }
            
            .nav-tabs .nav-link {
                padding: 8px 15px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>

<?php $this->load->view('home/inner/components/header1.php'); ?>
    <div class="gallery-container">
        <!-- Gallery Stats -->
        <div class="gallery-stats">
            <div class="new-layout">
            <div class='gallery-new'>
                <div class="stats-number">1st</div>
                <div class="stats-label">May</div>
            </div>
            <div class='gallery-new'>
                <div class="stats-number">Annual Function 2025</div>
                <!--<div class="stats-label">Annual Celebration of R.D. Somany Jayanti and International Labour Day</div>-->
            </div>
            </div>
            <div class="stats-container">
            <div class="stats-number"><?php echo $total_images; ?></div>
            <div class="stats-label">
                <?php echo ($active_category == 'all') ? 'Total Images' : ucfirst(str_replace('_', ' ', $active_category)) . ' Images'; ?>
            </div>
            </div>
        </div>

        <!-- Category Tabs -->
        <ul class="nav nav-tabs">
            <?php foreach ($categories as $key => $label): ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($active_category == $key) ? 'active' : ''; ?>" 
                       href="<?php echo base_url('gallery/index/' . $key); ?>">
                        <?php echo $label; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <!-- Image Gallery Grid -->
        <?php if (!empty($images)): ?>
            <div class="gallery-grid">
                <?php foreach ($images as $image): ?>
                    <div class="image-card">
                        <div class="image-container">
                          <img src="<?php echo base_url('public/home/' . $image['image_path']); ?>">
                                 alt="<?php echo htmlspecialchars($image['title']); ?>"
                                 loading="lazy">
                            <div class="image-overlay">
                                <div class="overlay-content">
                                    <i class="fas fa-search-plus"></i>
                                    <div>View Image</div>
                                </div>
                            </div>
                            <a href="#" onclick="openImageModal(<?php echo $image['id']; ?>)" 
                               class="stretched-link"></a>
                        </div>
                        <div class="image-info">
                            <div class="image-title"><?php echo htmlspecialchars($image['title']); ?></div>
                            <div class="image-category">
                                <?php echo ucfirst(str_replace('_', ' ', $image['category'])); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php echo $pagination; ?>
        <?php else: ?>
            <div class="no-images">
                <i class="fas fa-image"></i>
                <h4>No images found</h4>
                <p>There are no images available in this category at the moment.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content" style="background: transparent; border: none;">
                <div class="modal-body p-0">
                    <div class="row g-0" style="min-height: 80vh;">
                        <!-- Image Section -->
                        <div class="col-lg-8 d-flex align-items-center">
                            <div class="image-modal-display w-100">
                                <div class="position-relative">
                                    <img id="modalImage" src="" alt="" class="w-100 h-auto" 
                                         style="max-height: 80vh; object-fit: contain; border-radius: 20px;">
                                    <button type="button" class="btn-close modal-close-btn" 
                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Details Section -->
                        <div class="col-lg-4">
                            <div class="image-modal-details">
                                <div class="modal-header-custom">
                                    <span id="modalCategory" class="category-badge-modal"></span>
                                </div>
                                
                                <div class="modal-content-custom">
                                    <h2 id="modalTitle" class="modal-image-title"></h2>
                                    
                                    <div class="modal-meta">
                                        <div class="meta-item-modal">
                                            <div class="meta-icon-modal">
                                                <i class="fas fa-calendar"></i>
                                            </div>
                                            <div class="meta-content-modal">
                                                <div class="meta-label-modal">Date Added</div>
                                                <div id="modalDate" class="meta-value-modal"></div>
                                            </div>
                                        </div>
                                        
                                        <div class="meta-item-modal">
                                            <div class="meta-icon-modal">
                                                <i class="fas fa-tag"></i>
                                            </div>
                                            <div class="meta-content-modal">
                                                <div class="meta-label-modal">Category</div>
                                                <div id="modalCategoryText" class="meta-value-modal"></div>
                                            </div>
                                        </div>
                                        
                                        <div id="photographerMeta" class="meta-item-modal" style="display: none;">
                                            <div class="meta-icon-modal">
                                                <i class="fas fa-camera"></i>
                                            </div>
                                            <div class="meta-content-modal">
                                                <div class="meta-label-modal">Photographer</div>
                                                <div id="modalPhotographer" class="meta-value-modal"></div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div id="modalDescription" class="modal-description"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Modal Styles */
        .modal-close-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(128,0,32,0.9);
            border-radius: 50%;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            color: var(--gold);
            font-size: 1.2rem;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .modal-close-btn:hover {
            background: var(--maroon);
            transform: scale(1.1);
            color: var(--gold-light);
        }

        .image-modal-details {
            background: white;
            height: 100%;
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .modal-header-custom {
            padding: 2rem 2rem 1rem;
            border-bottom: 1px solid #eee;
        }

        .category-badge-modal {
            background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon-dark) 100%);
            color: var(--gold);
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .modal-content-custom {
            padding: 1.5rem 2rem 2rem;
            flex: 1;
            overflow-y: auto;
        }

        .modal-image-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--maroon-dark);
            margin-bottom: 1.5rem;
            line-height: 1.3;
        }

        .modal-meta {
            margin-bottom: 1.5rem;
        }

        .meta-item-modal {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 1rem;
        }

        .meta-icon-modal {
            width: 35px;
            height: 35px;
            background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--maroon-dark);
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        .meta-content-modal {
            flex: 1;
        }

        .meta-label-modal {
            font-size: 0.85rem;
            color: #6c757d;
            font-weight: 500;
        }

        .meta-value-modal {
            font-weight: 600;
            color: var(--maroon-dark);
            font-size: 1rem;
        }

        .modal-description {
            color: #495057;
            line-height: 1.6;
            font-size: 1rem;
        }

        /* Responsive adjustments */
        @media (max-width: 991px) {
            .modal-dialog {
                max-width: 95%;
                margin: 1rem auto;
            }
            
            .row.g-0 {
                flex-direction: column;
            }
            
            .image-modal-details {
                border-radius: 20px 20px 0 0;
                min-height: auto;
            }
            
            .modal-header-custom,
            .modal-content-custom {
                padding: 1.5rem;
            }
            
            .modal-image-title {
                font-size: 1.5rem;
            }
        }

        /* Loading state */
        .modal-loading {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 200px;
        }

        .modal-loading .loading-spinner {
            width: 50px;
            height: 50px;
            border: 5px solid var(--gold-light);
            border-top: 5px solid var(--maroon);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
    <?php $this->load->view('home/inner/components/footer.php'); ?>
    <script src="<?= base_url('public/home/')?>assets/js/navbar.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        function openImageModal(imageId) {
            const modal = new bootstrap.Modal(document.getElementById('imageModal'));
            
            // Show loading state
            document.getElementById('modalImage').src = '';
            document.getElementById('modalTitle').innerHTML = '<div class="modal-loading"><div class="loading-spinner"></div></div>';
            
            // Show modal
            modal.show();
            
            // Fetch image data
            fetch('<?php echo base_url("gallery/get_image/"); ?>' + imageId)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        throw new Error(data.error);
                    }
                    
                    // Populate modal with image data
                    document.getElementById('modalImage').src = '<?php echo base_url('public/home/'); ?>' + data.image_path;
                    document.getElementById('modalImage').alt = data.title;
                    document.getElementById('modalTitle').textContent = data.title;
                    document.getElementById('modalCategory').textContent = formatCategory(data.category);
                    document.getElementById('modalCategoryText').textContent = formatCategory(data.category);
                    document.getElementById('modalDate').textContent = formatDate(data.created_at);
                    
                    // Handle photographer
                    const photographerMeta = document.getElementById('photographerMeta');
                    if (data.photographer && data.photographer.trim() !== '') {
                        document.getElementById('modalPhotographer').textContent = data.photographer;
                        photographerMeta.style.display = 'flex';
                    } else {
                        photographerMeta.style.display = 'none';
                    }
                    
                    // Handle description
                    const modalDescription = document.getElementById('modalDescription');
                    if (data.description && data.description.trim() !== '') {
                        modalDescription.innerHTML = data.description.replace(/\n/g, '<br>');
                        modalDescription.style.display = 'block';
                    } else {
                        modalDescription.style.display = 'none';
                    }
                })
                .catch(error => {
                    console.error('Error loading image:', error);
                    document.getElementById('modalTitle').textContent = 'Error loading image';
                });
        }
        
        function formatCategory(category) {
            return category.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
        }
        
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric' 
            });
        }
        
        // Prevent modal from closing when clicking on image
        document.getElementById('modalImage').addEventListener('click', function(e) {
            e.stopPropagation();
        });
        
        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            const modal = bootstrap.Modal.getInstance(document.getElementById('imageModal'));
            if (modal && e.key === 'Escape') {
                modal.hide();
            }
        });
    </script>
</body>
</html>