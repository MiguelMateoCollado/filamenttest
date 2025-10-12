<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use App\Models\Categorias;
use Carbon\Carbon;

class SyncExternalDataCategorias extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-external-data-categorias';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sincroniza los datos externos de categorías';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('¡Comando ejecutado!');
        // Obtén la última fecha de sincronización (o usa una fecha por defecto)
        $lastSync = Cache::get('last_sync_at', now()->subHour());

        // Consulta solo los datos actualizados después de $lastSync
        $response = Http::get('http://localhost:8080/categoria', [
            'updated_after' => $lastSync->toIso8601String(),
        ]);

   
        // Procesa la respuesta
        if ($response->successful()) {
            $newData = $response->json();
            if (!empty($newData['categorias'])) {
                foreach ($newData['categorias'] as $item) {
                    Categorias::updateOrCreate(
                        ['id' => $item['id_categoria']],
                        [
                            'id' => $item['id_categoria'],
                            'nombre' => $item['nombre'],
                            'icono' => $item['icono'],
                            'descripcion' => $item['descripcion'],
                            'activo' => true,
                            // 'updated_at_external' => $item['updated_at'], // Campo de fecha del servidor externo
                        ]
                    );
                }
                // Actualiza la fecha de última sincronización
                Cache::put('last_sync_at', now(), Carbon::now()->addHours(24));
                $this->info('Datos sincronizados: ' . count($newData['categorias']) . ' registros actualizados.');
            } else {
                $this->info('No hay datos nuevos.');
            }
        } else {
            $this->error('Error al consultar el servidor externo.');
        }
    }
}
