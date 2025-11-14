<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LevItem - Contact</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-white text-gray-900 font-sans">
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="py-6 border-b border-gray-200">
            <div class="container mx-auto px-4">
                <h1 class="text-3xl font-bold text-center text-[#e91e63]">Contact Us</h1>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-grow container mx-auto px-4 py-12 max-w-3xl">
            <div class="bg-white rounded-lg shadow-sm p-8 border border-gray-200">
                <div class="mb-10 text-center">
                    <i data-feather="mail" class="w-12 h-12 mx-auto  text-[#e91e63]"></i>
                    <h2 class="text-2xl font-semibold mt-4 text-[#e91e63]">Drop Us a Line</h2>
                    <p class="text-gray-600 mt-2">We'll get back to you as soon as possible</p>
                </div>

                <form class="space-y-6" action="{{ route('contact.store')}}" method="POST">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Your Name</label>
                        <input type="text" name="name" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent" placeholder="Your Name">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input type="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent" placeholder="you@example.com">
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Your Message</label>
                        <textarea name="message" rows="6" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent" placeholder="Type your message here..."></textarea>
                    </div>
                   <div class="flex justify-center items-center gap-4">
   
                    <a href="{{ route('beranda.index') }}">
                     <button class="bg-[#e91e63] text-white py-3 px-4 rounded-md hover:bg-gray-800 transition duration-200">
                        Back
                    </button>
                    </a>

   
                   <button type="submit"  class="flex-1 bg-[#e91e63] text-white py-3 px-4 rounded-md hover:bg-gray-800 transition duration-200 flex items-center justify-center">
                  <i data-feather="send" class="mr-2"></i>
                  Send Message
                  </button>
                 </div>

                </form>
            </div>
        </main>

        <!-- Footer -->
        <footer class="py-6 border-t border-gray-200">
            <div class="container mx-auto px-4 text-center text-gray-500 text-sm">
                <p>© 2023 Ink & Paper Contact Portal. All rights reserved.</p>
            </div>
        </footer>
    </div>

    <script src="script.js"></script>
    <script>
        feather.replace();
    </script>
</body>
</html>