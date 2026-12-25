<?php

/**
 * @file
 * Directly included by TWFY.
 */

/**
 * @file
 * auth.php:
 * Authentication code (originally written for PledgeBank).
 *
 * Copyright (c) 2005 UK Citizens Online Democracy. All rights reserved.
 * Email: francis@mysociety.org; WWW: http://www.mysociety.org/
 *
 * $Id: auth.php,v 1.10 2008-12-01 13:46:50 matthew Exp $
 *
 */

/**
 * auth_verify_with_shared_secret ITEM SECRET SIGNATURE
 * Verifies that the ITEM has been correctly signed with SIGNATURE.  The signer
 * must also have had SECRET and will have called auth_sign_with_shared_secret
 * to make the SIGNATURE.
 * Used by: twfy's www/docs/alert/index.php and www/docs/alert/authed.php, to
 * check the signed email address in alert links.
 */
function auth_verify_with_shared_secret($item, $secret, $signature) {
    if (!preg_match('#^([0-9a-f]+)-([0-9a-f]+)$#', $signature, $matches)) {
        return FALSE;
    }
    [$dummy, $sha, $salt] = $matches;
    $verify_sha = sha1("$salt-$secret-$item");
    if ($verify_sha == $sha) {
        return TRUE;
    }
    return FALSE;
}
