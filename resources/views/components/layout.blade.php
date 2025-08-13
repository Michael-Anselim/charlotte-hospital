<!DOCTYPE html>
<html lang="en">
  
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>
      Charlotte Hospital | {{ $title }}
    </title>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css"
    rel="stylesheet" />
    @vite( ['resources/css/app.css', 'resources/js/app.js'])
  </head>
  
  <body class="bg-[#F8F8F8] text-gray-700 font-display min-h-screen">
    <x-navbar>
    </x-navbar>
    <x-back-to-top>
    </x-back-to-top>
    <main class="pt-16 md:pt-20">
      <div>
        {{ $slot }}
      </div>
    </main>
    <x-footer>
    </x-footer>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js">
    </script>
  </body>

</html>