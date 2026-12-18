<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Pemilihan - PEMIRA BEM UBSI Kab. Karawang</title>

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('apple-touch-icon.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @endif

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        @keyframes pulse-slow {
            0%, 100% { opacity: 0.55; transform: scale(1); }
            50% { opacity: 0.9; transform: scale(1.05); }
        }
        @keyframes countdown-pop {
            0% { opacity: 0; transform: scale(0.55); }
            35% { opacity: 1; transform: scale(1.08); }
            100% { opacity: 1; transform: scale(1); }
        }
        .animate-pulse-slow { animation: pulse-slow 6s ease-in-out infinite; }
        .animate-countdown-pop { animation: countdown-pop 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
    </style>
</head>
<body class="min-h-screen bg-[#0c0103] text-white antialiased selection:bg-[#940c10] selection:text-white relative overflow-x-hidden"
      x-data="resultRevealApp({
          candidates: @js($tally->values()),
          stats: @js($stats),
          totalVotes: {{ $totalVotes }},
          winnerIds: @js($winnerIds),
          isTie: {{ $isTie ? 'true' : 'false' }},
      })">

    <!-- Background Ambience -->
    <div class="fixed inset-0 pointer-events-none -z-10 bg-[radial-gradient(circle_at_50%_20%,#300409_0%,#140204_55%,#080102_100%)]">
        <div class="absolute -top-40 -left-40 w-[520px] h-[520px] bg-[#940c10]/35 rounded-full blur-[140px] animate-pulse-slow"></div>
        <div class="absolute -bottom-40 -right-40 w-[560px] h-[560px] bg-[#CE9501]/20 rounded-full blur-[150px] animate-pulse-slow" style="animation-delay: 2.5s;"></div>
    </div>

    <!-- Confetti Canvas -->
    <canvas x-ref="confettiCanvas" class="fixed inset-0 w-full h-full pointer-events-none z-40"></canvas>

    <!-- ================================================================== -->
    <!-- STAGE 0: INTRO / PEMBUKA PENGUMUMAN HASIL                          -->
    <!-- ================================================================== -->
    <section x-show="stage === 'intro'"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="min-h-screen flex flex-col items-center justify-center p-6 text-center relative">
        <div class="max-w-2xl w-full space-y-6">
            <div class="flex items-center justify-center gap-4">
                <img src="{{ asset('images/logo-ubsi.png') }}" alt="Logo UBSI" class="w-14 h-14 sm:w-16 sm:h-16 object-contain drop-shadow-lg">
                <img src="{{ asset('images/logo-bem-ubsi.png') }}" alt="Logo BEM UBSI" class="w-14 h-14 sm:w-16 sm:h-16 object-contain drop-shadow-lg">
                <img src="{{ asset('images/logo-kabinet.png') }}?v={{ file_exists(public_path('images/logo-kabinet.png')) ? filemtime(public_path('images/logo-kabinet.png')) : 1 }}" alt="Logo Kabinet" class="w-14 h-14 sm:w-16 sm:h-16 object-contain drop-shadow-lg">
            </div>

            <div class="space-y-2.5">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 border border-white/15 text-[#E5A900] text-xs font-extrabold uppercase tracking-widest">
                    <span class="w-2 h-2 rounded-full bg-[#E5A900] animate-pulse"></span>
                    {{ $period ? 'PEMIRA BEM UBSI KARAWANG ' . $period->academic_year : 'PEMIRA BEM UBSI KARAWANG' }}
                </span>

                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white leading-tight">
                    Pengumuman Hasil<br>
                    <span class="text-[#E5A900]">Pemilihan Umum Raya</span>
                </h1>

                <p class="text-sm sm:text-base text-slate-300 max-w-lg mx-auto leading-relaxed">
                    Rekapitulasi suara resmi berbasis kotak suara digital anonim. Tekan tombol di bawah ini untuk memulai animasi pengungkapan hasil.
                </p>
            </div>

            <div class="pt-2">
                <button type="button"
                        @click="startReveal()"
                        class="inline-flex items-center gap-3 px-8 py-4 rounded-2xl bg-gradient-to-r from-[#940c10] via-[#B51016] to-[#D71920] hover:from-[#7A0A0D] hover:to-[#B51016] text-white font-extrabold text-base sm:text-lg shadow-2xl shadow-red-950/60 border border-red-400/30 hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer">
                    <svg class="w-5 h-5 text-[#FFE27A]" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <polygon points="5 3 19 12 5 21 5 3"></polygon>
                    </svg>
                    <span>Tampilkan Hasil Pemilihan</span>
                </button>
            </div>
        </div>
    </section>

    <!-- ================================================================== -->
    <!-- STAGE 1: COUNTDOWN 3 - 2 - 1                                       -->
    <!-- ================================================================== -->
    <section x-show="stage === 'countdown'"
             x-cloak
             class="min-h-screen flex flex-col items-center justify-center p-6 text-center">
        <p class="text-xs sm:text-sm font-extrabold uppercase tracking-[0.3em] text-[#E5A900] mb-4">
            Menghitung Perolehan Suara
        </p>
        <div :key="countdownValue"
             class="w-36 h-36 sm:w-44 sm:h-44 rounded-full bg-gradient-to-br from-[#940c10] to-[#52000D] border-4 border-[#CE9501]/70 shadow-2xl shadow-red-900/70 flex items-center justify-center animate-countdown-pop">
            <span class="text-6xl sm:text-7xl font-black text-white" x-text="countdownValue"></span>
        </div>
    </section>

    <!-- ================================================================== -->
    <!-- STAGE 2: REVEAL HASIL & PEMENANG                                   -->
    <!-- ================================================================== -->
    <section x-show="stage === 'results'"
             x-cloak
             x-transition:enter="transition ease-out duration-500"
             x-transition:enter-start="opacity-0 translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="min-h-screen flex flex-col max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-5 sm:py-7">

        <!-- Top Bar -->
        <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-2 shrink-0">
                    <img src="{{ asset('images/logo-ubsi.png') }}" alt="UBSI" class="w-10 h-10 object-contain">
                    <img src="{{ asset('images/logo-bem-ubsi.png') }}" alt="BEM UBSI" class="w-10 h-10 object-contain">
                    <img src="{{ asset('images/logo-kabinet.png') }}?v={{ file_exists(public_path('images/logo-kabinet.png')) ? filemtime(public_path('images/logo-kabinet.png')) : 1 }}" alt="Kabinet" class="w-10 h-10 object-contain">
                </div>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-[#E5A900]">
                            Hasil Resmi PEMIRA {{ $period->academic_year ?? '2027' }}
                        </span>
                        @if($period)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $period->isVotingClosed() ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30' : 'bg-amber-500/20 text-amber-300 border border-amber-400/30' }}">
                                {{ $period->isVotingClosed() ? 'Pemilihan Selesai' : 'Pemilihan Berlangsung' }}
                            </span>
                        @endif
                    </div>
                    <h1 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">
                        BEM UBSI Kabupaten Karawang
                    </h1>
                </div>
            </div>

            <div class="flex items-center gap-2.5 self-start sm:self-auto">
                <button type="button"
                        @click="startReveal()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/15 border border-white/15 text-xs font-bold text-white transition-all cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                        <path d="M3 3v5h5" />
                    </svg>
                    <span>Putar Ulang</span>
                </button>
                <button type="button"
                        onclick="window.location.reload()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#CE9501] hover:bg-[#B58200] text-xs font-extrabold text-slate-950 transition-all cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                        <path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67" />
                    </svg>
                    <span>Refresh Data</span>
                </button>
            </div>
        </header>

        <!-- Ringkasan Statistik -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 my-5">
            <div class="rounded-2xl bg-white/[0.06] border border-white/10 p-4">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-300 block">Total Suara Masuk</span>
                <span class="text-2xl sm:text-3xl font-black text-white mt-1 block" x-text="formatNumber(animatedStats.totalVotes)">0</span>
            </div>
            <div class="rounded-2xl bg-white/[0.06] border border-white/10 p-4">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-300 block">Hadir (Buku Tamu)</span>
                <span class="text-2xl sm:text-3xl font-black text-white mt-1 block" x-text="formatNumber(animatedStats.totalPresent)">0</span>
            </div>
            <div class="rounded-2xl bg-white/[0.06] border border-white/10 p-4">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-300 block">Total Pemilih (DPT)</span>
                <span class="text-2xl sm:text-3xl font-black text-white mt-1 block" x-text="formatNumber(stats.total_students)">0</span>
            </div>
            <div class="rounded-2xl bg-white/[0.06] border border-white/10 p-4">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-300 block">Tingkat Partisipasi</span>
                <span class="text-2xl sm:text-3xl font-black text-[#E5A900] mt-1 block" x-text="animatedStats.turnout.toFixed(1) + '%'">0.0%</span>
            </div>
        </div>

        <!-- Status Jika Belum Ada Suara atau Imbang -->
        <div x-show="revealDone && totalVotes === 0" x-cloak
             class="rounded-2xl bg-white/[0.06] border border-white/15 p-6 text-center mb-5">
            <p class="text-base font-extrabold text-[#E5A900]">Belum Ada Suara Masuk</p>
            <p class="text-xs text-slate-300 mt-1">Kotak suara masih kosong. Hasil pemenang akan muncul setelah pemilih mencoblos.</p>
        </div>

        <div x-show="revealDone && isTie && totalVotes > 0" x-cloak
             class="rounded-2xl bg-amber-500/15 border border-amber-400/40 p-4 text-center mb-5">
            <p class="text-sm font-extrabold text-[#FFE27A]">Perolehan Suara Teratas Imbang</p>
            <p class="text-xs text-amber-100 mt-0.5">Terdapat lebih dari satu pasangan calon dengan perolehan suara tertinggi yang sama.</p>
        </div>

        <!-- Daftar Kartu Paslon (Diurutkan dari Suara Tertinggi) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5 flex-1 items-stretch">
            <template x-for="(item, idx) in candidates" :key="item.id">
                <div class="rounded-3xl border p-5 sm:p-6 flex flex-col justify-between transition-all duration-500 relative overflow-hidden"
                     :class="revealDone && isWinner(item.id)
                         ? 'bg-gradient-to-b from-[#2e070c] to-[#170306] border-[#CE9501] ring-2 ring-[#CE9501]/40 shadow-2xl shadow-amber-900/25 scale-[1.01]'
                         : 'bg-white/[0.06] border-white/10'">

                    <!-- Badge Pemenang / Peringkat -->
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-white/10 text-white border border-white/15"
                              x-text="'Paslon 0' + item.candidate_number"></span>

                        <span x-show="revealDone && isWinner(item.id)"
                              x-transition.opacity.duration.400ms
                              class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-[#CE9501] text-slate-950 shadow-md">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6" />
                                <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18" />
                                <path d="M4 22h16" />
                                <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22" />
                                <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22" />
                                <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z" />
                            </svg>
                            <span x-text="isTie ? 'Suara Tertinggi (Imbang)' : 'Perolehan Tertinggi'"></span>
                        </span>
                    </div>

                    <!-- Foto & Nama Paslon -->
                    <div class="space-y-3">
                        <div class="w-full aspect-[4/3] rounded-2xl overflow-hidden bg-black/30 border border-white/10 flex items-center justify-center">
                            <template x-if="item.photo_url">
                                <img :src="item.photo_url" :alt="item.chairman_name" class="w-full h-full object-cover object-top">
                            </template>
                            <template x-if="!item.photo_url">
                                <span class="text-4xl font-black text-[#E5A900]" x-text="'0' + item.candidate_number"></span>
                            </template>
                        </div>

                        <div>
                            <h2 class="text-base sm:text-lg font-extrabold text-white leading-snug" x-text="item.chairman_name"></h2>
                            <p class="text-xs sm:text-sm font-semibold text-slate-300 mt-0.5" x-text="'& ' + item.vice_chairman_name"></p>
                        </div>
                    </div>

                    <!-- Perolehan Suara & Progress Bar -->
                    <div class="pt-4 mt-4 border-t border-white/10 space-y-2">
                        <div class="flex items-end justify-between gap-2">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Perolehan Suara</span>
                                <span class="text-2xl sm:text-3xl font-black text-white" x-text="formatNumber(animatedVotes[item.id] ?? 0)">0</span>
                                <span class="text-xs font-semibold text-slate-300">suara</span>
                            </div>
                            <span class="text-lg sm:text-xl font-black"
                                  :class="revealDone && isWinner(item.id) ? 'text-[#E5A900]' : 'text-slate-200'"
                                  x-text="(animatedPct[item.id] ?? 0).toFixed(1) + '%'">0.0%</span>
                        </div>

                        <div class="w-full h-2.5 rounded-full bg-white/10 overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-150"
                                 :class="revealDone && isWinner(item.id) ? 'bg-gradient-to-r from-[#CE9501] to-[#FFE27A]' : 'bg-gradient-to-r from-[#940c10] to-[#ef4444]'"
                                 :style="'width: ' + Math.min(100, (animatedPct[item.id] ?? 0)) + '%'"></div>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <footer class="pt-5 mt-5 border-t border-white/10 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} Panitia PEMIRA BEM UBSI Kampus Kabupaten Karawang. Data dihitung langsung dari kotak suara anonim.
        </footer>
    </section>

    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('resultRevealApp', (config) => ({
            stage: 'intro', // 'intro' | 'countdown' | 'results'
            countdownValue: 3,
            candidates: config.candidates || [],
            stats: config.stats || { total_students: 0, total_present: 0, total_voted: 0, turnout_percentage: 0 },
            totalVotes: config.totalVotes || 0,
            winnerIds: config.winnerIds || [],
            isTie: Boolean(config.isTie),
            revealDone: false,
            animatedVotes: {},
            animatedPct: {},
            animatedStats: { totalVotes: 0, totalPresent: 0, turnout: 0 },
            rafId: null,
            countdownTimer: null,

            isWinner(id) {
                return this.winnerIds.includes(id);
            },

            formatNumber(num) {
                return new Intl.NumberFormat('id-ID').format(Math.round(num || 0));
            },

            startReveal() {
                if (this.countdownTimer) clearInterval(this.countdownTimer);
                if (this.rafId) cancelAnimationFrame(this.rafId);

                this.revealDone = false;
                this.countdownValue = 3;
                this.stage = 'countdown';

                this.candidates.forEach((c) => {
                    this.animatedVotes[c.id] = 0;
                    this.animatedPct[c.id] = 0;
                });
                this.animatedStats = { totalVotes: 0, totalPresent: 0, turnout: 0 };

                this.countdownTimer = setInterval(() => {
                    this.countdownValue--;
                    if (this.countdownValue <= 0) {
                        clearInterval(this.countdownTimer);
                        this.stage = 'results';
                        this.$nextTick(() => this.animateNumbers());
                    }
                }, 750);
            },

            animateNumbers() {
                const duration = 1800;
                const start = performance.now();

                const step = (now) => {
                    const elapsed = now - start;
                    const t = Math.min(1, elapsed / duration);
                    const eased = 1 - Math.pow(1 - t, 3);

                    this.candidates.forEach((c) => {
                        this.animatedVotes[c.id] = Math.round((c.total_votes || 0) * eased);
                        this.animatedPct[c.id] = (c.percentage || 0) * eased;
                    });

                    this.animatedStats = {
                        totalVotes: Math.round((this.totalVotes || 0) * eased),
                        totalPresent: Math.round((this.stats.total_present || 0) * eased),
                        turnout: (this.stats.turnout_percentage || 0) * eased,
                    };

                    if (t < 1) {
                        this.rafId = requestAnimationFrame(step);
                    } else {
                        this.revealDone = true;
                        if (this.totalVotes > 0) {
                            this.launchConfetti();
                        }
                    }
                };

                this.rafId = requestAnimationFrame(step);
            },

            launchConfetti() {
                const canvas = this.$refs.confettiCanvas;
                if (!canvas) return;
                const ctx = canvas.getContext('2d');
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;

                const colors = ['#CE9501', '#FFE27A', '#940c10', '#ef4444', '#ffffff'];
                const pieces = Array.from({ length: 90 }, () => ({
                    x: Math.random() * canvas.width,
                    y: Math.random() * -canvas.height * 0.5,
                    w: Math.random() * 8 + 4,
                    h: Math.random() * 5 + 3,
                    vy: Math.random() * 3 + 2.2,
                    vx: (Math.random() - 0.5) * 2.2,
                    rot: Math.random() * Math.PI * 2,
                    vrot: (Math.random() - 0.5) * 0.14,
                    color: colors[Math.floor(Math.random() * colors.length)],
                    alpha: 1,
                }));

                const tick = () => {
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    let active = false;

                    pieces.forEach((p) => {
                        p.x += p.vx;
                        p.y += p.vy;
                        p.rot += p.vrot;
                        if (p.y > canvas.height * 0.75) {
                            p.alpha = Math.max(0, p.alpha - 0.02);
                        }
                        if (p.alpha > 0 && p.y < canvas.height + 20) {
                            active = true;
                            ctx.save();
                            ctx.globalAlpha = p.alpha;
                            ctx.translate(p.x, p.y);
                            ctx.rotate(p.rot);
                            ctx.fillStyle = p.color;
                            ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
                            ctx.restore();
                        }
                    });

                    if (active) {
                        requestAnimationFrame(tick);
                    } else {
                        ctx.clearRect(0, 0, canvas.width, canvas.height);
                    }
                };

                requestAnimationFrame(tick);
            }
        }));
    });
    </script>
</body>
</html>
