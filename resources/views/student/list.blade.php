<x-layouts.app title="Students">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-600">Browse, search, and manage student records and contact details.</p>
        </div>
        <a href="{{ route('students.create') }}"
           class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-xs hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition whitespace-nowrap">
            Create Student
        </a>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-4 sm:p-6 border-b border-gray-200">
            <label for="student-search" class="block text-sm font-medium text-gray-700 mb-1.5">Search Students</label>
            <input type="search" id="student-search" placeholder="Search students..."
                   class="block w-full sm:max-w-sm rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Email</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Phone</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200 bg-white">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="px-4 py-3 sm:px-6 border-t border-gray-200 bg-gray-50 flex items-center justify-between gap-4">
            <button type="button" id="student-previous"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 shadow-xs hover:bg-gray-50 transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                    disabled>
                Previous
            </button>
            <span id="student-page" class="text-sm font-medium text-gray-700">Page 1</span>
            <button type="button" id="student-next"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 shadow-xs hover:bg-gray-50 transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                Next
            </button>
        </div>
    </div>

    <script>
        // 3.7: pagination state
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        const studentSearch = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        // 3.8: load students using Fetch (with 3.13 abort handling)
        async function loadStudents(page = 1) {
            const search = studentSearch.value.trim();

            const params = new URLSearchParams({ page });
            if (search !== '') {
                params.set('search', search);
            }

            // 3.13: abort the previous request, then create a new controller
            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            try {
                const response = await fetch(`/students/data?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Server responded with ${response.status}`);
                }

                const data = await response.json();

                studentTableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                studentTableBody.innerHTML =
                    '<tr><td colspan="5" class="px-4 py-8 text-center text-red-600">Something went wrong while loading students. Please try again.</td></tr>';
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">No students found.</td>
                    </tr>
                `;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            let studentTableRows = '';

            data.students.forEach(student => {
                studentTableRows += `
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-gray-600 whitespace-nowrap">${student.id}</td>
                        <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <a href="/students/${student.id}"
                                   class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 transition">
                                    View
                                </a>
                                <a href="/students/${student.id}/edit"
                                   class="inline-flex items-center rounded-md bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-100 transition">
                                    Edit
                                </a>
                                <form action="/students/${student.id}" method="POST" class="inline"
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
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentStudentPage === 1;
            nextButton.disabled = currentStudentPage === lastStudentPage;
            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        // 3.9: load the first page on initial load
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        // 3.10: Next button
        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        // 3.11: Previous button
        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // 3.12: debounced search, always starting from page 1
        studentSearch.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>
</x-layouts.app>
