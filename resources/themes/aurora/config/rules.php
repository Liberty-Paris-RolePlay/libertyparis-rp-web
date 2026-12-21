<?php

return [
    'season' => 'required|in:classic,auto,christmas,halloween,spring',
    'color' => ['required', new \Azuriom\Rules\Color()],
    'subtitle' => 'nullable|string',
    'footer_description' => 'nullable|string',
    'footer_links' => 'nullable|array',
];
