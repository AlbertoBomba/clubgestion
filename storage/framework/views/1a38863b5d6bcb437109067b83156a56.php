<div x-data="{ tab: 'partidos', showBases: false, teamModal: false, modalTeam: null, modalPlayers: [], descModal: false }">
    <main class="min-h-screen bg-white pb-20 md:pb-0">

        <?php
            $statusColors = [
                'registration_open' => ['bg' => 'bg-blue-100',   'text' => 'text-blue-700',   'label' => 'Inscripciones abiertas'],
                'in_progress'       => ['bg' => 'bg-green-100',  'text' => 'text-green-700',  'label' => 'En curso'],
                'completed'         => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700', 'label' => 'Finalizado'],
                'draft'             => ['bg' => 'bg-gray-100',   'text' => 'text-gray-500',   'label' => 'Proximamente'],
            ];
            $sc = $statusColors[$tournament->status] ?? $statusColors['draft'];
        ?>

        
        <header class="md:hidden sticky top-0 z-30 bg-white border-b border-gray-200 shadow-sm">
            <div class="flex items-center gap-3 px-4 pt-4 pb-3">
                
                <a href="<?php echo e(route('webclubs.tournaments')); ?>" class="shrink-0 p-1.5 -ml-1 rounded-xl text-gray-400 active:bg-gray-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->logo): ?>
                    <div class="w-14 h-14 shrink-0 rounded-xl overflow-hidden border border-gray-200"
                         style="background: linear-gradient(135deg, var(--color-primary), var(--color-secondary))">
                        <img src="<?php echo e(Storage::url($tournament->logo)); ?>" alt="<?php echo e($tournament->name); ?>" class="w-full h-full object-cover">
                    </div>
                <?php else: ?>
                    <div class="w-14 h-14 shrink-0 rounded-xl flex items-center justify-center text-2xl border border-gray-200"
                         style="background: linear-gradient(135deg, var(--color-primary), var(--color-secondary))"></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                
                <div class="flex-1 min-w-0">
                    <span class="<?php echo e($sc['bg']); ?> <?php echo e($sc['text']); ?> text-[10px] font-black uppercase tracking-widest px-2 py-0.5 rounded-full inline-block"><?php echo e($sc['label']); ?></span>
                    <h1 class="text-sm font-black text-black leading-tight truncate mt-0.5"><?php echo e($tournament->name); ?></h1>
                </div>
            </div>
            
            <div class="flex gap-2 px-4 pb-3">
                <a href="<?php echo e(route('webclubs.team.login', $tournament)); ?>"
                   class="flex-1 flex items-center gap-3 px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 active:bg-gray-100">
                    <svg class="w-4 h-4 shrink-0 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                    <span class="flex flex-col leading-tight">
                        <span class="text-xs font-black text-gray-800">Acceso </span>
                        
                    </span>
                </a>
                <button @click="showBases = true"
                        class="flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-gray-700 font-bold text-xs border border-gray-200 bg-gray-50 active:bg-gray-100">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Bases
                </button>
                 <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->live): ?>
                    <a href="<?php echo e(route('webclubs.live.detail', ['tournament' => $tournament->id])); ?>" 
                        class="relative inline-flex items-center justify-center gap-2.5 px-6 py-3 bg-red-600 text-white rounded-2xl font-black text-xs sm:text-sm uppercase tracking-widest overflow-visible shadow-lg shadow-red-600/40 hover:bg-red-700 hover:shadow-red-600/50 active:scale-95 transition-all">
                        
                        
                        <span class="relative flex h-2.5 w-2.5 shrink-0">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-white"></span>
                        </span>
                        
                        <span>live</span>
                        
                        
                        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </header>

        
        <section class="hidden md:block pt-8 pb-8 md:pt-16 md:pb-12 border-b border-gray-100">
            <div class="max-w-[1920px] mx-auto px-6 lg:px-12">
                <a href="<?php echo e(route('webclubs.tournaments')); ?>"
                   class="inline-flex items-center gap-2 text-black/30 hover:text-black/60 text-sm font-semibold uppercase tracking-wider transition mb-6 md:mb-8">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Torneos
                </a>

                <div class="flex flex-col md:flex-row gap-8 items-start">
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->logo): ?>
                        <div class="w-full h-48 sm:h-56 md:w-28 md:h-28 shrink-0 rounded-2xl overflow-hidden border border-gray-100 shadow-lg"
                             style="background: linear-gradient(135deg, var(--color-primary), var(--color-secondary))">
                            <img src="<?php echo e(Storage::url($tournament->logo)); ?>" alt="<?php echo e($tournament->name); ?>"
                                 class="w-full h-full object-cover">
                        </div>
                    <?php else: ?>
                        <div class="w-full h-48 sm:h-56 md:w-28 md:h-28 shrink-0 rounded-2xl flex items-center justify-center text-5xl border border-gray-100 shadow-lg"
                             style="background: linear-gradient(135deg, var(--color-primary), var(--color-secondary))">??</div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div class="flex-1">
                        
                        <?php
                            $statusColors = [
                                'registration_open' => ['bg' => 'bg-blue-100',   'text' => 'text-blue-700',   'label' => 'Inscripciones abiertas'],
                                'in_progress'       => ['bg' => 'bg-green-100',  'text' => 'text-green-700',  'label' => 'En curso'],
                                'completed'         => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700', 'label' => 'Finalizado'],
                                'draft'             => ['bg' => 'bg-gray-100',   'text' => 'text-gray-500',   'label' => 'Proximamente'],
                            ];
                            $sc = $statusColors[$tournament->status] ?? $statusColors['draft'];
                        ?>
                        <span class="<?php echo e($sc['bg']); ?> <?php echo e($sc['text']); ?> text-xs font-black uppercase tracking-widest px-4 py-1.5 rounded-full inline-block mb-4">
                            <?php echo e($sc['label']); ?>

                        </span>
                        <h1 class="section-title text-3xl sm:text-5xl md:text-7xl font-bold text-black leading-none tracking-tight mb-3 md:mb-4">
                            <?php echo e($tournament->name); ?>

                        </h1>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->description): ?>
                            <button type="button"
                                    @click="descModal = true"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-gray-700 font-bold text-xs uppercase tracking-wider border border-gray-200 bg-gray-50 hover:bg-gray-100 active:scale-95 transition-all duration-150 mb-4 md:mb-5">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Descripción y normativa
                            </button>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <div class="flex flex-wrap gap-3 md:gap-5 text-xs sm:text-sm text-gray-400 font-semibold uppercase tracking-wider">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->start_date): ?>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span><?php echo e($tournament->start_date->locale('es')->translatedFormat('d M Y')); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->end_date): ?> &mdash; <?php echo e($tournament->end_date->locale('es')->translatedFormat('d M Y')); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></span>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->location): ?>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span><?php echo e($tournament->location); ?></span>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($teams->count()): ?>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span><?php echo e($teams->count()); ?> equipos</span>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->registration_deadline && $tournament->status === 'registration_open'): ?>
                                <div class="flex items-center gap-2 text-amber-500">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Inscripcion hasta <?php echo e($tournament->registration_deadline->locale('es')->translatedFormat('d M Y')); ?></span>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->registration_fee): ?>
                                <div class="flex items-center gap-2 text-green-600">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Inscripci&#243;n: <?php echo e(number_format($tournament->registration_fee, 2, ',', '.')); ?> &euro;</span>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->max_players_per_team): ?>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span>M&#225;x. <?php echo e($tournament->max_players_per_team); ?> jugadores/equipo</span>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->min_age): ?>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                    <span>Edad m&#237;nima: <?php echo e($tournament->min_age); ?> a&#241;os</span>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->player_registration_deadline): ?>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                    </svg>
                                    <span>Alta jugadores hasta <?php echo e($tournament->player_registration_deadline->locale('es')->translatedFormat('d M Y')); ?></span>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->team_type): ?>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
                                    </svg>
                                    <span><?php echo e($tournament->team_type === 'school_teams' ? 'Escuelas Deportivas' : 'Torneo Abierto'); ?></span>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        
                        <div class="mt-6 flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3 w-full">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canRegister): ?>
                                <a href="<?php echo e(route('webclubs.team.register', $tournament)); ?>"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-2xl text-white font-bold text-sm shadow-lg hover:opacity-90 active:scale-95 transition-all duration-150"
                                style="background: linear-gradient(135deg, var(--color-primary), var(--color-secondary))">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                    </svg>
                                    <span>Inscribir equipo</span>
                                </a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <a href="<?php echo e(route('webclubs.team.login', $tournament)); ?>"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-2xl text-gray-700 font-bold text-sm border border-gray-200 bg-white hover:bg-gray-50 active:scale-95 transition-all duration-150 shadow-sm">
                                <svg class="w-5 h-5 text-gray-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                </svg>
                                <span>Acceso equipos</span>
                            </a>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->live): ?>
                                <a href="<?php echo e(route('webclubs.live.detail', ['tournament' => $tournament->id])); ?>" 
                                class="w-full sm:w-auto relative inline-flex items-center justify-center gap-2.5 px-6 py-3.5 bg-red-600 text-white rounded-2xl font-black text-xs sm:text-sm uppercase tracking-widest overflow-visible shadow-lg shadow-red-600/40 hover:bg-red-700 hover:shadow-red-600/50 active:scale-95 transition-all">
                                    <span class="relative flex h-2.5 w-2.5 shrink-0">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-white"></span>
                                    </span>
                                    
                                    <span>Ver en directo</span>
                                    
                                    <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z"/>
                                    </svg>
                                </a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        
        <div class="max-w-[1920px] mx-auto px-4 sm:px-6 lg:px-12 py-6 md:py-10">

            
            <div class="hidden md:flex gap-1 bg-gray-100 rounded-2xl p-1.5 mb-6 md:mb-10 w-full md:w-fit">
                <button @click="tab = 'partidos'"
                        :class="tab === 'partidos' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-400 hover:text-gray-700'"
                        class="flex-1 md:flex-none flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold uppercase tracking-wider transition-all duration-200">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="hidden xs:inline sm:inline">Partidos</span>
                </button>
                <button @click="tab = 'clasificacion'"
                        :class="tab === 'clasificacion' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-400 hover:text-gray-700'"
                        class="flex-1 md:flex-none flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold uppercase tracking-wider transition-all duration-200">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span class="hidden xs:inline sm:inline">Clasificacion</span>
                </button>
                <button @click="tab = 'equipos'"
                        :class="tab === 'equipos' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-400 hover:text-gray-700'"
                        class="flex-1 md:flex-none flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold uppercase tracking-wider transition-all duration-200">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="hidden xs:inline sm:inline">Equipos</span>
                </button>
                <button @click="tab = 'ranking'"
                        :class="tab === 'ranking' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-400 hover:text-gray-700'"
                        class="flex-1 md:flex-none flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold uppercase tracking-wider transition-all duration-200">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none"/>
                        <path stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M12 2 C 8 6, 8 10, 12 12 M12 12 C 16 10, 16 6, 12 2 M12 12 C 8 14, 8 18, 12 22 M12 12 C 16 14, 16 18, 12 22 M2 12 C 6 8, 10 8, 12 12 M12 12 C 14 8, 18 8, 22 12"/>
                    </svg>
                    <span class="hidden xs:inline sm:inline">Ranking</span>
                </button>
            </div>

            
            <div x-show="tab === 'partidos'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($matchesByPhaseAndRound->isEmpty()): ?>
                    <div class="text-center py-24 bg-gray-50 border border-gray-100 rounded-2xl">
                        <div class="text-6xl mb-4 opacity-10">??</div>
                        <p class="text-gray-400 text-lg font-semibold">No hay partidos registrados aun.</p>
                    </div>
                <?php else: ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $matchesByPhaseAndRound; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phaseName => $rounds): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $roundKeys  = $rounds->keys()->values()->toArray();
                            $roundCount = count($roundKeys);
                            $today      = now()->startOfDay();

                            // All teams participating in this phase (appear in at least one match)
                            $phaseTeamIds = $rounds->flatMap(fn($rm) => $rm->flatMap(fn($m) => [$m->home_team_id, $m->away_team_id]))->filter()->unique()->values();
                            $phaseTeams   = $teams->whereIn('id', $phaseTeamIds);

                            // Default: last round
                            $activeIdx = $roundCount - 1;

                            // Find the first round that has a match today or in the future
                            foreach ($roundKeys as $idx => $rLabel) {
                                $hasFuture = $rounds[$rLabel]->contains(
                                    fn($m) => !$m->scheduled_at || $m->scheduled_at->gte($today)
                                );
                                if ($hasFuture) { $activeIdx = $idx; break; }
                            }
                        ?>

                        <div x-data="{ activeRound: <?php echo e($activeIdx); ?> }"
                             x-init="$nextTick(() => {
                                 const bar = $el.querySelector('[data-round-bar]');
                                 const active = bar?.querySelector('[data-active]');
                                 if (active) active.scrollIntoView({ inline: 'center', block: 'nearest' });
                             })"
                             class="mb-10">

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($matchesByPhaseAndRound->count() > 1): ?>
                                <h2 class="text-2xl font-bold text-gray-900 mb-5 flex items-center gap-3">
                                    <span class="w-1.5 h-8 rounded-full inline-block shrink-0" style="background: var(--color-primary)"></span>
                                    <?php echo e($phaseName); ?>

                                </h2>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            
                            <div class="flex items-center gap-2 mb-5">
                                
                                <button @click="activeRound = Math.max(0, activeRound - 1);
                                                $nextTick(() => { const a = $el.closest('[x-data]').querySelector('[data-active]'); if(a) a.scrollIntoView({inline:'center',block:'nearest'}); })"
                                        :disabled="activeRound === 0"
                                        class="shrink-0 w-8 h-8 flex items-center justify-center rounded-full border border-gray-200 bg-white text-gray-500 hover:bg-gray-100 disabled:opacity-30 disabled:cursor-not-allowed transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                </button>

                                
                                <div data-round-bar
                                     x-init="
                                         const el = $el;
                                         let isDown = false, startX = 0, scrollLeft = 0, moved = false;
                                         el.addEventListener('mousedown', e => {
                                             isDown = true; moved = false;
                                             el.style.cursor = 'grabbing';
                                             startX = e.pageX - el.offsetLeft;
                                             scrollLeft = el.scrollLeft;
                                         });
                                         document.addEventListener('mouseup', () => {
                                             isDown = false;
                                             el.style.cursor = '';
                                         });
                                         el.addEventListener('mousemove', e => {
                                             if (!isDown) return;
                                             e.preventDefault();
                                             moved = true;
                                             el.scrollLeft = scrollLeft - (e.pageX - el.offsetLeft - startX);
                                         });
                                         el.addEventListener('click', e => { if (moved) { e.stopPropagation(); moved = false; } }, true);
                                     "
                                     class="flex-1 overflow-x-auto [&::-webkit-scrollbar]:hidden flex gap-2 py-1 px-0.5 snap-x snap-proximity scroll-smooth cursor-grab"
                                     style="scrollbar-width:none;-ms-overflow-style:none;touch-action:pan-x;-webkit-overflow-scrolling:touch">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $roundKeys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $rLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <button @click="activeRound = <?php echo e($idx); ?>"
                                                <?php echo e($idx === $activeIdx ? 'data-active' : ''); ?>

                                                :data-active="activeRound === <?php echo e($idx); ?> ? '' : null"
                                                :class="activeRound === <?php echo e($idx); ?>

                                                    ? 'bg-gray-900 text-white shadow-md scale-110'
                                                    : 'bg-white text-gray-500 border border-gray-200 hover:border-gray-400 hover:text-gray-800'"
                                                class="shrink-0 snap-center w-10 h-10 rounded-full font-black text-sm transition-all duration-200">
                                            <?php echo e($idx + 1); ?>

                                        </button>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>

                                
                                <button @click="activeRound = Math.min(<?php echo e($roundCount - 1); ?>, activeRound + 1);
                                                $nextTick(() => { const a = $el.closest('[x-data]').querySelector('[data-active]'); if(a) a.scrollIntoView({inline:'center',block:'nearest'}); })"
                                        :disabled="activeRound === <?php echo e($roundCount - 1); ?>"
                                        class="shrink-0 w-8 h-8 flex items-center justify-center rounded-full border border-gray-200 bg-white text-gray-500 hover:bg-gray-100 disabled:opacity-30 disabled:cursor-not-allowed transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>

                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $roundKeys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $rLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div x-show="activeRound === <?php echo e($idx); ?>"
                                     x-transition:enter="transition ease-out duration-150"
                                     x-transition:enter-start="opacity-0 translate-x-2"
                                     x-transition:enter-end="opacity-100 translate-x-0">

                                    
                                    <?php
                                        $rMatches     = $rounds[$rLabel];
                                        $dates        = $rMatches->filter(fn($m) => $m->scheduled_at)->sortBy('scheduled_at');
                                        $firstDate    = $dates->first()?->scheduled_at;
                                        $lastDate     = $dates->last()?->scheduled_at;
                                        $dateLabel    = null;
                                        if ($firstDate) {
                                            $dateLabel = $firstDate->isSameDay($lastDate)
                                                ? $firstDate->locale('es')->translatedFormat('d \d\e F Y')
                                                : $firstDate->locale('es')->translatedFormat('d M') . ' – ' . $lastDate->locale('es')->translatedFormat('d M Y');
                                        }
                                        $busyIds      = $rMatches->flatMap(fn($m) => [$m->home_team_id, $m->away_team_id])->filter()->unique();
                                        $restingTeams = $phaseTeams->whereNotIn('id', $busyIds);
                                    ?>
                                    <div class="flex items-center gap-3 mb-3 px-1">
                                        <p class="text-base font-black text-gray-900 uppercase tracking-wide"><?php echo e($rLabel); ?></p>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dateLabel): ?>
                                            <span class="text-xs text-gray-400 font-medium"><?php echo e($dateLabel); ?></span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <div class="flex-1 h-px bg-gray-100"></div>
                                    </div>

                                    <div class="flex flex-col gap-2">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $rMatches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $isCompleted = $match->status === 'completed';
                                                $homeTotal   = ($match->home_score ?? 0) + ($match->home_score_extra ?? 0);
                                                $awayTotal   = ($match->away_score ?? 0) + ($match->away_score_extra ?? 0);
                                                $homeWins    = $isCompleted && $homeTotal > $awayTotal;
                                                $awayWins    = $isCompleted && $awayTotal > $homeTotal;
                                                if ($match->penalty_winner === 'home') { $homeWins = true; $awayWins = false; }
                                                if ($match->penalty_winner === 'away') { $awayWins = true; $homeWins = false; }
                                            ?>
                                            <div class="bg-white border border-gray-100 rounded-2xl px-3 sm:px-6 py-3 sm:py-4 flex items-center gap-2 sm:gap-4 shadow-sm hover:shadow-md hover:border-gray-200 transition-all duration-150">

                                                
                                                <div class="w-20 shrink-0 text-center hidden md:block">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($match->scheduled_at): ?>
                                                        <div class="text-gray-400 text-xs font-bold uppercase tracking-wider">
                                                            <?php echo e($match->scheduled_at->locale('es')->translatedFormat('d M')); ?>

                                                           
                                                        </div>
                                                        <div class="text-gray-400 text-xs"><?php echo e($match->scheduled_at->format('H:i')); ?></div>
                                                         <?php
                                                           
                                                            $matchDate = $match->scheduled_at->locale('es')->translatedFormat('d M')." - ".$match->scheduled_at->format('H:i');
                                                           
                                                        ?>

                                                    <?php else: ?>
                                                        <div class="text-gray-200 text-xs">&mdash;</div>
                                                        <?php
                                                            $matchDate = null;
                                                        ?>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </div>

                                                
                                                <div class="flex-1 flex items-center gap-1.5 sm:gap-3 min-w-0">
                                                    
                                                    <div class="flex-1 flex items-center justify-end gap-1.5 sm:gap-2 min-w-0">
                                                        <span class="text-xs sm:text-sm font-bold truncate
                                                            <?php echo e($homeWins ? 'text-gray-900' : ($isCompleted ? 'text-gray-400' : 'text-gray-700')); ?>">
                                                            <?php echo e($match->homeTeam?->displayName() ?? 'Por definir'); ?>

                                                        </span>
                                                        
                                                        <div class="shrink-0 w-7 h-7 sm:w-8 sm:h-8 rounded-lg overflow-hidden border <?php echo e($homeWins ? 'border-gray-200' : 'border-gray-100'); ?> bg-gray-50 flex items-center justify-center">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($match->homeTeam?->logo): ?>
                                                            
                                                                <img src="<?php echo e(Storage::url($match->homeTeam->logo)); ?>"
                                                                     alt="<?php echo e($match->homeTeam->displayName()); ?>"
                                                                     class="w-full h-full object-contain <?php echo e($isCompleted && !$homeWins ? 'opacity-40 grayscale' : ''); ?>">
                                                            <?php else: ?>
                                                                <span class="text-[10px] font-black text-gray-400">
                                                                    <?php echo e(mb_strtoupper(mb_substr($match->homeTeam?->displayName() ?? '?', 0, 1))); ?>

                                                                </span>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="shrink-0 flex items-center gap-0.5 sm:gap-1">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isCompleted): ?>
                                                            <span class="text-lg sm:text-xl font-black <?php echo e($homeWins ? 'text-gray-900' : 'text-gray-300'); ?> w-5 sm:w-6 text-center"><?php echo e($match->home_score ?? 0); ?></span>
                                                            <span class="text-gray-300 font-bold text-lg sm:text-xl">:</span>
                                                            <span class="text-lg sm:text-xl font-black <?php echo e($awayWins ? 'text-gray-900' : 'text-gray-300'); ?> w-5 sm:w-6 text-center"><?php echo e($match->away_score ?? 0); ?></span>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($match->home_score_extra !== null || $match->away_score_extra !== null): ?>
                                                                <span class="text-gray-300 text-xs ml-1 hidden sm:inline">(<?php echo e(($match->home_score_extra ?? 0)); ?>:<?php echo e(($match->away_score_extra ?? 0)); ?>)</span>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($match->penalty_winner): ?>
                                                                <span class="text-amber-500 text-xs ml-0.5 font-bold">P</span>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        <?php else: ?>
                                                            <?php
                                                                $stColors = ['scheduled'=>'text-blue-500','in_progress'=>'text-yellow-500','postponed'=>'text-orange-400','cancelled'=>'text-red-400'];
                                                            ?>
                                                            <span class="px-1.5 sm:px-2.5 py-1 rounded-lg bg-gray-100 text-[10px] sm:text-xs font-bold uppercase tracking-wide <?php echo e($stColors[$match->status] ?? 'text-gray-400'); ?>">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($matchDate): ?>
                                                                   <?php echo e($match->statusLabel()); ?> </br>  <?php echo e($matchDate); ?> 
                                                                <?php else: ?>
                                                                   <?php echo e($match->statusLabel()); ?>

                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            </span>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </div>

                                                    
                                                    <div class="flex-1 flex items-center justify-start gap-1.5 sm:gap-2 min-w-0">
                                                        
                                                        <div class="shrink-0 w-7 h-7 sm:w-8 sm:h-8 rounded-lg overflow-hidden border <?php echo e($awayWins ? 'border-gray-200' : 'border-gray-100'); ?> bg-gray-50 flex items-center justify-center">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($match->awayTeam?->logo): ?>
                                                                <img src="<?php echo e(Storage::url($match->awayTeam->logo)); ?>"
                                                                     alt="<?php echo e($match->awayTeam->displayName()); ?>"
                                                                     class="w-full h-full object-contain <?php echo e($isCompleted && !$awayWins ? 'opacity-40 grayscale' : ''); ?>">
                                                            <?php else: ?>
                                                                <span class="text-[10px] font-black text-gray-400">
                                                                    <?php echo e(mb_strtoupper(mb_substr($match->awayTeam?->displayName() ?? '?', 0, 1))); ?>

                                                                </span>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>
                                                        <span class="text-xs sm:text-sm font-bold truncate
                                                            <?php echo e($awayWins ? 'text-gray-900' : ($isCompleted ? 'text-gray-400' : 'text-gray-700')); ?>">
                                                            <?php echo e($match->awayTeam?->displayName() ?? 'Por definir'); ?>

                                                        </span>
                                                    </div>
                                                </div>

                                                
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($match->location): ?>
                                                    <div class="hidden lg:block text-xs text-gray-300 font-semibold uppercase tracking-wider shrink-0 max-w-36 truncate">
                                                        <?php echo e($match->location); ?>

                                                    </div>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($match->notes): ?>
                                                <div class="w-full mb-2 flex items-start gap-3 rounded-lg border border-blue-200 bg-blue-50 p-4 text-sm text-blue-800 shadow-sm">
                                                    <!-- Icono Info -->
                                                    <svg class="h-5 w-5 flex-shrink-0 text-blue-500 mt-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                    </svg>
                                                    <div class="font-medium leading-relaxed">
                                                        <?php echo e($match->notes); ?>

                                                    </div>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                        
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $restingTeams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $restingTeam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="border border-dashed border-amber-300 bg-amber-50/70 rounded-2xl px-3 sm:px-6 py-3 sm:py-4 flex items-center gap-3">
                                                
                                                <div class="shrink-0 w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-amber-100 border border-amber-200 flex items-center justify-center">
                                                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                                                    </svg>
                                                </div>
                                                
                                                <div class="flex items-center gap-2 flex-1 min-w-0">
                                                    <div class="shrink-0 w-7 h-7 sm:w-8 sm:h-8 rounded-lg overflow-hidden border border-amber-200 bg-white flex items-center justify-center">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($restingTeam->logo): ?>
                                                            <img src="<?php echo e(Storage::url($restingTeam->logo)); ?>"
                                                                 alt="<?php echo e($restingTeam->displayName()); ?>"
                                                                 class="w-full h-full object-contain opacity-70">
                                                        <?php else: ?>
                                                            <span class="text-[10px] font-black text-amber-500">
                                                                <?php echo e(mb_strtoupper(mb_substr($restingTeam->displayName(), 0, 1))); ?>

                                                            </span>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </div>
                                                    <span class="text-sm font-bold text-amber-900 truncate"><?php echo e($restingTeam->displayName()); ?></span>
                                                </div>
                                                
                                                <span class="shrink-0 text-[10px] sm:text-xs font-black uppercase tracking-widest text-amber-700 bg-amber-100 border border-amber-200 px-2.5 py-1 rounded-full">
                                                    Descansa
                                                </span>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <div x-show="tab === 'clasificacion'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
               
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($standingGroups->isEmpty() && $bracketData->isEmpty()): ?>
                    <div class="text-center py-24 bg-gray-50 border border-gray-100 rounded-2xl">
                        <div class="text-6xl mb-4 opacity-10">??</div>
                        <p class="text-gray-400 text-lg font-semibold">La clasificacion no esta disponible aun.</p>
                    </div>
                <?php elseif($standingGroups->isNotEmpty()): ?>
                    <div class="space-y-10">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $standingGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $groupName = $group['name'];
                                $groupStandings = $group['rows'];
                            ?>
                            
                            <div>
                                <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-3">
                                    <span class="w-1.5 h-7 rounded-full inline-block shrink-0" style="background: var(--color-primary)"></span>
                                    <?php echo e($groupName); ?>

                                </h2>

                                <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm shadow-gray-200/60">
                                    <div class="overflow-x-auto">
                                        <table class="w-full text-sm">
                                            <thead>
                                                        <tr class="border-b border-gray-100 text-xs text-gray-400 uppercase tracking-wider font-bold">
                                                                    <th class="text-left px-3 sm:px-5 py-3 w-8">Pos</th>
                                                                    <th class="text-left px-3 sm:px-5 py-3">Equipo</th>
                                                                    <th class="text-center px-3 sm:px-4 py-3 text-gray-600">Pts</th>
                                                                    <th class="text-center px-2 sm:px-3 py-3">PJ</th>
                                                                    <th class="text-center px-2 sm:px-3 py-3">G</th>
                                                                    <th class="text-center px-2 sm:px-3 py-3">E</th>
                                                                    <th class="text-center px-2 sm:px-3 py-3">P</th>
                                                                    <th class="text-center px-2 sm:px-3 py-3 hidden sm:table-cell">GF</th>
                                                                    <th class="text-center px-2 sm:px-3 py-3 hidden sm:table-cell">GC</th>
                                                                    <th class="text-center px-2 sm:px-3 py-3 hidden xs:table-cell sm:table-cell">DG</th>
                                                                    
                                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-50">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $groupStandings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $standing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <tr class="hover:bg-gray-50/70 transition-colors duration-150">
                                                        <td class="px-3 sm:px-5 py-3 text-center">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($i === 0): ?>
                                                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs font-black text-white"
                                                                      style="background: linear-gradient(135deg, var(--color-primary), var(--color-secondary))">1</span>
                                                            <?php elseif($i === 1): ?>
                                                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs font-black bg-gray-400 text-white">2</span>
                                                            <?php elseif($i === 2): ?>
                                                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs font-black bg-amber-600 text-white">3</span>
                                                            <?php else: ?>
                                                                <span class="text-gray-300 font-bold text-xs"><?php echo e($i + 1); ?></span>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </td>
                                                        <td class="px-3 sm:px-5 py-3">
                                                            <span class="text-gray-900 font-semibold text-xs sm:text-sm"><img src="<?php echo e(Storage::url($standing->tournamentTeam?->logo ?? '')); ?>" alt="<?php echo e($standing->tournamentTeam?->displayName() ?? '&mdash;'); ?>" class="inline-block w-8 h-8 mr-1"><?php echo e($standing->tournamentTeam?->displayName() ?? '&mdash;'); ?></span>
                                                        </td>
                                                         <td class="px-3 sm:px-4 py-3 text-center">
                                                            <span class="text-gray-900 font-black text-sm sm:text-base"><?php echo e($standing->points); ?></span>
                                                        </td>
                                                        <td class="px-2 sm:px-3 py-3 text-center text-gray-500 text-xs sm:text-sm"><?php echo e($standing->played); ?></td>
                                                        <td class="px-2 sm:px-3 py-3 text-center text-green-600 font-semibold text-xs sm:text-sm"><?php echo e($standing->won); ?></td>
                                                        <td class="px-2 sm:px-3 py-3 text-center text-gray-400 text-xs sm:text-sm"><?php echo e($standing->drawn); ?></td>
                                                        <td class="px-2 sm:px-3 py-3 text-center text-red-500 font-semibold text-xs sm:text-sm"><?php echo e($standing->lost); ?></td>
                                                        <td class="px-2 sm:px-3 py-3 text-center text-gray-500 text-xs sm:text-sm hidden sm:table-cell"><?php echo e($standing->goals_for); ?></td>
                                                        <td class="px-2 sm:px-3 py-3 text-center text-gray-500 text-xs sm:text-sm hidden sm:table-cell"><?php echo e($standing->goals_against); ?></td>
                                                        <td class="px-2 sm:px-3 py-3 text-center font-semibold text-xs sm:text-sm hidden xs:table-cell sm:table-cell <?php echo e(($standing->goals_for - $standing->goals_against) >= 0 ? 'text-green-600' : 'text-red-500'); ?>">
                                                            <?php echo e(($standing->goals_for - $standing->goals_against) >= 0 ? '+' : ''); ?><?php echo e($standing->goals_for - $standing->goals_against); ?>

                                                        </td>
                                                       
                                                    </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                <?php echo $__env->make('livewire.webclubs._pending-standings', ['pendingCount' => $group['pending'], 'assignedCount' => $groupStandings->count()], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                 <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bracketData->isNotEmpty()): ?>
                    <?php echo $__env->make('livewire.webclubs._tournament-bracket', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <div x-show="tab === 'equipos'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($teams->isEmpty()): ?>
                    <div class="text-center py-24 bg-gray-50 border border-gray-100 rounded-2xl">
                        <div class="text-6xl mb-4 opacity-10">??</div>
                        <p class="text-gray-400 text-lg font-semibold">Aun no hay equipos inscritos.</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $teamSc = [
                                    'registered'   => ['bg' => 'bg-blue-100',  'text' => 'text-blue-700',  'label' => 'Inscrito'],
                                    'confirmed'    => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'label' => 'Confirmado'],
                                    'eliminated'   => ['bg' => 'bg-gray-100',  'text' => 'text-gray-500',  'label' => 'Eliminado'],
                                    'disqualified' => ['bg' => 'bg-red-100',   'text' => 'text-red-600',   'label' => 'Descalificado'],
                                ][$tt->status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-500', 'label' => $tt->status];
                                $approvedPlayers = $tt->players;
                                $playersJson = $approvedPlayers->map(fn($p) => [
                                    'name'     => $p->fullName(),
                                    'dorsal'   => $p->dorsal,
                                    'position' => $p->position,
                                    'photo'    => $p->photoUrl(),
                                ])->values()->toJson();
                            ?>
                            <div class="bg-white rounded-2xl p-5 flex items-center gap-4 shadow-sm shadow-gray-200/60 hover:shadow-md transition-all duration-200 cursor-pointer select-none"
                                 style="border: 1.5px solid color-mix(in srgb, var(--color-primary) 35%, transparent)"
                                 @click="modalTeam = <?php echo \Illuminate\Support\Js::from($tt->displayName())->toHtml() ?>; modalPlayers = <?php echo e($playersJson); ?>; teamModal = true">
                                <div class="w-12 h-12 rounded-xl shrink-0 border border-gray-100 overflow-hidden flex items-center justify-center"
                                     style="background: linear-gradient(135deg, color-mix(in srgb, var(--color-primary) 10%, white), color-mix(in srgb, var(--color-secondary) 10%, white))">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tt->logo): ?>
                                        <img src="<?php echo e(Storage::url($tt->logo)); ?>" alt="<?php echo e($tt->displayName()); ?>" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <span class="text-xl font-black text-gray-400 uppercase"><?php echo e(mb_substr($tt->displayName(), 0, 1)); ?></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-gray-900 font-bold truncate"><?php echo e($tt->displayName()); ?></p>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tt->group_label): ?>
                                        <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Grupo <?php echo e($tt->group_label); ?></p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <div class="flex items-center gap-2 mt-1 flex-wrap">
                                        <span class="text-[10px] font-black uppercase tracking-widest px-2.5 py-0.5 rounded-full <?php echo e($teamSc['bg']); ?> <?php echo e($teamSc['text']); ?>">
                                            <?php echo e($teamSc['label']); ?>

                                        </span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approvedPlayers->count() > 0): ?>
                                            <span class="text-[10px] font-black uppercase tracking-widest px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700">
                                                <?php echo e($approvedPlayers->count()); ?> jugador<?php echo e($approvedPlayers->count() !== 1 ? 'es' : ''); ?>

                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tt->seed): ?>
                                    <div class="shrink-0 text-right">
                                        <span class="text-gray-300 text-xs font-bold uppercase tracking-wider block">Cabeza</span>
                                        <span class="text-gray-600 font-black text-lg leading-none">#<?php echo e($tt->seed); ?></span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <div x-show="teamModal" x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center p-4"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0">
                
                <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="teamModal = false"></div>
                
                <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md max-h-[80vh] flex flex-col overflow-hidden"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     @click.stop>
                    
                    <div class="flex items-center justify-between px-5 pt-5 pb-4 border-b border-gray-100 shrink-0">
                        <div>
                            <h3 class="text-base font-black text-gray-900" x-text="modalTeam"></h3>
                            <p class="text-xs text-gray-400 font-semibold mt-0.5">
                                <span x-text="modalPlayers.length"></span> jugador<span x-text="modalPlayers.length !== 1 ? 'es' : ''"></span> aprobado<span x-text="modalPlayers.length !== 1 ? 's' : ''"></span>
                            </p>
                        </div>
                        <button @click="teamModal = false" class="p-1.5 rounded-xl text-gray-400 hover:bg-gray-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="overflow-y-auto flex-1 px-5 py-4">
                        <template x-if="modalPlayers.length === 0">
                            <p class="text-center text-gray-400 text-sm py-10 font-semibold">Sin jugadores aprobados todavía.</p>
                        </template>
                        <template x-if="modalPlayers.length > 0">
                            <ul class="divide-y divide-gray-50">
                                <template x-for="(player, index) in modalPlayers" :key="index">
                                    <li class="flex items-center gap-3 py-3">
                                        
                                        <div class="w-10 h-10 rounded-xl shrink-0 overflow-hidden border border-gray-100 flex items-center justify-center bg-gray-50">
                                            <template x-if="player.photo">
                                                <img :src="player.photo" :alt="player.name" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!player.photo">
                                                <span class="text-sm font-black text-gray-400 uppercase" x-text="player.name.charAt(0)"></span>
                                            </template>
                                        </div>
                                        
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-bold text-gray-900 truncate" x-text="player.name"></p>
                                            <p class="text-xs text-gray-400 font-medium truncate" x-text="player.position || '—'"></p>
                                        </div>
                                        
                                        <template x-if="player.dorsal">
                                            <div class="shrink-0 w-8 h-8 rounded-lg flex items-center justify-center bg-gray-100">
                                                <span class="text-xs font-black text-gray-600" x-text="'#' + player.dorsal"></span>
                                            </div>
                                        </template>
                                    </li>
                                </template>
                            </ul>
                        </template>
                    </div>
                </div>
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->description): ?>
                <div x-show="descModal" x-cloak
                     class="fixed inset-0 z-50 flex items-center justify-center p-4"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0">
                    
                    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="descModal = false"></div>
                    
                    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[85vh] flex flex-col overflow-hidden"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         @click.stop>
                        
                        <div class="flex items-center justify-between px-5 sm:px-6 pt-5 pb-4 border-b border-gray-100 shrink-0">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-xl bg-gray-100 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-base font-black text-gray-900 truncate">Descripción y normativa</h3>
                                    <p class="text-xs text-gray-400 font-semibold mt-0.5 truncate"><?php echo e($tournament->name); ?></p>
                                </div>
                            </div>
                            <button @click="descModal = false" class="p-1.5 rounded-xl text-gray-400 hover:bg-gray-100 transition shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        
                        <div class="overflow-y-auto flex-1 px-5 sm:px-6 py-5">
                            <p class="text-[15px] sm:text-base text-gray-700 leading-7 sm:leading-8 whitespace-pre-line [&>br]:block [&>br]:content-['']"><?php echo e($tournament->description); ?></p>
                        </div>
                    </div>
                  
                </div>
                
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
           


            
            <div x-show="tab === 'ranking'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="space-y-8">
                    
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-5 flex items-center gap-3">
                            <span class="w-1.5 h-8 rounded-full inline-block shrink-0" style="background: var(--color-primary)"></span>
                            Máximos Goleadores
                        </h2>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($topScorers->isEmpty()): ?>
                            <div class="text-center py-16 bg-gray-50 border border-gray-100 rounded-2xl">
                                <div class="text-5xl mb-3 opacity-10">⚽</div>
                                <p class="text-gray-400 text-base font-semibold">No hay goleadores registrados aún.</p>
                            </div>
                        <?php else: ?>
                            <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm shadow-gray-200/60">
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm">
                                        <thead>
                                            <tr class="border-b border-gray-100 text-xs text-gray-400 uppercase tracking-wider font-bold">
                                                <th class="text-left px-3 sm:px-5 py-3 w-12">Pos</th>
                                                <th class="text-left px-3 sm:px-5 py-3">Jugador</th>
                                                <th class="text-left px-3 sm:px-5 py-3 hidden sm:table-cell">Equipo</th>
                                                <th class="text-center px-3 sm:px-4 py-3 text-gray-600">Goles</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-50">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $topScorers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $scorer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr class="hover:bg-gray-50/70 transition-colors duration-150">
                                                    <td class="px-3 sm:px-5 py-3 text-center">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($i === 0): ?>
                                                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-black text-white"
                                                                  style="background: linear-gradient(135deg, #FFD700, #FFA500)">🥇</span>
                                                        <?php elseif($i === 1): ?>
                                                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-black bg-gray-300 text-white">🥈</span>
                                                        <?php elseif($i === 2): ?>
                                                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-black bg-amber-600 text-white">🥉</span>
                                                        <?php else: ?>
                                                            <span class="text-gray-300 font-bold text-xs"><?php echo e($i + 1); ?></span>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </td>
                                                    <td class="px-3 sm:px-5 py-3">
                                                        <div class="flex items-center gap-2">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($scorer->player?->photoUrl()): ?>
                                                                <div class="w-8 h-8 rounded-lg overflow-hidden border border-gray-100 shrink-0">
                                                                    <img src="<?php echo e($scorer->player->photoUrl()); ?>" alt="<?php echo e($scorer->player->fullName()); ?>" class="w-full h-full object-cover">
                                                                </div>
                                                            <?php else: ?>
                                                                <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center shrink-0">
                                                                    <span class="text-xs font-black text-gray-400"><?php echo e(mb_substr($scorer->player?->fullName() ?? '?', 0, 1)); ?></span>
                                                                </div>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            <span class="text-gray-900 font-semibold text-xs sm:text-sm"><?php echo e($scorer->player?->fullName() ?? '—'); ?></span>
                                                        </div>
                                                    </td>
                                                    <td class="px-3 sm:px-5 py-3 hidden sm:table-cell">
                                                        <span class="text-gray-500 text-xs sm:text-sm"><?php echo e($scorer->team?->displayName() ?? '—'); ?></span>
                                                    </td>
                                                    <td class="px-3 sm:px-4 py-3 text-center">
                                                        <div class="inline-flex items-center gap-1.5">
                                                            <span class="text-gray-900 font-black text-base"><?php echo e($scorer->goals ?? 0); ?></span>
                                                            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                                <circle cx="10" cy="10" r="8" fill="white" stroke="currentColor" stroke-width="1.5"/>
                                                                <path d="M10 2 C 14 4, 14 6, 10 8 C 6 6, 6 4, 10 2 Z" fill="currentColor"/>
                                                                <path d="M10 12 C 14 14, 14 16, 10 18 C 6 16, 6 14, 10 12 Z" fill="currentColor"/>
                                                            </svg>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-5 flex items-center gap-3">
                            <span class="w-1.5 h-8 rounded-full inline-block shrink-0" style="background: var(--color-primary)"></span>
                            Tarjetas
                        </h2>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($playerCards->isEmpty()): ?>
                            <div class="text-center py-16 bg-gray-50 border border-gray-100 rounded-2xl">
                                <div class="text-5xl mb-3 opacity-10">🟨</div>
                                <p class="text-gray-400 text-base font-semibold">No hay tarjetas registradas aún.</p>
                            </div>
                        <?php else: ?>
                            <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm shadow-gray-200/60">
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm">
                                        <thead>
                                            <tr class="border-b border-gray-100 text-xs text-gray-400 uppercase tracking-wider font-bold">
                                                <th class="text-left px-3 sm:px-5 py-3">Jugador</th>
                                                <th class="text-left px-3 sm:px-5 py-3 hidden sm:table-cell">Equipo</th>
                                                <th class="text-center px-3 sm:px-4 py-3">🟨 Amarillas</th>
                                                <th class="text-center px-3 sm:px-4 py-3">🟥 Rojas</th>
                                                <th class="text-center px-3 sm:px-4 py-3 text-gray-600">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-50">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $playerCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr class="hover:bg-gray-50/70 transition-colors duration-150">
                                                    <td class="px-3 sm:px-5 py-3">
                                                        <div class="flex items-center gap-2">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($card->player?->photoUrl()): ?>
                                                                <div class="w-8 h-8 rounded-lg overflow-hidden border border-gray-100 shrink-0">
                                                                    <img src="<?php echo e($card->player->photoUrl()); ?>" alt="<?php echo e($card->player->fullName()); ?>" class="w-full h-full object-cover">
                                                                </div>
                                                            <?php else: ?>
                                                                <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center shrink-0">
                                                                    <span class="text-xs font-black text-gray-400"><?php echo e(mb_substr($card->player?->fullName() ?? '?', 0, 1)); ?></span>
                                                                </div>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            <span class="text-gray-900 font-semibold text-xs sm:text-sm"><?php echo e($card->player?->fullName() ?? '—'); ?></span>
                                                        </div>
                                                    </td>
                                                    <td class="px-3 sm:px-5 py-3 hidden sm:table-cell">
                                                        <span class="text-gray-500 text-xs sm:text-sm"><?php echo e($card->team?->displayName() ?? '—'); ?></span>
                                                    </td>
                                                    <td class="px-3 sm:px-4 py-3 text-center">
                                                        <span class="inline-flex items-center justify-center min-w-[2rem] px-2 py-1 rounded-lg <?php echo e($card->yellow_cards > 0 ? 'bg-yellow-100 text-yellow-700' : 'text-gray-300'); ?> font-bold text-sm">
                                                            <?php echo e($card->yellow_cards ?? 0); ?>

                                                        </span>
                                                    </td>
                                                    <td class="px-3 sm:px-4 py-3 text-center">
                                                        <span class="inline-flex items-center justify-center min-w-[2rem] px-2 py-1 rounded-lg <?php echo e($card->red_cards > 0 ? 'bg-red-100 text-red-700' : 'text-gray-300'); ?> font-bold text-sm">
                                                            <?php echo e($card->red_cards ?? 0); ?>

                                                        </span>
                                                    </td>
                                                    <td class="px-3 sm:px-4 py-3 text-center">
                                                        <span class="text-gray-900 font-black text-base"><?php echo e(($card->yellow_cards ?? 0) + ($card->red_cards ?? 0)); ?></span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
      

        
        <div x-show="showBases" x-cloak
             class="md:hidden fixed inset-0 z-50 flex flex-col justify-end"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="showBases = false"></div>
            <div class="relative bg-white rounded-t-3xl shadow-2xl max-h-[88vh] flex flex-col"
                 @click.stop>
                
                <div class="flex-shrink-0 pt-3 pb-4 px-5 border-b border-gray-100">
                    <div class="w-10 h-1 bg-gray-200 rounded-full mx-auto mb-3"></div>
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-black text-black"><?php echo e($tournament->name); ?></h2>
                        <button @click="showBases = false" class="p-1.5 rounded-xl text-gray-400 hover:bg-gray-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <div class="flex-1 overflow-y-auto px-5 py-5 space-y-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->description): ?>
                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Descripción y normativa</p>
                            <p class="text-[15px] text-gray-700 leading-7 whitespace-pre-line"><?php echo e($tournament->description); ?></p>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="space-y-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->start_date): ?>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-gray-100 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Fechas</p>
                                    <p class="text-sm font-semibold text-gray-800"><?php echo e($tournament->start_date->locale('es')->translatedFormat('d M Y')); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->end_date): ?> &mdash; <?php echo e($tournament->end_date->locale('es')->translatedFormat('d M Y')); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></p>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->location): ?>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-gray-100 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Sede</p>
                                    <p class="text-sm font-semibold text-gray-800"><?php echo e($tournament->location); ?></p>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->registration_deadline && $tournament->status === 'registration_open'): ?>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-amber-50 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-amber-500 uppercase tracking-widest">Plazo inscripción</p>
                                    <p class="text-sm font-semibold text-gray-800"><?php echo e($tournament->registration_deadline->locale('es')->translatedFormat('d M Y')); ?></p>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->registration_fee): ?>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-green-50 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Inscripción</p>
                                    <p class="text-sm font-semibold text-gray-800"><?php echo e(number_format($tournament->registration_fee, 2, ',', '.')); ?> &euro;</p>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->max_players_per_team): ?>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-gray-100 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Jugadores por equipo</p>
                                    <p class="text-sm font-semibold text-gray-800">Máx. <?php echo e($tournament->max_players_per_team); ?></p>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->min_age): ?>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-gray-100 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Edad mínima</p>
                                    <p class="text-sm font-semibold text-gray-800"><?php echo e($tournament->min_age); ?> años</p>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->player_registration_deadline): ?>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-gray-100 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Alta jugadores hasta</p>
                                    <p class="text-sm font-semibold text-gray-800"><?php echo e($tournament->player_registration_deadline->locale('es')->translatedFormat('d M Y')); ?></p>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tournament->team_type): ?>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-gray-100 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/></svg>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Modalidad</p>
                                    <p class="text-sm font-semibold text-gray-800"><?php echo e($tournament->team_type === 'school_teams' ? 'Escuelas Deportivas' : 'Torneo Abierto'); ?></p>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($teams->count()): ?>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-gray-100 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Equipos inscritos</p>
                                    <p class="text-sm font-semibold text-gray-800"><?php echo e($teams->count()); ?></p>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canRegister): ?>
                    <div class="flex-shrink-0 bg-white border-t border-gray-100 px-5 py-4">
                        <a href="<?php echo e(route('webclubs.team.register', $tournament)); ?>"
                           class="flex items-center justify-center gap-2 w-full py-3 rounded-2xl text-white font-bold text-sm shadow active:opacity-80"
                           style="background: linear-gradient(135deg, var(--color-primary), var(--color-secondary))">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                            Inscribir equipo
                        </a>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        
        <nav class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-sm border-t border-gray-100"
             style="padding-bottom: env(safe-area-inset-bottom, 0px)">
            <div class="flex">
                <button @click="tab = 'partidos'"
                        :class="tab === 'partidos' ? 'text-gray-900' : 'text-gray-400'"
                        class="flex-1 flex flex-col items-center justify-center py-3 gap-0.5 transition-colors relative">
                    <span :class="tab === 'partidos' ? 'opacity-100' : 'opacity-0'"
                          class="absolute top-0 left-1/2 -translate-x-1/2 w-8 h-0.5 rounded-full transition-opacity"
                          style="background: var(--color-primary)"></span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="text-[10px] font-bold uppercase tracking-wide">Partidos</span>
                </button>
                <button @click="tab = 'clasificacion'"
                        :class="tab === 'clasificacion' ? 'text-gray-900' : 'text-gray-400'"
                        class="flex-1 flex flex-col items-center justify-center py-3 gap-0.5 transition-colors relative">
                    <span :class="tab === 'clasificacion' ? 'opacity-100' : 'opacity-0'"
                          class="absolute top-0 left-1/2 -translate-x-1/2 w-8 h-0.5 rounded-full transition-opacity"
                          style="background: var(--color-primary)"></span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span class="text-[10px] font-bold uppercase tracking-wide">Clasificación</span>
                </button>
                <button @click="tab = 'equipos'"
                        :class="tab === 'equipos' ? 'text-gray-900' : 'text-gray-400'"
                        class="flex-1 flex flex-col items-center justify-center py-3 gap-0.5 transition-colors relative">
                    <span :class="tab === 'equipos' ? 'opacity-100' : 'opacity-0'"
                          class="absolute top-0 left-1/2 -translate-x-1/2 w-8 h-0.5 rounded-full transition-opacity"
                          style="background: var(--color-primary)"></span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="text-[10px] font-bold uppercase tracking-wide">Equipos</span>
                </button>
                <button @click="tab = 'ranking'"
                        :class="tab === 'ranking' ? 'text-gray-900' : 'text-gray-400'"
                        class="flex-1 flex flex-col items-center justify-center py-3 gap-0.5 transition-colors relative">
                    <span :class="tab === 'ranking' ? 'opacity-100' : 'opacity-0'"
                          class="absolute top-0 left-1/2 -translate-x-1/2 w-8 h-0.5 rounded-full transition-opacity"
                          style="background: var(--color-primary)"></span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none"/>
                        <path stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M12 2 C 8 6, 8 10, 12 12 M12 12 C 16 10, 16 6, 12 2 M12 12 C 8 14, 8 18, 12 22 M12 12 C 16 14, 16 18, 12 22 M2 12 C 6 8, 10 8, 12 12 M12 12 C 14 8, 18 8, 22 12"/>
                    </svg>
                    <span class="text-[10px] font-bold uppercase tracking-wide">Ranking</span>
                </button>
            </div>
        </nav>

        
        <?php if (isset($component)) { $__componentOriginala2330208f20b2ec932812bb858503157 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala2330208f20b2ec932812bb858503157 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.webclubs.sponsors','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('webclubs.sponsors'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala2330208f20b2ec932812bb858503157)): ?>
<?php $attributes = $__attributesOriginala2330208f20b2ec932812bb858503157; ?>
<?php unset($__attributesOriginala2330208f20b2ec932812bb858503157); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala2330208f20b2ec932812bb858503157)): ?>
<?php $component = $__componentOriginala2330208f20b2ec932812bb858503157; ?>
<?php unset($__componentOriginala2330208f20b2ec932812bb858503157); ?>
<?php endif; ?>
    </main>

</div><?php /**PATH C:\Users\Alberto Martín\Google Drive\PHP\Git Alberto\SVAclubsportal\resources\views\livewire\webclubs\tournament-detail.blade.php ENDPATH**/ ?>