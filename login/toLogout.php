<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'

<?php
session_start();
session_destroy();


echo htmlspecialchars($_SERVER['DOCUMENT_ROOT'] . 'F/login/toLogout.php');
?>

<script>
                Swal.fire({
                icon: "success",
                title: "Your have successfully logged out.",
               
                }).then(function() {
                    window.location.replace("login.php");
                });
                </script>


