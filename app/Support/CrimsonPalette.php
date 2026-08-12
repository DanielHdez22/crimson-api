<?php

namespace App\Support;

class CrimsonPalette
{
    // Mirrors crimson-frontend/src/presets/crimson.ts — keep both in sync if the brand palette changes.
    //
    // Exception: 100, 200, 300, and 400 are NOT the frontend's real values. crimson.ts isn't a
    // perceptually even ramp — the 300->400 step is ~3x any other step in the scale. That's
    // invisible in the frontend, since Aura only ever uses those two shades as hover/idle
    // *states* of one element there, never as two static swatches side by side. This panel
    // shows tiers side by side (Level/Role badges), so 200/300/400 are hand-picked vivid reds,
    // and 100 is the RGB midpoint between the real, unchanged 50 and the new 200. 500 and
    // everything from 500 down to 950 stay exactly as the frontend defines them.
    public const array SHADES = [
        50  => '#fcecef',
        100 => '#FE8DAE',
        200 => '#FF2E6C',
        300 => '#E8134E',
        400 => '#C70035',
        500 => '#a0032d',
        600 => '#830224',
        700 => '#64021e',
        800 => '#460115',
        900 => '#2d000d',
        950 => '#190007',
    ];
}
