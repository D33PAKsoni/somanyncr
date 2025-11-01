<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .form-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            backdrop-filter: blur(5px);
        }

        .form-container {
            background: linear-gradient(135deg, #8B0000 0%, #B8860B 100%);
            padding: 2px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
        }

        .form-inner {
            background: #fff;
            border-radius: 18px;
            padding: 40px;
            position: relative;
        }

        .close-btn {
            position: absolute;
            top: 15px;
            right: 20px;
            background: none;
            border: none;
            font-size: 24px;
            color: #8B0000;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .close-btn:hover {
            color: #B8860B;
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-title {
            color: #8B0000;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-subtitle {
            color: #666;
            font-size: 16px;
            font-weight: 400;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr 0.7fr;
                /*gap: 5px*/
            }
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-input,
        .form-textarea,
        .form-select {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f9f9f9;
            font-family: inherit;
        }

        .form-input:focus,
        .form-textarea:focus,
        .form-select:focus {
            outline: none;
            border-color: #8B0000;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(139, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .form-textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-button {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #8B0000 0%, #B8860B 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
        }

        .form-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(139, 0, 0, 0.3);
        }

        .form-button:active {
            transform: translateY(0);
        }

        .form-button:disabled {
            cursor: not-allowed;
            opacity: 0.7;
        }

        .spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid #ffffff;
            border-top: 2px solid transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-right: 10px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
            display: none;
        }

        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }

        .alert-error {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }

        .required {
            color: #8B0000;
        }

        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
            border-radius: 20px;
            pointer-events: none;
        }
        
        
        
        
 .contact-btn {
            position: fixed;
            right: 0;
            top: 80%;
            transform: translateY(-50%);
            transform-origin: center;
            background-color: maroon;
            color: white;
            border: 2px solid gold;
            border-right: none;
            padding: 15px 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            border-radius: 25px 0 0 25px;
            letter-spacing: 1px;
            text-transform: uppercase;
            z-index: 10;
            box-shadow: 0 4px 15px rgba(128, 0, 0, 0.3);
            transition: all 0.3s ease;
            animation: pulse-border 2s infinite;
        }

        @keyframes pulse-border {
            0% {
                box-shadow: 
                    0 4px 15px rgba(128, 0, 0, 0.3),
                    0 0 0 0 rgba(128, 0, 0, 0.7);
            }
            50% {
                box-shadow: 
                    0 4px 15px rgba(128, 0, 0, 0.3),
                    0 0 0 10px rgba(128, 0, 0, 0.2);
            }
            100% {
                box-shadow: 
                    0 4px 15px rgba(128, 0, 0, 0.3),
                    0 0 0 20px rgba(128, 0, 0, 0);
            }
        }

        .contact-btn:hover {
            background-color: #a0002a;
            transform: translateY(-50%)  scale(1.05);
            animation-play-state: paused;
        }

        .contact-btn:active {
            transform: translateY(-50%)  scale(0.98);
        }
       
        
        
    </style>

<!-- Contact Form Overlay - Hidden by default -->
<div class="form-overlay" id="contactFormOverlay" style="display: none;">
        <div class="form-container">
            <div class="form-inner">
                <button class="close-btn" onclick="closeContactForm()">&times;</button>
                
                <div class="form-header">
                    <h2 class="form-title">Enquiry Form</h2>
                    <p class="form-subtitle">Write Your Enquiry To Us</p>
                </div>

                <div class="alert alert-success" id="contactSuccessAlert"></div>
                <div class="alert alert-error" id="contactErrorAlert"></div>

                <?php echo form_open('contact/send_email', array('id' => 'contactFormMain')); ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="name">Full Name <span class="required">*</span></label>
                            <input type="text" class="form-input" id="name" name="name" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="email">Email <span class="required">*</span></label>
                            <input type="email" class="form-input" id="email" name="email" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="phone">Phone Number <span class="required">*</span></label>
                            <input type="tel" class="form-input" id="phone" name="phone" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="subject">Subject <span class="required">*</span></label>
                            <input type="text" class="form-input" id="subject" name="subject" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="message">Message <span class="required">*</span></label>
                        <textarea class="form-textarea" id="message" name="message" rows="5" required></textarea>
                    </div>

                    <button type="submit" class="form-button" id="contactSubmitBtn">
                        <span class="spinner" id="contactSpinner"></span>
                        <span id="contactButtonText">Submit</span>
                    </button>

                <?php echo form_close(); ?>
            </div>
        </div>
</div>

<script>
    // Function to show contact form
    function showContactForm() {
        document.getElementById('contactFormOverlay').style.display = 'flex';
        document.body.style.overflow = 'hidden'; // Prevent background scrolling
    }

    // Function to close contact form
    function closeContactForm() {
        document.getElementById('contactFormOverlay').style.display = 'none';
        document.body.style.overflow = 'auto'; // Restore background scrolling
    }

    // Handle form submission
    document.getElementById('contactFormMain').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const submitBtn = document.getElementById('contactSubmitBtn');
        const spinner = document.getElementById('contactSpinner');
        const buttonText = document.getElementById('contactButtonText');
        const successAlert = document.getElementById('contactSuccessAlert');
        const errorAlert = document.getElementById('contactErrorAlert');
            
        // Hide alerts
        successAlert.style.display = 'none';
        errorAlert.style.display = 'none';
        
        // Show loading state
        submitBtn.disabled = true;
        spinner.style.display = 'inline-block';
        buttonText.textContent = 'Sending...';
        
        // Create FormData object
        const formData = new FormData(this);
        
        // Send AJAX request
        fetch('<?php echo base_url("contact/send_email"); ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                successAlert.textContent = data.message;
                successAlert.style.display = 'block';
                this.reset(); // Clear form
            } else {
                errorAlert.innerHTML = data.message;
                errorAlert.style.display = 'block';
            }
        })
        .catch(error => {
            errorAlert.textContent = 'An error occurred. Please try again.';
            errorAlert.style.display = 'block';
        })
        .finally(() => {
            // Reset button state
            submitBtn.disabled = false;
            spinner.style.display = 'none';
            buttonText.textContent = 'Send Message';
        });
    });

    // Close form when clicking outside
    document.getElementById('contactFormOverlay').addEventListener('click', function(e) {
        if (e.target === this) {
            closeContactForm();
        }
    });

    // Close form with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeContactForm();
        }
    });
</script>