<?php $__env->startSection('title', 'Dashboard — Habit Tracker'); ?>

<?php $__env->startSection('content'); ?>

    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">📋 My Habits</h1>
            <p class="text-muted mb-0">Track your daily habits and build streaks!</p>
        </div>
        <a href="<?php echo e(route('habits.create')); ?>" class="btn btn-add-habit" id="btn-add-habit">
            <i class="bi bi-plus-lg"></i> Add New Habit
        </a>
    </div>

    
    <?php if($habits->count() > 0): ?>
        <div class="row g-4">
            <?php $__currentLoopData = $habits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $habit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 <?php echo e($habit->completed_today ? 'habit-completed' : ''); ?>" id="habit-card-<?php echo e($habit->id); ?>">
                        <div class="card-body d-flex flex-column">

                            
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="card-title fw-bold mb-0">
                                    <?php if($habit->completed_today): ?>
                                        <i class="bi bi-check-circle-fill text-success"></i>
                                    <?php else: ?>
                                        <i class="bi bi-circle text-muted"></i>
                                    <?php endif; ?>
                                    <?php echo e($habit->name); ?>

                                </h5>
                                <span class="streak-badge <?php echo e($habit->streak === 0 ? 'zero' : ''); ?>">
                                    🔥 <?php echo e($habit->streak); ?>

                                </span>
                            </div>

                            
                            <?php if($habit->description): ?>
                                <p class="card-text text-muted flex-grow-1">
                                    <?php echo e(Str::limit($habit->description, 100)); ?>

                                </p>
                            <?php else: ?>
                                <p class="card-text text-muted flex-grow-1 fst-italic">
                                    No description added.
                                </p>
                            <?php endif; ?>

                            
                            <div class="mt-auto pt-3 border-top">
                                <div class="d-flex justify-content-between align-items-center">

                                    
                                    <form action="<?php echo e(route('habits.complete', $habit)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php if($habit->completed_today): ?>
                                            <button type="submit" class="btn btn-undo btn-sm" id="btn-undo-<?php echo e($habit->id); ?>"
                                                    title="Undo today's completion">
                                                <i class="bi bi-arrow-counterclockwise"></i> Undo
                                            </button>
                                        <?php else: ?>
                                            <button type="submit" class="btn btn-complete btn-sm" id="btn-complete-<?php echo e($habit->id); ?>"
                                                    title="Mark as complete for today">
                                                <i class="bi bi-check-lg"></i> Complete
                                            </button>
                                        <?php endif; ?>
                                    </form>

                                    
                                    <div class="d-flex gap-2">
                                        <a href="<?php echo e(route('habits.edit', $habit)); ?>"
                                           class="btn btn-outline-primary btn-sm" id="btn-edit-<?php echo e($habit->id); ?>"
                                           title="Edit habit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="<?php echo e(route('habits.destroy', $habit)); ?>" method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this habit? All logs will be lost.')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-outline-danger btn-sm" id="btn-delete-<?php echo e($habit->id); ?>"
                                                    title="Delete habit">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php else: ?>
        
        <div class="card">
            <div class="empty-state">
                <i class="bi bi-journal-plus d-block"></i>
                <h4 class="fw-bold">No habits yet!</h4>
                <p class="mb-3">Start building great habits by adding your first one.</p>
                <a href="<?php echo e(route('habits.create')); ?>" class="btn btn-add-habit">
                    <i class="bi bi-plus-lg"></i> Create Your First Habit
                </a>
            </div>
        </div>
    <?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\habit-tracker\resources\views/habits/index.blade.php ENDPATH**/ ?>