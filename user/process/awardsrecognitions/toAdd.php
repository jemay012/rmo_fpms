<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
session_start();

// Database connection
require $_SERVER['DOCUMENT_ROOT'] . "/rmo_fpms/database/connection.php";
$faculty_uid = $_SESSION['faculty_uid'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and retrieve the form inputs
    $titleOfAward = htmlspecialchars(trim($_POST['titleOfAward']), ENT_QUOTES, 'UTF-8');
    $awardType = htmlspecialchars(trim($_POST['awardType']), ENT_QUOTES, 'UTF-8');
    $organizer = htmlspecialchars(trim($_POST['organizer']), ENT_QUOTES, 'UTF-8');
    $yearReceived = filter_input(INPUT_POST, 'yearReceived', FILTER_SANITIZE_NUMBER_INT);

    // Basic validation (server-side)
    if (!empty($titleOfAward) && !empty($awardType) && !empty($organizer) && !empty($yearReceived)) {
        try {
            // Prepare an insert statement
            $sql = "INSERT INTO faculty_awardsrecognitions (award_title, award_type, organizerConferringBody, year_received, faculty_uid) 
                    VALUES (:title, :type, :organizer, :year_received, :faculty_uid)";
            $stmt = $conn->prepare($sql);

            // Bind the values safely
            $stmt->bindParam(':title', $titleOfAward, PDO::PARAM_STR);
            $stmt->bindParam(':type', $awardType, PDO::PARAM_STR);
            $stmt->bindParam(':organizer', $organizer, PDO::PARAM_STR);
            $stmt->bindParam(':year_received', $yearReceived, PDO::PARAM_INT);
            $stmt->bindParam(':faculty_uid', $faculty_uid, PDO::PARAM_STR);

            // Execute the query
            if ($stmt->execute()) {
                ?>
                <script>
                    Swal.fire({
                        icon: "success",
                        title: "Added!",
                        text: "The award has been added successfully."
                    }).then(function() {
                        window.location.replace("../../awards_recognition.php"); // Redirect after success
                    });
                </script>
                <?php
            } else {
                throw new Exception("Failed to execute SQL statement.");
            }
        } catch (Exception $e) {
            // Handle any errors that occurred
          //  error_log($e->getMessage(), 3, $_SERVER['DOCUMENT_ROOT'] . "/rmo_fpms/logs/error.log"); // Log error to a file
            ?>
            <script>
                Swal.fire({
                    icon: "error",
                    title: "Error...",
                    text: "An error occurred while adding the award. Please contact your administrator.",
                }).then(function() {
                    window.location.replace("../../awards_recognition.php"); // Redirect on error
                });
            </script>
            <?php
        }
    } else {
        ?>
        <script>
            Swal.fire({
                icon: "error",
                title: "Error...",
                text: "Please fill in all required fields.",
            }).then(function() {
                window.location.replace("../../awards_recognition.php"); // Redirect on validation error
            });
        </script>
        <?php
    }
}

// Close the database connection
$conn = null;
?>
