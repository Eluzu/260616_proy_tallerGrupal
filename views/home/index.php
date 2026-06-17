<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - Sistema de Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            color: white;
            padding: 4rem 0;
            border-radius: 0 0 2rem 2rem;
            margin-bottom: 3rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .team-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }
        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
        }
        .avatar-circle {
            width: 100px;
            height: 100px;
            background-color: #e9ecef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 1rem auto;
            border: 4px solid #fff;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-light">

<?php include 'views/layouts/navbar.php'; ?>

<div class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Sistema de Gestión de Inventario</h1>
        <p class="lead mb-4">Proyecto Final - Taller Práctico Grupal: Aplicación Web MVC Asistida por IA</p>
        <div class="d-inline-block bg-white text-primary px-4 py-2 rounded-pill fw-bold shadow-sm">
            🎓 Instituto Técnico Superior Ibarra (ITSI)
        </div>
        <div class="mt-3 text-light">
            <small>Carrera: Desarrollo de Software en Línea</small>
        </div>
    </div>
</div>

<div class="container mb-5">
    <h2 class="text-center mb-5 fw-bold text-secondary">Nuestro Equipo de Desarrollo</h2>
    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <div class="card team-card shadow-sm border-0 text-center p-4">
                <div class="avatar-circle text-info border-info">💡</div>
                <h4 class="card-title fw-bold text-dark">Samara Puga</h4>
                <p class="badge bg-info text-dark rounded-pill mb-3 px-3 py-2">Investigación y Diseño</p>
                <p class="card-text text-muted">Aporte de ideas creativas, levantamiento de requerimientos y estructura del flujo de usuario.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card team-card shadow-sm border-0 text-center p-4">
                <div class="avatar-circle bg-primary text-white border-primary">💻</div>
                <h4 class="card-title fw-bold text-dark">Jose Daniel Luzuriaga</h4>
                <p class="badge bg-primary rounded-pill mb-3 px-3 py-2">Desarrollador Principal</p>
                <p class="card-text text-muted">Encargado de la creación del código, arquitectura del sistema MVC y maquetación final.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card team-card shadow-sm border-0 text-center p-4">
                <div class="avatar-circle text-success border-success">🔍</div>
                <h4 class="card-title fw-bold text-dark">Marcia Guerrero</h4>
                <p class="badge bg-success rounded-pill mb-3 px-3 py-2">Investigación y QA</p>
                <p class="card-text text-muted">Investigación de soluciones viables, pruebas de calidad (QA) y lógica de negocio.</p>
            </div>
        </div>
    </div>
</div>
</body></html>