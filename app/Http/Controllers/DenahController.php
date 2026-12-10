<?php

namespace App\Http\Controllers;

use App\Support\CampusMap\DenahData;
use App\Support\CampusMap\MapRoutingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;
use RuntimeException;

class DenahController extends Controller
{
    public function __construct(
        private MapRoutingService $routing,
    ) {}

    public function index(Request $request): View
    {
        $from = (string) $request->query('from', 'pos-penjagaan');
        $to = (string) $request->query('to', 'ruang-guru');

        $initialRoute = null;
        try {
            $initialRoute = $this->routing->calculateRoute($from, $to);
        } catch (InvalidArgumentException|RuntimeException) {
            $initialRoute = $this->routing->calculateRoute('pos-penjagaan', 'ruang-guru');
        }

        return view('pages.denah', [
            'mapConfig' => [
                'imageUrl' => DenahData::IMAGE_URL,
                'width' => DenahData::IMAGE_WIDTH,
                'height' => DenahData::IMAGE_HEIGHT,
                'categories' => DenahData::categories(),
                'rooms' => DenahData::rooms(),
                'routeEndpoint' => route('api.denah.route'),
                'initialFrom' => $initialRoute['origin']['slug'],
                'initialTo' => $initialRoute['destination']['slug'],
                'initialRoute' => $initialRoute,
            ],
        ]);
    }

    public function route(Request $request): JsonResponse
    {
        $from = trim((string) $request->query('from', ''));
        $to = trim((string) $request->query('to', ''));

        if ($from === '' || $to === '') {
            return response()->json([
                'message' => 'Pilih lokasi asal dan tujuan terlebih dahulu.',
            ], 422);
        }

        try {
            $data = $this->routing->calculateRoute($from, $to);

            return response()->json(['data' => $data]);
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }
}
