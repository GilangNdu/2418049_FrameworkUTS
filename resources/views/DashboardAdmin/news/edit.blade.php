@extends('DashboardAdmin.master.Master')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.css">
@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Edit Berita</h1>
        <a href="{{ route('news.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Edit Kategori</h6>
                </div>


                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">DATA SAAT INI</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-muted">Judul Lama :</label>
                            <input type="text" class="form-control bg-light" value="{{ $news->Title }}" readonly>
                            <label class="form-label text-muted">Kategori Lama :</label>
                            <input type="text" class="form-control bg-light" value="{{ $news->category->name }}"
                                readonly>
                            <label class="form-label text-muted">Gambar Lama :</label>
                            <input type="text" class="form-control bg-light" value="{{ $news->image }}" readonly>
                        </div>
                    </div>
                </div>

                <form action="{{ route('news.update', [$news->id, $news->slug]) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="Title" class="form-label">Judul Baru</label>
                        <input type="text" name="Title" class="form-control @error('Title') is-invalid @enderror"
                            id="Title" placeholder="Masukkan nama kategori baru..."
                            value="{{ old('Title', $news->Title) }}" required>

                        @error('Title')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                            <option value="">Pilih Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konten</label>
                        <textarea class="form-control" name="content" id="summernote" cols="30" rows="10">{{ old('content', $news->content) }}</textarea>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-success">Update</button>
                        <a href="{{ route('news.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        @endsection
        @section('page-script')
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.js"></script>
            <script>
                $(document).ready(function() {
                    $('#summernote').summernote({
                        height: 300,
                        callbacks: {
                            onImageUpload: function(files) {
                                uploadImage(files[0]);
                            }
                        }
                    });
                    function uploadImage(file) {
                let formData = new FormData();
                formData.append("image", file);

                $.ajax({
                    url: "{{ route('news.uploadImage') }}",
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.url) {
                            $('#summernote').summernote('insertImage', response.url);
                            $('#image').val(response.filename);
                        }
                    }
                });
            }
                });
            </script>
        @endsection
