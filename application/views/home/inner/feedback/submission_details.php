 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grievance Status Portal</title>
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
        

        
        /*body {*/
        /*    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;*/
        /*    background-color: #f5f5f5;*/
        /*    margin: 0px;*/
        /*    padding: 20px;*/
        /*    color: var(--dark);*/
        /*    transition: all 0.3s ease;*/
        /*}*/
        
        *{
            margin:0px;
             box-sizing:border-box;
        }
        .grievance-container {
            max-width: 1000px;
            margin: 40px auto;
            animation: fadeIn 0.8s ease-in-out;
            
            
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;

            padding: 20px;
            color: var(--dark);
            transition: all 0.3s ease;
        }
        
        .grievance-wrapper {
            display: flex;
            justify-content: center;
        }
        
        .grievance-card {
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            background: white;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .grievance-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }
        
        .grievance-header {
            background: linear-gradient(135deg, var(--deep-red) 0%, var(--deep-red-light) 100%);
            color: white;
            padding: 20px 25px;
            border-bottom: 4px solid var(--gold);
        }
        
        .grievance-header h3 {
            margin: 0;
            font-size: 1.8rem;
            font-weight: 600;
            animation: slideInRight 0.5s ease-out;
        }
        
        .grievance-body {
            padding: 25px;
        }
        
        .status-container {
            border: 1px solid var(--grey);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
            background: rgba(255, 255, 255, 0.7);
            transition: all 0.3s ease;
            animation: fadeInUp 0.6s ease-out;
            display: flex;
            align-items: center;
        }
        
        .status-container:hover {
            transform: scale(1.01);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .status-label {
            font-weight: 600;
            font-size: 1.1rem;
            margin-right: 15px;
        }
        
        .status-value {
            margin-left: auto;
        }
        
        .status-badge {
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 500;
            display: inline-block;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
            animation: pulse 2s infinite;
        }
        
        .status-pending {
            background-color: var(--gold);
            color: var(--dark);
        }
        
        .status-resolved {
            background-color: #2e7d32;
            color: white;
        }
        
        .status-rejected {
            background-color: var(--deep-red);
            color: white;
        }
        
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            animation: fadeInUp 0.8s ease-out;
        }
        
        .details-table tr {
            transition: background-color 0.2s;
            border-bottom: 1px solid var(--grey);
        }
        
        .details-table tr:hover {
            background-color: rgba(211, 175, 53, 0.05);
        }
        
        .details-table th {
            text-align: left;
            padding: 15px;
            background-color: rgba(129, 0, 0, 0.05);
            color: var(--deep-red);
            font-weight: 600;
            width: 30%;
        }
        
        .details-table td {
            padding: 15px;
            vertical-align: top;
        }
        
        .action-buttons {
            margin-top: 30px;
            display: flex;
            gap: 15px;
            animation: fadeInUp 1s ease-out;
        }
        
        .btn {
            padding: 12px 22px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-check {
            background-color: var(--grey);
            color: var(--dark);
        }
        
        .btn-check:hover {
            background-color: #d0d0d0;
            transform: translateY(-2px);
        }
        
        .btn-submit {
            background-color: var(--deep-red);
            color: white;
            box-shadow: 0 4px 15px rgba(129, 0, 0, 0.2);
        }
        
        .btn-submit:hover {
            background-color: var(--deep-red-light);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(129, 0, 0, 0.25);
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(211, 175, 53, 0.4);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(211, 175, 53, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(211, 175, 53, 0);
            }
        }
        
        /* Responsive styles */
        @media (max-width: 768px) {
            .grievance-wrapper {
                padding: 0 15px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .status-container {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .status-value {
                margin-left: 0;
                margin-top: 10px;
            }
        }
    </style>
    <link rel=stylesheet href="<?= base_url('public/home/')?>assets/css/componentscss/header1.css">
    <link rel=stylesheet href="<?= base_url('public/home/')?>assets/css/componentscss/footer.css"> 
</head>
<body>
    <?php $this->load->view('home/inner/components/header1.php'); ?>  
   
   


<div class="grievance-container">
    <div class="grievance-wrapper">
        <div class="grievance-card">
            <div class="grievance-header">
                <h3>Submission Details</h3>
            </div>
            <div class="grievance-body">
                <?php if (isset($submission) && !empty($submission)): ?>
                    <div class="status-container">
                        <span class="status-label">Status:</span>
                        <div class="status-value">
                            <span class="status-badge <?php echo $submission['status'] == 'Resolved' || $submission['status'] == 'Closed' ? 'status-resolved' : ($submission['status'] == 'In Review' ? 'status-pending' : 'status-pending'); ?>">
                                <?php echo $submission['status']; ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="grievance-card">
                        <div class="grievance-header" style="background: rgba(129, 0, 0, 0.05); color: var(--deep-red);">
                            <h3>Reference: <?php echo $submission['reference_number']; ?></h3>
                        </div>
                        <div class="grievance-body">
                            <table class="details-table">
                                <tr>
                                    <th>Submitted By:</th>
                                    <td><?php echo $submission['full_name']; ?></td>
                                </tr>
                                <tr>
                                    <th>User Type:</th>
                                    <td><?php echo $submission['user_type']; ?></td>
                                </tr>
                                
                                <?php if ($submission['user_type'] == 'Student' && !empty($submission['department'])): ?>
                                <tr>
                                    <th>Department:</th>
                                    <td><?php echo $submission['department']; ?></td>
                                </tr>
                                <?php endif; ?>
                                
                                <?php if ($submission['user_type'] == 'Staff'): ?>
                                    <?php if (!empty($submission['staff_department'])): ?>
                                    <tr>
                                        <th>Department:</th>
                                        <td><?php echo $submission['staff_department']; ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <?php if (!empty($submission['designation'])): ?>
                                    <tr>
                                        <th>Designation:</th>
                                        <td><?php echo $submission['designation']; ?></td>
                                    </tr>
                                    <?php endif; ?>
                                <?php endif; ?>
                                
                                <?php if ($submission['user_type'] == 'Parent' && !empty($submission['student_name'])): ?>
                                <tr>
                                    <th>Student's Name:</th>
                                    <td><?php echo $submission['student_name']; ?></td>
                                </tr>
                                <?php endif; ?>
                                
                                <tr>
                                    <th>Submission Type:</th>
                                    <td><?php echo $submission['submission_type']; ?></td>
                                </tr>
                                
                                <?php if ($submission['submission_type'] == 'Grievance' && !empty($submission['grievance_type'])): ?>
                                <tr>
                                    <th>Grievance Category:</th>
                                    <td><?php echo $submission['grievance_type']; ?></td>
                                </tr>
                                <?php endif; ?>
                                
                                <?php if ($submission['submission_type'] == 'Feedback' && !empty($submission['feedback_type'])): ?>
                                <tr>
                                    <th>Feedback Category:</th>
                                    <td><?php echo $submission['feedback_type']; ?></td>
                                </tr>
                                <?php endif; ?>
                                
                                <?php if ($submission['submission_type'] == 'Suggestion' && !empty($submission['suggestion_type'])): ?>
                                <tr>
                                    <th>Suggestion Category:</th>
                                    <td><?php echo $submission['suggestion_type']; ?></td>
                                </tr>
                                <?php endif; ?>
                                
                                <tr>
                                    <th>Submission Date:</th>
                                    <td><?php echo date('F j, Y, g:i a', strtotime($submission['submission_date'])); ?></td>
                                </tr>
                                
                                <?php if (!empty($submission['last_updated']) && $submission['submission_date'] != $submission['last_updated']): ?>
                                <tr>
                                    <th>Last Updated:</th>
                                    <td><?php echo date('F j, Y, g:i a', strtotime($submission['last_updated'])); ?></td>
                                </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                    
                    <div class="grievance-card" style="margin-top: 25px;">
                        <div class="grievance-header" style="background: rgba(129, 0, 0, 0.05); color: var(--deep-red);">
                            <h3>Description</h3>
                        </div>
                        <div class="grievance-body">
                            <div style="background-color: var(--light); padding: 15px; border-radius: 8px;">
                                <?php echo nl2br(htmlspecialchars($submission['description'])); ?>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (!empty($submission['response'])): ?>
                    <div class="grievance-card" style="margin-top: 25px;">
                        <div class="grievance-header" style="background: rgba(129, 0, 0, 0.05); color: var(--deep-red);">
                            <h3>Response</h3>
                        </div>
                        <div class="grievance-body">
                            <div style="background-color: var(--light); padding: 15px; border-radius: 8px;">
                                <?php echo nl2br(htmlspecialchars($submission['response'])); ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="action-buttons">
                        <a href="<?php echo site_url('feedback/track'); ?>" class="btn btn-check">Back to Tracking</a>
                        <a href="<?php echo site_url('feedback'); ?>" class="btn btn-submit">Submit Another</a>
                    </div>
                <?php else: ?>
                    <div style="padding: 15px; background-color: var(--deep-red-light); color: white; border-radius: 8px; margin-bottom: 20px;">
                        <p>No submission found with the provided reference number.</p>
                    </div>
                    <div class="action-buttons">
                        <a href="<?php echo site_url('feedback/track'); ?>" class="btn btn-check">Back to Tracking</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view('home/inner/components/footer.php'); ?>
    <script src="<?= base_url('public/home/')?>assets/js/navbar.js"></script>
    </body>
    </html>