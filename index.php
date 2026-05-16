<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SIH Judge Portal GHRCE</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Overlay for gradient effect on image */
    .bg-overlay {
      background: linear-gradient(
        rgba(0, 0, 0, 0.65),
        rgba(0, 0, 0, 0.65)
      );
    }
  </style>
</head>
<body class="min-h-screen bg-gray-200">
  <div
    class="relative flex flex-col min-h-screen justify-center"
    style="background-image: url('https://i.ibb.co/tPbmgkm9/slide-1-resize-1.png'); background-size: cover; background-position: center;">
    <!-- Overlay for darkening background -->
    <div class="absolute inset-0 bg-overlay"></div>

    <div class="relative z-10 max-w-7xl mx-auto p-6 sm:p-10 flex flex-col-reverse md:flex-row items-center md:items-start gap-8 min-h-[70vh]">
      <!-- Left Text Content -->
      <div class="text-white max-w-lg flex flex-col gap-6">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold">
          Smart <span class="text-orange-500">India</span> Hackathon<br />
          <span class="block mt-1">Judge Portal</span>
        </h1>
        <p class="text-gray-300 text-base sm:text-lg">
          Streamline your judging experience with intelligent room management,
          real-time collaboration, and comprehensive evaluation tools.
        </p>
        <div class="flex flex-wrap gap-4 mt-4">
            <a href="judge_dashboard.php">
          <button
            class="inline-flex items-center px-6 py-3 bg-green-600 hover:bg-green-700 rounded-full shadow-lg text-white font-semibold transition duration-300"
            aria-label="Start Judging">
            <svg
              class="w-5 h-5 mr-2"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              stroke-linecap="round"
              stroke-linejoin="round"
              viewBox="0 0 24 24"
            >
              <polygon points="5 3 19 12 5 21 5 3" />
            </svg>
            Start Judging
          </button></a>
        </div>
        <div class="flex flex-wrap text-gray-400 text-sm gap-6 mt-6">
        </div>
      </div>

      <!-- Right Logo Content -->
      <div class="bg-[#ffffff] rounded-lg flex justify-center items-center max-w-xs w-full shadow-lg">
        <img
          src="https://i.ibb.co/dswLHf0d/unnamed-1-removebg-preview.png"
          alt="SIH Logo"
          class="max-w-full h-auto object-contain"
        />
      </div>
    </div>
  </div>

  <script>
    // JS can be used to enhance interactivity if needed.
    // Placeholder for future functionality.
  </script>
</body>
</html>
