@extends('DashboardAdmin.master.Master')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Kategori</h1>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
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
                <label class="form-label text-muted">Nama Kategori Lama :</label>
                <input type="text" class="form-control bg-light" value="{{ $category->name }}" readonly>
                <small class="text-info">* Kategori ini merupakan data yang tersimpan di database saat ini.</small>
            </div>
        </div>
    </div>

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Nama Kategori Baru</label>
            <input type="text"
                   name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   id="name"
                   placeholder="Masukkan nama kategori baru..."
                   value="{{ old('name', $category->name) }}">

            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
