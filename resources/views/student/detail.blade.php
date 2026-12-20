<x-layouts.app title="Student Details">
    <div class="w-full max-w-3xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>
            <p class="mt-1 text-sm text-gray-600">Review student profile and contact information.</p>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6 sm:p-8">
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <dt class="text-sm font-medium text-gray-500">ID</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->id }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="mt-1 text-base text-gray-900 break-words">{{ $student->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Phone</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $student->phone }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Date of Birth</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Age</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Address</dt>
                    <dd class="mt-1 text-base text-gray-900 leading-relaxed">{{ $student->address ?: 'Not provided' }}</dd>
                </div>
            </dl>

            <div class="mt-8 pt-6 border-t border-gray-200 flex flex-wrap items-center gap-3">
                <a href="{{ route('students.edit', $student) }}"
                   class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-xs hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                    Edit Student
                </a>
                <a href="{{ route('students.index') }}"
                   class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-xs hover:bg-gray-50 transition">
                    Back to Students
                </a>
            </div>
        </div>
    </div>
</x-layouts.app>
