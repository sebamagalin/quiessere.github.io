<?php
// index.php - Página de Inicio de QUIESSERE en HTML/PHP

// --- Datos de Ejemplo (simulando datos de una base de datos o API) ---
// Estos datos se extraen de tus archivos page.tsx y product-card.tsx
$featuredProducts = [
  [
    "id" => 1,
    "name" => "QUIESSERE Vellum",
    "description" => "Tu Aroma, Nuestra Base. Un jabón corporal neutro que limpia suavemente, nutriendo la piel sin interferir con tu fragancia personal.",
    "price" => 120,
    "image" => "/images/oatmeal-soap.png",
    "rating" => 4.8,
    "reviews" => 124,
    "category" => "Jabones",
    "isPopular" => true,
  ],
  [
    "id" => 2,
    "name" => "QUIESSERE Lūmen Anti-Acné",
    "description" => "Claridad para tu Rostro. Formulado para pieles grasas con tendencia al acné, purifica profundamente y controla el sebo.",
    "price" => 150,
    "image" => "/images/charcoal-soap.png",
    "rating" => 4.7,
    "reviews" => 98,
    "category" => "Jabones",
    "isPopular" => true,
  ],
  [
    "id" => 3,
    "name" => "QUIESSERE Sol Sereno",
    "description" => "Protector solar mineral SPF 30 para uso diario, efectivo y respetuoso con el planeta.",
    "price" => 180,
    "image" => "/images/sunscreen-use.png",
    "rating" => 4.9,
    "reviews" => 76,
    "category" => "Protección Solar",
    "isPopular" => true,
  ],
  [
    "id" => 4,
    "name" => "QUIESSERE Labios Serenos",
    "description" => "Bálsamo labial hidratante que repara y nutre intensamente tus labios con ingredientes naturales.",
    "price" => 90,
    "image" => "/images/lip-balm-product.png",
    "rating" => 4.6,
    "reviews" => 152,
    "category" => "Bálsamos",
    "isPopular" => true,
  ],
];

$testimonials = [
  [
    "id" => 1,
    "name" => "María González",
    "testimonial" => "Los productos han transformado mi piel. El jabón de lavanda es increíble y el desodorante natural funciona mejor que cualquier marca comercial que he probado.",
    "image" => "https://i.pinimg.com/736x/e9/6c/84/e96c84789c2ef2408a9d050d20c9876b.jpg",
    "rating" => 5,
  ],
  [
    "id" => 2,
    "name" => "Carlos Rodríguez",
    "testimonial" => "Después de probar el protector solar sólido, no volveré a usar otro. Protege perfectamente y no deja residuos blancos. ¡Totalmente recomendado!",
    "image" => "/images/bearded-man.png",
    "rating" => 5,
  ],
  [
    "id" => 3,
    "name" => "Javier Sánchez",
    "testimonial" => "Como hombre, nunca había prestado mucha atención a los productos para el cuidado de la piel, pero estos jabones artesanales me han convertido. Mi piel se siente mucho mejor.",
    "image" => "https://i.pinimg.com/736x/1f/ea/69/1fea6963ab5354068e7d9a30057a5c21.jpg",
    "rating" => 4,
  ],
];

// Función para renderizar estrellas (simulando el componente Star de Lucide React)
function renderStars($rating) {
    $stars = '';
    for ($i = 0; $i < 5; $i++) {
        if ($i < $rating) {
            $stars .= '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 fill-current text-yellow-500"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>';
        } else {
            $stars .= '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 text-gray-300"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>';
        }
    }
    return $stars;
}

