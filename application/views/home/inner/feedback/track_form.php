<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Submission Status</title>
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
            background: linear-gradient(135deg, var(--gold) 0%, var(--gold-light) 100%);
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

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            font-weight: 600;
            color: var(--dark);
            display: block;
            margin-bottom: 5px;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--grey);
            border-radius: 6px;
            margin-top: 5px;
            font-size: 1.1rem;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 0 0 5px var(--gold);
        }

        .form-text {
            font-size: 0.9rem;
            color: #666;
            margin-top: 5px;
            display: block;
        }

        .btn-primary, .btn-secondary {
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
            font-size: 1.1rem;
        }

        .btn-primary {
            background-color: var(--gold);
            color: white;
            padding: 12px 40px;
        }

        .btn-primary:hover {
            background-color: var(--gold-light);
        }

        .text-center {
            text-align: center;
        }

        .mt-4 {
            margin-top: 30px;
        }

        a {
            color: var(--deep-red);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        a:hover {
            color: var(--deep-red-light);
            text-decoration: underline;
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
            <h3>Track Your Submission</h3>
        </div>
        <div class="track-body">
            <?php if($this->session->flashdata('error')): ?>
                <div class="alert-error">
                    <?php echo $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <div class="form-section">
                <?php echo form_open('feedback/check_status'); ?>
                <div class="form-group">
                    <label for="reference_number">Reference Number</label>
                    <input type="text" class="form-control" id="reference_number" name="reference_number" placeholder="Enter your reference number (e.g., REF-20250322-1234)" required>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn-primary">Track Status</button>
                </div>
                <?php echo form_close(); ?>
            </div>

            <div class="mt-4 text-center">
                <p>Don't have a reference number? <a href="<?php echo site_url('feedback'); ?>">Submit a new feedback or grievance</a>.</p>
            </div>
        </div>
    </div>
    <?php $this->load->view('home/inner/components/footer.php'); ?>
    <script src="<?= base_url('public/home/')?>assets/js/navbar.js"></script>
</body>
</html>