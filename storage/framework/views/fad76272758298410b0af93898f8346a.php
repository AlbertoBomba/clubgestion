<div class="public-brackets">
    <style>
        .public-brackets { color: #142d28; --bracket-unit: 144px; --bracket-card-height: 112px; --bracket-heading-height: 32px; --bracket-connector-width: 28px; --bracket-line: #94a3b8; }
        .public-bracket { background: #fff; border: 1px solid #dce5e1; border-radius: 18px; padding: 20px; margin-bottom: 20px; }
        .public-bracket h3 { font-size: 18px; font-weight: 800; margin: 0 0 8px; }
        .public-bracket-hint { font-size: 12px; color: #64748b; margin-bottom: 14px; }
        .public-bracket-scroll { overflow-x: auto; padding-bottom: 12px; }
        .public-bracket-columns { display: flex; width: max-content; }
        .public-bracket-round { width: 230px; flex-shrink: 0; }
        .public-bracket-round h4 { height: var(--bracket-heading-height); text-align: center; font-size: 13px; font-weight: 800; margin: 0; }
        .public-bracket-card { height: var(--bracket-card-height); box-sizing: border-box; border: 1px solid #cbd5e1; border-radius: 12px; background: #fff; overflow: hidden; }
        .public-bracket-meta { display: flex; justify-content: space-between; gap: 4px; padding: 7px 10px; font-size: 10px; background: #f1f5f9; color: #475569; }
        .public-bracket-team { display: flex; justify-content: space-between; gap: 8px; padding: 9px 10px; font-size: 12px; color: #334155; }
        .public-bracket-name { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .public-bracket-identity { display: flex; align-items: center; gap: 8px; min-width: 0; }
        .public-bracket-logo { width: 24px; height: 24px; object-fit: contain; flex-shrink: 0; border-radius: 5px; }
        .public-bracket-winner { background: #ecfdf5; color: #047857; font-weight: 800; }
        .public-bracket-live { color: #dc2626; font-weight: 800; }
        .public-bracket-third { margin-top: 16px; border-top: 1px dashed #cbd5e1; padding-top: 12px; }
        .public-bracket-third h4 { font-size: 13px; font-weight: 800; margin: 0 0 8px; }
        .public-bracket-third .public-bracket-card { max-width: 300px; }
    </style>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $bracketData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phaseId => $bracket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <section class="<?php echo \Illuminate\Support\Arr::toCssClasses(['public-bracket', 'public-bracket--desktop-hidden' => isset($desktopVisiblePhaseIds) && !in_array($phaseId, $desktopVisiblePhaseIds, true)]); ?>" wire:key="public-bracket-<?php echo e($phaseId); ?>">
            <h3><?php echo e($bracket['phase']->name); ?> · Cuadro de cruces</h3>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$bracket['hasMatches']): ?>
                <p class="public-bracket-hint">Todavía no hay cruces generados para esta fase eliminatoria.</p>
            <?php else: ?>
                <?php
                    $heightUnits = $bracket['rounds']->map(fn ($roundMatches, $round) => $roundMatches->count() * (2 ** ($round - $bracket['firstRound'])))->max();
                ?>
                <p class="public-bracket-hint">Desliza horizontalmente para ver todas las rondas. Los ganadores aparecen destacados.</p>
                <div class="public-bracket-scroll" tabindex="0" aria-label="Cuadro de cruces de <?php echo e($bracket['phase']->name); ?>">
                    <div class="public-bracket-columns">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $bracket['rounds']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $round => $roundMatches): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $roundIndex = $round - $bracket['firstRound'];
                                $multiplier = 2 ** $roundIndex;
                                $label = match ($bracket['maxRound'] - $round) {
                                    0 => 'Final',
                                    1 => 'Semifinales',
                                    2 => 'Cuartos de final',
                                    3 => 'Octavos de final',
                                    4 => 'Dieciseisavos de final',
                                    default => 'Ronda ' . ($roundIndex + 1),
                                };
                            ?>
                            <div class="public-bracket-round">
                                <h4><?php echo e($label); ?></h4>
                                <div style="position: relative; height: calc(var(--bracket-unit) * <?php echo e($heightUnits); ?>);">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $roundMatches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div style="position: absolute; width: 100%; top: calc(var(--bracket-unit) * <?php echo e(($index + 0.5) * $multiplier); ?> - var(--bracket-card-height) / 2);">
                                            <?php echo $__env->make('livewire.webclubs._tournament-bracket-match', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($round < $bracket['maxRound']): ?>
                                <div style="position: relative; width: var(--bracket-connector-width); flex-shrink: 0; margin-top: var(--bracket-heading-height); height: calc(var(--bracket-unit) * <?php echo e($heightUnits); ?>);" aria-hidden="true">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $bracket['rounds']->get($round + 1, collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $nextMatch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div style="position: absolute; left: 0; width: 50%; border: 2px solid var(--bracket-line); border-left: 0; top: calc(var(--bracket-unit) * <?php echo e(($index * 2 + 0.5) * $multiplier); ?>); height: calc(var(--bracket-unit) * <?php echo e($multiplier); ?>);"></div>
                                        <div style="position: absolute; left: 50%; width: 50%; border-top: 2px solid var(--bracket-line); top: calc(var(--bracket-unit) * <?php echo e(($index + 0.5) * $multiplier * 2); ?>);"></div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bracket['thirdPlace']): ?>
                <div class="public-bracket-third">
                    <h4>Tercer puesto</h4>
                    <?php echo $__env->make('livewire.webclubs._tournament-bracket-match', ['match' => $bracket['thirdPlace']], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </section>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\Users\Alberto Martín\Google Drive\PHP\Git Alberto\SVAclubsportal\resources\views\livewire\webclubs\_tournament-bracket.blade.php ENDPATH**/ ?>