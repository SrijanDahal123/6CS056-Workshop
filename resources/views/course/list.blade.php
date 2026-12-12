<x-layouts.app title="Courses">
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    <div class="form-group" style="margin-top: 1rem;">
        <label for="course-search">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name...">
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Duration</th><th>Fee</th>
                <th>Difficulty</th><th>Active</th><th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No courses found.</td></tr>
            @endforelse
        </tbody>
    </table>

    <template id="delete-form-template">
        <x-delete-form action="__ACTION__" />
    </template>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const deleteFormTemplate = document.querySelector('#delete-form-template');
        let searchTimeout;
        let courseController = null;

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function showMessage(message) {
            courseResults.innerHTML = `<tr><td colspan="7">${message}</td></tr>`;
        }

        function buildTableRow(course) {
            const deleteForm = deleteFormTemplate.innerHTML
                .replace('__ACTION__', `/courses/${course.id}`);

            return `
                <tr>
                    <td>${course.id}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${escapeHtml(course.duration)} weeks</td>
                    <td>${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>
                        <a href="/courses/${course.id}">View</a>
                        <a href="/courses/${course.id}/edit">Edit</a>
                        ${deleteForm}
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            // Cancel the previous request
            courseController?.abort();
            courseController = new AbortController();

            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`/courses/search?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseController.signal
                });

                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    showMessage('No courses found.');
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') return;
                console.error(error);
                showMessage('Could not load courses. Please try again.');
            }
        }

        // Debounce: wait until typing pauses
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });
    </script>
</x-layouts.app>
