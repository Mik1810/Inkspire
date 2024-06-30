<?php

function replace_header_active($header, string $active_item) {
    $active_buttons = array("shop", "why", "testimonial", "support");

    foreach ($active_buttons as $item) {
        if(!strcmp($item, $active_item)) {
            $header->setContent($item."_button_active", "active");
        } else {
            $header->setContent($item."_button_active", "");
        }
    }
    return $header;

}