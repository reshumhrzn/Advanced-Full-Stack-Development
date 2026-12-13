<x-layouts.app title="Students">
    <h1>Students</h1>
    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

<div class="form-group">

    <label for="student-search">Search Students</label>

    <input
        type="search"
        id="student-search"
        placeholder="Search students..."
    >

</div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">

    {{-- Students will be loaded using Fetch API --}}

</tbody>
    </table>
    <div id="student-pagination">

    <button
        type="button"
        id="student-previous"
        disabled
    >
        Previous
    </button>

    <span id="student-page">
        Page 1
    </span>

    <button
        type="button"
        id="student-next"
    >
        Next
    </button>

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
                    <td colspan="5">Something went wrong.</td>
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
                    <td colspan="5">No students found.</td>
                </tr>
            `;

        }

        data.students.forEach(student => {

            studentTableRows += `

                <tr>

                    <td>${student.id}</td>

                    <td>${student.name}</td>

                    <td>${student.email}</td>

                    <td>${student.phone ?? ''}</td>

                    <td>

                        <a href="/students/${student.id}">
                            View
                        </a>

                        <a href="/students/${student.id}/edit">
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