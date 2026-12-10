<section class="form-card"><h1>Request a booking</h1>
<?php if ($errors): ?><div class="errors"><ul><?php foreach ($errors as $error): ?><li><?php echo e($error); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
<label>Client name<input name="client_name" minlength="2" maxlength="100" required></label>
<label>Phone<input name="client_phone" required></label>
<label>Artist<select name="artist_id" required><option value="">Choose artist</option><?php foreach ($artists as $artist): ?><option value="<?php echo e($artist['artist_id']); ?>"><?php echo e($artist['full_name']); ?></option><?php endforeach; ?></select></label>
<label>Service<select name="service_id" required><option value="">Choose service</option><?php foreach ($services as $service): ?><option value="<?php echo e($service['service_id']); ?>"><?php echo e($service['name']); ?> — <?php echo number_format($service['price'],2); ?> RWF</option><?php endforeach; ?></select></label>
<label>Event date<input name="event_date" type="date" min="<?php echo date('Y-m-d'); ?>" required></label>
<button type="submit">Submit booking</button></form></section>
