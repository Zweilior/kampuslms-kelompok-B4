@extends('components.layout')

@section('content')
    <div class="mahasiswa-page mahasiswa-page--materials">
        <a href="{{ route('mahasiswa.courses.show', $course->id) }}" class="mahasiswa-page__back">
            <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
            <span>Kembali ke kelas</span>
        </a>

        <header class="mahasiswa-page__header lms-page-header">
            <div class="mahasiswa-page__header-copy">
                <h1 class="mahasiswa-page__title">Materi perkuliahan</h1>
                <p class="mahasiswa-page__description">{{ $course->name }} · {{ $course->materials_count ?? (method_exists($materials, 'total') ? $materials->total() : $materials->count()) }} materi tersedia</p>
            </div>
            <span class="mahasiswa-page__icon-box"><span class="material-symbols-outlined">auto_stories</span></span>
        </header>

        <section class="mahasiswa-page__card mahasiswa-page__list">
            @forelse($materials as $material)
                <article class="mahasiswa-page__list-item">
                    <div class="mahasiswa-page__icon-box"><span class="material-symbols-outlined">description</span></div>
                    <div class="mahasiswa-page__material-content">
                        <div class="mahasiswa-page__list-copy">
                            <strong>{{ $material->title }}</strong>
                            @if ($material->type === 'file' && $material->original_name)
                                <p class="text-xs text-on-surface-variant font-medium">
                                    {{ $material->original_name }}
                                    @if ($material->fileSizeForHumans)
                                        · {{ $material->fileSizeForHumans }}
                                    @endif
                                </p>
                            @endif
                            <p>{{ $material->description }}</p>
                        </div>
                        @if ($material->type === 'file' && $material->mime_type === 'application/pdf' && $material->file_path)
                            <a href="{{ route('mahasiswa.courses.materials.preview', [$course, $material]) }}"
                                target="_blank" rel="noopener noreferrer"
                                class="mahasiswa-page__material-preview-link">
                                <span class="material-symbols-outlined" aria-hidden="true">visibility</span>
                                Pratinjau materi
                            </a>
                        @endif
                    </div>
                    @if ($material->external_url)
                        <a href="{{ $material->external_url }}" target="_blank" rel="noopener noreferrer"
                            class="mahasiswa-page__button mahasiswa-page__button--primary">
                            Buka materi
                            <span class="material-symbols-outlined">open_in_new</span>
                        </a>
                    @elseif ($material->type === 'file' && $material->file_path)
                        <a href="{{ route('courses.materials.download', [$course, $material]) }}"
                            class="mahasiswa-page__button mahasiswa-page__button--primary">
                            Unduh materi
                            <span class="material-symbols-outlined">download</span>
                        </a>
                    @endif
                </article>
            @empty
                <div class="mahasiswa-page__empty">
                    <div><span class="material-symbols-outlined">folder_open</span>Belum ada materi yang diunggah dosen.
                    </div>
                </div>
            @endforelse
        </section>

        @if (method_exists($materials, 'hasPages') && $materials->hasPages())
            <div class="mt-6 flex justify-center">
                {{ $materials->links('vendor.pagination.custom-pagination') }}
            </div>
        @endif
    </div>
@endsection