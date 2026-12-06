
document.addEventListener('DOMContentLoaded', function () {

    const tasksList = document.getElementById('tasksList');

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    if (!csrfToken) {
        console.error('CSRF token not found.');
        return;
    }

    if (!tasksList || typeof Sortable === 'undefined') {
        console.error('SortableJS not loaded!');
        return;
    }

    new Sortable(tasksList, {

        animation: 200,
        handle: '.drag-handle',
        ghostClass: 'table-active',

        onEnd: function () {

            const rows = tasksList.querySelectorAll('tr[data-id]');
            const taskIds = [];

            rows.forEach((row, index) => {

                taskIds.push(row.dataset.id);

                row.querySelector('.priority').textContent = index + 1;

                row.querySelector('td').lastChild.textContent =
                    ' ' + (index + 1);
            });

            fetch("/tasks/reorder", {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },

                body: JSON.stringify({
                    tasks: taskIds
                })
            })

            .then(async response => {

                const data = await response.json();

                console.log('HTTP Status:', response.status);
                console.log('Server Response:', data);

                if (!response.ok) {
                    throw new Error(
                        data.message || 'Priority update failed'
                    );
                }

                alert(data.message);
            })

            .catch(error => {

                console.error('Reorder Error:', error);

                alert(error.message);

                window.location.reload();
            });

        }

    });

});
