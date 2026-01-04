<h2>Add Employee</h2>

<?php if (session()->getFlashdata('errors')): ?>
    <ul>
        <?php foreach (session()->getFlashdata('errors') as $error): ?>
            <li>
                <?= $error ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<!-- <form method="post" action="/Lab_12/employees/store"> -->
<form method="post" action="<?= base_url('employees/store') ?>">
    <input name="name" placeholder="Name">
    <input name="email" placeholder="Email">
    <input name="phone" placeholder="Phone">
    <input name="department" placeholder="Department">
    <input name="salary" placeholder="Salary">
    <button type="submit">Save</button>
</form>