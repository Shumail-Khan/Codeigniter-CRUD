<h2>Employee Details</h2>
<p>Name: <?= $employee['name'] ?></p>
<p>Email: <?= $employee['email'] ?></p>
<p>Department: <?= $employee['department'] ?></p>
<p>Salary: <?= $employee['salary'] ?></p>

<!-- <a href="/Lab_12/employees">Back</a> -->
<a href="<?= base_url('employees') ?>">Back</a>
