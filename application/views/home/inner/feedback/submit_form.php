<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback, Grievance & Suggestion Form</title>
        <link rel=stylesheet href="<?= base_url('public/home/')?>assets/css/componentscss/header1.css">
    <link rel=stylesheet href="<?= base_url('public/home/')?>assets/css/componentscss/footer.css"> 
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
        
        /*.grievance-container .btn-primary {*/
        /*    background-color: #810000;*/
        /*    color: white;*/
        /*}*/
        
        /*.grievance-container .btn-primary:hover {*/
        /*    background-color: #6a0000;*/
        /*    transform: translateY(-2px);*/
        /*}*/
        
        
.grievance-container .btn-primary {
    background-color: #810000;
    color: white;
    position: relative;
    transition: all 0.3s ease;
}

.grievance-container .btn-primary:hover {
    background-color: #6a0000;
    transform: translateY(-2px);
}

.grievance-container .btn-primary:disabled {
    background-color: #9a5454;
    cursor: not-allowed;
    transform: none;
}

.grievance-container .btn-primary .spinner-border {
    margin-left: 8px;
}

/* Add this if you're not using Bootstrap's built-in spinner */
.spinner-border {
    display: inline-block;
    width: 1rem;
    height: 1rem;
    border: 0.2em solid currentColor;
    border-right-color: transparent;
    border-radius: 50%;
    animation: spinner-border 0.75s linear infinite;
}

@keyframes spinner-border {
    to { transform: rotate(360deg); }
}

