<?php 
session_start();
include "server.php";

/* ---------- INSERT ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fname']) && isset($_POST['lrn']) && !isset($_POST['update_student_id'])) {
    $lrn = $_POST['lrn'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $mname = $_POST['mname'];
    $sname = $_POST['sname'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $bday = $_POST['bday'];
    $bplace = $_POST['bplace'];
    $addr = $_POST['addr'];
    $fathersName = $_POST['fathersName'];
    $fatherOccupation = $_POST['fatherOccupation'];
    $mothersName = $_POST['mothersName'];
    $motherOccupation = $_POST['motherOccupation'];
    $Grdn = $_POST['Grdn'];
    $contactNo = $_POST['contactNo'];
    $religion = $_POST['religion'];
    $yearGrad = $_POST['yearGrad'];
    $lastSchoolAttanded = $_POST['lastSchoolAttanded'];
    $genAve = $_POST['genAve'];

    $student_id = 'STU-' . $lrn . '-' . time();

    $sql = "INSERT INTO students 
        (student_id, lrn, fname, lname, mname, sname, gender, age, bday, bplace, addr, fathersName, fatherOccupation, mothersName, motherOccupation, Grdn, contactNo, religion, yearGrad, lastSchoolAttanded, genAve, status)
        VALUES 
        ('$student_id', '$lrn', '$fname', '$lname', '$mname', '$sname', '$gender', '$age', '$bday', '$bplace', '$addr', '$fathersName', '$fatherOccupation', '$mothersName', '$motherOccupation', '$Grdn', '$contactNo', '$religion', '$yearGrad', '$lastSchoolAttanded', '$genAve', 'Enrolled')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Student added successfully!'); window.location='studentInfo.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}

/* ---------- UPDATE ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_student_id']) && !empty($_POST['update_student_id'])) {
    $student_id = intval($_POST['update_student_id']); // Convert to int to prevent SQL injection
    $new_lrn = $_POST['update_lrn'];
    $fname = $_POST['update_first_name'];
    $lname = $_POST['update_last_name'];
    $mname = $_POST['update_middle_name'];
    $sname = $_POST['update_suffix_name'];
    $gender = $_POST['update_gender'];
    $age = $_POST['update_age'];
    $addr = $_POST['update_address'];
    $contactNo = $_POST['update_contact_number'];
    $religion = $_POST['update_religion'];
    $yearGrad = $_POST['update_year_graduated'];
    $lastSchoolAttanded = $_POST['update_last_school_attended'];
    $genAve = $_POST['update_general_average'];
    $fathersName = $_POST['update_fathersName'];
    $fatherOccupation = $_POST['update_fatherOccupation'];
    $mothersName = $_POST['update_mothersName'];
    $motherOccupation = $_POST['update_motherOccupation'];
    $Grdn = $_POST['update_Grdn'];
    $bday = $_POST['update_bday'];
    $bplace = $_POST['update_bplace'];

    $check_sql = "SELECT lrn FROM students WHERE id = $student_id";
    $check_result = $conn->query($check_sql);
    
    if ($check_result && $check_result->num_rows > 0) {
        $current_row = $check_result->fetch_assoc();
        $current_lrn = $current_row['lrn'];

        if ($new_lrn !== $current_lrn) {
            $duplicate_check = "SELECT id FROM students WHERE lrn = '$new_lrn' AND id != $student_id";
            $duplicate_result = $conn->query($duplicate_check);
            
            if ($duplicate_result && $duplicate_result->num_rows > 0) {
                echo "<script>alert('Error: LRN already exists for another student!'); window.location='studentInfo.php';</script>";
                exit();
            }
        }

        $sql = "UPDATE students SET 
            lrn='$new_lrn',
            fname='$fname', lname='$lname', mname='$mname', sname='$sname', gender='$gender', age='$age', addr='$addr', contactNo='$contactNo', religion='$religion', yearGrad='$yearGrad', lastSchoolAttanded='$lastSchoolAttanded', genAve='$genAve',
            fathersName='$fathersName', fatherOccupation='$fatherOccupation', mothersName='$mothersName', motherOccupation='$motherOccupation', Grdn='$Grdn', bday='$bday', bplace='$bplace'
            WHERE id = $student_id";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Student updated successfully!'); window.location='studentInfo.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error: " . $conn->error . "');</script>";
        }
    } else {
        echo "<script>alert('Error: Student not found!'); window.location='studentInfo.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Information</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }

    .container { display: flex; height: 100vh; }
    .main { flex: 1; display: flex; flex-direction: column; background: #ffffff; }

    .header {
      background: linear-gradient(135deg, #37683f 0%, #2d5630 100%);
      color: white;
      display: flex;
      align-items: center;
      padding: 28px 20px;
      font-weight: bold;
      font-size: 22px;
      gap: 15px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .content {
      width: 100%;
      flex: 1;
      padding: 25px 30px;
      background: #f9f9f9;
      overflow-y: auto;
    }

    .controls {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }
    .controls input,
    .controls select,
    .controls button {
      padding: 10px 12px;
      border: 1px solid #ddd;
      border-radius: 5px;
      font-size: 14px;
      font-family: inherit;
    }
    .controls input { flex: 1; min-width: 150px; }
    .controls select { min-width: 120px; }
    .controls button {
      background: #37683f;
      color: white;
      font-weight: 600;
      padding: 10px 18px;
      cursor: pointer;
      border: none;
      transition: all 0.3s ease;
    }
    .controls button:hover { background: #2d5630; transform: translateY(-1px); box-shadow: 0 2px 6px rgba(0,0,0,0.15); }
    .controls button.add { background: #28a745; }
    .controls button.add:hover { background: #218838; }
    .controls button.update { background: #007bff; }
    .controls button.update:hover { background: #0069d9; }
    .controls button.refresh { background: #ffc107; color: #333; }
    .controls button.refresh:hover { background: #e0a800; }

    .table-wrapper {
      width: 100%;
      overflow: auto;
      max-height: 280px;
      background: white;
      border: 1px solid #ddd;
      border-radius: 6px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.08);
      margin-bottom: 20px;
    }
    .studentTable {
      width: 100%;
      border-collapse: collapse;
      font-size: 14px;
    }
    .studentTable th {
      background: #37683f;
      color: white;
      font-weight: 600;
      text-align: left;
      padding: 12px 14px;
      border-bottom: 2px solid #2d5630;
      position: sticky;
      top: 0;
    }
    .studentTable td { 
      padding: 11px 14px; 
      border-bottom: 1px solid #eee; 
    }
    .studentTable tr:nth-child(even) { background: #f9f9f9; }
    .studentTable tr:hover { background: #f0f0f0; cursor: pointer; }
    .studentTable tr.selected { background: #d4e8ff !important; }

    .details-section {
      background: white;
      border: 1px solid #ddd;
      border-radius: 6px;
      padding: 20px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.08);
    }

    .details-title {
      font-size: 16px;
      font-weight: 700;
      color: #37683f;
      margin-bottom: 15px;
      padding-bottom: 10px;
      border-bottom: 2px solid #37683f;
    }

    .form-rows {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px 25px;
    }

    .form-row {
      display: flex;
      flex-direction: column;
      gap: 5px;
    }

    .form-row label {
      font-size: 13px;
      font-weight: 600;
      color: #555;
    }

    .form-row input {
      padding: 9px 11px;
      border: 1px solid #ddd;
      border-radius: 4px;
      font-size: 13px;
      background: #f9f9f9;
      color: #333;
    }

    .form-row input:focus {
      outline: none;
      border-color: #37683f;
      background: white;
      box-shadow: 0 0 0 3px rgba(55, 104, 63, 0.1);
    }

    .form-row.col-span-2 { grid-column: 1 / -1; }

    .button-group {
      display: flex;
      gap: 10px;
      margin-top: 15px;
      grid-column: 1 / -1;
    }

    .print-btn, .edit-btn {
      padding: 10px 18px;
      border: none;
      border-radius: 5px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      font-size: 14px;
    }

    .print-btn {
      background: #37683f;
      color: white;
    }
    .print-btn:hover { background: #2d5630; transform: translateY(-1px); box-shadow: 0 2px 6px rgba(0,0,0,0.15); }

    .edit-btn {
      background: #007bff;
      color: white;
    }
    .edit-btn:hover { background: #0069d9; transform: translateY(-1px); box-shadow: 0 2px 6px rgba(0,0,0,0.15); }

    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.5);
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .modal.show { display: flex; }
    .modal-content {
      background-color: white;
      padding: 25px;
      border-radius: 8px;
      width: 96%;
      max-width: 900px;
      max-height: 90vh;
      overflow: auto;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }
    .modal-header { 
      display: flex; 
      justify-content: space-between; 
      align-items: center; 
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 2px solid #37683f;
    }
    .modal-title { font-size: 18px; font-weight: 700; color: #37683f; }
    .close { 
      color: #999; 
      font-size: 28px; 
      cursor: pointer; 
      line-height: 1;
      padding: 4px 8px;
      border-radius: 4px;
      transition: all 0.3s ease;
    }
    .close:hover { background: #eee; color: #333; }
    .modal-action-btn {
      background: #28a745;
      color: white;
      border: none;
      border-radius: 5px;
      padding: 11px 22px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 15px;
    }
    .modal-action-btn:hover { background: #218838; transform: translateY(-1px); box-shadow: 0 2px 6px rgba(0,0,0,0.15); }
    .modal-cancel-btn {
      background: #dc3545;
      color: white;
      border: none;
      border-radius: 5px;
      padding: 11px 22px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 15px;
      margin-left: 10px;
    }
    .modal-cancel-btn:hover { background: #b52a37; transform: translateY(-1px); box-shadow: 0 2px 6px rgba(0,0,0,0.15); }

    .no-selection {
      color: #999;
      font-style: italic;
      padding: 20px;
      text-align: center;
    }

    /* ===== FORM 137 PRINT + SCREEN STYLES ===== */
    @media screen {
      #printContainer { display: none !important; }
    }

    @media print {
      body * { visibility: hidden !important; }
      .container, .main, .header, .content, .controls, .table-wrapper, .details-section, .modal { display: none !important; }
      #printContainer, #printContainer * { visibility: visible !important; }
      #printContainer { 
        position: absolute !important; 
        top: 0 !important; 
        left: 0 !important; 
        width: 100% !important; 
        margin: 0 !important; 
        padding: 0 !important; 
        background: white !important; 
      }
    }

    #printContainer {
      display: none;
      background: white;
      font-family: Arial, sans-serif;
      color: black;
    }

    .sf10-page {
      width: 8.5in;
      height: 12.8in;
      padding: 0.2in 0.3in;
      margin: 0 auto;
      background: white;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      position: relative;
      page-break-after: always;
      box-sizing: border-box;
      border: 1px solid #ddd;
      overflow: hidden;
    }

    .sf10-page:last-child {
      page-break-after: avoid;
    }

    .sf10-header {
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      margin-bottom: 2px;
      position: relative;
    }

    .sf10-header img.deped-logo {
      position: absolute;
      left: 0;
      width: 70px;
    }

    .sf10-header img.school-logo {
      position: absolute;
      right: 0;
      width: 70px;
    }

    .sf10-header-text h1 {
      font-size: 11pt;
      margin: 0;
      font-weight: normal;
    }

    .sf10-header-text h2 {
      font-size: 10pt;
      margin: 2px 0;
      text-transform: uppercase;
      font-weight: bold;
    }

    .sf10-section-title {
      background: #e0e0e0;
      border: 1px solid black;
      text-align: center;
      font-weight: bold;
      font-size: 8pt;
      padding: 1px;
      margin-top: 5px;
    }

    .sf10-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 1px;
      font-size: 8pt;
    }

    .sf10-table th, .sf10-table td {
      border: 1px solid black;
      padding: 1px 4px;
    }

    .sf10-info-table td {
      border: none;
      padding: 1px 4px;
    }

    .sf10-underline {
      border-bottom: 1px solid black;
      display: inline-block;
      min-width: 30px;
      padding: 0 2px;
      font-weight: bold;
      font-size: 8pt;
    }

    .sf10-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 5px;
      font-size: 8pt;
    }

    .sf10-scholastic-record {
      margin-top: 5px;
    }

    .sf10-grade-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 1px;
    }

    .sf10-grade-table th, .sf10-grade-table td {
      border: 1px solid black;
      text-align: center;
      padding: 1px;
      font-size: 7.5pt;
    }

    .sf10-grade-table th {
      background: #f0f0f0;
      font-weight: bold;
    }

    .sf10-footer {
      margin-top: 5px;
      display: flex;
      justify-content: space-between;
      font-size: 8pt;
    }

    .signature-box {
      text-align: center;
      width: 32%;
    }

    .signature-line {
      border-top: 1px solid black;
      margin-top: 20px;
      font-size: 7pt;
    }

    .sf10-remedial-section {
      margin-top: 5px;
      font-size: 8pt;
    }

    .sf10-final-summary {
      margin-top: 8px;
      font-size: 8pt;
      border: 1px solid black;
      padding: 3px;
    }

    .sf10-note {
      font-size: 7pt;
      margin-top: 5px;
      font-style: italic;
    }

    @media print {
      body { margin: 0; padding: 0; }
      #printContainer { margin: 0; padding: 0; }
      .sf10-page {
        box-shadow: none;
        margin: 0 auto;
        width: 8.5in;
        height: 13in;
        border: none;
        display: block;
        page-break-after: always;
      }
      .sf10-page:last-child {
        page-break-after: avoid;
      }
      @page {
        size: 8.5in 13in;
        margin: 0;
      }
    }


            #info {
            transform: scale(1.02);
            background-color: darkgreen;
            color: white;
        }
  </style>
