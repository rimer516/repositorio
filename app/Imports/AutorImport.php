<?php

namespace App\Imports;

use App\Models\Autor;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AutorImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        $dataToUpsert = [];
        $now = now();

        foreach ($rows as $row) {
            // Skip if mandatory fields are missing
            // Basic Validation - Skip rows without name or last name
            $nombres = isset($row['nombres']) ? trim((string)$row['nombres']) : '';
            $apellidos = isset($row['apellidos']) ? trim((string)$row['apellidos']) : '';
            
            if (empty($nombres) || empty($apellidos)) {
                continue;
            }

            // Date Conversion
            $fechaNacimiento = null;
            $dateField = $row['fecha_nacimiento'] ?? null;
            
            if ($dateField) {
                try {
                    if (is_numeric($dateField)) {
                        $fechaNacimiento = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($dateField)->format('Y-m-d');
                    } else {
                        $fechaNacimiento = Carbon::parse((string)$dateField)->format('Y-m-d');
                    }
                } catch (\Exception $e) {
                    // Log or ignore invalid dates
                    $fechaNacimiento = null;
                }
            }

            // Status Conversion
            $estadoStr = isset($row['estado']) ? strtolower(trim((string)$row['estado'])) : '1';
            $estado = ($estadoStr === 'activo' || $estadoStr === '1' || $estadoStr === 'true' || $estadoStr === 'si') ? 1 : 0;

            // CI and Phone handling
            $ciValue = isset($row['ci']) ? trim((string)$row['ci']) : null;
            // Ensure empty string CI is stored as null to avoid unique constraint issues with multiple empty strings
            $ci = ($ciValue === '' || $ciValue === null) ? null : $ciValue;
            
            $telefono = isset($row['telefono']) ? trim((string)$row['telefono']) : null;

            $dataToUpsert[] = [
                'nombres'          => $nombres,
                'apellidos'        => $apellidos,
                'ci'               => $ci,
                'telefono'         => $telefono,
                'fecha_nacimiento' => $fechaNacimiento,
                'Genero'           => (string)($row['genero'] ?? 'Masculino'),
                'estado'           => $estado,
                'created_at'       => $now,
                'updated_at'       => $now,
            ];
        }

        if (!empty($dataToUpsert)) {
            // Bulk upsert based on 'ci'
            // If an author with the same CI exists, it updates; otherwise, it inserts.
            Autor::upsert(
                $dataToUpsert, 
                ['ci'], 
                ['nombres', 'apellidos', 'telefono', 'fecha_nacimiento', 'Genero', 'estado', 'updated_at']
            );
        }
    }
}
