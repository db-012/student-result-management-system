<?php
include 'db_connect.php';
$result = $conn->query("SELECT * FROM results ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Student Results</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #eef2f3;
    }
    .container {
      width: 90%;
      max-width: 900px;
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
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 8px;
      text-align: center;
    }
    th {
      background-color: #007bff;
      color: white;
    }
    a {
      display: block;
      text-align: center;
      margin-top: 20px;
      color: #007bff;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>All Student Results</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Roll No</th>
        <th>Name</th>
        <th>Subject 1</th>
        <th>Subject 2</th>
        <th>Subject 3</th>
        <th>Total</th>
        <th>Percentage</th>
        <th>Grade</th>
      </tr>

      <?php
      if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['id']}</td>
                      <td>{$row['roll_no']}</td>
                      <td>{$row['name']}</td>
                      <td>{$row['subject1']}</td>
                      <td>{$row['subject2']}</td>
                      <td>{$row['subject3']}</td>
                      <td>{$row['total']}</td>
                      <td>{$row['percentage']}%</td>
                      <td>{$row['grade']}</td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='9'>No results found</td></tr>";
      }
      $conn->close();
      ?>
    </table>

    <a href="index.php">Add New Result</a>
  </div>
</body>
</html>
