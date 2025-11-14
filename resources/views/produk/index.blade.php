@extends('layouts.master')

@section('content')
<div class="container-fluid py-4">

  {{-- CARD JUDUL / STATISTIK --}}
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
          <h6 class="text-white text-capitalize ps-3">Dashboard Overview</h6>
        </div>
      </div>
    </div>
  </div>

  {{-- SPASI ANTARA BAGIAN --}}
  <div class="my-4"></div>

  {{-- TABLE SECTION --}}
  <div class="row">
    <div class="col-12">
      <div class="card my-4">
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
          <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">

            <h6 class="text-white text-capitalize ps-3">Product List

            </h6>
            <a style="margin-left: 900px" href="{{ route('produk.create')}}" class="btn btn-success font-weight-bold text-xs">Add Product</a>

          </div>
        </div>
        <div class="card-body px-0 pb-2">
          <div class="table-responsive p-0">
            <table class="table align-items-center mb-0">
              <thead>
                <tr>
                <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Picture</th>
                  <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Product Name</th>
                  <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Type of product</th>
                  <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Price</th>
                  <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Discount</th>
                  <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Price after discount</th>
                  <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Stock</th>
                  <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Added by</th>

                  <th class="text text-uppercase text-xxs font-weight-bolder opacity-7">Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($produk as $p)
                <tr>
                    <td>
          <img src="{{ asset('storage/images/' . $p->gambar) }}" alt="Gambar Barang" class="img-fluid" style="max-width: 100px; height: auto;">
        </td>

                  <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        {{$p->nama_produk}}
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        {{$p->nama_jenis}}
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        Rp {{$p->harga}}
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        {{$p->diskon}}%
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        Rp {{$p->harga_setelah_diskon}}
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        {{$p->stok}}
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        {{$p->ditambahkan_oleh}}
                    </div>
                  </td>

                  <td class="align-middle">
                    <a href="{{ route('produk.edit', $p->id)}}" class="btn btn-warning font-weight-bold text-xs">Edit</a>
                   <form action="{{ route('produk.destroy', $p->id) }}" method="POST" style="display:inline-block;">
  @csrf
  @method('DELETE')
  <button type="button" class="btn btn-danger font-weight-bold text-xs" id="deleteButton{{ $p->id }}">Delete</button>
</form>

<script>
  // Inisialisasi SweetAlert2 untuk tombol Delete
  document.getElementById('deleteButton{{ $p->id }}').addEventListener('click', function(e) {
    e.preventDefault();

    Swal.fire({
      title: 'Are you sure want delete this product??',
      text: 'You won\'t be able to revert this!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!',
      cancelButtonText: 'Cancel'
    }).then((result) => {
      if (result.isConfirmed) {
        // Submit the form if user confirms
        this.closest('form').submit();
      }
    });
  });
</script>

                  </td>
                </tr>

                @endforeach
              </tbody>
            </table>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>
 <a href="{{ route('dashboard.index')}}" class="btn btn-primary font-weight-bold text-xs">Back</a>
 <script src=" https://cdn.jsdelivr.net/npm/sweetalert2@11.22.2/dist/sweetalert2.all.min.js "></script> @if (session('success')) <script> Swal.fire({ title: "Success!", text: "{{ session('success') }}", icon: "success" }); </script> @endif

@endsection
