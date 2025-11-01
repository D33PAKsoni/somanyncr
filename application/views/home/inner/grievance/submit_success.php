<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grievance Submission Confirmation</title>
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

        .confirmation-container {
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

        .confirmation-header {
            background: linear-gradient(135deg, var(--deep-red) 0%, var(--deep-red-light) 100%);
            color: white;
            padding: 20px;
            border-radius: 12px 12px 0 0;
        }

        .confirmation-header h3 {
            margin: 0;
            font-size: 1.8rem;
            animation: slideInRight 0.5s ease-out;
        }

        .confirmation-body {
            padding: 25px;
        }

        .success-message {
            padding: 15px;
            background: var(--gold-light);
            border-radius: 8px;
            font-weight: 600;
            color: var(--dark);
            animation: fadeInUp 0.6s ease-out;
        }

        .token-section {
            margin-top: 20px;
            padding: 20px;
            border: 1px solid var(--grey);
            border-radius: 8px;
            background: var(--light);
        }

        .token-display {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--deep-red);
            margin-right: 15px;
        }

        .copy-btn {
            padding: 8px 16px;
            border: 2px solid var(--gold);
            background: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .copy-btn:hover {
            background: var(--gold);
            color: var(--dark);
        }

        .note-text {
            font-size: 0.9rem;
            color: var(--deep-red-light);
            margin-top: 10px;
        }

        .action-buttons {
            margin-top: 30px;
            display: flex;
            gap: 15px;
        }

        .action-btn {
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

        .btn-submit {
            background-color: var(--deep-red);
            color: white;
        }

        .btn-submit:hover {
            background-color: var(--deep-red-light);
        }

        .btn-track {
            background-color: var(--gold);
            color: var(--dark);
        }

        .btn-track:hover {
            background-color: var(--gold-light);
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
    
    <div class="confirmation-container">
        <div class="confirmation-header">
            <h3>Grievance Submitted Successfully</h3>
        </div>
        <div class="confirmation-body">
            <div class="success-message">
                Your grievance has been submitted successfully.
            </div>
            <div class="token-section">
                <h4>Your Tracking Token</h4>
                <div class="d-flex align-items-center">
                    <span class="token-display"><?php echo $token; ?></span>
                    <button class="copy-btn" onclick="copyToken()">Copy Token</button>
                </div>
                <p class="note-text">Please save this token. You will need it to track the status of your grievance.</p>
            </div>
            <div class="action-buttons">
                <a href="<?php echo site_url('grievance'); ?>" class="action-btn btn-submit">Submit Another Grievance</a>
                <a href="<?php echo site_url('grievance/track'); ?>" class="action-btn btn-track">Track Grievance Status</a>
            </div>
        </div>
    </div>
    <?php $this->load->view('home/inner/components/footer.php'); ?>

    <script>
        function copyToken() {
            const tempInput = document.createElement("input");
            tempInput.value = "<?php echo $token; ?>";
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand("copy");
            document.body.removeChild(tempInput);
            alert("Token copied to clipboard!");
        }
    </script>
    <script src="<?= base_url('public/home/')?>assets/js/navbar.js"></script>
</body>
</html>
