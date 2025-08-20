<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <title>Document</title>
</head>
<body>
   <div class="px-8 py-4 mx-auto pt-16 max-w-lg shadow-md">
      <h1 class="text-2xl font-semibold text-center">Login Form</h1>
      <p class="text-md pt-4 mb-6 text-center font-medium">Enter Your Email and Password to Login</p>
      <form action="{{ route('login') }}" method="POST" class="shadow-md px-8 py-4 bg-gray-50 flex flex-col items-center">
        @csrf
        <div>
          <div class="mb-3">
            <label for="email" class="block mb-3 font-medium">Email Address</label>
            <input type="email" name="email" id="email"  class="block bg-gray-100 w-xs md:w-sm rounded-md px-3 py-1.5 border border-gray-300" required autocomplete="email">
            @error('email')
              <p class="text-red-600">{{$message}}</p>
            @enderror
          </div>
          <div class="mb-3">
            <label for="password" class="block mb-3 font-medium">Password</label>
            <input type="password" name="password" id="password"  class="block bg-gray-100 w-xs md:w-sm rounded-md px-3 py-1.5 border border-gray-300" required autocomplete="none">
            @error('password')
              <p class="text-red-600">{{$message}}</p>
            @enderror
          </div>
        </div>
        <div class="mb-3">
          <button type="submit" class="block bg-green-600 px-4 py-2 text-gray-100 font-semibold rounded-md w-sm hover:bg-green-700">Login</button>
        </div>
      </form>
    </div>
</body>
</html>