// Función para renderizar el Product Card (simulando product-card.tsx)
function renderProductCard($product) {
    $html = '<div class="overflow-hidden border-[#b0cccb] rounded-lg shadow-sm bg-white">';
    $html .= '<div class="relative">';
    // Enlaces y rutas de imagen son estáticos o placeholders por ahora
    $html .= '<a href="/productos.php?id=' . htmlspecialchars($product['id']) . '">';
    $html .= '<img src="' . htmlspecialchars($product['image']) . '" alt="' . htmlspecialchars($product['name']) . '" width="300" height="300" class="h-[200px] w-full object-cover transition-transform hover:scale-105 rounded-t-lg" onerror="this.onerror=null;this.src=\'https://placehold.co/300x300/cccccc/333333?text=Producto\';" />';
    $html .= '</a>';
    if (isset($product['isPopular']) && $product['isPopular']) {
        $html .= '<span class="absolute right-2 top-2 bg-[#e2ccc6] hover:bg-[#e2ccc6]/80 text-[#606c38] text-xs font-semibold px-2.5 py-0.5 rounded-full">Popular</span>';
    }
    $html .= '</div>';
    $html .= '<div class="p-4">';
    $html .= '<div class="mb-2 text-sm text-gray-500">' . htmlspecialchars($product['category']) . '</div>';
    $html .= '<h3 class="mb-2 text-lg font-bold text-[#606c38]">' . htmlspecialchars($product['name']) . '</h3>';
    $html .= '<p class="mb-2 text-sm text-gray-700 line-clamp-2">' . htmlspecialchars($product['description']) . '</p>';
    $html .= '<div class="flex items-center">';
    $html .= '<div class="flex items-center">' . renderStars($product['rating']) . '<span class="ml-1 text-sm font-medium">' . htmlspecialchars($product['rating']) . '</span></div>';
    $html .= '<span class="mx-2 text-gray-300">|</span>';
    $html .= '<span class="text-sm text-gray-500">' . htmlspecialchars($product['reviews']) . ' reseñas</span>';
    $html .= '</div>';
    $html .= '<div class="mt-2 text-lg font-bold">$' . number_format($product['price'], 2) . ' MXN</div>';
    $html .= '</div>';
    $html .= '<div class="p-4 pt-0">';
    $html .= '<button class="w-full bg-[#606c38] hover:bg-[#606c38]/90 text-white py-2 px-4 rounded-md transition-colors">Añadir al Carrito</button>';
    $html .= '</div>';
    $html .= '</div>';
    return $html;
}

