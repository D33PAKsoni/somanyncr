

<div class="container-fluid">
    <div class="row">

        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Grievance Records</h1>
            </div>
            
            <!-- Filter Form -->
            <div class="row mb-3">
                <div class="col-md-12">
                    <form action="<?php echo site_url('grievance/filter'); ?>" method="post" class="form-inline">
                        <select name="status" class="form-control mr-2">
                            <option value="">All Statuses</option>
                            <option value="Pending">Pending</option>
                            <option value="Resolved">Resolved</option>
                            <option value="Rejected">Rejected</option>
                        </select>
                        <select name="department" class="form-control mr-2">
                            <option value="">All Departments</option>
                            <!-- Dynamically populate departments if possible -->
                        </select>
                        <button type="submit" class="btn btn-primary">Filter</button>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student Name</th>
                            <th>Department</th>
                            <th>Grievance Type</th>
                            <th>Submitted Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($grievances)): ?>
                            <?php foreach ($grievances as $grievance): ?>
                            <tr>
                                <td><?php echo $grievance->id; ?></td>
                                <td><?php echo htmlspecialchars($grievance->student_name); ?></td>
                                <td><?php echo htmlspecialchars($grievance->department); ?></td>
                                <td><?php echo htmlspecialchars($grievance->grievance_type); ?></td>
                                <td><?php echo date('d M Y H:i', strtotime($grievance->submitted_date)); ?></td>
                                <td>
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
                                </td>
                                <td>
                                    <a href="<?php echo site_url('grievance/view_details/' . $grievance->id); ?>" 
                                       class="btn btn-sm btn-info">View Details</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">No grievances found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>
