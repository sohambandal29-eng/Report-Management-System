<?php
include('db_connect.php');

// Fetch LAST inserted report
$result = mysqli_query($conn, "SELECT * FROM reports ORDER BY id DESC LIMIT 1");
$report = mysqli_fetch_assoc($result);
if (!$report) {
    die("No report found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Latest College Event Report</title>
<style>
/* Page + print setup */
@page {
  size: A4;
  margin: 20mm;
}
html, body {
  height: 100%;
  margin: 0;
  font-family: "Times New Roman", Times, serif;
  background: #ffffff;
  color: #111;
}

.container {
  border: 2px solid #000;
  padding: 20px;
  width: 780px;
  margin: 40px auto;
  background: #fff;
  box-shadow: 0 0 12px rgba(0,0,0,0.15);
}

/* Header */
.header {
  position: relative;
  padding-bottom: 8px;
  margin-bottom: 14px;
  border-bottom: 2px solid #222;
}
.header img.logo {
  position: absolute;
  left: 0;
  top: 0;
  height: 64px;
}
.header .col {
  text-align: center;
}
.header h2 {
  margin: 0;
  font-size: 18px;
  font-weight: 700;
}
.header h3 {
  margin: 2px 0 0;
  font-size: 13px;
  font-weight: 600;
}

/* Title */
.title {
  margin: 24px 0 12px;
  text-align: center;
  font-size: 26px;
  font-weight: 800;
}
.title::after {
  content: "";
  display: block;
  width: 50%;
  height: 2px;
  background: #222;
  margin: 10px auto 0;
}

/* Info block */
.info-grid {
  display: grid;
  grid-template-columns: 150px auto;
  row-gap: 6px;
  margin-bottom: 20px;
}
.info-label {
  font-weight: bold;
}

/* Section titles */
.section-title {
  margin-top: 20px;
  margin-bottom: 8px;
  font-weight: bold;
  text-decoration: underline;
}

/* Description box */
.description-box {
  border: 1px solid #333;
  padding: 10px;
  margin-top: 5px;
  text-align: justify;
}

/* Custom fields */
.custom-fields-box {
  margin-bottom: 20px;
}
.custom-field-row {
  display: grid;
  grid-template-columns: 150px auto;
  margin-bottom: 5px;
}

/* 2×2 IMAGE GRID */
.images-grid {
  margin-top: 20px;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 18px;
}

.image-box {
  width: 100%;
}

.image-title {
  font-size: 14px;
  font-weight: bold;
  margin-bottom: 5px;
  text-decoration: underline;
}

.img-wrap {
  border: 1px solid #333;
  padding: 8px;
  background: #fff;
}

.img-wrap img {
  width: 100%;
  height: 150px;
  object-fit: contain;
}

/* Print Adjustments */
@media print {
  .container { box-shadow: none; margin: 0; padding: 10mm; }
  .pdf-link { display: none; }
}
.pdf-link {
  display: inline-block;
  margin-top: 22px;
  padding: 8px 16px;
  background: #0a84ff;      /* Blue background */
  color: #fff;               /* White text */
  text-decoration: none;
  border-radius: 6px;
  font-size: 14px;
  font-weight: bold;
  border: 2px solid #0066d1; /* Darker blue border */
  transition: 0.3s;
}

.pdf-link:hover {
  background: #0066d1;       /* Darker on hover */
  border-color: #004c9e;
}
</style>
</head>
<body>

<div class="container">

  <div class="header">
    <img class="logo" src="sw1.png" alt="Logo">
    <div class="col">
      <h2>ARVIND GAVALI COLLEGE OF ENGINEERING, SATARA</h2>
      <h3>DEPARTMENT OF COMPUTER SCIENCE AND ENGINEERING</h3>
      <h3>COLLEGE EVENT REPORT MANAGEMENT SYSTEM</h3>
    </div>
  </div>

  <div class="title"><?php echo htmlspecialchars($report['event_name']); ?></div>

  <!-- FIXED FIELDS -->
  <div class="info-grid">
      <div class="info-label">REPORTER:</div>
      <div><?php echo htmlspecialchars($report['reporter_name']); ?></div>

      <div class="info-label">DATE:</div>
      <div><?php echo htmlspecialchars($report['event_date']); ?></div>

      <div class="info-label">TIME:</div>
      <div><?php echo htmlspecialchars($report['event_time']); ?></div>
  </div>

  <!-- CUSTOM FIELDS -->
  <div class="custom-fields-box">
    <?php
      $custom_fields = [];

      if (!empty($report['custom_fields'])) {
          $decoded = json_decode($report['custom_fields'], true);
          if (is_array($decoded)) {
              $custom_fields = $decoded;
          }
      }

      if (!empty($custom_fields)) {
          foreach ($custom_fields as $key => $value) {
              echo '
                  <div class="custom-field-row">
                      <div class="info-label">'.htmlspecialchars($key).':</div>
                      <div>'.htmlspecialchars($value).'</div>
                  </div>';
          }
      } else {
          echo "<p>No custom fields provided.</p>";
      }
    ?>
  </div>

  <!-- DESCRIPTION -->
  <div class="section-title">EVENT DESCRIPTION:</div>
  <div class="description-box">
      <?php echo nl2br(htmlspecialchars($report['description'])); ?>
  </div>

  <!-- 2×2 IMAGE GRID -->
  <div class="section-title">EVENT IMAGES</div>

  <div class="images-grid">

      <!-- IMAGE 1 -->
      <div class="image-box">
          <div class="image-title">IMAGE 1</div>
          <div class="img-wrap">
              <?php if (!empty($report['image_path'])): ?>
                  <img src="<?php echo htmlspecialchars($report['image_path']); ?>" alt="Image 1">
              <?php else: ?>
                  <div style="height:150px; display:flex; align-items:center; justify-content:center; color:#666">No image</div>
              <?php endif; ?>
          </div>
      </div>

      <!-- IMAGE 2 -->
      <div class="image-box">
          <div class="image-title">IMAGE 2</div>
          <div class="img-wrap">
              <?php if (!empty($report['image_path1'])): ?>
                  <img src="<?php echo htmlspecialchars($report['image_path1']); ?>" alt="Image 2">
              <?php else: ?>
                  <div style="height:150px; display:flex; align-items:center; justify-content:center; color:#666">No image</div>
              <?php endif; ?>
          </div>
      </div>

      <!-- IMAGE 3 -->
      <div class="image-box">
          <div class="image-title">IMAGE 3</div>
          <div class="img-wrap">
              <?php if (!empty($report['image_path2'])): ?>
                  <img src="<?php echo htmlspecialchars($report['image_path2']); ?>" alt="Image 3">
              <?php else: ?>
                  <div style="height:150px; display:flex; align-items:center; justify-content:center; color:#666">No image</div>
              <?php endif; ?>
          </div>
      </div>

      <!-- IMAGE 4 -->
      <div class="image-box">
          <div class="image-title">IMAGE 4</div>
          <div class="img-wrap">
              <?php if (!empty($report['image_path3'])): ?>
                  <img src="<?php echo htmlspecialchars($report['image_path3']); ?>" alt="Image 4">
              <?php else: ?>
                  <div style="height:150px; display:flex; align-items:center; justify-content:center; color:#666">No image</div>
              <?php endif; ?>
          </div>
      </div>

  </div>

  <p><a class="pdf-link" href="generate_pdf.php?id=<?php echo urlencode($report['id']); ?>" target="_blank">Download as PDF</a></p>

</div>
</body>
</html>