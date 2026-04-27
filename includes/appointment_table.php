<?php if (empty($display_apps)): ?>
    <div style="text-align: center; padding: 40px; color: var(--text-muted);">
        <i class="fas fa-calendar-times" style="font-size: 40px; margin-bottom: 10px;"></i>
        <p>No appointments found.</p>
    </div>
<?php else: ?>
    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Schedule</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($display_apps as $a): 
                    $priority_class = 'priority-' . ($a['priority'] ?? 'normal');
                    $is_fav = in_array($a['patient_id'], $favorites);
                    $is_completed = ($a['status'] ?? 'scheduled') === 'completed';
                    $is_cancelled = ($a['status'] ?? 'scheduled') === 'cancelled';
                ?>
                <tr class="<?php echo $priority_class; ?>">
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <form method="POST" class="action-form">
                                <input type="hidden" name="patient_id" value="<?php echo $a['patient_id']; ?>">
                                <button type="submit" name="action" value="toggle_favorite" style="background:none; border:none; cursor:pointer;" title="Toggle Favorite">
                                    <i class="fas fa-star <?php echo $is_fav ? 'fav-active' : ''; ?>" style="color: #ddd;"></i>
                                </button>
                            </form>
                            <div>
                                <div style="font-weight: 600;"><?php echo htmlspecialchars($a['patient_name']); ?></div>
                                <div style="font-size: 11px; color: var(--text-muted);">ID: <?php echo $a['patient_id']; ?></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="font-size: 13px; font-weight: 500;"><?php echo date('M d, Y', strtotime($a['datetime'])); ?></div>
                        <div style="font-size: 11px; color: var(--text-muted);"><?php echo date('h:i A', strtotime($a['datetime'])); ?></div>
                    </td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="appointment_id" value="<?php echo $a['id']; ?>">
                            <select name="priority" onchange="this.form.submit()" style="padding: 4px 8px; border-radius: 5px; font-size: 12px; border: 1px solid #ddd; background: #fff;">
                                <option value="normal" <?php echo ($a['priority'] ?? '') === 'normal' ? 'selected' : ''; ?>>Normal</option>
                                <option value="urgent" <?php echo ($a['priority'] ?? '') === 'urgent' ? 'selected' : ''; ?>>Urgent</option>
                                <option value="critical" <?php echo ($a['priority'] ?? '') === 'critical' ? 'selected' : ''; ?>>Critical</option>
                            </select>
                            <input type="hidden" name="action" value="set_priority">
                        </form>
                    </td>
                    <td>
                        <span class="badge <?php echo $is_completed ? 'badge-approved' : ($is_cancelled ? 'badge-pending' : 'badge-approved'); ?>" style="<?php echo $is_cancelled ? 'background:#FEE2E2; color:#991B1B;' : ($is_completed ? 'background:#DCFCE7; color:#166534;' : 'background:#DBEAFE; color:#1E40AF;'); ?>">
                            <?php echo ucfirst($a['status'] ?? 'scheduled'); ?>
                        </span>
                    </td>
                    <td>
                        <div class="actions">
                            <?php if (!$is_completed && !$is_cancelled): ?>
                                <form method="POST">
                                    <input type="hidden" name="room" value="<?php echo $a['room']; ?>">
                                    <button type="submit" name="action" value="join_call" class="btn btn-accent" style="padding: 6px 12px; font-size: 12px;"><i class="fas fa-video"></i></button>
                                </form>
                                <form method="POST">
                                    <input type="hidden" name="appointment_id" value="<?php echo $a['id']; ?>">
                                    <button type="submit" name="action" value="mark_completed" class="btn btn-success" style="padding: 6px 12px; font-size: 12px;"><i class="fas fa-check"></i></button>
                                </form>
                            <?php endif; ?>
                            <button onclick="let el = document.getElementById('details_<?php echo $a['id']; ?>'); el.style.display = (el.style.display === 'none' ? 'table-row' : 'none')" class="btn" style="padding: 6px 12px; font-size: 12px; background: #E5E7EB; color: #374151;"><i class="fas fa-chevron-down"></i></button>
                        </div>
                    </td>
                </tr>
                <tr id="details_<?php echo $a['id']; ?>" class="details-row" style="display: none;">
                    <td colspan="5">
                        <div class="details-container">
                            <div style="border-right: 1px solid #e5e7eb; padding-right: 20px;">
                                <h4 style="font-size: 14px; margin-bottom: 10px;">Prescription Upload</h4>
                                <form method="POST" enctype="multipart/form-data" class="card" style="box-shadow: none; border: 1px solid #E5E7EB; padding: 15px; background: #fff;">
                                    <input type="hidden" name="patient_name" value="<?php echo htmlspecialchars($a['patient_name']); ?>">
                                    <input type="hidden" name="patient_id" value="<?php echo $a['patient_id']; ?>">
                                    <input type="file" name="prescription" required style="margin-bottom: 10px; font-size: 12px;" accept=".pdf,.jpg,.jpeg,.png">
                                    <button type="submit" name="action" value="upload_prescription" class="btn btn-primary" style="padding: 8px 15px; font-size: 12px; width: 100%;">Upload Rx</button>
                                </form>

                                <h4 style="font-size: 14px; margin-top: 20px; margin-bottom: 10px;">Medical Report Upload</h4>
                                <form method="POST" enctype="multipart/form-data" class="card" style="box-shadow: none; border: 1px solid #E5E7EB; padding: 15px; background: #fff;">
                                    <input type="hidden" name="patient_name" value="<?php echo htmlspecialchars($a['patient_name']); ?>">
                                    <input type="hidden" name="patient_id" value="<?php echo $a['patient_id']; ?>">
                                    <input type="file" name="report" required style="margin-bottom: 10px; font-size: 12px;" accept=".pdf,.jpg,.jpeg,.png">
                                    <button type="submit" name="action" value="upload_report" class="btn btn-accent" style="padding: 8px 15px; font-size: 12px; width: 100%;">Upload Report</button>
                                </form>

                                <h4 style="font-size: 14px; margin-top: 20px; margin-bottom: 10px;">Reschedule</h4>
                                <form method="POST" style="display: flex; gap: 5px;">
                                    <input type="hidden" name="appointment_id" value="<?php echo $a['id']; ?>">
                                    <input type="datetime-local" name="datetime" value="<?php echo date('Y-m-d\TH:i', strtotime($a['datetime'])); ?>" class="reschedule-input">
                                    <button type="submit" name="action" value="reschedule" class="btn btn-accent" style="padding: 5px 10px; font-size: 12px; width: auto;">Save</button>
                                </form>
                            </div>
                            <div>
                                <h4 style="font-size: 14px; margin-bottom: 10px; display: flex; justify-content: space-between;">
                                    Diagnosis Notes
                                    <form method="POST" class="action-form">
                                        <input type="hidden" name="appointment_id" value="<?php echo $a['id']; ?>">
                                        <button type="submit" name="action" value="toggle_follow_up" class="btn <?php echo ($a['follow_up'] ?? false) ? 'btn-warning' : 'btn-outline'; ?>" style="font-size: 10px; padding: 4px 8px; background:<?php echo ($a['follow_up'] ?? false) ? '#F59E0B' : '#eee'; ?>; color:<?php echo ($a['follow_up'] ?? false) ? 'white' : '#666'; ?>;">
                                            <i class="fas fa-flag"></i> Follow-up
                                        </button>
                                    </form>
                                </h4>
                                <form method="POST">
                                    <input type="hidden" name="appointment_id" value="<?php echo $a['id']; ?>">
                                    <textarea name="diagnosis" class="diagnosis-area" placeholder="Enter diagnosis and notes..."><?php echo htmlspecialchars($a['diagnosis'] ?? ''); ?></textarea>
                                    <button type="submit" name="action" value="save_diagnosis" class="btn btn-primary" style="margin-top: 10px; padding: 8px 20px; font-size: 12px; width: auto; float: right;">Save Notes</button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
