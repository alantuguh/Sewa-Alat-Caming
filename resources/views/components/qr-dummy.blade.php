@props([
    'value' => 'TENDAKU',
    'size' => 112,
])

@php
    $cells = 21;
    $seed = crc32((string) $value);
    $rects = [];

    $inFinder = function (int $x, int $y): bool {
        return ($x <= 6 && $y <= 6) || ($x >= 14 && $y <= 6) || ($x <= 6 && $y >= 14);
    };

    $finderOn = function (int $x, int $y): bool {
        $fx = $x >= 14 ? $x - 14 : $x;
        $fy = $y >= 14 ? $y - 14 : $y;
        $edge = $fx === 0 || $fx === 6 || $fy === 0 || $fy === 6;
        $core = $fx >= 2 && $fx <= 4 && $fy >= 2 && $fy <= 4;
        return $edge || $core;
    };

    for ($y = 0; $y < $cells; $y++) {
        for ($x = 0; $x < $cells; $x++) {
            if ($inFinder($x, $y)) {
                $on = $finderOn($x, $y);
            } elseif ($x === 6 || $y === 6) {
                $on = ($x + $y) % 2 === 0;
            } else {
                $mixed = ($seed ^ (($x * 31) + ($y * 17) * 7) ^ (crc32($value . $x . $y))) ;
                $on = ($mixed % 100) < 44;
            }

            if ($on) {
                $rects[] = '<rect x="' . $x . '" y="' . $y . '" width="1" height="1" />';
            }
        }
    }
@endphp

<svg {{ $attributes->merge(['class' => 'rounded-lg']) }} width="{{ $size }}" height="{{ $size }}"
     viewBox="0 0 {{ $cells }} {{ $cells }}" shape-rendering="crispEdges" role="img" aria-label="Kode QR pengambilan (contoh)">
    <rect width="{{ $cells }}" height="{{ $cells }}" fill="#FFFFFF" />
    <g fill="#0B1F2A">{!! implode('', $rects) !!}</g>
</svg>
