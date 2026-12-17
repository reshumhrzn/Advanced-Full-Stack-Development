
<x-layouts.app title="Edit Course">

    <div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-xl shadow-sm p-5 sm:p-8">

        <h1 class="text-2xl font-bold text-gray-900 mb-6">
            Edit Course
        </h1>

        <form action="{{ route('courses.update', $course) }}" method="POST">

            @csrf
            @method('PUT')

            @include('course._form')

            <div class="flex flex-col sm:flex-row gap-3 mt-6">

                <button type="submit"
                        class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer transition-colors">
                    Update Course
                </button>

                <a href="{{ route('courses.show', $course) }}"
                   class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 transition-colors">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</x-layouts.app>
