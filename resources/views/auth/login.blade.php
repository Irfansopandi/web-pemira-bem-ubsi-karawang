<x-layouts.auth title="Bilik Suara">
    <div class="w-full max-w-4xl lg:max-w-5xl xl:max-w-[1040px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-7 sm:gap-8 lg:gap-10 xl:gap-12 items-stretch justify-center">
        
        <!-- ======================================================== -->
        <!-- KARTU 1 (SEBELAH KIRI): TAHAPAN E-VOTING (GLASSMORPHISM) -->
        <!-- ======================================================== -->
        <div class="lg:col-span-5 bg-[#180306]/70 backdrop-blur-2xl border border-white/10 rounded-2xl xl:rounded-3xl shadow-2xl shadow-black/60 p-4 sm:p-5 xl:p-6 flex flex-col justify-between transition-all duration-300 hover:border-white/20">
            
            <!-- Header Kartu Kiri: Icon Ballot + Judul Tahapan -->
            <div class="flex items-center gap-3 mb-3 xl:mb-4">
                <!-- Red Glowing Square Icon Box -->
                <div class="w-10 h-10 xl:w-11 xl:h-11 rounded-xl bg-gradient-to-br from-[#D71920] to-[#7A0A0D] shadow-md shadow-red-700/50 border border-red-400/30 flex items-center justify-center shrink-0">
                    <!-- Ballot Box with Checkmark SVG -->
                    <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 10h16v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V10z" />
                        <path d="M2 10h20" />
                        <path d="M9 10v-1a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v1" />
                        <path d="M8 5h8v4H8z" fill="white" fill-opacity="0.25" />
                        <polyline points="10 7 11.5 8.5 14 6" stroke="white" stroke-width="1.8" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-sm xl:text-base font-extrabold text-white tracking-wider uppercase leading-tight">
                        ALUR E-VOTING TPS
                    </h3>
                    <p class="text-[10px] xl:text-[11px] font-bold text-[#E5A900] tracking-wider uppercase mt-0.5 truncate">
                        PEMIRA BEM UBSI Kab.Karawang
                    </p>
                </div>
            </div>

            <!-- Body Kartu Kiri: Daftar 4 Tahapan E-Voting dengan Garis Vertikal & Pill Transparan -->
            <div class="relative space-y-2 xl:space-y-2.5 my-auto">
                <!-- Garis Penghubung Vertikal Antar Tahap -->
                <div class="absolute left-3.5 top-3 bottom-3 w-[2px] bg-white/10 -z-0"></div>

                <!-- Tahap 1: Registrasi Buku Tamu & Verifikasi NIM -->
                <div class="relative z-10 flex items-center gap-2.5 group">
                    <div class="w-7 h-7 rounded-full bg-gradient-to-br from-[#FF5E3A] to-[#D71920] text-white font-bold text-[11px] flex items-center justify-center shadow-md shadow-red-900/50 ring-2 ring-[#180306] shrink-0">
                        1
                    </div>
                    <div class="flex-1 bg-white/[0.05] group-hover:bg-white/[0.08] border border-white/10 rounded-xl p-2.5 xl:p-3 flex items-center gap-2.5 transition-all duration-200">
                        <div class="w-8 h-8 rounded-lg bg-white/[0.07] border border-white/10 flex items-center justify-center text-white/90 shrink-0 group-hover:scale-105 group-hover:bg-white/[0.12] transition-transform">
                            <!-- User Check / Book Icon -->
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <polyline points="16 11 18 13 22 9" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-[11px] xl:text-xs font-bold text-white uppercase tracking-wide">
                                BUKU TAMU & INPUT NIM
                            </h4>
                            <p class="text-[10px] xl:text-[11px] text-slate-300 leading-snug font-normal mt-0.5">
                                Isi buku tamu di meja panitia TPS, lalu cukup ketik NIM Anda di bilik suara tanpa perlu sandi.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tahap 2: Tinjau Paslon & Visi Misi -->
                <div class="relative z-10 flex items-center gap-2.5 group">
                    <div class="w-7 h-7 rounded-full bg-gradient-to-br from-[#FF5E3A] to-[#D71920] text-white font-bold text-[11px] flex items-center justify-center shadow-md shadow-red-900/50 ring-2 ring-[#180306] shrink-0">
                        2
                    </div>
                    <div class="flex-1 bg-white/[0.05] group-hover:bg-white/[0.08] border border-white/10 rounded-xl p-2.5 xl:p-3 flex items-center gap-2.5 transition-all duration-200">
                        <div class="w-8 h-8 rounded-lg bg-white/[0.07] border border-white/10 flex items-center justify-center text-white/90 shrink-0 group-hover:scale-105 group-hover:bg-white/[0.12] transition-transform">
                            <!-- Users / Paslon Icon -->
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-[11px] xl:text-xs font-bold text-white uppercase tracking-wide">
                                TINJAU PASLON BEM
                            </h4>
                            <p class="text-[10px] xl:text-[11px] text-slate-300 leading-snug font-normal mt-0.5">
                                Pelajari visi, misi, dan program kerja pasangan calon Ketua & Wakil Ketua BEM.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tahap 3: Gunakan Hak Suara -->
                <div class="relative z-10 flex items-center gap-2.5 group">
                    <div class="w-7 h-7 rounded-full bg-gradient-to-br from-[#FF5E3A] to-[#D71920] text-white font-bold text-[11px] flex items-center justify-center shadow-md shadow-red-900/50 ring-2 ring-[#180306] shrink-0">
                        3
                    </div>
                    <div class="flex-1 bg-white/[0.05] group-hover:bg-white/[0.08] border border-white/10 rounded-xl p-2.5 xl:p-3 flex items-center gap-2.5 transition-all duration-200">
                        <div class="w-8 h-8 rounded-lg bg-white/[0.07] border border-white/10 flex items-center justify-center text-white/90 shrink-0 group-hover:scale-105 group-hover:bg-white/[0.12] transition-transform">
                            <!-- Checklist / Vote Icon -->
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <line x1="8" y1="6" x2="21" y2="6"></line>
                                <line x1="8" y1="12" x2="21" y2="12"></line>
                                <line x1="8" y1="18" x2="21" y2="18"></line>
                                <polyline points="3 6 4 7 6 5"></polyline>
                                <polyline points="3 12 4 13 6 11"></polyline>
                                <polyline points="3 18 4 19 6 17"></polyline>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-[11px] xl:text-xs font-bold text-white uppercase tracking-wide">
                                COBLOS PILIHAN ANDA
                            </h4>
                            <p class="text-[10px] xl:text-[11px] text-slate-300 leading-snug font-normal mt-0.5">
                                Tentukan pilihan terbaik Anda di bilik suara digital secara langsung, bebas, dan rahasia.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tahap 4: Konfirmasi & Tanda Terima -->
                <div class="relative z-10 flex items-center gap-2.5 group">
                    <div class="w-7 h-7 rounded-full bg-gradient-to-br from-[#FF5E3A] to-[#D71920] text-white font-bold text-[11px] flex items-center justify-center shadow-md shadow-red-900/50 ring-2 ring-[#180306] shrink-0">
                        4
                    </div>
                    <div class="flex-1 bg-white/[0.05] group-hover:bg-white/[0.08] border border-white/10 rounded-xl p-2.5 xl:p-3 flex items-center gap-2.5 transition-all duration-200">
                        <div class="w-8 h-8 rounded-lg bg-white/[0.07] border border-white/10 flex items-center justify-center text-white/90 shrink-0 group-hover:scale-105 group-hover:bg-white/[0.12] transition-transform">
                            <!-- Confirmation / Shield Check Icon -->
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                <polyline points="22 4 12 14.01 9 11.01" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-[11px] xl:text-xs font-bold text-white uppercase tracking-wide">
                                SELESAI & TANDA TERIMA
                            </h4>
                            <p class="text-[10px] xl:text-[11px] text-slate-300 leading-snug font-normal mt-0.5">
                                Suara dienkripsi secara anonim dan Anda menerima bukti tanda terima resmi pemilih.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Kartu Kiri: Asas Pemira UBSI Karawang (Murni Tanpa Badge) -->
            <div class="mt-3 xl:mt-4 bg-white/[0.05] border border-white/10 rounded-xl py-2.5 px-3.5 xl:px-4 flex items-center gap-2.5">
                <div class="w-4 h-4 rounded-full bg-red-600/40 border border-red-500/60 text-red-300 flex items-center justify-center text-[10px] font-bold shrink-0">
                    i
                </div>
                <p class="text-[11px] text-slate-200">
                    <span class="text-[#FF4D4D] font-bold">Asas Pemilihan:</span> Langsung, Umum, Bebas, Rahasia, Jujur & Adil.
                </p>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- KARTU 2 (SEBELAH KANAN): FORMULIR BILIK SUARA MAHASISWA -->
        <!-- ======================================================== -->
        <div class="lg:col-span-7 bg-white rounded-2xl xl:rounded-3xl shadow-2xl shadow-black/70 overflow-hidden flex flex-col justify-between border border-white/10">
            
            <!-- Header Kartu Kanan: Background Gradient Maroon & Wave Divider -->
            <div class="bg-gradient-to-b from-[#52000D] via-[#7A0A0D] to-[#940C10] px-5 sm:px-6 xl:px-7 pt-4 sm:pt-5 pb-6 sm:pb-7 text-center text-white relative overflow-hidden">
                
                <!-- Foto Gedung Kampus UBSI Cikampek (Sebelah Kiri) dengan Gradasi Halus -->
                <div class="absolute left-0 top-0 bottom-0 w-5/12 sm:w-1/2 pointer-events-none select-none overflow-hidden z-0">
                    <img 
                        src="{{ asset('images/kampus/Cikampek.png') }}" 
                        alt="UBSI Kampus Cikampek" 
                        class="w-full h-full object-cover object-center opacity-30 mix-blend-luminosity filter contrast-125 [mask-image:linear-gradient(to_right,rgba(0,0,0,1)_20%,rgba(0,0,0,0)_100%)] [-webkit-mask-image:linear-gradient(to_right,rgba(0,0,0,1)_20%,rgba(0,0,0,0)_100%)]"
                    >
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-[#7A0A0D]/50 to-[#7A0A0D]"></div>
                </div>

                <!-- Foto Gedung Kampus UBSI Karawang (Sebelah Kanan) dengan Gradasi Halus -->
                <div class="absolute right-0 top-0 bottom-0 w-5/12 sm:w-1/2 pointer-events-none select-none overflow-hidden z-0">
                    <img 
                        src="{{ asset('images/kampus/Karawang.png') }}" 
                        alt="UBSI Kampus Kabupaten Karawang" 
                        class="w-full h-full object-cover object-center opacity-30 mix-blend-luminosity filter contrast-125 [mask-image:linear-gradient(to_left,rgba(0,0,0,1)_20%,rgba(0,0,0,0)_100%)] [-webkit-mask-image:linear-gradient(to_left,rgba(0,0,0,1)_20%,rgba(0,0,0,0)_100%)]"
                    >
                    <div class="absolute inset-0 bg-gradient-to-l from-transparent via-[#7A0A0D]/50 to-[#7A0A0D]"></div>
                </div>

                <!-- Ambient Shading Tengah agar Teks Tetap Sangat Terbaca & Kontras Tinggi -->
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_50%,rgba(122,10,13,0.85)_0%,rgba(82,0,13,0.4)_70%,transparent_100%)] pointer-events-none z-0"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-[#52000D]/70 via-transparent to-[#940C10] pointer-events-none z-0"></div>

                <!-- 3 Logo Resmi: Universitas BSI, BEM UBSI, Kabinet/PEMIRA -->
                <div class="relative z-10 flex items-center justify-center gap-3 sm:gap-3.5 mb-1.5 sm:mb-2">
                    <img src="{{ asset('images/logo-ubsi.png') }}" alt="Logo Universitas BSI" class="w-10 h-10 sm:w-11 sm:h-11 object-contain drop-shadow-md hover:scale-105 transition-transform duration-200">
                    <img src="{{ asset('images/logo-bem-ubsi.png') }}" alt="Logo BEM UBSI Kab.Karawang" class="w-10 h-10 sm:w-11 sm:h-11 object-contain drop-shadow-md hover:scale-105 transition-transform duration-200">
                    <img src="{{ asset('images/logo-kabinet.png') }}?v={{ file_exists(public_path('images/logo-kabinet.png')) ? filemtime(public_path('images/logo-kabinet.png')) : 1 }}" alt="Logo Kabinet BEM UBSI Kab.Karawang" class="w-10 h-10 sm:w-11 sm:h-11 object-contain drop-shadow-md hover:scale-105 transition-transform duration-200">
                </div>

                <!-- Judul Utama Diapit Golden Laurel Wreath (Daun Emas) -->
                <div class="relative z-10 flex items-center justify-center gap-1.5 sm:gap-2">
                    <!-- Left Laurel Branch -->
                    <svg class="w-6 h-9 sm:w-7 sm:h-10 text-[#E5A900] shrink-0" viewBox="0 0 32 54" fill="currentColor">
                        <path d="M26 50C22 36 14 24 18 4" stroke="#E5A900" stroke-width="1.8" fill="none" stroke-linecap="round"/>
                        <path d="M24 47C20 45 16 48 14 51C18 52 22 51 24 47Z"/>
                        <path d="M23 39C17 37 12 39 9 43C14 44 19 43 23 39Z"/>
                        <path d="M27 41C30 38 31 34 29 30C26 33 26 37 27 41Z"/>
                        <path d="M20 31C14 28 9 29 6 34C11 35 16 34 20 31Z"/>
                        <path d="M25 32C28 28 29 23 26 19C24 23 24 28 25 32Z"/>
                        <path d="M19 22C13 18 9 19 6 24C11 25 16 24 19 22Z"/>
                        <path d="M22 23C25 18 25 13 22 9C20 13 21 18 22 23Z"/>
                        <path d="M18 14C13 10 10 10 7 15C11 16 15 15 18 14Z"/>
                        <path d="M20 13C21 8 20 4 17 1C15 5 17 10 20 13Z"/>
                    </svg>

                    <!-- Title Text -->
                    <div class="text-center">
                        <h2 class="text-base sm:text-lg xl:text-xl font-extrabold tracking-wider text-white uppercase leading-tight">
                            PEMILIHAN UMUM RAYA
                        </h2>
                        <p class="text-[11px] sm:text-xs font-bold text-[#E5A900] tracking-widest uppercase mt-0.5">
                            BEM UBSI KABUPATEN KARAWANG
                        </p>
                    </div>

                    <!-- Right Laurel Branch (Mirrored) -->
                    <svg class="w-6 h-9 sm:w-7 sm:h-10 text-[#E5A900] shrink-0 transform -scale-x-100" viewBox="0 0 32 54" fill="currentColor">
                        <path d="M26 50C22 36 14 24 18 4" stroke="#E5A900" stroke-width="1.8" fill="none" stroke-linecap="round"/>
                        <path d="M24 47C20 45 16 48 14 51C18 52 22 51 24 47Z"/>
                        <path d="M23 39C17 37 12 39 9 43C14 44 19 43 23 39Z"/>
                        <path d="M27 41C30 38 31 34 29 30C26 33 26 37 27 41Z"/>
                        <path d="M20 31C14 28 9 29 6 34C11 35 16 34 20 31Z"/>
                        <path d="M25 32C28 28 29 23 26 19C24 23 24 28 25 32Z"/>
                        <path d="M19 22C13 18 9 19 6 24C11 25 16 24 19 22Z"/>
                        <path d="M22 23C25 18 25 13 22 9C20 13 21 18 22 23Z"/>
                        <path d="M18 14C13 10 10 10 7 15C11 16 15 15 18 14Z"/>
                        <path d="M20 13C21 8 20 4 17 1C15 5 17 10 20 13Z"/>
                    </svg>
                </div>

                <!-- Subtext Petunjuk Akses -->
                <p class="relative z-10 text-[11px] sm:text-xs text-slate-200 mt-1 sm:mt-1.5 font-normal max-w-sm mx-auto leading-relaxed">
                    Bilik Suara Digital — Silakan masukkan NIM Anda setelah mengisi buku tamu TPS.
                </p>

                <!-- Pemisah Garis Gelombang Organik (SVG Wave Divider) -->
                <div class="absolute -bottom-[1px] left-0 right-0 w-full overflow-hidden leading-none z-10 pointer-events-none">
                    <svg class="w-full h-5 sm:h-6 block text-white" viewBox="0 0 1000 100" preserveAspectRatio="none">
                        <path d="M 0,40 C 300,40 450,85 700,75 C 850,70 950,45 1000,35 L 1000,100 L 0,100 Z" fill="currentColor"></path>
                    </svg>
                </div>
            </div>

            <!-- Body Kartu Kanan: Form Input Putih Bersih (Pure White Section Khusus Pemilih) -->
            <div class="px-5 sm:px-6 xl:px-7 py-4 sm:py-5 flex-1 flex flex-col justify-center bg-white"
                 x-data="{
                     loginMode: @js($errors->any() ? old('login_type', 'student') : ''),
                     identifierValue: @js(old('identifier', '')),
                     isSubmitting: false,
                     captchaQuestion: @js($captchaQuestion ?? ''),
                     captchaAnswer: '',
                     captchaVerified: {{ session('login_captcha_verified') ? 'true' : 'false' }},
                     captchaChecking: false,
                     captchaError: '',
                     init() {
                         this.$nextTick(() => this.drawCaptcha());
                     },
                     drawCaptcha() {
                         const canvas = this.$refs.captchaCanvas;
                         if (!canvas || !this.captchaQuestion) return;
                         const ctx = canvas.getContext('2d');
                         const dpr = window.devicePixelRatio || 1;
                         const width = canvas.clientWidth || 160;
                         const height = canvas.clientHeight || 44;
                         canvas.width = width * dpr;
                         canvas.height = height * dpr;
                         ctx.scale(dpr, dpr);

                         // Latar belakang abu-abu sangat terang dengan tekstur titik halus
                         ctx.fillStyle = '#F8FAFC';
                         ctx.fillRect(0, 0, width, height);

                         for (let i = 0; i < 80; i++) {
                             ctx.fillStyle = `rgba(148, 163, 184, ${Math.random() * 0.35 + 0.1})`;
                             ctx.beginPath();
                             ctx.arc(Math.random() * width, Math.random() * height, Math.random() * 1.1 + 0.3, 0, Math.PI * 2);
                             ctx.fill();
                         }

                         // Garis tipis acak anti-OCR
                         for (let i = 0; i < 2; i++) {
                             ctx.strokeStyle = 'rgba(148, 163, 184, 0.28)';
                             ctx.lineWidth = 1;
                             ctx.beginPath();
                             ctx.moveTo(0, Math.random() * height);
                             ctx.bezierCurveTo(
                                 width * 0.33, Math.random() * height,
                                 width * 0.66, Math.random() * height,
                                 width, Math.random() * height
                             );
                             ctx.stroke();
                         }

                         // Render karakter soal matematika bergaya tulisan tangan
                         const chars = this.captchaQuestion.split('');
                         const spacing = Math.min(16, (width - 20) / Math.max(chars.length, 1));
                         const startX = (width - (chars.length - 1) * spacing) / 2;
                         ctx.textAlign = 'center';
                         ctx.textBaseline = 'middle';
                         ctx.fillStyle = '#1E293B';

                         chars.forEach((ch, idx) => {
                             ctx.save();
                             const x = startX + idx * spacing;
                             const y = height / 2 + (Math.random() * 4 - 2);
                             const angle = (Math.random() * 0.16) - 0.08;
                             ctx.translate(x, y);
                             ctx.rotate(angle);
                             ctx.font = 'italic 600 19px \'Segoe Print\', \'Comic Sans MS\', \'Instrument Sans\', cursive, sans-serif';
                             ctx.fillText(ch, 0, 0);
                             ctx.restore();
                         });
                     },
                     async refreshCaptcha() {
                         if (this.captchaVerified || this.captchaChecking) return;
                         this.captchaError = '';
                         this.captchaAnswer = '';
                         try {
                             const res = await fetch('{{ route('login.captcha.refresh') }}', {
                                 method: 'POST',
                                 headers: {
                                     'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                     'Accept': 'application/json',
                                 },
                             });
                             const data = await res.json();
                             if (data.question) {
                                 this.captchaQuestion = data.question;
                                 this.$nextTick(() => this.drawCaptcha());
                             }
                         } catch (e) {
                             this.captchaError = 'Gagal memuat soal baru. Silakan coba lagi.';
                         }
                     },
                     selectMode(mode) {
                         this.loginMode = mode;
                         this.identifierValue = '';
                         this.captchaError = '';
                         this.$nextTick(() => {
                             this.drawCaptcha();
                             this.$refs.identifierInput?.focus();
                         });
                     },
                     async verifyCaptcha() {
                         if (this.captchaVerified || this.captchaChecking) return;
                         if (this.captchaAnswer.trim() === '') {
                             this.captchaError = 'Masukkan jawaban Anda terlebih dahulu.';
                             return;
                         }
                         this.captchaChecking = true;
                         this.captchaError = '';
                         try {
                             const res = await fetch('{{ route('login.captcha.verify') }}', {
                                 method: 'POST',
                                 headers: {
                                     'Content-Type': 'application/json',
                                     'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                     'Accept': 'application/json',
                                 },
                                 body: JSON.stringify({ answer: this.captchaAnswer.trim() }),
                             });
                             const data = await res.json();
                             if (res.ok && data.verified) {
                                 this.captchaVerified = true;
                                 this.captchaError = '';
                             } else {
                                 this.captchaVerified = false;
                                 this.captchaAnswer = '';
                                 this.captchaError = data.message || 'Jawaban kurang tepat.';
                                 if (data.question) {
                                     this.captchaQuestion = data.question;
                                     this.$nextTick(() => this.drawCaptcha());
                                 }
                             }
                         } catch (e) {
                             this.captchaError = 'Terjadi gangguan saat memverifikasi. Silakan coba lagi.';
                         } finally {
                             this.captchaChecking = false;
                         }
                     }
                 }">
                
                <div class="w-full max-w-md mx-auto my-auto space-y-2.5">
                    <!-- ALERT INFO (Misal: setelah voting atau redirect) -->
                    @if (session('info'))
                        <div class="p-3 rounded-xl bg-amber-50/90 border border-amber-200 text-amber-800 flex items-start gap-2.5 shadow-sm">
                            <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                            <div class="text-[11px] sm:text-xs">
                                <span class="font-bold block text-amber-900">Informasi Pemilih</span>
                                <span class="text-amber-700 font-normal leading-relaxed">{{ session('info') }}</span>
                            </div>
                        </div>
                    @endif

                    <!-- ALERT ERROR: Validasi / Buku Tamu -->
                    @if ($errors->any())
                        @php
                            $errorMessage = $errors->first('identifier') ?: $errors->first();
                        @endphp
                        <div class="py-2.5 px-3 rounded-xl bg-red-50/90 border border-red-200 text-red-700 flex items-start gap-2.5 shadow-sm">
                            <svg class="w-4 h-4 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                            <p class="text-[11px] sm:text-xs leading-snug">
                                <span class="font-bold text-red-800">Perhatian:</span>
                                @if (preg_match('/^(NIM\s+\d+\s*\([^)]+\))\s*(.*)$/u', $errorMessage, $matches))
                                    <strong class="font-bold text-red-900">{{ $matches[1] }}</strong>
                                    <span class="text-red-700 font-medium">{{ $matches[2] }}</span>
                                @else
                                    <span class="text-red-700 font-medium">{{ $errorMessage }}</span>
                                @endif
                            </p>
                        </div>
                    @endif

                    <!-- TAMPILAN AWAL: PILIHAN MASUK SEBAGAI MAHASISWA ATAU DOSEN / TENDIK -->
                    <div x-show="loginMode === ''" class="space-y-3.5 py-2">
                        <div class="text-center">
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900 tracking-tight">Pilih Jenis Pemilih</h3>
                            <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5">Silakan pilih status Anda untuk masuk ke bilik suara digital.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <button type="button"
                                    @click="selectMode('student')"
                                    class="group rounded-2xl border-2 border-slate-200 hover:border-[#940C10] hover:bg-red-50/40 p-4 text-center transition-all duration-200 cursor-pointer">
                                <div class="w-11 h-11 rounded-full bg-red-100 text-[#940C10] flex items-center justify-center mx-auto mb-2.5 group-hover:scale-105 transition-transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                                        <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                                    </svg>
                                </div>
                                <span class="block text-sm font-extrabold text-slate-900">Mahasiswa</span>
                                <span class="block text-[11px] text-slate-500 mt-0.5">Masuk dengan NIM</span>
                            </button>

                            <button type="button"
                                    @click="selectMode('lecturer')"
                                    class="group rounded-2xl border-2 border-slate-200 hover:border-[#CE9501] hover:bg-amber-50/40 p-4 text-center transition-all duration-200 cursor-pointer">
                                <div class="w-11 h-11 rounded-full bg-amber-100 text-[#CE9501] flex items-center justify-center mx-auto mb-2.5 group-hover:scale-105 transition-transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                </div>
                                <span class="block text-sm font-extrabold text-slate-900">Dosen / Tendik</span>
                                <span class="block text-[11px] text-slate-500 mt-0.5">Masuk dengan Kode 3 Huruf</span>
                            </button>
                        </div>
                    </div>

                    <!-- FORMULIR MASUK BILIK SUARA -->
                    <form x-show="loginMode !== ''" x-cloak method="POST" action="{{ route('login.submit') }}" class="space-y-3" @submit="if (!captchaVerified) { $event.preventDefault(); captchaError = 'Silakan selesaikan verifikasi matematika terlebih dahulu.'; return; } isSubmitting = true" novalidate>
                        @csrf
                        <input type="hidden" name="login_type" :value="loginMode">
                        <input type="hidden" name="captcha_answer" :value="captchaAnswer">

                        <div class="flex items-center justify-between gap-2 pb-1">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider"
                                  :class="loginMode === 'lecturer' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-red-50 text-[#940C10] border border-red-200'"
                                  x-text="loginMode === 'lecturer' ? 'Bilik Suara Dosen / Tendik' : 'Bilik Suara Mahasiswa'">
                            </span>
                            <button type="button"
                                    @click="loginMode = ''"
                                    class="text-[11px] font-semibold text-slate-500 hover:text-[#940C10] transition-colors cursor-pointer">
                                &larr; Ganti Status
                            </button>
                        </div>

                        <div>
                            <label for="identifier" class="flex items-center gap-1.5 text-xs font-bold text-slate-800 uppercase tracking-wider mb-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                                <span x-text="loginMode === 'lecturer' ? 'Kode Dosen / Tendik (3 Huruf)' : 'Nomor Induk Mahasiswa (NIM)'">Nomor Induk Mahasiswa (NIM)</span>
                            </label>

                            <input 
                                type="text" 
                                name="identifier" 
                                id="identifier" 
                                x-ref="identifierInput"
                                x-model="identifierValue"
                                :placeholder="loginMode === 'lecturer' ? 'Contoh: MDS, KYK, NRS' : 'Contoh: 12220001'" 
                                :inputmode="loginMode === 'lecturer' ? 'text' : 'numeric'"
                                :maxlength="loginMode === 'lecturer' ? 3 : 20"
                                @input="identifierValue = loginMode === 'lecturer' ? $event.target.value.replace(/[^a-zA-Z]/g, '').toUpperCase().slice(0, 3) : $event.target.value.replace(/[^0-9]/g, '')"
                                :class="loginMode === 'lecturer' ? 'uppercase tracking-widest' : 'tracking-wider'"
                                class="w-full px-4 py-2.5 bg-[#F4F5F8] border {{ $errors->has('identifier') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-slate-200 focus:ring-[#940C10] focus:border-transparent' }} rounded-xl text-sm sm:text-base font-bold text-slate-900 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 transition-all shadow-sm"
                            >
                            
                            <p class="text-[11px] text-slate-500 mt-1 font-normal flex items-center gap-1.5 whitespace-nowrap overflow-hidden text-ellipsis">
                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                                <span>Pastikan sudah isi buku tamu di meja TPS.</span>
                            </p>
                        </div>

                        <!-- Verifikasi Captcha Matematika (Compact Horizontal Layout, Hasil Maksimal 10) -->
                        <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-2.5 sm:p-3 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-[#940C10] shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                    </svg>
                                    <span class="text-[11px] font-bold text-slate-800 uppercase tracking-wider">Verifikasi Keamanan</span>
                                </div>
                                <button
                                    type="button"
                                    x-show="!captchaVerified"
                                    @click="refreshCaptcha()"
                                    title="Ganti soal matematika"
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-semibold text-slate-500 hover:text-[#940C10] hover:bg-red-50 transition-colors shrink-0 cursor-pointer">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                        <path d="M3 3v5h5" />
                                        <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
                                        <path d="M16 16h5v5" />
                                    </svg>
                                    <span>Ganti Soal</span>
                                </button>
                            </div>

                            <!-- Canvas + Input + Verifikasi Sejajar -->
                            <div x-show="!captchaVerified" class="grid grid-cols-12 gap-2 items-center">
                                <div class="col-span-5 overflow-hidden rounded-lg border border-slate-200 bg-[#F8FAFC]">
                                    <canvas x-ref="captchaCanvas" class="w-full h-[42px] block select-none"></canvas>
                                </div>
                                <div class="col-span-7 flex items-center gap-1.5">
                                    <input
                                        id="captcha_answer_input"
                                        type="text"
                                        x-model="captchaAnswer"
                                        inputmode="numeric"
                                        pattern="[0-9]*"
                                        maxlength="2"
                                        placeholder="Hasil"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                        @keydown.enter.prevent="verifyCaptcha()"
                                        class="w-full min-w-0 px-2.5 py-2 bg-white border border-slate-300 rounded-lg text-sm font-bold text-center text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#940C10] focus:border-transparent transition-all"
                                    >
                                    <button
                                        type="button"
                                        @click="verifyCaptcha()"
                                        :disabled="captchaChecking"
                                        class="px-3 py-2 bg-slate-800 hover:bg-slate-900 disabled:opacity-60 text-white text-xs font-bold rounded-lg transition-all shrink-0 cursor-pointer">
                                        <span x-show="!captchaChecking">Verifikasi</span>
                                        <span x-show="captchaChecking" x-cloak>Cek...</span>
                                    </button>
                                </div>
                            </div>

                            <p x-show="!captchaVerified && captchaError" x-text="captchaError" x-cloak class="text-[11px] font-medium text-red-600"></p>

                            <!-- Status Terverifikasi -->
                            <div x-show="captchaVerified" x-cloak class="flex items-center gap-2 px-3 py-2 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                    <polyline points="22 4 12 14.01 9 11.01" />
                                </svg>
                                <span class="text-xs font-semibold">Verifikasi berhasil. Silakan tekan Buka Bilik Suara.</span>
                            </div>
                        </div>

                        <!-- Tombol Buka Bilik Suara -->
                        <div class="pt-0.5">
                            <button 
                                type="submit" 
                                :disabled="isSubmitting || !captchaVerified"
                                class="w-full py-2.5 px-5 bg-gradient-to-r from-[#940C10] via-[#B51016] to-[#D71920] hover:from-[#7A0A0D] hover:via-[#940C10] hover:to-[#B51016] disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold rounded-xl shadow-lg shadow-red-900/35 hover:shadow-red-800/50 hover:brightness-105 active:scale-[0.99] transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#940C10]">
                                
                                <!-- State Normal -->
                                <span x-show="!isSubmitting" class="flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <path d="M9 11l3 3L22 4" />
                                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                                    </svg>
                                    <span class="text-xs sm:text-sm tracking-wide">Buka Bilik Suara</span>
                                </span>

                                <!-- State Loading Spinner -->
                                <span x-show="isSubmitting" x-cloak class="flex items-center justify-center gap-2">
                                    <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span class="text-xs sm:text-sm tracking-wide">Memverifikasi DPT & Kehadiran...</span>
                                </span>
                            </button>
                        </div>
                    </form>

                    <!-- Footer Kartu Kanan: Bantuan TPS -->
                    <div class="pt-2.5 mt-3 border-t border-slate-100 flex items-center justify-center text-xs text-slate-500">
                        <span class="flex items-center gap-1.5 whitespace-nowrap text-[11px]">
                            <svg class="w-3.5 h-3.5 text-[#CE9501]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 16v-4" />
                                <path d="M12 8h.01" />
                            </svg>
                            <span>Butuh bantuan? Panitia TPS siap membantu.</span>
                        </span>
                    </div>
                </div>

            </div>
        </div>

    </div>
</x-layouts.auth>
