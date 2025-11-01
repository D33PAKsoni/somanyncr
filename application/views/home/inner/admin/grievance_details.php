

<div class="container-fluid">
    <div class="row">
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Grievance Details</h1>
            </div>
            
            <?php if($grievance): ?>
            <div class="card">
                <div class="card-header">
                    <h3><?php echo htmlspecialchars($grievance->student_name); ?>'s Grievance</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Student ID:</strong> 
                            <?php echo htmlspecialchars($grievance->student_id); ?>
                        </div>
                        <div class="col-md-6">
                            <strong>Department:</strong> 
                            <?php echo htmlspecialchars($grievance->department); ?>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <strong>Grievance Type:</strong> 
                            <?php echo htmlspecialchars($grievance->grievance_type); ?>
                        </div>
                        <div class="col-md-6">
                            <strong>Submitted Date:</strong> 
                            <?php echo date('d M Y H:i', strtotime($grievance->submitted_date)); ?>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <strong>Contact Email:</strong> 
                            <?php echo htmlspecialchars($grievance->contact_email); ?>
                        </div>
                        <div class="col-md-6">
                            <strong>Contact Phone:</strong> 
                            <?php echo htmlspecialchars($grievance->contact_phone); ?>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <strong>Description:</strong>
                            <p><?php echo htmlspecialchars($grievance->description); ?></p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <strong>Status:</strong> 
                            <?php 
                            $status_class = '';
                            switch($grievance->status) {
                                case 'Pending': $status_class = 'text-warning'; break;
                                case 'Resolved': $status_class = 'text-success'; break;
                                case 'Rejected': $status_class = 'text-danger'; break;
                            }
                            ?>
                            <span class="<?php echo $status_class; ?>">
                                <?php echo $grievance->status; ?>
                            </span>
                        </div>
                        <?php if($grievance->status != 'Pending'): ?>
                        <div class="col-md-6">
                            <strong>Resolved Date:</strong> 
                            <?php echo $grievance->resolved_date ? 
                                date('d M Y H:i', strtotime($grievance->resolved_date)) : 
                                'N/A'; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php if($grievance->status == 'Resolved' || $grievance->status == 'Rejected'): ?>
                    <div class="row mt-3">
                        <div class="col-12">
                            <strong>Resolution Details:</strong>
                            <p><?php echo htmlspecialchars($grievance->resolution_details); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer">
                    <a href="<?php echo site_url('grievance'); ?>" class="btn btn-secondary">Back to List</a>
                </div>
            </div>
            <?php else: ?>
                <div class="alert alert-danger">Grievance not found.</div>
            <?php endif; ?>
        </main>
    </div>
</div>
