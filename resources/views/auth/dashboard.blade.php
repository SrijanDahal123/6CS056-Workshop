<x-layouts.app title="Dashboard">
    <h1>Welcome, {{ auth()->user()->name }}</h1>
    <p>Email: {{ auth()->user()->email }}</p>
    <p>Role: <strong>{{ auth()->user()->role }}</strong></p>
    <a href="{{ route('courses.index') }}" class="btn">My Courses</a>
    <a href="{{ route('students.index') }}" class="btn">Students</a>
</x-layouts.app>