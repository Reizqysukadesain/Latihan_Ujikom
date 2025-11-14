@extends('layouts.master')
@section('content')

 <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
          <h6 class="text-white text-capitalize ps-3">Edit seller form</h6>
        </div>
      </div>
    </div>
  </div>

  {{-- SPASI ANTARA BAGIAN --}}
  <div class="my-4"></div>

<div class="card my-4">
    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
      <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
        <h6 class="text-white text-capitalize ps-3">Please input the account</h6>
      </div>
    </div>
    <div class="card-body px-0 pb-2">
      <div class="container">
        <form action="{{ route('seller.update', $seller->id)}}" method="POST" enctype="multipart/form-data" >
          @csrf
          @method('PUT')
          <div class="row">
            <div class="col-md-12">
                <label class="form-label">Username</label>
              <div class="input-group input-group-outline my-3">

                <input type="text" class="form-control" name="username" value="{{ old('username', $seller->username)}}">
                @error('username')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
              </div>
            </div>


            <div class="col-md-12">
                <label class="form-label">Password</label>
              <div class="input-group input-group-outline my-3">

                <input type="password" class="form-control" name="password" id="password" value="{{ old('password', $seller->password)}}">
                @error('password')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
                <button id="togglePassword" type="button"
          aria-label="Tampilkan password"
          style="position:absolute; right:8px; top:50%; transform:translateY(-50%); background:transparent; border:none; cursor:pointer;">
    <!-- ikon mata (eye) -->
    <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
      <circle cx="12" cy="12" r="3"/>
    </svg>
  </button>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const pwd = document.getElementById('password');
    const btn = document.getElementById('togglePassword');
    const eye = document.getElementById('eyeIcon');

    btn.addEventListener('click', function () {
      const type = pwd.getAttribute('type') === 'password' ? 'text' : 'password';
      pwd.setAttribute('type', type);

      // update aria-label untuk aksesibilitas
      btn.setAttribute('aria-label', type === 'password' ? 'Tampilkan password' : 'Sembunyikan password');

      // optionally toggle icon (simple swap)
      if (type === 'text') {
        // contoh: mengganti stroke-line untuk eye-off (you can replace with different SVG)
        eye.innerHTML = '<path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7 1.61-2.68 4.01-4.82 6.77-6.16"/><path d="M1 1l22 22"/>';
      } else {
        eye.innerHTML = '<path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/>';
      }
    });
  });
</script>
              </div>
            </div>

            <div class="row">
            <div class="col-md-12">
                <label class="form-label">Telephone number</label>
              <div class="input-group input-group-outline my-3">

                <input type="text" class="form-control" name="no_telp" value="{{ old('no_telp', $seller->no_telp)}}">
                @error('no_telp')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
              </div>
            </div>
          <button type="submit" class="btn btn-primary">Submit</button>
        </form>
      </div>
    </div>
  </div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="{{ route('seller.index')}}" class="btn btn-primary font-weight-bold text-xs">Back</a>
@endsection
