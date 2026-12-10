<section><h1>Administration — <?php echo e(ucfirst($entity)); ?></h1>
<nav class="admin-nav"><?php foreach (array('artists','services','users','bookings') as $section): ?><a href="?page=admin&entity=<?php echo e($section); ?>"><?php echo e(ucfirst($section)); ?></a><?php endforeach; ?></nav>
<?php if ($errors): ?><div class="errors"><ul><?php foreach ($errors as $error): ?><li><?php echo e($error); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="table-wrap"><table><thead><tr><?php foreach ($rows ? array_keys($rows[0]) : array() as $column): ?><th><?php echo e($column); ?></th><?php endforeach; ?><th>Actions</th></tr></thead>
<tbody><?php foreach ($rows as $row): ?><tr><?php foreach ($row as $value): ?><td><?php echo e($value); ?></td><?php endforeach; ?>
<td><form method="post" class="inline"><input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?php echo e(reset($row)); ?>"><button class="danger" onclick="return confirm('Delete this record?')">Delete</button></form></td></tr><?php endforeach; ?></tbody></table></div>
<h2>Add / update record</h2><form method="post" class="form-grid"><input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
<input type="hidden" name="action" value="create">
<?php if ($entity === 'artists'): ?>
<label>Artist name<input name="full_name" required></label><label>Phone<input name="phone" required></label><label>Portfolio URL<input name="portfolio_url" type="url"></label><label>Rate<input name="rate" type="number" step=".01" min="0" required></label>
<?php elseif ($entity === 'services'): ?>
<label>Service name<input name="name" required></label><label>Price<input name="price" type="number" step=".01" min="0" required></label><label>Duration (minutes)<input name="duration_minutes" type="number" min="1" required></label>
<?php elseif ($entity === 'users'): ?>
<label>Username<input name="username" required></label><label>Email<input name="email" type="email" required></label><label>Password (8+ characters)<input name="password" type="password" minlength="8" required></label><label>Role<select name="role"><option>client</option><option>artist</option><option>admin</option></select></label>
<?php else: ?>
<label>User ID<input name="user_id" type="number" min="1" required></label><label>Client name<input name="client_name" required></label><label>Client phone<input name="client_phone" required></label><label>Artist ID<input name="artist_id" type="number" min="1" required></label><label>Service ID<input name="service_id" type="number" min="1" required></label><label>Event date<input name="event_date" type="date" required></label><label>Status<select name="status"><option>pending</option><option>confirmed</option><option>completed</option><option>cancelled</option></select></label>
<?php endif; ?><button type="submit">Save record</button></form></section>
