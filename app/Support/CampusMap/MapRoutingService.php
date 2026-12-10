<?php

namespace App\Support\CampusMap;

use InvalidArgumentException;
use RuntimeException;
use SplPriorityQueue;

/**
 * Mesin routing jalan kaki 2D untuk Denah SMA Negeri 1 Mojokerto.
 * Diadaptasi dari arsitektur MapRoutingService JHIC (SMKN 2 Kota Mojokerto):
 * - Proyeksi ruangan ke ruas koridor terdekat dengan kaki siku (tidak memotong ruangan lain)
 * - Pencarian jalur terpendek Dijkstra (SplPriorityQueue) + shortcut satu ruas koridor
 * - Penggabungan segmen lurus (polyline simplification)
 * - Generator petunjuk arah Bahasa Indonesia (belok kiri/kanan, mata angin, jarak, estimasi waktu, landmark)
 */
class MapRoutingService
{
    private const EPS = 0.0001;

    private float $metersPerX;

    private float $metersPerY;

    public function __construct()
    {
        $aspect = DenahData::IMAGE_HEIGHT / DenahData::IMAGE_WIDTH;
        $this->metersPerX = DenahData::WIDTH_METERS / 100.0;
        $this->metersPerY = DenahData::WIDTH_METERS * $aspect / 100.0;
    }

    /**
     * Hitung rute terpendek dan petunjuk arah dari slug ruangan asal ke slug ruangan tujuan.
     *
     * @return array<string, mixed>
     */
    public function calculateRoute(string $fromSlug, string $toSlug): array
    {
        $rooms = collect(DenahData::rooms())->keyBy('slug');

        $origin = $rooms->get($fromSlug);
        $destination = $rooms->get($toSlug);

        if (! $origin || ! $destination) {
            throw new InvalidArgumentException('Ruangan asal atau tujuan tidak ditemukan di denah.');
        }

        if ($origin['slug'] === $destination['slug']) {
            throw new InvalidArgumentException('Pilih ruangan asal dan tujuan yang berbeda.');
        }

        $nodes = DenahData::nodes();
        $edges = DenahData::edges();
        [$adjacency, $weightedEdges, $edgeNames] = $this->buildGraph($nodes, $edges);

        $starts = $this->entryCandidates($origin, $nodes, $weightedEdges);
        $ends = $this->entryCandidates($destination, $nodes, $weightedEdges);

        $result = $this->shortestPath($adjacency, $starts, $ends);
        if ($result === null) {
            throw new RuntimeException('Rute jalan kaki tidak dapat ditemukan.');
        }

        [$points, $segments] = $this->buildPolyline($origin, $destination, $result, $starts, $ends, $nodes, $edgeNames);
        $legs = $this->mergeLegs($points, $segments);

        $distance = array_sum(array_column($legs, 'length'));
        $estimatedMinutes = max(1, (int) ceil(($distance / DenahData::WALKING_SPEED_MPS) / 60));

        $simplified = array_map(fn (array $leg) => $leg['from'], $legs);
        $simplified[] = end($legs)['to'];

        $via = [];
        foreach (array_column($segments, 'name') as $name) {
            if ($name !== null && ! in_array($name, $via, true)) {
                $via[] = $name;
            }
        }

        return [
            'origin' => [
                'slug' => $origin['slug'],
                'name' => $origin['name'],
                'short' => $origin['short'],
                'block' => $origin['block'],
                'point' => $this->publicPoint($simplified[0]),
            ],
            'destination' => [
                'slug' => $destination['slug'],
                'name' => $destination['name'],
                'short' => $destination['short'],
                'block' => $destination['block'],
                'point' => $this->publicPoint(end($simplified)),
            ],
            'distance' => (int) round($distance),
            'estimated_minutes' => $estimatedMinutes,
            'path' => array_map(fn (array $p) => $this->publicPoint($p), $simplified),
            'via' => $via,
            'steps' => $this->buildDirections($legs, $origin, $destination, $rooms->values()->all(), $nodes),
        ];
    }

