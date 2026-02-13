<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Graph API - Gestión de Árbol de Nodos</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #333;
        }

        .container {
            max-width: 900px;
            width: 100%;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 50px 30px;
            text-align: center;
            color: white;
        }

        .header h1 {
            font-size: 2.5em;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .header .subtitle {
            font-size: 1.2em;
            opacity: 0.95;
            font-weight: 300;
        }

        .badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9em;
            margin-top: 15px;
            backdrop-filter: blur(10px);
        }

        .content {
            padding: 40px 30px;
        }

        .description {
            font-size: 1.1em;
            line-height: 1.6;
            color: #555;
            margin-bottom: 30px;
            text-align: center;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .feature {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            border-left: 4px solid #667eea;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .feature:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.2);
        }

        .feature-icon {
            font-size: 2em;
            margin-bottom: 10px;
        }

        .feature h3 {
            font-size: 1.1em;
            margin-bottom: 8px;
            color: #333;
        }

        .feature p {
            font-size: 0.95em;
            color: #666;
            line-height: 1.4;
        }

        .actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 18px 30px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1em;
            transition: all 0.3s ease;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #fff;
            color: #667eea;
            border: 2px solid #667eea;
        }

        .btn-secondary:hover {
            background: #667eea;
            color: white;
            transform: translateY(-3px);
        }

        .btn-download {
            background: #10b981;
            color: white;
        }

        .btn-download:hover {
            background: #059669;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
        }

        .tech-stack {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: center;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 2px solid #f0f0f0;
        }

        .tech-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
        }

        .footer {
            background: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            color: #666;
            font-size: 0.9em;
            border-top: 1px solid #e9ecef;
        }

        .footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        .icon {
            width: 20px;
            height: 20px;
            fill: currentColor;
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 1.8em;
            }

            .header .subtitle {
                font-size: 1em;
            }

            .content {
                padding: 30px 20px;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🌳 Graph API</h1>
            <p class="subtitle">Gestión de Árbol Jerárquico de Nodos</p>
            <span class="badge">✅ Laravel 12 | PHP 8.2 | MySQL</span>
        </div>

        <div class="content">
            <p class="description">
                API REST profesional para gestionar estructuras de árbol jerárquicas con soporte para
                <strong>traducción multiidioma</strong> y <strong>conversión de zonas horarias</strong>.
                Desarrollada siguiendo las mejores prácticas de Laravel.
            </p>

            <div class="features">
                <div class="feature">
                    <div class="feature-icon">🌍</div>
                    <h3>Multiidioma</h3>
                    <p>Traducción automática de títulos a múltiples idiomas usando códigos ISO 639-1.</p>
                </div>

                <div class="feature">
                    <div class="feature-icon">⏰</div>
                    <h3>Zonas Horarias</h3>
                    <p>Conversión automática de timestamps a cualquier zona horaria del mundo.</p>
                </div>

                <div class="feature">
                    <div class="feature-icon">🔍</div>
                    <h3>Profundidad Configurable</h3>
                    <p>Consulta nodos hijos con control de profundidad de jerarquía personalizable.</p>
                </div>

                <div class="feature">
                    <div class="feature-icon">✅</div>
                    <h3>Validación Inteligente</h3>
                    <p>Reglas de negocio que protegen la integridad del árbol jerárquico.</p>
                </div>

                <div class="feature">
                    <div class="feature-icon">📖</div>
                    <h3>Documentación Swagger</h3>
                    <p>Documentación interactiva OpenAPI integrada y lista para usar.</p>
                </div>

                <div class="feature">
                    <div class="feature-icon">🚀</div>
                    <h3>Código Limpio</h3>
                    <p>Arquitectura basada en servicios siguiendo principios SOLID.</p>
                </div>
            </div>

            <div class="actions">
                <a href="/api/documentation" class="btn btn-primary">
                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    Documentación Swagger
                </a>

                <a href="/api/nodes" class="btn btn-secondary">
                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    Probar API
                </a>

                <a href="/download/postman-collection" class="btn btn-download">
                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    Descargar Postman
                </a>
            </div>

            <div class="tech-stack">
                <span class="tech-badge">Laravel 12</span>
                <span class="tech-badge">PHP 8.2</span>
                <span class="tech-badge">MySQL</span>
                <span class="tech-badge">Swagger/OpenAPI</span>
                <span class="tech-badge">RESTful API</span>
                <span class="tech-badge">Apache</span>
            </div>
        </div>

        <div class="footer">
            <p>
                📦 Desarrollado como prueba técnica |
                <a href="https://github.com/wmcarlosv/GraphApi" target="_blank">Ver en GitHub</a> |
                <a href="mailto:reclutamiento+test@grupoapok.com">Contacto</a>
            </p>
            <p style="margin-top: 10px; font-size: 0.85em;">
                © 2025 Graph API - Todos los derechos reservados
            </p>
        </div>
    </div>
</body>
</html>
