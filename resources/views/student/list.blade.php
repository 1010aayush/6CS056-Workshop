@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold">Students</h1>
            <p class="text-sm text-gray-500">Manage the students enrolled at the institute.</p>
        </div>

        <a href="{{ route('students.create') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
            Add Student
        </a>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 md:max-w-sm"
            >
            <p id="student-error" class="mt-2 text-sm text-red-600"></p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex items-center justify-between gap-2 border-t border-gray-200 p-4">
            <button type="button" id="student-previous" disabled class="cursor-pointer rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-800 hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50">
                Previous
            </button>
            <span id="student-page" class="text-sm text-gray-600">Page 1</span>
            <button type="button" id="student-next" class="cursor-pointer rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-800 hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50">
                Next
            </button>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    const studentSearch = document.querySelector('#student-search');
    const studentBody = document.querySelector('#student-table-body');
    const studentError = document.querySelector('#student-error');

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    async function loadStudents(page = 1) {
        const search = studentSearch.value.trim();
        const params = new URLSearchParams({ search: search, page: page });

        if (studentController) {
            studentController.abort();
        }
        studentController = new AbortController();

        try {
            studentError.textContent = '';

            const response = await fetch('/students/data?' + params.toString(), {
                signal: studentController.signal,
                headers: { 'Accept': 'application/json' },
            });

            if (!response.ok) {
                throw new Error('Server error: ' + response.status);
            }

            const data = await response.json();

            studentBody.innerHTML = renderStudents(data);

            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;

            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            studentError.textContent = 'Could not load students. Please try again.';
            console.error(error);
        }
    }

    function renderStudents(data) {
        if (data.students.length === 0) {
            return `
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td>
                </tr>
            `;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        let studentTableRows = '';

        data.students.forEach(student => {
            studentTableRows += `
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3">${student.id}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium">${escapeHtml(student.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.email)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.phone)}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <a href="/students/${student.id}" class="mr-3 text-blue-600 hover:underline">View</a>
                        <a href="/students/${student.id}/edit" class="mr-3 text-gray-700 hover:underline">Edit</a>
                        <form action="/students/${student.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="cursor-pointer text-red-600 hover:underline">Delete</button>
                        </form>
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

    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);
    });

    document.querySelector('#student-next').addEventListener('click', function () {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    document.querySelector('#student-previous').addEventListener('click', function () {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    studentSearch.addEventListener('input', function () {
        clearTimeout(studentSearchTimeout);

        studentSearchTimeout = setTimeout(() => {
            loadStudents(1);
        }, 400);
    });
</script>
@endpush