</head>
<body>
  <div class="container">
    <?php include "includes/sidebar.php" ?>

    <div class="main">
      <div class="header">📋 Student Information</div>

      <div class="content">
        <!-- Simplified controls with search functionality -->
        <div class="controls">
          <select id="searchField">
            <option value="lrn">LRN</option>
            <option value="fname">First Name</option>
            <option value="lname">Last Name</option>
            <option value="contactNo">Contact</option>
          </select>
          <input type="text" id="searchInput" placeholder="Search...">
          <button onclick="searchStudents()">Search</button>
          <button class="add">Add Student</button>
          <button class="update">Update</button>
          <button class="refresh">Refresh</button>
        </div>

        <!-- Reduced table to show only essential columns -->
        <div class="table-wrapper">
          <table class="studentTable">
            <thead>
              <tr>
                <th>LRN</th>
                <th>Last Name</th>
                <th>First Name</th>
                <th>Gender</th>
                <th>Age</th>
                <th>Contact</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
<?php
$sql = "SELECT id, lrn, fname, lname, mname, sname, gender, age, bday, bplace, addr, fathersName, fatherOccupation, mothersName, motherOccupation, Grdn, contactNo, religion, yearGrad, lastSchoolAttanded, genAve, status FROM students WHERE status = 'Enrolled'";
$result = $conn->query($sql); 

