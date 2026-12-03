<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($slot = 1; $slot <= $pendingCount; $slot++): ?>
    <tr>
        <td style="padding: 12px; text-align: center;"><?php echo e($assignedCount + $slot); ?></td>
        <td style="padding: 12px; color: #64748b;">Equipo <?php echo e($assignedCount + $slot); ?> · por definir</td>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($stat = 0; $stat < 8; $stat++): ?>
            <td class="<?php echo e(($compactDesktop ?? false) && $stat > 0 && $stat < 7 ? 'standings-table__desktop-hidden' : ''); ?> <?php echo e($stat >= 5 && $stat <= 6 ? 'hidden sm:table-cell' : ($stat === 7 ? 'hidden xs:table-cell sm:table-cell' : '')); ?>"
                style="padding: 12px; text-align: center; color: #64748b;">—</td>
        <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </tr>
<?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($assignedCount === 0 && $pendingCount === 0): ?>
    <tr>
        <td colspan="10" style="padding: 24px; text-align: center; color: #64748b;">Sin equipos asignados aún.</td>
    </tr>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\Users\Alberto Martín\Google Drive\PHP\Git Alberto\SVAclubsportal\resources\views\livewire\webclubs\_pending-standings.blade.php ENDPATH**/ ?>