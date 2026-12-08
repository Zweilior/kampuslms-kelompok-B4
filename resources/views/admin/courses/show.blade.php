@php
    $materials = $course->getRelation('materials');
    $assignments = $course->getRelation('assignments');
@endphp

<x-layout :title="'Kelola Mata Kuliah - ' . $course->name">
    <main id="admin-course-detail" class="admin-course-detail">
        <x-back-button href="{{ route('admin.courses.index') }}" label="Kembali" class="admin-course-detail__back" />
     
        <header class="admin-course-detail__course-heading">
            <h1>{{ $course->name }}</h1>
            <span>{{ $course->code }}</span>
        </header>

        {{-- Section Enrollment --}}
        <section class="admin-course-detail__panel admin-course-detail__panel--enrollment" aria-labelledby="course-students-title">
            <div class="admin-course-detail__panel-heading">
                <div>
                    <h2 id="course-students-title">
                        <span class="material-symbols-outlined" aria-hidden="true">groups</span>
                        Enrollment Mahasiswa
                    </h2>
                    <p>Daftar peserta mata kuliah ini, diurutkan berdasarkan nama.</p>
                </div>
                <span class="admin-course-detail__count">{{ $students->count() }} mahasiswa</span>
            </div>

            @if (session('success'))
                <div class="admin-course-detail__notice admin-course-detail__notice--success" role="status">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="admin-course-detail__notice admin-course-detail__notice--error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="admin-course-detail__notice admin-course-detail__notice--error" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="GET" action="{{ route('admin.courses.show', $course) }}" class="admin-course-detail__search">
                <div class="admin-course-detail__search-field">
                    <label for="available-student-search">Cari mahasiswa</label>
                    <div class="admin-course-detail__search-input-wrap">
                        <span class="material-symbols-outlined" aria-hidden="true">search</span>
                        <input id="available-student-search"
                               type="search"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Nama, NIM, atau email">
                    </div>
                </div>
                <div class="admin-course-detail__search-actions">
                    <button type="submit" class="admin-course-detail__button admin-course-detail__button--primary">
                        <span class="material-symbols-outlined" aria-hidden="true">search</span>
                        Cari
                    </button>
                </div>
            </form>

            @if ($availableStudents->isNotEmpty())
                <form action="{{ route('admin.courses.enrollments.store', $course) }}" method="POST" class="admin-course-detail__enroll-form"
                      x-data="{ open: false, selected: @js(array_map('strval', old('student_ids', []))), names: @js($availableStudents->mapWithKeys(fn ($student) => [(string) $student->id => $student->name])->all()) }"
                      @keydown.escape.window="open = false">
                    @csrf
                    <div>
                        <label for="student_ids">Tambah mahasiswa</label>
                        <div class="admin-course-detail__multi-select" @click.outside="open = false">
                            <button type="button"
                                    id="student_ids"
                                    class="admin-course-detail__multi-select-trigger"
                                    :class="{ 'admin-course-detail__multi-select-trigger--open': open }"
                                    @click="open = !open"
                                    :aria-expanded="open.toString()"
                                    aria-controls="admin-student-options">
                                <span class="admin-course-detail__multi-select-summary"
                                      :class="{ 'admin-course-detail__multi-select-summary--placeholder': selected.length === 0 }"
                                      x-text="selected.length ? selected.map(id => names[id]).join(', ') : 'Pilih mahasiswa yang belum terdaftar'"></span>
                                <span class="material-symbols-outlined" aria-hidden="true">expand_more</span>
                            </button>
                            <div id="admin-student-options" class="admin-course-detail__multi-select-options" x-cloak x-show="open" x-transition>
                                @foreach ($availableStudents as $student)
                                    <label class="admin-course-detail__student-option">
                                        <input type="checkbox"
                                               name="student_ids[]"
                                               value="{{ $student->id }}"
                                               x-model="selected">
                                        <span>{{ $student->name }} · {{ $student->nim_nip }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="admin-course-detail__button admin-course-detail__button--primary">
                        <span class="material-symbols-outlined" aria-hidden="true">person_add</span>
                        Enroll Mahasiswa
                    </button>
                </form>
                <div class="admin-course-detail__pagination">
                    {{ $availableStudents->links('vendor.pagination.custom-pagination') }}
                </div>
            @else
                <p class="admin-course-detail__empty-note">
                    {{ $search !== '' ? 'Tidak ada mahasiswa yang dapat ditambahkan dengan kata kunci pencarian.' : 'Semua mahasiswa sudah terdaftar atau belum ada akun mahasiswa.' }}
                </p>
            @endif

            @if ($enrolledStudents->isNotEmpty())
                <div class="admin-course-detail__table-wrap">
                    <table class="admin-course-detail__table admin-course-detail__table--centered-columns admin-course-detail__table--enrollment">
                        <thead>
                            <tr>
                                <th scope="col">No.</th>
                                <th scope="col">Nama</th>
                                <th scope="col">NIM</th>
                                <th scope="col">Email</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($enrolledStudents as $student)
                                <tr>
                                    <td class="admin-course-detail__number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>
                                    <td class="admin-course-detail__student-name">{{ $student->name }}</td>
                                    <td>{{ $student->nim_nip ?? '—' }}</td>
                                    <td class="admin-course-detail__email">{{ $student->email }}</td>
                                    <td class="admin-course-detail__actions">
                                        <button type="button"
                                                class="admin-course-detail__button admin-course-detail__button--remove"
                                                data-remove-url="{{ route('admin.courses.enrollments.destroy', [$course, $student]) }}"
                                                data-student-name="{{ $student->name }}">
                                            <span class="material-symbols-outlined" aria-hidden="true">person_remove</span>
                                            Keluarkan
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="admin-course-detail__empty">
                    {{ $search !== '' ? 'Tidak ada mahasiswa terdaftar yang cocok dengan kata kunci pencarian.' : 'Belum ada mahasiswa terdaftar di mata kuliah ini.' }}
                </p>
            @endif
        </section>

        {{-- Section Materi --}}
        <section class="admin-course-detail__panel" aria-labelledby="course-materials-title">
            <div class="admin-course-detail__panel-heading">
                <div>
                    <h2 id="course-materials-title">
                        <span class="material-symbols-outlined" aria-hidden="true">library_books</span>
                        Materi
                    </h2>
                    <p>{{ $materials->count() }} materi · diurutkan berdasarkan judul</p>
                </div>
                <a href="{{ route('admin.materials.create', ['course_id' => $course->id]) }}" class="admin-course-detail__button admin-course-detail__button--primary">
                    <span class="material-symbols-outlined" aria-hidden="true">add</span>
                    Tambah Materi
                </a>
            </div>
            @if ($materials->isNotEmpty())
                <div class="admin-course-detail__table-wrap">
                    <table class="admin-course-detail__table admin-course-detail__table--centered-columns admin-course-detail__table--materials">
                        <thead>
                            <tr>
                                <th scope="col">No.</th>
                                <th scope="col">Judul Materi</th>
                                <th scope="col">Jenis</th>
                                <th scope="col">Tanggal Ditambahkan</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($materials as $material)
                                <tr>
                                    <td class="admin-course-detail__number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>
                                    <td class="admin-course-detail__student-name">{{ $material->title }}</td>
                                    <td><span class="admin-course-detail__badge">{{ $material->type === 'link' ? 'Link' : 'File' }}</span></td>
                                    <td>{{ $material->created_at?->format('d M Y') ?? '—' }}</td>
                                    <td class="admin-course-detail__actions">
                                        <div class="admin-course-detail__manage-actions">
                                            <a href="{{ route('admin.materials.edit', $material) }}" class="admin-course-detail__button admin-course-detail__button--edit">
                                                <span class="material-symbols-outlined" aria-hidden="true">edit</span>
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.materials.destroy', $material) }}" method="POST" onsubmit="return confirm('Hapus materi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="admin-course-detail__button admin-course-detail__button--remove">
                                                    <span class="material-symbols-outlined" aria-hidden="true">delete</span>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="admin-course-detail__empty">Belum ada materi untuk mata kuliah ini.</p>
            @endif
        </section>

        {{-- Section Tugas --}}
        <section class="admin-course-detail__panel" aria-labelledby="course-assignments-title">
            <div class="admin-course-detail__panel-heading">
                <div>
                    <h2 id="course-assignments-title">
                        <span class="material-symbols-outlined" aria-hidden="true">assignment</span>
                        Tugas
                    </h2>
                    <p>{{ $assignments->count() }} tugas · diurutkan berdasarkan judul</p>
                </div>
                <a href="{{ route('admin.assignments.create', ['course_id' => $course->id]) }}" class="admin-course-detail__button admin-course-detail__button--primary">
                    <span class="material-symbols-outlined" aria-hidden="true">add</span>
                    Buat Tugas
                </a>
            </div>
            @if ($assignments->isNotEmpty())
                <div class="admin-course-detail__table-wrap">
                    <table class="admin-course-detail__table admin-course-detail__table--centered-columns admin-course-detail__table--assignments">
                        <thead>
                            <tr>
                                <th scope="col">No.</th>
                                <th scope="col">Judul Tugas</th>
                                <th scope="col">Deadline</th>
                                <th scope="col">Status</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($assignments as $assignment)
                                <tr>
                                    <td class="admin-course-detail__number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>
                                    <td class="admin-course-detail__student-name">{{ $assignment->title }}</td>
                                    <td>{{ $assignment->due_at?->format('d M Y, H:i') ?? '—' }}</td>
                                    <td><span class="admin-course-detail__badge">{{ ucfirst($assignment->status) }}</span></td>
                                    <td class="admin-course-detail__actions">
                                        <div class="admin-course-detail__manage-actions">
                                            <a href="{{ route('admin.assignments.edit', $assignment) }}" class="admin-course-detail__button admin-course-detail__button--edit">
                                                <span class="material-symbols-outlined" aria-hidden="true">edit</span>
                                                Edit
                                            </a>
                                            @if ($assignment->submissions_count === 0)
                                                <form action="{{ route('admin.assignments.destroy', $assignment) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="admin-course-detail__button admin-course-detail__button--remove">
                                                        <span class="material-symbols-outlined" aria-hidden="true">delete</span>
                                                        Hapus
                                                    </button>
                                                </form>
                                            @else
                                                <span class="admin-course-detail__locked" title="Tugas memiliki submission">Tidak dapat dihapus</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="admin-course-detail__empty">Belum ada tugas untuk mata kuliah ini.</p>
            @endif
        </section>

        {{-- Section Nilai --}}
        <section class="admin-course-detail__panel" aria-labelledby="course-grades-title">
            <div class="admin-course-detail__panel-heading">
                <div>
                    <h2 id="course-grades-title">
                        <span class="material-symbols-outlined" aria-hidden="true">grade</span>
                        Rekap Nilai
                    </h2>
                    <p>Nilai akhir mahasiswa yang telah tersedia.</p>
                </div>
            </div>
            <div class="admin-course-detail__table-wrap">
                <table class="admin-course-detail__table admin-course-detail__table--centered-columns admin-course-detail__table--grades">
                    <thead>
                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col">Nama</th>
                            <th scope="col">NIM</th>
                            <th scope="col">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($students as $student)
                            @php($finalGrade = $finalGrades->get($student->id))
                            <tr>
                                <td class="admin-course-detail__number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>
                                <td class="admin-course-detail__student-name">{{ $student->name }}</td>
                                <td>{{ $student->nim_nip ?? '—' }}</td>
                                <td class="admin-course-detail__grade">{{ $finalGrade?->letter_grade ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="admin-course-detail__empty">Belum ada mahasiswa terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <div id="remove-student-dialog" class="logout-dialog-backdrop admin-course-detail__dialog" hidden role="presentation">
        <section class="logout-dialog logout-dialog--confirmation" role="dialog" aria-modal="true" aria-labelledby="remove-course-student-title">
            <h2 class="logout-dialog__title" id="remove-course-student-title">Keluarkan mahasiswa?</h2>
            <p class="logout-dialog__message">
                <strong id="remove-student-name"></strong> tidak lagi dapat mengakses mata kuliah ini. Apakah Anda yakin ingin mengeluarkannya?
            </p>
            <div class="logout-dialog__actions">
                <button type="button" id="cancel-remove-student" class="logout-dialog__button">Batal</button>
                <form id="remove-student-form" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="logout-dialog__button logout-dialog__button--confirm">Ya, keluarkan</button>
                </form>
            </div>
        </section>
    </div>

    <script>
        (() => {
            const searchForm = document.querySelector('.admin-course-detail__search');
            const searchInput = document.getElementById('available-student-search');

            if (searchForm && searchInput) {
                searchInput.addEventListener('input', () => {
                    if (searchInput.value === '' && new URLSearchParams(window.location.search).has('search')) {
                        window.location.assign(searchForm.action);
                    }
                });
            }

            const dialog = document.getElementById('remove-student-dialog');
            const studentName = document.getElementById('remove-student-name');
            const removeForm = document.getElementById('remove-student-form');
            const cancelButton = document.getElementById('cancel-remove-student');
            let triggerButton = null;

            if (!dialog || !studentName || !removeForm || !cancelButton) {
                return;
            }

            const closeDialog = () => {
                dialog.hidden = true;
                triggerButton?.focus();
            };

            document.querySelectorAll('[data-remove-url]').forEach((button) => {
                button.addEventListener('click', () => {
                    triggerButton = button;
                    studentName.textContent = button.dataset.studentName ?? '';
                    removeForm.action = button.dataset.removeUrl ?? '';
                    dialog.hidden = false;
                    cancelButton.focus();
                });
            });

            cancelButton.addEventListener('click', closeDialog);
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) closeDialog();
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !dialog.hidden) closeDialog();
            });
        })();
    </script>
</x-layout>