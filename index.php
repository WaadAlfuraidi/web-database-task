<?php

require 'db.php';

$stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>User Management</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>User Management System</h1>

    <form action="insert.php" method="POST" class="user-form">

        <input
            type="text"
            name="name"
            placeholder="Enter your name"
            required
        >

        <input
            type="number"
            name="age"
            placeholder="Enter your age"
            min="1"
            max="120"
            required
        >

        <button type="submit">Submit</button>

    </form>

    <table>

        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        </thead>

        <tbody>

        <?php if (count($users) > 0): ?>

            <?php foreach ($users as $user): ?>

                <tr>

                    <td><?= htmlspecialchars($user['id']) ?></td>

                    <td><?= htmlspecialchars($user['name']) ?></td>

                    <td><?= htmlspecialchars($user['age']) ?></td>

                    <td id="status-<?= $user['id'] ?>">
                        <?= $user['status'] ?>
                    </td>

                    <td>

                        <button
                            type="button"
                            class="toggle-button status-<?= $user['status'] ?>"
                            data-id="<?= $user['id'] ?>"
                            data-status="<?= $user['status'] ?>"
                        >
                            Toggle to <?= $user['status'] == 0 ? '1' : '0' ?>
                        </button>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="5">No records found.</td>
            </tr>

        <?php endif; ?>

        </tbody>

    </table>

</div>

<script>

const toggleButtons = document.querySelectorAll('.toggle-button');

toggleButtons.forEach(button => {

    button.addEventListener('click', async function () {

        const userId = this.dataset.id;

        try {

            const response = await fetch('toggle.php', {
                method: 'POST',

                headers: {
                    'Content-Type':
                        'application/x-www-form-urlencoded'
                },

                body: `id=${encodeURIComponent(userId)}`
            });

            const result = await response.json();

            if (!result.success) {
                alert(result.message);
                return;
            }

            const newStatus = result.status;

            document.getElementById(
                `status-${userId}`
            ).textContent = newStatus;

            this.dataset.status = newStatus;

            this.textContent =
                `Toggle to ${newStatus === 0 ? 1 : 0}`;

            this.classList.remove('status-0', 'status-1');

            this.classList.add(`status-${newStatus}`);

        } catch (error) {

            alert('An error occurred while updating the status.');

            console.error(error);
        }
    });
});

</script>

</body>
</html>