    /**
     * @param  array<int, array{id: int, x: float, y: float, label?: string}>  $nodes
     * @param  array<int, array{id: int, from: int, to: int, name: string}>  $edges
     * @return array{0: array<int, array<int, float>>, 1: array<int, array{id: int, a: int, b: int, weight: float, name: string}>, 2: array<string, string>}
     */
    private function buildGraph(array $nodes, array $edges): array
    {
        $adj = [];
        $weightedEdges = [];
        $edgeNames = [];

        foreach ($edges as $edge) {
            $a = $edge['from'];
            $b = $edge['to'];
            if (! isset($nodes[$a], $nodes[$b])) {
                continue;
            }

            $weight = $this->meters($nodes[$a], $nodes[$b]);
            $adj[$a][$b] = min($adj[$a][$b] ?? INF, $weight);
            $adj[$b][$a] = min($adj[$b][$a] ?? INF, $weight);
            $weightedEdges[] = ['id' => $edge['id'], 'a' => $a, 'b' => $b, 'weight' => $weight, 'name' => $edge['name']];
            $edgeNames[$this->pairKey($a, $b)] = $edge['name'];
        }

        return [$adj, $weightedEdges, $edgeNames];
    }

    /**
     * Proyeksi ruangan ke 2 ruas koridor terdekat agar selalu masuk melalui koridor paling wajar.
     *
     * @param  array{x: float, y: float}  $room
     * @param  array<int, array{id: int, x: float, y: float}>  $nodes
     * @param  array<int, array{id: int, a: int, b: int, weight: float, name: string}>  $edges
     * @return array<int, array<string, mixed>>
     */
    private function entryCandidates(array $room, array $nodes, array $edges): array
    {
        $center = ['x' => (float) $room['x'], 'y' => (float) $room['y']];
        $candidates = [];

        foreach ($edges as $edge) {
            $a = $nodes[$edge['a']];
            $b = $nodes[$edge['b']];
            $t = $this->projectT($center, $a, $b);

            $proj = [
                'x' => $a['x'] + ($b['x'] - $a['x']) * $t,
                'y' => $a['y'] + ($b['y'] - $a['y']) * $t,
            ];

            $legPoints = $this->entryLeg($center, $proj, $a, $b);
            $legCost = $this->polylineMeters($legPoints);

            $links = [
                $edge['a'] => $legCost + $t * $edge['weight'],
                $edge['b'] => $legCost + (1.0 - $t) * $edge['weight'],
            ];

            $candidates[] = [
                'edge' => $edge,
                't' => $t,
                'point' => $proj,
                'leg_points' => $legPoints,
                'leg_cost' => $legCost,
                'links' => $links,
            ];
        }

        usort($candidates, fn (array $x, array $y) => $x['leg_cost'] <=> $y['leg_cost']);

        return array_slice($candidates, 0, 2);
    }

