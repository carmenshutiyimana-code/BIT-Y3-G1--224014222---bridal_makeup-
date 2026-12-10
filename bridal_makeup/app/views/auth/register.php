<section class="form-card"><h1>Create account</h1>
<?php if ($errors): ?><div class="errors"><ul><?php foreach ($errors as $error): ?><li><?php echo e($error); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
<label>Username<input name="username" minlength="2" maxlength="80" required value="<?php echo e(isset($_POST['username']) ? $_POST['username'] : ''); ?>"></label>
<label>Email<input name="email" type="email" maxlength="190" required value="<?php echo e(isset($_POST['email']) ? $_POST['email'] : ''); ?>"></label>
<label>Password<input name="password" type="password" minlength="8" required></label>
<button type="submit">Register</button></form></section>
