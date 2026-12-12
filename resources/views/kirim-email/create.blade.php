@extends('layouts.app')

@section('title', 'Kirim Surat')

@section('content')
    <div class="content-card">

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Surat belum terkirim. Periksa kembali isian di bawah.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="mb-4">
            <h4 class="mb-1">
                <i class="bi bi-envelope-paper me-2 text-primary"></i>
                Kirim Surat
            </h4>
            <p class="text-secondary mb-0">
                Surat yang sudah dikirim tidak dapat diubah atau dihapus.
            </p>
        </div>

        <form id="formSurat" action="{{ route('kirim-email.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">

                {{-- Kepada --}}
                <div class="col-12">
                    <label class="form-label">
                        Kepada <span class="text-danger">*</span>
                    </label>

                    <datalist id="daftarUser">
                        @foreach ($users as $user)
                            <option value="{{ $user->name }} ({{ $user->email }})"></option>
                        @endforeach
                    </datalist>

                    <div id="daftarKepada"></div>

                    <button type="button" id="btnTambahKepada" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-plus-lg me-1"></i>Tambah penerima
                    </button>

                    <div id="errKepada" class="text-danger small mt-1 d-none"></div>

                    @error('kepada')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    @foreach ($errors->get('kepada.*') as $messages)
                        @foreach ($messages as $message)
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @endforeach
                    @endforeach
                </div>

                {{-- Perihal --}}
                <div class="col-12">
                    <label for="perihal" class="form-label">
                        Perihal <span class="text-danger">*</span>
                    </label>

                    <input type="text" id="perihal" name="perihal" value="{{ old('perihal') }}" maxlength="255"
                        required class="form-control @error('perihal') is-invalid @enderror"
                        placeholder="Masukkan perihal surat">

                    @error('perihal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Isi Surat --}}
                <div class="col-12">
                    <label for="isi_surat" class="form-label">
                        Isi Surat <span class="text-danger">*</span>
                    </label>

                    <textarea id="isi_surat" name="isi_surat" rows="10" required
                        class="form-control @error('isi_surat') is-invalid @enderror" placeholder="Tuliskan isi surat...">{{ old('isi_surat') }}</textarea>

                    @error('isi_surat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Lampiran --}}
                <div class="col-12">
                    <label class="form-label">
                        <i class="bi bi-paperclip me-1"></i>Lampiran
                    </label>

                    <div>
                        <button type="button" id="btnLampiran" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-plus-lg me-1"></i>Tambah lampiran
                        </button>

                        <input type="file" id="lampiran" name="lampiran[]" multiple hidden
                            accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.zip">
                    </div>

                    <ul id="daftarLampiran" class="list-group mt-2"></ul>

                    <div class="form-text">
                        Opsional. Maksimal 5 file, masing-masing 5 MB.
                        Format: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG, ZIP.
                    </div>

                    <div id="errLampiran" class="text-danger small mt-1"></div>

                    @error('lampiran')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    @foreach ($errors->get('lampiran.*') as $messages)
                        @foreach ($messages as $message)
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @endforeach
                    @endforeach
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end">
                <button type="submit" id="btnKirim" class="btn btn-primary">
                    <i class="bi bi-send-fill me-1"></i>
                    Kirim
                </button>
            </div>
        </form>
    </div>

    <script>
        (function() {
            const form = document.getElementById('formSurat');

            /* ---------- Kepada ---------- */

            const USERS = @json(
                $users->map(fn($user) => [
                            'id' => $user->id,
                            'label' => $user->name . ' (' . $user->email . ')',
                        ])->values());

            const OLD = @json(array_map('strval', (array) old('kepada', [])));

            const byLabel = new Map(USERS.map(function(u) {
                return [u.label, u];
            }));

            const byId = new Map(USERS.map(function(u) {
                return [String(u.id), u];
            }));

            const daftar = document.getElementById('daftarKepada');
            const errKpd = document.getElementById('errKepada');

            function tambahBaris(idAwal) {
                const row = document.createElement('div');
                row.className = 'input-group mb-2';

                const input = document.createElement('input');
                input.type = 'text';
                input.className = 'form-control';
                input.placeholder = 'Ketik nama penerima';
                input.setAttribute('list', 'daftarUser');
                input.setAttribute('autocomplete', 'off');

                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'kepada[]';
                hidden.disabled = true;

                const hapus = document.createElement('button');
                hapus.type = 'button';
                hapus.className = 'btn btn-outline-danger';
                hapus.innerHTML = '<i class="bi bi-x-lg"></i>';
                hapus.setAttribute('aria-label', 'Hapus penerima');

                function sinkron() {
                    const teks = input.value.trim();
                    const u = byLabel.get(teks);

                    hidden.value = u ? u.id : '';
                    hidden.disabled = !u;

                    input.classList.toggle('is-invalid', teks !== '' && !u);

                    if (u) {
                        errKpd.classList.add('d-none');
                    }
                }

                input.addEventListener('input', sinkron);
                input.addEventListener('change', sinkron);

                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                    }
                });

                hapus.addEventListener('click', function() {
                    if (daftar.children.length > 1) {
                        row.remove();
                    } else {
                        input.value = '';
                        sinkron();
                    }
                });

                if (idAwal && byId.has(idAwal)) {
                    input.value = byId.get(idAwal).label;
                }

                row.appendChild(input);
                row.appendChild(hidden);
                row.appendChild(hapus);

                daftar.appendChild(row);

                sinkron();

                return input;
            }

            if (OLD.length) {
                OLD.forEach(function(id) {
                    tambahBaris(id);
                });
            } else {
                tambahBaris();
            }

            document.getElementById('btnTambahKepada')
                .addEventListener('click', function() {
                    tambahBaris().focus();
                });

            function cekKepada() {
                const inputs = Array.from(
                    daftar.querySelectorAll('input[type=text]')
                );

                const terisi = inputs.filter(function(i) {
                    return i.value.trim() !== '';
                });

                const ids = Array.from(
                    daftar.querySelectorAll('input[type=hidden]:not([disabled])')
                ).map(function(h) {
                    return h.value;
                });

                if (terisi.length === 0) {
                    return 'Pilih minimal satu penerima.';
                }

                if (ids.length !== terisi.length) {
                    return 'Ada nama yang tidak ditemukan. Pilih nama dari daftar saran.';
                }

                if (new Set(ids).size !== ids.length) {
                    return 'Ada penerima yang dipilih lebih dari sekali.';
                }

                return '';
            }

            /* ---------- Lampiran ---------- */

            const MAX_FILES = 5;
            const MAX_SIZE = 5 * 1024 * 1024;

            const input = document.getElementById('lampiran');
            const btnLmp = document.getElementById('btnLampiran');
            const listLmp = document.getElementById('daftarLampiran');
            const errLmp = document.getElementById('errLampiran');

            let dt = new DataTransfer();

            function ukuran(bytes) {
                return bytes >= 1048576 ?
                    (bytes / 1048576).toFixed(1) + ' MB' :
                    Math.max(1, Math.round(bytes / 1024)) + ' KB';
            }

            function renderLampiran() {
                listLmp.innerHTML = '';

                Array.from(dt.files).forEach(function(file, i) {
                    const li = document.createElement('li');

                    li.className =
                        'list-group-item d-flex justify-content-between align-items-center';

                    const nama = document.createElement('span');
                    nama.className = 'text-truncate me-2';
                    nama.textContent =
                        file.name + ' (' + ukuran(file.size) + ')';

                    const hapus = document.createElement('button');
                    hapus.type = 'button';
                    hapus.className = 'btn btn-sm btn-outline-danger';
                    hapus.innerHTML = '<i class="bi bi-x-lg"></i>';
                    hapus.setAttribute('aria-label', 'Hapus ' + file.name);

                    hapus.addEventListener('click', function() {
                        const baru = new DataTransfer();

                        Array.from(dt.files).forEach(function(f, j) {
                            if (j !== i) {
                                baru.items.add(f);
                            }
                        });

                        dt = baru;
                        input.files = dt.files;

                        errLmp.textContent = '';

                        renderLampiran();
                    });

                    li.appendChild(nama);
                    li.appendChild(hapus);

                    listLmp.appendChild(li);
                });
            }

            btnLmp.addEventListener('click', function() {
                input.click();
            });

            input.addEventListener('change', function() {
                const pesan = [];

                Array.from(input.files).forEach(function(f) {
                    if (dt.files.length >= MAX_FILES) {
                        if (!pesan.includes('Maksimal 5 file.')) {
                            pesan.push('Maksimal 5 file.');
                        }
                        return;
                    }

                    if (f.size > MAX_SIZE) {
                        pesan.push(f.name + ' melebihi 5 MB.');
                        return;
                    }

                    const sudahAda = Array.from(dt.files).some(function(x) {
                        return x.name === f.name && x.size === f.size;
                    });

                    if (!sudahAda) {
                        dt.items.add(f);
                    }
                });

                input.files = dt.files;
                errLmp.textContent = pesan.join(' ');

                renderLampiran();
            });

            /* ---------- Kirim Surat ---------- */

            form.addEventListener('submit', function(e) {
                const salah = cekKepada();

                if (salah) {
                    e.preventDefault();

                    errKpd.textContent = salah;
                    errKpd.classList.remove('d-none');

                    return;
                }

                if (!confirm(
                        'Surat yang sudah dikirim tidak dapat diubah atau dihapus. Kirim sekarang?'
                    )) {
                    e.preventDefault();
                    return;
                }

                document.getElementById('btnKirim').disabled = true;
            });

        })();
    </script>
@endsection
