@extends('frontend.master')
@section('content')

    <!-- HERO SECTION -->
    <section class="relative w-full md:h-[90vh] h-[70vh]">
        <!-- background image -->
        <img
            src="{{ asset('images/heroimg.webp.jpg') }}"
            alt="Students and campus - ACHS"
            class="w-full h-full object-cover"
        >

        <!-- dark overlay to make text readable -->
        <div class="absolute inset-0 bg-gradient-to-r from-black/65 via-black/40 to-transparent pointer-events-none"></div>

        <!-- content card (responsive) -->
        <div class="absolute left-6 md:left-12 lg:left-20 bottom-6 md:bottom-12 lg:bottom-20
                    text-white p-6 md:p-10 rounded-xl shadow-xl
                    w-[90%] max-w-lg md:max-w-2xl
                    backdrop-blur-sm">
            <h1 class="text-2xl md:text-5xl font-bold leading-tight">
                Your future starts at ACHS.
            </h1>
            <p class="mt-3 md:mt-4 text-sm md:text-lg">
                Your ACHS bachelor’s experience turns learning into leadership and opportunity.
            </p>
            <div class="mt-5">
                <a href="#" class="inline-block bg-[#A22424] text-white px-4 py-2 md:px-6 md:py-3 rounded-lg font-semibold hover:opacity-95 transition">
                    See All Programs →
                </a>
            </div>
        </div>
    </section>

    <!-- ABOUT US SECTION -->
    <section class="px-4 md:px-12 lg:px-24 py-16">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center gap-10">
            <!-- image column -->
            <div class="w-full md:w-1/2 flex justify-center">
                <!-- Use object-cover + aspect ratio to keep image neat -->
                <img
                    src="{{ asset('images/aboutus.webp.jpg') }}"
                    alt="ACHS students group photo"
                    class="w-full max-w-md md:max-w-none h-[320px] md:h-[420px] lg:h-[480px] object-cover rounded-2xl shadow-lg"
                >
            </div>

            <!-- text column -->
            <div class="w-full md:w-1/2">
                <h2 class="text-3xl md:text-5xl font-extrabold leading-tight">
                    An Introduction to ACHS
                </h2>
                <p class="mt-4 text-sm md:text-base text-gray-700">
                    Create your path with ACHS. We offer practical, industry-aligned programs that turn learning into leadership and opportunity. Join our community and build your future with experienced faculty, modern facilities, and an engaging campus life.
                </p>

                <!-- optional CTA -->
                <div class="mt-6">
                    <a href="#" class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                        Learn More
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT FORM -->
<section class="max-w-3xl mx-auto bg-white p-6 rounded shadow mt-8 mb-20">
    <h1 class="text-2xl font-bold mb-6">Contact Us</h1>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 border border-green-300 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('home.message') }}" enctype="multipart/form-data">
        @csrf

        <div class="flex flex-col md:flex-row gap-4 mb-4">
            <div class="flex-1">
                <label class="font-medium">Your Full Name</label>
                <input
                    type="text"
                    name="name"
                    class="w-full bg-gray-100 p-3 rounded mt-1"
                    required
                />
            </div>
            <div class="flex-1">
                <label class="font-medium">Your Email</label>
                <input
                    type="email"
                    name="email"
                    class="w-full bg-gray-100 p-3 rounded mt-1"
                    required
                />
            </div>
        </div>

        <div class="mb-4">
            <label class="font-medium">Subject</label>
            <input
                type="text"
                name="subject"
                class="w-full bg-gray-100 p-3 rounded mt-1"
                required
            />
        </div>

        <div class="mb-4">
            <label class="font-medium">Your Query</label>
            <textarea
                name="message"
                rows="5"
                class="w-full bg-gray-100 p-3 rounded mt-1"
                placeholder="Type your Query..."
                required
            ></textarea>
        </div>

        <div class="mb-4">
            <label class="font-medium">Upload File</label>
            <input
                type="file"
                name="attachment"
                class="w-full bg-gray-100 p-3 rounded mt-1"
            >
        </div>

        <button type="submit" class="bg-blue-600 text-white py-2 px-6 rounded hover:bg-blue-700 transition">
            Send
        </button>
    </form>
</section>
@endsection