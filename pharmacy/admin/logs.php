<?php

require_once '../config/Database.php';
require_once '../config/app.php';
require_once '../classes/AuditLog.php';

use Classes\AuditLog;

$title = "Logs";
require_once '../includes/header.php';

$auditObj = new AuditLog();
$logs = $auditObj->getLogs(100);
?>

<div class="card table-custom border-0 border-top border-4 border-dark">
    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">System Activity Audit Trail</h5>
        <div class="small text-muted">Showing last 100 activities</div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="px-4">Timestamp</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Module</th>
                        <th>IP Address</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($logs as $log): ?>
                    <tr>
                        <td class="px-4 small text-muted">
                            <?php echo date('M d, Y - H:i:s', strtotime($log['created_at'])); ?>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($log['full_name']); ?>&background=random" 
                                     class="rounded-circle me-2" width="30" height="30" alt="">
                                <div>
                                    <div class="fw-bold small"><?php echo $log['full_name']; ?></div>
                                    <div class="text-primary" style="font-size: 0.7rem;"><?php echo $log['role_name']; ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border px-2">
                                <?php echo $log['action']; ?>
                            </span>
                        </td>
                        <td><span class="small fw-bold text-uppercase text-muted"><?php echo $log['module']; ?></span></td>
                        <td class="small font-monospace"><?php echo $log['ip_address']; ?></td>
                        <td class="small"><?php echo $log['description']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