// Función para renderizar el Testimonial Card (simulando testimonial-card.tsx)
function renderTestimonialCard($testimonial) {
    $html = '<div class="border-[#e2ccc6] rounded-lg shadow-sm bg-white">';
    $html .= '<div class="p-6">';
    $html .= '<div class="flex items-center space-x-4">';
    $html .= '<img src="' . htmlspecialchars($testimonial['image']) . '" alt="' . htmlspecialchars($testimonial['name']) . '" width="60" height="60" class="rounded-full object-cover" onerror="this.onerror=null;this.src=\'https://placehold.co/60x60/cccccc/333333?text=User\';" />';
    $html .= '<div>';
    $html .= '<h3 class="font-bold text-[#69aba1]">' . htmlspecialchars($testimonial['name']) . '</h3>';
    $html .= '<div class="flex">' . renderStars($testimonial['rating']) . '</div>';
    $html .= '</div>';
    $html .= '</div>';
    $html .= '<p class="mt-4 text-gray-700">' . htmlspecialchars($testimonial['testimonial']) . '</p>';
    $html .= '</div>';
    $html .= '</div>';
    return $html;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QUIESSERE - Una pausa con propósito</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Estilos personalizados basados en tu globals.css y tailwind.config.js */
        /* Colores de tu tailwind.config.js */
        :root {
            --primary: #606c38; /* Verde oliva */
            --secondary: #bc6c25; /* Cobre opaco */
            --tertiary: #dda15e; /* Beige artesanal */
            --accent: #69aba1; /* Un color de acento basado en tu layout.tsx */
            --border-color: #b0cccb; /* Color de borde de tarjeta */
            --card-border-color: #e2ccc6; /* Color de borde de tarjeta de testimonio */
        }

        body {
            font-family: Arial, Helvetica, sans-serif; /* Fuente de globals.css */
            background-color: #f8fafc; /* bg-slate-50 */
            color: #334155; /* text-slate-700 */
        }

        /* Clases de Tailwind aplicadas directamente en el HTML/PHP */
        /* Puedes agregar más estilos personalizados aquí si es necesario para replicar fielmente */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* --- INICIO DE ESTILOS PARA CHATBOTS --- */
        .chatbot-container-left {
            position: fixed;
            bottom: 20px; /* Ajusta la distancia desde abajo */
            left: 20px; /* Ajusta la distancia desde la izquierda */
            width: 300px; /* Ancho del chatbot */
            height: 400px; /* Alto del chatbot */
            z-index: 1000; /* Asegura que esté por encima de otros elementos */
            border-radius: 10px; /* Bordes redondeados */
            overflow: hidden; /* Oculta el contenido que se desborda */
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); /* Sombra sutil */
            transition: all 0.3s ease-in-out; /* Transición suave para mostrar/ocultar */
            transform: translateY(100%); /* Oculto por defecto, deslizado hacia abajo */
            opacity: 0; /* Completamente transparente por defecto */
            visibility: hidden; /* Oculto para lectores de pantalla */
        }

        .chatbot-container-left.is-open {
            transform: translateY(0); /* Desliza hacia arriba para mostrar */
            opacity: 1; /* Se vuelve visible */
            visibility: visible;
        }

        /* Estilo para el botón flotante (la "bolita") */
        .chatbot-bubble-left {
            position: fixed;
            bottom: 20px;
            left: 20px;
            width: 60px; /* Tamaño de la bolita */
            height: 60px;
            background-color: #606c38; /* Color de tu marca */
            color: white;
            border-radius: 50%; /* Lo hace redondo */
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 1001; /* Por encima del contenedor del chatbot */
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease-in-out;
            font-size: 24px; /* Tamaño del icono/texto */
            font-weight: bold;
        }

        .chatbot-bubble-left:hover {
            background-color: #4a542c; /* Color más oscuro al pasar el ratón */
            transform: scale(1.05); /* Pequeño efecto de escala */
        }

        /* Botpress generalmente se posiciona solo, pero si necesitas un contenedor: */
        .chatbot-container-right {
            position: fixed;
            bottom: 20px; /* Ajusta la distancia desde abajo */
            right: 20px; /* Ajusta la distancia desde la derecha */
            z-index: 1000; /* Asegura que esté por encima de otros elementos */
        }

        /* Ocultar en pantallas pequeñas si es necesario para evitar superposición */
        @media (max-width: 768px) {
            .chatbot-container-left, .chatbot-bubble-left {
                display: none; /* Oculta el chatbot de la izquierda en móviles */
            }
            /* Botpress suele tener un modo móvil responsivo, pero si no, también podrías ocultarlo */
            /* .chatbot-container-right { display: none; } */
        }
        /* --- FIN DE ESTILOS PARA CHATBOTS --- */
    </style>
    <script src="https://unpkg.com/lucide-react@latest"></script>
