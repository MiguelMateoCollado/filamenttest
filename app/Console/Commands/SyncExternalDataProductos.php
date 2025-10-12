<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use App\Models\Productos;

class SyncExternalDataProductos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-external-data-productos';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('¡Comando ejecutado!');
        // Obtén la última fecha de sincronización (o usa una fecha por defecto)
        $lastSync = Cache::get('last_sync_at', now()->subHour());

        // Consulta solo los datos actualizados después de $lastSync
        $response = Http::get('http://localhost:8080/producto', [
            'updated_after' => $lastSync->toIso8601String(),
        ]);


        // Procesa la respuesta
        if ($response->successful()) {
            $newData = $response->json();
            if (!empty($newData['productos'])) {
                foreach ($newData['productos'] as $item) {
                    Productos::updateOrCreate(
                        ['codigo' => $item['codigo']],
                        [
                            'nombre' => $item['nombre'],
                            'codigo' => $item['codigo'],
                            'descripcion' => $item['descripcion'],
                            'precio' => $item['precio'],
                            'activo' => true,
                            'categoria_id' => $item['categoria_id'],
                            'updated_at_external' => $item['updated_at'] ?? now(),
                            // 'updated_at_external' => $item['updated_at'], // Campo de fecha del servidor externo
                        ]
                    );
                }
                // Actualiza la fecha de última sincronización
                Cache::put('last_sync_at', now(), Carbon::now()->addHours(24));
                $this->info('Datos sincronizados: ' . count($newData['productos']) . ' registros actualizados.');
            } else {
                $this->info('No hay datos nuevos.');
            }
        } else {
            $this->error('Error al consultar el servidor externo.');
        }
    }
}
