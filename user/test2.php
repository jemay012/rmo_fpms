<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Research Website</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h2 {
            color: #2c3e50;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }
        .modal-content {
            background-color: white;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 40%;
            border-radius: 8px;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .form-group input[type="checkbox"], .form-group input[type="radio"] {
            margin-right: 10px;
        }
        .roles {
            display: flex;
            gap: 20px;
        }
        .modal-footer {
            text-align: right;
        }
        button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            background-color: #3498db;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>

    <div class="section">
        <h2>Professional Activities</h2>
        
        <!-- Consulting and Advisory Roles Section -->
        <h3>Consulting and Advisory Roles</h3>
        <ul>
            <li>Name of Institution/Industry/Partner 1</li>
            <li>Name of Institution/Industry/Partner 2</li>
            <li>Name of Institution/Industry/Partner 3</li>
        </ul>
    </div>

    <div class="section">
        <h3>Journal Publication Roles</h3>
        
        <!-- Trigger Modal Button -->
        <button id="openModal">Add Journal Publication Role</button>
        
        <!-- Modal -->
        <div id="myModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <h3>Add Journal Publication Role</h3>
                
                <!-- Journal Publication Form Inside Modal -->
                <div class="form-group">
                    <label>Journal Name</label>
                    <input type="text" id="journalName" placeholder="Enter journal name" style="width:100%; padding:8px;">
                </div>

                <!-- Type -->
                <div class="form-group">
                    <label>Type (check one)</label>
                    <input type="radio" name="journal-type" value="local"> Local/Regional<br>
                    <input type="radio" name="journal-type" value="national"> National<br>
                    <input type="radio" name="journal-type" value="international"> International
                </div>

                <!-- Roles -->
                <div class="form-group">
                    <label>Role (check all that apply)</label>
                    <input type="checkbox" name="journal-role" value="editor-in-chief"> Editor-in-Chief<br>
                    <input type="checkbox" name="journal-role" value="editorial-board"> Editorial Board Member<br>
                    <input type="checkbox" name="journal-role" value="associate-editor"> Associate Editor<br>
                    <input type="checkbox" name="journal-role" value="managing-editor"> Managing Editor<br>
                    <input type="checkbox" name="journal-role" value="editor"> Editor<br>
                    <input type="checkbox" name="journal-role" value="reviewer"> Reviewer
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="submit">Save</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Get modal element
        var modal = document.getElementById("myModal");

        // Get the button that opens the modal
        var btn = document.getElementById("openModal");

        // Get the <span> element that closes the modal
        var span = document.getElementsByClassName("close")[0];

        // When the user clicks the button, open the modal 
        btn.onclick = function() {
            modal.style.display = "block";
        }

        // When the user clicks on <span> (x), close the modal
        span.onclick = function() {
            modal.style.display = "none";
        }

        // When the user clicks anywhere outside of the modal, close it
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>

</body>
</html>