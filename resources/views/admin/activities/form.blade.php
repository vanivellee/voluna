@if ($errors->any())
    <div class="v-alert v-alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-12">
        <label class="v-label">Judul Kegiatan</label>
        <input type="text" name="title" class="form-control v-input" placeholder="Relawan Mengajar Anak Pesisir" value="{{ old('title', $activity->title) }}" required>
    </div>

    <div class="col-md-6">
        <label class="v-label">Kategori / Bidang</label>
        <select name="category_id" class="form-select v-input" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $activity->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="v-label">Nama Penyelenggara</label>
        <input type="text" name="organizer" class="form-control v-input" placeholder="Komunitas Sahabat Anak" value="{{ old('organizer', $activity->organizer) }}" required>
    </div>

    <div class="col-12">
        <label class="v-label">Lokasi Kegiatan</label>
        <input type="text" name="location" class="form-control v-input" placeholder="Yogyakarta (Hybrid)" value="{{ old('location', $activity->location) }}" required>
    </div>

    <div class="col-md-4">
        <label class="v-label">Batas Pendaftaran</label>
        <input type="date" name="registration_deadline" class="form-control v-input" value="{{ old('registration_deadline', $activity->registration_deadline?->format('Y-m-d')) }}" required>
    </div>

    <div class="col-md-4">
        <label class="v-label">Tanggal Mulai</label>
        <input type="date" name="start_date" class="form-control v-input" value="{{ old('start_date', $activity->start_date?->format('Y-m-d')) }}" required>
    </div>

    <div class="col-md-4">
        <label class="v-label">Tanggal Selesai</label>
        <input type="date" name="end_date" class="form-control v-input" value="{{ old('end_date', $activity->end_date?->format('Y-m-d')) }}" required>
    </div>

    <div class="col-12">
        <label class="v-label">Deskripsi Kegiatan</label>
        <textarea name="description" class="form-control v-input" rows="3" placeholder="Tuliskan deskripsi lengkap kegiatan volunteer..." required>{{ old('description', $activity->description) }}</textarea>
    </div>

    <div class="col-12">
        <label class="v-label">Persyaratan</label>
        <textarea name="requirements" class="form-control v-input" rows="3" placeholder="Tuliskan poin-poin persyaratan relawan (satu poin per baris)..." required>{{ old('requirements', $activity->requirements) }}</textarea>
    </div>

    <div class="col-md-6">
        <label class="v-label">Tautan Pendaftaran Resmi</label>
        <input type="url" name="registration_url" class="form-control v-input" placeholder="https://forms.gle/..." value="{{ old('registration_url', $activity->registration_url) }}" required>
    </div>

    <div class="col-md-6">
        <label class="v-label">Status Kegiatan</label>
        <select name="status" class="form-select v-input" required>
            <option value="aktif" @selected(old('status', $activity->status ?? 'aktif') === 'aktif')>Aktif</option>
            <option value="selesai" @selected(old('status', $activity->status) === 'selesai')>Selesai</option>
        </select>
    </div>

    <div class="col-12">
        <label class="v-label">Upload Poster (format JPG/PNG)</label>
        @if ($activity->poster)
            <div class="mb-2">
                <img src="{{ asset('storage/' . $activity->poster) }}" alt="Poster" class="img-thumbnail" style="max-width: 150px;">
            </div>
        @endif
        <input type="file" name="poster" class="form-control v-input" accept="image/png, image/jpeg">
    </div>
</div>