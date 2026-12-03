<?php
    $displayDate = $match->status === 'completed' ? ($match->played_at ?? $match->scheduled_at) : $match->scheduled_at;
?>
<article wire:key="summary-match-<?php echo e($match->id); ?>" class="match-card match-card--summary">
    <div class="match-card__meta">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($match->phase): ?>
            <span><?php echo e($match->phase->name); ?></span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($match->round): ?>
            <span>Jornada <?php echo e($match->round); ?></span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($displayDate): ?>
            <time datetime="<?php echo e($displayDate->toIso8601String()); ?>"><?php echo e($displayDate->format('d/m · H:i')); ?></time>
        <?php else: ?>
            <span>Fecha por definir</span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($match->location): ?>
            <span><?php echo e($match->location); ?></span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <span class="match-card__status"><?php echo e($match->statusLabel()); ?></span>
    </div>
    <div class="match-card__board">
        <div class="match-card__team match-card__team--home">
            <span class="match-card__team-name"><?php echo e($match->homeTeam?->displayName() ?? 'Local por definir'); ?></span>
        </div>
        <div class="match-card__score-wrap">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($match->status === 'completed'): ?>
                <div class="match-card__score" aria-label="Resultado">
                    <span class="match-card__score-num"><?php echo e(($match->home_score ?? 0) + ($match->home_score_extra ?? 0)); ?></span>
                    <span class="match-card__score-sep">–</span>
                    <span class="match-card__score-num"><?php echo e(($match->away_score ?? 0) + ($match->away_score_extra ?? 0)); ?></span>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($match->penalty_winner): ?>
                    <span class="match-card__penalties">Penaltis: <?php echo e($match->penalty_winner === 'home' ? ($match->homeTeam?->displayName() ?? 'Local') : ($match->awayTeam?->displayName() ?? 'Visitante')); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php else: ?>
                <span class="match-card__versus">VS</span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div class="match-card__team match-card__team--away">
            <span class="match-card__team-name"><?php echo e($match->awayTeam?->displayName() ?? 'Visitante por definir'); ?></span>
        </div>
    </div>
</article>
<?php /**PATH C:\Users\Alberto Martín\Google Drive\PHP\Git Alberto\SVAclubsportal\resources\views\livewire\webclubs\_live-summary-match.blade.php ENDPATH**/ ?>