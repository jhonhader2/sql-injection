<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto Inyección SQL - Entrada</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
</head>

<body>
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card shadow" style="width: 100%; max-width: 600px;">
            <div class="card-body p-5">
                <h1 class="card-title text-center mb-4">Proyecto: Inyección SQL</h1>
                <p class="text-center text-muted mb-4">
                    Selecciona la versión del sistema de autenticación que deseas probar
                </p>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="card border-warning h-100">
                            <div class="card-body text-center d-flex flex-column">
                                <div class="mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-exclamation-triangle text-warning" viewBox="0 0 16 16">
                                        <path d="M7.938 2.016A.13.13 0 0 1 8.002 2a.13.13 0 0 1 .063.016.146.146 0 0 1 .054.057l6.857 11.667c.036.06.035.124.002.183a.163.163 0 0 1-.054.06.116.116 0 0 1-.066.017H1.146a.115.115 0 0 1-.066-.017.163.163 0 0 1-.054-.06.176.176 0 0 1 .002-.183L7.884 2.073a.147.147 0 0 1 .054-.057zm1.044-.45a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566z" />
                                        <path d="M7.002 12a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 5.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995z" />
                                    </svg>
                                </div>
                                <h5 class="card-title">Versión Vulnerable</h5>
                                <p class="card-text text-muted small flex-grow-1">
                                    Sistema con vulnerabilidad de inyección SQL para fines educativos y pruebas de seguridad.
                                </p>
                                <a href="vulnerable/index.php" class="btn btn-warning mt-auto">
                                    Acceder a Versión Vulnerable
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-success h-100">
                            <div class="card-body text-center d-flex flex-column">
                                <div class="mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-shield-check text-success" viewBox="0 0 16 16">
                                        <path d="M5.338 1.59a61.44 61.44 0 0 0-2.837.856.481.481 0 0 0-.328.39c-.554 4.157.726 7.19 2.253 9.188a10.725 10.725 0 0 0 2.287 2.233c.346.244.652.42.893.533.12.057.218.093.293.118a.55.55 0 0 0 .101.025.615.615 0 0 0 .1-.025c.076-.025.174-.061.294-.118.24-.113.547-.29.893-.533a10.726 10.726 0 0 0 2.287-2.233c1.527-1.997 2.807-5.031 2.253-9.188a.48.48 0 0 0-.328-.39c-.651-.213-1.75-.56-2.837-.855C9.552 1.29 8.531 1.067 8 1.067c-.53 0-1.552.223-2.662.524zM5.232.049A61.48 61.48 0 0 1 5.68.05C6.953.05 7.97.093 8.5.14c.486.043.905.1 1.24.196.34.098.64.22.885.348.245.127.425.26.54.363a.5.5 0 0 1 .103.085l.001.001c.142.143.188.33.11.51a.4.4 0 0 1-.052.16c-.046.1-.12.19-.21.26a.5.5 0 0 1-.093.08.4.4 0 0 1-.16.052.4.4 0 0 1-.195.01l-.001-.001a.4.4 0 0 1-.26-.11.5.5 0 0 1-.085-.103.4.4 0 0 1-.363-.54c-.127-.245-.25-.425-.348-.885a.4.4 0 0 1-.196-1.24c-.047-.53-.09-1.547-.09-2.82 0-.5-.448-.5-.5-.5H5.5c-.052 0-.5 0-.5.5 0 1.273-.043 2.29-.09 2.82a.4.4 0 0 1-.196 1.24c-.098.46-.22.64-.348.885a.5.5 0 0 1-.363.54.4.4 0 0 1-.085.103.4.4 0 0 1-.26.11l-.001.001a.4.4 0 0 1-.195-.01.4.4 0 0 1-.16-.052.5.5 0 0 1-.093-.08.4.4 0 0 1-.21-.26.4.4 0 0 1-.052-.16.4.4 0 0 1 .11-.51l.001-.001a.5.5 0 0 1 .103-.085c.115-.103.295-.236.54-.363.245-.127.545-.25.885-.348.335-.096.754-.153 1.24-.196C8.03.093 7.047.05 5.68.05H5.5c-.052 0-.5 0-.5.5 0 1.273.043 2.29.09 2.82.047.53.1.905.196 1.24.098.34.22.64.348.885.127.245.26.425.363.54a.5.5 0 0 1 .085.103.4.4 0 0 1-.11.51.4.4 0 0 1-.51.11.5.5 0 0 1-.103-.085c-.103-.115-.236-.295-.363-.54-.127-.245-.25-.545-.348-.885-.096-.335-.153-.754-.196-1.24-.047-.53-.09-1.547-.09-2.82 0-.5.448-.5.5-.5h.18c.53 0 1.552.223 2.662.524z" />
                                        <path d="M10.854 5.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 7.793l2.646-2.647a.5.5 0 0 1 .708 0z" />
                                    </svg>
                                </div>
                                <h5 class="card-title">Versión Protegida</h5>
                                <p class="card-text text-muted small flex-grow-1">
                                    Sistema protegido con prepared statements para prevenir ataques de inyección SQL.
                                </p>
                                <a href="no_vulnerable/index.php" class="btn btn-success mt-auto">
                                    Acceder a Versión Protegida
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="text-center mb-3">
                    <a href="docs/GUIA_INFORME.html" target="_blank" class="btn btn-outline-primary btn-sm">
                        📋 Ver Guía del Informe
                    </a>
                </div>

                <div class="text-center">
                    <p class="text-muted small mb-1">
                        <strong>Proyecto educativo:</strong> Análisis de vulnerabilidades SQL Injection
                    </p>
                    <p class="text-muted small mb-1">
                        Electiva Seguridad en Aplicaciones Web - Semana 3
                    </p>
                    <p class="text-muted small mb-1">
                        <strong>Especialización en Desarrollo de Software</strong>
                    </p>
                    <p class="text-muted small mb-0">
                        <strong>Universidad Minuto de Dios - UNIMINUTO</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>
</body>

</html>
