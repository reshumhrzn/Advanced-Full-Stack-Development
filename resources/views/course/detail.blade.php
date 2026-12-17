
<x-layouts.app title="Course Details">

    <div class="max-w-4xl mx-auto">

        <h1 class="text-2xl font-bold text-gray-900 mb-6">
            Course Details
        </h1>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 sm:p-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <p class="text-sm text-gray-500 mb-1">ID</p>
                    <p class="font-semibold text-gray-900">{{ $course->id }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Name</p>
                    <p class="font-semibold text-gray-900">{{ $course->name }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Description</p>
                    <p class="font-semibold text-gray-900">{{ $course->description ?? 'No description available' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Duration</p>
                    <p class="font-semibold text-gray-900">{{ $course->duration }} weeks</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Fee</p>
                    <p class="font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Difficulty</p>
                    <p class="font-semibold text-gray-900">{{ $course->difficulty }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Active</p>
                    <p class="font-semibold text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</p>
                </div>

            </div>

            <div class="flex flex-col sm:flex-row flex-wrap gap-3 mt-8">

                <a href="{{ route('courses.edit', $course) }}"
                   class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                    Edit Course
                </a>

                <a href="{{ route('courses.index') }}"
                   class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 transition-colors">
                    Back to Courses
                </a>

            </div>

            <div class="mt-4">
                <x-delete-form :action="route('courses.destroy', $course)" />
            </div>

        </div>

    </div>

</x-layouts.app>
