<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Somany Educational Institute - Grievance Form</title>
    <style>
        /* Specific styling for grievance form */
        .grievance-container .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-top: 30px;
            margin-bottom: 30px;
            transition: transform 0.3s ease;
            
        }
        
        *{
            margin:0px;
             box-sizing:border-box;
        }
        
        .grievance-container{
            display:flex;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
            color: var(--dark);
            transition: all 0.3s ease;
        }
        
        .grievance-container .card:hover {
            transform: translateY(-5px);
        }
        
        .grievance-container .card-header {
            background-color: #810000 !important;
            padding: 15px 20px;
            border-bottom: 3px solid #D3AF35;
        }
        
        .grievance-container .card-header h3 {
            margin: 0;
            font-weight: 600;
            color: white;
            letter-spacing: 0.5px;
        }
        
        .grievance-container .card-body {
            padding: 30px;
            background-color: #fafafa;
        }
        
        .grievance-container .form-group {
            margin-bottom: 20px;
            position: relative;
        }
        
        .grievance-container label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            transition: color 0.3s ease;
        }
        
        .grievance-container .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .grievance-container .form-control:focus {
            border-color: #D3AF35;
            box-shadow: 0 0 0 3px rgba(211, 175, 53, 0.2);
            outline: none;
        }
        
        .grievance-container .form-group:focus-within label {
            color: #810000;
        }
        
        .grievance-container .btn {
            padding: 12px 24px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            width:100%;
        }
        
        .grievance-container .btn-primary {
            background-color: #810000;
            color: white;
        }
        
        .grievance-container .btn-primary:hover {
            background-color: #6a0000;
            transform: translateY(-2px);
        }
        
        .grievance-container .btn-secondary {
            /*background-color: #D3AF35;*/
            color: #333;
            display:block;
            width:100%;
            text-align:center;
            text-decoration:none;
            
        }
        
        .grievance-container .btn-secondary:hover {
            color:#D3AF35;
        }
        
        .grievance-container .ml-2 {
            margin-left: 10px;
        }
        
        .grievance-container .mt-4 {
            margin-top: 25px;
        }
        
        .grievance-container .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .grievance-container .alert-danger {
            background-color: #fff5f5;
            color: #810000;
            border-left: 4px solid #810000;
        }
        
        .card{
            margin: 0px auto;
            width:50%;
            height:auto;
        }

        /* Welcome message styling */
        .grievance-welcome {
            margin: 0px auto;
            width:42%;
            margin-top: 30px;
            padding: 20px 25px;
            background-color: white;
            border-radius: 10px;
            border-left: 5px solid #D3AF35;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            opacity: 0;
            transform: translateY(20px);
            animation: fadeIn 1s ease forwards;
        }
        
        @media screen and (max-width: 750px) {
        
        .card{
            width:90%;
        }
        
        /* Welcome message styling */
        .grievance-welcome {
            width:90%;
        }
                .grievance-container{
            display:block;
        }
        }       
        
        .grievance-welcome h2 {
            color: #810000;
            margin-top: 0;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .grievance-welcome p {
            color: #444;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .grievance-welcome ul {
            padding-left: 20px;
        }
        
        .grievance-welcome li {
            margin-bottom: 8px;
            position: relative;
        }
        
        .grievance-welcome strong {
            color: #810000;
        }
        
        .grievance-welcome .signature {
            font-style: italic;
            margin-top: 20px;
            color: #666;
        }
        
        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .grievance-container .form-group {
            opacity: 0;
            transform: translateY(10px);
            animation: formItemFadeIn 0.5s ease forwards;
        }
        
        @keyframes formItemFadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Apply sequential delays to form groups */
        .grievance-container .form-group:nth-child(1) { animation-delay: 0.2s; }
        .grievance-container .form-group:nth-child(2) { animation-delay: 0.3s; }
        .grievance-container .form-group:nth-child(3) { animation-delay: 0.4s; }
        .grievance-container .form-group:nth-child(4) { animation-delay: 0.5s; }
        .grievance-container .form-group:nth-child(5) { animation-delay: 0.6s; }
        .grievance-container .form-group:nth-child(6) { animation-delay: 0.7s; }
        .grievance-container .form-group:nth-child(7) { animation-delay: 0.8s; }
        .grievance-container .form-group:nth-child(8) { animation-delay: 0.9s; }
    </style>
    <link rel=stylesheet href="<?= base_url('public/home/')?>assets/css/componentscss/header1.css">
    <link rel=stylesheet href="<?= base_url('public/home/')?>assets/css/componentscss/footer.css"> 
</head>
<body>
    <?php $this->load->view('home/inner/components/header1.php'); ?>
<div class="container grievance-container">
            <div class="grievance-welcome">
                <h2>Student Grievance System</h2>
                <p>Dear Learners,</p>
                <p>At Somany Educational Institute, we strive to ensure that you can pursue your academic program smoothly and without obstacles. However, we understand that, at times, challenges may arise due to a lack of information or the extensive operations involved in delivering services to our learners.</p>
                <p>As students of Somany Educational Institute, you are entitled to:</p>
                <ul>
                    <li><strong>Timely and efficient services</strong>.</li>
                    <li><strong>Support from competent and knowledgeable staff</strong>.</li>
                    <li><strong>Accurate and reliable student information</strong>.</li>
                    <li><strong>Respectful and courteous treatment</strong>.</li>
                    <li><strong>A robust and effective feedback mechanism</strong>.</li>
                </ul>
                <p>With the aim of resolving your concerns promptly, we have developed a system designed to address your queries in the shortest possible time. This initiative is intended to allow you to concentrate fully on your studies, without unnecessary distractions.</p>
                <p>We value your feedback and would love to hear about your experience with our system as we strive for continuous improvement.</p>
                <p class="signature">Warm regards,<br>Somany Educational Institute</p>
            </div>
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3>Submit a Grievance</h3>
                </div>
                <div class="card-body">
                    <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>
                    
                    <?php echo form_open('grievance/submit'); ?>
                    
                    <div class="form-group">
                        <label for="student_name">Full Name</label>
                        <input type="text" class="form-control" id="student_name" name="student_name" value="<?php echo set_value('student_name'); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="student_id">Student ID</label>
                        <input type="text" class="form-control" id="student_id" name="student_id" value="<?php echo set_value('student_id'); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="department">Department</label>
                        <select class="form-control" id="department" name="department" required>
                            <option value="">Select Department</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="Electrical Engineering">Electrical Engineering</option>
                            <option value="Mechanical Engineering">Mechanical Engineering</option>
                            <option value="Printing Technology">Printing Technology</option>
                            <option value="Business Administration">Business Administration</option>
                            <option value="Computer Application">Computer Application</option>
                            <option value="Pharmacy">Pharmacy</option>
                            <option value="Medical Lab Technology">Medical Lab Technology</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="grievance_type">Grievance Type</label>
                        <select class="form-control" id="grievance_type" name="grievance_type" required>
                            <option value="">Select Grievance Type</option>
                            <option value="Academic">Academic</option>
                            <option value="Administrative">Administrative</option>
                            <option value="Examination">Examination</option>
                            <option value="Facilities">Facilities</option>
                            <option value="Financial">Financial</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description of Grievance</label>
                        <textarea class="form-control" id="description" name="description" rows="5" required><?php echo set_value('description'); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact_email">Email Address</label>
                        <input type="email" class="form-control" id="contact_email" name="contact_email" value="<?php echo set_value('contact_email'); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact_phone">Phone Number</label>
                        <input type="text" class="form-control" id="contact_phone" name="contact_phone" value="<?php echo set_value('contact_phone'); ?>" required>
                    </div>
                    
                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">Submit Grievance</button>
                    <a href="<?php echo site_url('grievance/track'); ?>" class="btn btn-secondary">Track Existing Grievance</a>                       
                    </div>

                    <?php echo form_close(); ?>
                </div>
            </div>
</div>
    <?php $this->load->view('home/inner/components/footer.php'); ?>
    <script src="<?= base_url('public/home/')?>assets/js/navbar.js"></script>
<script>
    // Form field validation animations
    document.addEventListener('DOMContentLoaded', function() {
        const formFields = document.querySelectorAll('.grievance-container .form-control');
        
        formFields.forEach(field => {
            // Add focus animation
            field.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            field.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
                
                // Simple validation feedback
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.style.borderColor = '#810000';
                    this.style.backgroundColor = '#fff5f5';
                    
                    // Shake animation for empty required fields
                    this.animate([
                        { transform: 'translateX(0)' },
                        { transform: 'translateX(-5px)' },
                        { transform: 'translateX(5px)' },
                        { transform: 'translateX(-5px)' },
                        { transform: 'translateX(0)' }
                    ], {
                        duration: 300,
                        iterations: 1
                    });
                } else {
                    this.style.borderColor = '#D3AF35';
                    this.style.backgroundColor = '#fffcf0';
                    
                    // Success animation
                    setTimeout(() => {
                        this.style.borderColor = '#ddd';
                        this.style.backgroundColor = '';
                    }, 1000);
                }
            });
        });
        
        // Submit button hover effect
        const submitBtn = document.querySelector('.grievance-container .btn-primary');
        submitBtn.addEventListener('mouseover', function() {
            this.style.boxShadow = '0 5px 15px rgba(129, 0, 0, 0.3)';
        });
        
        submitBtn.addEventListener('mouseout', function() {
            this.style.boxShadow = 'none';
        });
        
        // Form submission animation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            // This would normally be removed in production as it prevents actual form submission
            // e.preventDefault();
            
            const formGroups = document.querySelectorAll('.form-group');
            formGroups.forEach((group, index) => {
                setTimeout(() => {
                    group.style.transition = 'all 0.3s ease';
                    group.style.opacity = '0';
                    group.style.transform = 'translateY(-10px)';
                }, index * 50);
            });
            
            setTimeout(() => {
                const card = document.querySelector('.card');
                card.style.transition = 'all 0.5s ease';
                card.style.transform = 'scale(0.95)';
                card.style.opacity = '0.8';
            }, formGroups.length * 50 + 100);
        });
    });
</script>
</body>
</html>