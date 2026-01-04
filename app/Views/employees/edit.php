<h2>Edit Employee</h2>

<form method="post" action="<?= base_url('employees/update/' . $employee['id']) ?>">
    <input name="name" value="<?= $employee['name'] ?>">
    <input name="email" value="<?= $employee['email'] ?>">
    <input name="phone" value="<?= $employee['phone'] ?>">
    <input name="department" value="<?= $employee['department'] ?>">
    <input name="salary" value="<?= $employee['salary'] ?>">
    <button type="submit">Update</button>
</form>