@extends('layouts.app', ['title' => 'Bilik Suara', 'darkTheme' => true])

@section('content')
<div id="voting-view-root" class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-4 lg:py-4 flex-1 flex flex-col justify-center">

    <!-- Header Halaman Voting -->
    <div class="mb-4 sm:mb-5 text-center sm:text-left">
        <!-- Judul Periode Pemilihan -->
        <span class="text-xs font-extrabold uppercase tracking-wider text-[#CE9501] block mb-1">
            PEMIRA BEM UBSI Kab.Karawang &bull; PERIODE {{ $activePeriod->academic_year }}
        </span>

        <!-- Title dengan Red Glowing Ballot Box Icon -->
        <div class="flex items-center justify-center sm:justify-start gap-3 mb-1.5">
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-[#D71920] to-[#7A0A0D] shadow-md shadow-red-700/50 border border-red-400/30 flex items-center justify-center shrink-0">
                <!-- Ballot Box with Checkmark SVG -->
                <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 10h16v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V10z" />
                    <path d="M2 10h20" />
                    <path d="M9 10v-1a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v1" />
                    <path d="M8 5h8v4H8z" fill="white" fill-opacity="0.25" />
                    <polyline points="10 7 11.5 8.5 14 6" stroke="white" stroke-width="1.8" />
                </svg>
            </div>
            <h1 class="text-xl sm:text-2xl lg:text-[26px] font-extrabold text-white tracking-wide">
                Gunakan Hak Suara Anda
            </h1>
        </div>

        <!-- Deskripsi Petunjuk Pemilihan -->
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed mx-auto sm:mx-0">
            Silakan pilih pasangan calon di bawah ini untuk melihat profil lengkap, visi, misi, program kerja unggulan, dan menyalurkan hak suara Anda pada periode <strong>{{ $activePeriod->academic_year }}</strong>.
        </p>
    </div>

    <!-- Candidate Ballot Cards Grid (Proporsional & Seimbang Sesuai Jumlah Paslon) -->
    @php
        $candidateCount = $candidates->count();
        $gridClass = match($candidateCount) {
            1 => 'grid-cols-1 max-w-sm mx-auto',
            2 => 'grid-cols-1 md:grid-cols-2 max-w-3xl mx-auto',
            default => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3 max-w-5xl mx-auto',
        };
    @endphp
    <div class="grid {{ $gridClass }} gap-5 sm:gap-6 justify-center w-full">
        @foreach($candidates as $candidate)
            <a href="{{ route('student.candidate.detail', $candidate->id) }}"
               class="group relative block w-full aspect-[3/4] sm:aspect-[4/5] lg:aspect-auto lg:h-[52vh] lg:max-h-[410px] lg:min-h-[300px] rounded-3xl overflow-hidden shadow-2xl shadow-black/80 transition-all duration-300 border border-white/10 hover:border-[#CE9501]/60 bg-gradient-to-b from-[#52000D] via-[#7A0A0D] to-[#940C10] transform hover:-translate-y-1 cursor-pointer">
            
            <!-- Badge Nomor Paslon Ramping Horizontal di Pojok Kiri Atas -->
            <div class="absolute top-3.5 left-3.5 z-20">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 sm:px-3.5 sm:py-1 rounded-xl bg-[#940c10]/95 border border-[#CE9501] shadow-lg shadow-black/50 backdrop-blur-xs">
                    <span class="text-[11px] sm:text-xs font-bold text-white tracking-wide">Paslon No.</span>
                    <span class="text-xs sm:text-sm font-black text-[#CE9501]">0{{ $candidate->candidate_number }}</span>
                </div>
            </div>

            <!-- Foto Paslon Full Card dengan Skeleton Loading (onLoad / onError) -->
            <div class="skeleton-photo-wrap relative w-full h-full">
                <!-- Shimmer Skeleton Placeholder -->
                <div class="photo-skeleton-overlay absolute inset-0 bg-[#48040b] flex flex-col items-center justify-center transition-opacity duration-300 z-0">
                    <div class="absolute inset-0 pemira-shimmer-dark"></div>
                    <div class="relative z-10 flex flex-col items-center gap-3 opacity-40 -mt-12">
                        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-white/15"></div>
                        <div class="w-28 h-3 rounded-full bg-white/15"></div>
                    </div>
                </div>

                <!-- Fallback jika foto & cadangan gagal dimuat -->
                <div class="photo-fallback-box hidden absolute inset-0 bg-[#48040b] flex-col items-center justify-center text-white/40 -mt-10">
                    <svg class="w-14 h-14 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <span class="text-xs font-medium">Foto Paslon 0{{ $candidate->candidate_number }}</span>
                </div>

                <img src="{{ $candidate->photo }}"
                     data-skeleton-img
                     data-fallback="{{ asset('images/paslon-0' . $candidate->candidate_number . '.png') }}"
                     alt="Pasangan Calon No. 0{{ $candidate->candidate_number }}"
                     class="w-full h-full object-cover object-center opacity-0 transition-all duration-500 group-hover:scale-105">
            </div>

            <!-- Gradient Overlay & Info Paslon di Bagian Bawah (Lebih Ramping & Hemat Tempat) -->
            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/95 via-black/80 to-transparent p-3 sm:p-4 text-white pt-20 z-10 flex flex-col justify-end">
                <!-- Nama Calon Ketua & Wakil Ketua Berdampingan dengan Garis Pemisah Vertikal Sesuai Detail Card -->
                <div class="border-t border-white/20 pt-2.5 mb-2">
                    <div class="flex items-stretch justify-between gap-2 sm:gap-3">
                        <!-- Calon Ketua -->
                        <div class="flex-1 flex flex-col justify-end text-center pr-1 sm:pr-2 min-w-0">
                            <h3 class="text-xs sm:text-sm font-bold text-white group-hover:text-[#CE9501] transition-colors leading-snug break-words">
                                {{ $candidate->chairman_name }}
                            </h3>
                            <p class="text-[10px] sm:text-[11px] font-medium text-[#CE9501] mt-0.5 whitespace-nowrap">
                                Calon Ketua BEM
                            </p>
                        </div>

                        <!-- Garis Pemisah Vertikal Halus (Tinggi Menyesuaikan Teks Otomatis) -->
                        <div class="self-stretch w-px bg-white/20 shrink-0 my-0.5"></div>

                        <!-- Calon Wakil Ketua -->
                        <div class="flex-1 flex flex-col justify-end text-center pl-1 sm:pl-2 min-w-0">
                            <h3 class="text-xs sm:text-sm font-bold text-white group-hover:text-[#CE9501] transition-colors leading-snug break-words">
                                {{ $candidate->vice_chairman_name }}
                            </h3>
                            <p class="text-[10px] sm:text-[11px] font-medium text-[#CE9501] mt-0.5 whitespace-nowrap">
                                Calon Wakil Ketua BEM
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Judul Aksi Ringkas & Ramping (Hemat Tempat) -->
                <div class="pt-2 border-t border-white/15 flex items-center justify-between">
                    <span class="text-[11px] sm:text-xs text-amber-300 font-semibold flex items-center gap-1 group-hover:text-white transition-colors">
                        <span>Lihat Visi Misi & Coblos</span>
                        <svg class="w-3.5 h-3.5 transform group-hover:translate-x-1 transition-transform duration-200 text-[#CE9501] group-hover:text-white shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </span>
                </div>
            </div>
        </a>
    @endforeach
    </div>

</div>

<!-- Template Skeleton Detail Kandidat (Muncul seketika saat mahasiswa klik kartu paslon) -->
<template id="detail-page-skeleton-template">
    <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex-1 min-h-0 flex flex-col justify-center">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6 items-stretch lg:h-[calc(100vh-6rem)]">
            <!-- Kolom Kiri Skeleton -->
            <div class="lg:col-span-5 flex flex-col gap-3 min-h-0">
                <div class="h-8 flex items-center shrink-0">
                    <div class="h-8 w-44 rounded-full pemira-shimmer-dark border border-white/10"></div>
                </div>
                <div class="relative w-full aspect-[3/4] sm:aspect-[4/5] lg:aspect-auto lg:flex-1 lg:min-h-0 rounded-3xl overflow-hidden border border-white/10 bg-[#3a0309] shadow-2xl shadow-black/80">
                    <div class="absolute inset-0 pemira-shimmer-dark"></div>
                    <div class="absolute inset-x-0 bottom-0 p-5 space-y-3 bg-gradient-to-t from-black/80 to-transparent">
                        <div class="grid grid-cols-2 gap-4 pt-3 border-t border-white/10">
                            <div class="space-y-2 flex flex-col items-center">
                                <div class="h-3.5 w-24 rounded-full bg-white/15"></div>
                                <div class="h-2.5 w-20 rounded-full bg-[#CE9501]/30"></div>
                            </div>
                            <div class="space-y-2 flex flex-col items-center">
                                <div class="h-3.5 w-24 rounded-full bg-white/15"></div>
                                <div class="h-2.5 w-20 rounded-full bg-[#CE9501]/30"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-full h-12 rounded-2xl pemira-shimmer-dark border border-white/10 shrink-0"></div>
            </div>

            <!-- Kolom Kanan White Card Skeleton -->
            <div class="lg:col-span-7 flex flex-col gap-3 min-h-0">
                <div class="h-8 hidden lg:flex items-center justify-end shrink-0">
                    <div class="h-4 w-48 rounded-full pemira-shimmer-dark"></div>
                </div>
                <div class="bg-white rounded-3xl p-5 sm:p-6 lg:p-7 shadow-2xl shadow-black/70 border border-slate-200/80 space-y-5 lg:flex-1 lg:min-h-0 overflow-hidden">
                    <div class="space-y-2.5">
                        <div class="h-6 w-40 rounded-full pemira-shimmer-light"></div>
                        <div class="h-7 w-3/4 rounded-lg pemira-shimmer-light"></div>
                        <div class="h-3.5 w-1/2 rounded-full pemira-shimmer-light"></div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-4 border-y border-slate-200/80">
                        <div class="space-y-2">
                            <div class="h-3 w-24 rounded-full pemira-shimmer-light"></div>
                            <div class="h-4 w-36 rounded-md pemira-shimmer-light"></div>
                            <div class="h-3 w-28 rounded-full pemira-shimmer-light"></div>
                        </div>
                        <div class="space-y-2 sm:border-l sm:border-slate-200 sm:pl-5">
                            <div class="h-3 w-28 rounded-full pemira-shimmer-light"></div>
                            <div class="h-4 w-40 rounded-md pemira-shimmer-light"></div>
                            <div class="h-3 w-28 rounded-full pemira-shimmer-light"></div>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="h-3 w-12 rounded-full pemira-shimmer-light"></div>
                        <div class="h-16 w-full rounded-r-2xl pemira-shimmer-light"></div>
                    </div>
                    <div class="space-y-2.5">
                        <div class="h-3 w-12 rounded-full pemira-shimmer-light"></div>
                        <div class="h-3.5 w-full rounded-full pemira-shimmer-light"></div>
                        <div class="h-3.5 w-11/12 rounded-full pemira-shimmer-light"></div>
                        <div class="h-3.5 w-10/12 rounded-full pemira-shimmer-light"></div>
                    </div>
                    <div class="space-y-2.5">
                        <div class="h-3 w-36 rounded-full pemira-shimmer-light"></div>
                        <div class="h-3.5 w-5/6 rounded-full pemira-shimmer-light"></div>
                        <div class="h-3.5 w-4/5 rounded-full pemira-shimmer-light"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

@push('scripts')
<script>
    (function () {
        if (typeof window.initStudentImageSkeletons === 'function') {
            window.initStudentImageSkeletons();
        }

        // Tampilkan Skeleton Detail Kandidat secara instan saat kartu paslon diklik menuju halaman detail
        const mainContent = document.getElementById('student-main-content');
        const detailTemplate = document.getElementById('detail-page-skeleton-template');

        document.querySelectorAll('#voting-view-root a[href]').forEach(function (cardLink) {
            cardLink.addEventListener('click', function (e) {
                if (e.ctrlKey || e.metaKey || e.shiftKey || e.button !== 0) return;
                if (mainContent && detailTemplate) {
                    mainContent.innerHTML = detailTemplate.innerHTML;
                    window.scrollTo({ top: 0, behavior: 'instant' });
                }
            });
        });

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    })();
</script>
@endpush
@endsection
