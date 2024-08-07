<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
session_start();
session_destroy();

?>
    <script>
    Swal.fire({
    icon: "success",
    title: "Success",
    text: "Logout Successfully",
    }).then(function() {
        window.location.replace("login/login.php");
    });
    </script>
    <?php

?>





