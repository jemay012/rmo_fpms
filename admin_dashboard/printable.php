<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Printable Personal Data Sheet</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 10px; /* Reduced top margin */
            font-size: 14px;
            color: #333;
            line-height: 1.5;
        }
        h1 {
            text-align: center;
            font-size: 28px;
            margin-bottom: 20px; /* Adjusted bottom margin */
            border-bottom: 2px solid #870000; /* Dark Red */
            padding-bottom: 10px;
            color: #870000; /* Dark Red */
        }
        h2 {
            font-size: 22px;
            margin-top: 20px; /* Reduced top margin */
            margin-bottom: 10px;
            color: #a60212; /* Medium Red */
            border-bottom: 1px solid #a60212; /* Medium Red */
            padding-bottom: 5px;
        }
        .label {
            font-weight: bold;
            margin-top: 10px; /* Reduced top margin */
        }
        .input {
            border-bottom: 1px solid #ccc;
            padding: 5px 0;
            margin-bottom: 10px;
        }
        .section {
            margin-bottom: 20px;
        }
        .print-button {
            margin-top: 20px;
            padding: 10px 20px;
            border: none;
            background-color: #f5ab29; /* Gold */
            color: white;
            cursor: pointer;
            font-size: 16px;
            border-radius: 5px;
        }
        .print-button:hover {
            background-color: #e59400; /* Darker Gold on hover */
        }
        @media print {
            .print-button {
                display: none;
            }
            body {
                margin: 0;
                padding: 20px;
                font-size: 12px;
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

<h1>Profile Summary</h1>

<!-- Personal Information -->
<div class="section">
    <h2>Personal Information</h2>
    <p class="label">Name:</p>
    <p class="input">______________________</p>
    <p class="label">Academic Rank:</p>
    <p class="input">______________________</p>
    <p class="label">College/Campus:</p>
    <p class="input">______________________</p>
</div>

<!-- Academic Background -->
<div class="section">
    <h2>Academic Background</h2>
    <p class="label">Doctorate:</p>
    <p class="input">Title of Degree Course: ______________________</p>
    <p class="input">Name of University: ______________________</p>

    <p class="label">Master’s Degree:</p>
    <p class="input">Title of Degree Course: ______________________</p>
    <p class="input">Name of University: ______________________</p>
</div>

<!-- Research Areas of Expertise -->
<div class="section">
    <h2>Research Areas of Expertise</h2>
    <p>Division I: Culture, Heritage, Architecture, Arts, Design, and Tourism</p>
    <p>Division II: Pure and Applied Science, Environment, and Agriculture</p>
    <p>Division III: Education, Language, Social Science, and Humanities</p>
    <p>Division IV: Health Science and Wellness</p>
    <p>Division V: Business and Public Governance</p>
    <p>Division VI: Artificial Intelligence, Digital Technology, and Innovation</p>
    <p>Division VII: Engineering and Industrial Technology</p>
</div>

<!-- Optional Print Button -->
<button class="print-button" onclick="window.print()">Print Form</button>

</body>
</html>
