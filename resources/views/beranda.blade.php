<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LevItem - Home</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#800020',
                        secondary: '#0F172A'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100">
   <custom-navbar logout-url="{{ route('actionLogout') }}" contact-url="{{ route('contact.create') }}" user-role="{{ session('role') }}" user-name="{{ session('user')->username ?? 'Guest' }}"></custom-navbar>

   
    <main class="min-h-screen">
        <!-- Hero Section -->
        <section class="relative bg-gradient-to-r from-primary to-secondary text-white py-20">
            <div class="container mx-auto px-4 text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">LevItem</h1>
                <p class="text-xl md:text-2xl mb-8">Premium Product, And The Best</p>
                
            </div>
        </section>

        <!-- Produk Unggulan -->
        <section class="py-16 container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-primary">New Product</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach ($produk as $item)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <img src="{{ asset('storage/images/' . $item->gambar) }}" 
                         alt="{{ $item->nama_produk }}" 
                         class="w-full h-48 object-cover">

                    <div class="p-4">
                        <h3 class="font-bold text-xl mb-2">{{ $item->nama_produk }}</h3>
                        <p class="text-gray-600 mb-4">
                            @if ($item->diskon > 0)
                                <span class="line-through text-gray-400">Rp {{ number_format($item->harga, 0, ',', '.') }}</span><br>
                                <span class="text-primary font-bold">
                                    Rp {{ number_format($item->harga_setelah_diskon, 0, ',', '.') }}
                                </span>
                            @else
                                Rp{{ number_format($item->harga, 0, ',', '.') }}
                            @endif
                        </p>

                       <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
    <!-- Kiri: Stok + Ditambahkan oleh -->
    <div class="mb-2 md:mb-0">
        <span class="font-bold text-primary">Stok: {{ $item->stok }}</span><br>
        <span class="text-gray-600 text-sm">Added By: {{ $item->ditambahkan_oleh }}</span>
    </div>

    <!-- Kanan: Tombol Beli -->
    <a href="{{ route('transaksi.create', [
    'seller' => $item->id_seller,
    'produk' => $item->id,
    'sellerName' => $item->ditambahkan_oleh
]) }}">
    <button class="bg-primary text-white px-4 py-2 rounded hover:bg-opacity-90">Beli</button>
</a>

</div>

                    </div>
                </div>
                @endforeach
            </div>
        </section>

       {{-- cek role buyer --}}
@if(session('role') === 'buyer')
<section class="relative bg-gradient-to-r from-primary to-secondary text-white py-20">
    <div class="container mx-auto px-4 text-center">
        <h3 class="text-4xl md:text-6xl font-bold mb-6">Upgrade Your Account To Seller!</h3>
        <p class="text-xl md:text-2xl mb-8">Want sell some product? Click upgrade!</p>

        <form action="{{ route('upgrade.to.seller') }}" method="POST">
            @csrf
            <button type="submit" class="bg-white text-primary px-8 py-3 rounded-full font-bold hover:bg-gray-100 transition duration-300 ">Upgrade</button>
        </form>
    </div>
</section>
@endif


    </main>

    

    <custom-footer></custom-footer>

    <script src="components/navbar.js"></script>
    <script src="components/footer.js"></script>
    <script src="components/product-card.js"></script>
    <script src="script.js"></script>
    <script>
        feather.replace();
    </script>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.2/dist/sweetalert2.all.min.js"></script>
    <script>
    @if (session('success'))
    Swal.fire({
        icon: "success",
        title: "Success!",
        text: "{{ session('success') }}",
        showConfirmButton: true
    });
    @elseif (session('error'))
    Swal.fire({
        icon: "error",
        title: "Failed!",
        text: "{{ session('error') }}",
        showConfirmButton: true
    });
    @endif
    </script>

</body>
</html>
