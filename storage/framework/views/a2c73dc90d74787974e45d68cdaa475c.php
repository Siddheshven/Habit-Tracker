<?php $__env->startSection('title', 'Create Habit — Habit Tracker'); ?>

<?php $__env->startSection('content'); ?>

    <div class="form-card">
        
        <div class="mb-4">
            <a href="<?php echo e(route('habits.index')); ?>" class="text-decoration-none text-muted">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
            <h2 class="fw-bold mt-2">✨ Create New Habit</h2>
            <p class="text-muted">Define a new habit you want to track daily.</p>
        </div>

        
        <div class="card">
            <div class="card-body p-4">
                <form action="<?php echo e(route('habits.store')); ?>" method="POST" id="create-habit-form">
                    <?php echo csrf_field(); ?>

                    
                    <div class="mb-4">
                        <label for="name" class="form-label fw-semibold">
                            <i class="bi bi-tag"></i> Habit Name <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               class="form-control form-control-lg <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               id="name"
                               name="name"
                               value="<?php echo e(old('name')); ?>"
                               placeholder="e.g., Exercise, Read, Meditate"
                               required
                               maxlength="255"
                               autofocus>
                        
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">
                            <i class="bi bi-text-paragraph"></i> Description
                            <span class="text-muted fw-normal">(optional)</span>
                        </label>
                        <textarea class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                  id="description"
                                  name="description"
                                  rows="3"
                                  placeholder="Describe your habit, set goals, or add notes..."
                                  maxlength="1000"><?php echo e(old('description')); ?></textarea>
                        
                        <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <div class="form-text">Maximum 1000 characters.</div>
                    </div>

                    
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-add-habit" id="btn-submit-habit">
                            <i class="bi bi-check-lg"></i> Create Habit
                        </button>
                        <a href="<?php echo e(route('habits.index')); ?>" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\habit-tracker\resources\views/habits/create.blade.php ENDPATH**/ ?>