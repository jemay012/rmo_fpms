<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Printable Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 14px;
            color: #333;
        }
        h1 {
            text-align: center;
            font-size: 24px;
            margin-bottom: 20px;
        }
        h2 {
            font-size: 20px;
            margin-top: 30px;
            margin-bottom: 10px;
        }
        p {
            margin: 5px 0;
        }
        .label {
            font-weight: bold;
        }
        .print-button {
            margin-top: 20px;
            padding: 10px 20px;
            border: none;
            background-color: #007BFF;
            color: white;
            cursor: pointer;
        }
        .print-button:hover {
            background-color: #0056b3;
        }
        @media print {
            .print-button {
                display: none;
            }
        }
    </style>
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</head>
<body>

<h1>Personal Information Form</h1>

<!-- Personal Information -->
<h2>Personal Information</h2>
<p class="label">Name:</p>
<p>______________________</p>
<p class="label">Academic Rank:</p>
<p>______________________</p>
<p class="label">College/Campus:</p>
<p>______________________</p>

<!-- Academic Background -->
<h2>Academic Background</h2>
<p class="label">Doctorate:</p>
<p>Title of Degree Course: ______________________</p>
<p>Name of University: ______________________</p>

<p class="label">Master’s Degree:</p>
<p>Title of Degree Course: ______________________</p>
<p>Name of University: ______________________</p>

<!-- Research Areas of Expertise -->
<h2>Research Areas of Expertise</h2>
<p>Division I: Culture, Heritage, Architecture, Arts, Design, and Tourism</p>
<p>Division II: Pure and Applied Science, Environment, and Agriculture</p>
<p>Division III: Education, Language, Social Science, and Humanities</p>
<p>Division IV: Health Science and Wellness</p>
<p>Division V: Business and Public Governance</p>
<p>Division VI: Artificial Intelligence, Digital Technology, and Innovation</p>
<p>Division VII: Engineering and Industrial Technology</p>

<!-- Professional Certifications, Publications, and more sections here -->

<!-- Optional Print Button -->
<button class="print-button" onclick="window.print()">Print Form</button>

</body>
</html>