    /**
     * Dijkstra dengan SplPriorityQueue + direct same-edge check (identik dengan MapPathFinder JHIC).
     *
     * @param  array<int, array<int, float>>  $graph
     * @param  array<int, array<string, mixed>>  $starts
     * @param  array<int, array<string, mixed>>  $ends
     * @return array{nodes: array<int, int>, start: int, end: int, direct: bool}|null
     */
    private function shortestPath(array $graph, array $starts, array $ends): ?array
    {
        $endLinks = [];
        foreach ($ends as $ei => $cand) {
            foreach ($cand['links'] as $node => $cost) {
                if ($cost < ($endLinks[$node][0] ?? INF)) {
                    $endLinks[$node] = [$cost, $ei];
                }
            }
        }

        // Cek jalan langsung di satu ruas koridor yang sama
        $best = INF;
        $bestEnd = null;
        foreach ($starts as $si => $s) {
            foreach ($ends as $ei => $e) {
                if ($s['edge']['id'] === $e['edge']['id']) {
                    $cost = $s['leg_cost'] + abs($s['t'] - $e['t']) * $s['edge']['weight'] + $e['leg_cost'];
                    if ($cost < $best) {
                        $best = $cost;
                        $bestEnd = ['direct' => true, 'start' => $si, 'end' => $ei, 'node' => null];
                    }
                }
            }
        }

        $dist = [];
        $prev = [];
        $startOf = [];
        $queue = new SplPriorityQueue;
        $queue->setExtractFlags(SplPriorityQueue::EXTR_BOTH);

        foreach ($starts as $si => $cand) {
            foreach ($cand['links'] as $node => $cost) {
                if ($cost < ($dist[$node] ?? INF)) {
                    $dist[$node] = $cost;
                    $prev[$node] = null;
                    $startOf[$node] = $si;
                    $queue->insert($node, -$cost);
                }
            }
        }

        while (! $queue->isEmpty()) {
            ['data' => $node, 'priority' => $priority] = $queue->extract();
            $d = -$priority;

            if ($d > ($dist[$node] ?? INF) + self::EPS) {
                continue;
            }
            if ($d >= $best) {
                break;
            }

            if (isset($endLinks[$node]) && $d + $endLinks[$node][0] < $best) {
                $best = $d + $endLinks[$node][0];
                $bestEnd = ['direct' => false, 'start' => null, 'end' => $endLinks[$node][1], 'node' => $node];
            }

            foreach ($graph[$node] ?? [] as $neighbor => $weight) {
                $next = $d + $weight;
                if ($next < ($dist[$neighbor] ?? INF) - self::EPS) {
                    $dist[$neighbor] = $next;
                    $prev[$neighbor] = $node;
                    $queue->insert($neighbor, -$next);
                }
            }
        }

        if ($bestEnd === null) {
            return null;
        }

        if ($bestEnd['direct']) {
            return ['nodes' => [], 'start' => $bestEnd['start'], 'end' => $bestEnd['end'], 'direct' => true];
        }

        $path = [];
        for ($n = $bestEnd['node']; $n !== null; $n = $prev[$n]) {
            array_unshift($path, $n);
        }

        return ['nodes' => $path, 'start' => $startOf[$path[0]], 'end' => $bestEnd['end'], 'direct' => false];
    }

    /**
     * Susun daftar titik polyline dan metadata segmen koridornya.
     *
     * @return array{0: array<int, array{x: float, y: float}>, 1: array<int, array{corridor: bool, name: ?string}>}
     */
    private function buildPolyline(
        array $origin,
        array $destination,
        array $result,
        array $starts,
        array $ends,
        array $nodes,
        array $edgeNames,
    ): array {
        $startCand = $starts[$result['start']];
        $endCand = $ends[$result['end']];

        $points = [];
        $segments = [];

        $append = function (array $pt, bool $corridor, ?string $name) use (&$points, &$segments): void {
            if (! empty($points)) {
                $last = end($points);
                if ($this->meters($last, $pt) < 0.05) {
                    return;
                }
                $segments[] = ['corridor' => $corridor, 'name' => $name];
            }
            $points[] = $pt;
        };

        // 1. Kaki keluar dari ruangan asal ke koridor
        foreach ($startCand['leg_points'] as $pt) {
            $append($pt, false, null);
        }

        // 2. Jalur sepanjang koridor
        if ($result['direct']) {
            $append($endCand['point'], true, $startCand['edge']['name']);
        } else {
            $pathNodes = $result['nodes'];
            $append($nodes[$pathNodes[0]], true, $startCand['edge']['name']);

            for ($i = 1; $i < count($pathNodes); $i++) {
                $a = $pathNodes[$i - 1];
                $b = $pathNodes[$i];
                $name = $edgeNames[$this->pairKey($a, $b)] ?? null;
                $append($nodes[$b], true, $name);
            }

            $append($endCand['point'], true, $endCand['edge']['name']);
        }

        // 3. Kaki masuk dari koridor ke ruangan tujuan
        $revEnd = array_reverse($endCand['leg_points']);
        foreach ($revEnd as $pt) {
            $append($pt, false, null);
        }

        return [$points, $segments];
    }

