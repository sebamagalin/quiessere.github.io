<?php
// productos.php - Página de Productos de QUIESSERE en HTML/PHP

// --- Datos de Productos (simulando datos de una base de datos o API) ---
$products = [
    // Jabones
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
        "description" => "Claridad para tu Rostro. Formulado para pieles grasas con tendencia al acné, purifica profundamente, controla el sebo y minimiza imperfecciones.",
        "price" => 150,
        "image" => "/images/charcoal-soap.png",
        "rating" => 4.7,
        "reviews" => 98,
        "category" => "Jabones",
        "isPopular" => true,
    ],
    [
        "id" => 3,
        "name" => "QUIESSERE Lūmen Antiinflamatorio",
        "description" => "Suavidad para tu Piel. Ideal para pieles sensibles e irritadas, calma, desinflama, reduce rojeces y restaura el equilibrio cutáneo.",
        "price" => 140,
        "image" => "https://i.pinimg.com/736x/22/04/cf/2204cf6f6c2b86e8c6903829ec0090c9.jpg",
        "rating" => 4.6,
        "reviews" => 87,
        "category" => "Jabones",
    ],
    [
        "id" => 4,
        "name" => "QUIESSERE Vellum Relajante",
        "description" => "Un Baño de Relax. Sumérgete en una experiencia relajante gracias a sus aromas botánicos. Limpia suavemente, hidrata y alivia tensiones.",
        "price" => 125,
        "image" => "https://i.pinimg.com/736x/80/c9/9a/80c99a426195d42b7219937b62c88044.jpg",
        "rating" => 4.5,
        "reviews" => 76,
        "category" => "Jabones",
    ],

    // Desodorantes
    [
        "id" => 5,
        "name" => "QUIESSERE Aura Serena",
        "description" => "Desodorante sólido natural para pieles sensibles. Frescura suave para pieles delicadas.",
        "price" => 150,
        "image" => "/images/deodorant-white.png",
        "rating" => 4.7,
        "reviews" => 112,
        "category" => "Desodorantes",
        "isPopular" => true,
    ],
    [
        "id" => 6,
        "name" => "QUIESSERE Escudo Activo",
        "description" => "Desodorante sólido de protección robusta. Alta eficacia para estilos de vida activos.",
        "price" => 160,
        "image" => "/images/deodorant-pink.png",
        "rating" => 4.6,
        "reviews" => 89,
        "category" => "Desodorantes",
    ],

    // Protección Solar
    [
        "id" => 7,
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
        "id" => 8,
        "name" => "QUIESSERE Defensa Natural",
        "description" => "Protector solar mineral SPF 50+ resistente al agua. Protección extrema para actividades al aire libre.",
        "price" => 200,
        "image" => "https://i.pinimg.com/736x/0e/a1/aa/0ea1aaebf6adc648fe8e1b5a438e127a.jpg",
        "rating" => 4.8,
        "reviews" => 65,
        "category" => "Protección Solar",
    ],

    // Bálsamos
    [
        "id" => 9,
        "name" => "QUIESSERE Labios Serenos",
        "description" => "Bálsamo labial hidratante que repara y nutre intensamente tus labios con ingredientes naturales.",
        "price" => 90,
        "image" => "/images/lip-balm-product.png",
        "rating" => 4.6,
        "reviews" => 152,
        "category" => "Bálsamos",
        "isPopular" => true,
    ],
    [
        "id" => 10,
        "name" => "QUIESSERE Toque Vital",
        "description" => "Bálsamo labial con hidratación y un sutil toque de color y frescor para labios saludables.",
        "price" => 95,
        "image" => "https://i.pinimg.com/736x/eb/f3/7a/ebf37acba6ca648a092f62298802de15.jpg",
        "rating" => 4.5,
        "reviews" => 134,
        "category" => "Bálsamos",
    ],
];

$categories = ["Todos", "Jabones", "Desodorantes", "Protección Solar", "Bálsamos"];

// --- Funciones Auxiliares (duplicadas para auto-contención) ---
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

