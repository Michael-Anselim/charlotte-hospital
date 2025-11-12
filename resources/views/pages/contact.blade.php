<x-layout>
    <x-slot:title>Contact</x-slot:title>
    <div class="max-w-6xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold text-center mb-3">Contact Us</h1>
        <p class="text-lg text-center px-8 mb-6">Thank you for visiting our website, for any enquiry, questions or if you
            require any assistance please email us using the form below and we will respond in time. You can also call
            us through the +255 657 255 3888</p>

        <div class="flex flex-col md:flex-row justify-center items-stretch gap-6 shadow-lg rounded-lg overflow-hidden">
            <!-- Contact Form Section -->
            <div class="bg-white p-6 md:p-8 flex-1">
                <form action="{{ route('contact.send') }}" method="POST" class="space-y-4">
                    @csrf
                    <h2 class="text-xl font-semibold mb-4">Send Us a Message</h2>
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" id="name" name="name" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input type="email" id="email" name="email" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                        <input type="text" id="subject" name="subject" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                        <textarea id="message" name="message" rows="6" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="bg-blue-700 hover:bg-blue-800 text-white font-semibold px-6 py-2 rounded-md transition duration-200">
                            Submit
                        </button>
                    </div>
                </form>
            </div>

            <!-- Map Section -->
            <div class="flex-1 min-h-[300px] md:min-h-full">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3983.688669266596!2d37.01828987590864!3d-3.1763954406151917!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x18374761e40e7c51%3A0x80a1baf847adf44c!2sCharlotte%20Hospital!5e0!3m2!1sen!2stz!4v1755171529517!5m2!1sen!2stz"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    aria-label="Location map of St. Hildergard Health Center">
                </iframe>
            </div>
        </div>
    </div>
</x-layout>
