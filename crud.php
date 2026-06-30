<?php
include("db.php");

/* ---------------- DELETE ---------------- */

if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    mysqli_query($conn,"DELETE FROM employees WHERE id=$id");

    header("Location: crud.php");
}

/* ---------------- INSERT ---------------- */

if(isset($_POST['submit']))
{
    $name = $_POST['emp_name'];
    $empid = $_POST['emp_id'];
    $department = $_POST['department'];
    $salary = $_POST['salary'];
    $join = $_POST['join_date'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO employees
    (emp_name,emp_id,department,salary,join_date,phone)

    VALUES

    ('$name','$empid','$department','$salary','$join','$phone')";

    mysqli_query($conn,$sql);

    header("Location: crud.php");
}

/* ---------------- UPDATE ---------------- */

if(isset($_POST['update']))
{

    $id = $_POST['id'];

    $name = $_POST['emp_name'];

    $empid = $_POST['emp_id'];

    $department = $_POST['department'];

    $salary = $_POST['salary'];

    $join = $_POST['join_date'];

    $phone = $_POST['phone'];

    $sql="UPDATE employees SET

    emp_name='$name',

    emp_id='$empid',

    department='$department',

    salary='$salary',

    join_date='$join',

    phone='$phone'

    WHERE id=$id";

    mysqli_query($conn,$sql);

    header("Location: crud.php");
}

/* ---------------- EDIT DATA ---------------- */

$edit = false;

$name="";
$empid="";
$department="";
$salary="";
$join="";
$phone="";
$id="";

if(isset($_GET['edit']))
{
    $edit = true;

    $id = $_GET['edit'];

    $result = mysqli_query($conn,"SELECT * FROM employees WHERE id=$id");

    $row = mysqli_fetch_assoc($result);

    $name = $row['emp_name'];

    $empid = $row['emp_id'];

    $department = $row['department'];

    $salary = $row['salary'];

    $join = $row['join_date'];

    $phone = $row['phone'];
}

?>

<!DOCTYPE html>

<html>

<head>

<title>Employee Management</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h1>Employee Management System</h1>

<form action="crud.php" method="POST">

<input type="hidden" name="id" value="<?php echo $id; ?>">

<label>Employee Name</label>

<input
type="text"
name="emp_name"
value="<?php echo $name; ?>"
required>

<label>Employee ID</label>

<input
type="text"
name="emp_id"
value="<?php echo $empid; ?>"
required>

<label>Department</label>

<select name="department">

<option value="HR"
<?php if($department=="HR") echo "selected"; ?>>
HR
</option>

<option value="IT"
<?php if($department=="IT") echo "selected"; ?>>
IT
</option>

<option value="Finance"
<?php if($department=="Finance") echo "selected"; ?>>
Finance
</option>

<option value="Marketing"
<?php if($department=="Marketing") echo "selected"; ?>>
Marketing
</option>

</select>

<label>Salary</label>

<input
type="number"
name="salary"
value="<?php echo $salary; ?>"
required>

<label>Join Date</label>

<input
type="date"
name="join_date"
value="<?php echo $join; ?>"
required>

<label>Phone</label>

<input
type="text"
name="phone"
value="<?php echo $phone; ?>"
required>

<?php

if($edit)
{

?>

<button type="submit" name="update">

Update Employee

</button>

<?php

}

else

{

?>

<button type="submit" name="submit">

Add Employee

</button>

<?php

}

?>

</form>

<hr>

<h2>Employee List</h2>

<table>

<tr>

<th>ID</th>

<th>Name</th>

<th>Employee ID</th>

<th>Department</th>

<th>Salary</th>

<th>Join Date</th>

<th>Phone</th>

<th>Edit</th>

<th>Delete</th>

</tr>

<?php

$result = mysqli_query($conn,"SELECT * FROM employees");

while($row = mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['emp_name']; ?></td>

<td><?php echo $row['emp_id']; ?></td>

<td><?php echo $row['department']; ?></td>

<td><?php echo $row['salary']; ?></td>

<td><?php echo $row['join_date']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td>

<a class="edit-btn"
href="crud.php?edit=<?php echo $row['id']; ?>">

Edit

</a>

</td>

<td>

<a class="delete-btn"
onclick="return confirm('Delete this employee?')"
href="crud.php?delete=<?php echo $row['id']; ?>">

Delete

</a>

</td>

</tr>

<?php

}

?>

</table>

</div>

</body>

</html>