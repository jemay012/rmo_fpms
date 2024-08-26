<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collecting data from the form
    $doctorates = isset($_POST['doctorates']) ? $_POST['doctorates'] : [];
    $masters = isset($_POST['masters']) ? $_POST['masters'] : [];
    $undergraduates = isset($_POST['undergraduates']) ? $_POST['undergraduates'] : [];
    $certifications = isset($_POST['certifications']) ? $_POST['certifications'] : [];

    // Displaying the collected data
    echo "<h1>Academic Background Information</h1>";

    echo "<h2>Doctorate Degrees</h2>";
    if (count($doctorates) > 0) {
        foreach ($doctorates as $doctorate) {
            $degree = isset($doctorate['degree']) ? htmlspecialchars($doctorate['degree']) : 'N/A';
            $institution = isset($doctorate['institution']) ? htmlspecialchars($doctorate['institution']) : 'N/A';
            echo "<p>Degree: " . $degree . "<br>";
            echo "Institution: " . $institution . "</p>";
        }
    } else {
        echo "<p>No doctorate degrees entered.</p>";
    }

    echo "<h2>Master's Degrees</h2>";
    if (count($masters) > 0) {
        foreach ($masters as $master) {
            $degree = isset($master['degree']) ? htmlspecialchars($master['degree']) : 'N/A';
            $institution = isset($master['institution']) ? htmlspecialchars($master['institution']) : 'N/A';
            echo "<p>Degree: " . $degree . "<br>";
            echo "Institution: " . $institution . "</p>";
        }
    } else {
        echo "<p>No master's degrees entered.</p>";
    }

    echo "<h2>Undergraduate Degrees</h2>";
    if (count($undergraduates) > 0) {
        foreach ($undergraduates as $undergraduate) {
            $degree = isset($undergraduate['degree']) ? htmlspecialchars($undergraduate['degree']) : 'N/A';
            $institution = isset($undergraduate['institution']) ? htmlspecialchars($undergraduate['institution']) : 'N/A';
            $specialization = isset($undergraduate['specialization']) ? htmlspecialchars($undergraduate['specialization']) : 'N/A';
            echo "<p>Degree: " . $degree . "<br>";
            echo "Institution: " . $institution . "<br>";
            echo "Specialization: " . $specialization . "</p>";
        }
    } else {
        echo "<p>No undergraduate degrees entered.</p>";
    }

    echo "<h2>Professional Certifications/Licenses</h2>";
    if (count($certifications) > 0) {
        echo "<ul>";
        foreach ($certifications as $certification) {
            echo "<li>" . htmlspecialchars($certification) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No certifications or licenses entered.</p>";
    }
} else {
    echo "<p>Invalid request method.</p>";
}
?>
