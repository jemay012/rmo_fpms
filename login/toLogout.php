<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'

<?php
session_start();
session_destroy();

?>

<script>
                Swal.fire({
                icon: "success",
                title: "Your have successfully logged out.",
               
                }).then(function() {
                    window.location.replace("login.php");
                });
                </script>


