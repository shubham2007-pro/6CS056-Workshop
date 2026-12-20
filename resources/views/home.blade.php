<x-layouts.app title="Home">
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6 sm:p-10 max-w-3xl mx-auto mt-4">
        <h1 class="text-3xl font-bold text-gray-900">Training Institute</h1>
        <p class="mt-3 text-base text-gray-600">Welcome to the Training Institute Management System.</p>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            @guest
                <a href="{{ route('login') }}"
                   class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-xs hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-xs hover:bg-gray-50 transition">
                    Register
                </a>
            @endguest
            @auth
                <a href="{{ route('courses.index') }}"
                   class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-xs hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                    Go to Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-xs hover:bg-gray-50 transition">
                    View Students
                </a>
            @endauth
        </div>
    </div>
</x-layouts.app>
