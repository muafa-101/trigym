<!DOCTYPE html>
<html lang="id" class="scroll-smooth scroll-pt-24">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($pageTitle ?? 'TRIGYM'); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Asap:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="<?php echo e(asset('src/output.css')); ?>" rel="stylesheet">

    <style>
        body { font-family: 'Asap', sans-serif; }
        .font-display { font-family: 'Anton', 'Impact', sans-serif; font-weight: 400; letter-spacing: 0.2px; }
        body {
            background-color: #C9EFFA;
            background-image: url('<?php echo e(asset('assets/BACKGROUND.png')); ?>');
            background-size: 100% auto;
            background-position: top center;
            background-repeat: no-repeat;
        }
        summary::-webkit-details-marker { display: none; }
    </style>
</head>
<body class="<?php echo e(trim('text-black leading-relaxed antialiased ' . ($bodyClass ?? ''))); ?>">

<?php echo $__env->make('partials.header-' . ($header ?? 'home'), array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php echo $__env->yieldContent('content'); ?>

<?php echo $__env->make('partials.footer-' . ($footer ?? 'legal'), array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php if(!empty($script)): ?>
    <?php echo $__env->make('partials.scripts.' . $script, array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php endif; ?>
</body>
</html>
<?php /**PATH D:\ADIT\MAK AKU KULIAH\SMT 5\pemweb\MATERI\trigym\resources\views/layouts/main.blade.php ENDPATH**/ ?>