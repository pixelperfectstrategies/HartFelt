<?php

ob_start();
ini_set('date.timezone', 'Asia/Kolkata');
date_default_timezone_set('Asia/Kolkata');
session_start();

require_once('initialize.php');

function redirect($url = '') {
    if (!empty($url))
        echo '<script>location.href="' . base_url . $url . '"</script>';
}

function _cleaninjections($test) {
    $find = array(
        "/[\r\n]/",
        "/%0[A-B]/",
        "/%0[a-b]/",
        "/bcc\:/i",
        "/Content\-Type\:/i",
        "/Mime\-Version\:/i",
        "/cc\:/i",
        "/from\:/i",
        "/to\:/i",
        "/Content\-Transfer\-Encoding\:/i"
    );
    $ret = preg_replace($find, "", $test);
    return $ret;
}

function generate_csrf_token() {

    if (!isset($_SESSION)) {

        session_start();
    }

    if (empty($_SESSION['token'])) {

        $_SESSION['token'] = bin2hex(random_bytes(32));
    }
}

function insert_csrf_token() {

    generate_csrf_token();

    echo '<input type="hidden" name="token" value="' . $_SESSION['token'] . '" />';
}

function verify_csrf_token() {

    generate_csrf_token();

    if (!empty($_POST['token'])) {

        if (hash_equals($_SESSION['token'], $_POST['token'])) {

            return true;
        } else {

            return false;
        }
    } else {

        return false;
    }
}

ob_end_flush();
?>