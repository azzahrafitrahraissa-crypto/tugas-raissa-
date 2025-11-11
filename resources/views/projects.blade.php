<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Projects | Fitrah Raissa</title>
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
        <li><a href="about.html" class="hover:text-pink-600 glow-pink">About</a></li>
        <li><a href="projects.html" class="text-pink-700 glow-pink">Projects</a></li>
        <li><a href="contact.html" class="hover:text-pink-600 glow-pink">Contact</a></li>
      </ul>
    </div>
  </nav>

  <!-- Projects Section -->
  <section id="projects" class="py-20 bg-white">
    <div class="container mx-auto px-4">
      <h2 class="text-4xl font-bold text-center mb-12 text-pink-600">My Projects</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        <!-- Project 1 -->
        <div class="max-w-sm bg-gradient-to-br from-pink-100 to-pink-200 rounded-2xl border border-pink-300 shadow-2xl card-modern overflow-hidden">
          <img class="rounded-t-2xl" src="https://via.placeholder.com/400x200" alt="Project 1">
          <div class="p-6">
            <h5 class="mb-3 text-2xl font-bold tracking-tight text-gray-900">Project 1</h5>
            <p class="mb-4 font-normal text-gray-700">A web app built with React and Tailwind.</p>
            <a href="#" class="inline-flex items-center px-4 py-2 text-sm font-medium text-center text-white bg-pink-600 rounded-full hover:bg-pink-700 focus:ring-4 focus:ring-pink-300 glow-pink shadow-lg">View Demo</a>
          </div>
        </div>

        <!-- Project 2 -->
        <div class="max-w-sm bg-gradient-to-br from-pink-100 to-pink-200 rounded-2xl border border-pink-300 shadow-2xl card-modern overflow-hidden">
          <img class="rounded-t-2xl" src="https://via.placeholder.com/400x200" alt="Project 2">
          <div class="p-6">
            <h5 class="mb-3 text-2xl font-bold tracking-tight text-gray-900">Project 2</h5>
            <p class="mb-4 font-normal text-gray-700">An e-commerce site using Node.js.</p>
            <a href="#" class="inline-flex items-center px-4 py-2 text-sm font-medium text-center text-white bg-pink-600 rounded-full hover:bg-pink-700 focus:ring-4 focus:ring-pink-300 glow-pink shadow-lg">View Demo</a>
          </div>
        </div>

        <!-- Project 3 -->
        <div class="max-w-sm bg-gradient-to-br from-pink-100 to-pink-200 rounded-2xl border border-pink-300 shadow-2xl card-modern overflow-hidden">
          <img class="rounded-t-2xl" src="https://via.placeholder.com/400x200" alt="Project 3">
          <div class="p-6">
            <h5 class="mb-3 text-2xl font-bold tracking-tight text-gray-900">Project 3</h5>
            <p class="mb-4 font-normal text-gray-700">A mobile app prototype.</p>
            <a href="#" class="inline-flex items-center px-4 py-2 text-sm font-medium text-center text-white bg-pink-600 rounded-full hover:bg-pink-700 focus:ring-4 focus:ring-pink-300 glow-pink shadow-lg">View Demo</a>
          </div>
        </div>
      </div>
    </div>
  </section>
</body>
</html>
