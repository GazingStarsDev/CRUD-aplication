<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>


<body>

    <?php include "CREATE_CONNECTION.php" ?>

    <div class="container min-vh-100 justify-content-center align-content-center mt-3">
        <form id="userForm" action="ADD_USER.php" method="POST"
            class="d-flex flex-column gap-2 border bg-light shadow-sm rounded-4 p-4">
            <h3 class="mb-4 text-center">Добавить сотрудника</h3>

            <input type="hidden" id="editId" name="id">

            <label for="name" class="form-label">Name</label>
            <input type="text" id="name" name="name" class="form-control" required>

            <label for="age" class="form-label">Age</label>
            <input type="number" id="age" name="age" class="form-control" required>

            <label for="salary" class="form-label">Salary</label>
            <input type="number" id="salary" name="salary" class="form-control" required>

            <div class="d-flex flex-column gap-2">
                <button type="submit" id="addBtn" class="btn btn-primary w-100">Добавить сотрудника</button>

                <div class="d-flex gap-2">
                    <button type="button" id="saveBtn" class="btn btn-success w-50 d-none">Сохранить</button>
                    <button type="button" id="cancelBtn" class="btn btn-outline-secondary w-50 d-none">Отмена</button>
                </div>
            </div>
        </form>


        <h3 class="text-center mb-3 mt-3">All users:</h3>
        <?php include "ALL_USERS.php" ?>

        <div class="d-flex justify-content-end">
            <input type="button" id="deleteBtn" class="btn btn-danger mb-2" value="🗑️">
            <input type="hidden" id="selectedId" name="id">
        </div>
        <div class="d-flex justify-content-center">
            <table class="table table-striped table-hover align-middle text-center shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Salary</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allRows as $row): ?>
                        <tr data-id="<?= $row['id'] ?>" data-name="<?= htmlspecialchars($row['name'], ENT_QUOTES) ?>"
                            data-age="<?= htmlspecialchars($row['age'], ENT_QUOTES) ?>"
                            data-salary="<?= htmlspecialchars($row['salary'], ENT_QUOTES) ?>" style="cursor:pointer;">
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['age']) ?></td>
                            <td><?= htmlspecialchars($row['salary']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const rows = document.querySelectorAll("table tbody tr");
            const deleteBtn = document.getElementById('deleteBtn');
            const hiddenId = document.getElementById('selectedId');

            rows.forEach(row => {
                row.addEventListener('click', () => {
                    rows.forEach(row => { row.classList.remove('table-active') });
                    row.classList.add('table-active');
                    deleteBtn.classList.remove('d-none');
                    hiddenId.value = row.dataset.id;
                })
            });

            deleteBtn.addEventListener('click', async () => {
                if (!hiddenId.value) return;
                if (!confirm("Удалить выбранного сотрудника?")) return;

                const result = await fetch('DELETE_USER.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `id=${hiddenId.value}`
                });

                if (result.ok) {
                    location.reload();
                } else {
                    alert("Ошибка при удалении.");
                }
            });

        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const rows = document.querySelectorAll('table tbody tr');
            const form = document.getElementById('userForm');
            const addBtn = document.getElementById('addBtn');
            const saveBtn = document.getElementById('saveBtn');
            const cancelBtn = document.getElementById('cancelBtn');

            const editId = document.getElementById('editId');
            const nameEl = document.getElementById('name');
            const ageEl = document.getElementById('age');
            const salEl = document.getElementById('salary');

            function enterEditMode(row) {
                rows.forEach(r => r.classList.remove('table-active'));
                row.classList.add('table-active');

                editId.value = row.dataset.id;
                nameEl.value = row.dataset.name ?? '';
                ageEl.value = row.dataset.age ?? '';
                salEl.value = row.dataset.salary ?? '';

                addBtn.classList.add('d-none');
                saveBtn.classList.remove('d-none');
                cancelBtn.classList.remove('d-none');

                form.querySelector('h3').textContent = 'Редактировать сотрудника';

                form.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

            function exitEditMode() {
                rows.forEach(r => r.classList.remove('table-active'));
                form.reset();
                editId.value = '';

                addBtn.classList.remove('d-none');
                saveBtn.classList.add('d-none');
                cancelBtn.classList.add('d-none');

                form.querySelector('h3').textContent = 'Добавить сотрудника';
                form.setAttribute('action', 'ADD_USER.php');
            }

            rows.forEach(row => {
                row.addEventListener('click', () => enterEditMode(row));
            });

            saveBtn.addEventListener('click', () => {
                form.setAttribute('action', 'UPDATE_USER.php');
                form.requestSubmit();
            });

            cancelBtn.addEventListener('click', exitEditMode);
        });
    </script>
</body>

</html>