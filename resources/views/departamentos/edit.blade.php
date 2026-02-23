<?php
// Usaremos a mesma view de create nativamente por comodidade do Laravel (é só copiarmos o conteúdo ou referenciar)
// No controller edit nós vamos apontar para create ou edit, mas chamando form base
echo view('departamentos.create', ['departamento' => $departamento])->render();
