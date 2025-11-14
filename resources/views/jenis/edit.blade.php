@extends('layouts.master')
@section('content')

 <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
          <h6 class="text-white text-capitalize ps-3">Edit type form</h6>
        </div>
      </div>
    </div>
  </div>

  {{-- SPASI ANTARA BAGIAN --}}
  <div class="my-4"></div>

<div class="card my-4">
    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
      <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
        <h6 class="text-white text-capitalize ps-3">Please input type of product</h6>
      </div>
    </div>
    <div class="card-body px-0 pb-2">
      <div class="container">
        <form action="{{ route('jenis.update', $jenis->id)}}" method="POST" enctype="multipart/form-data" >
          @csrf
          @method('PUT')
          <div class="row">
            <div class="col-md-12">
                <label class="form-label">Nama Jenis</label>
              <div class="input-group input-group-outline my-3">

                <input type="text" class="form-control" name="nama_jenis" value="{{ old('nama_jenis', $jenis->nama_jenis)}}">
                @error('nama_jenis')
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
<a href="{{ route('jenis.index')}}" class="btn btn-primary font-weight-bold text-xs">Back</a>
@endsection
