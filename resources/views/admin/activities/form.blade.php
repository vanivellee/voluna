@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Judul Kegiatan</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $activity->title) }}" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-select" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $activity->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Penyelenggara</label>
        <input type="text" name="organizer" class="form-control" value="{{ old('organizer', $activity->organizer) }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Lokasi</label>
        <input type="text" name="location" class="form-control" value="{{ old('location', $activity->location) }}" placeholder="Contoh: Jakarta Selatan atau Online" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Batas Pendaftaran</label>
        <input type="date" name="registration_deadline" class="form-control" value="{{ old('registration_deadline', $activity->registration_deadline?->format('Y-m-d')) }}" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Tanggal Mulai</label>
        <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $activity->start_date?->format('Y-m-d')) }}" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Tanggal Selesai</label>
        <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $activity->end_date?->format('Y-m-d')) }}" required>
    </div>

    <div class="col-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="5" required>{{ old('description', $activity->description) }}</textarea>
    </div>

    <div class="col-12">
        <label class="form-label">Persyaratan</label>
        <textarea name="requirements" class="form-control" rows="4" required>{{ old('requirements', $activity->requirements) }}</textarea>
        <div class="form-text">Tulis satu syarat per baris.</div>
    </div>

    <div class="col-md-8">
        <label class="form-label">Link Pendaftaran</label>
        <input type="url" name="registration_url" class="form-control" value="{{ old('registration_url', $activity->registration_url) }}" placeholder="https://forms.gle/..." required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            <option value="aktif" @selected(old('status', $activity->status ?? 'aktif') === 'aktif')>Aktif</option>
            <option value="selesai" @selected(old('status', $activity->status) === 'selesai')>Selesai</option>
        </select>
    </div>

    <div class="col-12">
        <label class="form-label">Poster (opsional)</label>
        @if ($activity->poster)
            <div class="mb-2">
                <img src="{{ asset('storage/' . $activity->poster) }}" alt="Poster" class="img-thumbnail" style="max-width: 150px;">
            </div>
        @endif
        <input type="file" name="poster" class="form-control" accept="image/*">
        <div class="form-text">Format gambar (JPG/PNG), maksimal 2 MB.</div>
    </div>
</div>