
<x-layouts.app title="Courses">

    <div class="w-full">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Courses
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Browse and manage available courses.
                </p>
            </div>

            <a href="{{ route('courses.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer transition-colors">
                Create Course
            </a>

        </div>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 sm:p-6">

            {{-- Course Search --}}
            <div class="mb-6">

                <label for="course-search"
                       class="block text-sm font-medium text-gray-700 mb-1">
                    Search Courses
                </label>

                <input
                    type="search"
                    id="course-search"
                    placeholder="Search by course name..."
                    class="block w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                >

            </div>

            {{-- Course Table --}}
            <div class="overflow-x-auto">

                <table class="w-full min-w-[700px] text-sm text-left">

                    <thead class="bg-gray-100 text-gray-700">

                        <tr>
                            <th class="px-4 py-3 font-semibold">ID</th>
                            <th class="px-4 py-3 font-semibold">Name</th>
                            <th class="px-4 py-3 font-semibold">Duration</th>
                            <th class="px-4 py-3 font-semibold">Fee</th>
                            <th class="px-4 py-3 font-semibold">Difficulty</th>
                            <th class="px-4 py-3 font-semibold">Active</th>
                            <th class="px-4 py-3 font-semibold">Actions</th>
                        </tr>

                    </thead>

                    <tbody id="course-results">

                        @forelse($courses as $course)

                            <tr class="border-b border-gray-200 hover:bg-gray-50">

                                <td class="px-4 py-3">{{ $course->id }}</td>

                                <td class="px-4 py-3 font-medium text-gray-900">
                                    {{ $course->name }}
                                </td>

                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $course->duration }} weeks
                                </td>

                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ number_format($course->fee, 2) }}
                                </td>

                                <td class="px-4 py-3">{{ $course->difficulty }}</td>

                                <td class="px-4 py-3">
                                    {{ $course->is_active ? 'Yes' : 'No' }}
                                </td>

                                <td class="px-4 py-3 whitespace-nowrap">

                                    <a href="{{ route('courses.show', $course) }}"
                                       class="text-blue-600 hover:text-blue-800 font-medium">
                                        View
                                    </a>

                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="text-indigo-600 hover:text-indigo-800 font-medium ml-2">
                                        Edit
                                    </a>

                                    <x-delete-form :action="route('courses.destroy', $course)" />

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                    No courses found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    <script>

        const searchInput = document.querySelector('#course-search');

        const courseResults = document.querySelector('#course-results');

        let courseController = null;


        // Search courses using Fetch API
        async function searchCourses(search) {

            // Abort previous request
            if (courseController) {
                courseController.abort();
            }

            // Create new AbortController
            courseController = new AbortController();

            // Build URL parameters
            const params = new URLSearchParams({
                search: search
            });

            const url = `{{ route('courses.search') }}?${params}`;

            try {

                // Send Fetch request
                const response = await fetch(url, {
                    signal: courseController.signal
                });

                // Check response
                if (!response.ok) {
                    throw new Error('Failed to search courses');
                }

                // Convert response to JSON
                const courses = await response.json();

                // Clear existing results
                courseResults.innerHTML = '';

                // Display message if no courses found
                if (courses.length === 0) {

                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    `;

                    return;
                }

                // Display matching courses
                courses.forEach(course => {

                    courseResults.innerHTML += buildTableRow(course);

                });

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-red-600">
                            Something went wrong.
                        </td>
                    </tr>
                `;

            }

        }


        // Build HTML table row
        function buildTableRow(course) {

            const csrfToken = '{{ csrf_token() }}';

            return `

                <tr class="border-b border-gray-200 hover:bg-gray-50">

                    <td class="px-4 py-3">${course.id}</td>

                    <td class="px-4 py-3 font-medium text-gray-900">${course.name}</td>

                    <td class="px-4 py-3 whitespace-nowrap">${course.duration} weeks</td>

                    <td class="px-4 py-3 whitespace-nowrap">${Number(course.fee).toFixed(2)}</td>

                    <td class="px-4 py-3">${course.difficulty}</td>

                    <td class="px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>

                    <td class="px-4 py-3 whitespace-nowrap">

                        <a href="/courses/${course.id}" class="text-blue-600 hover:text-blue-800 font-medium">
                            View
                        </a>

                        <a href="/courses/${course.id}/edit" class="text-indigo-600 hover:text-indigo-800 font-medium ml-2">
                            Edit
                        </a>

                        <form
                            action="/courses/${course.id}"
                            method="POST"
                            class="inline"
                            onsubmit="return confirm('Are you sure you want to delete this record?')"
                        >

                            <input
                                type="hidden"
                                name="_token"
                                value="${csrfToken}"
                            >

                            <input
                                type="hidden"
                                name="_method"
                                value="DELETE"
                            >

                            <button type="submit"
                                    class="text-red-600 hover:text-red-800 font-medium ml-2 cursor-pointer">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            `;

        }


        // Debouncing
        let searchTimeout;

        searchInput.addEventListener('input', function() {

            // Clear previous timeout
            clearTimeout(searchTimeout);

            // Wait 300 milliseconds before searching
            searchTimeout = setTimeout(() => {

                searchCourses(this.value);

            }, 300);

        });

    </script>

</x-layouts.app>
