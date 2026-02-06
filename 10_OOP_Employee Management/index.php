<?php

// =============================
// Employee Class
// =============================
class Employee {

    public $name;
    public $position;
    public $salary;

    // Constructor
    public function __construct($name, $position, $salary) {
        $this->name = $name;
        $this->position = $position;
        $this->salary = $salary;
    }

    // Method to calculate bonus (Example: 10% of salary)
    public function calculateBonus() {
        return $this->salary * 0.10;
    }
}


// =============================
// Creating Employee Objects
// =============================

$emp1 = new Employee("Deneil Datu", "Software Developer", 40000);
$emp2 = new Employee("Maria Santos", "UI/UX Designer", 35000);
$emp3 = new Employee("John Cruz", "System Administrator", 38000);


// =============================
// Store Objects in Array
// =============================

$employees = [$emp1, $emp2, $emp3];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h2 {
            text-align: center;
            background-color: #af874c;
            color: white;
            padding: 15px 0;
            margin-top: 0;
            font-size: 45px;
        }
        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #dcac93;
        }
    </style>
</head>
<body>

<h2>Employee Management System</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Name</th>
        <th>Position</th>
        <th>Salary</th>
        <th>Bonus</th>
        <th>Total Compensation</th>
    </tr>

    <?php foreach ($employees as $emp) { ?>

        <tr>
            <td><?php echo $emp->name; ?></td>
            <td><?php echo $emp->position; ?></td>
            <td>₱<?php echo number_format($emp->salary, 2); ?></td>
            <td>₱<?php echo number_format($emp->calculateBonus(), 2); ?></td>
            <td>
                ₱<?php echo number_format($emp->salary + $emp->calculateBonus(), 2); ?>
            </td>
        </tr>

    <?php } ?>

</table>

</body>
</html>