if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    echo "<tr 
      data-id='{$row['id']}'
      data-lrn='{$row['lrn']}'
      data-lname='{$row['lname']}'
      data-fname='{$row['fname']}'
      data-mname='{$row['mname']}'
      data-sname='{$row['sname']}'
      data-gender='{$row['gender']}'
      data-age='{$row['age']}'
      data-bday='{$row['bday']}'
      data-bplace='{$row['bplace']}'
      data-addr='{$row['addr']}'
      data-fathersname='{$row['fathersName']}'
      data-fatheroccupation='{$row['fatherOccupation']}'
      data-mothersname='{$row['mothersName']}'
      data-motheroccupation='{$row['motherOccupation']}'
      data-grdn='{$row['Grdn']}'
      data-contactno='{$row['contactNo']}'
      data-religion='{$row['religion']}'
      data-yeargrad='{$row['yearGrad']}'
      data-lastschoolattanded='{$row['lastSchoolAttanded']}'
      data-genave='{$row['genAve']}'
    >
      <td>{$row['lrn']}</td>
      <td>{$row['lname']}</td>
      <td>{$row['fname']}</td>
      <td>{$row['gender']}</td>
      <td>{$row['age']}</td>
      <td>{$row['contactNo']}</td>
      <td><span style='background: #d4edda; color: #155724; padding: 4px 8px; border-radius: 3px; font-size: 12px; font-weight: 600;'>{$row['status']}</span></td>
    </tr>";
  }
}
?>
            </tbody>
          </table>
        </div>

        <!-- Improved details section with better layout -->
        <div class="details-section">
          <div class="details-title">Student Details</div>
          <div id="studentForm" class="form-rows" style="display: none;">
            <div class="form-row">
              <label>LRN</label>
              <input type="text" id="lrn" readonly>
            </div>
            <div class="form-row">
              <label>First Name</label>
              <input type="text" id="first_name" readonly>
            </div>
            <div class="form-row">
              <label>Middle Name</label>
              <input type="text" id="middle_name" readonly>
            </div>

            <div class="form-row">
              <label>Suffix Name</label>
              <input type="text" id="suffix_name" readonly>
            </div>
            <div class="form-row">
              <label>Gender</label>
              <input type="text" id="gender" readonly>
            </div>

            <div class="form-row">
              <label>Age</label>
              <input type="text" id="age" readonly>
            </div>
            <div class="form-row">
              <label>Birth Date</label>
              <input type="text" id="birth_date" readonly>
            </div>

            <div class="form-row">
              <label>Birth Place</label>
              <input type="text" id="birth_place" readonly>
            </div>
            <div class="form-row">
              <label>Address</label>
              <input type="text" id="address" readonly>
            </div>

            <div class="form-row">
              <label>Contact Number</label>
              <input type="text" id="contact_number" readonly>
            </div>
            <div class="form-row">
              <label>Religion</label>
              <input type="text" id="religion" readonly>
            </div>

            <div class="form-row">
              <label>Father's Name</label>
              <input type="text" id="father_name" readonly>
            </div>
            <div class="form-row">
              <label>Father's Occupation</label>
              <input type="text" id="father_occupation" readonly>
            </div>

            <div class="form-row">
              <label>Mother's Name</label>
              <input type="text" id="mother_name" readonly>
            </div>
            <div class="form-row">
              <label>Mother's Occupation</label>
              <input type="text" id="mother_occupation" readonly>
            </div>

            <div class="form-row">
              <label>Guardian</label>
              <input type="text" id="guardian" readonly>
            </div>
            <div class="form-row">
              <label>Year Graduated</label>
              <input type="text" id="year_graduated" readonly>
            </div>

            <div class="form-row">
              <label>General Average</label>
              <input type="text" id="general_average" readonly>
            </div>
            <div class="form-row col-span-2">
              <label>Last School Attended</label>
              <input type="text" id="last_school_attended" readonly>
            </div>

            <!-- Added button group with Edit and Print buttons -->
            <div class="button-group">
              <button class="edit-btn" type="button" onclick="editStudentInfo()">✏️ Edit in Students Page</button>
              <button class="print-btn" type="button" onclick="printStudentInfo()">🖨️ Print</button>
            </div>
          </div>

          <div id="noSelection" class="no-selection">Select a student from the table to view details</div>
        </div>
      </div>
    </div>
  </div>

  <!-- SF10-SHS Digital Form Print Container -->
  <div id="printContainer">
    <!-- PAGE 1 -->
    <div class="sf10-page">
      <div style="font-size: 8pt; text-align: right; position: absolute; right: 0.4in; top: 0.2in;">SF10-SHS</div>
      <div class="sf10-header">
        <img src="../DepED-Logo.png" class="deped-logo" alt="DepEd Logo">
        <div class="sf10-header-text">
          <h1>REPUBLIC OF THE PHILIPPINES</h1>
          <h1>DEPARTMENT OF EDUCATION</h1>
          <h2>SENIOR HIGH SCHOOL STUDENT PERMANENT RECORD</h2>
        </div>
        <img src="Lagro_High_School_logo.png" class="school-logo" alt="School Logo">
      </div>

      <div class="sf10-section-title">LEARNER'S INFORMATION</div>
      <table class="sf10-table sf10-info-table">
        <tr>
          <td width="10%">LAST NAME:</td>
          <td width="23%"><span class="sf10-underline" id="print-lname" style="width: 100%;"></span></td>
          <td width="10%">FIRST NAME:</td>
          <td width="23%"><span class="sf10-underline" id="print-fname" style="width: 100%;"></span></td>
          <td width="12%">MIDDLE NAME:</td>
          <td width="22%"><span class="sf10-underline" id="print-mname" style="width: 100%;"></span></td>
        </tr>
        <tr>
          <td>LRN:</td>
          <td><span class="sf10-underline" id="print-lrn" style="width: 100%;"></span></td>
          <td>Date of Birth (MM/DD/YYYY):</td>
          <td><span class="sf10-underline" id="print-bday" style="width: 100%;"></span></td>
          <td>Sex:</td>
          <td><span class="sf10-underline" id="print-sex" style="width: 40%;"></span> Date of SHS Admission (MM/DD/YYYY): <span class="sf10-underline" id="print-admission" style="width: 40%;"></span></td>
        </tr>
      </table>

      <div class="sf10-section-title" style="margin-top: 5px;">ELIGIBILITY FOR SHS ENROLMENT</div>
      <table class="sf10-table sf10-info-table">
        <tr>
          <td colspan="6" style="font-size: 7.5pt;">
            <label style="display: inline-block; margin-right: 15px;"><input type="checkbox"> High School Completer* Gen. Ave: <span class="sf10-underline" id="print-genave" style="min-width: 40px;"></span></label>
            <label style="display: inline-block;"><input type="checkbox" checked> Junior High School Completer Gen. Ave: <span class="sf10-underline" style="min-width: 40px;"></span></label>
          </td>
        </tr>
        <tr>
          <td width="18%">Date of Graduation/Completion (MM/DD/YYYY):</td>
          <td width="22%"><span class="sf10-underline" id="print-yeargrad" style="width: 100%;"></span></td>
          <td width="12%">Name of School:</td>
          <td width="48%" colspan="3"><span class="sf10-underline" id="print-lastschool" style="width: 100%;"></span></td>
        </tr>
        <tr>
          <td colspan="6">School Address: <span class="sf10-underline" style="width: 300px;">AUSTIN ST., FAIRVIEW PARK, QUEZON CITY</span></td>
        </tr>
        <tr>
          <td colspan="2">PEPT Passer** Rating: <span class="sf10-underline" id="print-pept" style="width: 80px;"></span></td>
          <td colspan="2">ALS A&amp;E Passer* Rating: <span class="sf10-underline" id="print-als" style="width: 80px;"></span></td>
          <td colspan="2">Others (Pls. Specify): <span class="sf10-underline" id="print-others" style="width: 100px;"></span></td>
        </tr>
        <tr>
          <td colspan="6">Date of Examination/Assessment (MM/DD/YYYY): <span class="sf10-underline" id="print-examdate" style="width: 250px;"></span></td>
        </tr>
        <tr>
          <td colspan="6">Name and Address of Community Learning Center: <span class="sf10-underline" id="print-community" style="width: 350px;"></span></td>
        </tr>
      </table>

      <!-- Grade 11 Scholastic Record -->
      <div class="sf10-scholastic-record">
        <div class="sf10-section-title">SCHOLASTIC RECORD</div>
        
        <!-- Sem 1 -->
        <div style="margin-top: 5px;">
          <div class="sf10-grid" style="grid-template-columns: 1.5fr 1fr 1fr 1fr 0.5fr;">
            <div>SCHOOL: <span class="sf10-underline" style="width: 120px;">LAGRO HIGH SCHOOL</span></div>
            <div>SCHOOL ID: <span class="sf10-underline" style="width: 60px;">300459</span></div>
            <div>GRADE LEVEL: <span class="sf10-underline" style="width: 30px;">11</span></div>
            <div>SY: <span class="sf10-underline" id="print-sy11" style="width: 60px;"></span></div>
            <div>SEM: <span class="sf10-underline" style="width: 30px;">1st</span></div>
          </div>
          <div style="margin-top: 2px;">TRACK/STRAND: <span class="sf10-underline" id="print-strand11-1" style="width: 200px;"></span> SECTION: <span class="sf10-underline" id="print-section11-1" style="width: 100px;"></span></div>

          <table class="sf10-grade-table">
            <thead>
              <tr>
                <th width="15%">Indicate if Subject is CORE, APPLIED, or SPECIALIZED</th>
                <th width="50%">SUBJECTS</th>
                <th width="10%">Quarter</th>
                <th width="10%">SEM FINAL GRADE</th>
                <th width="10%">ACTION TAKEN</th>
              </tr>
            </thead>
            <tbody id="grades-11-1"></tbody>
            <tfoot>
              <tr>
                <td colspan="3" style="text-align: right; font-weight: bold;">General Ave. for the Semester:</td>
                <td id="ave-11-1" style="font-weight: bold;"></td>
                <td></td>
              </tr>
            </tfoot>
          </table>
          
          <div style="font-size: 7.5pt; margin-top: 5px;">REMARKS: <span class="sf10-underline" style="width: 80%;"></span></div>
          <div class="sf10-footer">
            <div class="signature-box"><div class="signature-line">Signature of Adviser over Printed Name</div></div>
            <div class="signature-box"><div class="signature-line">Signature of Authorized Person over Printed Name, Designation</div></div>
            <div class="signature-box"><div class="signature-line">Date Checked (MM/DD/YYYY)</div></div>
          </div>

          <div class="sf10-remedial-section">
            <strong>REMEDIAL CLASSES</strong> Conducted from: <span class="sf10-underline" style="width: 80px;"></span> to: <span class="sf10-underline" style="width: 80px;"></span> SCHOOL: <span class="sf10-underline" style="width: 120px;"></span> SCHOOL ID: <span class="sf10-underline" style="width: 60px;"></span>
            <table class="sf10-grade-table" style="margin-top: 2px;">
              <thead>
                <tr>
                  <th width="15%">Type</th>
                  <th width="45%">SUBJECTS</th>
                  <th width="10%">SEM FINAL GRADE</th>
                  <th width="10%">REMEDIAL CLASS MARK</th>
                  <th width="10%">RECOMPUTED FINAL GRADE</th>
                  <th width="10%">ACTION TAKEN</th>
                </tr>
              </thead>
              <tbody><tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr></tbody>
            </table>
          </div>
        </div>

        <!-- Sem 2 -->
        <div style="margin-top: 15px;">
          <div class="sf10-grid" style="grid-template-columns: 1.5fr 1fr 1fr 1fr 0.5fr;">
            <div>SCHOOL: <span class="sf10-underline" style="width: 120px;">LAGRO HIGH SCHOOL</span></div>
            <div>SCHOOL ID: <span class="sf10-underline" style="width: 60px;">300459</span></div>
            <div>GRADE LEVEL: <span class="sf10-underline" style="width: 30px;">11</span></div>
            <div>SY: <span class="sf10-underline" id="print-sy11-2" style="width: 60px;"></span></div>
            <div>SEM: <span class="sf10-underline" style="width: 30px;">2nd</span></div>
          </div>
          <table class="sf10-grade-table">
            <thead>
              <tr>
                <th width="15%">Indicate if Subject is CORE, APPLIED, or SPECIALIZED</th>
                <th width="50%">SUBJECTS</th>
                <th width="10%">Quarter</th>
                <th width="10%">SEM FINAL GRADE</th>
                <th width="10%">ACTION TAKEN</th>
              </tr>
            </thead>
            <tbody id="grades-11-2"></tbody>
            <tfoot>
              <tr>
                <td colspan="3" style="text-align: right; font-weight: bold;">General Ave. for the Semester:</td>
                <td id="ave-11-2" style="font-weight: bold;"></td>
                <td></td>
              </tr>
            </tfoot>
          </table>
          <div style="font-size: 7.5pt; margin-top: 5px;">REMARKS: <span class="sf10-underline" style="width: 80%;"></span></div>
          <div class="sf10-footer">
            <div class="signature-box"><div class="signature-line">Signature of Adviser over Printed Name</div></div>
            <div class="signature-box"><div class="signature-line">Signature of Authorized Person over Printed Name, Designation</div></div>
            <div class="signature-box"><div class="signature-line">Date Checked (MM/DD/YYYY)</div></div>
          </div>
        </div>
      </div>
    </div><!-- PAGE 2 -->
    <div class="sf10-page">
      <div style="font-size: 8pt; text-align: left; position: absolute; left: 0.4in; top: 0.2in;">Page 2</div>
      <div style="font-size: 8pt; text-align: right; position: absolute; right: 0.4in; top: 0.2in;">SF10-SHS</div>
      
      <div class="sf10-scholastic-record" style="margin-top: 20px;">
        <!-- Grade 12 Sem 1 -->
        <div style="margin-top: 5px;">
          <div class="sf10-grid" style="grid-template-columns: 1.5fr 1fr 1fr 1fr 0.5fr;">
            <div>SCHOOL: <span class="sf10-underline" style="width: 120px;">LAGRO HIGH SCHOOL</span></div>
            <div>SCHOOL ID: <span class="sf10-underline" style="width: 60px;">300459</span></div>
            <div>GRADE LEVEL: <span class="sf10-underline" style="width: 30px;">12</span></div>
            <div>SY: <span class="sf10-underline" id="print-sy12" style="width: 60px;"></span></div>
            <div>SEM: <span class="sf10-underline" style="width: 30px;">1st</span></div>
          </div>
          <div style="margin-top: 2px;">TRACK/STRAND: <span class="sf10-underline" id="print-strand12-1" style="width: 200px;"></span> SECTION: <span class="sf10-underline" id="print-section12-1" style="width: 100px;"></span></div>
          <table class="sf10-grade-table">
            <thead>
              <tr>
                <th width="15%">Indicate if Subject is CORE, APPLIED, or SPECIALIZED</th>
                <th width="50%">SUBJECTS</th>
                <th width="10%">Quarter</th>
                <th width="10%">SEM FINAL GRADE</th>
                <th width="10%">ACTION TAKEN</th>
              </tr>
            </thead>
            <tbody id="grades-12-1"></tbody>
            <tfoot>
              <tr>
                <td colspan="3" style="text-align: right; font-weight: bold;">General Ave. for the Semester:</td>
                <td id="ave-12-1" style="font-weight: bold;"></td>
                <td></td>
              </tr>
            </tfoot>
          </table>
          <div style="font-size: 7.5pt; margin-top: 5px;">REMARKS: <span class="sf10-underline" style="width: 80%;"></span></div>
          <div class="sf10-footer">
            <div class="signature-box"><div class="signature-line">Signature of Adviser over Printed Name</div></div>
            <div class="signature-box"><div class="signature-line">Signature of Authorized Person over Printed Name, Designation</div></div>
            <div class="signature-box"><div class="signature-line">Date Checked (MM/DD/YYYY)</div></div>
          </div>
        </div>

        <!-- Grade 12 Sem 2 -->
        <div style="margin-top: 15px;">
          <div class="sf10-grid" style="grid-template-columns: 1.5fr 1fr 1fr 1fr 0.5fr;">
            <div>SCHOOL: <span class="sf10-underline" style="width: 120px;">LAGRO HIGH SCHOOL</span></div>
            <div>SCHOOL ID: <span class="sf10-underline" style="width: 60px;">300459</span></div>
            <div>GRADE LEVEL: <span class="sf10-underline" style="width: 30px;">12</span></div>
            <div>SY: <span class="sf10-underline" id="print-sy12-2" style="width: 60px;"></span></div>
            <div>SEM: <span class="sf10-underline" style="width: 30px;">2nd</span></div>
          </div>
          <table class="sf10-grade-table">
            <thead>
              <tr>
                <th width="15%">Indicate if Subject is CORE, APPLIED, or SPECIALIZED</th>
                <th width="50%">SUBJECTS</th>
                <th width="10%">Quarter</th>
                <th width="10%">SEM FINAL GRADE</th>
                <th width="10%">ACTION TAKEN</th>
              </tr>
            </thead>
            <tbody id="grades-12-2"></tbody>
            <tfoot>
              <tr>
                <td colspan="3" style="text-align: right; font-weight: bold;">General Ave. for the Semester:</td>
                <td id="ave-12-2" style="font-weight: bold;"></td>
                <td></td>
              </tr>
            </tfoot>
          </table>
          <div style="font-size: 7.5pt; margin-top: 5px;">REMARKS: <span class="sf10-underline" style="width: 80%;"></span></div>
          <div class="sf10-footer">
            <div class="signature-box"><div class="signature-line">Signature of Adviser over Printed Name</div></div>
            <div class="signature-box"><div class="signature-line">Signature of Authorized Person over Printed Name, Designation</div></div>
            <div class="signature-box"><div class="signature-line">Date Checked (MM/DD/YYYY)</div></div>
          </div>
        </div>

        <div style="margin-top: 15px; font-size: 8pt;">
          <div>Track/Strand Accomplished: <span class="sf10-underline" id="summary-strand" style="width: 250px;"></span> SHS General Average: <span class="sf10-underline" id="summary-genave" style="width: 60px;"></span></div>
          <div style="margin-top: 5px;">Awards/Honors Received: <span class="sf10-underline" id="summary-awards" style="width: 350px;"></span> Date of SHS Graduation (MM/DD/YYYY): <span class="sf10-underline" id="summary-grad-date" style="width: 100px;"></span></div>
          <div style="margin-top: 5px;">Certified by: <span class="sf10-underline" id="summary-certified" style="width: 200px;"></span></div>
          
          <div style="display: flex; justify-content: space-between; margin-top: 15px;">
            <div style="width: 60%;">
              <div class="signature-box" style="width: 100%;">
                <div class="signature-line">Signature of School Head over Printed Name</div>
              </div>
              <div style="margin-top: 10px;">Date: <span class="sf10-underline" style="width: 120px;"></span></div>
              <div class="sf10-note" style="margin-top: 15px;">
                <strong>NOTE:</strong> This permanent record or a photocopy of this permanent record that bears the seal of the school and the original signature in ink of the School Head shall be considered valid for all legal purposes. Any erasure or alteration made on this copy should be validated by the School Head.
              </div>
            </div>
            <div style="width: 35%; border: 1px solid black; height: 100px; display: flex; align-items: center; justify-content: center; font-size: 8pt; color: #999;">
              Place School Seal Here
            </div>
          </div>
          <div style="margin-top: 10px;">Date Issued (MM/DD/YYYY): <span class="sf10-underline" style="width: 100px;"></span></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Add Student Modal -->
  <div id="addModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <div class="modal-title">Add New Student</div>
        <span class="close" onclick="closeAddModal()">&times;</span>
      </div>

      <form id="addStudentForm" method="POST" class="form-rows">
        <div class="form-row"><label>LRN:</label><input type="text" name="lrn" required></div>
        <div class="form-row"><label>First Name:</label><input type="text" name="fname" required></div>

        <div class="form-row"><label>Last Name:</label><input type="text" name="lname" required></div>
        <div class="form-row"><label>Middle Name:</label><input type="text" name="mname" required></div>

        <div class="form-row"><label>Suffix Name:</label><input type="text" name="sname" required></div>
        <div class="form-row"><label>Gender:</label><input type="text" name="gender" required></div>

        <div class="form-row"><label>Age:</label><input type="number" name="age" required></div>
        <div class="form-row"><label>Birthday:</label><input type="date" name="bday" required></div>

        <div class="form-row"><label>Birth Place:</label><input type="text" name="bplace" required></div>
        <div class="form-row"><label>Address:</label><input type="text" name="addr" required></div>

        <div class="form-row"><label>Contact No.:</label><input type="text" name="contactNo" required></div>
        <div class="form-row"><label>Religion:</label><input type="text" name="religion" required></div>

        <div class="form-row"><label>Father's Name:</label><input type="text" name="fathersName" required></div>
        <div class="form-row"><label>Father's Occupation:</label><input type="text" name="fatherOccupation"></div>

        <div class="form-row"><label>Mother's Name:</label><input type="text" name="mothersName"></div>
        <div class="form-row"><label>Mother's Occupation:</label><input type="text" name="motherOccupation"></div>

        <div class="form-row"><label>Guardian:</label><input type="text" name="Grdn" required></div>
        <div class="form-row"><label>Year Graduated:</label><input type="text" name="yearGrad" required></div>

        <div class="form-row"><label>General Average:</label><input type="text" name="genAve" required></div>
        <div class="form-row col-span-2"><label>Last School Attended:</label><input type="text" name="lastSchoolAttanded" required></div>

        <div class="form-row col-span-2">
          <button type="submit" class="modal-action-btn">Add Student</button>
          <button type="button" class="modal-cancel-btn" onclick="closeAddModal()">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Update Student Modal -->
  <div id="updateModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <div class="modal-title">Update Student Information</div>
        <span class="close" onclick="closeUpdateModal()">&times;</span>
      </div>

      <form id="updateStudentForm" method="POST" class="form-rows" onsubmit="return validateUpdateForm()">
        <input type="hidden" id="update_student_id" name="update_student_id" value="">

        <div class="form-row"><label>LRN:</label><input type="text" id="update_lrn" name="update_lrn" required></div>
        <div class="form-row"><label>First Name:</label><input type="text" id="update_first_name" name="update_first_name" required></div>

        <div class="form-row"><label>Last Name:</label><input type="text" id="update_last_name" name="update_last_name" required></div>
        <div class="form-row"><label>Middle Name:</label><input type="text" id="update_middle_name" name="update_middle_name" required></div>

        <div class="form-row"><label>Suffix Name:</label><input type="text" id="update_suffix_name" name="update_suffix_name" required></div>
        <div class="form-row"><label>Gender:</label><input type="text" id="update_gender" name="update_gender" required></div>

        <div class="form-row"><label>Age:</label><input type="number" id="update_age" name="update_age" required></div>
        <div class="form-row"><label>Birth Date:</label><input type="date" id="update_bday" name="update_bday" required></div>

        <div class="form-row"><label>Birth Place:</label><input type="text" id="update_bplace" name="update_bplace" required></div>
        <div class="form-row"><label>Address:</label><input type="text" id="update_address" name="update_address" required></div>

        <div class="form-row"><label>Contact No.:</label><input type="text" id="update_contact_number" name="update_contact_number" required></div>
        <div class="form-row"><label>Religion:</label><input type="text" id="update_religion" name="update_religion" required></div>

        <div class="form-row"><label>Father's Name:</label><input type="text" id="update_fathersName" name="update_fathersName" required></div>
        <div class="form-row"><label>Father's Occupation:</label><input type="text" id="update_fatherOccupation" name="update_fatherOccupation" required></div>

        <div class="form-row"><label>Mother's Name:</label><input type="text" id="update_mothersName" name="update_mothersName" required></div>
        <div class="form-row"><label>Mother's Occupation:</label><input type="text" id="update_motherOccupation" name="update_motherOccupation" required></div>

        <div class="form-row"><label>Guardian:</label><input type="text" id="update_Grdn" name="update_Grdn" required></div>
        <div class="form-row"><label>Year Graduated:</label><input type="text" id="update_year_graduated" name="update_year_graduated" required></div>

        <div class="form-row"><label>General Average:</label><input type="text" id="update_general_average" name="update_general_average" required></div>
        <div class="form-row col-span-2"><label>Last School Attended:</label><input type="text" id="update_last_school_attended" name="update_last_school_attended" required></div>

        <div class="form-row col-span-2">
          <button type="submit" class="modal-action-btn">Update Student</button>
          <button type="button" class="modal-cancel-btn" onclick="closeUpdateModal()">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    let selectedRowData = null;

    function openAddModal() { document.getElementById('addModal').classList.add('show'); }
    function closeAddModal() { document.getElementById('addModal').classList.remove('show'); }
    document.querySelector('.add').addEventListener('click', openAddModal);
    document.getElementById('addModal').addEventListener('click', function(e){ if(e.target === this) closeAddModal(); });

    document.querySelectorAll('.studentTable tbody tr').forEach(function(row) {
      row.addEventListener('click', function() {
        document.querySelectorAll('.studentTable tbody tr').forEach(r => r.classList.remove('selected'));
        this.classList.add('selected');
        selectedRowData = this.dataset;

        document.getElementById('studentForm').style.display = 'grid';
        document.getElementById('noSelection').style.display = 'none';

        document.getElementById('lrn').value = this.dataset.lrn || '';
        document.getElementById('last_name').value = this.dataset.lname || '';
        document.getElementById('first_name').value = this.dataset.fname || '';
        document.getElementById('middle_name').value = this.dataset.mname || '';
        document.getElementById('suffix_name').value = this.dataset.sname || '';
        document.getElementById('gender').value = this.dataset.gender || '';
        document.getElementById('age').value = this.dataset.age || '';
        document.getElementById('address').value = this.dataset.addr || '';
        document.getElementById('contact_number').value = this.dataset.contactno || '';
        document.getElementById('religion').value = this.dataset.religion || '';
        document.getElementById('year_graduated').value = this.dataset.yeargrad || '';
        document.getElementById('last_school_attended').value = this.dataset.lastschoolattanded || '';
        document.getElementById('general_average').value = this.dataset.genave || '';
        document.getElementById('father_name').value = this.dataset.fathersname || '';
        document.getElementById('father_occupation').value = this.dataset.fatheroccupation || '';
        document.getElementById('mother_name').value = this.dataset.mothersname || '';
        document.getElementById('mother_occupation').value = this.dataset.motheroccupation || '';
        document.getElementById('guardian').value = this.dataset.grdn || '';
        document.getElementById('birth_date').value = this.dataset.bday || '';
        document.getElementById('birth_place').value = this.dataset.bplace || '';
      });
    });

    function validateUpdateForm() {
      const studentId = document.getElementById('update_student_id').value;
      if (!studentId || studentId === '') {
        alert('Error: Student ID not found. Please select a student and try again.');
        return false;
      }
      return true;
    }

    function openUpdateModal() {
      if (!selectedRowData) { alert('Please select a student row first.'); return; }
      
      const studentId = selectedRowData.id || '';
      if (!studentId) {
        alert('Error: Could not retrieve student ID. Please try again.');
        return;
      }

      document.getElementById('update_student_id').value = studentId;
      document.getElementById('update_lrn').value = selectedRowData.lrn || '';
      document.getElementById('update_first_name').value = selectedRowData.fname || '';
      document.getElementById('update_last_name').value = selectedRowData.lname || '';
      document.getElementById('update_middle_name').value = selectedRowData.mname || '';
      document.getElementById('update_suffix_name').value = selectedRowData.sname || '';
      document.getElementById('update_gender').value = selectedRowData.gender || '';
      document.getElementById('update_age').value = selectedRowData.age || '';
      document.getElementById('update_address').value = selectedRowData.addr || '';
      document.getElementById('update_contact_number').value = selectedRowData.contactno || '';
      document.getElementById('update_religion').value = selectedRowData.religion || '';
      document.getElementById('update_year_graduated').value = selectedRowData.yeargrad || '';
      document.getElementById('update_last_school_attended').value = selectedRowData.lastschoolattanded || '';
      document.getElementById('update_general_average').value = selectedRowData.genave || '';
      document.getElementById('update_fathersName').value = selectedRowData.fathersname || '';
      document.getElementById('update_fatherOccupation').value = selectedRowData.fatheroccupation || '';
      document.getElementById('update_mothersName').value = selectedRowData.mothersname || '';
      document.getElementById('update_motherOccupation').value = selectedRowData.motheroccupation || '';
      document.getElementById('update_Grdn').value = selectedRowData.grdn || '';
      document.getElementById('update_bday').value = selectedRowData.bday || '';
      document.getElementById('update_bplace').value = selectedRowData.bplace || '';
      document.getElementById('updateModal').classList.add('show');
    }
    function closeUpdateModal() { document.getElementById('updateModal').classList.remove('show'); }

    document.querySelector('.update').addEventListener('click', openUpdateModal);
    document.getElementById('updateModal').addEventListener('click', function(e){ if(e.target === this) closeUpdateModal(); });

    function editStudentInfo() {
      if (!selectedRowData) { alert('Please select a student first.'); return; }
      window.location.href = 'students.php?edit=' + selectedRowData.id;
    }

    function printStudentInfo() {
      console.log('printStudentInfo called');
      if (!selectedRowData) {
        alert('Please select a student first.');
        return;
      }

      // Helper to set text in print container
      const setPrintText = (id, value) => {
        const el = document.getElementById(id);
        if (el) el.textContent = value || '-';
      };

      const student_id = selectedRowData.id;
      const strand = selectedRowData.class || selectedRowData.strand || '-';
      
      console.log('Printing for student ID:', student_id);

      // Fill Basic Learner Info
      setPrintText('print-lrn', selectedRowData.lrn);
      setPrintText('print-fname', selectedRowData.fname);
      setPrintText('print-mname', selectedRowData.mname);
      setPrintText('print-lname', selectedRowData.lname);
      setPrintText('print-bday', selectedRowData.bday);
      setPrintText('print-sex', selectedRowData.gender);
      setPrintText('print-admission', selectedRowData.shsAdmission || '-');
      setPrintText('print-section11-1', selectedRowData.section || '-');
      setPrintText('print-section12-1', selectedRowData.section || '-');
      setPrintText('print-genave', selectedRowData.genave);
      setPrintText('print-yeargrad', selectedRowData.yeargrad);
      setPrintText('print-lastschool', selectedRowData.lastschoolattanded);
      setPrintText('print-pept', selectedRowData.peptRating || '-');
      setPrintText('print-als', selectedRowData.alsRating || '-');
      setPrintText('print-others', selectedRowData.others || '-');
      setPrintText('print-examdate', selectedRowData.examDate || selectedRowData.exam_date || '-');
      setPrintText('print-community', selectedRowData.communityCenter || selectedRowData.community_center || '-');

      ['print-strand11-1', 'print-strand12-1', 'summary-strand'].forEach(id => setPrintText(id, strand));

      // Fetch all grades
      Promise.all([
        fetch(`api/get_student_grades.php?student_id=${student_id}&quarter=1`).then(r => r.json()),
        fetch(`api/get_student_grades.php?student_id=${student_id}&quarter=2`).then(r => r.json()),
        fetch(`api/get_student_grades.php?student_id=${student_id}&quarter=3`).then(r => r.json()),
        fetch(`api/get_student_grades.php?student_id=${student_id}&quarter=4`).then(r => r.json())
      ]).then(results => {
        const [q1, q2, q3, q4] = results;

        const populateSemester = (tbodyId, aveId, data1, data2) => {
          const tbody = document.getElementById(tbodyId);
          if (!tbody) return null;
          tbody.innerHTML = '';
          const subjectsMap = {};
          
          if (data1.success && data1.data && data1.data.subjects) {
            data1.data.subjects.forEach(s => subjectsMap[s.subject] = { name: s.subject, gA: s.grade, gB: null });
          }
          if (data2.success && data2.data && data2.data.subjects) {
            data2.data.subjects.forEach(s => {
              if (subjectsMap[s.subject]) subjectsMap[s.subject].gB = s.grade;
              else subjectsMap[s.subject] = { name: s.subject, gA: null, gB: s.grade };
            });
          }

          const subjects = Object.values(subjectsMap);
          let semTotal = 0, semCount = 0;
          
          if (subjects.length > 0) {
            subjects.forEach(s => {
              const gA = s.gA !== null ? parseFloat(s.gA) : null;
              const gB = s.gB !== null ? parseFloat(s.gB) : null;
              let final = (gA !== null && gB !== null) ? (gA + gB) / 2 : (gA !== null ? gA : gB);
              if (final !== null) { semTotal += final; semCount++; }
              tbody.innerHTML += `<tr><td>Core</td><td style="text-align: left;">${s.name}</td><td>Q1/3</td><td>${final !== null ? final.toFixed(0) : ''}</td><td>${final >= 75 ? 'PASSED' : (final !== null ? 'FAILED' : '')}</td></tr>`;
            });
            const ave = semCount > 0 ? (semTotal / semCount).toFixed(2) : '-';
            document.getElementById(aveId).textContent = ave;
            return semCount > 0 ? parseFloat(ave) : null;
          } else {
            for (let i = 0; i < 8; i++) tbody.innerHTML += '<tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>';
            document.getElementById(aveId).textContent = '-';
            return null;
          }
        };

        const currentGradeLevel = parseInt(selectedRowData.grade_level) || 11;
        let finalGenAve = null;

        if (currentGradeLevel === 11) {
          const ave1 = populateSemester('grades-11-1', 'ave-11-1', q1, q2);
          const ave2 = populateSemester('grades-11-2', 'ave-11-2', q3, q4);
          populateSemester('grades-12-1', 'ave-12-1', {success: false}, {success: false});
          populateSemester('grades-12-2', 'ave-12-2', {success: false}, {success: false});
          setPrintText('print-sy11', '2023-2024');
          setPrintText('print-sy11-2', '2023-2024');
          if (ave1 && ave2) finalGenAve = (ave1 + ave2) / 2;
          else finalGenAve = ave1 || ave2;
        } else {
          populateSemester('grades-11-1', 'ave-11-1', {success: false}, {success: false});
          populateSemester('grades-11-2', 'ave-11-2', {success: false}, {success: false});
          const ave1 = populateSemester('grades-12-1', 'ave-12-1', q1, q2);
          const ave2 = populateSemester('grades-12-2', 'ave-12-2', q3, q4);
          setPrintText('print-sy12', '2024-2025');
          setPrintText('print-sy12-2', '2024-2025');
          if (ave1 && ave2) finalGenAve = (ave1 + ave2) / 2;
          else finalGenAve = ave1 || ave2;
        }

        if (finalGenAve) setPrintText('summary-genave', finalGenAve.toFixed(2));

        const pc = document.getElementById('printContainer');
        pc.style.display = 'block';
        setTimeout(() => {
          window.print();
          pc.style.display = 'none';
        }, 500);
      }).catch(err => {
        console.error('Print Error:', err);
        alert('An error occurred while preparing the print page. Please try again.');
      });
    }





    function searchStudents() {
      const searchField = document.getElementById('searchField').value;
      const searchInput = document.getElementById('searchInput').value.toLowerCase();
      const rows = document.querySelectorAll('.studentTable tbody tr');

      rows.forEach(row => {
        let cellValue = '';
        if (searchField === 'lrn') cellValue = row.dataset.lrn;
        else if (searchField === 'fname') cellValue = row.dataset.fname;
        else if (searchField === 'lname') cellValue = row.dataset.lname;
        else if (searchField === 'contactNo') cellValue = row.dataset.contactno;

        if (cellValue.toLowerCase().includes(searchInput)) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    }

    document.querySelector('.refresh').addEventListener('click', function() { window.location.reload(); });

    // also bind print button in case inline handler fails
    const printBtnEl = document.querySelector('.print-btn');
    if (printBtnEl) {
      printBtnEl.addEventListener('click', printStudentInfo);
    }

    // Initialize
    document.getElementById('studentForm').style.display = 'none';
  </script>
</body>
</html>
