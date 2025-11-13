<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compra Exitosa - StyleEc</title>
    <style>
        /* INCLUIR AQUÍ TODOS LOS ESTILOS CSS DEL ARCHIVO ANTERIOR */
        /* Por brevedad, se omite la repetición completa pero debe incluirse igual */
        
        .success-hero {
            height: 40vh;
            background: linear-gradient(rgba(74, 85, 104, 0.9), rgba(45, 55, 72, 0.9)), 
                        url('https://img.freepik.com/foto-gratis/retrato-joven-chaqueta-rosa-mirando-asombrosamente-camara-bolsas-compras-mano-tienda-ropa-linda-dama-pie-boutique-coloridos-bolsillos-perchero-venta-fondo_574295-221.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-bottom: 40px;
        }
        
        .success-content {
            max-width: 900px;
            padding: 40px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin: -80px auto 50px;
            position: relative;
        }
        
        .success-icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }
        
        .success-title {
            font-size: 2.5rem;
            color: #48BB78;
            margin-bottom: 15px;
        }
        
        .order-details {
            background: linear-gradient(135deg, #F7FAFC 0%, #EDF2F7 100%);
            padding: 30px;
            border-radius: 12px;
            margin: 30px 0;
            border-left: 5px solid #4299E1;
        }
        
        .total-section {
            background: linear-gradient(135deg, #48BB78, #38A169);
            color: white;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            margin: 30px 0;
        }
        
        .total-amount {
            font-size: 3rem;
            font-weight: bold;
            margin: 15px 0;
        }

        .btn-volver {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 15px 35px;
            background: #4299E1;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(66, 153, 225, 0.3);
        }

        .btn-volver:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(66, 153, 225, 0.4);
            background: #3182ce;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- HERO DE ÉXITO -->
        <header class="success-hero">
            <div>
                <div class="logo">StyleEc</div>
                <p class="tagline">¡Tu compra ha sido procesada exitosamente!</p>
            </div>
        </header>

        <!-- BARRA DE NAVEGACIÓN -->
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">StyleEc</div>
                <ul class="nav-menu">
                    <li class="nav-item"><a href="index.html" class="nav-link">Inicio</a></li>
                    <li class="nav-item"><a href="#" class="nav-link">Mi Cuenta</a></li>
                    <li class="nav-item"><a href="#" class="nav-link">Seguimiento</a></li>
                    <li class="nav-item"><a href="#" class="nav-link">Ayuda</a></li>
                </ul>
            </div>
        </nav>

        <!-- CONTENIDO PRINCIPAL -->
        <div class="main-content">
            <aside class="sidebar">
                <h2>Menú Rápido</h2>
                <ul>
                    <li><a href="index.html">🛒 Nueva Compra</a></li>
                    <li><a href="#">📦 Mis Pedidos</a></li>
                    <li><a href="#">❤️ Favoritos</a></li>
                    <li><a href="#">📞 Soporte</a></li>
                </ul>
            </aside>

            <main class="content">
                <div class="success-content">
                    <div class="success-icon">🎉</div>
                    <h1 class="success-title">¡Compra Exitosa!</h1>
                    <p>Gracias por confiar en StyleEc. Tu pedido ha sido procesado correctamente y pronto recibirás tu estilo único.</p>
                    
                    <?php
                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        // Obtener y sanitizar datos
                        $cedula = htmlspecialchars(trim($_POST['cedula']));
                        $nombres = htmlspecialchars(trim($_POST['nombres']));
                        $fecha = htmlspecialchars(trim($_POST['fecha']));
                        
                        // Validar datos requeridos
                        if (empty($cedula) || empty($nombres) || empty($fecha)) {
                            echo '<div class="error">Error: Todos los campos del comprador son obligatorios.</div>';
                            exit;
                        }
                        
                        if (!preg_match('/^[0-9]+$/', $cedula)) {
                            echo '<div class="error">Error: La cédula debe contener solo números.</div>';
                            exit;
                        }
                    ?>
                    
                    <!-- DETALLES DEL COMPRADOR -->
                    <section class="order-details">
                        <h2 class="section-title">
                            <span class="section-icon">👤</span>
                            Información del Comprador
                        </h2>
                        <div class="form-row">
                            <div class="form-group">
                                <strong>Cédula:</strong><br>
                                <?php echo $cedula; ?>
                            </div>
                            <div class="form-group">
                                <strong>Fecha de Compra:</strong><br>
                                <?php echo $fecha; ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <strong>Nombre Completo:</strong><br>
                            <?php echo $nombres; ?>
                        </div>
                    </section>

                    <!-- DETALLES DEL PEDIDO -->
                    <section class="order-details">
                        <h2 class="section-title">
                            <span class="section-icon">📦</span>
                            Detalles del Pedido
                        </h2>
                        <table class="products-table">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>Precio Unitario</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $productos_config = [
                                    "25.99" => "Vestido Elegante",
                                    "19.50" => "Blusa de Seda", 
                                    "35.75" => "Jeans Premium",
                                    "45.00" => "Abrigo Invernal",
                                    "29.99" => "Zapatos de Cuero"
                                ];
                                
                                $total_compra = 0;
                                
                                for ($i = 1; $i <= 3; $i++) {
                                    $producto_key = $_POST["producto$i"];
                                    $cantidad = intval($_POST["cantidad$i"]);
                                    
                                    if ($producto_key && $cantidad > 0) {
                                        $precio = floatval($producto_key);
                                        $subtotal = $precio * $cantidad;
                                        $total_compra += $subtotal;
                                        
                                        echo '<tr>';
                                        echo '<td>' . $productos_config[$producto_key] . '</td>';
                                        echo '<td>' . $cantidad . '</td>';
                                        echo '<td>$' . number_format($precio, 2) . '</td>';
                                        echo '<td>$' . number_format($subtotal, 2) . '</td>';
                                        echo '</tr>';
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </section>

                    <!-- TOTAL -->
                    <section class="total-section">
                        <h2>Total de tu Compra en StyleEc</h2>
                        <div class="total-amount">$<?php echo number_format($total_compra, 2); ?></div>
                        <p>Tu pedido será enviado en un plazo de 2-4 días hábiles</p>
                    </section>

                    <!-- BOTÓN VOLVER -->
                    <div style="text-align: center; margin-top: 30px;">
                        <a href="index.html" class="btn-volver">
                            <span>🛍️</span>
                            Realizar Otra Compra
                        </a>
                    </div>

                    <?php
                    } else {
                        echo '<div class="error">Error: No se recibieron datos del formulario.</div>';
                    }
                    ?>
                </div>
            </main>
        </div>

        <!-- FOOTER -->
        <footer>
            <div class="footer-content">
                <div class="developer-info">
                    <h3>Desarrollado por Anderson Amanta</h3>
                    <p>Desarrollador Web Full Stack</p>
                </div>
                <div class="contact-info">
                    <div class="contact-item">
                        <span>📧</span>
                        <span>anderstyle@gmail.com</span>
                    </div>
                    <div class="contact-item">
                        <span>📱</span>
                        <span>+593 99 123 4567</span>
                    </div>
                </div>
                <div class="copyright">
                    &copy; 2024 StyleEc. Todos los derechos reservados. | Moda con estilo, calidad con propósito.
                </div>
            </div>
        </footer>
    </div>
</body>
</html>