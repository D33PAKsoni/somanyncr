<div class="tabs">
            <a href="<?php echo base_url('dashboard/grievances'); ?>" class="tab <?php echo ($active_tab == 'grievances') ? 'active' : ''; ?>">Grievances</a>
            <a href="<?php echo base_url('dashboard/feedbacks'); ?>" class="tab <?php echo ($active_tab == 'feedbacks') ? 'active' : ''; ?>">Feedback</a>
            <a href="<?php echo base_url('dashboard/suggestions'); ?>" class="tab <?php echo ($active_tab == 'suggestions') ? 'active' : ''; ?>">Suggestions</a>
        </div>
        
        <div class="content">
            <div class="responsive-table">
                <?php if ($active_tab == 'grievances' && isset($grievances)): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Full Name</th>
                                <th>User Type</th>
                                <th>Department</th>
                                <th>Grievance Type</th>
                                <th>Description</th>
                                <th>Email</th>
                                <th>Phone</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($grievances)): ?>
                                <tr>
                                    <td colspan="8">No grievances found</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($grievances as $item): ?>
                                    <tr>
                                        <td><?php echo $item->id; ?></td>
                                        <td><?php echo $item->full_name; ?></td>
                                        <td><?php echo $item->user_type; ?></td>
                                        <td><?php echo $item->department; ?></td>
                                        <td><?php echo $item->grievance_type; ?></td>
                                        <td class="description-cell"><?php echo $item->description; ?></td>
                                        <td><?php echo $item->contact_email; ?></td>
                                        <td><?php echo $item->contact_phone; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    
                <?php elseif ($active_tab == 'feedbacks' && isset($feedbacks)): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Full Name</th>
                                <th>User Type</th>
                                <th>Department</th>
                                <th>Feedback Type</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($feedbacks)): ?>
                                <tr>
                                    <td colspan="6">No feedback found</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($feedbacks as $item): ?>
                                    <tr>
                                        <td><?php echo $item->id; ?></td>
                                        <td><?php echo $item->full_name; ?></td>
                                        <td><?php echo $item->user_type; ?></td>
                                        <td><?php echo $item->department; ?></td>
                                        <td><?php echo $item->feedback_type; ?></td>
                                        <td class="description-cell"><?php echo $item->description; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    
                <?php elseif ($active_tab == 'suggestions' && isset($suggestions)): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Full Name</th>
                                <th>User Type</th>
                                <th>Department</th>
                                <th>Suggestion Type</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($suggestions)): ?>
                                <tr>
                                    <td colspan="6">No suggestions found</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($suggestions as $item): ?>
                                    <tr>
                                        <td><?php echo $item->id; ?></td>
                                        <td><?php echo $item->full_name; ?></td>
                                        <td><?php echo $item->user_type; ?></td>
                                        <td><?php echo $item->department; ?></td>
                                        <td><?php echo $item->suggestion_type; ?></td>
                                        <td class="description-cell"><?php echo $item->description; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
            
            <?php echo $pagination; ?>
        </div>





