    /**
     * Gabungkan segmen berurutan yang segaris menjadi satu leg utuh.
     *
     * @return array<int, array<string, mixed>>
     */
    private function mergeLegs(array $points, array $segments): array
    {
        $legs = [];

        for ($i = 0; $i < count($segments); $i++) {
            $from = $points[$i];
            $to = $points[$i + 1];
            $len = $this->meters($from, $to);
            if ($len < 0.05) {
                continue;
            }

            $corridor = $segments[$i]['corridor'];
            $name = $segments[$i]['name'];
            $dir = $this->vector($from, $to);

            if (! empty($legs)) {
                $lastIdx = count($legs) - 1;
                $last = $legs[$lastIdx];
                if ($last['corridor'] === $corridor && $this->isStraight($last['from'], $last['to'], $to)) {
                    $legs[$lastIdx]['to'] = $to;
                    $legs[$lastIdx]['length'] += $len;
                    $legs[$lastIdx]['dir'] = $this->vector($legs[$lastIdx]['from'], $to);
                    if ($name !== null && ! in_array($name, $legs[$lastIdx]['names'], true)) {
                        $legs[$lastIdx]['names'][] = $name;
                    }

                    continue;
                }
            }

            $legs[] = [
                'index' => count($legs),
                'from' => $from,
                'to' => $to,
                'length' => $len,
                'dir' => $dir,
                'corridor' => $corridor,
                'names' => $name !== null ? [$name] : [],
            ];
        }

        return $legs;
    }

    /**
     * Susun petunjuk arah Bahasa Indonesia langkah demi langkah (ala MapDirectionsBuilder JHIC).
     *
     * @return array<int, array<string, mixed>>
     */
    private function buildDirections(array $legs, array $origin, array $destination, array $allRooms, array $nodes): array
    {
        if (empty($legs)) {
            return [];
        }

        $originCenter = $legs[0]['from'];
        $destinationCenter = end($legs)['to'];
        $corridorIndices = array_keys(array_filter($legs, fn (array $l) => $l['corridor']));
        $landmarkRooms = array_values(array_filter(
            $allRooms,
            fn (array $r) => ($r['landmark'] ?? false) && $r['slug'] !== $origin['slug'] && $r['slug'] !== $destination['slug']
        ));

        $steps = [];

        if (! empty($corridorIndices)) {
            $first = $corridorIndices[0];
            $lastCorridor = end($corridorIndices);

            // Langkah 1: Keluar dari asal
            $exitLen = array_sum(array_column(array_slice($legs, 0, $first), 'length'));
            $firstLeg = $legs[$first];
            $initialTurn = $first > 0 ? $this->turnBetween($this->vector($originCenter, $firstLeg['from']), $firstLeg['dir']) : 'straight';

            $walk = $this->walkPhrase($firstLeg, $landmarkRooms, true);
            $desc = $initialTurn === 'straight'
                ? ucfirst($walk).'.'
                : ucfirst($this->turnPhrase($initialTurn, $firstLeg).', lalu '.$walk).'.';

            $steps[] = $this->makeStep('depart', "Keluar dari {$origin['short']}", $desc, $exitLen + $firstLeg['length'], $originCenter, 0);

            // Langkah belokan sepanjang koridor
            for ($i = $first + 1; $i <= $lastCorridor; $i++) {
                $leg = $legs[$i];
                $turn = $this->turnBetween($legs[$i - 1]['dir'], $leg['dir']);
                $landmark = $this->nearestNodeLabel($leg['from'], $nodes);
                $walkLeg = $this->walkPhrase($leg, $landmarkRooms, false);
                $descLeg = $landmark ? "Dari {$landmark}, {$walkLeg}." : ucfirst($walkLeg).'.';

                $steps[] = [
                    ...$this->makeStep($turn, $this->turnTitle($turn, $leg), $descLeg, $leg['length'], $leg['from'], $i),
                    'landmark' => $landmark,
                ];
            }

            $lastLeg = $legs[$lastCorridor];
        } else {
            $firstLeg = $legs[0];
            $steps[] = $this->makeStep(
                'depart',
                "Keluar dari {$origin['short']}",
                ucfirst($this->walkPhrase($firstLeg, $landmarkRooms, true)).'.',
                $firstLeg['length'],
                $originCenter,
                0
            );
            $lastLeg = $firstLeg;
        }

        // Langkah Tiba
        $side = $this->turnBetween($lastLeg['dir'], $this->vector($lastLeg['to'], $destinationCenter));
        $steps[] = $this->makeStep(
            'arrive',
            "Tiba di {$destination['short']}",
            "{$destination['name']} ada {$this->sidePhrase($side)}.",
            0,
            $destinationCenter,
            count($legs)
        );

        return array_map(fn (array $s, int $i) => ['index' => $i + 1, ...$s], $steps, array_keys($steps));
    }

