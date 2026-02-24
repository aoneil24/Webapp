<?php
/**
 * use regex is needed
 */
function sanitize($string){
    trim($string);

    //BLACKLISTING with regex (possible performance hit)
    return trim(preg_replace("/[\t\n\r=\"%;*<>$\/]/i", "", $string));

    //BLACKLISTING, hardcoded
    //$bad_chars = ["/", "$", "<", ">"];
    //$replacement = ["", "", "", ""];
    //str_replace($badchars, $replacement, $string);

    //inefficient
    //str_replace('$', '');

}