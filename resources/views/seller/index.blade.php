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

            <h6 class="text-white text-capitalize ps-3">List seller

            </h6>
            <a style="margin-left: 900px" href="{{ route('seller.create')}}" class="btn btn-success font-weight-bold text-xs">Add Seller</a>

          </div>
        </div>
        <div class="card-body px-0 pb-2">
          <div class="table-responsive p-0">
            <table class="table align-items-center mb-0">
              <thead>
                <tr>
                  <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Username</th>
                  <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Telephone number</th>

                  <th class="text text-uppercase text-xxs font-weight-bolder opacity-7">Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($seller as $s)
                <tr>

                  <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        {{$s->username}}
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        {{$s->no_telp}}
                    </div>
                  </td>

                  <td class="align-middle">
                    <a href="{{ route('seller.edit', $s->id)}}" class="btn btn-warning font-weight-bold text-xs">Edit</a>
                   <form action="{{ route('seller.destroy', $s->id) }}" method="POST" style="display:inline-block;">
  @csrf
  @method('DELETE')
  <button type="button" class="btn btn-danger font-weight-bold text-xs" id="deleteButton{{ $s->id }}">Delete</button>
</form>

<script>
  // Inisialisasi SweetAlert2 untuk tombol Delete
  document.getElementById('deleteButton{{ $s->id }}').addEventListener('click', function(e) {
    e.preventDefault();

    Swal.fire({
      title: 'Are you sure want delete this account??',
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