    private function makeStep(string $type, string $title, string $description, float $distance, array $point, int $pathIndex): array
    {
        return [
            'type' => $type,
            'title' => $title,
            'description' => $description,
            'distance' => (int) round($distance),
            'point' => $this->publicPoint($point),
            'path_index' => $pathIndex,
        ];
    }

    private function walkPhrase(array $leg, array $landmarkRooms, bool $withFirstName): string
    {
        $phrase = 'jalan lurus '.$this->formatDistance($leg['length']).' ke arah '.$this->compass($leg);
        $names = $withFirstName ? $leg['names'] : array_slice($leg['names'], 1);

        if (! empty($names)) {
            $phrase .= ' menyusuri '.$this->joinNames(array_slice($names, 0, 2));
        }

        $passing = [];
        foreach ($landmarkRooms as $room) {
            $t = $this->projectT($room, $leg['from'], $leg['to']);
            if ($t <= 0.1 || $t >= 0.9) {
                continue;
            }
            $proj = [
                'x' => $leg['from']['x'] + ($leg['to']['x'] - $leg['from']['x']) * $t,
                'y' => $leg['from']['y'] + ($leg['to']['y'] - $leg['from']['y']) * $t,
            ];
            if ($this->meters($room, $proj) <= 13.0) {
                $passing[] = $room['short'];
            }
        }

        $passing = array_slice(array_values(array_unique($passing)), 0, 2);
        if (! empty($passing)) {
            $phrase .= ', melewati '.$this->joinNames($passing);
        }

        return $phrase;
    }

    private function nearestNodeLabel(array $point, array $nodes): ?string
    {
        $best = null;
        $bestDist = 4.5;

        foreach ($nodes as $n) {
            if (empty($n['label'])) {
                continue;
            }
            $d = $this->meters($point, $n);
            if ($d < $bestDist) {
                $bestDist = $d;
                $best = $n['label'];
            }
        }

        return $best;
    }

    private function turnBetween(array $v1, array $v2): string
    {
        $cross = $v1[0] * $v2[1] - $v1[1] * $v2[0];
        $dot = $v1[0] * $v2[0] + $v1[1] * $v2[1];
        $angle = rad2deg(atan2($cross, $dot));
        $abs = abs($angle);

        return match (true) {
            $abs < 30 => 'straight',
            $abs > 150 => 'u-turn',
            $abs < 60 => $angle > 0 ? 'slight-right' : 'slight-left',
            default => $angle > 0 ? 'turn-right' : 'turn-left',
        };
    }

    private function turnWord(string $turn): string
    {
        return match ($turn) {
            'turn-left' => 'belok kiri',
            'turn-right' => 'belok kanan',
            'slight-left' => 'serong ke kiri',
            'slight-right' => 'serong ke kanan',
            'u-turn' => 'putar balik',
            default => 'jalan lurus',
        };
    }

    private function turnTitle(string $turn, array $leg): string
    {
        $word = ucfirst($this->turnWord($turn));
        $name = $leg['names'][0] ?? null;

        if ($turn === 'straight') {
            return $name ? "Lurus terus ke {$name}" : 'Lurus terus';
        }

        return $name ? "{$word} ke {$name}" : $word;
    }

    private function turnPhrase(string $turn, array $leg): string
    {
        $name = $leg['names'][0] ?? null;

        return $this->turnWord($turn).($name ? " ke {$name}" : '');
    }

