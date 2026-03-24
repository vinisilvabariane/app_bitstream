<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/app_prisma/configs/SessionValidator.php");
$sessionValidator = new SessionValidator();
$sessionValidator->sessionValidate();
