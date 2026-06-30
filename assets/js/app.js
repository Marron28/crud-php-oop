document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('studentModal');
    const form = document.getElementById('studentForm');
    const modalTitle = document.getElementById('studentModalLabel');
    const formAction = document.getElementById('formAction');
    const studentId = document.getElementById('studentId');
    const submitBtn = document.getElementById('submitBtn');
    const addStudentBtn = document.getElementById('addStudentBtn');

    const fields = {
        student_name: document.getElementById('student_name'),
        course: document.getElementById('course'),
        year: document.getElementById('year'),
        gender: document.getElementById('gender'),
    };

    function setSelectValue(select, value) {
        const optionExists = Array.from(select.options).some((option) => option.value === value);

        if (value && !optionExists) {
            const option = document.createElement('option');
            option.value = value;
            option.textContent = value;
            select.appendChild(option);
        }

        select.value = value;
    }

    function resetFormForAdd() {
        form.reset();
        formAction.value = 'create';
        studentId.value = '';
        modalTitle.textContent = 'Add New Student';
        submitBtn.textContent = 'Add Student';
    }

    function fillFormForEdit(button) {
        formAction.value = 'update';
        studentId.value = button.dataset.id;
        fields.student_name.value = button.dataset.studentName;
        setSelectValue(fields.course, button.dataset.course);
        setSelectValue(fields.year, button.dataset.year);
        setSelectValue(fields.gender, button.dataset.gender);
        modalTitle.textContent = 'Edit Student';
        submitBtn.textContent = 'Update Student';
    }

    addStudentBtn.addEventListener('click', resetFormForAdd);

    document.querySelectorAll('.btn-edit').forEach((button) => {
        button.addEventListener('click', () => fillFormForEdit(button));
    });

    modal.addEventListener('hidden.bs.modal', resetFormForAdd);

    const searchInput = document.getElementById('searchInput');
    const studentRows = document.querySelectorAll('.student-row');
    const studentCount = document.getElementById('studentCount');
    const tableContainer = document.getElementById('tableContainer');
    const noSearchResults = document.getElementById('noSearchResults');

    function updateStudentCount(count) {
        if (!studentCount) {
            return;
        }

        studentCount.textContent = `${count} student${count !== 1 ? 's' : ''}`;
    }

    function filterStudents() {
        if (!searchInput || studentRows.length === 0) {
            return;
        }

        const query = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        studentRows.forEach((row) => {
            const matches = query === '' || row.dataset.search.includes(query);
            row.classList.toggle('d-none', !matches);

            if (matches) {
                visibleCount += 1;
            }
        });

        updateStudentCount(visibleCount);

        if (tableContainer && noSearchResults) {
            const showNoResults = query !== '' && visibleCount === 0;
            tableContainer.classList.toggle('d-none', showNoResults);
            noSearchResults.classList.toggle('d-none', !showNoResults);
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterStudents);
    }
});
