<?php ($views = (int) ($media->views_count ?? 0)); ?>
<span class="<?php echo e($class ?? ''); ?>" title="Reproducciones del vídeo">
    <span aria-hidden="true">👁</span>
    <span data-story-view-count="<?php echo e($media->id); ?>"><?php echo e(number_format($views, 0, ',', '.')); ?> <?php echo e($views === 1 ? 'reproducción' : 'reproducciones'); ?></span>
</span>
<?php /**PATH C:\Users\Alberto Martín\Google Drive\PHP\Git Alberto\SVAclubsportal\resources\views\webclubs\stories\_views.blade.php ENDPATH**/ ?>