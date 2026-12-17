
<x-layouts.app title="Students">

    <div class="w-full">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Students
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Browse and manage registered students.
                </p>
            </div>

            <a href="{{ route('students.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer transition-colors">
                Create Student
            </a>

        </div>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 sm:p-6">

            <div class="mb-6">

                <label for="student-search"
                       class="block text-sm font-medium text-gray-700 mb-1">
                    Search Students
                </label>

                <input
                    type="search"
                    id="student-search"
                    placeholder="Search students..."
                    class="block w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                >

            </div>

            <div class="overflow-x-auto">

                <table class="w-full min-w-[600px] text-sm text-left">

                    <thead class="bg-gray-100 text-gray-700">

                        <tr>
                            <th class="px-4 py-3 font-semibold">ID</th>
                            <th class="px-4 py-3 font-semibold">Name</th>
                            <th class="px-4 py-3 font-semibold">Email</th>
                            <th class="px-4 py-3 font-semibold">Phone</th>
                            <th class="px-4 py-3 font-semibold">Actions</th>
                        </tr>

                    </thead>

                    <tbody id="student-table-body">

                        {{-- Students will be loaded using Fetch API --}}

                    </tbody>

                </table>

            </div>

            <div id="student-pagination"
                 class="flex flex-wrap items-center justify-center sm:justify-end gap-3 mt-6">

                <button
                    type="button"
                    id="student-previous"
                    disabled
                    class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    Previous
                </button>

                <span id="student-page"
                      class="text-sm font-medium text-gray-700">
                    Page 1
                </span>

                <button
                    type="button"
                    id="student-next"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    Next
                </button>

            </div>

        </div>

    </div>


    <script>

        // Pagination variables
        let currentStudentPage = 1;

        let lastStudentPage = 1;

        let studentController = null;


        // Load students using Fetch API
        async function loadStudents(page = 1) {

            // Abort previous request
            if (studentController) {

                studentController.abort();

            }

            // Create new controller
            studentController = new AbortController();

            // Get search value
            const search = document.querySelector(
                '#student-search'
            ).value;

            // Build URL parameters
            const params = new URLSearchParams({

                search: search,

                page: page

            });

            const url = `{{ route('students.data') }}?${params}`;

            try {

                const response = await fetch(url, {

                    signal: studentController.signal

                });

                if (!response.ok) {

                    throw new Error('Failed to load students');

                }

                const data = await response.json();

                // Render students
                document.querySelector(
                    '#student-table-body'
                ).innerHTML = renderStudents(data);

                // Update pagination
                currentStudentPage = data.current_page;

                lastStudentPage = data.last_page;

                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                if (error.name === 'AbortError') {

                    return;

                }

                console.error(error);

                document.querySelector(
                    '#student-table-body'
                ).innerHTML = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-red-600">
                            Something went wrong.
                        </td>
                    </tr>
                `;

            }

        }


        // Render student table
        function renderStudents(data) {

            let studentTableRows = '';

            if (data.students.length === 0) {

                return `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            No students found.
                        </td>
                    </tr>
                `;

            }

            data.students.forEach(student => {

                studentTableRows += `

                    <tr class="border-b border-gray-200 hover:bg-gray-50">

                        <td class="px-4 py-3">${student.id}</td>

                        <td class="px-4 py-3 font-medium text-gray-900">${student.name}</td>

                        <td class="px-4 py-3">${student.email}</td>

                        <td class="px-4 py-3">${student.phone ?? ''}</td>

                        <td class="px-4 py-3 whitespace-nowrap">

                            <a href="/students/${student.id}"
                               class="text-blue-600 hover:text-blue-800 font-medium">
                                View
                            </a>

                            <a href="/students/${student.id}/edit"
                               class="text-indigo-600 hover:text-indigo-800 font-medium ml-2">
                                Edit
                            </a>

                        </td>

                    </tr>

                `;

            });

            return studentTableRows;

        }


        // Update pagination buttons
        function updateStudentPagination(
            currentStudentPage,
            lastStudentPage
        ) {

            const previousButton = document.querySelector(
                '#student-previous'
            );

            const nextButton = document.querySelector(
                '#student-next'
            );

            const pageLabel = document.querySelector(
                '#student-page'
            );

            previousButton.disabled = currentStudentPage === 1;

            nextButton.disabled = currentStudentPage === lastStudentPage;

            pageLabel.textContent = `Page ${currentStudentPage}`;

        }


        // Initial page load
        document.addEventListener('DOMContentLoaded', function() {

            loadStudents(1);

        });


        // Next button
        document.querySelector('#student-next')
            .addEventListener('click', function() {

                if (currentStudentPage < lastStudentPage) {

                    loadStudents(currentStudentPage + 1);

                }

            });


        // Previous button
        document.querySelector('#student-previous')
            .addEventListener('click', function() {

                if (currentStudentPage > 1) {

                    loadStudents(currentStudentPage - 1);

                }

            });


        // Debounced search
        let studentSearchTimeout;

        document.querySelector('#student-search')
            .addEventListener('input', function() {

                clearTimeout(studentSearchTimeout);

                studentSearchTimeout = setTimeout(() => {

                    loadStudents(1);

                }, 300);

            });

    </script>

</x-layouts.app>
