<?php include "./control/login.php"; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Login </title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <table width="100%">
    <tr>
      <td align="left">
        <img src="image/emp.jpg" alt="Employee Management System" width="80">
      </td>
      <td align="right">
        <a href="Index.php">Home</a> |
        <a href="login.php" class="active">Login</a> |
        <a href="reg/admin.php">Register</a>
      </td>
    </tr>
  </table>

  <br><br>

  <h1>Login</h1>

  <form action="" method="post" id="login">
  <p>
    <label for="role">Login As:</label>
    <select id="role" name="role">
      <option value="">Select Role</option>
      <option value="admin" <?= $role === "admin" ? "selected" : "" ?>>Admin</option>
      <option value="manager" <?= $role === "manager" ? "selected" : "" ?>>Manager</option>
      <option value="accountant" <?= $role === "accountant" ? "selected" : "" ?>>Accountant</option>
      <option value="employee" <?= $role === "employee" ? "selected" : "" ?>>Employee</option>
    </select>
    <span id="roleErr" style="color:red"><?= $roleError ?></span>
  </p>

  <p>
    <label for="email">Email:</label>
    <input type="text" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
    <span id="emailErr" style="color:red"><?= $emailError ?></span>
  </p>

  <p>
    <label for="password">Password:</label>
    <input type="password" id="password" name="password">
    <span id="passwordErr" style="color:red"><?= $passwordError ?></span>
  </p>

  <p id="result"></p>

  <p>
    <input type="submit" name="Login" value="Login">
  </p>
</form>
<!--<script src="/js/login.js" defer></script>-->
</body>
</html>