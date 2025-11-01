<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Grievance Status</title>
    <style>
        :root {
            --gold: #D3AF35;
            --deep-red: #810000;
            --gold-light: #e5cc7a;
            --deep-red-light: #a32929;
            --dark: #222;
            --light: #f8f8f8;
            --grey: #e0e0e0;
        }
        
                *{
            margin:0px;
             box-sizing:border-box;
        }


        .track-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.8s ease-in-out;
            
            
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: var(--dark);
            transition: all 0.3s ease;
        }

        .track-header {
            background: linear-gradient(135deg, var(--deep-red) 0%, var(--deep-red-light) 100%);
            color: white;
            padding: 20px;
            border-radius: 12px 12px 0 0;
        }

        .track-header h3 {
            margin: 0;
            font-size: 1.8rem;
            animation: slideInRight 0.5s ease-out;
        }

        .track-body {
            padding: 25px;
        }

        .alert-error {
            padding: 15px;
            background: rgba(129, 0, 0, 0.1);
            border-left: 4px solid var(--deep-red);
            border-radius: 8px;
            color: var(--deep-red);
            animation: fadeInUp 0.6s ease-out;
        }

        .form-section {
            margin-top: 20px;
        }

        .form-group label {
            font-weight: 600;
            color: var(--dark);
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--grey);
            border-radius: 6px;
            margin-top: 5px;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 0 0 5px var(--gold);
        }

        .btn-primary, .btn-secondary, .btn-outline {
            padding: 12px 22px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-primary {
            background-color: var(--deep-red);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--deep-red-light);
        }

        .btn-secondary {
            background-color: var(--gold);
            color: var(--dark);
        }

        .btn-secondary:hover {
            background-color: var(--gold-light);
        }

        .btn-outline {
            background: none;
            border: 2px solid var(--gold);
            color: var(--dark);
        }

        .btn-outline:hover {
            background-color: var(--gold);
            color: var(--dark);
        }

        .info-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--grey);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
    </style>
    <link rel=stylesheet href="<?= base_url('public/home/')?>assets/css/componentscss/header1.css">
    <link rel=stylesheet href="<?= base_url('public/home/')?>assets/css/componentscss/footer.css"> 
</head>
<body>
    <?php $this->load->view('home/inner/components/header1.php'); ?>
    <div class="track-container">
        <div class="track-header">
            <h3>Track Your Grievance</h3>
        </div>
        <div class="track-body">
            <?php if(isset($error)): ?>
                <div class="alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="form-section">
                <p>Enter your grievance tracking token to check the status of your grievance.</p>
                <?php echo form_open('grievance/check_status'); ?>
                <div class="form-group">
                    <label for="token">Tracking Token</label>
                    <input type="text" class="form-control" id="token" name="token" placeholder="e.g., 01012023_42" required>
                    <small class="form-text">The token was provided when you submitted your grievance.</small>
                </div>

                <div class="form-group mt-4">
                    <button type="submit" class="btn-primary">Check Status</button>
                    <a href="<?php echo site_url('grievance'); ?>" class="btn-secondary ml-2">Submit New Grievance</a>
                </div>
                <?php echo form_close(); ?>
            </div>

            <!--<div class="info-section">-->
            <!--    <h5>Don't have a token?</h5>-->
            <!--    <p>If you've lost your tracking token, you can view all your grievances by student ID.</p>-->
            <!--    <a href="<?php echo site_url('grievance/my_grievances'); ?>" class="btn-outline">View My Grievances</a>-->
            <!--</div>-->
        </div>
    </div>
    <?php $this->load->view('home/inner/components/footer.php'); ?>
    <script src="<?= base_url('public/home/')?>assets/js/navbar.js"></script>
</body>
</html>
