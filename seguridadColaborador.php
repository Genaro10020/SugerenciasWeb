<?php
session_start();
if ($_SESSION["usuario"] && $_SESSION["tipo"] == "Colaborador") {
    $fotoTomada = "false";
    if (isset($_GET["FotoTomada"])) {
        $fotoTomada = $_GET["FotoTomada"];
    }
?>
    <!DOCTYPE html>
    <html lang="en">

     <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://unpkg.com/vue@3.2.36/dist/vue.global.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Stint+Ultra+Condensed&display=swap" rel="stylesheet" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Andika&display=swap" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="estilos/miestilo.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    </head> 

    <body>
        <style>
            /* #app{
            font-family: 'Andika', sans-serif;
            }*/
            /*ENCABEZADO */
            .titulo {
                color: white;
                font-family: 'Fjalla One', sans-serif;

            }
            .subtitulo {

                font-family: 'Stint Ultra Condensed', cursive;

            }
            .btn_principal_coloborador {
                border-radius: 100px;
                height: 50px;
                width: 50px;
                box-shadow: 0px 0px 2px black;
                background-color: rgb(158, 0, 0);

            }
            .btn_principal_coloborador:hover {
                border-radius: 100px;
                height: 50px;
                width: 50px;
                box-shadow: 0px 0px 10px rgb(0, 0, 0);
                background-color: rgb(35, 54, 226);
            }

            /*FIN ENCABEZADO*/
            .contenedorHallazgo {
                width: 94%;
                height: 100%;
                border: 1px solid gray;
            }
        </style>


        <div id="app" class="container-fluid  "><!--BODY-->
            <!--BARRA SUPERIOR-->
            <div class="row  d-flex justify-content-around align-items-center" style="height:10vh; background-color: rgba(181,0,0,1); box-shadow: 0px 0px 12px -2px black;">
                <div class="row align-items-center bg-white">
                    <!--style="box-shadow: 0px 0px 10px -2px black"-->
                    <div class="col-2 d-flex align-items-center rounded-end" style=" height:45.8833px;"><img class="img-fluid" src="img/logo_gonher.png"></img></div>
                    <div class="col-8 d-flex align-items-center justify-content-center">
                        <div>
                            <div class="titulo lh-1 mt-3 text-dark fs-2 fw-bold text-center">Seguridad</div>
                            <div class="subtitulo fs-5 lh-1  text-center mt-1 text-secondary mb-3"><?php echo $_SESSION['nombre']; ?></div>
                        </div>
                    </div>
                    <div class=" col-2 d-flex align-items-center rounded-start" style="height:45.8833px"><img class="img-fluid ms-2" style=" max-height:80px;" src="img/logo_opex.jpg"></img></div>
                </div>
            </div>
            <!--CUERPO-->

            <!--ESTO SOLO LE APARECE AL ADMIN -->
            <?php if ($_SESSION["esSyma"]): ?>
                <div class="text-center pt-3">
                    <button class="btn btn-danger btn-sm me-1" @click="misHallazgos()">
                        Mis Hallazgos
                    </button>
                    <button class="btn btn-danger btn-sm me-1" @click="concentradoHallazgos()">
                        Concentrado
                    </button>
                    <button class="btn btn-danger btn-sm me-1" @click="responsables()">
                        Responsables
                    </button>
                     <button class="btn btn-danger btn-sm me-1" @click="altaConsultaUsuarios()">
                        Usuarios
                    </button>
                </div>
            <?php endif; ?>
            <!--ESTO SOLO LE APARECE A LOS RESPONSABLES -->
            <?php if (($_SESSION["esResponsableHallazgo"] ?? false) !== false): ?>
                <div class="text-center pt-3">
                    <button class="btn btn-danger btn-sm me-1" @click="misHallazgos()">
                        Mis Hallazgos
                    </button>
                    <button class="btn btn-danger btn-sm me-1" @click="concentradoHallazgos()">
                        Concentrado
                    </button>
                </div>
            <?php endif; ?>

            <!--APARTADO PARA ENVIAR Y VER HALLAZGOS PROPIOS-->
            <div v-show="bandera_misHallazgosOconcentrado == 'MisHallazgos'" class="row justify-content-center"
                style="min-height:75vh;">

                <div class="contenedorHallazgo mt-3 pb-2 row justify-content-center">
                    <label for="descripcionHallazgo">Descripción del hallazgo:</label>
                    <div class="form-group row">

                        <div class="col-11">
                            <textarea inputmode="text" @keyup="hayTextoHallazgo()" style="outline:none; resize:none"
                                v-model="texto" class="form-control d-flex" id="descripcionHallazgo" rows="3"></textarea>
                        </div>

                        <div class="col-1 d-flex align-items-center">
                            <button
                                :class="{'btn btn-danger': listo_micro !== true,'btn btn-success': listo_micro === true}"
                                @click="btnVoz()">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-mic" viewBox="0 0 16 16">
                                    <path
                                        d="M3.5 6.5A.5.5 0 0 1 4 7v1a4 4 0 0 0 8 0V7a.5.5 0 0 1 1 0v1a5 5 0 0 1-4.5 4.975V15h3a.5.5 0 0 1 0 1h-7a.5.5 0 0 1 0-1h3v-2.025A5 5 0 0 1 3 8V7a.5.5 0 0 1 .5-.5" />
                                    <path
                                        d="M10 8a2 2 0 1 1-4 0V3a2 2 0 1 1 4 0zM8 0a3 3 0 0 0-3 3v5a3 3 0 0 0 6 0V3a3 3 0 0 0-3-3" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="col-12 d-flex justify-content-center">
                        <?php if (isset($_GET['app'])) { ?>
                            <span class="badge alert-info">Si el botón micrófono no realiza ninguna acción actualice su
                                App.</span>
                        <?php } ?>
                    </div>
                    <!--<div class="text-center" style="border:1px solid red; height:30%; width:100%;">
                                <?php if (isset($_GET['app'])) { ?>
                                    <div class="col-12 " style="margin-top:10%">     
                                                <div class="col-12 offset-lg-4 col-lg-4 d-flex justify-content-center">
                                                    <a href="ejecutarCamaraMovilSeguridad.php" class="btn_photo"> <img src="img/photo.png" class="img-responsive" width="50"/></a>
                                                </div>
                                                <div class="col-12 offset-lg-4 col-lg-4 d-flex justify-content-center">
                                                    <label class="alert alert-info mt-1" style="font-size:0.8em">Tomar evidencia</label>
                                                </div>
                                    </div>
                                <?php
                                } else {
                                ?>
                                    <span class="badge alert-danger">Dispositivo no compatible con cámara. (Solo Android)</span>
                                <?php
                                } ?>     
                                </div>-->
                    <div class="pt-2"> <!-- TIPO ---->
                        <select v-model="select_tipo" class="form-select form-select-sm"
                            aria-label=".form-select-sm example">
                            <option value="" disabled selected>Tipo de hallazgo</option>
                            <option value="Acto inseguro">Acto inseguro</option>
                            <option value="Condición insegura">Condición insegura</option>
                        </select>
                    </div>

                    <div class="pt-2"> <!--- PLANTA --->
                        <select v-model="select_planta" @change="select_area=''" class="form-select form-select-sm"
                            aria-label=".form-select-sm example">
                            <option value="" disabled selected>Seleccione una planta</option>
                            <option value="Enerya">Enerya</option>
                            <option value="Riasa">Riasa</option>
                        </select>

                        <div v-if="select_planta=='Enerya'" :disabled="select_planta==''"> <!--areas enerya-->
                            <div class="pt-2"> <!--- AREAS --->
                                <select v-model="select_area" class="form-select form-select-sm"
                                    aria-label=".form-select-sm example">
                                    <option value="" disabled>Seleccione Área </option>
                                    <option v-for="area in areas_enerya" :value="area.id">
                                        {{area.area}}
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div v-if="select_planta=='Riasa'" :disabled="select_planta==''"> <!--areas riasa-->
                            <div class="pt-2"> <!--- AREAS --->
                                <select v-model="select_area" class="form-select form-select-sm"
                                    aria-label=".form-select-sm example">
                                    <option value="" disabled>Seleccione Área </option>
                                    <option v-for="area in areas_riasa" :value="area.id">
                                        {{area.area}}
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!--boton de enviar-->
                    <div class="d-flex justify-content-center pt-2">
                        <button class="btn btn-success"
                            :disabled="select_tipo=='' || select_planta=='' || select_area == '' || texto.trim()==''"
                            @click="enviarHallazgo()">
                            enviar
                        </button>
                    </div>
                    <div class=" d-flex justify-content-center">
                        <span v-show="bandera_msj_hallazgo==true" class="badge bg-primary text-white mt-2"
                            style="font-size:10px;">
                            Su hallazgo fue enviado
                        </span>
                    </div>
                    <div class=" d-flex justify-content-center">
                        <span v-show="foto_tomada=='true'" class="badge bg-primary text-white mt-2" style="font-size:10px;">
                            La fotografía se guardo con éxito.
                        </span>
                    </div>
                </div>

                <div style="height:1em;">

                </div>

                <!-- TABLA DE CONCENTRADO DE HALLAZGOS PROPIOS -->
                <div class="div-scroll-vertial"><!--scroll-->

                    <table v-if="concentrado_hallazgos.length>0" class="table table-striped " style=" font-size: 0.8em;">
                        <thead>
                            <tr class="align-middle text-center"
                                style="background:rgb(137, 0, 0); height:5px; color:white; font-size: 1em;">
                                <th scope="col">#</th>
                                <th v-if="movil==true" scope="col">Fotografía</th>
                                <th scope="col">Tipo</th>
                                <th scope="col">Descripción</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="align-middle" v-for="(concentrado, index) in concentrado_hallazgos">
                                <td class="text-center">{{index+1}}</td>
                                <td v-if="movil==true" class="text-center">
                                    <div v-if="concentrado.existe_foto==1">
                                        <img :src="'fotografiaSeguridad/' + numero_nomina + '/' + concentrado.id + '/fotografia.jpeg?'+Math.random()"
                                            class="img-responsive" width="50" alt="Sin Fotografía" />
                                    </div>
                                    <div v-else class="d-flex text-center">
                                        <div class="col-12 d-flex justify-content-center">
                                            <div class="col-12 d-flex-colum justify-content-center text-center">
                                                <a :href="'ejecutarCamaraMovilSeguridad.php?UltimoID=' + concentrado.id+'&&NumeroNomina='+numero_nomina"
                                                    class="btn_photo mx-auto">

                                                    <img src="img/photo.png" class="img-responsive" width="50" />
                                                </a>
                                                <span class="badge alert-warning">Tomar Fotografía</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">{{concentrado.tipo_hallazgo}} </td>
                                <td>{{concentrado.descripcion_hallazgo}}</td>
                                <td>
                                    <!-- Estado (Intacto según tus requerimientos) -->
                                    <div class="mb-2">
                                        <span class="badge rounded-pill shadow-sm"
                                            :class="obtenerEstado(concentrado.status).color" :style="obtenerEstado(concentrado.status).style 
                                                ? { backgroundColor: obtenerEstado(concentrado.status).style, color: obtenerEstado(concentrado.status).textColor }
                                                :{ color: obtenerEstado(concentrado.status).textColor} ">
                                            {{ obtenerEstado(concentrado.status).title }}
                                        </span>
                                    </div>

                                    <!-- Sección de Comentarios con Títulos en Negrita (Propuesta 2) -->
                                    <div v-if="concentrado.status === 'esperando_syma' || concentrado.status === 'finalizado'"
                                        class="mt-2 text-dark small" style="line-height: 1.3;">

                                        <!-- Comentario del responsable -->
                                        <div v-if="concentrado.comentario_responsable !== '' && concentrado.comentario_responsable !== null"
                                            class="mb-1">
                                            <strong class="text-secondary d-block">Comentario del responsable:</strong>
                                            <span class="text-muted text-break">{{ concentrado.comentario_responsable
                                                }}</span>
                                            <br>
                                        </div>

                                        <!-- Comentario de SYMA -->
                                        <div
                                            v-if="concentrado.comentario_syma !== '' && concentrado.comentario_syma !== null">
                                            <strong class="text-secondary d-block">Comentario de SYMA:</strong>
                                            <span class="text-muted text-break">{{ concentrado.comentario_syma }}</span>
                                        </div>

                                    </div>
                                </td>

                                <!-- <td>{{concentrado.descripcion_hallazgo}}</td>
                                    <td v-if="concentrado.status == 'Sin Atender' || concentrado.status == 'En Proceso' || concentrado.status == 'Atendido' || concentrado.status == 'Comentario' || concentrado.status == 'Finalizar'">
                                        <span class="badge bg-dark" style="font-size:12px;">{{concentrado.status}}</span>
                                    </td>
                                    <td v-else><span class="badge bg-info" style="font-size:12px;">Finalizado:</span> {{concentrado.status}}</td> -->
                            </tr>
                        </tbody>
                    </table>
                    <div v-else class="d-flex  justify-content-center">
                        <span class="alert bg-warning ">No cuenta con hallazgos reportados, esperamos tu
                            participación.</span>
                    </div>
                </div><!--scroll-->

            </div><!--FIN CUERPO-->

            <!-- CONCENTRADO DE HALLAZGOS SOLO PARA EL ADMINISTRADOR -->
            <div v-show="bandera_misHallazgosOconcentrado == 'Concentrado'" class="row justify-content-center pt-2"
                style="min-height:75vh;">
                <div class="col-12 col-xxl-10 px-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                        <div class="input-group input-group-sm shadow-sm" style="max-width: 420px;">
                            <span class="input-group-text bg-white border-end-0 text-secondary">
                                <i class="bi bi-search"></i>
                            </span>

                            <input 
                                type="text"
                                class="form-control border-start-0 shadow-none"
                                v-model="busquedaGlobal"
                                @input="filtrarHallazgosGlobal"
                                placeholder="Buscar por ID, fecha, tipo, descripcion, planta, área o estatus...">
                            <button
                                v-if="busquedaGlobla !== ''"
                                type="button"
                                class="btn btn-outline-secondary border-start-0"
                                @click="limpiarBusquedaGlobal"
                                title="Limpiar búsqueda"
                            >
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>

                        <span v-if="busquedaGlobal.trim() !== ''" class="badge bg-light text-dark border shadow-sm">
                            Filtro activo: "{{ busquedaGlobal }}" ({{ totalRegistros }}) coincidencia(s)
                        </span>
                    </div>
                    <div class="table-responsive shadow-sm rounded bg-white border" style="max-height: 68vh; overflow-y: auto;">
                        <div v-if="concentradoHallazgoCargando" class="text-center py-5">
                            <div class="spinner-border text-danger" role="status">
                                <span class="visually-hidden">Cargando...</span>
                            </div>
                            <p class="text-muted mt-2 mb-0 small">Cargando hallazgos...</p>
                        </div>

                        <table v-else-if="concentrado_hallazgos.length > 0" class="table table-hover align-middle mb-0"
                            style="font-size: 0.9rem;">

                            <thead class="sticky-top text-white text-uppercase tracking-wider text-center align-middle"
                                style="background-color: rgb(137, 0, 0); z-index: 10; font-size: 0.75rem;">
                                <tr>
                                    <th scope="col" class="py-3 ps-3 text-center align-middle" style="width: 50px;">#</th>
                                    <th scope="col" class="py-3 text-center align-middle">Identificador & Fecha</th>
                                    <th scope="col" class="py-3 text-center align-middle" hidden>Colaborador</th>
                                    <th scope="col" class="py-3 text-center align-middle">Tipo y Descripción</th>
                                    <th scope="col" class="py-3 text-center align-middle">Ubicación (Planta / Área)</th>
                                    <th scope="col" class="py-3 text-center align-middle">Evidencia</th>
                                    <th scope="col" class="py-3 text-center align-middle">Estatus / Acciones</th>
                                    <?php if (($_SESSION["esResponsableHallazgo"] ?? true) !== true): ?>
                                    <th scope="col" class="py-3 text-center pe-3 align-middle" style="width: 70px;">Borrar
                                    </th>
                                    <?php endif; ?>
                                </tr>
                            </thead>

                            <tbody class="border-top-0">
                                <tr v-for="(concentrado, index) in concentrado_hallazgos" :key="concentrado.id"
                                    class="border-bottom">

                                    <td class="ps-3 fw-bold text-secondary text-center">{{ index + 1 }}</td>

                                    <td class="text-center">
                                        <div class="d-flex flex-column align-items-center">
                                            <span class="fw-bold text-dark"><i class="bi bi-hash text-muted"></i>{{
                                                concentrado.id
                                                }}</span>
                                            <span class="text-muted" style="font-size: 0.8rem;"><i
                                                    class="bi bi-calendar3 me-1"></i>{{ concentrado.fecha_hallazgo }}</span>
                                        </div>
                                    </td>
                                    <td hidden>
                                        <div class="fw-semibold text-dark mb-1" style="font-size: 0.9rem; line-height: 1.2;">{{
                                            concentrado.colaborador }}</div>
                                        <span class="text-muted font-monospace" style="font-size: 0.75rem;"><i
                                                class="bi bi-person-badge me-1"></i>{{ concentrado.numero_nomina }}</span>
                                    </td>
                                    <td style="min-width: 220px;">
                                        <span class="badge bg-dark mb-1">{{ concentrado.tipo_hallazgo }}</span>
                                        <div class="text-secondary"
                                            style="font-size: 0.85rem; word-break: break-word; white-space: normal;">
                                            {{ concentrado.descripcion_hallazgo }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column gap-1 py-1">
                                            <span class="fw-semibold text-dark" style="font-size: 0.9rem;">{{
                                                concentrado.planta
                                                }}</span>
                                            <span class="text-muted d-flex align-items-center" style="font-size: 0.8rem;">
                                                <i class="bi bi-geo-alt text-danger me-1 flex-shrink-0"></i>
                                                <span>{{ concentrado.nombreArea }}</span>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div v-if="concentrado.existe_foto == 1" class="d-flex justify-content-center align-items-center">
                                            <img :src="'fotografiaSeguridad/' + concentrado.numero_nomina + '/' + concentrado.id + '/fotografia.jpeg'"
                                                @click="ampliarImgHallazgo(index)"
                                                @error="concentrado.existe_foto = 0"
                                                class="img-thumbnail shadow-sm"
                                                style="width: 55px; height: 55px; object-fit: cover; cursor: pointer;"
                                                title="Clic para ampliar evidencia"
                                                alt="Evidencia del hallazgo">
                                        </div>

                                        <div v-else class="text-muted d-flex flex-column align-items-center justify-content-center" style="font-size: 0.78rem;">
                                            <i class="bi bi-image-alt fs-5 text-secondary opacity-75"></i>
                                            <span>Sin evidencia</span>
                                        </div>
                                    </td>

                                    <td style="min-width: 200px;">
                                        <div class="d-flex flex-column gap-1.5 py-2">

                                            <div class="d-flex flex-column gap-2 mb-2">
                                                <span class="badge w-100 py-1.5 fw-medium rounded-pill shadow-sm"
                                                    :class="obtenerEstado(concentrado.status).color"
                                                    :style="obtenerEstado(concentrado.status).style 
                                                                                ? { backgroundColor: obtenerEstado(concentrado.status).style, color: obtenerEstado(concentrado.status).textColor }
                                                                                : { color: obtenerEstado(concentrado.status).textColor }">
                                                    {{ obtenerEstado(concentrado.status).title }}
                                                </span>

                                                <div v-if="accionesHallazgos(concentrado).puedeVerSeguimiento"
                                                    class="text-muted small text-center px-1">
                                                    <div class="fw-semibold text-dark">
                                                        <span
                                                            v-if="(concentrado.comentario_syma !== '' && concentrado.comentario_syma !== null && esSyma == true) || hallazgosContinuando[String(concentrado.id)] === true && esSyma == true">
                                                            <span>Completa la información pendiente y agrega tu comentario
                                                                obligatorio. {{esSyma}} </span>
                                                        </span>
                                                        <span v-else>
                                                            <i class="bi bi-person-check me-1"></i>
                                                            <span>Tomado por: </span>
                                                            {{ validar_usuario(concentrado) ? 'SYMA' : concentrado.usuario
                                                            }}
                                                        </span>
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="d-flex flex-row flex-wrap gap-1 justify-content-center">
                                                <button v-if="accionesHallazgos(concentrado).puedeAtender"
                                                    class="btn btn-sm btn-success px-2 py-1 d-flex align-items-center gap-1 shadow-sm"
                                                    style="font-size: 11px;" @click="btnStatus('en_proceso', concentrado.id)">
                                                    <i class="bi bi-play-circle"></i> Atender
                                                </button>

                                                <?php if (($_SESSION["esResponsableHallazgo"] ?? true) !== true): ?>
                                                <button v-if="concentrado.status == 'sin_atender'"
                                                    class="btn btn-sm btn-warning text-dark px-2 py-1 d-flex align-items-center gap-1 shadow-sm"
                                                    style="font-size: 11px;" @click="btnStatus('atendido', concentrado.id)">
                                                    <i class="bi bi-check2-all"></i> Finalizar
                                                </button>
                                                <?php endif; ?>

                                                <button v-if="accionesHallazgos(concentrado).puedeAtendido"
                                                    class="btn btn-sm px-2 py-1 d-flex align-items-center gap-1 shadow-sm text-white"
                                                    style="font-size: 11px; background-color: #0ca678; border-color: #0ca678;"
                                                    @click="btnStatus('atendido', concentrado.id)">
                                                    <i class="bi bi-check-circle"></i> Atendido
                                                </button>

                                                <button v-if="accionesHallazgos(concentrado).puedeVerImagen" type="button"
                                                    class="btn btn-sm btn-light border text-dark px-2 py-1 d-flex align-items-center justify-content-center gap-1 shadow-sm flex-fill"
                                                    style="font-size: 11px; min-width: 90px;" title="Subir Imagen"
                                                    @click="modal_subir_ver_documentos('Subir', concentrado.nombreArea, concentrado.id, 'evidencia_hallazgo', concentrado.cant_img_evidencia)">
                                                    <i class="bi bi-images text-primary"></i> Fotos ({{
                                                    concentrado.cant_img_evidencia }})
                                                </button>

                                                <button v-if="accionesHallazgos(concentrado).puedeComentar"
                                                    class="btn btn-sm btn-light border text-dark px-2 py-1 d-flex align-items-center justify-content-center gap-1 shadow-sm flex-fill"
                                                    style="font-size: 11px; min-width: 90px;"
                                                    @click="modal_comentario(concentrado.id, concentrado.status, concentrado.comentario_syma, concentrado.comentario_responsable)">
                                                    <i class="bi bi-chat-left-text text-secondary"></i> Comentario
                                                </button>
                                                <button v-if="accionesHallazgos(concentrado).puedeContinuar"
                                                    class="btn btn-sm btn-light border text-dark px-2 py-1 d-flex align-items-center justify-content-center gap-1 shadow-sm flex-fill"
                                                    style="font-size: 11px; min-width: 90px;"
                                                    @click="continuarProcesoSyma(concentrado.id)">
                                                    <i class="bi bi-chat-left-text text-secondary"></i> Continuar
                                                </button>

                                                <button v-if="accionesHallazgos(concentrado).puedeEnviarSyma"
                                                    class="btn btn-sm btn-primary px-2 py-1 d-flex align-items-center gap-1 shadow-sm"
                                                    style="font-size: 11px;" @click="btnStatus('esperando_syma', concentrado.id)">
                                                    <i class="bi bi-send-check"></i> Enviar a syma
                                                </button>

                                                <button v-if="accionesHallazgos(concentrado).puedeFinalizar"
                                                    class="btn btn-sm btn-success px-2 py-1 d-flex align-items-center gap-1 shadow-sm"
                                                    style="font-size: 11px;" @click="btnStatus('finalizado', concentrado.id)">
                                                    <i class="bi bi-save"></i> Finalizar
                                                </button>

                                                <button v-if="accionesHallazgos(concentrado).puedeEditar"
                                                    class="btn btn-sm btn-success px-2 py-1 d-flex align-items-center gap-1 shadow-sm text-white"
                                                    style="font-size: 11px;" @click="btnStatus('atendido', concentrado.id)">
                                                    <i class="bi bi-pencil-square"></i> Editar
                                                </button>

                                                <button v-if="accionesHallazgos(concentrado).puedeVerComentarioSymaFinal"
                                                    class="btn btn-sm px-2 py-1 d-flex align-items-center justify-content-center gap-1 shadow-sm flex-fill text-white bg-secondary"
                                                    style="font-size: 11px;  min-width: 90px;"
                                                    @click="modal_comentario(concentrado.id, concentrado.status, concentrado.comentario_syma, concentrado.comentario_responsable, 'finSyma')">
                                                    <i class="bi bi-chat-square-text text-light"></i> Comentario SYMA
                                                </button>

                                                <button v-if="accionesHallazgos(concentrado).puedeVerComentarioResponsableFinal"
                                                    class="btn btn-sm px-2 py-1 d-flex align-items-center justify-content-center gap-1 shadow-sm flex-fill text-white"
                                                    style="font-size: 11px; background-color: #495057; border-color: #495057; min-width: 90px;"
                                                    @click="modal_comentario(concentrado.id, concentrado.status, concentrado.comentario_syma, concentrado.comentario_responsable, 'finResponsable')">
                                                    <i class="bi bi-chat-square-text text-light"></i> Comentario Responsable
                                                </button>
                                            </div>
                                        </div>
                                    </td>

                                    <?php if (($_SESSION["esResponsableHallazgo"] ?? true) !== true): ?>
                                    <td class="text-center pe-3 align-middle">
                                        <button type="button"
                                            class="btn btn-outline-danger btn-sm d-inline-flex justify-content-center align-items-center shadow-sm"
                                            style="width: 32px; height: 32px; border-radius: 6px !important;"
                                            title="Eliminar registro" @click="eliminarHallazgo(index)">
                                            <i class="bi bi-trash3" style="font-size: 0.9rem; pointer-events: none;"></i>
                                        </button>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Estado Vacío -->
                        <div v-else class="text-center py-5">
                            <div class="alert alert-warning d-inline-block mb-0 px-4 py-3 shadow-sm">
                                <i class="bi bi-exclamation-triangle me-2"></i> No existen hallazgos reportados por el
                                momento.
                            </div>
                        </div>
                    </div>

                    <div v-if="concentrado_hallazgos.length > 0"
                        class=" d-flex flex-wrap justify-content-between align-items-center py-3 gap-2">
                        <span class="text-muted" style="font-size: 0.8rem;">
                            Mostrando <strong>{{ rangoInicio }}</strong> - <strong> de </strong> {{ totalRegistros }} hallazgos
                        </span>

                        <nav aria-label="Paginación de hallazgos" v-if="totalPaginas > 1">
                            <ul class="pagination pagination-sm mb-0 shadow-sm">
                                <li class="page-item" :class="{ disabled: paginaActual === 1 }">
                                    <button class="page-link" :class="paginaActual === 1 ? 'text-secondary' : 'text-dark'"
                                        @click="cambiarPagina(paginaActual - 1)" :disabled="paginaActual === 1">
                                        Anterior
                                    </button>
                                </li>

                                <li v-for="(pag, idx) in paginasVisibles" :key="idx" class="page-item"
                                    :class="{ active: pag === paginaActual, disabled: pag === '...' }">
                                    <span v-if="pag === '...'" class="page-link text-secondary border-0 bg-transparent">...</span>
                                    <button v-else class="page-link"
                                        :class="pag === paginaActual ? 'text-white border-0 fw-bold' : 'text-dark'"
                                        :style="pag === paginaActual ? 'background-color: rgb(137, 0, 0);' : ''"
                                        @click="cambiarPagina(pag)">
                                        {{ pag }}
                                    </button>
                                </li>


                                <li class="page-item" :class="{ disabled: paginaActual === totalPaginas }">
                                    <button class="page-link" :class="paginaActual === totalPaginas ? 'text-secondary' : 'text-dark'"
                                        @click="cambiarPagina(paginaActual + 1)" :disabled="paginaActual === totalPaginas">
                                        Siguiente
                                    </button>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
            <!--FIN CUERPO-->

            <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content border-0 shadow-lg" style="border-top: 5px solid rgb(137, 0, 0) !important;">

                        <div class="modal-header bg-white border-bottom-0 pb-0 pt-3 px-3">
                            <div>
                                <h6 class="modal-title fw-bold text-dark mb-1 d-flex align-items-center"
                                    id="exampleModalLabel">
                                    <span class="d-inline-block rounded-circle me-2"
                                        style="width: 8px; height: 8px; background-color: rgb(137, 0, 0);"></span>
                                    {{ titulo_modal }}
                                </h6>
                                <div class="text-muted small ps-3" style="font-size: 0.8rem;">
                                    Folio de referencia: <span class="fw-semibold text-dark font-monospace">{{
                                        this.folio_carpeta_doc }}</span>
                                </div>
                            </div>
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body p-3 bg-light">
                            <div v-if="contenido_modal_agregar_eliminar == 'Subir'">
                                <form @submit.prevent="uploadFile('admin')">

                                    <div v-if="puedeEditarImagen" class="row justify-content-center mb-3">
                                        <div class="col-12 col-md-9">
                                            <div class="card border shadow-sm p-3 text-center bg-white rounded-3">
                                                <div class="mb-1">
                                                    <i class="bi bi-cloud-arrow-up fs-2" style="color: rgb(137, 0, 0);"></i>
                                                </div>
                                                <label for="input_file_subir"
                                                    class="form-label text-dark fw-bold mb-2 small">Subir imágenes</label>

                                                <input type="file" id="input_file_subir" ref="archivosydocumentos" multiple
                                                    required accept=".png,.jpeg,.jpg"
                                                    class="form-control form-control-sm mb-2 shadow-none">

                                                <div class="form-text text-muted small mb-3" style="font-size: 0.75rem;">
                                                    Formatos permitidos: <span class="fw-semibold text-dark">{{
                                                        extensiones_valida }}</span></div>

                                                <div class="d-flex justify-content-center">
                                                    <button type="submit" name="upload"
                                                        class="btn btn-sm text-white px-3 py-1.5 d-flex align-items-center gap-2 shadow-sm"
                                                        style="background-color: rgb(137, 0, 0); border-color: rgb(137, 0, 0);">
                                                        <i class="bi bi-upload"></i> Subir Archivos
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div v-show="filedoc.length > 0 && cual_documento == 'evidencia_hallazgo'">
                                        <hr class="my-3 text-muted opacity-25">

                                        <div class="d-flex justify-content-between align-items-center mb-2 px-2">
                                            <h6 class="text-uppercase text-secondary fw-bold tracking-wider mb-0"
                                                style="font-size: 0.75rem;">
                                                <i class="bi bi-file-earmark-image me-1" style="color: rgb(137, 0, 0);"></i>
                                                Imágenes cargadas
                                            </h6>
                                            <span class="badge bg-white text-dark border shadow-sm"
                                                style="font-size: 0.75rem;">{{ filedoc.length }} archivo(s)</span>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-12" v-for="(filedochallazgoc, index) in filedoc" :key="index">
                                                <div class="card border shadow-sm bg-white">
                                                    <div
                                                        class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-2 px-3">
                                                        <span class="badge text-white font-monospace px-2 py-1"
                                                            style="background-color: rgb(137, 0, 0); font-size: 0.75rem;">
                                                            Imagen {{ index + 1 }}
                                                        </span>
                                                        <div v-if="puedeEditarImagen">
                                                            <button type="button"
                                                                class="btn btn-outline-danger btn-sm py-0 px-2 d-flex align-items-center gap-1 shadow-sm"
                                                                style="font-size: 0.75rem;"
                                                                @click="eliminarDocumento(filedochallazgoc)">
                                                                <i class="bi bi-trash3"></i> Eliminar
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="card-body p-2 bg-light text-center">
                                                        <iframe :src="filedoc[index]"
                                                            class="rounded border bg-white shadow-sm w-100"
                                                            style="height: 360px;"></iframe>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-show="filedoc.length === 0 && cual_documento == 'evidencia_hallazgo'">
                                        <hr class="my-3 text-muted opacity-25">

                                        <div class="d-flex justify-content-between align-items-center mb-2 px-2">
                                            <h6 class="text-uppercase text-secondary fw-bold tracking-wider mb-0" style="font-size: 0.75rem;">
                                                <i class="bi bi-file-earmark-image me-1" style="color: rgb(137, 0, 0);"></i>
                                                Imágenes cargadas
                                            </h6>
                                            <span class="badge bg-white text-dark border shadow-sm" style="font-size: 0.75rem;">0 archivo(s)</span>
                                        </div>

                                        <div class="card border shadow-sm bg-white">
                                            <div class="card-body py-4 text-center text-muted bg-light">
                                                <i class="bi bi-folder2-open fs-3 d-block mb-1 text-secondary opacity-50"></i>
                                                <span style="font-size: 0.85rem;">No se encontraron imágenes cargadas.</span>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- APARTADO RESPONSABLES -->
            <div v-show="bandera_misHallazgosOconcentrado == 'Responsables'" class="row justify-content-center pt-2"
                style="min-height:75vh;">
                <div class="d-grid gap-2 col-2 mx-auto">
                    <button class="btn btn-success mb-2" type="button"
                        @click='reserVarGuardar(), modalNuevoResponsable()'><i class="bi bi-person-plus"></i> Nuevo
                        Responsable</button>
                </div>
                <div style="height: 70vh; overflow-x: scroll;">
                    <table class="table table-striped" style="font-size: 0.8em;">
                        <thead>
                            <tr style="background:rgb(137, 0, 0); height:5px; color:white; font-size: 1em;">
                                <th scope="col" class="text-center align-middle">#</th>
                                <th scope="col" class="text-center align-middle">Planta</th>
                                <th scope="col" class="text-center align-middle">Secciones</th>
                                <th scope="col" class="text-center align-middle">Areas</th>
                                <th scope="col" class="text-center align-middle">Nombres</th>
                                <th scope="col" class="text-center align-middle">Correos</th>
                                <th scope="col" class="text-center align-middle">Cambiar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(secciones, seccion, indexa) in responsables_secciones" class="align-middle"
                                :key="indexa">

                                <td class="text-center align-middle"><b>{{indexa+1}}</b></td>
                                <td class="text-center align-middle">{{secciones.planta}} </td>
                                <td class="text-center align-middle">{{secciones.seccion}}</td>
                                <td class="align-middle">
                                    <ul>
                                        <li v-for="area in secciones.areas">
                                            {{area}}
                                        </li>
                                    </ul>
                                </td>
                                <td class="align-middle">
                                    <ul>
                                        <li v-for="usuario in secciones.usuarios">
                                            {{usuario}}
                                        </li>
                                    </ul>
                                </td>
                                <td class="align-middle">
                                    <ul>
                                        <li v-for="email in secciones.emails">
                                            {{email}}
                                        </li>
                                    </ul>
                                </td>
                                <td class="text-center align-middle">

                                    <div class="d-grid gap-2 col-6 mx-auto">
                                        <button class="btn btn-warning btn-sm" style="border-radius: 10px;" type="button"
                                            @click="reseteaVar(), modalCambioSeccion(secciones)">Cambiar</button>
                                        <button class="btn btn-danger btn-sm" style="border-radius: 10px;" type="button"
                                            @click="reseteaResp(), modalEliminaResp(secciones)">Eliminar</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- APARTADO RESPONSABLES -->
            <div v-show="bandera_misHallazgosOconcentrado == 'AltaConsultaUsuarios'" class="row justify-content-center pt-2" style="min-height:75vh;">
                <div class="row  justify-content-center align-items-center">
                    <div class="text-center pt-3 ">
                        <span class="badge bg-light text-dark" style="font-size:0.7em;">Listado de Colaboradores Registrados: {{ concentrado_colaboradores.Registrados}}</span><br>
                        <span class="badge bg-light text-dark" style="font-size:0.7em;">No Registrados: {{ concentrado_colaboradores.NoRegistrados}}</span>
                        <div class="d-flex justify-content-around mt-2 mb-1">
                            <button class="btn btn-success btn-boton px-2 py-0 me-2" @click="modalAltaColaborador()"><i class="bi bi-person-plus-fill"></i> Dar de alta colaborador</button>
                        </div>
                    </div>
                    <div>
                        <!-- <div class="row">
                            <div class="col-12 col-md-12"> 
                                <div class="outer-container" style=" font-size:1em">
                                    <form @submit.prevent="subirExcelNuevosColaboradores" style="font-size:0.7em;">
                                        <div>
                                            
                                            <input type="file"  ref="documentoExcel" accept=".csv" required/></input>
                                            <button type="submit" class="btn btn-primary" style=" font-size: 0.8em" >Importar Registros</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div> -->
                    </div>

                    <!---->
                    <div class="" style="height:70vh; overflow-x: scroll;">
                        <table class="tablaMonitoreo-sugerencias table table-striped table-bordered ">
                        <thead class="encabezado-tabla text-center text-light ">
                            <tr>
                                <!--<th scope="col" class="sticky">Editar</th>-->
                                <th scope="col" >#</th>
                                <th scope="col">Nombre Colaborador</th>
                                <th scope="col">Número de Nómina</th>
                                <th scope="col">Password</th>
                                <th scope="col">Planta</th>
                                <th scope="col">Baja laboral</th>
                                <!-- <th scope="col">Actualizar</th> -->
                                <!--<th scope="col">Entregado</th>-->
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="text-center align-middle " v-for="(colaboradores, index) in concentrado_colaboradores">    
                                    <!--<td>
                                    <button v-if="id_updates==index+1" type="button" class="btn btn-danger me-2" title="Cancelar" @click="editarStutasPremioSolicitado(0,0)" ><i class="bi bi-x-circle" ></i></button>
                                    <button v-if="bandera_editar_solicitud == false" type="button" class="btn btn-warning me-2" title="Actualizar" @click="editarStutasPremioSolicitado(1,index+1)"><i class="bi bi-pen" ></i></button>
                                    <button v-if="id_updates==index+1" class="btn btn-primary me-2" title="Guardar" @click="guardarStutasPremioSolicitado(status_premios.id)"><i class="bi bi-check-circle"></i></button> 
                                    <button v-if="status_premios.status=='Entregado'" type="button" class="btn btn-success  ms-2" title="Subir Imagen" @click="modal_subir_ver_documentos('Subir',status_premios.id,status_premios.solped,'entregado',status_premios.cant_img_evidencia)"><i class="bi bi-paperclip"></i>{{status_premios.cant_img_evidencia}}</button>
                                    <button v-else-if="status_premios.solped!='' && status_premios.status=='Pte. Entrega'" type="button" class="btn btn-secondary" type="button" title="Subir evidencia de la entrega del premios." @click="modal_subir_ver_documentos('Subir',status_premios.id,status_premios.solped,'entregado',status_premios.cant_img_evidencia)"><i class="bi bi-paperclip"></i>{{concentrado_status_premios.cant_img_evidencia}}</button> 
                                    <button v-else-if="status_premios.solped==''" title="Coloque número de solped para que se active." class="btn btn-secondary" disabled><i class="bi bi-paperclip"></i></button> 
                                </td> -->
                                <td>
                                    <b>{{index}}</b>
                                </td> 
                                <td>
                                        {{colaboradores.colaborador}}
                                </td>  
                                <td>
                                        {{colaboradores.numero_nomina}}   
                                </td>   
                                <td v-if="colaboradores.password=='123456'">
                                        {{colaboradores.password}}
                                </td> 
                                <td v-else class="bg-success text-white">
                                    <b>{{colaboradores.password}}</b>
                                </td>
                                <td>
                                        {{colaboradores.planta}}
                                </td>
                                <td v-if="colaboradores.status=='Baja'" class="bg-danger text-white">
                                    {{colaboradores.status}}
                                </td>
                                <td v-else>
                                    
                                </td>   
                                <!-- <td>
                                        <button type="button" class="btn btn-warning me-2" title="Actualizar" @click="modalActualizarColaborador(colaboradores.colaborador,colaboradores.id,colaboradores.planta,colaboradores.status)" data-bs-toggle="modal" data-bs-target="#modalColaborador"><i class="bi bi-pen" ></i></button>
                                </td> -->
                            </tr>
                        </tbody>
                        </table>
                    </div>          
                </div>

                 <!--Modal Alta-->
                <div id="modal_alta_colaborador" class="modal" tabindex="-1" role="dialog">
                    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h6 class="mx-auto">Alta de Colaborador</h6>
                                <button type="button" class="badge rounded-pill bg-secondary border border-0" @click="cerrarModal()">X</button>
                            </div>
                            <div class="row modal-body  text-start text-sm-center d-flex justify-content-around">
                                <div class="input-group mb-3 w-75">
                                    <span class="input-group-text">Nombre</span>
                                    <input type="text" id="nombre_colaborador" autocomplete="off" v-model="nombre_colaborador" class="form-control" @keyup="todasMayusculas()" placeholder="Nombre Completo">
                                </div>
                                <div class="input-group mb-3 w-75">
                                    <span class="input-group-text">Número</span>
                                    <input type="text" v-model="nomina_colaborador" class="form-control" placeholder="Coloque nómina">
                                </div>
                                <div class="input-group mb-3 w-75">
                                    <span class="input-group-text">Planta</span>
                                    <select class="form-select" v-model="planta_colaborador">
                                        <option value="" disabled>Seleccione planta</option>
                                        <option value="ENERYA">Enerya</option>
                                        <option value="RIASA">Riasa</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary py-1" @click="cerrarModal()">Salir</button>
                                <button type="button" class="btn btn-primary py-1" @click="guardarNuevoColaborador()">Guardar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Fin Modal Alta-->

            </div>


            <!-- MODAL PARA DAR DE ALTA UN NUEVO RESPONSABLE -->
            <div class="modal fade" id="modalNuevoResponsable" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Agregar Nuevo Responsable</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="reserVarGuardar()"></button><!-- @click=" " AGREGA EN ESTE CLICK EL METODO PARA RESETEAR VARIABLES NUEVO RESPONSABLE-->
                        </div>
                        <form @submit.prevent="agregarNuevoResponsable()">
                            <div class="modal-body" style="display: flex; flex-wrap: wrap; gap: 10px;">
                                <!-- nombre -->
                                <div class="input-group input-group-sm flex-nowrap" style="flex: 1 1 100%;">
                                    <span class="input-group-text" id="addon-wrapping"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control fs-8" placeholder="Nombre" aria-label="Nombre" aria-describedby="addon-wrapping" v-model="nombre_newresp">
                                </div>
                                <!-- correo -->
                                <div class="input-group input-group-sm flex-nowrap" style="flex: 1 1 45%;">
                                    <span class="input-group-text" id="addon-wrapping">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope-at" viewBox="0 0 16 16">
                                            <path d="M2 2a2 2 0 0 0-2 2v8.01A2 2 0 0 0 2 14h5.5a.5.5 0 0 0 0-1H2a1 1 0 0 1-.966-.741l5.64-3.471L8 9.583l7-4.2V8.5a.5.5 0 0 0 1 0V4a2 2 0 0 0-2-2zm3.708 6.208L1 11.105V5.383zM1 4.217V4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v.217l-7 4.2z" />
                                            <path d="M14.247 14.269c1.01 0 1.587-.857 1.587-2.025v-.21C15.834 10.43 14.64 9 12.52 9h-.035C10.42 9 9 10.36 9 12.432v.214C9 14.82 10.438 16 12.358 16h.044c.594 0 1.018-.074 1.237-.175v-.73c-.245.11-.673.18-1.18.18h-.044c-1.334 0-2.571-.788-2.571-2.655v-.157c0-1.657 1.058-2.724 2.64-2.724h.04c1.535 0 2.484 1.05 2.484 2.326v.118c0 .975-.324 1.39-.639 1.39-.232 0-.41-.148-.41-.42v-2.19h-.906v.569h-.03c-.084-.298-.368-.63-.954-.63-.778 0-1.259.555-1.259 1.4v.528c0 .892.49 1.434 1.26 1.434.471 0 .896-.227 1.014-.643h.043c.118.42.617.648 1.12.648m-2.453-1.588v-.227c0-.546.227-.791.573-.791.297 0 .572.192.572.708v.367c0 .573-.253.744-.564.744-.354 0-.581-.215-.581-.8Z" />
                                        </svg>
                                    </span>
                                    <input type="text" class="form-control fs-8" placeholder="Correo" aria-label="Correo" aria-describedby="addon-wrapping" v-model="correo_newresp">
                                </div>
                                <!-- nomina -->
                                <div class="input-group input-group-sm flex-nowrap" style="flex: 1 1 45%;">
                                    <span class="input-group-text" id="addon-wrapping"><i class="bi bi-123"></i></span>
                                    <input type="text" class="form-control fs-8" placeholder="Nomina" aria-label="Nomina" aria-describedby="addon-wrapping" v-model="nomina_newresp">
                                </div>
                                <!-- seccion -->
                                <div style="width: 100%;">
                                    <select v-model="seccion_elegida" class="form-select form-select-sm p-10" aria-label=".form-select-sm example">
                                        <option value="" disabled selected>Elige una sección...</option>
                                        <option v-for="secc in secciones" :key="secc.id" :value="secc.id">
                                            {{secc.nombre}} ({{secc.planta}})
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal" style="border-radius: 18px;" @click="reserVarGuardar()">Cerrar</button><!-- @click=" " AGREGA EN ESTE CLICK EL METODO PARA RESETEAR VARIABLES NUEVO RESPONSABLE-->
                                <button type="submit" class="btn btn-sm btn-warning" style="border-radius: 18px;">Guardar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- MODAL PARA CAMBIAR DE SECCION AL RESPONSABLE -->
            <div class="modal fade" id="modalCambioSeccion" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Cambiar Sección</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="reseteaVar()"></button>
                        </div>
                        <div class="modal-body" style="display: flex; gap: 10px;">
                            <select v-model="responsable_seleccionado" class="form-select form-select-sm" style="border-radius: 12px;" aria-label=".form-select-sm example">
                                <option value="" disabled selected>Seleccione un responsable</option>
                                <option v-for="usuario in responsablesDeFila" :key="usuario.id" :value="usuario.id">
                                    {{usuario.usuario}}
                                </option>
                            </select>
                            <select v-model="seccion_seleccionada" class="form-select form-select-sm" style="border-radius: 12px;" aria-label=".form-select-sm example">
                                <option value="" disabled selected>Mover a...</option>
                                <option v-for="sec in secciones" :key="sec.id" :value="sec.id">
                                    {{sec.nombre}} ({{sec.planta}})
                                </option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal" style="border-radius: 18px;" @click="reseteaVar()">Cerrar</button>
                            <button type="button" class="btn btn-sm btn-warning" style="border-radius: 18px;" @click="guardarCambioSeccion()">Guardar Cambio</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- FIN MODAL CAMBIO SECCION -->

            <!-- MODAL PARA ELIMINAR RESPONSABLE -->
            <div class="modal fade" id="modalEliminaResp" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-SM modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Eliminar Responsable</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="reseteaResp()"></button>
                        </div>
                        <div class="modal-body" style="display: flex; gap: 10px;">
                            <select v-model="responsable_aeliminar" class="form-select form-select-sm" style="border-radius: 12px;" aria-label=".form-select-sm example">
                                <option value="" disabled selected>Seleccione un responsable</option>
                                <option v-for="user in responsablesDeFila" :key="user.id" :value="user.id">
                                    {{user.usuario}}
                                </option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal" style="border-radius: 18px;" @click="reseteaResp()">Cerrar</button>
                            <button type="button" class="btn btn-sm btn-warning" style="border-radius: 18px;" @click="eliminarResponsable()">Eliminar</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- FIN MODAL ELIMINAR RESPONSABLE -->

            <!-- BOTON ATRAS -->
            <div id="opciones" style="min-height:5vh; max-height:5vh;" class=" d-flex align-items-center justify-content-center ">
                <div class="row text-center mb-2 d-flex justify-content-center align-items-center">
                    <div v-if="seguimiento==false" @click="redireccionar('Atras')" class="btn_principal_coloborador text-center col-12 d-flex align-items-center justify-content-center" style="cursor: pointer">
                        <div> <img src="img/app_atras.png" class="img-fluid" alt="..." style=" width: 50px;"></div>
                    </div>
                    <div v-else @click="seguimiento=false" class="btn_principal_coloborador text-center col-12 d-flex align-items-center justify-content-center" style="cursor: pointer">
                        <div> <img src="img/app_atras.png" class="img-fluid" alt="..." style=" width: 50px;"></div>
                    </div>
                </div>
            </div>

            <!--FOOTER-->
            <div class="row" style="height:10vh; background-color: rgba(181,0,0,1); box-shadow: 0px 0px 12px -2px black;">
            </div><!--FIN FOOTER-->


            <!-- MODAL AMPLIAR IMAGEN DE HALLAZGO --------------------------------------------->

            <div class="modal fade" id="modal_hallazgo" tabindex="-1" aria-labelledby="modalHallazgoLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl">
                    <div class="modal-content shadow-lg border-0">

                        <div class="modal-header bg-light">
                            <div>
                                <h5 class="modal-title fw-bold text-dark" id="modalHallazgoLabel">
                                    <i class="bi bi-search me-2"></i>Hallazgo
                                </h5>
                                <div class="text-muted small mt-1">{{ hallazgo }}</div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body text-center p-4">

                            <div v-if="imagenCargando" class="py-5">
                                <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                                    <span class="visually-hidden">Cargando...</span>
                                </div>
                                <p class="text-muted mt-3 mb-0">Cargando imagen...</p>
                            </div>

                            <div v-if="imagenError" class="py-5 text-muted">
                                <i class="bi bi-image-fill display-4 d-block mb-2 text-secondary"></i>
                                <p class="mb-0">El hallazgo no contiene imagen.</p>
                            </div>

                            <div class="d-flex align-items-center justify-content-center" style="min-height: 300px;">
                                <img v-show="!imagenCargando && !imagenError" class="img-fluid rounded shadow-sm border"
                                    @load="imagenCargando = false" @error="imagenError = true; imagenCargando = false"
                                    alt="Imagen del hallazgo" style="max-height: 70vh; object-fit: contain;" :src="ruta">
                            </div>

                        </div>

                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cerrar</button>
                        </div>

                    </div>
                </div>
            </div>

            <!--MODAL COMENTARIO --->

            <div class="modal fade" id="mimodal_comentario" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">

                        <div class="modal-header text-white px-4 py-3" style="background-color: rgb(137, 0, 0);">
                            <h5 class="modal-title fs-6 fw-bold text-uppercase tracking-wider m-0" id="exampleModalLabel">
                                <i class="bi bi-chat-quote-fill me-2"></i> Comentario ID {{ id_comentario }}
                            </h5>
                            <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body p-4 bg-light">
                            <div class="mb-0">
                                <?php if (($_SESSION["esResponsableHallazgo"] ?? false) !== false) : ?>
                                <div v-if="tipoComentarioModal === 'finResponsable' && puedeLeerMensajeResponsable">
                                    <label for="textarea_comentario_responsable" class="form-label fw-semibold text-secondary mb-2">
                                        <i class="bi bi-lock-fill text-danger me-1"></i> Comentario Del Responsable <span
                                            class="badge bg-secondary font-monospace" style="font-size: 0.65rem;">Solo
                                            lectura</span>
                                    </label>
                                    <textarea class="form-control bg-secondary-subtle text-secondary border opacity-75 shadow-none"
                                        id="textarea_comentario_responsable" v-model="comentario_responsable" rows="4"
                                        style="resize:none;" disabled></textarea>
                                </div>
                                <div
                                    v-else-if="hallazgoComentario.comentario_syma !== '' && hallazgoComentario.comentario_syma !== null && tipoComentarioModal !== false">
                                    <label for="textarea_comentario_syma_r" class="form-label fw-semibold text-secondary mb-2">
                                        <i class="bi bi-shield-lock-fill text-danger me-1"></i> Comentario de Syma <span
                                            class="badge bg-secondary font-monospace" style="font-size: 0.65rem;">Solo
                                            lectura</span>
                                    </label>
                                    <textarea class="form-control bg-secondary-subtle text-secondary border opacity-75 shadow-none"
                                        id="textarea_comentario_syma_r" v-model="comentario" rows="4" style="resize:none;"
                                        disabled></textarea>
                                </div>
                                <div v-else>
                                    <label for="textarea_comentarioResponsable" class="form-label fw-semibold text-dark mb-2">
                                        <i class="bi bi-pencil-square text-primary me-1"></i> Escriba su comentario
                                        Responsable <span
                                            class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace"
                                            style="font-size: 0.65rem;">Editable</span>
                                    </label>
                                    <textarea class="form-control shadow-sm bg-white border border-primary-subtle"
                                        id="textarea_comentarioResponsable" v-model="comentario_responsable" rows="4"
                                        style="resize:none;" placeholder="Escriba sus observaciones aquí..."></textarea>
                                </div>
                                <?php else: ?>
                                <div v-if="puedeLeerMensajeSyma && tipoComentarioModal !== 'finSyma'">
                                    <label for="textarea_comentario_res" class="form-label fw-semibold text-secondary mb-2">
                                        <i class="bi bi-lock-fill text-danger me-1"></i> Comentario Del Responsable
                                        {{tipoComentarioModal}} <span class="badge bg-secondary font-monospace"
                                            style="font-size: 0.65rem;">Solo lectura</span>
                                    </label>
                                    <textarea class="form-control bg-secondary-subtle text-secondary border opacity-75 shadow-none"
                                        id="textarea_comentario_res" v-model="comentario_responsable" rows="4" style="resize:none;"
                                        disabled></textarea>
                                </div>
                                <div v-else>
                                    <label for="textarea_comentario_ssyma" class="form-label fw-semibold text-dark mb-2">
                                        <i class="bi bi-pencil-square text-primary me-1"></i> Escriba su comentario Syma
                                        {{tipoComentarioModal}} <span
                                            class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace"
                                            style="font-size: 0.65rem;">Editable</span>
                                    </label>
                                    <textarea class="form-control shadow-sm bg-white border border-primary-subtle"
                                        id="textarea_comentario_ssyma" v-model="comentario" rows="4" style="resize:none;"
                                        placeholder="Escriba sus observaciones SYMA aquí..."></textarea>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <!-- Modal Footer -->
                        <div class="modal-footer bg-white px-4 py-3 border-top">
                            <button type="button" class="btn btn-outline-secondary px-3 py-1.5 btn-sm fw-medium"
                                data-bs-dismiss="modal">Cerrar</button>
                            <?php if (($_SESSION["esResponsableHallazgo"] ?? false) !== false): ?>
                            <button v-if="puedeGuardarComentario" type="button"
                                class="btn btn-primary px-3 py-1.5 btn-sm fw-medium shadow-sm"
                                @click="guardar_comentario(comentario_responsable, id_comentario)">Guardar
                                responsable</button>
                            <?php else: ?>
                            <button v-if="puedeGuardarComentario" type="button"
                                class="btn btn-primary px-3 py-1.5 btn-sm fw-medium shadow-sm"
                                @click="guardar_comentario(comentario, id_comentario)">Guardar</button>
                            <?php endif ?>
                        </div>

                    </div>
                </div>
            </div>
        </div> <!--FIN DIV CONTENEDOR-->
    </body>

    <script>
        const vue3 = {
            data() {
                return {
                    busquedaGlobal: '',
                    timerBusqueda: null,
                    paginaActual: 1,
                    registrosPorPagina: 50,
                    totalRegistros: 0,
                    totalPaginas: 1,
                    seguimiento: false,
                    select_planta: '',
                    concentrado_colaboradores:[],
                    select_area: '',
                    select_tipo: '',
                    descripcion: false,
                    bandera_msj_hallazgo: false,
                    concentrado_hallazgos: [],
                    bandera_misHallazgosOconcentrado: 'MisHallazgos',
                    id_: '',
                    idHallazgo_: '',
                    nomina: '',
                    ruta: '',
                    hallazgo: '',
                    hay_imagen: [],
                    texto: <?php echo isset($_GET['app']) && isset($_GET['dictado']) ? json_encode(urldecode($_GET['dictado'])) : "''"; ?>,
                    escuchando: false,
                    reconocer_voz: null,
                    status_hallazgos: [],
                    //status de cada hallazgo
                    status: '',
                    comentario: '',
                    posicion: '',

                    /*areas_enerya: [
                        'Placas',
                        'Ensamble',
                        'Formación',
                        'Etiquetado',
                        'Sala de Ácidos',
                        'Cuarto de Rectificadores',
                        'Almacén Embarques',
                        'Laboratorio Eléctrico',
                        'Seguridad y Medio Ambiente',
                        'Recursos Humanos',
                        'Oficinas Generales',
                        'Almacén Refacciones',
                        'Almacén Materia Prima',
                        'Almacén Seco',
                        'Almacén Reposo',
                        'Almacén Gases',
                        'Servicios Generales',
                        'Calidad',
                        'Mantenimiento',
                        'Contratistas',
                        'Periféricos',
                        'Baterías Industriales',
                        'Subestación de Oxigeno',
                        'Cuarto de Compresores',
                        'Osmosis'
                    ],*/

                    /*areas_riasa: [
                        'Triturador #1',
                        'Triturador #2',
                        'Grupo Industrial',
                        'Lingotera',
                        'Pailas',
                        'Hornos',
                        'Die Cast',
                        'Coating',
                        'Plata Tratadora de Agua',
                        'Inyectora',
                        'Lavandería',
                        'Almacén Refacciones',
                        'Almacén Materia Prima',
                        'Almacén de Plomos',
                        'Almacén Aliantes',
                        'Almacén de Químicos y Gases',
                        'Laboratorio F y Q',
                        'Calidad',
                        'Mantenimiento',
                        'Contratistas',
                        'Periféricos',
                        'Filtro Prensa',
                        'Área de Cargas',
                        'Subestación de Oxigeno',
                        'Área de Diesel',
                        'Cuarto de Compresores',
                        'Osmosis'
                    ],*/
                    movil: <?php echo isset($_GET['app']) ? 'true' : 'false'; ?>,
                    ultimo_id: '',
                    numero_nomina: <?php echo $_SESSION["usuario"]; ?>,
                    foto_tomada: <?php echo $fotoTomada; ?>,
                    capturando_voz: false,
                    listo_micro: false,
                    ///Cambiar seccion responsable (Actualiza)
                    responsables_secciones: [],
                    responsablesDeFila: [], ///traerá unicamente los responsables de la fila/seccion seleccionada
                    secciones: [], ///aqui traeré todas las secciones existentes
                    seccion_seleccionada: '',
                    responsable_seleccionado: '',
                    ///Agregar seccion nuevo responsable (Crea)
                    seccion_elegida: '',
                    correo_newresp: '',
                    nombre_newresp: '',
                    nomina_newresp: '',
                    ///Elimina responsable
                    responsable_aeliminar: '',
                    id_concentrado: '',
                    cual_documento: '',
                    cantidadDOCFILE: '',
                    myModal: '',
                    extensiones_valida: '',
                    folio_carpeta_doc: '',
                    titulo_modal: '',
                    contenido_modal_agregar_eliminar: '',
                    filedoc: '',
                    objetoCantImgBD: '',
                    filedocUpdate: '',
                    comentario_responsable: '',
                    id_hallazgo: '',
                    hallazgoImagen: [],
                    hallazgoComentario: [],
                    editarHallazgoResponsableEvi: false,
                    esResponsableHallazgo: <?= !empty($_SESSION['esResponsableHallazgo']) ? 'true' : 'false' ?>,
                    idUsuarioActual: <?= json_encode($_SESSION['usuario'] ?? null) ?>,
                    esSyma: <?= !empty($_SESSION['esSyma']) ? 'true' : 'false' ?>,
                    verComentarioSyma: {},
                    tipoComentarioModal: null,
                    hallazgosContinuando: {},
                    id_comentario: null,
                    imagenCargando: true,
                    imagenError: false,
                    concentradoHallazgoCargando: true,
                    estados: [{
                            id: 'sin_atender',
                            title: 'Sin Atender',
                            color: 'bg-secondary',
                            textColor: '#fff'
                        },
                        {
                            id: 'en_proceso',
                            title: 'En Proceso',
                            color: 'bg-primary',
                            textColor: '#fff'
                        },
                        {
                            id: 'atendido',
                            title: 'Atendido',
                            style: '#AF38D4',
                            textColor: '#fff'
                        },
                        {
                            id: 'esperando_syma',
                            title: 'En espera de validación SYMA',
                            style: '#ffda0aef',
                            textColor: '#212529'
                        },
                        {
                            id: 'finalizado',
                            title: 'Finalizado',
                            color: 'bg-success',
                            textColor: '#fff'
                        }
                    ],
                    nombre_colaborador: '',
                    nomina_colaborador: '',
                    planta_colaborador: '',
                }
            },
            mounted() {
                //this.consultar_plantas()
                this.consultar_hallazgos()
                this.consultar_areas_enerya_y_riasa()
            },

            computed: {
                rangoInicio(){
                    if (this.totalRegistros === 0) return 0;

                    return ((this.paginaActual - 1) * this.registrosPorPagina) + 1;
                },
                rangoFin(){
                    return Math.min(this.paginaActual * this.registrosPorPagina, this.totalRegistros);
                },
                paginasVisibles(){
                    const total = this.totalPaginas;
                    const actual = this.paginaActual;
                    const paginas = [];

                    if (total <= 7) {
                        for (let i = 1; i <= total; i++) paginas.push(i);
                    } else {
                        paginas.push(1);
                        if (actual > 3) paginas.push('...');
                        const inicio = Math.max(2, actual - 1);
                        const fin = Math.min(total - 1, actual + 1);

                        for (let i = inicio; i <= fin; i++) paginas.push(i);

                        if (actual < total - 2) paginas.push('...');

                        paginas.push(total);
                    }

                    return paginas;
                },
                accionesHallazgos() {
                    return (hallazgo) => {
                        const usuario = Number(hallazgo.iniciado_por) === Number(this.idUsuarioActual)
                        const responsable = this.esResponsableHallazgo === true
                        const usuarioSyma = hallazgo.iniciado_por === 60083 || hallazgo.iniciado_por === 16299
                        const syma = this.esSyma === true
                        const key = String(hallazgo.id)
                        const continuar = this.hallazgosContinuando[key] === true
                        const tipoModalSyma = this.tipoComentarioModal === 'finSyma'

                        return {
                            puedeAtender: hallazgo.status === 'sin_atender',
                            puedeAtendido: hallazgo.status === 'en_proceso' && ((usuario && !usuarioSyma) || (usuarioSyma && syma)),
                            puedeEnviarSyma: hallazgo.status === 'atendido' && responsable && usuario &&
                                hallazgo.comentario_responsable !== null && hallazgo.comentario_responsable !== '' &&
                                hallazgo.cant_img_evidencia > 0,
                            puedeContinuar: (hallazgo.status === 'esperando_syma' && !usuarioSyma && syma && !continuar && (hallazgo.comentario_syma === null || hallazgo.comentario_syma === '') && !!hallazgo.comentario_responsable),
                            puedeEditar: hallazgo.status === 'esperando_syma' && responsable && usuario,
                            puedeFinalizar: (hallazgo.status === 'esperando_syma' && !responsable && hallazgo.comentario_syma !== '' && hallazgo.comentario_syma !== null) ||
                                (hallazgo.status === 'atendido' && !responsable && hallazgo.comentario_syma !== '' && hallazgo.comentario_syma !== null && ((usuario && !usuarioSyma) || (usuarioSyma && syma))),

                            puedeVerImagen: (hallazgo.status === 'atendido' && ((usuario && !usuarioSyma) || (usuarioSyma && syma))) ||
                                (hallazgo.status === 'esperando_syma' && syma) ||
                                (hallazgo.status === 'finalizado'),
                            puedeEditarImagen: (hallazgo.status === 'finalizado' && ((usuario && !usuarioSyma) || syma)) ||
                                (hallazgo.status === 'atendido' && ((usuario && !usuarioSyma) || (usuarioSyma && syma))) ||
                                (hallazgo.status === 'esperando_syma' && syma && (continuar || (!!hallazgo.comentario_syma && !continuar))),
                            puedeComentar: (hallazgo.status === 'atendido' && ((usuario && !usuarioSyma) || (usuarioSyma && syma))) ||
                                (hallazgo.status === 'esperando_syma' && syma),
                            puedeVerComentarioSymaFinal: 
                                hallazgo.status === 'finalizado',
                            puedeVerComentarioResponsableFinal: 
                                hallazgo.status === 'finalizado' && (!usuarioSyma || syma) && hallazgo.comentario_responsable !== '' && hallazgo.comentario_responsable !== null,
                            puedeGuardarComentario: 
                                (hallazgo.status === 'finalizado' && syma && tipoModalSyma) ||
                                (hallazgo.status === 'atendido' && ((usuario && !usuarioSyma) || (usuarioSyma && syma))) ||
                                (hallazgo.status === 'esperando_syma' && syma && ((!hallazgo.comentario_syma && continuar) || (hallazgo.comentario_syma && !continuar))),
                            puedeLeerMensajeResponsable: (hallazgo.status === 'finalizado' && !continuar && (hallazgo.comentario_syma !== '' && hallazgo.comentario_syma !== null) && (hallazgo.comentario_responsable !== '' && hallazgo.comentario_responsable !== null)),
                            puedeLeerMensajeSyma: ((!continuar && hallazgo.comentario_responsable !== '' && hallazgo.comentario_responsable !== null) && (hallazgo.comentario_syma === '' || hallazgo.comentario_syma === null)) ||
                                hallazgo.status === 'finalizado',
                            puedeVerSeguimiento: hallazgo.status !== "sin_atender" && hallazgo.status !== "finalizado" && ((usuarioSyma && !syma) || (!usuario && !usuarioSyma)),
                        }
                    }
                },
                puedeEditarImagen() {
                    if (!this.hallazgoImagen) {
                        return false
                    }
                    return this.accionesHallazgos(this.hallazgoImagen).puedeEditarImagen
                },
                puedeGuardarComentario() {
                    if (!this.hallazgoComentario) {
                        return false
                    }
                    return this.accionesHallazgos(this.hallazgoComentario).puedeGuardarComentario
                },
                puedeLeerMensajeResponsable() {
                    if (!this.hallazgoComentario) {
                        return false
                    }
                    return this.accionesHallazgos(this.hallazgoComentario).puedeLeerMensajeResponsable
                },
                puedeLeerMensajeSyma() {
                    if (!this.hallazgoComentario) {
                        return false
                    }
                    return this.accionesHallazgos(this.hallazgoComentario).puedeLeerMensajeSyma
                },
            },
            methods: {
                obtenerEstado(status) {
                    const syma = this.esSyma === true
                    const estado = this.estados.find(
                        estado => estado.id === status
                    )

                    if (status === 'esperando_syma' && syma) {
                        return {
                            ...estado,
                            title: 'Reporte de responsable',
                            color: 'bg-danger bg-opacity-25',
                            textColor: '#fff'
                        }
                    }
                    return estado
                },
                /*consultar_plantas(){
                                axios.post('lista_planta.php',{
                                    }).then(response =>{
                                        console.log("Respuesta de consultar plantas",response.data.map(items=> items.planta));
                                        console.log
                                        //console.log(this.lista_planta);
                                    })         
                },*/
                consultar_areas_enerya_y_riasa() {
                    axios.get('consultar_areas_enerya_riasa.php', {}).then(response => {
                        this.areas_enerya = response.data.Enerya;
                        this.areas_riasa = response.data.Riasa;
                        console.log("Repuesta de consultar las areas ", response.data)
                    }).catch(error => {
                        console.log("Algo salio mal en axios :-(")
                    });
                },
                hola(event, numero, idHallazgo) {
                    event.target.src = 'fotografiaSeguridad/sinFoto.png';
                    let deshabilitarBoton = document.getElementById('boton' + idHallazgo + numero);
                    if (deshabilitarBoton !== null) {
                        //deshabilitarBoton.addAtribute(disabled);
                        deshabilitarBoton.disabled = true;
                    }
                    //cosole.log("No hay Imagen",'boton' + idHallazgo + numero)
                },

                ampliarImgHallazgo(index) {
                    this.id_ = this.concentrado_hallazgos[index].id;
                    this.nomina = this.concentrado_hallazgos[index].numero_nomina;

                    this.ruta = 'fotografiaSeguridad/' + this.nomina + '/' + this.id_ + '/' + 'fotografia.jpeg?' + Math.random();

                    this.hallazgo = this.concentrado_hallazgos[index].descripcion_hallazgo;

                    this.imagenCargando = true;
                    this.imagenError = false;                    

                    //console.log(this.id_, this.idHallazgo_, this.nomina)
                    console.log('la ruta es:', this.ruta)

                    this.myModal = new bootstrap.Modal(document.getElementById('modal_hallazgo'))
                    this.myModal.show();
                },

                hayTextoHallazgo() {
                    let hallazgo = document.getElementById("descripcionHallazgo").value
                    hallazgo = hallazgo.trim();
                    if (hallazgo !== '') {
                        this.descripcion = true;
                    } else {
                        this.descripcion = false;
                    }
                },

                enviarHallazgo() {

                    let descripcion = document.getElementById("descripcionHallazgo").value
                    //console.log('enviamos:)',descripcion,this.select_planta,this.select_area);

                    axios.post('guardar_hallazgo_syma.php', {
                        descripcion: descripcion,
                        tipo: this.select_tipo,
                        planta: this.select_planta,
                        area: this.select_area,
                        //guardarDesdeElCelular: <?php //echo  isset($_GET['app']) ? true : '"No celular"'; 
                                                    // 
                                                    ?>

                    }).then(response => {
                        console.log('respuesta:', response.data);
                        document.getElementById("descripcionHallazgo").value = '';
                        this.select_tipo = '';
                        this.select_planta = '';
                        this.select_area = '';
                        this.bandera_msj_hallazgo = true;

                        //alert(this.movil);
                        if (this.movil === true) { //Saber si se guardo desde APP
                            this.ultimo_id = response.data.ultimo_id;
                            window.location.href = "ejecutarCamaraMovilSeguridad.php?UltimoID=" + this.ultimo_id + "&&NumeroNomina=" + this.numero_nomina;
                        } else { //Saber si se guardo desde Movil
                            setTimeout(() => {
                                this.bandera_msj_hallazgo = false
                            }, 7000)
                        }
                        this.consultar_hallazgos()
                    })
                },

                consultar_hallazgos() {
                    this.concentrado_hallazgos = []
                    setTimeout(() => {
                        this.foto_tomada = 'false';
                    }, 7000)

                    axios.post('consultar_hallazgos_syma.php', {
                        tipo: 'usuarios'
                    }).then(response => {
                        this.concentrado_hallazgos = response.data
                        //console.log(response.data);
                    })
                },

                consultarResponables() {
                    this.responsables_secciones = []
                    axios.post('consultar_responsables_syma.php', {
                        tipo: 'admin'
                    }).then(response => {
                        this.responsables_secciones = response.data
                        console.log('llega:', this.responsables_secciones);
                    })
                },

                redireccionar(opciones) { //btn para ir al menu principal
                    if (opciones == 'Sugerencias') {
                        window.location.href = ""
                    }
                    if (opciones == 'Atras') {
                        window.location.href = "principalColaborador.php"
                    }
                },

                misHallazgos() {
                    this.concentrado_hallazgos = [];
                    this.bandera_misHallazgosOconcentrado = 'MisHallazgos';
                    this.consultar_hallazgos();
                },

                concentradoHallazgos() {
                    this.concentrado_hallazgos = [];
                    this.bandera_misHallazgosOconcentrado = 'Concentrado';
                    this.paginaActual = 1;
                    this.busquedaGlobal = '';
                    this.consultar_hallazgos_concentrado();
                },
                filtrarHallazgosGlobal(){
                    clearTimeout(this.timerBusqueda);

                    this.timerBusqueda = setTimeout(() => {
                        this.paginaActual = 1;
                        this.consultar_hallazgos_concentrado();
                    });
                },
                limpiarBusquedaGlobal(){
                    clearTimeout(this.timerBusqueda);
                    this.busquedaGlobal = '';
                    this.paginaActual = 1;
                    this.consultar_hallazgos_concentrado();
                },
                cambiarPagina(nuevaPagina) {
                    if (nuevaPagina < 1 || nuevaPagina > this.totalPaginas || nuevaPagina === this.paginaActual) {
                        return;
                    }

                    this.paginaActual = nuevaPagina;
                    this.consultar_hallazgos_concentrado();
                },

                responsables() {
                    this.bandera_misHallazgosOconcentrado = 'Responsables';
                    console.log("Entraste al apartado de Responsables")
                    this.consultarResponables();
                },

                altaConsultaUsuarios() {
                    this.bandera_misHallazgosOconcentrado = 'AltaConsultaUsuarios';
                    this.consultar_colaboradores();
                    console.log("Entraste al apartado de Alta y Consulta de Usuarios")
                },

                ///AGREGA NUEVO RESP
                modalNuevoResponsable() {
                    this.myModal = new bootstrap.Modal(document.getElementById('modalNuevoResponsable'));
                    this.myModal.show();

                    this.secciones = Object.values(this.responsables_secciones).map(seccion => {
                        return {
                            id: seccion.id_seccion,
                            nombre: seccion.seccion,
                            planta: seccion.planta
                        };
                    });
                },

                reserVarGuardar() {
                    this.correo_newresp = '';
                    this.nombre_newresp = '';
                    this.nomina_newresp = '';
                    this.seccion_elegida = '';
                },
                agregarNuevoResponsable() {

                    console.log("Nombre: ", this.nombre_newresp);
                    console.log("Correo: ", this.correo_newresp);
                    console.log("nomina: ", this.nomina_newresp);
                    console.log("Seccion: ", this.seccion_elegida);
                    if (this.nombre_newresp == '' || this.correo_newresp == '' || this.seccion_elegida == '' || this.nomina_newresp == '') {
                        return alert("Todos los campos son requeridos.")
                    }

                    axios.post('guardar_nuevoResponsable_syma.php', {
                        nombre_newresp: this.nombre_newresp,
                        correo_newresp: this.correo_newresp,
                        nomina_newresp: this.nomina_newresp,
                        seccion_elegida: this.seccion_elegida,
                    }).then(response => {
                        console.log("hola guardar nuevo THEN", response.data);
                        if (response.data == true) {

                            this.consultarResponables();
                            Swal.fire({
                                position: "center",
                                icon: "success",
                                title: "¡Se agregó nuevo Responsable!",
                                showConfirmButton: false,
                                timer: 1500
                            });
                        } else {
                            alert("Algo salió mal al agregar:( ")
                        }
                    })

                    this.myModal.hide();
                },
                ///FIN AGREGA NUEVO RESP

                ///ACTUALIZA RESP
                modalCambioSeccion(fila) {
                    //fila trae secciones, que muestra el contenido de la fila en la que se presionó btn cambiar

                    // Abrir modal
                    this.myModal = new bootstrap.Modal(document.getElementById('modalCambioSeccion'));
                    this.myModal.show();

                    //Asignar
                    this.responsablesDeFila = fila.usuarios.map((usuario, index) => {
                        return {
                            usuario: usuario,
                            id: fila.ids_usuarios[index]
                        };
                    });
                    this.secciones = Object.values(this.responsables_secciones).map(seccion => {
                        return {
                            id: seccion.id_seccion,
                            nombre: seccion.seccion,
                            planta: seccion.planta
                        };
                    });
                    //imprimiendo p/verificar
                    console.log("fila", fila)
                    console.log("responsables_secciones", this.responsables_secciones)

                    console.log("secciones", this.secciones)
                    console.log("responsablesDeFila", this.responsablesDeFila)
                },

                reseteaVar() {
                    this.responsablesDeFila = [];
                    this.secciones = [];
                    this.responsable_seleccionado = '';
                    this.seccion_seleccionada = '';
                },
                guardarCambioSeccion() {
                    console.log("responsable_seleccionado", this.responsable_seleccionado)
                    console.log("seccion_seleccionada", this.seccion_seleccionada)

                    if (this.responsable_seleccionado == '' || this.seccion_seleccionada == '') {
                        return
                    }

                    let idresponsable_seleccionado = parseInt(this.responsable_seleccionado);
                    let idseccion_seleccionada = parseInt(this.seccion_seleccionada);

                    console.log("responsable_seleccionado ID", idresponsable_seleccionado)
                    console.log("seccion_seleccionada ID", idseccion_seleccionada)


                    axios.post('actualizar_seccion_syma.php', {
                        seccion_id: idseccion_seleccionada,
                        id_resp: idresponsable_seleccionado,
                    }).then(response => {
                        console.log("hola THEN", response.data);
                        if (response.data == true) {

                            this.consultarResponables();
                            Swal.fire({
                                position: "center",
                                icon: "success",
                                title: "¡Se guardó el cambio!",
                                showConfirmButton: false,
                                timer: 1500
                            });
                        } else {
                            alert("Algo salió mal al cambiar :(");
                        }
                    })

                    this.myModal.hide();
                    //manda  a llamar el qu ete trae todo lo responsables pa que se actualice

                },
                ///FIN ACTUALIZA RESP

                ///ELIMINA RESP

                modalEliminaResp(fila) {
                    this.myModal = new bootstrap.Modal(document.getElementById('modalEliminaResp'));
                    this.myModal.show();

                    this.responsablesDeFila = fila.usuarios.map((usuario, index) => {
                        return {
                            usuario: usuario,
                            id: fila.ids_usuarios[index]
                        };
                    });
                },
                reseteaResp() {
                    console.log("resetearesp")
                    this.responsable_aeliminar = '';
                },
                eliminarResponsable() {
                    console.log("usuario: ", this.responsable_aeliminar)
                    if (this.responsable_aeliminar == '') {
                        return
                    }

                    axios.post('eliminar_responsable_syma.php', {
                        usuario_id: this.responsable_aeliminar,
                    }).then(response => {
                        console.log("hola eliminar resp THEN", response.data);
                        if (response.data == true) {

                            this.consultarResponables();
                            Swal.fire({
                                position: "center",
                                icon: "success",
                                title: "Se eliminó el Responsable",
                                showConfirmButton: false,
                                timer: 1500
                            });
                        } else {
                            alert("Algo salió mal al eliminar :( ")
                        }
                    })

                    this.myModal.hide();

                },
                ///FIN ELIMINA RESP
                btnVoz() {
                    <?php if (isset($_GET['app'])) { ?>
                        window.location.href = "ejecutarDictadoVozSeguridad.php";
                    <?php
                    } else { ?>
                        const recognition = new(window.SpeechRecognition || window.webkitSpeechRecognition)();
                        recognition.lang = 'es-ES';
                        recognition.interimResults = true;
                        recognition.start()
                        this.listo_micro = true; // Micrófono listo para escuchar


                        recognition.onresult = (event) => {
                            this.capturando_voz = true;
                            let result = event.results[event.resultIndex];
                            if (result.isFinal) {
                                //alert("insertando");
                                this.texto += result[0].transcript;
                                this.capturando_voz = false;
                                this.listo_micro = false;
                            }
                        };

                        recognition.onerror = (event) => {
                            console.error("Error en el reconocimiento de voz: ", event.error);
                            alert("Acepte los permisos en el navegador " + event.error)
                            this.capturando_voz = false;
                            this.listo_micro = false;
                        };

                    <?php
                    } ?>

                },

                /*########################################
                                CONCENTRADO 
                ########################################*/

                validar_usuario(concentrado) {
                    const usuarioSyma = concentrado.iniciado_por === 60083 || concentrado.iniciado_por === 16299
                    return usuarioSyma
                },
                continuarProcesoSyma(id) {
                    const key = String(id);

                    this.hallazgosContinuando[key] = true;
                },

                /*----- Consultar hallazgos para la tabla -----*/
                consultar_hallazgos_concentrado() {
                    this.concentradoHallazgoCargando = true;
                    this.concentrado_hallazgos = [];

                    const data = {
                        pagina: this.paginaActual,
                        limite: this.registrosPorPagina,
                        busqueda: this.busquedaGlobal.trim()
                    };

                    if (this.esResponsableHallazgo === true) {
                        data.tipo = 'responsableHallazgo';
                    } else {
                        data.tipo = 'admin';
                    }

                    axios.post('consultar_hallazgos_syma.php', data)
                        .then(response => {
                            const registros = response.data.datos || [];
                            this.totalRegistros = response.data.total || 0;
                            this.totalPaginas = response.data.totalPaginas || 1;
                            this.paginaActual = response.data.pagina || 1;

                            this.listaFiltrada = registros.filter((item, index, self) =>
                                index === self.findIndex((t) => t.id === item.id)
                            );
                            this.concentrado_hallazgos = this.listaFiltrada;

                            this.objetoCantImgBD = this.concentrado_hallazgos.map(item => ({
                                id: item.id,
                                cant_img_evidencia: item.cant_img_evidencia
                            }));
                        }).catch(error => {
                            console.log("Error en axios", error);
                        }).finally(() => {
                            this.concentradoHallazgoCargando = false;
                        })
                },

                btnStatus(accion, id_hallazgo) {
                    this.id_hallazgo = id_hallazgo

                    console.log("this.id_hallazgo: " + this.id_hallazgo)

                    axios.post('actualizar_status_hallazgo_syma.php', {
                        accion: accion,
                        id: id_hallazgo,
                        tipo: accion
                    }).then(response => {

                        if (response.data.status === false) {
                            alert(response.data.mensaje)
                            this.consultar_hallazgos_concentrado();
                        } else if (response.data.status === true) {
                            if (response.data.mensaje == 'editado') {
                                this.consultar_hallazgos_concentrado();
                            } else {
                                alert(response.data.mensaje)
                                this.consultar_hallazgos_concentrado();
                            }

                        } else {
                            alert("Ocurrió un error inesperado.");
                        }
                    }).catch(error => {
                        console.log("Error en estatus" + error)
                    })
                },

                eliminarHallazgo(posicion) {
                    console.log("HOLA ELIMINAR")
                    let id = this.concentrado_hallazgos[posicion].id;
                    console.log(id)

                    Swal.fire({
                        title: "¿Seguro que desea eliminar?",
                        text: "Este hallazgo se eliminará de forma definitiva",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#d33",
                        cancelButtonColor: "rgba(162, 162, 162, 1)",
                        cancelButtonText: "Cancelar",
                        confirmButtonText: "Sí, eliminar!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete('eliminar_hallazgo_syma.php', {
                                params: {
                                    id: id,
                                }
                            }).then(response => {
                                if (response.data === true) {
                                    Swal.fire({
                                        title: "Eliminado!",
                                        text: "Se eliminó el hallazgo",
                                        icon: "success"
                                    });
                                    this.concentradoHallazgos();
                                }
                            }).catch(error => {
                                console.error("Error deleting:", error);
                                Swal.fire({
                                    title: "Error!",
                                    text: "Surgió un problema al eliminar el hallazgo.",
                                    icon: "error"
                                });
                            });
                        }
                    });
                },

                /*----- Comentarios de syma y responsables -----*/
                modal_comentario(id, status, comentarioSyma, comentarioResponsable, tipoUsuario = null) {
                    const syma = this.esSyma === true
                    this.id_comentario = id;

                    this.hallazgoComentario = this.concentrado_hallazgos.find(
                        ch => String(ch.id) === String(this.id_comentario)
                    )
                    this.tipoComentarioModal = tipoUsuario;

                    if (this.esResponsableHallazgo) {

                        if (status === 'en_proceso') {
                            this.comentario_responsable = '';
                        } else {
                            this.comentario_responsable = comentarioResponsable;
                            this.comentario = comentarioSyma;
                        }
                    } else {
                        if (status === 'en_proceso') {
                            this.comentario = '';
                        } else {
                            this.comentario = comentarioSyma;
                            this.comentario_responsable = comentarioResponsable;
                        }                     
                    }
                    this.myModal = new bootstrap.Modal(document.getElementById('mimodal_comentario'))
                    this.myModal.show();
                },

                guardar_comentario(comentario, posicion) {

                    if (comentario.trim() !== '') {
                        const data = {
                            id: this.id_comentario,
                            tipo: 'guardar_actualizar_comentario'
                        };

                        if (this.esResponsableHallazgo === true) {
                            data.comentario_responsable = comentario;
                        } else {
                            data.accion = comentario;
                        }

                        axios.post('actualizar_status_hallazgo_syma.php', data)
                            .then(response => {
                                console.log("Se ha guardado.")
                                this.consultar_hallazgos_concentrado();

                            }).catch(error => {
                                console.log("Error al guardar " + error)
                            })
                    }
                    this.myModal.hide();
                },

                /*----- Subir evidencia de proceso de hallazgo -----*/
                modal_subir_ver_documentos(tipo, id_concentrado, folio, cual_documento, cantidad) {

                    this.id_concentrado = id_concentrado
                    this.cual_documento = cual_documento
                    this.cantidadDOCFILE = cantidad
                    this.folio_carpeta_doc = folio
                    this.titulo_modal = "Subir/Ver Documentos." //creando titulo modal
                    this.contenido_modal_agregar_eliminar = tipo // contenido a mostrar

                    this.hallazgoImagen = this.concentrado_hallazgos.find(
                        ch => String(ch.id) === String(this.folio_carpeta_doc)
                    )

                    if (this.cual_documento === 'evidencia_hallazgo') {
                        this.myModal = new bootstrap.Modal(document.getElementById('modal'))
                        this.myModal.show()
                        this.extensiones_valida = '(.png, .jpeg, .jpg)'
                    } else {
                        this.extensiones_valida = ''
                    }
                    this.buscarDocumentos(true)
                },

                cantidadImagenes() {

                    const objetoActual = this.objetoCantImgBD.find(obj => obj.id === this.folio_carpeta_doc);

                    if (!objetoActual) {
                        console.log("No existe ese id.")
                        return;
                    }

                    if (this.cantidadDOCFILE === objetoActual.cant_img_evidencia) {
                        return;
                    }

                    axios.put('actualizar_status_hallazgo_syma.php', {
                        tipo: 'Actualizar_imagenes',
                        id: this.folio_carpeta_doc,
                        cant_img_actual: this.cantidadDOCFILE
                    }).then(response => {
                        this.consultar_hallazgos_concentrado()
                    }).catch(error => {
                        console.log("Error 500: " + error)
                    })
                },

                buscarDocumentos(sincronizarCantImg = false) {
                    this.filedoc = [] //limpiado vista del documento bajada en modal 
                    if (!this.folio_carpeta_doc) return

                    axios.post("buscar_documentos.php", {
                        folio_carpeta_doc: this.folio_carpeta_doc,
                        id_concentrado: this.id_concentrado,
                        cual_documento: this.cual_documento,
                        hallazgoEvidencia: 'hallazgo_Evidencia'
                    }).then(response => {
                        if (this.cual_documento == "evidencia_hallazgo") {
                            this.filedoc = response.data
                            this.cantidadDOCFILE = this.filedoc.length

                            if (sincronizarCantImg) {
                                this.cantidadImagenes()
                            }
                            if (this.filedoc.length > 0) {
                                console.log(this.cantidadDOCFILE + "Archivos encontrados.")
                            }
                        }
                    }).catch(error => {
                        console.log(error);
                    });
                },
                uploadFile(tipo_usuario) {
                    let formData = new FormData();

                    this.usuarioT = tipo_usuario;

                    const files = this.$refs.archivosydocumentos.files
                    const totalfiles = files.length


                    for (let index = 0; index < totalfiles; index++) {
                        formData.append('files[]', files[index])
                    }

                    formData.append("folio", this.folio_carpeta_doc);
                    formData.append("cual_documento", this.cual_documento);
                    formData.append("id_concentrado", this.id_concentrado);
                    formData.append("cantidad", this.cantidadDOCFILE);
                    formData.append("tipo_usuario", this.usuarioT);
                    formData.append('tipoArchivo', 'hallazgoEvidencia')

                    axios.post("subir_documentos.php", formData, {
                        headers: {
                            "Content-Type": "multipart/form-data"
                        }
                    }).then(response => {
                        console.log(response.data);
                        if (this.cual_documento == "evidencia_hallazgo") {
                            this.filedoc = response.data;
                            this.filedocUpdate = this.filedoc.length;
                            if (this.filedoc.length > 0) {
                                this.myModal.hide()
                                document.getElementById("input_file_subir").value = ""
                                alert(this.filedoc.length + " archivo/s se han subido.")
                                this.buscarDocumentos()
                                this.consultar_hallazgos_concentrado()
                            } else {
                                alert("Verifique la extension del archivo o Intente nuevamente.")
                            }
                        }
                    }).catch(error => {
                        console.log(error);
                    });
                },
                eliminarDocumento(ruta) {
                    if (!confirm("Desea eliminar el Documento ¿Esta seguro?")) {
                        return true
                    }

                    axios.put("eliminar_documento.php", {
                        ruta_eliminar: ruta,
                        folio_carpeta_doc: this.folio_carpeta_doc,
                        id_concentrado: this.id_concentrado,
                        cual_documento: this.cual_documento,
                        cantidad: this.cantidadDOCFILE - 1
                    }).then(response => {
                        if (response.data == "Archivo Eliminado") {
                            this.buscarDocumentos()
                            this.consultar_hallazgos_concentrado()
                            this.myModal.hide();
                            alert("Archivo/Documento Eliminado con Éxito")
                        } else if (response.data == "No Eliminado") {
                            alert("Algo no salio bien no se logro Eliminar.")
                        } else {
                            console.log('mostrar', response.data)
                            alert("Error al eliminar el Documento.")
                        }
                    }).catch(error => {
                        console.log("error 500" + error)
                    })
                },

        consultar_colaboradores(){
                axios.post("consultar_colaboradores.php",{
                    }).then(response =>{
                        this.concentrado_colaboradores = response.data
                    // console.log("AVER",this.concentrado_colaboradores)
                    })
                },
    modalAltaColaborador() {
                this.myModal = new bootstrap.Modal(
                    document.getElementById("modal_alta_colaborador"),
                );
                this.myModal.show();
            },
    cerrarModal() {
         this.myModal.hide();
         this.nombre_colaborador = "";
         this.nomina_colaborador = "";
         this.planta_colaborador = "";
        },
    todasMayusculas() {
      var texto = document.getElementById("nombre_colaborador").value;
      this.nombre_colaborador = texto.toUpperCase();
    },
 
    
        guardarNuevoColaborador() {
            if (
                this.nombre_colaborador == "" ||
                this.nomina_colaborador == "" ||
                this.planta_colaborador == ""
            ) {
                return Swal.fire({
                    icon: "warning",
                    title: "Campos requeridos",
                    text: "Todos los campos son obligatorios.",
                    confirmButtonText: "Entendido"
                });
            }
            Swal.fire({
                title: "Guardando colaborador...",
                text: "Por favor, espera.",
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            axios
                .post("guardar_nuevo_colaborador.php", {
                    nombre: this.nombre_colaborador,
                    nomina: this.nomina_colaborador,
                    planta: this.planta_colaborador
                })
                .then((response) => {
                    console.log("Respuesta del PHP:", response.data);
                    if (response.data === true) {
                        Swal.fire({
                            icon: "success",
                            title: "¡Colaborador registrado!",
                            text: "Se guardó correctamente.",
                            timer: 3000,
                            showConfirmButton: false,
                            timerProgressBar: true
                        }).then(() => {

                            this.nombre_colaborador = "";
                            this.nomina_colaborador = "";
                            this.planta_colaborador = "";

                            this.myModal.hide();
                            this.consultar_colaboradores();

                        });

                    }else if (response.data === "Existe") {
                        Swal.fire({
                            icon: "warning",
                            title: "Registro existente",
                            text: "Ya existe un colaborador con ese nombre o número de nómina.",
                            confirmButtonText: "Aceptar"
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error al guardar",
                            text: "No se pudo guardar el colaborador. Intenta nuevamente.",
                            confirmButtonText: "Aceptar"
                        });
                        console.log("Error en inserción:", response.data);
                    }
                })
                .catch((error) => {
                    console.log("Error en Axios:", error);
                    Swal.fire({
                        icon: "error",
                        title: "Error de conexión",
                        text: "No fue posible comunicarse con el servidor.",
                        confirmButtonText: "Aceptar"
                    });

                });
        }


    }
}
        var mountedApp = Vue.createApp(vue3).mount('#app');
    </script>

    </html>
<?php
} else {
    header("Location: index.php");
}
?>