function renderProductCard($product) {
    // Añadimos el atributo data-category al div principal de la tarjeta
    $html = '<div class="product-card overflow-hidden border-[#b0cccb] rounded-lg shadow-sm bg-white" data-category="' . htmlspecialchars($product['category']) . '">';
    $html .= '<div class="relative">';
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
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - QUIESSERE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Estilos personalizados basados en tu globals.css y tailwind.config.js */
        :root {
            --primary: #606c38;
            --secondary: #bc6c25;
            --tertiary: #dda15e;
            --accent: #69aba1;
            --border-color: #b0cccb;
            --card-border-color: #e2ccc6;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f8fafc;
            color: #334155;
        }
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

        .chatbot-container-right {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }

        @media (max-width: 768px) {
            .chatbot-container-left, .chatbot-bubble-left {
                display: none;
            }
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
            <section class="bg-[#b0cccb]/30 py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="flex flex-col items-center justify-center space-y-4 text-center">
                        <div class="space-y-2">
                            <h1 class="text-3xl font-bold tracking-tighter text-[#606c38] sm:text-4xl md:text-5xl">
                                Nuestros Productos
                            </h1>
                            <p class="max-w-[900px] text-gray-700 md:text-xl">
                                Descubre nuestra línea completa de productos artesanales para el cuidado personal, elaborados con
                                ingredientes naturales y sostenibles.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div id="product-tabs-list" class="mb-8 flex w-full flex-wrap justify-start gap-2 rounded-md bg-muted p-1 text-muted-foreground">
                        <?php foreach ($categories as $category): ?>
                            <button class="tab-button inline-flex items-center justify-center whitespace-nowrap rounded-sm px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 <?php echo ($category === 'Todos') ? 'bg-[#606c38] text-white' : 'data-[state=active]:bg-background data-[state=active]:text-foreground data-[state=active]:shadow-sm'; ?>" data-filter="<?php echo htmlspecialchars($category); ?>">
                                <?php echo htmlspecialchars($category); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    
                    <div id="product-grid" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        <?php
                        foreach ($products as $product) {
                            echo renderProductCard($product);
                        }
                        ?>
                    </div>
                </div>
            </section>

            <section class="bg-[#e2ccc6]/10 py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="grid gap-6 lg:grid-cols-2 lg:gap-12">
                        <div class="flex flex-col justify-center space-y-4">
                            <div class="space-y-2">
                                <h2 class="text-3xl font-bold tracking-tighter text-[#606c38] sm:text-4xl">
                                    La Esencia de QUIESSERE
                                </h2>
                                <p class="max-w-[600px] text-gray-700 md:text-xl">
                                    En QUIESSERE, valoramos la simplicidad y la presencia en el acto de la limpieza. Nuestros productos
                                    son una invitación a reconectar contigo, encontrando calma en la rutina a través de un cuidado
                                    consciente. Priorizamos la intención, la calidad y la durabilidad sobre las tendencias.
                                </p>
                            </div>
                            <ul class="space-y-2 text-gray-700">
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#606c38]"><polyline points="20 6 9 17 4 12" /></svg>
                                    <span>Hecho a Mano</span>
                                </li>
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#606c38]"><polyline points="20 6 9 17 4 12" /></svg>
                                    <span>Naturalidad</span>
                                </li>
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#606c38]"><polyline points="20 6 9 17 4 12" /></svg>
                                    <span>Cuidado Consciente de la Piel</span>
                                </li>
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#606c38]"><polyline points="20 6 9 17 4 12" /></svg>
                                    <span>Lujo Accesible</span>
                                </li>
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#606c38]"><polyline points="20 6 9 17 4 12" /></svg>
                                    <span>Sobriedad y Autenticidad</span>
                                </li>
                            </ul>
                        </div>
                        <div class="flex items-center justify-center">
                            <img
                                src="https://i.pinimg.com/736x/cf/bc/eb/cfbcebcc72ffcf3ecd44edb335fb7b24.jpg"
                                alt="Exhibición de productos naturales QUIESSERE"
                                width="500"
                                height="500"
                                class="rounded-lg object-cover"
                                onerror="this.onerror=null;this.src=\'https://placehold.co/500x500/cccccc/333333?text=Imagen\';"
                            />
                        </div>
                    </div>
                </div>
            </section>

            <section class="py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="flex flex-col items-center justify-center space-y-4 text-center">
                        <div class="space-y-2">
                            <h2 class="text-3xl font-bold tracking-tighter text-[#606c38] sm:text-4xl">Preguntas Frecuentes</h2>
                            <p class="max-w-[900px] text-gray-700 md:text-xl">
                                Respuestas a las preguntas más comunes sobre nuestros productos naturales.
                            </p>
                        </div>
                    </div>
                    <div class="mt-12 grid gap-6 md:grid-cols-2 lg:gap-12">
                        <div class="border-[#b0cccb] rounded-lg shadow-sm bg-white">
                            <div class="p-6">
                                <h3 class="mb-2 text-xl font-bold text-[#606c38]">¿Cuánto duran los productos?</h3>
                                <p class="text-gray-700">
                                    Nuestros productos tienen una vida útil de 6 a 12 meses, dependiendo del tipo de producto. Al ser
                                    naturales y no contener conservantes artificiales, recomendamos usarlos dentro de este período para
                                    obtener los mejores resultados.
                                </p>
                            </div>
                        </div>
                        <div class="border-[#b0cccb] rounded-lg shadow-sm bg-white">
                            <div class="p-6">
                                <h3 class="mb-2 text-xl font-bold text-[#606c38]">¿Son aptos para todo tipo de piel?</h3>
                                <p class="text-gray-700">
                                    Tenemos productos específicos para diferentes tipos de piel. Cada descripción de producto indica para
                                    qué tipo de piel es más adecuado. Si tienes dudas, no dudes en contactarnos para una recomendación
                                    personalizada.
                                </p>
                            </div>
                        </div>
                        <div class="border-[#b0cccb] rounded-lg shadow-sm bg-white">
                            <div class="p-6">
                                <h3 class="mb-2 text-xl font-bold text-[#606c38]">¿Cómo debo almacenar los productos?</h3>
                                <p class="text-gray-700">
                                    Recomendamos almacenar nuestros productos en un lugar fresco y seco, alejados de la luz solar directa.
                                    Los jabones deben mantenerse en una jabonera que permita el drenaje para prolongar su vida útil.
                                </p>
                            </div>
                        </div>
                        <div class="border-[#b0cccb] rounded-lg shadow-sm bg-white">
                            <div class="p-6">
                                <h3 class="mb-2 text-xl font-bold text-[#606c38]">¿Realizan envíos a todo el país?</h3>
                                <p class="text-gray-700">
                                    Sí, realizamos envíos a todo México. Los pedidos suelen entregarse en un plazo de 3 a 5 días hábiles.
                                    Para pedidos internacionales, por favor contáctanos para verificar disponibilidad y costos de envío.
                                </p>
                            </div>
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
    </div>

    <div class="chatbot-container-left">
        <iframe src="https://copilotstudio.microsoft.com/environments/Default-6ca34ae1-466f-44bc-a7aa-0ac5a78c61b1/bots/cr3a3_agenteI-Log0/webchat?__version__=2" frameborder="0" style="width: 100%; height: 100%;"></iframe>
    </div>

    <script src="https://cdn.botpress.cloud/webchat/v2.5/inject.js"></script>
    <script src="https://files.bpcontent.cloud/2025/05/09/21/20250509215612-BAN0EH6A.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Lógica para el menú móvil (básico)
            const mobileMenuButton = document.querySelector('header .md\\:hidden button');
            if (mobileMenuButton) {
                mobileMenuButton.addEventListener('click', function() {
                    alert('El menú móvil se abriría aquí. Necesita JavaScript adicional para la interactividad.');
                });
            }

            // --- Lógica para el filtrado de productos ---
            const productTabsList = document.getElementById('product-tabs-list');
            const productCards = document.querySelectorAll('.product-card'); // Selecciona todas las tarjetas de producto

            if (productTabsList) {
                productTabsList.addEventListener('click', function(event) {
                    const clickedButton = event.target.closest('.tab-button'); // Encuentra el botón de pestaña clicado
                    if (!clickedButton) return; // Si no se hizo clic en un botón de pestaña, salir

                    // Remueve la clase activa de todos los botones
                    document.querySelectorAll('.tab-button').forEach(button => {
                        button.classList.remove('bg-[#606c38]', 'text-white');
                        button.classList.add('data-[state=active]:bg-background', 'data-[state=active]:text-foreground', 'data-[state=active]:shadow-sm'); // Restaura clases por defecto
                    });

                    // Añade la clase activa al botón clicado
                    clickedButton.classList.add('bg-[#606c38]', 'text-white');
                    clickedButton.classList.remove('data-[state=active]:bg-background', 'data-[state=active]:text-foreground', 'data-[state=active]:shadow-sm');


                    const filterCategory = clickedButton.dataset.filter; // Obtiene la categoría a filtrar

                    productCards.forEach(card => {
                        const cardCategory = card.dataset.category;
                        if (filterCategory === 'Todos' || cardCategory === filterCategory) {
                            card.style.display = 'block'; // Muestra la tarjeta
                        } else {
                            card.style.display = 'none'; // Oculta la tarjeta
                        }
                    });
                });

                // Activar la pestaña "Todos" por defecto al cargar la página
                const defaultTab = productTabsList.querySelector('.tab-button[data-filter="Todos"]');
                if (defaultTab) {
                    defaultTab.click(); // Simula un clic en el botón "Todos"
                }
            }

            // --- Lógica para la bolita flotante del chatbot de Copilot Studio ---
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
