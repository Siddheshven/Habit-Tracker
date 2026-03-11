<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Habit Tracker — Track your daily habits and build streaks.">

    <title><?php echo $__env->yieldContent('title', 'Habit Tracker'); ?></title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
          crossorigin="anonymous">

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    
    <style>
        /* ===== Global Styles ===== */
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* ===== Navbar ===== */
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
            letter-spacing: 0.5px;
        }

        /* ===== Cards ===== */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
        }

        /* ===== Streak Badge ===== */
        .streak-badge {
            font-size: 1.1rem;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 20px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: #fff;
        }
        .streak-badge.zero {
            background: #e0e0e0;
            color: #888;
        }

        /* ===== Buttons ===== */
        .btn-complete {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 8px;
            padding: 8px 18px;
            transition: all 0.2s ease;
        }
        .btn-complete:hover {
            transform: scale(1.05);
            box-shadow: 0 3px 12px rgba(17, 153, 142, 0.4);
            color: #fff;
        }
        .btn-undo {
            background: linear-gradient(135deg, #a8a8a8 0%, #c0c0c0 100%);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 8px;
            padding: 8px 18px;
            transition: all 0.2s ease;
        }
        .btn-undo:hover {
            transform: scale(1.05);
            box-shadow: 0 3px 12px rgba(150, 150, 150, 0.4);
            color: #fff;
        }

        .btn-add-habit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 8px;
            padding: 10px 24px;
            font-size: 1rem;
            transition: all 0.2s ease;
        }
        .btn-add-habit:hover {
            transform: scale(1.05);
            box-shadow: 0 3px 12px rgba(102, 126, 234, 0.4);
            color: #fff;
        }

        /* ===== Completed state ===== */
        .habit-completed {
            border-left: 4px solid #38ef7d;
        }

        /* ===== Empty State ===== */
        .empty-state {
            padding: 60px 20px;
            text-align: center;
            color: #888;
        }
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 16px;
            color: #c0c0c0;
        }

        /* ===== Form Styles ===== */
        .form-card {
            max-width: 600px;
            margin: 0 auto;
        }

        /* ===== Footer ===== */
        footer {
            color: #888;
            font-size: 0.9rem;
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

    
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="<?php echo e(route('habits.index')); ?>">
                <i class="bi bi-lightning-charge-fill"></i> Habit Tracker
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white" href="<?php echo e(route('habits.create')); ?>">
                    <i class="bi bi-plus-circle"></i> Add Habit
                </a>
            </div>
        </div>
    </nav>

    
    <div class="container">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    </div>

    
    <main class="container mb-5">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <footer class="text-center py-3">
        <p>&copy; <?php echo e(date('Y')); ?> Habit Tracker &mdash; Built with Laravel 11</p>
    </footer>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
            crossorigin="anonymous"></script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\wamp64\www\habit-tracker\resources\views/layouts/app.blade.php ENDPATH**/ ?>