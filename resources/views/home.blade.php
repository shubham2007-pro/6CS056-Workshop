<x-layouts.app title="Home">
    <h1>Training Institute</h1>
    <p>Welcome to the Training Institute Management System.</p>
    @guest
        <a href="{{ route('login') }}" class="btn">Login</a>
        <a href="{{ route('register') }}">Register</a>
    @endguest
    @auth
        <a href="{{ route('courses.index') }}" class="btn">Go to Courses</a>
    @endauth
</x-layouts.app>
