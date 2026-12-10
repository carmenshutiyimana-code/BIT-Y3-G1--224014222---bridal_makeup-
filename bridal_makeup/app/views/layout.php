<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bridal Makeup Booking</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<header class="site-header"><a class="brand" href="?page=home">Bridal Elegance</a>
<nav><a href="?page=home">Services</a>
<?php $user = current_user(); if ($user): ?>
<a href="?page=book">Book now</a><a href="?page=bookings">My bookings</a>
<?php if ($user['role'] === 'admin'): ?><a href="?page=admin">Admin</a><?php endif; ?>
<form method="post" action="?page=logout" class="inline"><input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>"><button class="link-button" type="submit">Logout</button></form>
<?php else: ?><a href="?page=login">Login</a><a class="button" href="?page=register">Register</a><?php endif; ?>
</nav></header>
<main><?php if ($flash): ?><div class="flash <?php echo e($flash['type']); ?>"><?php echo e($flash['message']); ?></div><?php endif; echo $content; ?></main>
<footer>&copy; <?php echo date('Y'); ?> Bridal Elegance</footer>
<script src="assets/js/app.js"></script>
</body></html>
