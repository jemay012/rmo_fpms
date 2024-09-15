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
            padding: 0;
        }
        .section {
            margin-bottom: 30px;
        }
        h2 {
            color: #2c3e50;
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
        .form-group select {
            padding: 8px;
            width: 100%;
        }
        .roles {
            display: flex;
            gap: 20px;
            margin-bottom: 10px;
        }
        .roles div {
            flex: 1;
        }
        .journal-name {
            font-weight: bold;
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
        <!-- Journal Publication Roles Section -->
        <h3>Journal Publication Roles</h3>
        
        <!-- Journal 1 -->
        <div class="form-group">
            <span class="journal-name">Name of journal publication 1</span>
            <div class="roles">
                <!-- Journal Type -->
                <div>
                    <label>Type (check one)</label>
                    <input type="radio" name="journal1-type" value="local"> Local/Regional<br>
                    <input type="radio" name="journal1-type" value="national"> National<br>
                    <input type="radio" name="journal1-type" value="international"> International
                </div>
                <!-- Roles -->
                <div>
                    <label>Role (check all that apply)</label>
                    <input type="checkbox" name="journal1-role" value="editor-in-chief"> Editor-in-Chief<br>
                    <input type="checkbox" name="journal1-role" value="editorial-board"> Editorial Board Member<br>
                    <input type="checkbox" name="journal1-role" value="associate-editor"> Associate Editor<br>
                    <input type="checkbox" name="journal1-role" value="managing-editor"> Managing Editor<br>
                    <input type="checkbox" name="journal1-role" value="editor"> Editor<br>
                    <input type="checkbox" name="journal1-role" value="reviewer"> Reviewer
                </div>
            </div>
        </div>

        <!-- Journal 2 -->
        <div class="form-group">
            <span class="journal-name">Name of journal publication 2</span>
            <div class="roles">
                <div>
                    <label>Type (check one)</label>
                    <input type="radio" name="journal2-type" value="local"> Local/Regional<br>
                    <input type="radio" name="journal2-type" value="national"> National<br>
                    <input type="radio" name="journal2-type" value="international"> International
                </div>
                <div>
                    <label>Role (check all that apply)</label>
                    <input type="checkbox" name="journal2-role" value="editor-in-chief"> Editor-in-Chief<br>
                    <input type="checkbox" name="journal2-role" value="editorial-board"> Editorial Board Member<br>
                    <input type="checkbox" name="journal2-role" value="associate-editor"> Associate Editor<br>
                    <input type="checkbox" name="journal2-role" value="managing-editor"> Managing Editor<br>
                    <input type="checkbox" name="journal2-role" value="editor"> Editor<br>
                    <input type="checkbox" name="journal2-role" value="reviewer"> Reviewer
                </div>
            </div>
        </div>

        <!-- Journal 3 -->
        <div class="form-group">
            <span class="journal-name">Name of journal publication 3</span>
            <div class="roles">
                <div>
                    <label>Type (check one)</label>
                    <input type="radio" name="journal3-type" value="local"> Local/Regional<br>
                    <input type="radio" name="journal3-type" value="national"> National<br>
                    <input type="radio" name="journal3-type" value="international"> International
                </div>
                <div>
                    <label>Role (check all that apply)</label>
                    <input type="checkbox" name="journal3-role" value="editor-in-chief"> Editor-in-Chief<br>
                    <input type="checkbox" name="journal3-role" value="editorial-board"> Editorial Board Member<br>
                    <input type="checkbox" name="journal3-role" value="associate-editor"> Associate Editor<br>
                    <input type="checkbox" name="journal3-role" value="managing-editor"> Managing Editor<br>
                    <input type="checkbox" name="journal3-role" value="editor"> Editor<br>
                    <input type="checkbox" name="journal3-role" value="reviewer"> Reviewer
                </div>
            </div>
        </div>
    </div>

</body>
</html>