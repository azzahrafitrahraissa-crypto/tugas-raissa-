<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact | Fitrah Raissa</title>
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
        <li><a href="projects.html" class="hover:text-pink-600 glow-pink">Projects</a></li>
        <li><a href="contact.html" class="text-pink-700 glow-pink">Contact</a></li>
      </ul>
    </div>
  </nav>

  <!-- Contact Section -->
  <section id="contact" class="py-20 bg-pink-50">
    <div class="container mx-auto px-4">
      <h2 class="text-4xl font-bold text-center mb-12 text-pink-600">Contact Me</h2>
      <form class="max-w-lg mx-auto bg-white rounded-2xl border border-pink-300 shadow-2xl p-8 card-modern">
        <div class="mb-6">
          <label for="email" class="block mb-3 text-sm font-medium text-gray-900 flex items-center">
            <svg class="w-5 h-5 mr-2 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            Your email
          </label>
          <input type="email" id="email" class="bg-pink-50 border border-pink-300 text-gray-900 text-sm rounded-xl focus:ring-pink-500 focus:border-pink-500 block w-full p-3 shadow-sm" placeholder="azzahrafitrahraissa@gmail.com" required>
        </div>
        <div class="mb-6">
          <label for="message" class="block mb-3 text-sm font-medium text-gray-900 flex items-center">
            <svg class="w-5 h-5 mr-2 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-9-8"></path>
            </svg>
            Message
          </label>
          <textarea id="message" rows="5" class="bg-pink-50 border border-pink-300 text-gray-900 text-sm rounded-xl focus:ring-pink-500 focus:border-pink-500 block w-full p-3 shadow-sm" placeholder="Tulis pesanmu di sini..." required></textarea>
        </div>
        <button type="submit" class="w-full text-white bg-pink-600 hover:bg-pink-700 focus:ring-4 focus:ring-pink-300 font-medium rounded-full text-sm px-5 py-3 glow-pink shadow-lg">Send Message</button>
      </form>
    </div>
  </section>
</body>
</html>
