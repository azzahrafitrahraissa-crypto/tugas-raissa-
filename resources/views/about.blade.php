<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Me | Fitrah Raissa</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/flowbite@1.6.5/dist/flowbite.min.js"></script>
  <style>
    body { font-family: 'Inter', sans-serif; }
    .card-modern { transition: all 0.3s ease; }
    .card-modern:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(236, 72, 153, 0.2); }
    .glow-pink:hover { box-shadow: 0 0 20px rgba(236,72,153,0.5); transform: scale(1.05); transition: all 0.3s ease; }
  </style>
</head>
<body class="bg-pink-50 text-gray-900">

  <!-- Navbar -->
  <nav class="bg-white/80 backdrop-blur-md border-pink-200 px-4 py-2.5 rounded-lg shadow-lg">
    <div class="container mx-auto flex justify-between items-center">
      <span class="text-xl font-bold text-pink-600">My Portfolio</span>
      <ul class="flex gap-6 text-sm font-medium">
        <li><a href="about.html" class="text-pink-700 glow-pink">About</a></li>
        <li><a href="projects.html" class="hover:text-pink-600 glow-pink">Projects</a></li>
        <li><a href="contact.html" class="hover:text-pink-600 glow-pink">Contact</a></li>
      </ul>
    </div>
  </nav>

  <!-- About Section -->
  <section id="about" class="py-20 bg-white">
    <div class="container mx-auto px-4">
      <h2 class="text-4xl font-bold text-center mb-12 text-pink-600">About Me</h2>
      <div class="max-w-lg mx-auto bg-gradient-to-br from-pink-100 to-pink-200 rounded-2xl border border-pink-300 shadow-2xl card-modern p-8">
        <div class="flex flex-col items-center pb-10">
          <div class="w-28 h-28 mb-4 rounded-full bg-pink-300 flex items-center justify-center shadow-lg">
            <svg class="w-16 h-16 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
          </div>
          <h5 class="mb-2 text-2xl font-bold text-gray-900">Fitrah Raissa Azzahra</h5>
          <span class="text-sm text-pink-500 font-medium">Mahasiswa Teknik Elektro</span>
          <p class="text-base text-gray-700 mt-6 text-center px-4 leading-relaxed">
            Saya seorang mahasiswa semester 5 jurusan Teknik Elektro (GCS). Saya senang mempelajari teknologi dan terus berkembang dalam dunia digital.
          </p>
        </div>
      </div>
    </div>
  </section>
</body>
</html>
