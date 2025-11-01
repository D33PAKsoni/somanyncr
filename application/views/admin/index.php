<?php require_once __DIR__ . '/common/header.php';?>
<?php require_once __DIR__ . '/common/side_nav.php';?>

<div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">
            
            <?php require_once __DIR__ . '/common/top_nav.php';?>
            <div class="container-fluid">
        <?php include $folder.'/'.$php_file.'.php';?>
        </div>
        </div>
            </div>
<?php require_once __DIR__ . '/common/footer.php';?>


