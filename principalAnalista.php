<?php
session_start();
if ($_SESSION["usuario"]) {
    $incrementar = 1;
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!--Bootstrap 5 css-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <!--Bootstrap 5 js-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
        <!--Bootstrap Separadors-->
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
        <!--VUE 3-->
        <script src="https://unpkg.com/vue@3.2.36/dist/vue.global.js"></script>
        <!--Axios-->
        <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
        <!--Titulo fuente-->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&display=swap" rel="stylesheet">
        <!--Subtitulos-->
        <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Goldman&family=Koulen&display=swap" rel="stylesheet">
        <!--Incluyendo Estilo-->
        <link rel="stylesheet" type="text/css" href="estilos/principalAnalistaEstilos.css">
        <!--Iconos boostrap-->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
        <title>Sugerencias</title>
    </head>

    <body id="body">
        <div id="app" class="container-fluid">
            <!--BARRA SUPERIOR-->
            <header class="header-analista">
                <div class="header-logo header-logo-left">
                    <img src="img/logo_gonher.png" alt="Logo Gonher">
                </div>

                <div class="header-titulo-box">
                    <h1 class="header-titulo">SISTEMA DE SUGERENCIAS DE MEJORA</h1>
                    <span class="header-subtitulo">Portal de Analistas</span>
                </div>

                <div class="header-logo header-logo-right">
                    <img src="img/logo_opex.jpg" alt="Logo OPEX">
                </div>
            </header>

            <!--BARRA MENÚ-->
            <nav class="nav-analista-bar" aria-label="Navegación principal analista">
                <div class="nav-analista-grupo">
                    <button type="button" class="opciones" @click="mostrar('principalAnalista')" v-bind:class="{ pintarUno }">
                        <i class="bi bi-clipboard-check"></i>
                        <span>Seguimiento a Sugerencias</span>
                    </button>

                    <button type="button" class="opciones" @click="mostrar('impactoSugerencia')" v-bind:class="{ pintarDos }">
                        <i class="bi bi-graph-up-arrow"></i>
                        <span>Impacto de Sugerencias</span>
                    </button>
                </div>
            </nav>
            <!--CUERPO-->
            <div class="row" style="min-height:76vh">
                <!--////////////////////////////////////////////////////////PRINCIPAL MEJORA-->
                <div v-if="ventana=='principalAnalista'">
                    <div class="cintilla-wrapper">
                        <div class="cintilla">
                            <div class="cintilla-titulo-grupo">
                                <span class="cintilla-icono">
                                    <i class="bi bi-person-badge"></i>
                                </span>
                                <h2 class="cintilla-texto">PRINCIPAL ANALISTA</h2>
                            </div>
                            <span class="cintilla-usuario-pill">
                                <i class="bi bi-person-circle"></i>
                                Analista: <?php echo $_SESSION['nombre']; ?>
                            </span>
                        </div>
                    </div>

                    <div class="analista-tablas-grid">
                        <section class="analista-tabla-card">
                            <div class="analista-tabla-header">
                                <div class="analista-tabla-titulo-box">
                                    <span class="analista-tabla-icono">
                                        <i class="bi bi-hourglass-split"></i>
                                    </span>
                                    <div>
                                        <h3 class="analista-tabla-titulo">Sugerencias Pendientes de Factibilidad</h3>
                                        <span class="analista-tabla-subtitulo"><?php echo $_SESSION['nombre']; ?></span>
                                    </div>
                                </div>
                                <span class="analista-contador-pill">
                                    {{ concentrado_sugerencias_pendiente_factibilidad.length }} pendiente(s)
                                </span>
                            </div>

                            <div class="analista-table-wrapper">
                                <table class="tabla-analista">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Folio</th>
                                            <th scope="col">Nombre de Sugerencia</th>
                                            <th scope="col">Fecha de Inicio</th>
                                            <th scope="col">Fecha Límite</th>
                                            <th scope="col">Status de Factibilidad</th>
                                            <th scope="col">Status Plan de Trabajo</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="concentrado_sugerencias_pendiente_factibilidad.length === 0">
                                            <td colspan="7" class="celda-vacia-analista">
                                                No tienes sugerencias pendientes de factibilidad
                                            </td>
                                        </tr>

                                        <tr v-for="(concentrado, index) in concentrado_sugerencias_pendiente_factibilidad" :key="concentrado.id || index">
                                            <th scope="row" class="celda-indice">{{ index + 1 }}</th>

                                            <td class="celda-folio">
                                                <div>{{ concentrado.folio }}</div>
                                                <div v-if="concentrado.VoBo_gerente == 'SI'" :title="concentrado.motivo_gerente" class="vobo-gerencia-box">
                                                    <span class="badge-analista badge-analista-infor">
                                                        Regresada por Gerencia
                                                    </span>
                                                    <span v-if="concentrado.motivo_gerente != ''" class="vobo-chat-icon">
                                                        <i class="bi bi-chat-left-text-fill"></i>
                                                    </span>
                                                </div>
                                            </td>

                                            <td class="celda-nombre-sug">
                                                {{ concentrado.nombre_sugerencia }}
                                            </td>

                                            <td class="celda-fecha">
                                                {{ concentrado.fecha_de_inicio }}
                                            </td>

                                            <td class="celda-fecha">
                                                {{ concentrado.fecha_limite }}
                                            </td>

                                            <td class="celda-centrada">
                                                <button
                                                    v-if="concentrado.status_factibilidad=='Pendiente'"
                                                    type="button"
                                                    class="btn-analista btn-analista-warning"
                                                    title="Factible o No Factible"
                                                    @click="datos_modal_factibilidad('factibilidad',concentrado.id,concentrado.folio,concentrado.numero_nomina, concentrado.status,concentrado.respuesta_analista,concentrado.check_mc,concentrado.validacion_de_impacto)">
                                                    <i class="bi bi-eye"></i>
                                                    <span>{{ concentrado.status }}</span>
                                                </button>

                                                <button
                                                    v-else
                                                    type="button"
                                                    class="btn-analista btn-analista-danger"
                                                    title="Factible o No Factible"
                                                    @click="datos_modal_factibilidad('factibilidad',concentrado.id,concentrado.folio,concentrado.numero_nomina, concentrado.status,concentrado.respuesta_analista,concentrado.check_mc,concentrado.validacion_de_impacto)">
                                                    <i class="bi bi-eye"></i>
                                                    <span>{{ concentrado.status }}</span>
                                                </button>
                                            </td>

                                            <td class="celda-centrada">
                                                <span
                                                    v-if="concentrado.check_mc"
                                                    class="badge-analista"
                                                    :class="{
                                                        'badge-analista-success': concentrado.check_mc === 'Aceptado',
                                                        'badge-analista-danger': concentrado.check_mc === 'Rechazado',
                                                        'badge-analista-warning': concentrado.check_mc === 'Pendiente' || concentrado.check_mc === 'Corregido',
                                                        'badge-analista-neutral': !['Aceptado', 'Rechazado', 'Pendiente', 'Corregido'].includes(concentrado.check_mc)
                                                    }">
                                                    {{ concentrado.check_mc }}
                                                </span>
                                                <span v-else class="badge-analista badge-analista-neutral">-</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </section>

                        <section class="analista-tabla-card">
                            <div class="analista-tabla-header">
                                <div class="analista-tabla-titulo-box">
                                    <span class="analista-tabla-icono">
                                        <i class="bi bi-gear-wide-connected"></i>
                                    </span>
                                    <div>
                                        <h3 class="analista-tabla-titulo">Sugerencias Pendientes de Implementación</h3>
                                        <span class="analista-tabla-subtitulo"><?php echo $_SESSION['nombre']; ?></span>
                                    </div>
                                </div>
                                <span class="analista-contador-pill">
                                    {{ concentrado_sugerencias_pendiente_implementacion.length }} pendiente(s)
                                </span>
                            </div>

                            <div class="analista-table-wrapper">
                                <table class="tabla-analista">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Folio</th>
                                            <th scope="col">Nombre de Sugerencia</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Días Restantes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="concentrado_sugerencias_pendiente_implementacion.length === 0">
                                            <td colspan="5" class="celda-vacia-analista">
                                                <i class="bi bi-check2-circle"></i>
                                                No tienes sugerencias pendientes de implementación
                                            </td>
                                        </tr>

                                        <tr v-for="(concentrado, index) in concentrado_sugerencias_pendiente_implementacion" :key="concentrado.id || index">
                                            <th scope="row" class="celda-indice">{{ index + 1 }}</th>

                                            <td class="celda-folio">{{ concentrado.folio }}</td>

                                            <td class="celda-nombre-sug">
                                                <div>{{ concentrado.nombre_sugerencia }}</div>
                                                <div class="ppt-estado-box">
                                                    <span
                                                        v-if="['pendiente', 'corregido'].includes((concentrado.check_mc || '').trim().toLowerCase())"
                                                        class="badge-analista badge-analista-warning">
                                                        <i class="bi bi-hourglass-split"></i> Plan de trabajo en revisión por Mejora Continua
                                                    </span>
                                                    <span
                                                        v-else-if="(concentrado.check_mc || '').trim().toLowerCase() === 'rechazado'"
                                                        class="badge-analista badge-analista-danger">
                                                        <i class="bi bi-exclamation-octagon-fill"></i> Plan rechazado por Mejora Continua
                                                    </span>
                                                    <span
                                                        v-else-if="(concentrado.check_mc || '').trim().toLowerCase() === 'aceptado' && Number(concentrado.cumplimiento) < 99"
                                                        class="badge-analista badge-analista-success">
                                                        <i class="bi bi-check-circle-fill"></i> Plan aceptado. Ejecutar en tiempo y forma
                                                    </span>
                                                    <span
                                                        v-else-if="!(concentrado.check_mc || '').trim() && Number(concentrado.cumplimiento) < 99"
                                                        class="badge-analista badge-analista-neutral">
                                                        <i class="bi bi-pencil-square"></i> Plan de trabajo pendiente de envío
                                                    </span>

                                                    <span v-show="concentrado.status_PPT == 'Rechazado' && concentrado.cumplimiento == 99" class="badge-analista badge-analista-warning">
                                                        Rechazado por Mejora Continua
                                                    </span>
                                                    <span v-show="concentrado.status_PPT == 'Por Validar' && concentrado.cumplimiento == 99" class="badge-analista badge-analista-info">
                                                        Pendiente a Validar por Mejora Continua
                                                    </span>
                                                    <span v-show="concentrado.status_PPT == 'Corregido' && concentrado.cumplimiento == 99" class="badge-analista badge-analista-info">
                                                        Documento Corregido. Pendiente por Aceptar
                                                    </span>
                                                    <span v-show="concentrado.status_PPT == 'Eliminado' && concentrado.cantidadPPT == '0' && concentrado.cumplimiento == 99" class="badge-analista badge-analista-neutral">
                                                        El administrador eliminó los documentos
                                                    </span>

                                                    <template v-else-if="(concentrado.check_mc || '').trim().toLowerCase() === 'rechazado'">
                                                        <span class="badge-analista badge-analista-danger">
                                                            <i class="bi bi-exclamation-octagon-fill"></i> Plan rechazado por Mejora Continua
                                                        </span>

                                                        <div
                                                            v-if="(concentrado.motivo_rechazo_plan || '').trim() !== ''"
                                                            class="motivo-rechazo-wrapper"
                                                            @mouseenter="verificarOverflowMotivo($event, concentrado.motivo_rechazo_plan)"
                                                            @mouseleave="ocultarTooltipMotivo">
                                                            <span class="motivo-rechazo-texto">
                                                                <i class="bi bi-chat-left-text-fill"></i>
                                                                {{ concentrado.motivo_rechazo_plan }}
                                                            </span>
                                                        </div>
                                                    </template>
                                                </div>
                                            </td>

                                            <td class="celda-centrada">
                                                <div class="status-impl-grupo">
                                                    <span class="porcentaje-pill">{{ concentrado.cumplimiento }}%</span>

                                                    <button
                                                        v-show="concentrado.cumplimiento < 99 || concentrado.cumplimiento =='' || concentrado.status!='En Implementación' && concentrado.status!='Implementada'"
                                                        type="button"
                                                        class="btn-analista btn-analista-disabled"
                                                        title="Subir PPT (Deshabilitado)"
                                                        disabled>
                                                        <i class="bi bi-paperclip"></i>
                                                        <span>{{ concentrado.cantidadPPT }}</span>
                                                    </button>

                                                    <button
                                                        v-show="concentrado.cantidadPPT == 0 && concentrado.cumplimiento >= 99 && concentrado.status=='En Implementación' || concentrado.cantidadPPT == 0 && concentrado.cumplimiento >= 99 && concentrado.status=='Implementada'"
                                                        type="button"
                                                        class="btn-analista btn-analista-primary"
                                                        title="Subir PPT"
                                                        @click="modal_subir_ver_documentos('Subir',concentrado.id,concentrado.folio,'ppt',concentrado.cantidadPPT)">
                                                        <i class="bi bi-paperclip"></i>
                                                        <span>{{ concentrado.cantidadPPT }}</span>
                                                    </button>

                                                    <button
                                                        v-show="concentrado.cantidadPPT != 0 && concentrado.cumplimiento >= 99 && concentrado.status=='En Implementación' || concentrado.cantidadPPT != 0 && concentrado.cumplimiento >= 99 && concentrado.status=='Implementada'"
                                                        type="button"
                                                        class="btn-analista btn-analista-success"
                                                        title="Subir PPT"
                                                        @click="modal_subir_ver_documentos('Subir',concentrado.id,concentrado.folio,'ppt',concentrado.cantidadPPT)">
                                                        <i class="bi bi-paperclip"></i>
                                                        <span>{{ concentrado.cantidadPPT }}</span>
                                                    </button>

                                                    <button
                                                        v-show="concentrado.dias_restantes > 7"
                                                        type="button"
                                                        class="btn-analista btn-analista-warning"
                                                        title="En tiempo"
                                                        @click="datos_modal_factibilidad('En Implementación',concentrado.id,concentrado.folio,concentrado.numero_nomina, concentrado.status,concentrado.respuesta_analista,concentrado.check_mc,concentrado.validacion_de_impacto)">
                                                        <i class="bi bi-pencil"></i>
                                                        <span>{{ concentrado.status }}</span>
                                                    </button>

                                                    <button
                                                        v-show="concentrado.dias_restantes >= 0 && concentrado.dias_restantes <= 7"
                                                        type="button"
                                                        class="btn-analista btn-analista-orange"
                                                        title="Por Vencer"
                                                        @click="datos_modal_factibilidad('En Implementación',concentrado.id,concentrado.folio,concentrado.numero_nomina, concentrado.status,concentrado.respuesta_analista,concentrado.check_mc,concentrado.validacion_de_impacto)">
                                                        <i class="bi bi-pencil"></i>
                                                        <span>{{ concentrado.status }}</span>
                                                    </button>

                                                    <button
                                                        v-show="concentrado.dias_restantes < 0"
                                                        type="button"
                                                        class="btn-analista btn-analista-danger"
                                                        title="Vencida"
                                                        @click="datos_modal_factibilidad('En Implementación',concentrado.id,concentrado.folio,concentrado.numero_nomina, concentrado.status,concentrado.respuesta_analista,concentrado.check_mc,concentrado.validacion_de_impacto)">
                                                        <i class="bi bi-pencil"></i>
                                                        <span>{{ concentrado.status }}</span>
                                                    </button>
                                                </div>
                                            </td>

                                            <td class="celda-centrada">
                                                <span
                                                    class="dias-pill"
                                                    :class="{
                                                        'dias-ok': concentrado.dias_restantes > 7,
                                                        'dias-por-vencer': concentrado.dias_restantes >= 0 && concentrado.dias_restantes <= 7,
                                                        'dias-vencida': concentrado.dias_restantes < 0
                                                    }">
                                                    {{ concentrado.dias_restantes }}
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    </div>
                    <!--fin contenido principal analista gonher-->
                    <!-- Factibilidad -->
                    <modal-base
                        :mostrar="modalActivo === 'factibilidad'"
                        titulo="FACTIBILIDAD Y PLAN DE TRABAJO"
                        :subtitulo="'Folio: ' + folio"
                        icono="bi-clipboard2-check"
                        tamano="xl"
                        @cerrar="cerrarModal">

                        <div class="modal-seccion-card">
                            <h5 class="modal-seccion-titulo">
                                <i class="bi bi-info-circle-fill"></i> Detalles de la Sugerencia
                            </h5>

                            <template v-for="(concentrado, index) in concentrado_sugerencias_pendiente_implementacion" :key="'impl-' + concentrado.id">
                                <div v-if="concentrado.id == id_concentrado_general" class="resumen-sugerencia-grid">
                                    <div class="resumen-item resumen-item-full">
                                        <span class="resumen-label">Nombre de la Sugerencia</span>
                                        <span class="resumen-valor">{{ concentrado.nombre_sugerencia }}</span>
                                    </div>
                                    <div class="resumen-item resumen-item-full">
                                        <span class="resumen-label">Situación Actual</span>
                                        <span class="resumen-valor">{{ concentrado.situacion_actual }}</span>
                                    </div>
                                    <div class="resumen-item resumen-item-full">
                                        <span class="resumen-label">Idea Propuesta</span>
                                        <span class="resumen-valor">{{ concentrado.idea_propuesta }}</span>
                                    </div>
                                    <div class="resumen-item">
                                        <span class="resumen-label">Colaborador</span>
                                        <span class="resumen-valor">{{ concentrado.colaborador }}</span>
                                    </div>
                                    <div class="resumen-item">
                                        <span class="resumen-label">No. de Nómina</span>
                                        <span class="resumen-valor">{{ concentrado.numero_nomina }}</span>
                                    </div>
                                    <div class="resumen-item">
                                        <span class="resumen-label">Puesto</span>
                                        <span class="resumen-valor">{{ concentrado.puesto }}</span>
                                    </div>
                                    <div class="resumen-item">
                                        <span class="resumen-label">Área</span>
                                        <span class="resumen-valor">{{ concentrado.area }}</span>
                                    </div>
                                    <div class="resumen-item">
                                        <span class="resumen-label">Subárea</span>
                                        <span class="resumen-valor">{{ concentrado.subarea }}</span>
                                    </div>
                                    <div class="resumen-item">
                                        <span class="resumen-label">Fecha de Sugerencia</span>
                                        <span class="resumen-valor">{{ concentrado.fecha_de_sugerencia }}</span>
                                    </div>
                                </div>
                            </template>

                            <template v-for="(concentrado, index) in concentrado_sugerencias_pendiente_factibilidad" :key="'fact-' + concentrado.id">
                                <div v-if="concentrado.id == id_concentrado_general" class="resumen-sugerencia-grid">
                                    <div class="resumen-item resumen-item-full">
                                        <span class="resumen-label">Nombre de la Sugerencia</span>
                                        <span class="resumen-valor">{{ concentrado.nombre_sugerencia }}</span>
                                    </div>
                                    <div class="resumen-item resumen-item-full">
                                        <span class="resumen-label">Situación Actual</span>
                                        <span class="resumen-valor">{{ concentrado.situacion_actual }}</span>
                                    </div>
                                    <div class="resumen-item resumen-item-full">
                                        <span class="resumen-label">Idea Propuesta</span>
                                        <span class="resumen-valor">{{ concentrado.idea_propuesta }}</span>
                                    </div>
                                    <div class="resumen-item">
                                        <span class="resumen-label">Colaborador</span>
                                        <span class="resumen-valor">{{ concentrado.colaborador }}</span>
                                    </div>
                                    <div class="resumen-item">
                                        <span class="resumen-label">No. de Nómina</span>
                                        <span class="resumen-valor">{{ concentrado.numero_nomina }}</span>
                                    </div>
                                    <div class="resumen-item">
                                        <span class="resumen-label">Puesto</span>
                                        <span class="resumen-valor">{{ concentrado.puesto }}</span>
                                    </div>
                                    <div class="resumen-item">
                                        <span class="resumen-label">Área</span>
                                        <span class="resumen-valor">{{ concentrado.area }}</span>
                                    </div>
                                    <div class="resumen-item">
                                        <span class="resumen-label">Subárea</span>
                                        <span class="resumen-valor">{{ concentrado.subarea }}</span>
                                    </div>
                                    <div class="resumen-item">
                                        <span class="resumen-label">Fecha de Sugerencia</span>
                                        <span class="resumen-valor">{{ concentrado.fecha_de_sugerencia }}</span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="modal-seccion-card" v-if="documentos.length > 0">
                            <h5 class="modal-seccion-titulo">
                                <i class="bi bi-paperclip"></i> Documentos Adjuntos ({{ documentos.length }})
                            </h5>
                            <div v-for="(documento, index) in documentos" :key="index" style="margin-bottom: 14px;">
                                <span class="badge-analista badge-analista-neutral" style="margin-bottom: 8px;">Documento {{ index + 1 }}</span>
                                <iframe :src="documentos[index]" class="doc-iframe-box"></iframe>
                            </div>
                        </div>

                        <!-- 3. BOTONES DE DICTAMEN -->
                        <div class="dictamen-bar" v-show="status != 'En Implementación' && status != 'Implementada'">
                            <button
                                type="button"
                                class="btn-analista btn-analista-success btn-analista-lg"
                                @click="factible = true, no_factible = false, repuestaFactibleNoFactible('Factible')">
                                <i class="bi bi-check-circle-fill"></i> Factible
                            </button>
                            <button
                                type="button"
                                class="btn-analista btn-analista-warning btn-analista-lg"
                                @click="no_factible = true, factible = false, repuestaFactibleNoFactible('No Factible')">
                                <i class="bi bi-x-circle-fill"></i> No Factible
                            </button>
                        </div>

                        <!-- 4. ESPACIO FACTIBLE -->
                        <template v-if="factible == true">
                            <!-- Formulario de Impacto -->
                            <div class="modal-seccion-card modal-seccion-factible">
                                <h5 class="modal-seccion-titulo">
                                    <i class="bi bi-bar-chart-fill"></i> Formulario de Impacto (Factible)
                                </h5>

                                <div class="form-analista-grid">
                                    <div class="form-analista-campo">
                                        <label class="form-analista-label">Impacto Primario (*)</label>
                                        <select class="form-analista-control" v-model="impacto_primario" :disabled="deshabilitar">
                                            <option value="">Seleccione una opción..</option>
                                            <option v-for="lista in lista_impacto" :key="lista.id">{{ lista.impacto }}</option>
                                        </select>
                                    </div>

                                    <div class="form-analista-campo">
                                        <label class="form-analista-label">Impacto Secundario</label>
                                        <select class="form-analista-control" v-model="impacto_secundario" :disabled="deshabilitar">
                                            <option value="">Seleccione una opción..</option>
                                            <option v-for="lista in lista_impacto" :key="lista.id">{{ lista.impacto }}</option>
                                        </select>
                                    </div>

                                    <div class="form-analista-campo">
                                        <label class="form-analista-label">Tipo de Desperdicio (*)</label>
                                        <select class="form-analista-control" v-model="tipo_desperdicio" :disabled="deshabilitar">
                                            <option value="">Seleccione una opción..</option>
                                            <option v-for="lista in lista_tipo_desperdicio" :key="lista.id">{{ lista.tipo_de_desperdicio }}</option>
                                        </select>
                                    </div>

                                    <div class="form-analista-campo">
                                        <label class="form-analista-label">Tipo de Impacto (*)</label>
                                        <select class="form-analista-control" v-model="tipo_impacto" :disabled="deshabilitar">
                                            <option value="">Seleccione una opción..</option>
                                            <option value="Cuantitativo">Cuantitativo</option>
                                            <option value="Cualitativo">Cualitativo</option>
                                        </select>
                                    </div>

                                    <div class="form-analista-campo">
                                        <label class="form-analista-label">Objetivos de Calidad y M.A. (*)</label>
                                        <div class="checklist-analista-box">
                                            <small style="color: var(--rojo-primario); font-weight: 600;">{{ var_objetivo_de_calidadMA }}</small>
                                            <ul>
                                                <li v-for="objetivo_de_calidad in objetivo_de_calidadMA" :key="objetivo_de_calidad.objetivos_de_calidad">
                                                    <input type="checkbox" :value="objetivo_de_calidad.objetivos_de_calidad" v-model="var_objetivo_de_calidadMA" :disabled="deshabilitar">
                                                    <span>{{ objetivo_de_calidad.objetivos_de_calidad }}</span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="form-analista-campo">
                                        <div v-if="tipo_impacto == 'Cuantitativo'" class="form-analista-grid">
                                            <div class="form-analista-campo">
                                                <label class="form-analista-label">Indicador</label>
                                                <input v-model="indicador_cuanti" type="text" class="form-analista-control" :disabled="deshabilitar">
                                            </div>
                                            <div class="form-analista-campo">
                                                <label class="form-analista-label">Línea Base</label>
                                                <input v-model="linea_base_cuanti" type="text" class="form-analista-control" :disabled="deshabilitar">
                                            </div>
                                            <div class="form-analista-campo form-analista-campo-full">
                                                <label class="form-analista-label">Resultado Esperado</label>
                                                <input v-model="resultado_esperado_cuanti" type="text" class="form-analista-control" :disabled="deshabilitar">
                                            </div>
                                        </div>

                                        <div v-if="tipo_impacto == 'Cualitativo'" class="form-analista-campo">
                                            <label class="form-analista-label">Impacto Cualitativo</label>
                                            <textarea v-model="impacto_cualitativo" class="form-analista-control" :disabled="deshabilitar"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal-seccion-card modal-seccion-factible">
                                <div class="plan-toolbar">
                                    <h5 class="modal-seccion-titulo" style="margin: 0; border: none; padding: 0;">
                                        <i class="bi bi-list-task"></i> Plan de Trabajo
                                    </h5>
                                    <button
                                        v-show="deshabilitar == false"
                                        type="button"
                                        class="btn-analista btn-analista-success"
                                        @click="nueva_actividad = true, editarActividad(0)">
                                        <i class="bi bi-plus-circle"></i> Nueva Actividad
                                    </button>
                                </div>

                                <div class="analista-table-wrapper" style="max-height: 340px; border: 1px solid var(--borde-suave); border-radius: 10px;">
                                    <table class="tabla-analista">
                                        <thead>
                                            <tr>
                                                <th scope="col">Acciones</th>
                                                <th scope="col">No. Actividad</th>
                                                <th scope="col">Descripción Actividad</th>
                                                <th scope="col">Responsable</th>
                                                <th scope="col">Fecha de Inicio</th>
                                                <th scope="col">Fecha de Cierre</th>
                                                <th scope="col">Comentarios</th>
                                                <th scope="col">% Porcentaje</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="fila-nueva-actividad" v-show="nueva_actividad">
                                                <td class="celda-centrada">
                                                    <div class="status-impl-grupo">
                                                        <button type="button" class="btn-analista btn-analista-danger" title="Cancelar" @click="nueva_actividad = false">
                                                            <i class="bi bi-x-circle"></i>
                                                        </button>
                                                        <button type="button" class="btn-analista btn-analista-primary" title="Guardar" @click="guardarEditarActividad('nuevo', '')">
                                                            <i class="bi bi-check-circle"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                                <th scope="row" class="celda-indice">{{ numero_nueva_actividad }}</th>
                                                <td>
                                                    <textarea class="form-analista-control" v-model="descripcion_actividad"></textarea>
                                                </td>
                                                <td>
                                                    <div class="responsable-select-grupo">
                                                        <select class="form-analista-control" v-model="responsable_plan">
                                                            <option value="" disabled>Seleccione Responsable...</option>
                                                            <option v-for="responsable in lista_responsable_plan" :key="responsable.nombre" :value="responsable.nombre">{{ responsable.nombre }}</option>
                                                        </select>
                                                        <button
                                                            type="button"
                                                            class="btn-analista btn-analista-success"
                                                            title="Dar de alta nuevo responsable"
                                                            @click="abrirModal('altaUsuario', 'factibilidad')">
                                                            <i class="bi bi-person-plus-fill"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                                <td><input class="form-analista-control" type="date" v-model="fecha_inicial_actividad"></td>
                                                <td><input class="form-analista-control" type="date" v-model="fecha_final_actividad"></td>
                                                <td>
                                                    <textarea class="form-analista-control" v-model="comentarios_actividad" placeholder="Comentarios (opcional)..."></textarea>
                                                </td>
                                                <td class="celda-centrada">0%</td>
                                            </tr>

                                            <tr v-for="(actividades, index) in concentrado_actividades" :key="actividades.id || index">
                                                <td class="celda-centrada">
                                                    <div class="status-impl-grupo">
                                                        <button v-show="deshabilitar == false" type="button" class="btn-analista btn-analista-danger" title="Eliminar" @click="eliminarActividad(actividades.id)">
                                                            <i class="bi bi-trash3-fill"></i>
                                                        </button>
                                                        <button v-if="id_actualizar == index + 1" type="button" class="btn-analista btn-analista-neutral" title="Cancelar" @click="editarActividad('')">
                                                            <i class="bi bi-x-circle"></i>
                                                        </button>
                                                        <button v-show="deshabilitar == false" type="button" class="btn-analista btn-analista-warning" title="Editar" @click="editarActividad(index + 1)">
                                                            <i class="bi bi-pen"></i>
                                                        </button>
                                                        <button v-if="id_actualizar == index + 1" type="button" class="btn-analista btn-analista-primary" title="Guardar" @click="guardarEditarActividad('actualizar', actividades.id)">
                                                            <i class="bi bi-check-circle"></i>
                                                        </button>
                                                    </div>
                                                </td>

                                                <th scope="row" class="celda-indice">
                                                    <span v-show="actualizar == true || check_mc == 'Aceptado' || deshabilitar == true">{{ index + 1 }}</span>
                                                    <select
                                                        :id="'select' + index"
                                                        class="form-analista-control"
                                                        style="width: 68px; padding: 5px 8px;"
                                                        v-show="actualizar == false && check_mc != 'Aceptado' && deshabilitar != true"
                                                        @change="ordenarActividades(index)"
                                                        title="Cambiar posición">
                                                        <option :value="index + 1" disabled selected>{{ index + 1 }}</option>
                                                        <option :value="numero - 1" v-for="numero in numero_actividad" :key="numero">{{ numero }}</option>
                                                    </select>
                                                </th>

                                                <td class="celda-nombre-sug">
                                                    <textarea v-if="id_actualizar == index + 1" v-model="descripcion_actividad" class="form-analista-control"></textarea>
                                                    <span v-else>{{ actividades.actividad }}</span>
                                                </td>

                                                <td>
                                                    <div v-if="id_actualizar == index + 1" class="responsable-select-grupo">
                                                        <select class="form-analista-control" v-model="responsable_plan">
                                                            <option value="" disabled>Seleccione responsable..</option>
                                                            <option v-for="responsable in lista_responsable_plan" :key="responsable.nombre" :value="responsable.nombre">{{ responsable.nombre }}</option>
                                                        </select>
                                                        <button
                                                            type="button"
                                                            class="btn-analista btn-analista-success"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalAltaUsuario"
                                                            title="Dar de alta nuevo responsable">
                                                            <i class="bi bi-person-plus-fill"></i>
                                                        </button>
                                                    </div>
                                                    <span v-else>{{ actividades.responsable }}</span>
                                                </td>

                                                <td class="celda-fecha">
                                                    <input v-if="id_actualizar == index + 1" class="form-analista-control" v-model="fecha_inicial_actividad" type="date">
                                                    <span v-else>{{ actividades.fecha_inicial }}</span>
                                                </td>

                                                <td class="celda-fecha">
                                                    <input v-if="id_actualizar == index + 1" class="form-analista-control" v-model="fecha_final_actividad" type="date">
                                                    <span v-else>{{ actividades.fecha_final }}</span>
                                                </td>

                                                <td class="celda-nombre-sug">
                                                    <textarea v-if="id_actualizar == index + 1" v-model="comentarios_actividad" class="form-analista-control" placeholder="Comentarios (opcional)..."></textarea>
                                                    <span v-else>{{ actividades.comentarios || '-' }}</span>
                                                </td>

                                                <td class="celda-centrada">
                                                    <select
                                                        :id="'select' + actividades.id"
                                                        class="form-analista-control"
                                                        style="min-width: 84px; padding: 6px 8px;"
                                                        @change="actualizarPorcentajeEnActividad(actividades.id)"
                                                        v-show="actualizar == false && status == 'En Implementación' && check_mc == 'Aceptado' && bandera_btn_finalizar != 'mostrar'">
                                                        <option disabled selected>{{ actividades.porcentaje }}%</option>
                                                        <option value="0">0%</option>
                                                        <option value="10">10%</option>
                                                        <option value="20">20%</option>
                                                        <option value="30">30%</option>
                                                        <option value="40">40%</option>
                                                        <option value="50">50%</option>
                                                        <option value="60">60%</option>
                                                        <option value="70">70%</option>
                                                        <option value="80">80%</option>
                                                        <option value="90">90%</option>
                                                        <option value="100">100%</option>
                                                    </select>
                                                    <span class="porcentaje-pill" v-show="status != 'En Implementación' && check_mc != 'Aceptado'">{{ actividades.porcentaje }}%</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="fecha-compromiso-bar">
                                    <div class="fecha-compromiso-grupo">
                                        <label class="form-analista-label" style="margin: 0;">FECHA COMPROMISO:</label>
                                        <input
                                            class="form-analista-control"
                                            style="width: auto;"
                                            type="date"
                                            v-model="fecha_compromiso"
                                            @change="guardarFechaCompromiso"
                                            :disabled="deshabilitar">
                                    </div>

                                    <button
                                        type="button"
                                        class="btn-analista btn-analista-success btn-analista-lg"
                                        v-show="numero_actividad > 0 && bandera_btn_finalizar == 'mostrar' || numero_actividad > 0 && check_mc == ''"
                                        @click="checkPlanActividades">
                                        <i class="bi bi-send-check"></i> Finalizar Plan
                                    </button>
                                </div>

                                <div class="alerta-analista alerta-analista-warning" v-if="(numero_actividad > 0 && bandera_btn_finalizar != 'mostrar' && check_mc == 'Pendiente') || (numero_actividad > 0 && bandera_btn_finalizar != 'mostrar' && check_mc == 'Corregido')">
                                    <i class="bi bi-hourglass-split"></i> Su plan de trabajo está siendo revisado por Mejora Continua.
                                </div>
                                <div class="alerta-analista alerta-analista-danger" v-if="numero_actividad > 0 && bandera_btn_finalizar != 'mostrar' && check_mc == 'Rechazado'">
                                    <i class="bi bi-exclamation-octagon-fill"></i> Su plan fue rechazado por Mejora Continua.
                                </div>
                                <div class="alerta-analista alerta-analista-success" v-if="numero_actividad > 0 && bandera_btn_finalizar != 'mostrar' && check_mc == 'Aceptado'">
                                    <i class="bi bi-check-circle-fill"></i> Su plan fue aceptado, favor de ejecutar en tiempo y forma.
                                </div>
                            </div>
                        </template>

                        <template v-if="no_factible == true">
                            <div class="modal-seccion-card modal-seccion-nofactible">
                                <h5 class="modal-seccion-titulo">
                                    <i class="bi bi-exclamation-triangle-fill"></i> Dictamen: No Factible
                                </h5>

                                <!-- Causa y tipo de cierre -->
                                <form id="formNoFactibilidad" @submit.prevent="guardarNofactibilidad()" class="form-analista-grid">
                                    <div class="form-analista-campo form-analista-campo-full">
                                        <label class="form-analista-label">Causa de No Factibilidad (*)</label>
                                        <textarea class="form-analista-control" v-model="causa_no_factibilidad" required></textarea>
                                    </div>

                                    <!-- <div class="form-analista-campo form-analista-campo-full">
                                    <label class="form-analista-label">Tipo de Cierre (*)</label>
                                    <select class="form-analista-control" v-model="var_tipo_de_cierre" required>
                                        <option value="" disabled>Seleccione una opción..</option>
                                        <option v-for="lista in tipo_de_cierre" :key="lista">{{ lista }}</option>
                                    </select>
                                </div> -->
                                </form>

                                <!-- Subir evidencia opcional -->
                                <form @submit.prevent="uploadFile('admin')" style="margin-bottom: 18px;">
                                    <label class="form-analista-label" style="margin-bottom: 8px; display: block;">
                                        Adjuntar Evidencia de No Factibilidad (Opcional)
                                    </label>

                                    <div
                                        class="dropzone-analista"
                                        :class="{
                                        'dropzone-dragover': arrastrandoNoFactible,
                                        'dropzone-loading': subiendoArchivoNoFactible
                                    }"
                                        @dragenter.prevent="arrastrandoNoFactible = true"
                                        @dragover.prevent="arrastrandoNoFactible = true"
                                        @dragleave.prevent="alSalirDropzoneNoFactible($event)"
                                        @drop.prevent="soltarArchivosNoFactible($event)">

                                        <div v-if="subiendoArchivoNoFactible" class="dropzone-loading-box">
                                            <div class="spinner-border text-danger" role="status" style="width: 2rem; height: 2rem;">
                                                <span class="visually-hidden">Subiendo...</span>
                                            </div>
                                            <span class="dropzone-loading-texto">Subiendo archivo(s), por favor espere...</span>
                                        </div>

                                        <template v-else>
                                            <i
                                                class="bi"
                                                :class="arrastrandoNoFactible ? 'bi-file-earmark-arrow-down-fill' : 'bi-cloud-arrow-up'"
                                                style="font-size: 2rem; color: var(--rojo-primario);">
                                            </i>
                                            <span style="font-size: 0.84rem; font-weight: 600; color: var(--texto-oscuro);">
                                                {{ arrastrandoNoFactible ? 'Suelta aquí tus archivos para subirlos' : 'Arrastra y suelta tus archivos aquí o selecciónalos manualmente' }}
                                            </span>
                                            <input type="file" ref="docopcionalnofactibilidad" multiple :disabled="subiendoArchivoNoFactible">
                                            <span class="dropzone-ext-hint">Formatos permitidos: .png, .jpeg, .jpg, .pdf, .doc, .docx, .ppt, .pptx</span>
                                        </template>

                                        <button
                                            type="submit"
                                            name="upload"
                                            class="btn-analista btn-analista-success"
                                            :disabled="subiendoArchivoNoFactible">
                                            <template v-if="subiendoArchivoNoFactible">
                                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                <span>Subiendo...</span>
                                            </template>
                                            <template v-else>
                                                <i class="bi bi-cloud-arrow-up"></i>
                                                <span>Subir Archivos</span>
                                            </template>
                                        </button>
                                    </div>
                                </form>

                                <!-- Botón Guardar No Factibilidad -->
                                <div class="form-analista-campo form-analista-campo-full" style="align-items: center; margin-top: 1rem;">
                                    <button
                                        type="submit"
                                        form="formNoFactibilidad"
                                        class="btn-analista btn-analista-rojo btn-analista-lg"
                                        :disabled="subiendoArchivoNoFactible">
                                        <i class="bi bi-save"></i> Guardar No Factibilidad
                                    </button>
                                </div>

                                <!-- Evidencia opcional cargada -->
                                <div v-show="documento_opcional.length > 0" style="margin-top: 18px;">
                                    <label class="form-analista-label">Evidencia Cargada</label>
                                    <div class="docs-grid-analista">
                                        <div class="doc-card-analista" v-for="(ruta_documento, index) in documento_opcional" :key="index">
                                            <span class="doc-card-nombre">{{ nombre_de_descarga = ruta_documento.slice((ruta_documento.lastIndexOf('/') - 1) + 2) }}</span>
                                            <a :href="ruta_documento" :download="nombre_de_descarga">
                                                <img src="img/descargar_archivo.png" alt="Descargar" style="width: 72px; height: 72px; object-fit: contain;">
                                            </a>
                                            <button type="button" class="btn-analista btn-analista-danger" @click="eliminarDocumento(ruta_documento)">
                                                <i class="bi bi-trash3-fill"></i> Eliminar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>

                    </modal-base>
                    <!--FIN ESPACIO FACTIBLE-->
                    <!--modal PPT-->
                    <modal-base
                        :mostrar="modalActivo === 'ppt'"
                        :titulo="titulo_modal || 'Subir / Ver Documentos'"
                        :subtitulo="'Folio: ' + folio_carpeta_doc"
                        icono="bi-file-earmark-arrow-up"
                        tamano="lg"
                        @cerrar="cerrarModal">

                        <div class="modal-seccion-card" v-if="contenido_modal_agregar_eliminar == 'Subir'">
                            <form @submit.prevent="SubirPPT('analista')">
                                <!-- Zona de carga -->
                                <div class="dropzone-analista">
                                    <i class="bi bi-cloud-arrow-up" style="font-size: 2rem; color: var(--rojo-primario);"></i>
                                    <input type="file" ref="archivosydocumentos" multiple required>
                                    <span class="dropzone-ext-hint">{{ extensiones_valida }}</span>
                                    <button type="submit" name="upload" class="btn-analista btn-analista-primary btn-analista-lg">
                                        <i class="bi bi-upload"></i> Subir Archivos
                                    </button>
                                </div>

                                <!-- Archivos cargados -->
                                <div v-show="fileppt.length > 0 && cual_documento == 'ppt'" style="margin-top: 18px;">
                                    <h5 class="modal-seccion-titulo">
                                        <i class="bi bi-folder2-open"></i> Documentos Cargados ({{ fileppt.length }})
                                    </h5>

                                    <div class="docs-grid-analista">
                                        <div class="doc-card-analista" v-for="(fileppts, index) in fileppt" :key="index">
                                            <span class="badge-analista badge-analista-neutral">Documento {{ index + 1 }}</span>

                                            <span class="doc-card-nombre">
                                                {{ fileppts.substr(fileppts.lastIndexOf('/') + 1) }}
                                            </span>

                                            <a :href="fileppts" :download="fileppts.substr(fileppts.lastIndexOf('/') + 1)">
                                                <img v-if="fileppts.substr(fileppts.lastIndexOf('.') + 1).trim() == 'ppt' || fileppts.substr(fileppts.lastIndexOf('.') + 1).trim() == 'pptx'"
                                                    src="img/descargar_ppt.png" alt="PPT" style="width: 76px; height: 76px; object-fit: contain;">
                                                <img v-if="fileppts.substr(fileppts.lastIndexOf('.') + 1).trim() == 'xls' || fileppts.substr(fileppts.lastIndexOf('.') + 1).trim() == 'xlsx'"
                                                    src="img/descargar_excel.png" alt="Excel" style="width: 76px; height: 76px; object-fit: contain;">
                                                <img v-if="fileppts.substr(fileppts.lastIndexOf('.') + 1).trim() == 'doc' || fileppts.substr(fileppts.lastIndexOf('.') + 1).trim() == 'docx'"
                                                    src="img/descargar_word.png" alt="Word" style="width: 76px; height: 76px; object-fit: contain;">
                                            </a>

                                            <button type="button" class="btn-analista btn-analista-danger" @click="eliminarPPT(fileppts)">
                                                <i class="bi bi-trash3-fill"></i> Eliminar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </modal-base>
                </div>
                <!--/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////VENTANA IMPACTO DE SUGERENCIAS-->
                <div v-if="ventana=='impactoSugerencia'">
                    <div class="cintilla-wrapper">
                        <div class="cintilla">
                            <div class="cintilla-titulo-grupo">
                                <span class="cintilla-icono">
                                    <i class="bi bi-bar-chart-line"></i>
                                </span>
                                <h2 class="cintilla-texto">CONCENTRADO IMPACTO DE SUGERENCIAS</h2>
                            </div>
                            <span class="cintilla-usuario-pill">
                                <i class="bi bi-person-circle"></i>
                                Analista: <?php echo $_SESSION['nombre']; ?>
                            </span>
                        </div>
                    </div>

                    <div class="impacto-wrapper">
                        <section class="analista-tabla-card">
                            <div class="analista-tabla-header">
                                <div class="analista-tabla-titulo-box">
                                    <span class="analista-tabla-icono">
                                        <i class="bi bi-graph-up-arrow"></i>
                                    </span>

                                    <div>
                                        <h3 class="analista-tabla-titulo">Sugerencias Pendientes de Impacto</h3>
                                        <span class="analista-tabla-subtitulo"><?php echo $_SESSION['nombre']; ?></span>
                                    </div>
                                </div>
                                <span class="analista-contador-pill">
                                    {{ concentrado_sugerencias_pendiente_impacto.length }} registro(s)
                                </span>
                            </div>

                            <div class="impacto-table-wrapper">
                                <table class="tabla-analista">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="col-sticky-impacto">Editar / Guardar</th>
                                            <th scope="col">Folio</th>
                                            <th scope="col">Nombre de Sugerencia</th>
                                            <th scope="col">Analista de Factibilidad</th>
                                            <th scope="col">Planta</th>
                                            <th scope="col">Área</th>
                                            <th scope="col">Subárea</th>
                                            <th scope="col">Fecha Real de Cierre</th>
                                            <th scope="col">Indicador</th>
                                            <th scope="col">Unidades</th>
                                            <th scope="col">Línea Base</th>
                                            <th scope="col">Periodo de Medición</th>
                                            <th scope="col">Mes 1</th>
                                            <th scope="col">Mes 2</th>
                                            <th scope="col">Mes 3</th>
                                            <th scope="col">Mes 4</th>
                                            <th scope="col">Mes 5</th>
                                            <th scope="col">Mes 6</th>
                                            <th scope="col">Mes 7</th>
                                            <th scope="col">Mes 8</th>
                                            <th scope="col">Mes 9</th>
                                            <th scope="col">Mes 10</th>
                                            <th scope="col">Mes 11</th>
                                            <th scope="col">Mes 12</th>
                                            <th scope="col">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="concentrado_sugerencias_pendiente_impacto.length === 0">
                                            <td colspan="25" class="celda-vacia-analista">
                                                No tienes sugerencias pendientes de medición de impacto
                                            </td>
                                        </tr>

                                        <tr
                                            v-for="(pendiente_impacto, index) in concentrado_sugerencias_pendiente_impacto"
                                            :key="(pendiente_impacto.id || index) + '-' + pendiente_impacto.orden"
                                            :class="{ 'fila-impacto-orden2': pendiente_impacto.orden == 2 }">
                                            <td class="col-sticky-impacto celda-entrada">
                                                <div class="status-impl-grupo">
                                                    <button
                                                        v-show="btn_actualizar == true"
                                                        v-if="id_actualiza == index + 1"
                                                        type="button"
                                                        class="btn-analista btn-analista-danger"
                                                        title="Cancelar"
                                                        @click="editarIndicador('', '')">
                                                        <i class="bi bi-x-circle"></i>
                                                    </button>

                                                    <button
                                                        v-show="btn_actualizar == false"
                                                        type="button"
                                                        class="btn-analista btn-analista-warning"
                                                        title="Editar"
                                                        @click="editarIndicador(pendiente_impacto.id, index + 1, pendiente_impacto.orden)">
                                                        <i class="bi bi-pen"></i>
                                                    </button>

                                                    <button
                                                        v-if="id_actualiza == index + 1"
                                                        type="button"
                                                        class="btn-analista btn-analista-primary"
                                                        title="Guardar"
                                                        @click="guardarEditarIndicador(pendiente_impacto.id, pendiente_impacto.folio, pendiente_impacto.orden)">
                                                        <i class="bi bi-check-circle"></i>
                                                    </button>

                                                    <button
                                                        v-show="btn_actualizar == false && pendiente_impacto.orden == 2"
                                                        type="button"
                                                        class="btn-analista btn-analista-success"
                                                        title="Nuevo Impacto"
                                                        @click="duplicarImpacto(pendiente_impacto.folio)">
                                                        <i class="bi bi-plus-lg"></i>
                                                    </button>
                                                </div>
                                            </td>

                                            <td class="celda-folio">{{ pendiente_impacto.folio }}</td>
                                            <td class="ceda-nombre-sug">{{ pendiente_impacto.nombre_sugerencia }}</td>
                                            <td class="celda-centrada">{{ pendiente_impacto.analista_de_factibilidad }}</td>
                                            <td class="celda-centrada">{{ pendiente_impacto.planta }}</td>
                                            <td class="celda-centrada">{{ pendiente_impacto.area }}</td>
                                            <td class="celda-centrada">{{ pendiente_impacto.subarea }}</td>
                                            <td class="celda-fecha">{{ pendiente_impacto.fecha_real_cierre }}</td>

                                            <td>
                                                <input v-if="id_actualiza == index + 1" class="input-impacto-tabla" v-model="indicador" type="text">
                                                <template v-else v-for="concentrado_impacto_midiendo in concentrado_impacto_sugerencias_midiendo">
                                                    <input
                                                        v-if="concentrado_impacto_midiendo.id_concentrado == pendiente_impacto.id && pendiente_impacto.orden == concentrado_impacto_midiendo.orden"
                                                        :value="concentrado_impacto_midiendo.indicador"
                                                        class="input-impacto-tabla"
                                                        type="text"
                                                        disabled>
                                                </template>
                                            </td>

                                            <td>
                                                <input v-if="id_actualiza == index + 1" class="input-impacto-tabla" v-model="unidades" type="text">
                                                <template v-else v-for="concentrado_impacto_midiendo in concentrado_impacto_sugerencias_midiendo">
                                                    <input
                                                        v-if="concentrado_impacto_midiendo.id_concentrado == pendiente_impacto.id && pendiente_impacto.orden == concentrado_impacto_midiendo.orden"
                                                        :value="concentrado_impacto_midiendo.unidades"
                                                        class="input-impacto-tabla"
                                                        type="text"
                                                        disabled>
                                                </template>
                                            </td>

                                            <td>
                                                <input v-if="id_actualiza == index + 1" class="input-impacto-tabla" v-model="linea_base" type="text">
                                                <template v-else v-for="concentrado_impacto_midiendo in concentrado_impacto_sugerencias_midiendo">
                                                    <input
                                                        v-if="concentrado_impacto_midiendo.id_concentrado == pendiente_impacto.id && pendiente_impacto.orden == concentrado_impacto_midiendo.orden"
                                                        :value="concentrado_impacto_midiendo.linea_base"
                                                        class="input-impacto-tabla"
                                                        type="text"
                                                        disabled>
                                                </template>
                                            </td>

                                            <td>
                                                <select
                                                    v-if="id_actualiza == index + 1"
                                                    v-model="periodo_de_medicion"
                                                    @change="vaciarMeses(pendiente_impacto.id)"
                                                    class="input-impacto-tabla">
                                                    <option value="0" disabled>Seleccione Periodo..</option>
                                                    <option v-for="mes in 12" :key="mes" :value="mes">{{ mes }} Mes/es</option>
                                                </select>
                                                <template v-else v-for="concentrado_impacto_midiendo in concentrado_impacto_sugerencias_midiendo">
                                                    <input
                                                        v-if="concentrado_impacto_midiendo.id_concentrado == pendiente_impacto.id && pendiente_impacto.orden == concentrado_impacto_midiendo.orden"
                                                        :value="concentrado_impacto_midiendo.periodo + ' Mes/es'"
                                                        class="input-impacto-tabla"
                                                        type="text"
                                                        disabled>
                                                </template>
                                            </td>

                                            <td class="celda-mes-impacto">
                                                <div v-if="id_actualiza == index + 1" v-show="periodo_de_medicion >= 1" class="mes-card-box mes-editando">
                                                    <span class="mes-card-titulo">{{ pendiente_impacto.mes1 }}</span>
                                                    <input class="mes-card-input" type="text" v-model="mes1">
                                                </div>
                                                <template v-else v-for="concentrado_impacto_midiendo in concentrado_impacto_sugerencias_midiendo">
                                                    <div v-if="concentrado_impacto_midiendo.id_concentrado == pendiente_impacto.id && pendiente_impacto.orden == concentrado_impacto_midiendo.orden && concentrado_impacto_midiendo.periodo >= 1" class="mes-card-box">
                                                        <span class="mes-card-titulo">{{ pendiente_impacto.mes1 }}</span>
                                                        <input class="mes-card-input" :value="concentrado_impacto_midiendo.mes1" type="text" disabled>
                                                    </div>
                                                </template>
                                            </td>

                                            <td class="celda-mes-impacto">
                                                <div v-if="id_actualiza == index + 1" v-show="periodo_de_medicion >= 2" class="mes-card-box mes-editando">
                                                    <span class="mes-card-titulo">{{ pendiente_impacto.mes2 }}</span>
                                                    <input class="mes-card-input" type="text" v-model="mes2">
                                                </div>
                                                <template v-else v-for="concentrado_impacto_midiendo in concentrado_impacto_sugerencias_midiendo">
                                                    <div v-if="concentrado_impacto_midiendo.id_concentrado == pendiente_impacto.id && pendiente_impacto.orden == concentrado_impacto_midiendo.orden && concentrado_impacto_midiendo.periodo >= 2" class="mes-card-box">
                                                        <span class="mes-card-titulo">{{ pendiente_impacto.mes2 }}</span>
                                                        <input class="mes-card-input" :value="concentrado_impacto_midiendo.mes2" type="text" disabled>
                                                    </div>
                                                </template>
                                            </td>

                                            <td class="celda-mes-impacto">
                                                <div v-if="id_actualiza == index + 1" v-show="periodo_de_medicion >= 3" class="mes-card-box mes-editando">
                                                    <span class="mes-card-titulo">{{ pendiente_impacto.mes3 }}</span>
                                                    <input class="mes-card-input" type="text" v-model="mes3">
                                                </div>
                                                <template v-else v-for="concentrado_impacto_midiendo in concentrado_impacto_sugerencias_midiendo">
                                                    <div v-if="concentrado_impacto_midiendo.id_concentrado == pendiente_impacto.id && pendiente_impacto.orden == concentrado_impacto_midiendo.orden && concentrado_impacto_midiendo.periodo >= 3" class="mes-card-box">
                                                        <span class="mes-card-titulo">{{ pendiente_impacto.mes3 }}</span>
                                                        <input class="mes-card-input" :value="concentrado_impacto_midiendo.mes3" type="text" disabled>
                                                    </div>
                                                </template>
                                            </td>

                                            <td class="celda-mes-impacto">
                                                <div v-if="id_actualiza == index + 1" v-show="periodo_de_medicion >= 4" class="mes-card-box mes-editando">
                                                    <span class="mes-card-titulo">{{ pendiente_impacto.mes4 }}</span>
                                                    <input class="mes-card-input" type="text" v-model="mes4">
                                                </div>
                                                <template v-else v-for="concentrado_impacto_midiendo in concentrado_impacto_sugerencias_midiendo">
                                                    <div v-if="concentrado_impacto_midiendo.id_concentrado == pendiente_impacto.id && pendiente_impacto.orden == concentrado_impacto_midiendo.orden && concentrado_impacto_midiendo.periodo >= 4" class="mes-card-box">
                                                        <span class="mes-card-titulo">{{ pendiente_impacto.mes4 }}</span>
                                                        <input class="mes-card-input" :value="concentrado_impacto_midiendo.mes4" type="text" disabled>
                                                    </div>
                                                </template>
                                            </td>

                                            <td class="celda-mes-impacto">
                                                <div v-if="id_actualiza == index + 1" v-show="periodo_de_medicion >= 5" class="mes-card-box mes-editando">
                                                    <span class="mes-card-titulo">{{ pendiente_impacto.mes5 }}</span>
                                                    <input class="mes-card-input" type="text" v-model="mes5">
                                                </div>
                                                <template v-else v-for="concentrado_impacto_midiendo in concentrado_impacto_sugerencias_midiendo">
                                                    <div v-if="concentrado_impacto_midiendo.id_concentrado == pendiente_impacto.id && pendiente_impacto.orden == concentrado_impacto_midiendo.orden && concentrado_impacto_midiendo.periodo >= 5" class="mes-card-box">
                                                        <span class="mes-card-titulo">{{ pendiente_impacto.mes5 }}</span>
                                                        <input class="mes-card-input" :value="concentrado_impacto_midiendo.mes5" type="text" disabled>
                                                    </div>
                                                </template>
                                            </td>

                                            <td class="celda-mes-impacto">
                                                <div v-if="id_actualiza == index + 1" v-show="periodo_de_medicion >= 6" class="mes-card-box mes-editando">
                                                    <span class="mes-card-titulo">{{ pendiente_impacto.mes6 }}</span>
                                                    <input class="mes-card-input" type="text" v-model="mes6">
                                                </div>
                                                <template v-else v-for="concentrado_impacto_midiendo in concentrado_impacto_sugerencias_midiendo">
                                                    <div v-if="concentrado_impacto_midiendo.id_concentrado == pendiente_impacto.id && pendiente_impacto.orden == concentrado_impacto_midiendo.orden && concentrado_impacto_midiendo.periodo >= 6" class="mes-card-box">
                                                        <span class="mes-card-titulo">{{ pendiente_impacto.mes6 }}</span>
                                                        <input class="mes-card-input" :value="concentrado_impacto_midiendo.mes6" type="text" disabled>
                                                    </div>
                                                </template>
                                            </td>

                                            <td class="celda-mes-impacto">
                                                <div v-if="id_actualiza == index + 1" v-show="periodo_de_medicion >= 7" class="mes-card-box mes-editando">
                                                    <span class="mes-card-titulo">{{ pendiente_impacto.mes7 }}</span>
                                                    <input class="mes-card-input" type="text" v-model="mes7">
                                                </div>
                                                <template v-else v-for="concentrado_impacto_midiendo in concentrado_impacto_sugerencias_midiendo">
                                                    <div v-if="concentrado_impacto_midiendo.id_concentrado == pendiente_impacto.id && pendiente_impacto.orden == concentrado_impacto_midiendo.orden && concentrado_impacto_midiendo.periodo >= 7" class="mes-card-box">
                                                        <span class="mes-card-titulo">{{ pendiente_impacto.mes7 }}</span>
                                                        <input class="mes-card-input" :value="concentrado_impacto_midiendo.mes7" type="text" disabled>
                                                    </div>
                                                </template>
                                            </td>

                                            <td class="celda-mes-impacto">
                                                <div v-if="id_actualiza == index + 1" v-show="periodo_de_medicion >= 8" class="mes-card-box mes-editando">
                                                    <span class="mes-card-titulo">{{ pendiente_impacto.mes8 }}</span>
                                                    <input class="mes-card-input" type="text" v-model="mes8">
                                                </div>
                                                <template v-else v-for="concentrado_impacto_midiendo in concentrado_impacto_sugerencias_midiendo">
                                                    <div v-if="concentrado_impacto_midiendo.id_concentrado == pendiente_impacto.id && pendiente_impacto.orden == concentrado_impacto_midiendo.orden && concentrado_impacto_midiendo.periodo >= 8" class="mes-card-box">
                                                        <span class="mes-card-titulo">{{ pendiente_impacto.mes8 }}</span>
                                                        <input class="mes-card-input" :value="concentrado_impacto_midiendo.mes8" type="text" disabled>
                                                    </div>
                                                </template>
                                            </td>

                                            <td class="celda-mes-impacto">
                                                <div v-if="id_actualiza == index + 1" v-show="periodo_de_medicion >= 9" class="mes-card-box mes-editando">
                                                    <span class="mes-card-titulo">{{ pendiente_impacto.mes9 }}</span>
                                                    <input class="mes-card-input" type="text" v-model="mes9">
                                                </div>
                                                <template v-else v-for="concentrado_impacto_midiendo in concentrado_impacto_sugerencias_midiendo">
                                                    <div v-if="concentrado_impacto_midiendo.id_concentrado == pendiente_impacto.id && pendiente_impacto.orden == concentrado_impacto_midiendo.orden && concentrado_impacto_midiendo.periodo >= 9" class="mes-card-box">
                                                        <span class="mes-card-titulo">{{ pendiente_impacto.mes9 }}</span>
                                                        <input class="mes-card-input" :value="concentrado_impacto_midiendo.mes9" type="text" disabled>
                                                    </div>
                                                </template>
                                            </td>

                                            <td class="celda-mes-impacto">
                                                <div v-if="id_actualiza == index + 1" v-show="periodo_de_medicion >= 10" class="mes-card-box mes-editando">
                                                    <span class="mes-card-titulo">{{ pendiente_impacto.mes10 }}</span>
                                                    <input class="mes-card-input" type="text" v-model="mes10">
                                                </div>
                                                <template v-else v-for="concentrado_impacto_midiendo in concentrado_impacto_sugerencias_midiendo">
                                                    <div v-if="concentrado_impacto_midiendo.id_concentrado == pendiente_impacto.id && pendiente_impacto.orden == concentrado_impacto_midiendo.orden && concentrado_impacto_midiendo.periodo >= 10" class="mes-card-box">
                                                        <span class="mes-card-titulo">{{ pendiente_impacto.mes10 }}</span>
                                                        <input class="mes-card-input" :value="concentrado_impacto_midiendo.mes10" type="text" disabled>
                                                    </div>
                                                </template>
                                            </td>

                                            <td class="celda-mes-impacto">
                                                <div v-if="id_actualiza == index + 1" v-show="periodo_de_medicion >= 11" class="mes-card-box mes-editando">
                                                    <span class="mes-card-titulo">{{ pendiente_impacto.mes11 }}</span>
                                                    <input class="mes-card-input" type="text" v-model="mes11">
                                                </div>
                                                <template v-else v-for="concentrado_impacto_midiendo in concentrado_impacto_sugerencias_midiendo">
                                                    <div v-if="concentrado_impacto_midiendo.id_concentrado == pendiente_impacto.id && pendiente_impacto.orden == concentrado_impacto_midiendo.orden && concentrado_impacto_midiendo.periodo >= 11" class="mes-card-box">
                                                        <span class="mes-card-titulo">{{ pendiente_impacto.mes11 }}</span>
                                                        <input class="mes-card-input" :value="concentrado_impacto_midiendo.mes11" type="text" disabled>
                                                    </div>
                                                </template>
                                            </td>

                                            <td class="celda-mes-impacto">
                                                <div v-if="id_actualiza == index + 1" v-show="periodo_de_medicion >= 12" class="mes-card-box mes-editando">
                                                    <span class="mes-card-titulo">{{ pendiente_impacto.mes12 }}</span>
                                                    <input class="mes-card-input" type="text" v-model="mes12">
                                                </div>
                                                <template v-else v-for="concentrado_impacto_midiendo in concentrado_impacto_sugerencias_midiendo">
                                                    <div v-if="concentrado_impacto_midiendo.id_concentrado == pendiente_impacto.id && pendiente_impacto.orden == concentrado_impacto_midiendo.orden && concentrado_impacto_midiendo.periodo >= 12" class="mes-card-box">
                                                        <span class="mes-card-titulo">{{ pendiente_impacto.mes12 }}</span>
                                                        <input class="mes-card-input" :value="concentrado_impacto_midiendo.mes12" type="text" disabled>
                                                    </div>
                                                </template>
                                            </td>

                                            <td class="celda-centrada">
                                                <div class="status-impacto-celda">
                                                    <span class="badge-analista badge-analista-info" v-if="pendiente_impacto.status_impacto">
                                                        {{ pendiente_impacto.status_impacto }}
                                                    </span>
                                                    <button
                                                        v-show="btn_actualizar == false && pendiente_impacto.orden == 2"
                                                        type="button"
                                                        class="btn-analista btn-analista-success"
                                                        title="Finalizar medición de impacto"
                                                        @click="finalizarMedicionImpacto(pendiente_impacto.id)">
                                                        <i class="bi bi-check2-all"></i> Finalizar
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    </div>
                </div>
            </div>

            <modal-base
                :mostrar="modalActivo === 'altaUsuario'"
                titulo="ALTA DE RESPONSABLES"
                subtitulo="Registrar nuevo responsable para el Plan de Trabajo"
                icono="bi-person-plus-fill"
                tamano="md"
                @cerrar="cerrarModal">

                <form id="formAltaResponsable" @submit.prevent="guardar_admin_y_analista" class="modal-seccion-card">
                    <div class="form-analista-grid">
                        <div class="form-analista-campo form-analista-campo-full">
                            <label class="form-analista-label">Usuario (No. de Nómina)</label>
                            <input type="text" class="form-analista-control" v-model="nuevo_usuario" required>
                        </div>

                        <div class="form-analista-campo form-analista-campo-full">
                            <label class="form-analista-label">Nombre Completo</label>
                            <input type="text" class="form-analista-control" v-model="nuevo_nombre" required>
                        </div>

                        <div class="form-analista-campo form-analista-campo-full">
                            <label class="form-analista-label">Correo</label>
                            <input type="email" class="form-analista-control" v-model="nuevo_correo" required>
                        </div>

                        <div class="form-analista-campo">
                            <label class="form-analista-label">Planta</label>
                            <select class="form-analista-control" v-model="analista_planta" required>
                                <option value="" disabled>Seleccione planta...</option>
                                <option v-for="planta_analista in lista_planta" :key="planta_analista.planta" :value="planta_analista.planta">
                                    {{ planta_analista.planta }}
                                </option>
                            </select>
                        </div>

                        <div class="form-analista-campo">
                            <label class="form-analista-label">Área</label>
                            <select class="form-analista-control" v-model="analista_area" required>
                                <option value="" disabled>Seleccione área...</option>
                                <option v-for="area_analista in lista_area" :key="area_analista.area" :value="area_analista.area">
                                    {{ area_analista.area }}
                                </option>
                            </select>
                        </div>

                        <div class="form-analista-campo">
                            <label class="form-analista-label">Subárea</label>
                            <select class="form-analista-control" v-model="analista_subarea" required>
                                <option value="" disabled>Seleccione subárea...</option>
                                <option v-for="subarea_analista in lista_subarea" :key="subarea_analista.subarea" :value="subarea_analista.subarea">
                                    {{ subarea_analista.subarea }}
                                </option>
                            </select>
                        </div>

                        <div class="form-analista-campo">
                            <label class="form-analista-label">Departamento</label>
                            <select class="form-analista-control" v-model="nuevo_departamento" required>
                                <option value="" disabled>Seleccione departamento...</option>
                                <option v-for="area_part in lista_area_participante" :key="area_part.area_participante" :value="area_part.area_participante">
                                    {{ area_part.area_participante }}
                                </option>
                            </select>
                        </div>

                        <div class="form-analista-campo form-analista-campo-full">
                            <label class="form-analista-label">Tipo</label>
                            <select class="form-analista-control" v-model="var_tipo_usuario" disabled>
                                <option value="Responsable">Responsable</option>
                            </select>
                        </div>
                    </div>
                </form>

                <template #footer>
                    <button type="button" class="btn-analista btn-analista-neutral btn-analista-lg" @click="cerrarModal">
                        <i class="bi bi-arrow-left"></i> {{ modalAnterior ? 'Volver al Plan' : 'Cancelar' }}
                    </button>
                    <button type="submit" form="formAltaResponsable" class="btn-analista btn-analista-rojo btn-analista-lg">
                        <i class="bi bi-person-check-fill"></i> Guardar Usuario
                    </button>
                </template>
            </modal-base>
            <div class="row" style="height:10vh; background: url(img/pie.jpg); background-repeat: repeat-x; background-size: 8% 100%;">
            </div>
            <toast-notificacion :toasts="toasts" @cerrar="cerrarToast"></toast-notificacion>
            <div
                v-if="tooltipMotivo.visible"
                class="tooltip-motivo-rechazo"
                :style="{ top: tooltipMotivo.top + 'px', left: tooltipMotivo.left + 'px' }">
                <div class="tooltip-motivo-header">
                    <i class="bi bi-chat-square-text-fill"></i> Motivo de rechazo
                </div>
                <div class="tooltip-motivo-body">
                    {{ tooltipMotivo.texto }}
                </div>
            </div>
            <!-- FOOTER -->
            <footer class="footer-analista">
                <div class="footer-analista-contenido">
                    <div class="footer-analista-marca">
                        <span class="footer-dot"></span>
                        <strong>Sistema de Sugerencias de Mejora</strong>
                        <span class="footer-sep">|</span>
                        <span>OPEX · Mejora Continua</span>
                    </div>
                    <div class="footer-analista-copy">
                        © <?php echo date('Y'); ?> Grupo Gonher · Portal de Analistas
                    </div>
                </div>
            </footer>
        </div>
        <script src="js/modalBase.js"></script>
        <script src="js/toastNotificacion.js"></script>
        <script>
            const vue3 = {
                data() {
                    return {
                        /*Variables Principal Mejora*/
                        toasts: [],
                        tooltipMotivo: {
                            visible: false,
                            texto: '',
                            top: 0,
                            left: 0
                        },
                        modalActivo: '',
                        modalAnterior: '',
                        folio_carpeta_doc: '',
                        cual_documento: '',
                        extensiones_valida: '',
                        id_concentrado: '',
                        cantidadDOCFILE: 0,
                        username: '',
                        prueba: '',
                        ventana: 'principalAnalista',
                        pintarUno: true,
                        pintarDos: false,
                        contador: 0,
                        concentrado_sugerencias_pendiente_factibilidad: [],
                        concentrado_sugerencias_pendiente_implementacion: [],
                        status: '',
                        usuario: '<?php echo $_SESSION['usuario']; ?>',
                        /*varibles en modal factibilidad*/
                        check_mc: '',
                        mensaje_del_check_mc: '',
                        factible: false,
                        no_factible: false,
                        tipo_factibilida_o_implementacion: '',
                        folio: '',
                        id_concentrado_general: 0,
                        lista_impacto: [],
                        num_nomina: '',
                        lista_tipo_desperdicio: [],
                        objetivo_de_calidadMA: [],
                        var_objetivo_de_calidadMA: [],
                        impacto_primario: '',
                        impacto_secundario: '',
                        tipo_desperdicio: '',
                        numero_nomina: '',
                        tipo_impacto: '',
                        indicador_cuanti: '',
                        linea_base_cuanti: '',
                        resultado_esperado_cuanti: '',
                        impacto_cualitativo: '',
                        descripcion_actividad: '',
                        comentarios_actividad: '',
                        fecha_inicial_actividad: '',
                        fecha_final_actividad: '',
                        lista_responsable_plan: [],
                        responsable_plan: '',
                        //porcentaje:0,
                        fileentregado: [],
                        documentos: [],
                        nueva_actividad: false,
                        actualizar: false,
                        id_actualizar: 0,
                        concentrado_actividades: [],
                        numero_actividad: 0,
                        numero_nueva_actividad: 0,
                        numero_orden_en_select: 0,
                        fecha_compromiso: '',
                        bandera_btn_finalizar: '',
                        numeros: [0, 5, 10, 15, 20, 25, 30, 35, 40, 45, 50, 55, 60, 65, 70, 75, 80, 85, 90, 95, 100],
                        tipo_de_cierre: ['Cerrada/Fast Response', 'Cerrada/No Factible'],
                        /*variables en modal no factible*/
                        var_tipo_de_cierre: '',
                        causa_no_factibilidad: '',
                        documento_opcional: [],
                        var_tipo_de_cierre: '',
                        causa_no_factibilidad: '',
                        documento_opcional: [],
                        nombre_de_descarga: '',
                        arrastrandoNoFactible: false,
                        subiendoArchivoNoFactible: false,
                        nombre_de_descarga: '',
                        /*Variables en Implementación*/
                        suma_porcentaje_actividades: 0,
                        deshabilitar: false, //disable o enabled formulario impacto
                        /*Variables CONCENTRADO IMPACTO DE SUGERENCIAS*/
                        concentrado_sugerencias_pendiente_impacto: [],
                        concentrado_impacto_sugerencias_midiendo: [],
                        indicador: '',
                        unidades: '',
                        linea_base: '',
                        periodo_de_medicion: 1,
                        mes1: '',
                        mes2: '',
                        mes3: '',
                        mes4: '',
                        mes5: '',
                        mes6: '',
                        mes7: '',
                        mes8: '',
                        mes9: '',
                        mes10: '',
                        mes11: '',
                        mes12: '',
                        acumulado: '',
                        btn_actualizar: false,
                        id_actualiza: '',
                        colorgreen: 'background: url("img/verde2.jpg"); color:white; font-weight:bold;',
                        colorgris: 'background-color: #fbfbfb ',
                        usuarioT: '',
                        fileppt: [],
                        titulo_modal: '',
                        contenido_modal_agregar_eliminar: '',
                        nuevo_usuario: '',
                        nuevo_password: '',
                        nuevo_nombre: '',
                        nuevo_correo: '',
                        nuevo_departamento: '',
                        analista_planta: '',
                        analista_area: '',
                        analista_subarea: '',
                        // array_tipo_usuario: ['Admin','Analista','Responsable'],
                        var_tipo_usuario: 'Responsable',
                        lista_planta: [],
                        lista_area: [],
                        lista_subarea: [],
                        lista_area_participante: [],
                    }
                },
                mounted() {

                    //Consultado concentrado de sugerencias.
                    this.consultado_concentrado_pendiente_factibilidad(),
                        //Consultado concentrado de sugerencias.
                        this.consultado_concentrado_pendiente_implementacion(),
                        //Consultado concentrado pendientes impacto.
                        this.consultado_concentrado_pendiente_impacto(),
                        //Consultado concentrado impacto Midiendo
                        this.consultado_concentrado_impacto_sugerencias(),
                        //Consultado usuarios.
                        this.consultando_usuarios(),
                        //Consultado impacto
                        this.consultando_impacto(),
                        //Consulta desperdiciones
                        this.consultando_lista_de_desperdicio(),
                        this.consulta_lista_objetivos_calidad_ma(),
                        this.consulta_responsable_plan(),
                        this.buscarDocPPT();
                    this.consultando_plantas();
                    this.consultando_area();
                    this.consultando_subarea();
                    this.consultando_area_participante();
                },

                methods: {
                    verificarOverflowMotivo(event, texto) {
                        const contenedor = event.currentTarget;
                        const textoEl = contenedor ? contenedor.querySelector('.motivo-rechazo-texto') : null;

                        if (!textoEl) return;

                        if (textoEl.scrollWidth > textoEl.clientWidth) {
                            const rect = contenedor.getBoundingClientRect();
                            const anchoTooltip = 290;
                            let left = rect.left;

                            if (left + anchoTooltip > window.innerWidth - 16) {
                                left = window.innerWidth - anchoTooltip - 16;
                            }

                            this.tooltipMotivo = {
                                visible: true,
                                texto: texto,
                                top: rect.bottom + 6,
                                left: Math.max(12, left)
                            };
                        }
                    },
                    mostrarToast(mensaje, tipo = 'info', titulo = '', duracion = 3800) {
                        const id = Date.now() + Math.random();
                        this.toasts.push({
                            id,
                            mensaje,
                            tipo,
                            titulo,
                            duracion
                        });

                        setTimeout(() => {
                            this.cerrarToast(id);
                        }, duracion);
                    },
                    cerrarToast(id) {
                        this.toasts = this.toasts.filter(t => t.id !== id);
                    },
                    abrirModal(nombre, volverA = '') {
                        this.modalAnterior = volverA;
                        this.modalActivo = nombre;
                    },
                    cerrarModal() {
                        if (this.modalAnterior !== '') {
                            this.modalActivo = this.modalAnterior;
                            this.modalAnterior = '';
                        } else {
                            this.modalActivo = '';
                        }
                    },
                    consultando_plantas() {
                        axios.post('lista_planta.php', {}).then(response => {
                            this.lista_planta = response.data;
                        });
                    },
                    consultando_area() {
                        axios.post('lista_area.php', {}).then(response => {
                            this.lista_area = response.data;
                        });
                    },
                    consultando_subarea() {
                        axios.post('lista_subarea.php', {}).then(response => {
                            this.lista_subarea = response.data;
                        });
                    },
                    consultando_area_participante() {
                        axios.post('lista_area_participante.php', {}).then(response => {
                            this.lista_area_participante = response.data;
                        });
                    },
                    guardar_admin_y_analista() {
                        this.var_tipo_usuario = 'Responsable';
                        axios.post('guardar_analista_o_admin.php', {
                            nuevo_usuario: this.nuevo_usuario,
                            nuevo_password: '123',
                            nuevo_nombre: this.nuevo_nombre,
                            nuevo_correo: this.nuevo_correo,
                            planta: this.analista_planta,
                            area: this.analista_area,
                            subarea: this.analista_subarea,
                            nuevo_departamento: this.nuevo_departamento,
                            var_tipo_usuario: this.var_tipo_usuario,
                            accion: 'guardar'
                        }).then(response => {
                            if (response.data == 'Bien') {
                                this.nuevo_usuario = '';
                                this.nuevo_nombre = '';
                                this.nuevo_correo = '';
                                this.analista_planta = '';
                                this.analista_area = '';
                                this.analista_subarea = '';
                                this.nuevo_departamento = '';
                                this.var_tipo_usuario = 'Responsable';

                                this.cerrarModal();
                                this.mostrarToast("Usuario dado de alta con éxito.", "success");
                                this.consulta_responsable_plan();
                            } else {
                                this.mostrarToast("Algo salio mal al guardar el usuario.", "error");
                            }
                        }).catch(error => {
                            console.log("Error en el alta: ", error);
                        });
                    },
                    mostrar(dato) {
                        this.ventana = dato;
                        if (dato == 'principalAnalista') {
                            this.pintarUno = true
                        } else {
                            this.pintarUno = false
                        }
                        if (dato == 'impactoSugerencia') {
                            this.pintarDos = true
                        } else {
                            this.pintarDos = false
                        }
                    },

                    consultado_concentrado_pendiente_factibilidad() {
                        axios.post('consulta_concentrado_pendientes_factibilidad.php', {}).then(response => {
                            this.concentrado_sugerencias_pendiente_factibilidad = response.data
                            //    console.log(this.concentrado_sugerencias_pendiente_factibilidad)
                        })
                    },

                    consultado_concentrado_pendiente_implementacion() {
                        axios.post('consulta_concentrado_pendientes_implementar.php', {}).then(response => {
                            this.concentrado_sugerencias_pendiente_implementacion = response.data
                            //    console.log(this.concentrado_sugerencias_pendiente_implementacion)
                        })
                    },

                    consultando_usuarios() {
                        axios.post('consulta_usuario.php', {
                            usuario: this.usuario
                        }).then(response => {
                            this.usuario = response.data.nombre
                        })
                    },

                    consultando_impacto() {
                        axios.post('lista_impacto.php', {}).then(response => {
                            this.lista_impacto = response.data
                            //    console.log(this.lista_impacto);
                        })
                    },

                    modal_subir_ver_documentos(tipo, id_concentrado, folio, cual_documento, cantidad) {
                        this.id_concentrado = id_concentrado;
                        this.cual_documento = cual_documento;
                        this.cantidadDOCFILE = cantidad;
                        this.folio_carpeta_doc = folio;
                        this.titulo_modal = "Subir / Ver Documentos";
                        this.contenido_modal_agregar_eliminar = tipo;

                        if (this.cual_documento == 'ppt') {
                            this.extensiones_valida = '(.docx, .ppt, .pptx, .xls, .xlsx)';
                            this.abrirModal('ppt');
                        } else {
                            this.extensiones_valida = '';
                        }

                        this.buscarDocPPT();
                        this.consultado_concentrado_pendiente_implementacion();
                    },

                    datos_modal_factibilidad(tipo, index, folio, numero_nomina, status, respuesta, check_mc, tipo_impacto) {
                        this.factible = ''
                        this.no_factible = ''

                        this.id_actualizar = ''
                        this.status = status
                        this.check_mc = check_mc

                        if (this.check_mc == "Aceptado" || this.check_mc == "Pendiente" | this.check_mc == "Corregido") {
                            this.deshabilitar = true
                        } else {
                            this.deshabilitar = false
                        }
                        this.tipo_factibilida_o_implementacion = tipo
                        if (respuesta == "Factible") {
                            this.factible = true
                            this.no_factible = false

                        } else if (respuesta == "No Factible") {
                            this.factible = false
                            this.no_factible = true
                        }
                        this.folio = folio
                        this.numero_nomina = numero_nomina
                        this.id_concentrado_general = index
                        this.tipo_impacto = tipo_impacto
                        if (this.tipo_factibilida_o_implementacion == "factibilidad") {

                            this.buscarDocumentos_analista()
                            this.consultarFormularioImpacto()
                            this.consultarActividades()
                            this.buscarDocumentos()
                            this.buscarDatosValidacionImpacto()

                        } else if (this.tipo_factibilida_o_implementacion == "En Implementación") {
                            this.factible = true
                            this.no_factible = false
                            this.buscarDocumentos_analista()
                            this.consultarFormularioImpacto()
                            this.consultarActividades()
                            this.buscarDocumentos()
                            this.buscarDatosValidacionImpacto()
                        }
                        /*else{

                                        }*/
                        this.abrirModal('factibilidad');
                    },
                    consultando_lista_de_desperdicio() {
                        axios.post('lista_tipo_desperdicio.php', {}).then(response => {
                            this.lista_tipo_desperdicio = response.data
                        })
                    },
                    consulta_lista_objetivos_calidad_ma() {
                        axios.post('lista_objetivos_calidad_ma.php', {}).then(response => {
                            this.objetivo_de_calidadMA = response.data
                        })
                    },
                    consulta_responsable_plan() {
                        axios.post('lista_responsables_y_analistas_factibilidad.php', {}).then(response => {
                            this.lista_responsable_plan = response.data
                            //    console.log(this.lista_responsable_plan);
                        })
                    },
                    buscarDocumentos_analista() {
                        this.documentos = [] //limpiado vista del documento subido en modal 
                        axios.post("buscar_documentos.php", {
                                folio_carpeta_doc: this.folio,
                                cual_documento: 'sugerencia'
                            })
                            .then(response => {
                                this.documentos = response.data;
                                //    console.log(response.data);
                                if (this.documentos.length > 0) {
                                    /*console.log(this.documentos.length + "Archivos encontrados.")*/
                                } else {
                                    /*alert("Sin Documentos agregados.")*/
                                }

                            })
                            .catch(error => {
                                console.log(error);
                            });
                    },
                    repuestaFactibleNoFactible(respuesta) {
                        axios.post("actualizar_respuesta_factible_o_nofactible.php", {
                            id_concentrado: this.id_concentrado_general,
                            respuesta: respuesta
                        }).then(response => {
                            if (response.data == true) {
                                //    console.log("BIEN")
                                this.consultado_concentrado_pendiente_factibilidad()
                                /*es para refrescar el concentrado y el btn de En factibilidad, retome si es factible o no para mostra en la modal segun factible o no. 
                                                                                                               cuando se vuelva a presionar se mantenga a la vista el plan de actividades o sinplement no se muestre.*/

                            } else {
                                this.mostrarToast("Algo salió mal al actualizar el dictamen.", "error");
                            }
                        }).catch(error => {
                            console.log(error)
                        })
                    },
                    consultarFormularioImpacto() {
                        axios.post("consultar_formulario_impacto_analista.php", {
                            id_concentrado: this.id_concentrado_general,
                        }).then(response => {
                            this.impacto_primario = response.data[0].impacto_primario
                            this.impacto_secundario = response.data[0].impacto_secundario
                            this.tipo_desperdicio = response.data[0].tipo_de_desperdicio
                            this.tipo_impacto = response.data[0].validacion_de_impacto
                            this.fecha_compromiso = response.data[0].fecha_compromiso
                            var arr = response.data[0].objetivo_de_calidad_ma.split(',')
                            var longitud = arr.length
                            this.var_objetivo_de_calidadMA.splice(0, 15);
                            if (arr.length > 1) {
                                for (var i = 0; i < arr.length; i++) {
                                    this.var_objetivo_de_calidadMA[i] = arr[i]
                                }
                            } else if (arr.length == 1) {
                                if (arr != "" || arr != "") {
                                    this.var_objetivo_de_calidadMA[0] = arr[0]
                                }
                            } else {
                                //    console.log("0 POSICIONES")
                            }


                        }).catch(error => {

                        })
                    },
                    /*guardarFormularioImpacto(){
                        axios.post("guardar_formulario_impacto_analista.php",{
                            id_concentrado: this.id_concentrado_general,
                            impacto_primario: this.impacto_primario,
                            impacto_secundario: this.impacto_secundario,
                            tipo_desperdicio: this.tipo_desperdicio,
                            objetivos_de_calidadMA:this.var_objetivo_de_calidadMA

                        }).then(response =>{
                            alert(response.data)
                            console.log(response.data)
                            this.consultarFormularioImpacto()
                        }).catch(error => {

                        })

                    },*/
                    guardarEditarActividad(tipo, id) {
                        if (this.descripcion_actividad != '' && this.responsable_plan != '' && this.fecha_inicial_actividad != '' && this.fecha_final_actividad != '') {

                            let responsableSeleccionado = this.lista_responsable_plan.find(r => r.nombre === this.responsable_plan);

                            let numNominaObtenido = responsableSeleccionado ? responsableSeleccionado.user : '';

                            axios.post("guardar_update_actividad_plan.php", {
                                tipo_nueva_actualizar: tipo,
                                id: id,
                                id_concentrado: this.id_concentrado_general,
                                numero_actividad: this.numero_nueva_actividad,
                                actividad: this.descripcion_actividad,
                                comentarios: this.comentarios_actividad,
                                folio: this.folio,
                                responsable_plan: this.responsable_plan,
                                num_nomina: numNominaObtenido,
                                fecha_inicial_actividad: this.fecha_inicial_actividad,
                                fecha_final_actividad: this.fecha_final_actividad,
                                check_mc: this.check_mc
                            }).then(response => {
                                if (response.data == "si") {
                                    this.id_actualizar = '';
                                    this.nueva_actividad = false;
                                    this.actualizar = false;
                                    this.comentarios_actividad = '';
                                    this.consultarActividades();
                                    this.mostrarToast("Actividad guardada correctamente.", "success");
                                } else {
                                    this.mostrarToast("No se guardaron los datos.", "error");
                                    console.log("Error de PHP:", response.data);
                                }
                            }).catch(error => {
                                console.log(error);
                                this.mostrarToast("Error de conexión al guardar la actividad.", "error");
                            });
                        } else {
                            this.mostrarToast("Todos los campos de la actividad son requeridos.", "warning");
                        }
                    },
                    editarActividad(id) {

                        if (id == "0") { // nueva actividad (accion del boton nuevo).
                            this.nueva_actividad = true //activando campos de nueva actividad
                            this.actualizar = false
                            this.id_actualizar = '' // ocultado edits en editar
                            this.descripcion_actividad = ''
                            this.comentarios_actividad = ''
                            this.responsable_plan.nombre = ''
                            this.responsable_plan.user = ''
                            this.fecha_inicial_actividad = ''
                            this.fecha_final_actividad = ''
                            //this.porcentaje =''
                        } else if (id == "") { //accion del boton cancelar.
                            this.actualizar = false
                            this.id_actualizar = '' // ocultar edits en editar
                            this.comentarios_actividad = '';
                        } else {
                            this.nueva_actividad = false
                            this.actualizar = true
                            var posicion = id
                            this.id_actualizar = id
                            this.descripcion_actividad = this.concentrado_actividades[posicion - 1].actividad
                            this.comentarios_actividad = this.concentrado_actividades[posicion - 1].comentarios || '';
                            this.responsable_plan = this.concentrado_actividades[posicion - 1].responsable;
                            this.fecha_inicial_actividad = this.concentrado_actividades[posicion - 1].fecha_inicial
                            this.fecha_final_actividad = this.concentrado_actividades[posicion - 1].fecha_final
                            // this.porcentaje = this.concentrado_actividades[posicion-1].porcentaje
                        }
                    },

                    consultarActividades() {
                        axios.post("consultando_actividades.php", {
                            id_concentrado: this.id_concentrado_general
                        }).then(response => {

                            this.concentrado_actividades = response.data
                            this.numero_actividad = this.concentrado_actividades.length
                            this.numero_nueva_actividad = this.numero_actividad + 1
                            var contar = 0;
                            for (var i = 0; i < this.numero_actividad; i++) {
                                if (this.concentrado_actividades[i].enviado_o_no == 'ENVIADO') {
                                    contar++
                                }
                            }
                            if (this.numero_actividad == contar) {
                                this.bandera_btn_finalizar = "no mostrar"
                            } else {
                                this.bandera_btn_finalizar = "mostrar"
                            }

                            console.log("contar:" + contar + "numero_actividaddes:" + this.numero_actividad)
                        }).catch(error => {
                            console.log(error)
                        })
                    },
                    ordenarActividades(posicion_actual) {
                        var selector = "select" + posicion_actual
                        var posicion_nueva = document.getElementById(selector).value;

                        console.log("posicion actual:" + posicion_actual + "Nueva posicion" + posicion_nueva)
                        var datos_posicion_actual = this.concentrado_actividades[posicion_actual]
                        var datos_posicion_nueva = this.concentrado_actividades[posicion_nueva]
                        this.concentrado_actividades.splice(posicion_nueva, 1, datos_posicion_actual)
                        this.concentrado_actividades.splice(posicion_actual, 1, datos_posicion_nueva)
                        //console.log(this.concentrado_actividades)
                        axios.post("guardar_actividades_nuevo_orden.php", {
                            nuevo_orden: this.concentrado_actividades
                        }).then(response => {
                            if (response.data == true) {
                                document.getElementById(selector).value = posicion_actual;
                            } else {
                                this.mostrarToast("Algo salió mal al actualizar el nuevo orden de las actividades.", "error");
                                this.consultarActividades()
                            }
                        }).catch(error => {
                            console.log("ERROR EN GUARDAR NUEVO ORDEN :-)")
                        })
                    },
                    eliminarActividad(id) {
                        if (!confirm("¿Desea eliminar la actividad?")) return;
                        axios.post("eliminar_actividad_plan.php", {
                            id: id,
                        }).then(response => {
                            console.log(response.data)
                            if (response.data == "si") {
                                this.id_actualizar = '' // ocultando inputs de actualizar
                                this.nueva_actividad = false //guardando y ocultando fila nuevo
                                this.actualizar = false //guardando y ocultando fila nuevo
                                this.consultarActividades()
                                this.mostrarToast("Actividad eliminada.", "success");
                            } else if (response.data == "error delete") {
                                this.mostrarToast("Error al eliminar la actividad.", "error");
                            } else {
                                this.mostrarToast("No se pudo eliminar la actividad.", "error");
                            }

                        }).catch(error => {
                            console.log(error)
                        })

                    },
                    buscarDatosValidacionImpacto() {
                        //alert(this.id_concentrado_general+""+this.folio+""+this.tipo_impacto)
                        axios.post('buscar_formulario_validacion_de_impacto.php', {
                            id_concentrado: this.id_concentrado_general,
                            folio: this.folio,
                            cuantitativo_o_cualitativo: this.tipo_impacto
                        }).then(response => {

                            if (this.tipo_impacto == "Cuantitativo") {
                                this.indicador_cuanti = response.data.indicador
                                this.linea_base_cuanti = response.data.linea_base
                                this.resultado_esperado_cuanti = response.data.resultado_esperado
                            }
                            if (this.tipo_impacto == "Cualitativo") {
                                this.impacto_cualitativo = response.data.impacto
                            }
                        }).catch(arror => {
                            console.log(error)
                        })
                    },
                    checkPlanActividades() {
                        const estaVacio = (valor) => valor === null || valor === undefined || String(valor).trim() === '';
                        const camposFaltantes = [];

                        if (estaVacio(this.impacto_primario)) {
                            camposFaltantes.push('Impacto Primario');
                        }

                        if (estaVacio(this.tipo_desperdicio)) {
                            camposFaltantes.push('Tipo de Desperdicio');
                        }

                        if (estaVacio(this.tipo_impacto)) {
                            camposFaltantes.push('Tipo de Impacto');
                        }

                        const objetivosSeleccionados = Array.isArray(this.var_objetivo_de_calidadMA) ?
                            this.var_objetivo_de_calidadMA.filter(obj => !estaVacio(obj)) : [];

                        if (objetivosSeleccionados.length === 0) {
                            camposFaltantes.push('Obejtivos de Calidad y M.A.');
                        }

                        if (this.tipo_impacto === 'Cuantitativo') {
                            if (estaVacio(this.indicador_cuanti)) {
                                camposFaltantes.push('Indicador');
                            }

                            if (estaVacio(this.linea_base_cuanti)) {
                                camposFaltantes.push('Línea Base');
                            }

                            if (estaVacio(this.resultado_esperado_cuanti)) {
                                camposFaltantes.push('Resultado Esperado');
                            }
                        } else if (this.tipo_impacto === 'Cualitativo') {
                            if (estaVacio(this.impacto_cualitativo)) {
                                camposFaltantes.push('Impacto Cualitativo');
                            }
                        }

                        if (estaVacio(this.fecha_compromiso)) {
                            camposFaltantes.push('Fecha Compromiso');
                        }

                        if (camposFaltantes.length > 0) {
                            const mensaje = camposFaltantes.length === 1 ?
                                `Falta llenar el campo: ${camposFaltantes[0]}.` :
                                `Faltan los siguientes campos por llenar: ${camposFaltantes.join(', ')}.`;

                            this.mostrarToast(mensaje, 'warning', 'Campos requeridos', 8000);

                            return;
                        }

                        this.actualizar_check_plan_trabajo();
                    },
                    actualizar_check_plan_trabajo() {
                        axios.post("actualizar_check_plan_trabajo.php", {
                            impacto_primario: this.impacto_primario,
                            impacto_secundario: this.impacto_secundario,
                            tipo_desperdicio: this.tipo_desperdicio,
                            objetivos_de_calidadMA: this.var_objetivo_de_calidadMA,
                            tipo_impacto: this.tipo_impacto,
                            indicador_cuanti: this.indicador_cuanti,
                            linea_base_cuanti: this.linea_base_cuanti,
                            resultado_esperado_cuanti: this.resultado_esperado_cuanti,
                            impacto_cualitativo: this.impacto_cualitativo,
                            numero_nomina: this.numero_nomina,
                            folio: this.folio,
                            id_concentrado: this.id_concentrado_general,
                            enviado_o_no: 'ENVIADO',
                            check_mc: this.check_mc
                        }).then(response => {
                            console.log(response.data);
                            if (response.data[1] == true && response.data[2] == true && response.data[3] == true && response.data[4] == true) {
                                this.mostrarToast("Su plan de trabajo será revisado por Mejora Continua.", "success");
                                this.deshabilitar = true;
                                this.bandera_btn_finalizar = "no mostrar";
                                this.check_mc = response.data[0];
                                this.consultarFormularioImpacto();
                                this.consultado_concentrado_pendiente_factibilidad();
                                this.consultado_concentrado_pendiente_implementacion();
                            } else {
                                this.mostrarToast("Algo salió mal al finalizar el plan.", "error");
                            }
                        }).catch(error => {
                            console.log(error);
                            this.mostrarToast("Error de conexión al finalizar el plan.", "error");
                        });
                    },
                    guardarFechaCompromiso() {
                        axios.post("guardar_fecha_compromiso.php", {
                            fecha_compromiso: this.fecha_compromiso,
                            id_concentrado: this.id_concentrado_general
                        }).then(response => {
                            if (response.data == true) {
                                this.mostrarToast("Fecha compromiso guardada.", "success");
                                if (this.status == 'En Implementación') {
                                    this.consultado_concentrado_pendiente_implementacion()
                                }
                            } else {
                                this.mostrarToast("Algo salió mal al guardar la fecha compromiso.", "error");
                            }
                        }).catch(error => {
                            console.log(error)
                        })
                    },
                    guardarNofactibilidad() {
                        if (this.$refs.docopcionalnofactibilidad && this.$refs.docopcionalnofactibilidad.files.length > 0) {
                            this.mostrarToast("Tienes archivo(s) seleccionados sin subir. Presiona primero 'Subir Archivos' antes de guardar.", "warning", "Archivos pendientes", 4800);
                            return;
                        }

                        if (this.documento_opcional.length > 0) {
                            if (!confirm("Nota: esta sugerencia ya no aparecera en el tablero de Pendientes de Factibilidad.")) return;
                        } else {
                            if (!confirm("¿No subirá archivo opcional?\n \nNota: esta sugerencia ya no aparecera en el tablero de Pendientes de Factibilidad, si realmente no es factible.")) return;
                        }

                        let datos_sugerencias = this.concentrado_sugerencias_pendiente_factibilidad.filter(
                            items => items.id == this.id_concentrado_general
                        );

                        if (datos_sugerencias.length === 0) {
                            this.mostrarToast("No se encontró la sugerencia en la tabla de Pendientes de Factibilidad.", "error");
                            return;
                        }

                        let folio = datos_sugerencias[0].folio;
                        let nombre_sugerencia = datos_sugerencias[0].nombre_sugerencia;

                        axios.post("guardar_actualizar_causa_no_factibilidad.php", {
                            var_tipo_de_cierre: 'Cerrada/No Factible',
                            causa_no_factibilidad: this.causa_no_factibilidad,
                            id_concentrado: this.id_concentrado_general,
                            no_factible: this.no_factible,
                            folio: folio,
                            nombre_sugerencia: nombre_sugerencia
                        }).then(response => {
                            console.log("Respuesta PHP:", response.data);

                            if (Array.isArray(response.data) && response.data[0] == "correcto") {
                                this.mostrarToast("Sugerencia cerrada como No Factible.", "success");
                                setTimeout(() => window.location.reload(), 1200);
                            } else if (response.data == "mal") {
                                this.mostrarToast("No se guarda NO FACTIBLE, póngase en contacto con Mejora Continua.", "error");
                            } else {
                                this.mostrarToast("Error, algo salió mal: " + JSON.stringify(response.data), "error");
                            }
                        }).catch(error => {
                            console.error("Error al guardar No Factibilidad:", error);
                            this.mostrarToast("Error de conexión o en el servidor al guardar.", "error");
                        });
                    },
                    buscarDocumentos() {

                        axios.post("buscar_documentos.php", {
                                folio_carpeta_doc: this.folio,
                                cual_documento: "nofactibleopcional"
                            })
                            .then(response => {
                                this.documento_opcional = response.data
                                if (this.documento_opcional.length > 0) {
                                    console.log(this.documento_opcional.length + "Archivos encontrados.")
                                } else {
                                    /*alert("Sin Documentos agregados.")*/
                                }

                            })
                            .catch(error => {
                                console.log(error);
                            });
                    },
                    alSalirDropzoneNoFactible(event) {
                        if (!event.currentTarget.contains(event.relatedTarget)) {
                            this.arrastrandoNoFactible = false;
                        }
                    },
                    soltarArchivosNoFactible(event) {
                        this.arrastrandoNoFactible = false;

                        if (this.subiendoArchivoNoFactible) return;

                        const files = event.dataTransfer ? event.dataTransfer.files : null;

                        if (!files || files.length === 0) {
                            this.mostrarToast("No se detectó ningún archivo válido al soltar.", "warning");

                            return;
                        }

                        this.uploadFile("admin", files);
                    },
                    uploadFile(tipo_usuario, archivosExternos = null) {
                        if (this.subiendoArchivoNoFactible) return;

                        var input = this.$refs.docopcionalnofactibilidad;
                        var files = archivosExternos || (input ? input.files : []);
                        var totalfiles = files ? files.length : 0;

                        if (totalfiles === 0) {
                            this.mostrarToast("Seleccione o arrastre al menos un archivo antes de subir.", "warning");
                            return;
                        }

                        let formData = new FormData();
                        this.usuarioT = tipo_usuario;

                        for (var index = 0; index < totalfiles; index++) {
                            formData.append("files[]", files[index]);
                        }

                        formData.append("folio", this.folio);
                        formData.append("cual_documento", "nofactibleopcional");
                        formData.append("tipo_usuario", this.usuarioT);

                        this.subiendoArchivoNoFactible = true;

                        axios.post("subir_documentos.php", formData, {
                                headers: {
                                    "Content-Type": "multipart/form-data"
                                }
                            })
                            .then(response => {
                                const archivosSubidos = Array.isArray(response.data) ? response.data : [];

                                if (archivosSubidos.length > 0) {
                                    if (input) input.value = "";
                                    this.mostrarToast(archivosSubidos.length + " archivo(s) subido(s) correctamente.", "success");
                                    this.buscarDocumentos();
                                } else {
                                    this.mostrarToast("Verifique la extensión del archivo o intente nuevamente.", "warning");
                                }
                            })
                            .catch(error => {
                                console.error(error);
                                this.mostrarToast("Error al subir el archivo.", "error");
                            })
                            .finally(() => {
                                this.subiendoArchivoNoFactible = false;
                            });
                    },

                    SubirPPT(tipo_usuario) {
                        let formData = new FormData();

                        this.usuarioT = tipo_usuario;
                        var files = this.$refs.archivosydocumentos.files;
                        var totalfiles = this.$refs.archivosydocumentos.files.length;
                        console.log('fiiles:', files)

                        for (var index = 0; index < totalfiles; index++) {
                            formData.append("files[]", files[index]); //arreglo de documentos
                        }
                        formData.append("folio", this.folio_carpeta_doc);
                        formData.append("cual_documento", this.cual_documento);
                        formData.append("id_concentrado", this.id_concentrado);
                        formData.append("cantidad", this.cantidadDOCFILE);
                        formData.append("tipo_usuario", this.usuarioT);
                        axios.post("subir_documentos.php", formData, {
                                headers: {
                                    "Content-Type": "multipart/form-data"
                                }
                            })
                            .then(response => {
                                console.log(response.data);
                                if (this.cual_documento == "ppt") {
                                    this.fileppt = response.data;
                                    if (this.fileppt.length > 0) {
                                        this.cerrarModal();
                                        if (this.$refs.archivosydocumentos) {
                                            this.$refs.archivosydocumentos.value = "";
                                        }
                                        this.mostrarToast(this.fileppt.length + " archivo(s) subido(s) correctamente.", "success");
                                        this.buscarDocPPT();
                                        this.consultado_concentrado_pendiente_implementacion();
                                    } else {
                                        this.mostrarToast("Verifique la extensión del archivo o intente nuevamente.", "warning");
                                    }
                                }
                            })
                            .catch(error => {
                                console.log(error);
                                this.mostrarToast("Error al subir el documento.", "error");
                            });
                    },

                    buscarDocPPT() {
                        //alert(this.cual_documento+""+this.folio_carpeta_doc)
                        this.fileppt = [] //limpiado vista del documento bajada en modal
                        this.fileopcional = [] //limpiado vista del documento bajada en modal 
                        this.fileentregado = [] //limpiado vista del documento bajada en modal 
                        if (this.folio_carpeta_doc != undefined) {
                            axios.post("buscar_documentos.php", {
                                    folio_carpeta_doc: this.folio_carpeta_doc,
                                    cual_documento: this.cual_documento
                                })
                                .then(response => {
                                    if (this.cual_documento == "ppt") {
                                        this.fileppt = response.data
                                        this.cantidadDOCFILE = this.fileppt.length
                                        if (this.fileppt.length > 0) {
                                            //   console.log(this.fileppt.length + "Archivos encontrados.")
                                            // console.log('sooon',this.fileppt);
                                        } else {
                                            //alert("Sin Documentos agregados.")
                                        }
                                        //this.acomodarSugerencias()
                                    }
                                })
                                .catch(error => {
                                    console.log(error);
                                });
                        }
                    },

                    eliminarDocumento(ruta) {
                        axios.post("eliminar_documento.php", {
                            ruta_eliminar: ruta,
                            cual_documento: "nofactibleopcional"
                        }).then(response => {
                            //    console.log(response.data)
                            if (response.data == "Archivo Eliminado") {
                                this.buscarDocumentos()
                                this.mostrarToast("Documento eliminado con éxito.", "success");
                            } else if (response.data == "No Eliminado") {
                                this.mostrarToast("Algo no salió bien, no se logró eliminar.", "error");
                            } else {
                                this.mostrarToast("Error al eliminar el documento.", "error");
                            }
                        }).catch(error => {
                            console.log(error)
                        })
                    },

                    eliminarPPT(ruta) {
                        if (!confirm("Desea eliminar el Documento ¿Esta seguro?")) {
                            return true
                        }
                        axios.post("eliminar_documento.php", {
                            ruta_eliminar: ruta,
                            id_concentrado: this.id_concentrado,
                            cual_documento: this.cual_documento,
                            cantidad: this.cantidadDOCFILE - 1,
                        }).then(response => {
                            if (response.data == "Archivo Eliminado") {
                                /* document.getElementById('input_file_subir').value='';
                                 let archivosydocumentos_ = documento.getElementById('archivosydocumentos');
                                 archivosydocumentos_[0].contex*/
                                this.buscarDocPPT();
                                this.cerrarModal();
                                this.consultado_concentrado_pendiente_implementacion();
                                this.mostrarToast("Archivo/Documento eliminado con éxito.", "success");
                            } else if (response.data == "No Eliminado") {
                                this.mostrarToast("Algo no salió bien, no se logró eliminar.", "error");
                            } else {
                                this.mostrarToast("Error al eliminar el documento.", "error");
                            }

                        }).catch(error => {

                        })

                    },

                    actualizarPorcentajeEnActividad(id_actividad) {
                        var selector = "select" + id_actividad
                        var porcentaje_actividad = document.getElementById(selector).value;
                        axios.post("actualizar_porcentaje_en_actividad.php", {
                            id_actividad: id_actividad,
                            porcentaje_actividad: porcentaje_actividad,
                            id_concentrado: this.id_concentrado_general
                        }).then(response => {
                            if (response.data[0] == true && response.data[1] == true) {
                                //console.log(response.data)
                                //this.consultarActividades()
                                //this.consultado_concentrado_pendiente_implementacion()
                                this.mostrarToast("Porcentaje guardado con éxito.", "success");
                                setTimeout(() => window.location.reload(), 1200);
                            } else {
                                this.mostrarToast("No se actualizaron los datos en una o dos tablas.", "error");
                            }
                        }).catch(error => {
                            console.log(error)
                        })
                        //console.log('el porcentaje es:', porcentaje_actividad);
                    },
                    /*METODOS IMPACTO DE SUGERENCIA*/
                    consultado_concentrado_pendiente_impacto() { //consulto datos del concentrado de sugerencias midiendo
                        axios.post('consulta_concentrado_pendientes_impacto.php', {}).then(response => {
                            this.concentrado_sugerencias_pendiente_impacto = response.data
                            //    console.log(this.concentrado_sugerencias_pendiente_impacto,'ARREGLO FINAL')
                        })
                    },
                    consultado_concentrado_impacto_sugerencias() { //consulto datos del concentrado impacto midiendo
                        axios.post('consulta_concentrado_impacto_midiendo.php', {}).then(response => {
                            this.concentrado_impacto_sugerencias_midiendo = response.data
                            //   console.log(this.concentrado_impacto_sugerencias_midiendo)
                        }).catch(error => {

                        })
                    },
                    editarIndicador(id, index_actualizar, ordenar) {
                        // console.log(this.concentrado_impacto_sugerencias_midiendo)
                        //    console.log(index_actualizar)

                        if (index_actualizar == "") { //accion del boton cancelar.
                            this.btn_actualizar = false
                            this.id_actualiza = '' // ocultar edits en editar
                        } else {

                            if (this.concentrado_impacto_sugerencias_midiendo.length > 0) {

                                for (let index = 0; index < this.concentrado_impacto_sugerencias_midiendo.length; index++) { // si existe un registro colocalo a las variables
                                    if (this.concentrado_impacto_sugerencias_midiendo[index].id_concentrado == id && this.concentrado_impacto_sugerencias_midiendo[index].orden == ordenar) {
                                        this.btn_actualizar = true
                                        this.id_actualiza = index_actualizar

                                        this.indicador = this.concentrado_impacto_sugerencias_midiendo[index].indicador
                                        this.unidades = this.concentrado_impacto_sugerencias_midiendo[index].unidades
                                        this.linea_base = this.concentrado_impacto_sugerencias_midiendo[index].linea_base
                                        this.periodo_de_medicion = this.concentrado_impacto_sugerencias_midiendo[index].periodo
                                        this.mes1 = this.concentrado_impacto_sugerencias_midiendo[index].mes1
                                        this.mes2 = this.concentrado_impacto_sugerencias_midiendo[index].mes2
                                        this.mes3 = this.concentrado_impacto_sugerencias_midiendo[index].mes3
                                        this.mes4 = this.concentrado_impacto_sugerencias_midiendo[index].mes4
                                        this.mes5 = this.concentrado_impacto_sugerencias_midiendo[index].mes5
                                        this.mes6 = this.concentrado_impacto_sugerencias_midiendo[index].mes6
                                        this.mes7 = this.concentrado_impacto_sugerencias_midiendo[index].mes7
                                        this.mes8 = this.concentrado_impacto_sugerencias_midiendo[index].mes8
                                        this.mes9 = this.concentrado_impacto_sugerencias_midiendo[index].mes9
                                        this.mes10 = this.concentrado_impacto_sugerencias_midiendo[index].mes10
                                        this.mes11 = this.concentrado_impacto_sugerencias_midiendo[index].mes11
                                        this.mes12 = this.concentrado_impacto_sugerencias_midiendo[index].mes12
                                        break;
                                    } else {
                                        this.btn_actualizar = true
                                        this.id_actualiza = index_actualizar
                                        this.indicador = ''
                                        this.unidades = ''
                                        this.linea_base = ''
                                        this.periodo_de_medicion = 1
                                        this.mes1 = ''
                                        this.mes2 = ''
                                        this.mes3 = ''
                                        this.mes4 = ''
                                        this.mes5 = ''
                                        this.mes6 = ''
                                        this.mes7 = ''
                                        this.mes8 = ''
                                        this.mes9 = ''
                                        this.mes10 = ''
                                        this.mes11 = ''
                                        this.mes12 = ''

                                    }
                                }
                            } else { // de lo contrario nadas activa los input
                                this.btn_actualizar = true
                                this.id_actualiza = index_actualizar
                                this.indicador = ''
                                this.unidades = ''
                                this.linea_base = ''
                                this.periodo_de_medicion = 1
                                this.mes1 = ''
                                this.mes2 = ''
                                this.mes3 = ''
                                this.mes4 = ''
                                this.mes5 = ''
                                this.mes6 = ''
                                this.mes7 = ''
                                this.mes8 = ''
                                this.mes9 = ''
                                this.mes10 = ''
                                this.mes11 = ''
                                this.mes12 = ''
                            }
                        }
                    },
                    guardarEditarIndicador(id_concentrado, folio, orden) {
                        //    console.log(id_concentrado+""+orden)
                        axios.post('guardar_actualizar_datos_impacto.php', {
                            id_concentrado: id_concentrado,
                            indicador: this.indicador,
                            folio: folio,
                            unidades: this.unidades,
                            linea_base: this.linea_base,
                            periodo_de_medicion: this.periodo_de_medicion,
                            mes1: this.mes1,
                            mes2: this.mes2,
                            mes3: this.mes3,
                            mes4: this.mes4,
                            mes5: this.mes5,
                            mes6: this.mes6,
                            mes7: this.mes7,
                            mes8: this.mes8,
                            mes9: this.mes9,
                            mes10: this.mes10,
                            mes11: this.mes11,
                            mes12: this.mes12,
                            orden: orden
                        }).then(response => {
                            //    console.log(response.data)
                            if (response.data == true) {
                                this.btn_actualizar = false //oculta btn guardar
                                this.id_actualiza = '' //ocular inpust 
                                this.mostrarToast("Datos de impacto guardados con éxito.", "success");
                                this.consultado_concentrado_impacto_sugerencias();
                            } else {
                                this.mostrarToast("Los datos no se guardaron.", "error");
                            }

                        }).catch(error => {
                            console.log(error);
                            this.mostrarToast("Error de conexión al guardar los datos.", "error");
                        })

                    },

                    /* motivo_gerente(posicion){
                         axios.post('guardar_actualizar_datos_impacto.php',{
                         id_concentrado: id_concentrado,

                         }).then(response =>{
                             console.log(response.data)

                         }).catch(error =>{

                         })
                     },*/

                    vaciarMeses(id) {

                        if (this.periodo_de_medicion == 1) {
                            for (let index = 0; index < this.concentrado_impacto_sugerencias_midiendo.length; index++) {
                                if (this.concentrado_impacto_sugerencias_midiendo[index].id_concentrado == id) {
                                    this.mes1 = this.concentrado_impacto_sugerencias_midiendo[index].mes1
                                    this.mes2 = ''
                                    this.mes3 = ''
                                    this.mes4 = ''
                                    this.mes5 = ''
                                    this.mes6 = ''
                                    this.mes7 = ''
                                    this.mes8 = ''
                                    this.mes9 = ''
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                    break
                                } else {
                                    this.mes1 = ''
                                    this.mes2 = ''
                                    this.mes3 = ''
                                    this.mes4 = ''
                                    this.mes5 = ''
                                    this.mes6 = ''
                                    this.mes7 = ''
                                    this.mes8 = ''
                                    this.mes9 = ''
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                }
                            }
                        } else if (this.periodo_de_medicion == 2) {
                            for (let index = 0; index < this.concentrado_impacto_sugerencias_midiendo.length; index++) {
                                if (this.concentrado_impacto_sugerencias_midiendo[index].id_concentrado == id) {
                                    this.mes1 = this.concentrado_impacto_sugerencias_midiendo[index].mes1
                                    this.mes2 = this.concentrado_impacto_sugerencias_midiendo[index].mes2
                                    this.mes3 = ''
                                    this.mes4 = ''
                                    this.mes5 = ''
                                    this.mes6 = ''
                                    this.mes7 = ''
                                    this.mes8 = ''
                                    this.mes9 = ''
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                    break
                                } else {
                                    this.mes1 = ''
                                    this.mes2 = ''
                                    this.mes3 = ''
                                    this.mes4 = ''
                                    this.mes5 = ''
                                    this.mes6 = ''
                                    this.mes7 = ''
                                    this.mes8 = ''
                                    this.mes9 = ''
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                }
                            }
                        } else if (this.periodo_de_medicion == 3) {
                            for (let index = 0; index < this.concentrado_impacto_sugerencias_midiendo.length; index++) {
                                if (this.concentrado_impacto_sugerencias_midiendo[index].id_concentrado == id) {
                                    this.mes1 = this.concentrado_impacto_sugerencias_midiendo[index].mes1
                                    this.mes2 = this.concentrado_impacto_sugerencias_midiendo[index].mes2
                                    this.mes3 = this.concentrado_impacto_sugerencias_midiendo[index].mes3
                                    this.mes4 = ''
                                    this.mes5 = ''
                                    this.mes6 = ''
                                    this.mes7 = ''
                                    this.mes8 = ''
                                    this.mes9 = ''
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                    break
                                } else {
                                    this.mes1 = ''
                                    this.mes2 = ''
                                    this.mes3 = ''
                                    this.mes4 = ''
                                    this.mes5 = ''
                                    this.mes6 = ''
                                    this.mes7 = ''
                                    this.mes8 = ''
                                    this.mes9 = ''
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                }
                            }

                        } else if (this.periodo_de_medicion == 4) {
                            for (let index = 0; index < this.concentrado_impacto_sugerencias_midiendo.length; index++) {
                                if (this.concentrado_impacto_sugerencias_midiendo[index].id_concentrado == id) {
                                    this.mes1 = this.concentrado_impacto_sugerencias_midiendo[index].mes1
                                    this.mes2 = this.concentrado_impacto_sugerencias_midiendo[index].mes2
                                    this.mes3 = this.concentrado_impacto_sugerencias_midiendo[index].mes3
                                    this.mes4 = this.concentrado_impacto_sugerencias_midiendo[index].mes4
                                    this.mes5 = ''
                                    this.mes6 = ''
                                    this.mes7 = ''
                                    this.mes8 = ''
                                    this.mes9 = ''
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                    break
                                } else {
                                    this.mes1 = ''
                                    this.mes2 = ''
                                    this.mes3 = ''
                                    this.mes4 = ''
                                    this.mes5 = ''
                                    this.mes6 = ''
                                    this.mes7 = ''
                                    this.mes8 = ''
                                    this.mes9 = ''
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                }
                            }

                        } else if (this.periodo_de_medicion == 5) {
                            for (let index = 0; index < this.concentrado_impacto_sugerencias_midiendo.length; index++) {
                                if (this.concentrado_impacto_sugerencias_midiendo[index].id_concentrado == id) {
                                    this.mes1 = this.concentrado_impacto_sugerencias_midiendo[index].mes1
                                    this.mes2 = this.concentrado_impacto_sugerencias_midiendo[index].mes2
                                    this.mes3 = this.concentrado_impacto_sugerencias_midiendo[index].mes3
                                    this.mes4 = this.concentrado_impacto_sugerencias_midiendo[index].mes4
                                    this.mes5 = this.concentrado_impacto_sugerencias_midiendo[index].mes5
                                    this.mes6 = ''
                                    this.mes7 = ''
                                    this.mes8 = ''
                                    this.mes9 = ''
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                    break
                                } else {
                                    this.mes1 = ''
                                    this.mes2 = ''
                                    this.mes3 = ''
                                    this.mes4 = ''
                                    this.mes5 = ''
                                    this.mes6 = ''
                                    this.mes7 = ''
                                    this.mes8 = ''
                                    this.mes9 = ''
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                }
                            }

                        } else if (this.periodo_de_medicion == 6) {
                            for (let index = 0; index < this.concentrado_impacto_sugerencias_midiendo.length; index++) {
                                if (this.concentrado_impacto_sugerencias_midiendo[index].id_concentrado == id) {
                                    this.mes1 = this.concentrado_impacto_sugerencias_midiendo[index].mes1
                                    this.mes2 = this.concentrado_impacto_sugerencias_midiendo[index].mes2
                                    this.mes3 = this.concentrado_impacto_sugerencias_midiendo[index].mes3
                                    this.mes4 = this.concentrado_impacto_sugerencias_midiendo[index].mes4
                                    this.mes5 = this.concentrado_impacto_sugerencias_midiendo[index].mes5
                                    this.mes6 = this.concentrado_impacto_sugerencias_midiendo[index].mes6
                                    this.mes7 = ''
                                    this.mes8 = ''
                                    this.mes9 = ''
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                    break
                                } else {
                                    this.mes1 = ''
                                    this.mes2 = ''
                                    this.mes3 = ''
                                    this.mes4 = ''
                                    this.mes5 = ''
                                    this.mes6 = ''
                                    this.mes7 = ''
                                    this.mes8 = ''
                                    this.mes9 = ''
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                }
                            }

                        } else if (this.periodo_de_medicion == 7) {
                            for (let index = 0; index < this.concentrado_impacto_sugerencias_midiendo.length; index++) {
                                if (this.concentrado_impacto_sugerencias_midiendo[index].id_concentrado == id) {
                                    this.mes1 = this.concentrado_impacto_sugerencias_midiendo[index].mes1
                                    this.mes2 = this.concentrado_impacto_sugerencias_midiendo[index].mes2
                                    this.mes3 = this.concentrado_impacto_sugerencias_midiendo[index].mes3
                                    this.mes4 = this.concentrado_impacto_sugerencias_midiendo[index].mes4
                                    this.mes5 = this.concentrado_impacto_sugerencias_midiendo[index].mes5
                                    this.mes6 = this.concentrado_impacto_sugerencias_midiendo[index].mes6
                                    this.mes7 = this.concentrado_impacto_sugerencias_midiendo[index].mes7
                                    this.mes8 = ''
                                    this.mes9 = ''
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                    break
                                } else {
                                    this.mes1 = ''
                                    this.mes2 = ''
                                    this.mes3 = ''
                                    this.mes4 = ''
                                    this.mes5 = ''
                                    this.mes6 = ''
                                    this.mes7 = ''
                                    this.mes8 = ''
                                    this.mes9 = ''
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                }
                            }


                        } else if (this.periodo_de_medicion == 8) {
                            for (let index = 0; index < this.concentrado_impacto_sugerencias_midiendo.length; index++) {
                                if (this.concentrado_impacto_sugerencias_midiendo[index].id_concentrado == id) {
                                    this.mes1 = this.concentrado_impacto_sugerencias_midiendo[index].mes1
                                    this.mes2 = this.concentrado_impacto_sugerencias_midiendo[index].mes2
                                    this.mes3 = this.concentrado_impacto_sugerencias_midiendo[index].mes3
                                    this.mes4 = this.concentrado_impacto_sugerencias_midiendo[index].mes4
                                    this.mes5 = this.concentrado_impacto_sugerencias_midiendo[index].mes5
                                    this.mes6 = this.concentrado_impacto_sugerencias_midiendo[index].mes6
                                    this.mes7 = this.concentrado_impacto_sugerencias_midiendo[index].mes7
                                    this.mes8 = this.concentrado_impacto_sugerencias_midiendo[index].mes8
                                    this.mes9 = ''
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                    break
                                } else {
                                    this.mes1 = ''
                                    this.mes2 = ''
                                    this.mes3 = ''
                                    this.mes4 = ''
                                    this.mes5 = ''
                                    this.mes6 = ''
                                    this.mes7 = ''
                                    this.mes8 = ''
                                    this.mes9 = ''
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                }
                            }

                        } else if (this.periodo_de_medicion == 9) {
                            for (let index = 0; index < this.concentrado_impacto_sugerencias_midiendo.length; index++) {
                                if (this.concentrado_impacto_sugerencias_midiendo[index].id_concentrado == id) {
                                    this.mes1 = this.concentrado_impacto_sugerencias_midiendo[index].mes1
                                    this.mes2 = this.concentrado_impacto_sugerencias_midiendo[index].mes2
                                    this.mes3 = this.concentrado_impacto_sugerencias_midiendo[index].mes3
                                    this.mes4 = this.concentrado_impacto_sugerencias_midiendo[index].mes4
                                    this.mes5 = this.concentrado_impacto_sugerencias_midiendo[index].mes5
                                    this.mes6 = this.concentrado_impacto_sugerencias_midiendo[index].mes6
                                    this.mes7 = this.concentrado_impacto_sugerencias_midiendo[index].mes7
                                    this.mes8 = this.concentrado_impacto_sugerencias_midiendo[index].mes8
                                    this.mes9 = this.concentrado_impacto_sugerencias_midiendo[index].mes9
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                    break
                                } else {
                                    this.mes1 = ''
                                    this.mes2 = ''
                                    this.mes3 = ''
                                    this.mes4 = ''
                                    this.mes5 = ''
                                    this.mes6 = ''
                                    this.mes7 = ''
                                    this.mes8 = ''
                                    this.mes9 = ''
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                }
                            }

                        } else if (this.periodo_de_medicion == 10) {
                            for (let index = 0; index < this.concentrado_impacto_sugerencias_midiendo.length; index++) {
                                if (this.concentrado_impacto_sugerencias_midiendo[index].id_concentrado == id) {
                                    this.mes1 = this.concentrado_impacto_sugerencias_midiendo[index].mes1
                                    this.mes2 = this.concentrado_impacto_sugerencias_midiendo[index].mes2
                                    this.mes3 = this.concentrado_impacto_sugerencias_midiendo[index].mes3
                                    this.mes4 = this.concentrado_impacto_sugerencias_midiendo[index].mes4
                                    this.mes5 = this.concentrado_impacto_sugerencias_midiendo[index].mes5
                                    this.mes6 = this.concentrado_impacto_sugerencias_midiendo[index].mes6
                                    this.mes7 = this.concentrado_impacto_sugerencias_midiendo[index].mes7
                                    this.mes8 = this.concentrado_impacto_sugerencias_midiendo[index].mes8
                                    this.mes9 = this.concentrado_impacto_sugerencias_midiendo[index].mes9
                                    this.mes10 = this.concentrado_impacto_sugerencias_midiendo[index].mes10
                                    this.mes11 = ''
                                    this.mes12 = ''
                                    break
                                } else {
                                    this.mes1 = ''
                                    this.mes2 = ''
                                    this.mes3 = ''
                                    this.mes4 = ''
                                    this.mes5 = ''
                                    this.mes6 = ''
                                    this.mes7 = ''
                                    this.mes8 = ''
                                    this.mes9 = ''
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                }
                            }

                        } else if (this.periodo_de_medicion == 11) {
                            for (let index = 0; index < this.concentrado_impacto_sugerencias_midiendo.length; index++) {
                                if (this.concentrado_impacto_sugerencias_midiendo[index].id_concentrado == id) {
                                    this.mes1 = this.concentrado_impacto_sugerencias_midiendo[index].mes1
                                    this.mes2 = this.concentrado_impacto_sugerencias_midiendo[index].mes2
                                    this.mes3 = this.concentrado_impacto_sugerencias_midiendo[index].mes3
                                    this.mes4 = this.concentrado_impacto_sugerencias_midiendo[index].mes4
                                    this.mes5 = this.concentrado_impacto_sugerencias_midiendo[index].mes5
                                    this.mes6 = this.concentrado_impacto_sugerencias_midiendo[index].mes6
                                    this.mes7 = this.concentrado_impacto_sugerencias_midiendo[index].mes7
                                    this.mes8 = this.concentrado_impacto_sugerencias_midiendo[index].mes8
                                    this.mes9 = this.concentrado_impacto_sugerencias_midiendo[index].mes9
                                    this.mes10 = this.concentrado_impacto_sugerencias_midiendo[index].mes10
                                    this.mes11 = this.concentrado_impacto_sugerencias_midiendo[index].mes11
                                    this.mes12 = ''
                                    break
                                } else {
                                    this.mes1 = ''
                                    this.mes2 = ''
                                    this.mes3 = ''
                                    this.mes4 = ''
                                    this.mes5 = ''
                                    this.mes6 = ''
                                    this.mes7 = ''
                                    this.mes8 = ''
                                    this.mes9 = ''
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                }
                            }

                        } else if (this.periodo_de_medicion == 12) {
                            for (let index = 0; index < this.concentrado_impacto_sugerencias_midiendo.length; index++) {
                                if (this.concentrado_impacto_sugerencias_midiendo[index].id_concentrado == id) {
                                    this.mes1 = this.concentrado_impacto_sugerencias_midiendo[index].mes1
                                    this.mes2 = this.concentrado_impacto_sugerencias_midiendo[index].mes2
                                    this.mes3 = this.concentrado_impacto_sugerencias_midiendo[index].mes3
                                    this.mes4 = this.concentrado_impacto_sugerencias_midiendo[index].mes4
                                    this.mes5 = this.concentrado_impacto_sugerencias_midiendo[index].mes5
                                    this.mes6 = this.concentrado_impacto_sugerencias_midiendo[index].mes6
                                    this.mes7 = this.concentrado_impacto_sugerencias_midiendo[index].mes7
                                    this.mes8 = this.concentrado_impacto_sugerencias_midiendo[index].mes8
                                    this.mes9 = this.concentrado_impacto_sugerencias_midiendo[index].mes9
                                    this.mes10 = this.concentrado_impacto_sugerencias_midiendo[index].mes10
                                    this.mes11 = this.concentrado_impacto_sugerencias_midiendo[index].mes11
                                    this.mes12 = this.concentrado_impacto_sugerencias_midiendo[index].mes12
                                    break
                                } else {
                                    this.mes1 = ''
                                    this.mes2 = ''
                                    this.mes3 = ''
                                    this.mes4 = ''
                                    this.mes5 = ''
                                    this.mes6 = ''
                                    this.mes7 = ''
                                    this.mes8 = ''
                                    this.mes9 = ''
                                    this.mes10 = ''
                                    this.mes11 = ''
                                    this.mes12 = ''
                                }
                            }

                        }

                    },

                    duplicarImpacto(folio_duplicar) {
                        var array = []
                        var array_completo = []
                        array_completo = this.concentrado_sugerencias_pendiente_impacto
                        var resultado = array_completo.findLastIndex((element) => element.folio === folio_duplicar) //obtengo la posicion del objeto en el arreglo
                        array = array_completo[resultado] //asigno esa posicion a un nuevo arreglo.
                        var sumar = 0
                        for (let index = 0; index < array_completo.length; index++) {
                            if (array_completo[index].folio === folio_duplicar) {
                                sumar++;
                            }
                        }
                        var arr = Object.entries(array);
                        //    console.log(arr[56][1]=sumar+1,'ARREGLO')
                        var array = Object.fromEntries(arr);
                        array_completo.splice(0, 0, array) //lo agrego en la siguiente posicion donde gue en contrada la posicion.
                        //    console.log(array_completo,'ARRAY TRABAJANDO')
                    },
                    finalizarMedicionImpacto(id_concentrado) {
                        if (!confirm("¿Desea finalizar ?")) return;
                        axios.post("actualizar_medicion_status.php", {
                            id_concentrado: id_concentrado
                        }).then(response => {
                            //     console.log(response.data)
                            this.consultado_concentrado_pendiente_impacto()
                        })
                    },
                }
            }
            const app = Vue.createApp(vue3);
            app.component('modal-base', ModalBase);
            app.component('toast-notificacion', ToastNotificacion);
            const mountedApp = app.mount('#app');
        </script>
    </body>

    </html>
<?php
} else {
    header("Location: index.php");
}
?>