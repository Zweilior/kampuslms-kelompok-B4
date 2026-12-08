@extends('components.layout')

@section('content')
    <div class="mahasiswa-page mahasiswa-page--course-detail">
        <a href="{{ route('mahasiswa.courses.index') }}" class="mahasiswa-page__back">
            <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
            <span>Daftar mata kuliah</span>
        </a>

        <header class="mahasiswa-page__header lms-page-header">
            <div class="mahasiswa-page__header-copy">
                <h1 class="mahasiswa-page__title">{{ $course->name }}</h1>
                <p class="mahasiswa-page__course-description">{{ $course->description }}</p>
                <div class="mahasiswa-page__pills mahasiswa-page__course-meta">
                    <span class="mahasiswa-page__pill mahasiswa-page__pill--code">{{ $course->code }}</span>
                    <span class="mahasiswa-page__pill">{{ $course->sks }} SKS</span>
                </div>
            </div>
            <span class="mahasiswa-page__pill mahasiswa-page__pill--success">{{ ucfirst($course->status) }}</span>
        </header>

        <div class="mahasiswa-page__grid mahasiswa-page__grid--quick-links mahasiswa-page__grid--course-actions">
            <a href="{{ route('mahasiswa.courses.materials.index', $course->id) }}"
                class="mahasiswa-page__card mahasiswa-page__quick-card">
                <span class="mahasiswa-page__icon-box"><span class="material-symbols-outlined">auto_stories</span></span>
                <span class="mahasiswa-page__quick-card-copy">
                    <strong>Materi perkuliahan</strong>
                    <span>Lihat dan buka modul atau slide yang dibagikan dosen.</span>
                </span>
                <span class="material-symbols-outlined mahasiswa-page__quick-card-arrow" aria-hidden="true">chevron_right</span>
            </a>
            <a href="{{ route('mahasiswa.courses.assignments.index', $course->id) }}"
                class="mahasiswa-page__card mahasiswa-page__quick-card">
                <span class="mahasiswa-page__icon-box"><span class="material-symbols-outlined">assignment</span></span>
                <span class="mahasiswa-page__quick-card-copy">
                    <strong>Tugas dan pengumpulan</strong>
                    <span>Cek instruksi tugas, tenggat, dan status pengumpulan.</span>
                </span>
                <span class="material-symbols-outlined mahasiswa-page__quick-card-arrow" aria-hidden="true">chevron_right</span>
            </a>
            <a href="{{ route('mahasiswa.courses.grade-components.index', $course->id) }}"
                class="mahasiswa-page__card mahasiswa-page__quick-card">
                <span class="mahasiswa-page__icon-box"><span class="material-symbols-outlined">rule</span></span>
                <span class="mahasiswa-page__quick-card-copy">
                    <strong>Rubrik penilaian</strong>
                    <span>Lihat komponen, bobot, dan tugas pada setiap rubrik.</span>
                </span>
                <span class="material-symbols-outlined mahasiswa-page__quick-card-arrow" aria-hidden="true">chevron_right</span>
            </a>
            <a href="{{ route('mahasiswa.grades.courses.show', $course->id) }}"
                class="mahasiswa-page__card mahasiswa-page__quick-card">
                <span class="mahasiswa-page__icon-box"><span class="material-symbols-outlined">grading</span></span>
                <span class="mahasiswa-page__quick-card-copy">
                    <strong>Rincian nilai</strong>
                    <span>Lihat nilai tiap tugas, bobot penilaian, dan predikat mata kuliah.</span>
                </span>
                <span class="material-symbols-outlined mahasiswa-page__quick-card-arrow" aria-hidden="true">chevron_right</span>
            </a>
        </div>
    </div>
@endsection
