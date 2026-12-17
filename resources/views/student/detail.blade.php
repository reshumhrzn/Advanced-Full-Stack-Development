
<x-layouts.app title="Student Details">

    <div class="max-w-4xl mx-auto">

        <h1 class="text-2xl font-bold text-gray-900 mb-6">
            Student Details
        </h1>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 sm:p-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <p class="text-sm text-gray-500 mb-1">ID</p>
                    <p class="font-semibold text-gray-900">{{ $student->id }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Name</p>
                    <p class="font-semibold text-gray-900">{{ $student->name }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Email</p>
                    <p class="font-semibold text-gray-900">{{ $student->email }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Phone</p>
                    <p class="font-semibold text-gray-900">{{ $student->phone }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Address</p>
                    <p class="font-semibold text-gray-900">{{ $student->address }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Date of Birth</p>
                    <p class="font-semibold text-gray-900">
                        {{ $student->date_of_birth?->format('d M Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Age</p>
                    <p class="font-semibold text-gray-900">
                        {{ $student->age ?? 'Not available' }}
                    </p>
                </div>

            </div>

            <div class="flex flex-col sm:flex-row gap-3 mt-8">

                <a href="{{ route('students.edit', $student) }}"
                   class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                    Edit Student
                </a>

                <a href="{{ route('students.index') }}"
                   class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 transition-colors">
                    Back to Students
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>
