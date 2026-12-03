<footer class="live-sponsors" aria-label="Patrocinadores"
        wire:key="live-sponsors-<?php echo e(md5($liveSponsors->map(fn ($sponsor) => [$sponsor->id, $sponsor->name, $sponsor->logo])->toJson())); ?>"
        wire:ignore x-data="liveSponsorCarousel(<?php echo e($liveSponsors->count()); ?>)">
    <div class="live-sponsors__track" x-ref="track">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($copy = 0; $copy < 2; $copy++): ?>
            <div class="live-sponsors__group" <?php if($copy === 1): ?> aria-hidden="true" <?php endif; ?>>
                <template x-for="repeat in repetitions" :key="repeat">
                    <div class="live-sponsors__set" :aria-hidden="repeat > 1 ? 'true' : 'false'">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $liveSponsors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sponsor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="live-sponsors__item">
                                <img src="<?php echo e(asset('storage/' . $sponsor->logo)); ?>"
                                     alt="<?php echo e($sponsor->name); ?>" class="live-sponsors__logo">
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </template>
            </div>
        <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</footer>
<?php /**PATH C:\Users\Alberto Martín\Google Drive\PHP\Git Alberto\SVAclubsportal\resources\views\livewire\webclubs\_live-sponsors.blade.php ENDPATH**/ ?>