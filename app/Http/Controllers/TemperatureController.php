<?php
namespace App\Http\Controllers;

use App\Models\Mesure;
use Illuminate\Http\Request;

class TemperatureController extends Controller
{
    // Dashboard principal
    public function index()
    {
        $mesures    = Mesure::latest()->take(100)->get();
        $derniere   = Mesure::latest()->first();
        $total      = Mesure::count();
        return view('dashboard', compact('mesures', 'derniere', 'total'));
    }

    // ESP32 envoie ici
    public function store(Request $request)
    {
        $mesure = Mesure::create([
            's1' => $request->s1,
            's2' => $request->s2,
            's3' => $request->s3,
            's4' => $request->s4,
            's5' => $request->s5,
            's6' => $request->s6,
            't1' => $request->t1,
            't2' => $request->t2,
            't3' => $request->t3,
            'h1' => $request->h1,
            'h2' => $request->h2,
            'h3' => $request->h3,
            'rssi' => $request->rssi,
        ]);

        return response()->json(['success' => true, 'data' => $mesure], 201);
    }

    // API JSON pour graphiques
    public function api()
    {
        $data = Mesure::latest()->take(30)->get()->reverse()->values();
        return response()->json($data);
    }

    // Export CSV
    public function export(Request $request)
    {
        $periode = $request->periode ?? 'jour';
        $debut   = $request->debut;
        $fin     = $request->fin;

        if (!$debut || !$fin) {
            switch ($periode) {
                case 'jour':
                    $debut = now()->format('Y-m-d');
                    $fin   = now()->format('Y-m-d');
                    break;
                case 'semaine':
                    $debut = now()->startOfWeek()->format('Y-m-d');
                    $fin   = now()->endOfWeek()->format('Y-m-d');
                    break;
                case 'mois':
                    $debut = now()->startOfMonth()->format('Y-m-d');
                    $fin   = now()->endOfMonth()->format('Y-m-d');
                    break;
                default:
                    $debut = now()->format('Y-m-d');
                    $fin   = now()->format('Y-m-d');
            }
        }

        $mesures = Mesure::whereBetween('created_at', [
            $debut . ' 00:00:00',
            $fin   . ' 23:59:59'
        ])->orderBy('created_at', 'asc')->get();

        $filename = 'mesures_' . $debut . '_au_' . $fin . '.csv';
        $headers  = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($mesures) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, [
                'ID','Date','Heure',
                'Sol 1°C','Sol 2°C','Sol 3°C','Sol 4°C','Sol 5°C','Sol 6°C',
                'Air 1°C','Air 2°C','Air 3°C',
                'Hum 1%','Hum 2%','Hum 3%',
                'RSSI dBm'
            ], ';');
            foreach ($mesures as $m) {
                fputcsv($file, [
                    $m->id,
                    $m->created_at->format('d/m/Y'),
                    $m->created_at->format('H:i:s'),
                    $m->s1, $m->s2, $m->s3, $m->s4, $m->s5, $m->s6,
                    $m->t1, $m->t2, $m->t3,
                    $m->h1, $m->h2, $m->h3,
                    $m->rssi
                ], ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
