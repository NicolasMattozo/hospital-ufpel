<?php echo view('consultas.create', ['consulta' => $consulta, 'pacientes' => $pacientes, 'medicamentos' => $medicamentos, 'idx' => $consulta->receitas->count() ?? 0])->render();
