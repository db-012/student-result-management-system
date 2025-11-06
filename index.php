<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Result Management</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #eef2f3;
      margin: 0;
      padding: 0;
    }
    .container {
      width: 90%;
      max-width: 700px;
      margin: 30px auto;
      background: white;
      border-radius: 10px;
      box-shadow: 0 0 10px #aaa;
      padding: 20px;
    }
    h2 {
      text-align: center;
      color: #333;
    }
    form {
      display: grid;
      gap: 15px;
    }
    input {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      width: 100%;
    }
    button {
      padding: 10px;
      background: #007bff;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover {
      background: #0056b3;
    }
    a {
      display: block;
      text-align: center;
      margin-top: 15px;
      color: #007bff;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Student Result Management System</h2>

    <form action="save_result.php" method="POST">
      <input type="text" name="roll_no" placeholder="Roll No" required />
      <input type="text" name="name" placeholder="Student Name" required />
      <input type="number" name="subject1" placeholder="Subject 1 Marks" required />
      <input type="number" name="subject2" placeholder="Subject 2 Marks" required />
      <input type="number" name="subject3" placeholder="Subject 3 Marks" required />
      <button type="submit">Add Result</button>
    </form>

    <a href="view_results.php">View All Results</a>
  </div>
</body>
</html>
