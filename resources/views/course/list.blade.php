<x-layouts.app title="Courses">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Browse and manage training courses, durations, fees, and availability.</p>
        </div>
        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-xs hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition whitespace-nowrap">
            Create Course
        </a>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-4 sm:p-6 border-b border-gray-200">
            <label for="course-search" class="block text-sm font-medium text-gray-700 mb-1.5">Search Courses</label>
            <input type="search" id="course-search" placeholder="Search by course name..."
                   class="block w-full sm:max-w-sm rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Duration</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Fee</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Difficulty</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Active</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200 bg-white">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $course->id }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">{{ $course->name }}</td>
                            <td class="px-4 py-3 text-gray-700 whitespace-nowrap">{{ $course->duration }} weeks</td>
                            <td class="px-4 py-3 text-gray-700 whitespace-nowrap">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3 text-gray-700 whitespace-nowrap">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $course->is_active ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('courses.show', $course) }}"
                                       class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 transition">
                                        View
                                    </a>
                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="inline-flex items-center rounded-md bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-100 transition">
                                        Edit
                                    </a>
                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout;
        let courseController = null;

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        async function searchCourses(search) {
            // 2.7: cancel the previous request before sending a new one
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`/courses/search?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseController.signal,
                });

                // 2.8: handle server errors
                if (!response.ok) {
                    throw new Error(`Server responded with ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = '<tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                // A cancelled request is expected, not an error
                if (error.name === 'AbortError') {
                    return;
                }
                courseResults.innerHTML =
                    '<tr><td colspan="7" class="px-4 py-8 text-center text-red-600">Something went wrong while searching. Please try again.</td></tr>';
            }
        }

        // 2.6: debounce - wait 300 ms after the user stops typing
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchCourses(this.value.trim());
            }, 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const fee = Number(course.fee).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });
            const badgeClass = course.is_active
                ? 'bg-green-100 text-green-800'
                : 'bg-gray-100 text-gray-700';

            return `
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3 text-gray-600 whitespace-nowrap">${course.id}</td>
                    <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${course.duration} weeks</td>
                    <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${fee}</td>
                    <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ${badgeClass}">
                            ${course.is_active ? 'Yes' : 'No'}
                        </span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <a href="/courses/${course.id}"
                               class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 transition">
                                View
                            </a>
                            <a href="/courses/${course.id}/edit"
                               class="inline-flex items-center rounded-md bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-100 transition">
                                Edit
                            </a>
                            <form action="/courses/${course.id}" method="POST" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit"
                                        class="inline-flex items-center rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700 transition cursor-pointer">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>
