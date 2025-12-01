<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Campus Clinic Login</title>
  <link rel="stylesheet" href="booking.css">
  <link rel="icon" href="https://www.stimunoz.edu.ph/wp-content/uploads/2023/03/cropped-STI-College-Munoz-EDSA.png">
</head>
<body>

  <div class="bookingmain">
    <h1>Sign In</h1>
    <form action="loginstate.php" method="POST">
      <label for="username">Username:</label>
      <input type="text" id="username" name="username" required>

      <label for="pword">Password:</label>
      <input type="password" id="pword" name="pword" required>

      <button type="submit">Login</button>
    </form>
  </div>

</body>
</html>