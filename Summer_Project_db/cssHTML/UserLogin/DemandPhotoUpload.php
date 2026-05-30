<?php
// include("SummerProject_Menu.php");
include("menu.php");
?>
 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demand Photo Insert Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .form-container {
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            width: 100%;
            max-width: 900px;
        }
        .form-container h2 {
            margin-bottom: 20px;
            color: #333;
            text-align: center;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px; /* Gap between grid items */
        }
        .form-grid input[type="text"],
        .form-grid input[type="submit"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box; /* Ensure padding and border are included in the element's total width and height */
        }
        .form-grid input[type="file"] {
            display: none; /* Hide the default file input */
        }
        .custom-file-label {
            padding: 10px 15px;
            border: 2px dashed #060606;
            color: #5cb85c;
            background-color: #f9f9f9;
            /* grid-column: span 3; Make the custom label span all columns */
            cursor: pointer;
            text-align: center;
            border-radius: 5px;
            width: 250px;
        }
        .form-grid input[type="submit"] {
            background-color: #353735;
            color: #fff;
            border: none;
            cursor: pointer;
            grid-column: span 3; /* Make the submit button span all columns */
        }
        .form-grid input[type="submit"]:hover {
            background-color: #4cae4c;
        }
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .custom-file-label,
            .form-grid input[type="submit"] {
                grid-column: span 2; /* Make the custom label and submit button span all columns */
            }
        }
        @media (max-width: 480px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            .custom-file-label,
            .form-grid input[type="submit"] {
                grid-column: span 1; /* Make the custom label and submit button span all columns */
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Demand Photo Insert Form</h2>
        <form action="DemandPhotoInsert.php" method="post" enctype="multipart/form-data" class="form-grid">
            <input type="text" name="Name" placeholder="Vacancy Name" required>
            <input type="text" name="Country" placeholder="Country Name" required>
            <input type="text" name="CompanyName" placeholder="Company Name" required>
            <input type="text" name="Male" placeholder="Male Number" required>
            <input type="text" name="Female" placeholder="Female Number" required>
            <input type="text" name="Fcurrency" placeholder="Salary in Abroad" required>
            <input type="text" name="NRS" placeholder="Salary in Nepal" required>
            <input type="text" name="OverTime" placeholder="OverTime" required>
            <input type="text" name="WorkingHRS" placeholder="Working Hours" required>
            <input type="text" name="WOrkingDays" placeholder="Working Days" required>
            <input type="text" name="Annualleave" placeholder="Annual Leave" required>
            <input type="text" name="Food" placeholder="Food" required>
            <input type="text" name="Accomodation" placeholder="Accommodation" required>
            <input type="text" name="Duration" placeholder="Duration" required>
            <input type="file" name="photo" id="photo" required>
            <label for="photo" class="custom-file-label">Choose a photo</label>
            <input type="submit" name="submit" value="Submit">
        </form>
    </div>
    <script>
        document.querySelector('.custom-file-label').addEventListe
