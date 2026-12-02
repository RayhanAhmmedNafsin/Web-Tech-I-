<?php include "../control/val.php"; ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Admin</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

  <table width="100%">
    <tr>
      <td align="left">
        <img src="../image/emp.jpg" alt="Employee Management System" width="90">
      </td>
      <td align="right">
        <a href="../Index.php">Home</a> |
        <a href="../login.php">Login</a>
      </td>
    </tr>
  </table>

  <br><br>

  <h1>Admin Registration</h1>

  <form id="regForm" action="" method="POST" novalidate>
    <p>
      <label for="fullname">Full Name:</label>
      <input type="text" id="fullname" name="fullname" value="<?php echo $fullname; ?>">
      <font color="red"><?php echo $nameError; ?></font>
    </p>

    <p>
      <label for="email">Email:</label>
      <input type="text" id="email" name="email" value="<?php echo $email; ?>">
      <font color="red"><?php echo $emailError; ?></font>
    </p>

    <p>
      <label for="phone">Phone:</label>
      <input type="text" id="phone" name="phone" value="<?php echo $phone; ?>">
      <font color="red"><?php echo $phoneError; ?></font>
    </p>

    <p>
      <label for="password">Password:</label>
      <input type="password" id="password" name="password">
      <font color="red"><?php echo $passError; ?></font>
    </p>

    <p>
      <label for="confirm">Confirm Password:</label>
      <input type="password" id="confirm" name="confirm">
      <font color="red"><?php echo $confirmError; ?></font>
    </p>

    <p>
      <label for="empid">Employee ID:</label>
      <input type="text" id="empid" name="empid" value="<?php echo $empid; ?>">
      <font color="red"><?php echo $empidError; ?></font>
    </p>

    <p>
      <label for="access">Access Level:</label>
      <select id="access" name="access">
        <option value="">-- Select --</option>
        <option value="admin" <?php if ($access == "admin") echo "selected"; ?>>Admin</option>
        <option value="customer" <?php if ($access == "customer") echo "selected"; ?>>Customer</option>
      </select>
      <font color="red"><?php echo $accessError; ?></font>
    </p>

    <p>
      <input type="submit" name="Reg" value="Register">
      <input type="button" value="Cancel" onclick="location.href='admin.php'">
    </p>
  </form>

</body>
</html>