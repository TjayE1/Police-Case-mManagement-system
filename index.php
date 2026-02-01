<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Police Case Management System (PCMS)</title>
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.role-select {
  height: 100vh;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  background-color: #121212;
  color: #E0E0E0;
  text-align: center;
}
.role-select h1 {
  color: #FFC107;
  font-size: 2em;
  margin-bottom: 10px;
}
.role-select p {
  color: #B0BEC5;
  margin-bottom: 25px;
}
.role-buttons {
  display: flex;
  gap: 30px;
}
.role-buttons a {
  display: inline-block;
  background-color: #1976D2;
  color: #fff;
  padding: 15px 25px;
  border-radius: 10px;
  text-decoration: none;
  font-size: 1.1em;
  transition: background 0.3s;
}
.role-buttons a:hover {
  background-color: #0D47A1;
}
.footer {
  position: absolute;
  bottom: 20px;
  font-size: 0.9em;
  color: #888;
}
</style>
</head>
<body>

<div class="role-select">
  <h1>POLICE CASE MANAGEMENT SYSTEM</h1>
  <p>Select your access type below</p>

  <div class="role-buttons">
    <a href="/POLICE_MGT/Citizen/Clogin.php">Citizen Portal</a>
    <!-- <a href="/Citizen/Clogin.php">Citizen</a> -->
    <a href="login.php">Police Official Portal</a>
  </div>

  <div class="footer">
    &copy; <?= date("Y"); ?> Uganda Police Force | PCMS
  </div>
</div>

</body>
</html>