.d-none {
    display: none !important;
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
</head>
<body>
        <?php $this->load->view('home/inner/components/header1.php'); ?>
    <div class="grievance-container">
            <div class="grievance-welcome">
                <h2>Feedback & Grievance System</h2>
                <p>Dear Community Members,</p>
                <p>At our institution, we strive to ensure that everyone can engage and interact with our services smoothly and without obstacles. However, we understand that, at times, challenges may arise that require attention and resolution.</p>
                <p>As members of our community, you are entitled to:</p>
                <ul>
                    <li><strong>Timely and efficient resolution to your concerns</strong>.</li>
                    <li><strong>Support from competent and responsive staff</strong>.</li>
                    <li><strong>Clear and transparent communication</strong>.</li>
                    <li><strong>Respectful and courteous treatment</strong>.</li>
                    <li><strong>A robust and effective feedback mechanism</strong>.</li>
                </ul>
                <p>With the aim of addressing your feedback, grievances, or suggestions promptly, we have developed this system designed to process your submissions efficiently. This initiative is intended to improve your experience with our services and ensure continuous improvement.</p>
                <p>We value your input and would love to hear about your experiences as we strive for excellence in all that we do.</p>
                <p class="signature">Warm regards,<br>The Management Team</p>
            </div>
        <div class="card">
            <div class="card-header">
                <h3>Submit Feedback, Grievance or Suggestion</h3>
            </div>
            <div class="card-body">
                <!-- Validation errors would appear here -->
                <div id="validationErrors"></div>
                <?php echo form_open('feedback/submit'); ?>
                
                    <div class="form-group">
                        <label for="full_name">Full Name</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="user_type">I am a</label>
                        <select class="form-control" id="user_type" name="user_type" required>
                            <option value="">Select Category</option>
                            <option value="Student">Student</option>
                            <option value="Staff">Staff</option>
                            <option value="Parent">Parent</option>
                            <option value="Visitor">Visitor</option>
                        </select>
                    </div>
                    

                        <div class="form-group">
                            <label for="department">Department</label>
                            <select class="form-control" id="department" name="department">
                                <option value="">Select Department</option>
                                <option value="Computer Science">Computer Science</option>
                                <option value="Electrical Engineering">Electrical Engineering</option>
                                <option value="Mechanical Engineering">Mechanical Engineering</option>
                                <option value="Printing Technology">Printing Technology</option>
                                <option value="Business Administration">Business Administration</option>
                                <option value="Computer Application">Computer Application</option>
                                <option value="Pharmacy">Pharmacy</option>
                                <option value="Medical Lab Technology">Medical Lab Technology</option>
                                <option value="Administration">Administration</option>
                                <option value="Accounts">Accounts</option>
                                <option value="Maintenance">Maintenance</option>
                            </select>
                        </div>

                    
                    <!-- Staff-specific fields -->
                    <!--<div class="staff-fields" style="display: none;">-->
                    <!--    <div class="form-group">-->
                    <!--        <label for="staff_department">Department</label>-->
                    <!--        <select class="form-control" id="staff_department" name="staff_department">-->
                    <!--            <option value="">Select Department</option>-->
                    <!--            <option value="Computer Science">Computer Science</option>-->
                    <!--            <option value="Electrical Engineering">Electrical Engineering</option>-->
                    <!--            <option value="Mechanical Engineering">Mechanical Engineering</option>-->
                    <!--            <option value="Printing Technology">Printing Technology</option>-->
                    <!--            <option value="Business Administration">Business Administration</option>-->
                    <!--            <option value="Computer Application">Computer Application</option>-->
                    <!--            <option value="Pharmacy">Pharmacy</option>-->
                    <!--            <option value="Medical Lab Technology">Medical Lab Technology</option>-->
                    <!--            <option value="Administration">Administration</option>-->
                    <!--            <option value="Accounts">Accounts</option>-->
                    <!--            <option value="Maintenance">Maintenance</option>-->
                    <!--        </select>-->
                    <!--    </div>-->
                    <!--    <div class="form-group">-->
                    <!--        <label for="designation">Designation</label>-->
                    <!--        <input type="text" class="form-control" id="designation" name="designation">-->
                    <!--    </div>-->
                    <!--</div>-->
                    
                    <!-- Parent-specific fields -->
                    <!--<div class="parent-fields" style="display: none;">-->
                    <!--    <div class="form-group">-->
                    <!--        <label for="student_name">Student's Name</label>-->
                    <!--        <input type="text" class="form-control" id="student_name" name="student_name">-->
                    <!--    </div>-->
                    <!--</div>-->
                    
                    <div class="form-group">
                        <label for="submission_type">Submission Type</label>
                        <select class="form-control" id="submission_type" name="submission_type" required>
                            <option value="">Select Type</option>
                            <option value="Grievance">Grievance</option>
                            <option value="Feedback">Feedback</option>
                            <option value="Suggestion">Suggestion</option>
                        </select>
                    </div>
                    
                    <!-- Grievance-specific fields -->
                    <div class="grievance-category" style="display: none;">
                        <div class="form-group">
                            <label for="grievance_type">Grievance Category</label>
                            <select class="form-control" id="grievance_type" name="grievance_type">
                                <option value="">Select Category</option>
                                <option value="Academic">Academic</option>
                                <option value="Administrative">Administrative</option>
                                <option value="Examination">Examination</option>
                                <option value="Facilities">Facilities</option>
                                <option value="Financial">Financial</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Feedback-specific fields -->
                    <div class="feedback-category" style="display: none;">
                        <div class="form-group">
                            <label for="feedback_type">Feedback Category</label>
                            <select class="form-control" id="feedback_type" name="feedback_type">
                                <option value="">Select Category</option>
                                <option value="Teaching">Teaching</option>
                                <option value="Infrastructure">Infrastructure</option>
                                <option value="Curriculum">Curriculum</option>
                                <option value="Events">Events</option>
                                <option value="Services">Services</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Suggestion-specific fields -->
                    <div class="suggestion-category" style="display: none;">
                        <div class="form-group">
                            <label for="suggestion_type">Suggestion Category</label>
                            <select class="form-control" id="suggestion_type" name="suggestion_type">
                                <option value="">Select Category</option>
                                <option value="Academic">Academic</option>
                                <option value="Facilities">Facilities</option>
                                <option value="Administrative">Administrative</option>
                                <option value="Extra-curricular">Extra-curricular</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
                    </div>
                    
                    <div style="display: flex; flex-wrap: wrap; gap: 20px;">
                        <div style="flex: 1; min-width: 200px;">
                            <div class="form-group">
                                <label for="contact_email">Email Address <small style="color: #666;">(Optional)</small></label>
                                <input type="email" class="form-control" id="contact_email" name="contact_email">
                            </div>
                        </div>
                        <div style="flex: 1; min-width: 200px;">
                            <div class="form-group">
                                <label for="contact_phone">Phone Number <small style="color: #666;">(Optional)</small></label>
                                <input type="text" class="form-control" id="contact_phone" name="contact_phone">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group mt-4" style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
<button type="submit" class="btn btn-primary" id="submitButton">
    <span class="button-text">Submit</span>
    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
</button>
                    <a href="<?php echo site_url('feedback/track'); ?>" class="btn btn-secondary">Track Existing Grievance</a>                       

                    </div>
                                    <?php echo form_close(); ?>
            </div>
        </div>
    </div>

    <?php $this->load->view('home/inner/components/footer.php'); ?>
    <script src="<?= base_url('public/home/')?>assets/js/navbar.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get form elements
        const userTypeSelect = document.getElementById('user_type');
        const submissionTypeSelect = document.getElementById('submission_type');
        
        // Get field containers
        // const studentFields = document.querySelector('.student-fields');
        // const staffFields = document.querySelector('.staff-fields');
        // const parentFields = document.querySelector('.parent-fields');
        const grievanceCategory = document.querySelector('.grievance-category');
        const feedbackCategory = document.querySelector('.feedback-category');
        const suggestionCategory = document.querySelector('.suggestion-category');
        
        // Handle user type selection
        // userTypeSelect.addEventListener('change', function() {
        //     // Hide all role-specific fields first
        //     studentFields.style.display = 'none';
        //     staffFields.style.display = 'none';
        //     parentFields.style.display = 'none';
            
        //     // Get department fields
        //     const departmentField = document.getElementById('department');
        //     const staffDepartmentField = document.getElementById('staff_department');
        //     const studentNameField = document.getElementById('student_name');
            
        //     // Remove required attribute from all fields
        //     if (departmentField) departmentField.removeAttribute('required');
        //     if (staffDepartmentField) staffDepartmentField.removeAttribute('required');
        //     if (studentNameField) studentNameField.removeAttribute('required');
            
        //     // Show fields based on selection
        //     const userType = this.value;
        //     if (userType === 'Student') {
        //         studentFields.style.display = 'block';
        //         if (departmentField) departmentField.setAttribute('required', 'required');
        //     } else if (userType === 'Staff') {
        //         staffFields.style.display = 'block';
        //         if (staffDepartmentField) staffDepartmentField.setAttribute('required', 'required');
        //     } else if (userType === 'Parent') {
        //         parentFields.style.display = 'block';
        //         if (studentNameField) studentNameField.setAttribute('required', 'required');
        //     }
        // });
        
        // Handle submission type selection
        submissionTypeSelect.addEventListener('change', function() {
            // Hide all submission type categories first
            grievanceCategory.style.display = 'none';
            feedbackCategory.style.display = 'none';
            suggestionCategory.style.display = 'none';
            
            // Get category fields
            const grievanceTypeField = document.getElementById('grievance_type');
            const feedbackTypeField = document.getElementById('feedback_type');
            const suggestionTypeField = document.getElementById('suggestion_type');
            
            // Remove required attribute from all fields
            if (grievanceTypeField) grievanceTypeField.removeAttribute('required');
            if (feedbackTypeField) feedbackTypeField.removeAttribute('required');
            if (suggestionTypeField) suggestionTypeField.removeAttribute('required');
            
            // Show category based on selection
            const submissionType = this.value;
            if (submissionType === 'Grievance') {
                grievanceCategory.style.display = 'block';
                if (grievanceTypeField) grievanceTypeField.setAttribute('required', 'required');
            } else if (submissionType === 'Feedback') {
                feedbackCategory.style.display = 'block';
                if (feedbackTypeField) feedbackTypeField.setAttribute('required', 'required');
            } else if (submissionType === 'Suggestion') {
                suggestionCategory.style.display = 'block';
                if (suggestionTypeField) suggestionTypeField.setAttribute('required', 'required');
            }
        });
        
        // Check if there are any pre-selected values on page load
        if (userTypeSelect.value) {
            // Trigger the change event
            const userTypeEvent = new Event('change');
            userTypeSelect.dispatchEvent(userTypeEvent);
        }
        
        if (submissionTypeSelect.value) {
            // Trigger the change event
            const submissionTypeEvent = new Event('change');
            submissionTypeSelect.dispatchEvent(submissionTypeEvent);
        }
    });
    
document.addEventListener('DOMContentLoaded', function() {
    const submitButton = document.getElementById('submitButton');
    const form = submitButton.closest('form');
    const buttonText = submitButton.querySelector('.button-text');
    const spinner = submitButton.querySelector('.spinner-border');
    
    if (form) {
        form.addEventListener('submit', function(event) {
            // Don't prevent default - allow the form to submit
            
            // Show the spinner
            spinner.classList.remove('d-none');
                    buttonText.textContent = '';
            
            // Disable the button to prevent double submissions
            submitButton.disabled = true;
            
            // Return true to allow the form submission to continue
            return true;
        });
    } else {
        // Fallback if the button isn't inside a form
        submitButton.addEventListener('click', function() {
            spinner.classList.remove('d-none');
            submitButton.disabled = true;
        });
    }
});
    
    
    </script>
</body>
</html>