<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LevItem - Order Form</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              primary: '#e91e63', /* Ubah warna primary jadi pink */
              secondary: '#121212',
            }
          }
        }
      }
    </script>
</head>
<body class="bg-secondary min-h-screen">
    <custom-navbar></custom-navbar>
    
    <main class="container mx-auto px-4 py-8">
        <div class="max-w-3xl mx-auto bg-white/90 backdrop-blur-sm rounded-xl shadow-2xl overflow-hidden border border-primary/30">
            <div class="bg-primary text-white p-6">
                <h1 class="text-2xl font-bold flex items-center gap-2">
                    <i data-feather="shopping-cart"></i>
                    LevItem Order Form
                </h1>
                <p class="opacity-80 mt-1">Fill out this form to complete your purchase</p>
            </div>

            <form class="p-6 md:p-8 space-y-6" id="orderForm" method="POST" action="{{ route('transaksi.store') }}">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Product Info -->
                    <div class="space-y-4 md:col-span-2 border-b border-primary/20 pb-6">
                        <h2 class="text-xl font-semibold text-primary flex items-center gap-2">
                            <i data-feather="package"></i>
                            Product Information
                        </h2>
                        
                        <div>
                            <label for="nama_produk" class="block text-sm font-medium text-black/80 mb-1">Product Name</label>
                            <input type="text" id="nama_produk" name="nama_produk" 
                                   value="{{ $selectedProduk->nama_produk ?? '' }}" readonly
                                   class="w-full px-4 py-2 rounded-lg bg-white border border-primary/30 focus:border-primary focus:ring-1 focus:ring-primary text-black placeholder-black/50">
                        </div>

                        <!-- ID Produk dikirim ke backend -->
                        <input type="hidden" id="id_produk" name="id_produk" value="{{ $selectedProduk->id ?? '' }}">

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="quantity" class="block text-sm font-medium text-black/80 mb-1">Quantity</label>
                                <input type="number" id="quantity" name="jumlah" min="1" value="1" required
                                       class="w-full px-4 py-2 rounded-lg bg-white border border-primary/30 focus:border-primary focus:ring-1 focus:ring-primary text-black placeholder-black/50">
                            </div>
                            <div>
                                <label for="total" class="block text-sm font-medium text-black/80 mb-1">Total Price</label>
                                <input type="number" id="total" name="total" required readonly
                                       class="w-full px-4 py-2 rounded-lg bg-white border border-primary/30 focus:border-primary focus:ring-1 focus:ring-primary text-black placeholder-black/50" 
                                       value="{{ $selectedProduk->harga_setelah_diskon ?? 0 }}">
                            </div>
                        </div>
                    </div>

                    <!-- Buyer Info -->
                    <div class="space-y-4 border-b border-primary/20 pb-6 md:border-b-0">
                        <h2 class="text-xl font-semibold text-primary flex items-center gap-2">
                            <i data-feather="user"></i>
                            Buyer Information
                        </h2>
                        
                        <!-- ✅ Username otomatis dari session login -->
                        <div>
                            <label for="username" class="block text-sm font-medium text-black/80 mb-1">Username</label>
                            <input type="text" id="username" name="nama_akun_buyer"
                                   value="{{ session('user')->username ?? '' }}" readonly
                                   class="w-full px-4 py-2 rounded-lg bg-white border border-primary/30 focus:border-primary focus:ring-1 focus:ring-primary text-black placeholder-black/50">
                        </div>

                        <!-- ✅ Full Name diisi manual -->
                        <div>
                            <label for="nama_buyer" class="block text-sm font-medium text-black/80 mb-1">Full Name</label>
                            <input type="text" id="nama_buyer" name="nama_buyer" required
                                   class="w-full px-4 py-2 rounded-lg bg-white border border-primary/30 focus:border-primary focus:ring-1 focus:ring-primary text-black placeholder-black/50">
                        </div>
                        
                        <div>
                            <label for="buyerAddress" class="block text-sm font-medium text-black/80 mb-1">Shipping Address</label>
                            <textarea id="alamat" name="alamat" rows="3" required
                                      class="w-full px-4 py-2 rounded-lg bg-white border border-primary/30 focus:border-primary focus:ring-1 focus:ring-primary text-black placeholder-black/50"></textarea>
                        </div>

                        <!-- Hidden id_buyer (otomatis dari session) -->
                        <input type="hidden" name="id_buyer" value="{{ session('user')->id ?? '' }}">
                    </div>

                    <!-- Seller Info -->
                    <div class="space-y-4">
                        <h2 class="text-xl font-semibold text-primary flex items-center gap-2">
                            <i data-feather="shopping-bag"></i>
                            Seller Information
                        </h2>
                        
                       <!-- Hidden ID seller -->
                       <input type="hidden" name="id_seller" value="{{ $sellerId }}">

                       <!-- Tampilkan nama seller -->
                       <div>
                           <label for="sellerName" class="block text-sm font-medium text-black/80 mb-1">Seller</label>
                           <input type="text" id="sellerName" value="{{ $sellerName }}" readonly
                                  class="w-full px-4 py-2 rounded-lg bg-white border border-primary/30 focus:border-primary focus:ring-1 focus:ring-primary text-black placeholder-black/50">
                       </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="pt-4 flex justify-between">
                    <button type="button" onclick="window.location='{{ route('beranda.index') }}'" 
                        class="px-6 py-3 bg-primary hover:bg-primary/90 text-white font-medium rounded-lg transition-all flex items-center gap-2">
                        Back
                    </button>

                    <button type="submit" 
                        class="px-6 py-3 bg-primary hover:bg-primary/90 text-white font-medium rounded-lg transition-all flex items-center gap-2">
                        <i data-feather="check-circle"></i>
                        Place Order
                    </button>
                </div>

            </form>
        </div>
    </main>

    <custom-footer></custom-footer>

    <script src="components/navbarr.js"></script>
    <script src="components/footerr.js"></script>
    <script src="script.js"></script>
    <script>
        feather.replace();

        // Ambil harga setelah diskon dari backend
        const hargaDiskon = parseFloat({{ $selectedProduk->harga_setelah_diskon ?? 0 }});

        const quantityInput = document.getElementById('quantity');
        const totalInput = document.getElementById('total');

        // Set total awal sesuai quantity default 1
        totalInput.value = hargaDiskon.toFixed(2);

        // Update total otomatis saat quantity berubah
        quantityInput.addEventListener('input', function() {
            const qty = parseInt(this.value) || 1;
            totalInput.value = (qty * hargaDiskon).toFixed(2);
        });
    </script>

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
