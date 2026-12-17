
<x-layouts.app title="Edit Student">

    <div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-xl shadow-sm p-5 sm:p-8">

        <h1 class="text-2xl font-bold text-gray-900 mb-6">
            Edit Student
        </h1>

        <form action="{{ route('students.update', $student) }}" method="POST">

            @csrf
            @method('PUT')

            <x-students.form :student="$student" />

            <div class="flex flex-col sm:flex-row gap-3 mt-6">

                <button type="submit"
                        class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer transition-colors">
                    Update Student
                </button>

                <a href="{{ route('students.show', $student) }}"
                   class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 transition-colors">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</x-layouts.app>
