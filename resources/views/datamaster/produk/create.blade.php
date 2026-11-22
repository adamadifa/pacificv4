<form action="{{ route('produk.store') }}" id="formcreateProduk" method="POST" enctype="multipart/form-data">
    @csrf
    <x-input-with-icon icon="ti ti-barcode" label="Kode Produk" name="kode_produk" />
    <x-input-with-icon icon="ti ti-file-text" label="Nama Produk" name="nama_produk" />
    <x-select label="Jenis Produk" name="kode_jenis_produk" :data="$jenisproduk" key="kode_jenis_produk"
        textShow="nama_jenis_produk" />
    <x-select label="Kategori Produk" name="kode_kategori_produk" :data="$kategoriproduk" key="kode_kategori_produk"
        textShow="nama_kategori_produk" />
    <x-input-with-icon icon="ti ti-file-text" label="Satuan" name="satuan" />
    <div class="row">
        <div class="col-4">
            <x-input-with-icon icon="ti ti-file-text" label="Isi Pcs / Dus" name="isi_pcs_dus" />
        </div>
        <div class="col-4">
            <x-input-with-icon icon="ti ti-file-text" label="Isi Pack / Dus" name="isi_pack_dus" />
        </div>
        <div class="col-4">
            <x-input-with-icon icon="ti ti-file-text" label="Isi Pcs / Pack" name="isi_pcs_pack" />
        </div>
    </div>
    <div class="form-group mb-3">
        <select name="status_aktif_produk" id="status_aktif_produk" class="form-select">
            <option value="">Status</option>
            <option value="1">Aktif</option>
            <option value="0">Non Aktif</option>
        </select>
    </div>

    <x-input-with-icon icon="ti ti-barcode" label="Kode SKU" name="kode_sku" />
    <x-input-with-icon icon="ti ti-file-text" label="Urutan" name="urutan" />

    <div class="row mb-3">
        <div class="col-12">
            <label class="form-label fw-semibold"><i class="ti ti-photo me-1"></i>Foto Produk (Opsional)</label>
            <input type="file" name="foto" id="foto_create" class="form-control" accept="image/png,image/jpeg,image/webp,image/jpg" onchange="previewImageCreate(this)">
            <small class="text-muted d-block mt-1">Format: JPG, PNG, WEBP (Maksimal 3 MB)</small>
            <div id="preview_wrapper_create" class="mt-2 text-center" style="display:none;">
                <img id="preview_foto_create" src="" alt="Preview" class="rounded border p-1 shadow-sm bg-white" style="max-height: 120px; object-fit: contain;">
            </div>
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-primary w-100" type="submit">
            <ion-icon name="send-outline" class="me-1"></ion-icon>
            Submit
        </button>
    </div>
</form>

<script>
    function previewImageCreate(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#preview_foto_create').attr('src', e.target.result);
                $('#preview_wrapper_create').show();
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<script src="{{ asset('/assets/vendor/libs/@form-validation/umd/bundle/popular.min.js') }}"></script>
<script src="{{ asset('/assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js') }}"></script>
<script src="{{ asset('/assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js') }}"></script>
<script src="{{ asset('assets/js/pages/produk/create.js') }}"></script>
