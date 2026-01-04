<h2>Employees</h2>
<!-- <a href="/Lab_12/employees/create">Add Employee</a> -->
<a href="<?= base_url('employees/create') ?>">Add Employee</a>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone No.</th>
        <th>Department</th>
        <th>Salary</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($employees as $emp): ?>
        <tr>
            <td><?= $emp['id'] ?></td>
            <td><?= $emp['name'] ?></td>
            <td><?= $emp['email'] ?></td>
            <td><?= $emp['phone'] ?></td>
            <td><?= $emp['department'] ?></td>
            <td><?= $emp['salary'] ?></td>

            <td>
                <a href="<?= base_url('employees/show/' . $emp['id']) ?>">View</a>
                <a href="<?= base_url('employees/edit/' . $emp['id']) ?>">Edit</a>
                <a href="<?= base_url('employees/delete/' . $emp['id']) ?>"
                    onclick="return confirm('Are you sure?')">Delete</a>

            </td>
        </tr>
    <?php endforeach; ?>
</table>