</head>
<body class="font-sans antialiased">
    <div class="flex min-h-screen flex-col">
        <header class="sticky top-0 z-50 w-full border-b bg-white">
            <div class="container mx-auto flex h-16 items-center px-4 sm:px-6">
                <div class="mr-2 md:hidden">
                    <button class="p-2 rounded-md hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-gray-700"><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="18" x2="20" y2="18"/></svg>
                        <span class="sr-only">Toggle Menu</span>
                    </button>
                </div>
                <a href="/" class="mr-6 flex items-center space-x-2">
                    <img src="/images/logo.png" alt="QUIESSERE Logo" width="150" height="50" class="hidden md:block" onerror="this.onerror=null;this.src='https://placehold.co/150x50/cccccc/333333?text=Logo';" />
                    <span class="text-xl font-bold text-[#69aba1] md:hidden">QUIESSERE</span>
                </a>
                <nav class="hidden md:flex md:flex-1 md:items-center md:justify-center md:space-x-6">
                    <a href="/" class="text-sm font-medium transition-colors hover:text-[#69aba1]">Inicio</a>
                    <a href="/productos.php" class="text-sm font-medium transition-colors hover:text-[#69aba1]">Productos</a>
                    <a href="/tratamientos.php" class="text-sm font-medium transition-colors hover:text-[#69aba1]">Tratamientos</a>
                    <a href="/recomendaciones.php" class="text-sm font-medium transition-colors hover:text-[#69aba1]">Recomendaciones</a>
                    <a href="/consejos.php" class="text-sm font-medium transition-colors hover:text-[#69aba1]">Consejos</a>
                    <a href="/contacto.php" class="text-sm font-medium transition-colors hover:text-[#69aba1]">Contacto</a>
                </nav>
                <div class="flex flex-1 items-center justify-end space-x-4">
                    <a href="/carrito.php">
                        <button class="p-2 rounded-md hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-gray-700"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4H6z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                            <span class="sr-only">Carrito</span>
                        </button>
                    </a>
                </div>
            </div>
        </header>

        <main class="flex-1">
            <section class="relative bg-[#b0cccb]/30 py-20 md:py-32">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="grid gap-6 lg:grid-cols-2 lg:gap-12 xl:grid-cols-2">
                        <div class="flex flex-col justify-center space-y-4">
                            <div class="space-y-2">
                                <h1 class="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-5xl xl:text-6xl">
                                    Una pausa con propósito
                                </h1>
                                <p class="max-w-[600px] text-gray-700 md:text-xl">
                                    Descubre QUIESSERE, donde la tranquilidad (quies en latín) se une al ser (essere en italiano). Nuestra
                                    filosofía se centra en el cuidado personal consciente, invitándote a pausar y reconectar con lo
                                    esencial.
                                </p>
                            </div>
                            <div class="flex flex-col gap-2 min-[400px]:flex-row">
                                <a href="/productos.php" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-[#69aba1] hover:bg-[#69aba1]/90 h-10 px-4 py-2 text-white">
                                    Ver Productos
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-2 h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </a>
                                <a href="/tratamientos.php" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2 text-[#69aba1]">
                                    Tratamientos Faciales
                                </a>
                            </div>
                        </div>
                        <div class="flex items-center justify-center">
                            <img
                                src="/images/woman-skincare.png" alt="Mujer aplicando productos naturales para el cuidado de la piel"
                                width="500"
                                height="500"
                                class="rounded-lg object-cover"
                                onerror="this.onerror=null;this.src='https://placehold.co/500x500/cccccc/333333?text=Imagen';"
                            />
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-white py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="flex flex-col items-center justify-center space-y-4 text-center">
                        <div class="space-y-2">
                            <h2 class="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">Nuestra Filosofía</h2>
                            <p class="max-w-[900px] text-gray-700 md:text-xl">
                                No venimos a apresurarte. Venimos a recordarte que ser... también es pausar. Cuidar tu piel no es
                                rutina. Es una forma de estar presente. Aquí, lo esencial tiene sentido. La calma tiene forma. El
                                cuidado tiene propósito. La belleza de ser en calma.
                            </p>
                        </div>
                    </div>
                    <div class="mt-12 grid gap-8 md:grid-cols-3">
                        <div class="border-[#e2ccc6] bg-[#e2ccc6]/10 rounded-lg shadow-sm">
                            <div class="p-6">
                                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#e2ccc6]">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-white"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/></svg>
                                </div>
                                <h3 class="text-xl font-bold text-[#69aba1]">100% Natural</h3>
                                <p class="text-gray-700">
                                    Utilizamos únicamente ingredientes naturales y orgánicos en todas nuestras formulaciones.
                                </p>
                            </div>
                        </div>
                        <div class="border-[#abb8a8] bg-[#abb8a8]/10 rounded-lg shadow-sm">
                            <div class="p-6">
                                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#abb8a8]">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-white"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                                </div>
                                <h3 class="text-xl font-bold text-[#69aba1]">Libre de Crueldad</h3>
                                <p class="text-gray-700">
                                    Nunca probamos nuestros productos en animales y nos comprometemos con prácticas éticas.
                                </p>
                            </div>
                        </div>
                        <div class="border-[#b0cccb] bg-[#b0cccb]/10 rounded-lg shadow-sm">
                            <div class="p-6">
                                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#b0cccb]">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-white"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                                </div>
                                <h3 class="text-xl font-bold text-[#69aba1]">Sostenible</h3>
                                <p class="text-gray-700">
                                    Nuestros envases son biodegradables o reutilizables, minimizando nuestro impacto ambiental.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-[#abb8a8]/10 py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="flex flex-col items-center justify-center space-y-4 text-center">
                        <div class="space-y-2">
                            <h2 class="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">Productos Populares</h2>
                            <p class="max-w-[900px] text-gray-700 md:text-xl">
                                Descubre nuestros productos más vendidos, elaborados con ingredientes naturales de la más alta calidad.
                            </p>
                        </div>
                    </div>
                    <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        <?php foreach ($featuredProducts as $product): ?>
                            <?php echo renderProductCard($product); ?>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-12 flex justify-center">
                        <a href="/productos.php" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-[#69aba1] hover:bg-[#69aba1]/90 h-10 px-4 py-2 text-white">
                                Ver Todos los Productos
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-2 h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            </section>

            <section class="bg-white py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="grid gap-6 lg:grid-cols-2 lg:gap-12">
                        <div class="flex items-center justify-center">
                            <img
                                src="https://i.pinimg.com/736x/05/c9/85/05c985b8d41cfde3a5489fa66725717f.jpg"
                                alt="Tratamientos faciales naturales para la piel"
                                width="500"
                                height="500"
                                class="rounded-lg object-cover"
                                onerror="this.onerror=null;this.src='https://placehold.co/500x500/cccccc/333333?text=Imagen';"
                            />
                        </div>
                        <div class="flex flex-col justify-center space-y-4">
                            <div class="space-y-2">
                                <h2 class="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                                    Rituales Faciales Naturales
                                </h2>
                                <p class="max-w-[600px] text-gray-700 md:text-xl">
                                    Descubre el poder de la naturaleza para revitalizar y embellecer tu piel. Hemos diseñado una exclusiva
                                    colección de rituales faciales inspirados en la sabiduría ancestral, utilizando únicamente
                                    ingredientes puros.
                                </p>
                            </div>
                            <ul class="space-y-2">
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#e2ccc6]"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    <span>Ritual Purificante "Esencia Amazónica"</span>
                                </li>
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#e2ccc6]"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    <span>Ritual Revitalizante "Elixir del Café y Cacao"</span>
                                </li>
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#e2ccc6]"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    <span>Ritual Calmante "Nido de Sábila y Manzanilla"</span>
                                </li>
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#e2ccc6]"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    <span>Ritual Antiedad "Juventud de Orquídeas y Pitahaya"</span>
                                </li>
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#e2ccc6]"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    <span>Ritual Iluminador "Resplandor Tropical"</span>
                                </li>
                            </ul>
                            <div>
                                <a href="/tratamientos.php" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-[#69aba1] hover:bg-[#69aba1]/90 h-10 px-4 py-2 text-white">
                                    Conoce Nuestros Tratamientos
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-2 h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-[#e2ccc6]/10 py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="flex flex-col items-center justify-center space-y-4 text-center">
                        <div class="space-y-2">
                            <h2 class="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                                Lo Que Dicen Nuestros Clientes
                            </h2>
                            <p class="max-w-[900px] text-gray-700 md:text-xl">
                                Descubre por qué nuestros clientes aman nuestros productos naturales para el cuidado de la piel.
                            </p>
                        </div>
                    </div>
                    <div class="mt-12 grid gap-6 md:grid-cols-3">
                        <?php foreach ($testimonials as $testimonial): ?>
                            <?php echo renderTestimonialCard($testimonial); ?>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-12 flex justify-center">
                        <a href="/recomendaciones.php" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2 text-[#69aba1]">
                            Ver Más Testimonios
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-2 h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            </section>

            <section class="bg-white py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="grid gap-6 lg:grid-cols-2 lg:gap-12">
                        <div class="flex flex-col justify-center space-y-4">
                            <div class="space-y-2">
                                <h2 class="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                                    Productos Artesanales
                                </h2>
                                <p class="max-w-[600px] text-gray-700 md:text-xl">
                                    En QUIESSERE, cada producto es elaborado a mano en pequeños lotes, asegurando la máxima calidad y
                                    atención al detalle. Nuestros jabones, desodorantes y bálsamos están cuidadosamente formulados para
                                    nutrir tu piel mientras respetan el medio ambiente.
                                </p>
                                <p class="max-w-[600px] text-gray-700 md:text-xl">
                                    Seleccionamos cuidadosamente cada ingrediente, priorizando su origen natural, sostenibilidad y
                                    eficacia. Creemos que la belleza auténtica surge de la conexión con lo esencial.
                                </p>
                            </div>
                            <div>
                                <a href="/productos.php" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-[#69aba1] hover:bg-[#69aba1]/90 h-10 px-4 py-2 text-white">
                                    Descubrir Nuestros Productos
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-2 h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                        <div class="flex items-center justify-center">
                            <img
                                src="/images/product-display.png"
                                alt="Exhibición de productos artesanales QUIESSERE"
                                width="500"
                                height="500"
                                class="rounded-lg object-cover"
                                onerror="this.onerror=null;this.src='https://placehold.co/500x500/cccccc/333333?text=Imagen';"
                            />
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-[#abb8a8]/10 py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="grid gap-6 lg:grid-cols-2 lg:gap-12">
                        <div class="flex items-center justify-center">
                            <div class="grid grid-cols-2 gap-4">
                                <img
                                    src="/images/deodorant-white.png"
                                    alt="Desodorante natural QUIESSERE"
                                    width="250"
                                    height="300"
                                    class="rounded-lg object-cover"
                                    onerror="this.onerror=null;this.src='https://placehold.co/500x500/cccccc/333333?text=Imagen';"
                                />
                                <img
                                    src="/images/deodorant-pink.png"
                                    alt="Desodorante natural QUIESSERE"
                                    width="250"
                                    height="300"
                                    class="rounded-lg object-cover"
                                    onerror="this.onerror=null;this.src=\'https://placehold.co/500x500/cccccc/333333?text=Imagen\';"
                                />
                            </div>
                        </div>
                        <div class="flex flex-col justify-center space-y-4">
                            <div class="space-y-2">
                                <h2 class="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                                    Desodorantes Naturales
                                </h2>
                                <p class="max-w-[600px] text-gray-700 md:text-xl">
                                    Nuestros desodorantes naturales están formulados con ingredientes puros que neutralizan el olor sin
                                    bloquear los poros ni alterar el equilibrio natural de tu piel.
                                </p>
                                <p class="max-w-[600px] text-gray-700 md:text-xl">
                                    Libres de aluminio, parabenos y fragancias sintéticas, nuestros desodorantes ofrecen una protección
                                    efectiva mientras cuidan tu salud y el planeta gracias a sus envases biodegradables.
                                </p>
                            </div>
                            <ul class="space-y-2">
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#e2ccc6]"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    <span>Ingredientes 100% naturales</span>
                                </li>
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#e2ccc6]"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    <span>Envases biodegradables</span>
                                </li>
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#e2ccc6]"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    <span>Sin aluminio ni parabenos</span>
                                </li>
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#e2ccc6]"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    <span>Protección duradera</span>
                                </li>
                            </ul>
                            <div>
                                <a href="/productos.php" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-[#69aba1] hover:bg-[#69aba1]/90 h-10 px-4 py-2 text-white">
                                    Ver Desodorantes
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-2 h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-white py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="flex flex-col items-center justify-center space-y-4 text-center">
                        <div class="space-y-2">
                            <h2 class="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">Consejos de Belleza</h2>
                            <p class="max-w-[900px] text-gray-700 md:text-xl">
                                Aprende a cuidar tu piel de forma natural con nuestros consejos y recomendaciones.
                            </p>
                        </div>
                    </div>
                    <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        <div class="border-[#b0cccb] rounded-lg shadow-sm bg-white">
                            <div class="p-6">
                                <div class="mb-4 h-48 overflow-hidden rounded-md">
                                    <img
                                        src="/images/man-washing-face.png"
                                        alt="Rutina diaria para la piel radiante"
                                        width="400"
                                        height="300"
                                        class="h-full w-full object-cover"
                                        onerror="this.onerror=null;this.src='https://placehold.co/500x500/cccccc/333333?text=Imagen';"
                                    />
                                </div>
                                <h3 class="mb-2 text-xl font-bold text-[#69aba1]">Rutina Diaria para Piel Radiante</h3>
                                <p class="text-gray-700">
                                    Descubre los pasos esenciales para mantener tu piel saludable y radiante usando productos naturales.
                                </p>
                                <a href="/consejos.php" class="mt-4 inline-flex items-center text-[#69aba1] hover:underline">
                                    Leer más
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-1 h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                        <div class="border-[#b0cccb] rounded-lg shadow-sm bg-white">
                            <div class="p-6">
                                <div class="mb-4 h-48 overflow-hidden rounded-md">
                                    <img
                                        src="/images/soap-stack.png"
                                        alt="Beneficios de los jabones artesanales"
                                        width="400"
                                        height="300"
                                        class="h-full w-full object-cover"
                                        onerror="this.onerror=null;this.src='https://placehold.co/500x500/cccccc/333333?text=Imagen';"
                                    />
                                </div>
                                <h3 class="mb-2 text-xl font-bold text-[#69aba1]">Beneficios de los Jabones Artesanales</h3>
                                <p class="text-gray-700">
                                    Conoce por qué los jabones artesanales son mejores para tu piel y para el medio ambiente.
                                </p>
                                <a href="/consejos.php" class="mt-4 inline-flex items-center text-[#69aba1] hover:underline">
                                    Leer más
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-1 h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                        <div class="border-[#b0cccb] rounded-lg shadow-sm bg-white">
                            <div class="p-6">
                                <div class="mb-4 h-48 overflow-hidden rounded-md">
                                    <img
                                        src="/images/sunscreen-application.png"
                                        alt="Protector solar natural"
                                        width="400"
                                        height="300"
                                        class="h-full w-full object-cover"
                                        onerror="this.onerror=null;this.src='https://placehold.co/500x500/cccccc/333333?text=Imagen';"
                                    />
                                </div>
                                <h3 class="mb-2 text-xl font-bold text-[#69aba1]">Protección Solar Natural</h3>
                                <p class="text-gray-700">
                                    Aprende a proteger tu piel del sol de manera efectiva y natural con nuestros productos.
                                </p>
                                <a href="/consejos.php" class="mt-4 inline-flex items-center text-[#69aba1] hover:underline">
                                    Leer más
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-1 h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-[#69aba1]/10 py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="flex flex-col items-center justify-center space-y-4 text-center">
                        <div class="space-y-2">
                            <h2 class="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                                Únete a Nuestra Comunidad
                            </h2>
                            <p class="max-w-[900px] text-gray-700 md:text-xl">
                                Suscríbete a nuestro boletín para recibir consejos de belleza, ofertas exclusivas y novedades sobre
                                nuestros productos.
                            </p>
                        </div>
                        <div class="w-full max-w-md space-y-2">
                            <form action="/subscribe.php" method="POST" class="flex space-x-2">
                                <input
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                                    placeholder="Tu correo electrónico"
                                    type="email"
                                    name="email"
                                    required
                                />
                                <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-[#69aba1] hover:bg-[#69aba1]/90 h-10 px-4 py-2 text-white">
                                    Suscribirse
                                </button>
                            </form>
                            <p class="text-xs text-gray-500">
                                Al suscribirte, aceptas nuestra política de privacidad. No compartiremos tu información con terceros.
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t bg-[#69aba1]/5">
            <div class="container mx-auto px-4 py-12 md:px-6">
                <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
                    <div class="space-y-4">
                        <div class="flex justify-start">
                            <img src="/images/logo.png" alt="QUIESSERE Logo" width="150" height="50" onerror="this.onerror=null;this.src='https://placehold.co/150x50/cccccc/333333?text=Logo';" />
                        </div>
                        <p class="text-sm text-gray-700">
                            Productos artesanales para el cuidado de la piel, elaborados con ingredientes naturales que
                            reconectan con lo esencial a través de una pausa con propósito.
                        </p>
                        <div class="flex space-x-4">
                            <a href="#" class="text-gray-500 hover:text-[#69aba1]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                                <span class="sr-only">Instagram</span>
                            </a>
                            <a href="#" class="text-gray-500 hover:text-[#69aba1]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                                <span class="sr-only">Facebook</span>
                            </a>
                            <a href="#" class="text-gray-500 hover:text-[#69aba1]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17-19 11.6 11.3 1.6 18.6-2.7 20-5.7z"/></svg>
                                <span class="sr-only">Twitter</span>
                            </a>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <h3 class="text-lg font-bold text-[#69aba1]">Productos</h3>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li><a href="/productos.php" class="hover:text-[#69aba1]">Jabones</a></li>
                            <li><a href="/productos.php" class="hover:text-[#69aba1]">Desodorantes</a></li>
                            <li><a href="/productos.php" class="hover:text-[#69aba1]">Protección Solar</a></li>
                            <li><a href="/productos.php" class="hover:text-[#69aba1]">Bálsamos Labiales</a></li>
                        </ul>
                    </div>
                    <div class="space-y-4">
                        <h3 class="text-lg font-bold text-[#69aba1]">Enlaces</h3>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li><a href="/sobre-nosotros.php" class="hover:text-[#69aba1]">Sobre Nosotros</a></li>
                            <li><a href="/tratamientos.php" class="hover:text-[#69aba1]">Tratamientos</a></li>
                            <li><a href="/consejos.php" class="hover:text-[#69aba1]">Blog y Consejos</a></li>
                            <li><a href="/contacto.php" class="hover:text-[#69aba1]">Contacto</a></li>
                        </ul>
                    </div>
                    <div class="space-y-4">
                        <h3 class="text-lg font-bold text-[#69aba1]">Contacto</h3>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li>servicio@quiessere.com</li>
                            <li>WhatsApp: 3128287624</li>
                            <li>Instagram: quiessere</li>
                            <li>Sitio Web: quiessere.infinityfreeapp.com</li>
                        </ul>
                    </div>
                </div>
                <div class="mt-12 border-t border-gray-200 pt-6 text-center text-sm text-gray-500">
                    <p>&copy; <?php echo date("Y"); ?> QUIESSERE. Todos los derechos reservados.</p>
                </div>
            </div>
        </footer>

        <div id="copilot-bubble" class="chatbot-bubble-left">
            💬 </div>

        <div id="copilot-webchat" class="chatbot-container-left">
            <iframe src="https://copilotstudio.microsoft.com/environments/Default-6ca34ae1-466f-44bc-a7aa-0ac5a78c61b1/bots/cr3a3_agenteI-Log0/webchat?__version__=2" frameborder="0" style="width: 100%; height: 100%;"></iframe>
        </div>

        <script src="https://cdn.botpress.cloud/webchat/v2.5/inject.js"></script>
        <script src="https://files.bpcontent.cloud/2025/05/09/21/20250509215612-BAN0EH6A.js"></script>
        
        <script>
            // JavaScript para el menú móvil (muy básico, solo para mostrar/ocultar)
            // En tu versión React esto es un Sheet, aquí es un simple toggle
            document.addEventListener('DOMContentLoaded', function() {
                const mobileMenuButton = document.querySelector('header .md\\:hidden button');
                
                // Este es un placeholder. Para una funcionalidad completa, necesitarías reescribir la lógica del Sheet.
                // Por ahora, solo muestra un mensaje o podrías implementar un toggle simple de clase CSS.
                if (mobileMenuButton) {
                    mobileMenuButton.addEventListener('click', function() {
                        alert('El menú móvil se abriría aquí. Necesita JavaScript adicional para la interactividad.');
                    });
                }

                // Lógica para la bolita flotante del chatbot de Copilot Studio
                const copilotBubble = document.getElementById('copilot-bubble');
                const copilotWebchat = document.getElementById('copilot-webchat');

                if (copilotBubble && copilotWebchat) {
                    copilotBubble.addEventListener('click', function() {
                        copilotWebchat.classList.toggle('is-open');
                        // Opcional: Ocultar la burbuja cuando el chat está abierto
                        // copilotBubble.style.display = copilotWebchat.classList.contains('is-open') ? 'none' : 'flex';
                    });
                }
            });
        </script>
    </body>
</html>
