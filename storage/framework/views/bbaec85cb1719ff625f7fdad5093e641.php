
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        /* ======== LAYOUT / TIPOGRAFÍA ======== */
        @page { margin: 2.5cm; }

        body {
            font-family: Arial, sans-serif;
            font-size: 9pt;
            line-height: 1.25;
            color: #000;
            text-align: justify;
            margin: 0;
            padding-top: 10px;
        }

        p, ul, ol { margin-bottom: 0.3em; }
        ul { padding-left: 2em; }
        li { text-indent: 0; }

        h1, h2, h3, h4 {
            font-family: Arial, sans-serif;
            font-weight: bold;
            color: #000;
            margin-bottom: 0.4em;
            text-align: center;
        }
        h1.title { font-size: 16pt; text-transform: uppercase; }
        h2.title { font-size: 13pt; }
        h3.title { font-size: 12pt; font-weight: bold; }

        .text-center { text-align: center; }
        .text-right  { text-align: right; }
        .small { font-size: 9pt; }
        .mt-6 { margin-top: 12px; }
        .mb-0 { margin-bottom: 0; }
        .page-break { page-break-after: always; }

        /* ======== MEMBRETE ======== */
        .membrete {
            position: fixed;
            top: -2.5cm; left: 0; right: 0;
            height: 100px; text-align: center;
        }
        .membrete img { width: 120%; height: auto; }

        /* ======== TABLAS GENERALES ======== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            font-size: 9pt;
            font-family: inherit;
        }
        th, td {
            border: 1px solid #000;
            padding: 5px 7px;
            vertical-align: top;
            text-align: justify;
        }
        th { text-align: left; }

        /* ======== TABLA 2 COLUMNAS (alineadas 30% | 70%) ======== */
        .tbl-2col{
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            table-layout: fixed;         /* fuerza el ancho de columnas */
        }
        .tbl-2col th, .tbl-2col td { border: 1px solid #000; padding: 5px 7px; }
        .tbl-2col .hdr { background: #fff; font-weight: bold; }
        /* colgroup: primera columna (etiquetas) 30%, segunda (valores) 70% */
        .col-label { width: 30%; }
        .col-value { width: 70%; }

        .spacer-row td { border: none; height: 5px; padding: 0; }

        /* ======== FIRMA / PIE ======== */
        .firma  { text-align: center; margin-top: 10px; font-family: 'Times New Roman', serif; }
        .footer { text-align: center; margin-top: 10px; font-style: italic; font-size: 10pt; }
    </style>
</head>
<body>

<?php
    use Carbon\Carbon;

    $sig = strtoupper($siglas ?? 'CGIPV');
    $membreteRuta = public_path("img/membretes/{$sig}.png");
    $membrete = file_exists($membreteRuta) ? $membreteRuta : public_path("img/membretes/CGIPV.png");

    $fechaDoc   = isset($informe->fecha) ? Carbon::parse($informe->fecha) : Carbon::now();
    $anio       = $fechaDoc->year ?? 2025;
    $fechaLarga = $fechaDoc->translatedFormat('d \\d\\e F \\d\\e\\l Y');

    $total = number_format((float)($montoTotal ?? 0), 2);

    $txtCentro      = $centroTxt    ?? 'Centro Universitario';
    $txtPrograma    = $programaTxt  ?? 'Programa no disponible';
    $txtCoordinador = $coordinador  ?? 'Coordinador no disponible';
    $txtRector      = $rectorTxt    ?? 'Rector no disponible';
    $txtNivel       = $nivelTxt     ?? 'Nivel no disponible';
    $txtCodigo      = $codigo       ?? '';
?>

<div class="membrete">
    <img src="<?php echo e($membrete); ?>" alt="Membrete <?php echo e($sig); ?>">
</div>


<p>
    <strong>Dra. Ana Marcela Torres Hernández</strong><br>
    Coordinadora General de Investigación, Posgrado y Vinculación<br>
    Universidad de Guadalajara<br>
    P r e s e n t e
</p>

<p class="text-right">
    <strong>At'n Mtra. Rosa Carmina Haro Ramírez</strong><br>
    Coordinadora de Posgrado
</p>

<p>
    Por medio del presente y en atención a la Convocatoria del Programa de Fortalecimiento del Posgrado  
    (<strong>PFP - <?php echo e($anio); ?></strong>), me permito enviar el informe sobre las actividades desarrolladas con el apoyo
    otorgado en beneficio del programa de posgrado a mi cargo, en cumplimiento con el acuerdo séptimo, inciso 11
    de dicho programa.
</p>

<h3 class="title">Información General del Coordinador</h3>


<table class="tbl-2col">
    <colgroup>
        <col class="col-label">
        <col class="col-value">
    </colgroup>
    <tbody>
        <tr>
            <th>Dependencia</th>
            <td><?php echo e($txtCentro); ?></td>
        </tr>
        <tr>
            <th>Coordinador(a)</th>
            <td><?php echo e($txtCoordinador); ?></td>
        </tr>
        <tr>
            <th>Posgrado</th>
            <td><?php echo e($txtPrograma); ?></td>
        </tr>
        <tr>
            <th>Monto asignado</th>
            <td>$ <?php echo e($total); ?></td>
        </tr>
    </tbody>
</table>

<p>Sin otro particular por el momento, se extienden cordiales saludos.</p>


<!-- FIRMA -->
<div class="firma" style="text-align: center; font-family: 'Times New Roman', serif;">
    <p style="margin-bottom: 2px;">A T E N T A M E N T E<br><strong>"Piensa y Trabaja"</strong></p>
    <p class="footer" style="margin: 2px 0; font-style: italic;">"1925-2025, Un Siglo de Pensar y Trabajar"</p>
    <p style="margin-top: 2px;">Guadalajara, Jalisco, México, <?php echo e(\Carbon\Carbon::now()->translatedFormat('d \d\e F \d\e\l Y')); ?></p>
    <br><br>
    
    ___________________________________________________<br>
    <strong><?php if($txtCodigo): ?> <?php echo e($txtCodigo); ?> &nbsp;&nbsp;|&nbsp;&nbsp; <?php endif; ?> <?php echo e($txtCoordinador); ?></strong><br>
    <?php echo e($txtCentro); ?>

</div>


<div class="page-break"></div>


<h3 class="title">Informe de actividades académicas y financieras desarrolladas<br>en el marco de la Convocatoria PFP <?php echo e($anio); ?></h3>

<h4 class="title">DATOS GENERALES</h4>
<table class="tbl-2col">
    <colgroup>
        <col class="col-label">
        <col class="col-value">
    </colgroup>
    <tbody>
        <tr>
            <th>Nombre del Coordinador(a)</th>
            <td><?php echo e($txtCoordinador); ?></td>
        </tr>
        <tr>
            <th>Programa de Posgrado</th>
            <td><?php echo e($txtPrograma); ?></td>
        </tr>
        <tr>
            <th>Monto asignado</th>
            <td>$ <?php echo e($total); ?></td>
        </tr>
    </tbody>
</table>

<!-- REGISTRO DE GASTOS< -->
<h4 class="title">REGISTRO DE GASTOS</h4>

<?php $sum = 0; ?>

<?php $__empty_1 = true; $__currentLoopData = $registros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <?php $sum += (float)($r->monto_destinado ?? 0); ?>

    <table class="tbl-2col">
        <colgroup>
            <col class="col-label">
            <col class="col-value">
        </colgroup>
        <tbody>
            <tr class="hdr">
                <th><strong>Categoría Plan de Mejora:</strong></th>
                <td><strong><?php echo e($r->categoria_nombre ?? '—'); ?></strong></td>
            </tr>
            <tr>
                <th>Criterios PNPC:</th>
                <td><?php echo e($r->criterio_nombre ?? '—'); ?></td>
            </tr>
            <tr>
                <th>Actividad Realizada:</th>
                <td><?php echo e($r->actividad_realizada ?? '—'); ?></td>
            </tr>
            <tr>
                <th>Tipo de Beneficiario:</th>
                <td><?php echo e($r->tipo_beneficiario_nombre ?? '—'); ?></td>
            </tr>
            <tr>
                <th>Número de Beneficiarios:</th>
                <td><?php echo e((int)($r->numero_beneficiario ?? 0)); ?></td>
            </tr>
            <tr>
                <th>Impacto Académico:</th>
                <td><?php echo e($informe->impacto_academico ?? ($r->impacto_academico ?? '')); ?></td>
            </tr>
            <tr>
                <th>Concepto de Gasto:</th>
                <td><?php echo e($r->concepto_gasto ?? '—'); ?></td>
            </tr>
            <tr>
                <th>Monto Destinado:</th>
                <td>$ <?php echo e(number_format((float)($r->monto_destinado ?? 0), 2)); ?></td>
            </tr>
            <tr>
                <th>Comentarios:</th>
                <td><?php echo e($informe->comentarios ?? ($r->comentarios ?? 'Sin comentarios')); ?></td>
            </tr>
        </tbody>
    </table>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <table class="tbl-2col">
        <colgroup>
            <col class="col-label">
            <col class="col-value">
        </colgroup>
        <tbody>
            <tr><td colspan="2" class="text-center">Sin registros de gasto.</td></tr>
        </tbody>
    </table>
<?php endif; ?>

<?php if(count($registros)): ?>
    <table class="tbl-2col" style="margin-top:6px;">
        <colgroup>
            <col class="col-label">
            <col class="col-value">
        </colgroup>
        <tbody>
            <tr>
                <th class="text-left">Total General</th>
                <td class="text-left"><strong>$ <?php echo e(number_format((float)$sum, 2)); ?></strong></td>
            </tr>
        </tbody>
    </table>
<?php endif; ?>




<!-- FIRMA -->
<div class="firma" style="text-align: center; font-family: 'Times New Roman', serif;">
    <p style="margin-bottom: 2px;">A T E N T A M E N T E<br><strong>"Piensa y Trabaja"</strong></p>
    <p class="footer" style="margin: 2px 0; font-style: italic;">"1925-2025, Un Siglo de Pensar y Trabajar"</p>
    <p style="margin-top: 2px;">Guadalajara, Jalisco, México, <?php echo e(\Carbon\Carbon::now()->translatedFormat('d \d\e F \d\e\l Y')); ?></p>
    <br><br>
    
    ___________________________________________________<br>
    <strong><?php if($txtCodigo): ?> <?php echo e($txtCodigo); ?> &nbsp;&nbsp;|&nbsp;&nbsp; <?php endif; ?> <?php echo e($txtCoordinador); ?></strong><br>
    <?php echo e($txtCentro); ?>

</div>

<?php if(isset($pdf)): ?>
    <script type="text/php">
        $pdf->page_script(function($pageNumber, $pageCount, $pdf) {
            $font = $pdf->getFontMetrics()->getFont("Helvetica", "normal");
            $text = "Página $pageNumber de $pageCount";
            $width = $pdf->getFontMetrics()->getTextWidth($text, $font, 10);
            $x = ($pdf->get_width() - $width) / 2;
            $y = $pdf->get_height() - 30;
            $pdf->text($x, $y, $text, $font, 10);
        });
    </script>
<?php endif; ?>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\proyecto-pfp_b\resources\views/usuario/oficios/informe/pdf.blade.php ENDPATH**/ ?>