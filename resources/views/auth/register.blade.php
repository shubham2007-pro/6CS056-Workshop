<x-layouts.app title="Register">
    <div class="w-full max-w-md mx-auto bg-white rounded-lg border border-gray-200 shadow-sm p-6 sm:p-8 mt-4 sm:mt-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6 text-center">Register</h1>

        <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
            @csrf
            <x-form-input name="name" label="Name" />
            <x-form-input name="email" label="Email" type="email" />
            <x-form-input name="password" label="Password" type="password" />
            <x-form-input name="password_confirmation" label="Confirm Password" type="password" />
            <div class="pt-2">
                <button type="submit"
                        class="w-full inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-xs hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition cursor-pointer">
                    Register
                </button>
            </div>
        </form>

        <p class="mt-5 text-center text-sm text-gray-600">
            Already have an account?
            <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-500 hover:underline">
                Login
            </a>
        </p>
    </div>
</x-layouts.app>
