<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "report_management_db";
$port = 3306; // Default MySQL port
if (isset($_POST["submit"])){
  $event_name = $_POST["event_name"];
  $reporter_name = $_POST["reporter_name"];
  $description = $_POST["description"];
  $event_date = $_POST["event_date"];

$min_date = "2023-01-01";
$max_date = "2027-12-31";

if ($event_date < $min_date || $event_date > $max_date) {
    echo "Invalid date! Please select a date within the year 2025.";
    exit();
}

  $event_time = $_POST["event_time"];
  // Process custom fields
  $custom_fields = [];
  if (!empty($_POST["custom_name"])){
    for ($i=0; $i < count($_POST["custom_name"]); $i++){ 
      $name = $_POST["custom_name"][$i];
      $value = $_POST["custom_value"][$i];
      $custom_fields[$name] = $value;
    }

  }
  $custom_json = json_encode($custom_fields);
  $image_path = "";
$image_path1 = "";

// Upload Image 1
if (isset($_FILES["image_path"]) && $_FILES["image_path"]["error"] == 0) {
    $target_dir = "uploads/";
    $unique_name = uniqid() . "_" . basename($_FILES["image_path"]["name"]);
    $target_file = $target_dir . $unique_name;

    if (move_uploaded_file($_FILES["image_path"]["tmp_name"], $target_file)) {
        $image_path = $target_file;  
    }
}

// Upload Image 2
if (isset($_FILES["image_path1"]) && $_FILES["image_path1"]["error"] == 0) {
    $target_dir = "uploads/";
    $unique_name = uniqid() . "_" . basename($_FILES["image_path1"]["name"]);
    $target_file = $target_dir . $unique_name;

    if (move_uploaded_file($_FILES["image_path1"]["tmp_name"], $target_file)) {
        $image_path1 = $target_file;
}
}
// Upload Image 3
if (isset($_FILES["image_path2"]) && $_FILES["image_path2"]["error"] == 0) {
    $target_dir = "uploads/";
    $unique_name = uniqid() . "_" . basename($_FILES["image_path2"]["name"]);
    $target_file = $target_dir . $unique_name;

    if (move_uploaded_file($_FILES["image_path2"]["tmp_name"], $target_file)) {
        $image_path2 = $target_file;
}
}
// Upload Image 4
if (isset($_FILES["image_path3"]) && $_FILES["image_path3"]["error"] == 0) {
    $target_dir = "uploads/";
    $unique_name = uniqid() . "_" . basename($_FILES["image_path3"]["name"]);
    $target_file = $target_dir . $unique_name;

    if (move_uploaded_file($_FILES["image_path3"]["tmp_name"], $target_file)) {
        $image_path3 = $target_file;
}
}
  if (!empty($event_name) && !empty($reporter_name) && !empty($description) && !empty($event_date) 
    && !empty($event_time) && !empty($image_path)){
  $conn = new mysqli($servername, $username, $password, $dbname, $port);
    if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
    }
    // Explicitly select the database (in case it's not selected)
    if (!$conn->select_db($dbname)) {
      die("Database selection failed: " . $conn->error);
    }
    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO reports (event_name, reporter_name, description, event_date, event_time, image_path, custom_fields, image_path1, image_path2, image_path3) VALUES (?, ?, ? ,? ,?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssss", $event_name, $reporter_name, $description, $event_date, $event_time, $image_path, $custom_json, $image_path1, $image_path2, $image_path3);
    if ($stmt->execute()) {
      header("Location: display.php");
      exit();
    } else {
      echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
  } else {
    echo "All fields are required.";    
  }
}
?>


<!-- HTML form for report submission -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Report Maker Tool</title>
  <link rel="stylesheet" href="styles.css">
<style>
  .field-box {
    background: #eef1f5;
    padding: 12px;
    border-radius: 6px;
    display: flex;
    gap: 10px;
    margin-bottom: 10px;
  }
  .field-box input {
    padding: 8px;
    width: 40%;
  }
  .remove-btn {
    background: red;
    padding: 6px 10px;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
  }
</style>

<script>
  function addField() {
    const box = document.getElementById("customFields");
    const div = document.createElement("div");
    div.className = "field-box";

    div.innerHTML = `
      <input type="text" name="custom_name[]" placeholder="Column Name (e.g., Outcome)" required>
      <input type="text" name="custom_value[]" placeholder="Value" required>
      <button type="button" class="remove-btn" onclick="this.parentNode.remove()">X</button>
    `;

    box.appendChild(div);
  }
</script>
</head>
<body>
  <img src="" class="bg">
  <header>
    <div class="logo">Report Maker Tool</div>
    <nav>
      <a href="#">Dashboard</a>
      <a href="#">New Report</a>
      <a href="#">My Reports</a>
      <a href="#">Settings</a>
      <a href="#">Help</a>
    </nav>
  </header>
   <img class="sw" src="sw1.png">
  <div class="heading">
    <h2>SAMARTH EDUCATIONAL TRUST</h2>
 <h1 class="collegename">ARVIND GAVALI COLLEGE OF ENGINEERING SATARA</h1>
  
  </div>
  <div class="container">
    
    <h2>Create New Report</h2>
  <form action="index.php" method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label for="event_name">Event Name</label>
        <input type="text" id="event_name" name="event_name" placeholder="Enter subject of report">
      </div>
      <div class="form-group">
        <label for="reporter_name">Reporter Name</label>
        <input type="text" id="reporter_name" name="reporter_name" placeholder="Enter your name">
      </div>
      <div class="form-group" >
        <label for="description">Description of Event</label>
        <input type="text" id="description" name="description" placeholder="Enter description" style="height: 100px; width: 835px;border-radius: 5px;border: 1px solid #ccc;">
      </div>

      <div class="form-group">
        <label for="event_date">Date of Event</label>
        <input type="date" id="event_date" name="event_date"
          min="2023-01-01" max="2027-12-31" placeholder="date">
      </div>

      <div class="form-group">
        <label for="event_time">Time of Event</label>
        <input type="time" id="event_time" name="event_time" placeholder="time">
      </div>
      <div class="form-group">
        <label for="image_path">Images  of Event</label>
        <input type="file" id="image_path" name="image_path">
      </div>

      <div class="form-group">
        <label for="image_path1">Images  of Event</label>
        <input type="file" id="image_path1" name="image_path1">
      </div>

      <div class="form-group">
        <label for="image_path2">Images  of Event</label>
        <input type="file" id="image_path2" name="image_path2">
      </div>

      <div class="form-group">
        <label for="image_path3">Images  of Event</label>
        <input type="file" id="image_path3" name="image_path3">
      </div>

      <h3>Custom Fields</h3>
      <div id="customFields">
        <button type="button" class="btn" onclick="addField()">Add Custom Field</button>
      </div>
      <input type="submit" class="btn" value="submit" name="submit">
    </form>
    
    <div class="features">
      <div class="feature-item">
        <h3>Templates</h3>
        <p>Use premade report templates to save time.</p>
      </div>
      <div class="feature-item">
        <h3>Collaboration</h3>
        <p>Share reports and work together in real‑time.</p>
      </div>
      <div class="feature-item">
        <h3>Export Options</h3>
        <p>Export as PDF, DOCX, or HTML.</p>
      </div>
    </div>
    
    </div>
  </div>
  
  <footer>
    <a href="#">About</a> |
    <a href="#">Terms of Service</a> |
    <a href="#">Privacy Policy</a> |
    <a href="#">Contact</a>
    <p>&copy; 2025 Report Maker Tool</p>
  </footer>
  
</body>
</html>