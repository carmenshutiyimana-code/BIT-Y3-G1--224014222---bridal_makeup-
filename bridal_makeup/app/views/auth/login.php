<section class="form-card"><h1>Welcome back</h1>
<?php if ($errors): ?><div class="errors"><ul><?php foreach ($errors as $error): ?><li><?php echo e($error); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
<label>Email<input name="email" type="email" required value="<?php echo e(isset($_POST['email']) ? $_POST['email'] : ''); ?>"></label>
<label>Password<input name="password" type="password" required></label><button type="submit">Login</button></form></section>