    private function sidePhrase(string $turn): string
    {
        return match ($turn) {
            'turn-left', 'slight-left' => 'di sebelah kiri Anda',
            'turn-right', 'slight-right' => 'di sebelah kanan Anda',
            'u-turn' => 'di belakang Anda',
            default => 'tepat di depan Anda',
        };
    }

    private function compass(array $leg): string
    {
        [$dx, $dy] = $this->vector($leg['from'], $leg['to']);

        if (abs($dx) >= abs($dy)) {
            return $dx > 0 ? 'timur' : 'barat';
        }

        return $dy > 0 ? 'selatan' : 'utara';
    }

    private function formatDistance(float $meters): string
    {
        $rounded = $meters >= 20 ? (int) (round($meters / 5) * 5) : max(1, (int) round($meters));

        return "±{$rounded} m";
    }

    /**
     * @param  array<int, string>  $names
     */
    private function joinNames(array $names): string
    {
        if (count($names) <= 1) {
            return $names[0] ?? '';
        }
        $last = array_pop($names);

        return implode(', ', $names).' dan '.$last;
    }

    private function meters(array $a, array $b): float
    {
        $dx = ($b['x'] - $a['x']) * $this->metersPerX;
        $dy = ($b['y'] - $a['y']) * $this->metersPerY;

        return sqrt($dx * $dx + $dy * $dy);
    }

    private function polylineMeters(array $points): float
    {
        $total = 0.0;
        for ($i = 1; $i < count($points); $i++) {
            $total += $this->meters($points[$i - 1], $points[$i]);
        }

        return $total;
    }

    /**
     * @return array{0: float, 1: float}
     */
    private function vector(array $from, array $to): array
    {
        return [
            ($to['x'] - $from['x']) * $this->metersPerX,
            ($to['y'] - $from['y']) * $this->metersPerY,
        ];
    }

    private function isStraight(array $a, array $b, array $c): bool
    {
        $v1 = $this->vector($a, $b);
        $v2 = $this->vector($b, $c);
        $cross = $v1[0] * $v2[1] - $v1[1] * $v2[0];
        $dot = $v1[0] * $v2[0] + $v1[1] * $v2[1];
        $norm = hypot($v1[0], $v1[1]) * hypot($v2[0], $v2[1]);

        return $norm > 0 && $dot > 0 && abs($cross) / $norm < 0.04;
    }

    private function projectT(array $p, array $a, array $b): float
    {
        $ax = $a['x'] * $this->metersPerX;
        $ay = $a['y'] * $this->metersPerY;
        $dx = $b['x'] * $this->metersPerX - $ax;
        $dy = $b['y'] * $this->metersPerY - $ay;
        $lenSq = $dx * $dx + $dy * $dy;

        if ($lenSq < self::EPS) {
            return 0.0;
        }

        $t = (($p['x'] * $this->metersPerX - $ax) * $dx + ($p['y'] * $this->metersPerY - $ay) * $dy) / $lenSq;

        return max(0.0, min(1.0, $t));
    }

    /**
     * Kaki jalur siku dari ruangan ke koridor agar tidak memotong bangunan di sebelahnya.
     *
     * @return array<int, array{x: float, y: float}>
     */
    private function entryLeg(array $center, array $point, array $a, array $b): array
    {
        if (abs($center['x'] - $point['x']) < self::EPS || abs($center['y'] - $point['y']) < self::EPS) {
            return [$center, $point];
        }

        if (abs($a['y'] - $b['y']) < self::EPS) {
            return [$center, ['x' => $point['x'], 'y' => $center['y']], $point];
        }

        if (abs($a['x'] - $b['x']) < self::EPS) {
            return [$center, ['x' => $center['x'], 'y' => $point['y']], $point];
        }

        return [$center, $point];
    }

    private function publicPoint(array $point): array
    {
        return ['x' => round((float) $point['x'], 2), 'y' => round((float) $point['y'], 2)];
    }

    private function pairKey(int $a, int $b): string
    {
        return min($a, $b).'-'.max($a, $b);
    }
}
