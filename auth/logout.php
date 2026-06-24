<?php
session_start();
session_unset();
session_destroy();

header("Location: /tutor-booking/index.php");
exit;
