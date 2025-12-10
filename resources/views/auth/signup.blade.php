<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Signup</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#F5F6FA] flex items-center justify-center">

  <!-- Outer White Card -->
  <div class="bg-white w-[90%] max-w-4xl rounded-xl shadow p-10">

    <!-- Logo + Title -->
    <div class="flex flex-col items-center mb-6">
      <div class="flex items-center space-x-4">
        <img src="images/New Project.png" alt="Logo" class="w-[88px] h-[89px]" />
        <h1 class="font-semibold text-[65px] text-[#C52633]">ACHS</h1>
      </div>

      <p class="text-2xl font-semibold text-[#0F3076]">
        Student Management System
      </p>
    </div>

    <!-- Login Box -->
    <div class="bg-[#0F3076] rounded-xl p-5 w-[75%] flex flex-col items-center justify-center mx-auto">

      <h2 class="text-white text-3xl font-semibold mb-4">
        Sign Up
      </h2>
      
<!-- Display error message if any -->
    @if(session('error'))
      <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        {{ session('error') }}
      </div>
    @endif

    @if($errors->any())
      <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul class="list-disc pl-5">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif
      <form method="POST" action="{{ route('signup') }}" class="bg-white mt-2 p-8 rounded-lg w-[380px]">
        @csrf

        <label class="font-medium">Username</label>
        <input 
          type="text" 
          name="username"
          class="w-full bg-gray-100 p-3 rounded mt-1 mb-4"
          required
        />

        <label class="font-medium">Email</label>
        <input 
          type="text" 
          name="email"
          class="w-full bg-gray-100 p-3 rounded mt-1 mb-4"
          required
        />

        <label class="font-medium">Password</label>
        <input 
          type="password" 
          name="password"
          class="w-full bg-gray-100 p-3 rounded mt-1 mb-6"
          required
        />

        <button 
          type="submit"
          class="w-full p-3 bg-[#A22424] text-white rounded font-semibold hover:bg-[#7A1A1A] transition cursor-pointer"
        >
          Sign Up
        </button>

        <p class="text-center text-sm mt-3">
          Already have an account?
          <a href="/login" class="text-blue-600">Log in</a>
        </p>
      </form>

    </div>
  </div>

</body>
</html>
