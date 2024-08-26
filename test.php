<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Background Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            font-size: 24px;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin: 10px 0 5px;
        }
        input[type="text"], input[type="submit"], button {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        .remove-button {
            background-color: #f44336;
            color: white;
            border: none;
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 4px;
        }
        .remove-button:hover {
            background-color: #d32f2f;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Academic Background Form</h1>
        <form action="process_form.php" method="POST">
            <fieldset>
                <legend>Doctorate Degrees</legend>
                <div id="doctorate-container">
                    <div class="degree-field">
                        <label for="doctorate_degree1">Degree:</label>
                        <input type="text" id="doctorate_degree1" name="doctorates[0][degree]" placeholder="Enter degree">
                        <label for="doctorate_institution1">Institution:</label>
                        <input type="text" id="doctorate_institution1" name="doctorates[0][institution]" placeholder="Enter institution">
                        <button type="button" class="remove-button" onclick="removeDegree(this, 'doctorate-container')">Remove</button>
                    </div>
                </div>
                <button type="button" onclick="addDegree('doctorate-container')">Add More Doctorate Degrees</button>
            </fieldset>

            <fieldset>
                <legend>Master's Degrees</legend>
                <div id="masters-container">
                    <div class="degree-field">
                        <label for="masters_degree1">Degree:</label>
                        <input type="text" id="masters_degree1" name="masters[0][degree]" placeholder="Enter degree">
                        <label for="masters_institution1">Institution:</label>
                        <input type="text" id="masters_institution1" name="masters[0][institution]" placeholder="Enter institution">
                        <button type="button" class="remove-button" onclick="removeDegree(this, 'masters-container')">Remove</button>
                    </div>
                </div>
                <button type="button" onclick="addDegree('masters-container')">Add More Master's Degrees</button>
            </fieldset>

            <fieldset>
                <legend>Undergraduate Degrees</legend>
                <div id="undergraduate-container">
                    <div class="degree-field">
                        <label for="undergraduate_degree1">Degree:</label>
                        <input type="text" id="undergraduate_degree1" name="undergraduates[0][degree]" placeholder="Enter degree">
                        <label for="undergraduate_institution1">Institution:</label>
                        <input type="text" id="undergraduate_institution1" name="undergraduates[0][institution]" placeholder="Enter institution">
                        <label for="specialization1">Specialization:</label>
                        <input type="text" id="specialization1" name="undergraduates[0][specialization]" placeholder="Enter specialization">
                        <button type="button" class="remove-button" onclick="removeDegree(this, 'undergraduate-container')">Remove</button>
                    </div>
                </div>
                <button type="button" onclick="addDegree('undergraduate-container')">Add More Undergraduate Degrees</button>
            </fieldset>

            <fieldset>
                <legend>Professional Certifications/Licenses</legend>
                <div id="certifications-container">
                    <div class="certification-field">
                        <label for="certification1">Certification/License:</label>
                        <input type="text" id="certification1" name="certifications[0]" placeholder="Enter certification/license">
                        <button type="button" class="remove-button" onclick="removeCertification(this)">Remove</button>
                    </div>
                </div>
                <button type="button" onclick="addCertification()">Add More Certifications</button>
            </fieldset>

            <input type="submit" value="Submit">
        </form>
    </div>

    <script>
        let degreeCount = {
            doctorate: 1,
            masters: 1,
            undergraduate: 1
        };
        let certificationCount = 1;

        function addDegree(containerId) {
            degreeCount[containerId.split('-')[0]]++;
            const container = document.getElementById(containerId);
            const newField = document.createElement('div');
            newField.classList.add('degree-field');
            const index = degreeCount[containerId.split('-')[0]] - 1;  // Zero-based index
            newField.innerHTML = `
                <label for="${containerId}_degree${index}">Degree:</label>
                <input type="text" id="${containerId}_degree${index}" name="${containerId.split('-')[0]}s[${index}][degree]" placeholder="Enter degree">
                <label for="${containerId}_institution${index}">Institution:</label>
                <input type="text" id="${containerId}_institution${index}" name="${containerId.split('-')[0]}s[${index}][institution]" placeholder="Enter institution">
                ${containerId === 'undergraduate-container' ? `<label for="${containerId}_specialization${index}">Specialization:</label>
                <input type="text" id="${containerId}_specialization${index}" name="${containerId.split('-')[0]}s[${index}][specialization]" placeholder="Enter specialization">` : ''}
                <button type="button" class="remove-button" onclick="removeDegree(this, '${containerId}')">Remove</button>
            `;
            container.appendChild(newField);
        }

        function removeDegree(button, containerId) {
            const field = button.parentElement;
            field.remove();
        }

        function addCertification() {
            certificationCount++;
            const container = document.getElementById('certifications-container');
            const newField = document.createElement('div');
            newField.classList.add('certification-field');
            newField.innerHTML = `
                <label for="certification${certificationCount}">Certification/License:</label>
                <input type="text" id="certification${certificationCount}" name="certifications[${certificationCount - 1}]" placeholder="Enter certification/license">
                <button type="button" class="remove-button" onclick="removeCertification(this)">Remove</button>
            `;
            container.appendChild(newField);
        }

        function removeCertification(button) {
            const field = button.parentElement;
            field.remove();
        }
    </script>
</body>
</html>
