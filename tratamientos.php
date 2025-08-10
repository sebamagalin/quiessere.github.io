<?php
// tratamientos.php - Página de Tratamientos de QUIESSERE en HTML/PHP

// --- Datos de Tratamientos (simulando datos de una base de datos o API) ---
$treatments = [
    [
        "id" => 1,
        "name" => 'Ritual Purificante "Esencia Amazónica"',
        "description" => "Inspirado en limpiezas faciales profundas y desintoxicantes. Para pieles mixtas, grasas o con tendencia a imperfecciones que buscan una limpieza profunda y una regulación del sebo.",
        "duration" => "60 minutos",
        "price" => 650,
        "benefits" => [
            "Limpieza profunda de impurezas",
            "Regulación de la producción de sebo",
            "Minimización de poros",
            "Efecto mate y fresco",
        ],
        "image" => "https://i.pinimg.com/736x/0c/87/35/0c8735f162d634c90be213d4bb453167.jpg",
        "category" => "Facial",
    ],
    [
        "id" => 2,
        "name" => 'Ritual Revitalizante "Elixir del Café y Cacao"',
        "description" => 'Inspirado en tratamientos antioxidantes y revitalizantes. Para pieles opacas, cansadas, con falta de luminosidad o expuestas a factores ambientales que necesitan un "shot" de energía y antioxidantes.',
        "duration" => "75 minutos",
        "price" => 850,
        "benefits" => [
            "Potente acción antioxidante",
            "Estimulación de la microcirculación",
            "Efecto energizante inmediato",
            "Protección contra factores ambientales",
        ],
        "image" => "https://i.pinimg.com/736x/ba/93/38/ba93385fa32b4d77e664109c295edce9.jpg",
        "category" => "Facial",
    ],
    [
        "id" => 3,
        "name" => 'Ritual Calmante "Nido de Sábila y Manzanilla"',
        "description" => "Inspirado en tratamientos para pieles sensibles y calmantes. Para pieles sensibles, irritadas, enrojecidas o con tendencia a la rosácea que requieren un cuidado extra suave y reparador.",
        "duration" => "60 minutos",
        "price" => 700,
        "benefits" => [
            "Reducción de rojeces e inflamación",
            "Fortalecimiento de la barrera cutánea",
            "Alivio inmediato de la irritación",
            "Hidratación suave y no comedogénica",
        ],
        "image" => "https://i.pinimg.com/736x/e3/8a/bc/e38abc42c09aaccc4facb9c09c6a5748.jpg",
        "category" => "Facial",
    ],
    [
        "id" => 4,
        "name" => 'Ritual Antiedad "Juventud de Orquídeas y Pitahaya"',
        "description" => "Inspirado en tratamientos anti-envejecimiento y reafirmantes. Para pieles maduras o con los primeros signos de envejecimiento que buscan reafirmar, suavizar líneas finas y nutrir profundamente.",
        "duration" => "75 minutos",
        "price" => 850,
        "benefits" => [
            "Efecto lifting natural",
            "Estimulación de colágeno y elastina",
            "Nutrición profunda",
            "Reducción visible de líneas finas",
        ],
        "image" => "https://i.pinimg.com/736x/8c/c6/5d/8cc65d585930fdca6cfe2e61d4e1321d.jpg",
        "category" => "Facial",
    ],
    [
        "id" => 5,
        "name" => 'Ritual Iluminador "Resplandor Tropical"',
        "description" => "Inspirado en tratamientos despigmentantes y de luminosidad. Para pieles con tono desigual, manchas solares leves o que buscan un extra de luminosidad y unificar el tono.",
        "duration" => "60 minutos",
        "price" => 750,
        "benefits" => [
            "Unificación del tono de la piel",
            "Reducción gradual de manchas",
            "Efecto iluminador inmediato",
            "Protección contra la hiperpigmentación",
        ],
        "image" => "https://i.pinimg.com/736x/40/ca/f8/40caf80601c89943c2d01896b38e999a.jpg",
        "category" => "Facial",
    ],
];

$categories = ["Todos", "Facial", "Corporal", "Especial"];

// --- Funciones Auxiliares (duplicadas para auto-contención) ---
// Función para renderizar estrellas (no usada directamente en tratamientos, pero incluida por consistencia)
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
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tratamientos - QUIESSERE</title>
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
            <section class="bg-[#e2ccc6]/30 py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="flex flex-col items-center justify-center space-y-4 text-center">
                        <div class="space-y-2">
                            <h1 class="text-3xl font-bold tracking-tighter text-[#606c38] sm:text-4xl md:text-5xl">
                                Tratamientos Faciales y Corporales
                            </h1>
                            <p class="max-w-[900px] text-gray-700 md:text-xl">
                                Descubre nuestros tratamientos de belleza naturales, diseñados para nutrir, revitalizar y embellecer tu
                                piel utilizando exclusivamente productos orgánicos.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div id="treatment-tabs-list" class="mb-8 flex w-full flex-wrap justify-start gap-2 rounded-md bg-muted p-1 text-muted-foreground">
                        <?php foreach ($categories as $category): ?>
                            <button class="tab-button inline-flex items-center justify-center whitespace-nowrap rounded-sm px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 <?php echo ($category === 'Todos') ? 'bg-[#606c38] text-white' : 'data-[state=active]:bg-background data-[state=active]:text-foreground data-[state=active]:shadow-sm'; ?>" data-filter="<?php echo htmlspecialchars($category); ?>">
                                <?php echo htmlspecialchars($category); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <div id="treatment-grid" class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        <?php foreach ($treatments as $treatment): ?>
                            <div class="treatment-card overflow-hidden border-[#b0cccb] rounded-lg shadow-sm bg-white" data-category="<?php echo htmlspecialchars($treatment['category']); ?>">
                                <div class="relative">
                                    <img
                                        src="<?php echo htmlspecialchars($treatment['image']); ?>"
                                        alt="<?php echo htmlspecialchars($treatment['name']); ?>"
                                        width="400"
                                        height="300"
                                        class="h-[200px] w-full object-cover transition-transform hover:scale-105 rounded-t-lg"
                                        onerror="this.onerror=null;this.src=\'https://placehold.co/400x300/cccccc/333333?text=Tratamiento\';"
                                    />
                                </div>
                                <div class="p-6">
                                    <div class="mb-2 text-sm text-gray-500"><?php echo htmlspecialchars($treatment['duration']); ?></div>
                                    <h3 class="mb-2 text-xl font-bold text-[#606c38]"><?php echo htmlspecialchars($treatment['name']); ?></h3>
                                    <p class="mb-4 text-sm text-gray-700"><?php echo htmlspecialchars($treatment['description']); ?></p>
                                    <ul class="space-y-1">
                                        <?php foreach ($treatment['benefits'] as $benefit): ?>
                                            <li class="flex items-start">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-4 w-4 text-[#606c38]"><polyline points="20 6 9 17 4 12"/></svg>
                                                <span class="text-sm"><?php echo htmlspecialchars($benefit); ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <div class="mt-4 text-xl font-bold">$<?php echo number_format($treatment['price'], 2); ?> MXN</div>
                                </div>
                                <div class="p-6 pt-0">
                                    <button class="w-full bg-[#606c38] hover:bg-[#606c38]/90 text-white py-2 px-4 rounded-md transition-colors">Reservar Cita</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <section class="bg-[#abb8a8]/10 py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="grid gap-6 lg:grid-cols-2 lg:gap-12">
                        <div class="flex items-center justify-center">
                            <img
                                src="https://i.pinimg.com/736x/a8/bc/11/a8bc11a33ba411ab166a45c8de92f844.jpg"
                                alt="Tratamientos faciales naturales"
                                width="500"
                                height="500"
                                class="rounded-lg object-cover"
                                onerror="this.onerror=null;this.src=\'https://placehold.co/500x500/cccccc/333333?text=Imagen\';"
                            />
                        </div>
                        <div class="flex flex-col justify-center space-y-4">
                            <div class="space-y-2">
                                <h2 class="text-3xl font-bold tracking-tighter text-[#606c38] sm:text-4xl">
                                    Nuestra Filosofía de Rituales
                                </h2>
                                <p class="max-w-[600px] text-gray-700 md:text-xl">
                                    En QUIESSERE, creemos que el cuidado personal es una forma de volver a uno mismo. Una piel limpia
                                    puede iniciar una mente en calma. Nuestros rituales faciales son una invitación a pausar, a estar
                                    presente y a reconectar con lo esencial.
                                </p>
                                <p class="max-w-[600px] text-gray-700 md:text-xl">
                                    Cada ritual está diseñado para atender necesidades específicas, respetando el equilibrio natural de la
                                    piel y promoviendo su salud a largo plazo, sin recurrir a químicos agresivos o procedimientos
                                    invasivos.
                                </p>
                            </div>
                            <ul class="space-y-2">
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#606c38]"><polyline points="20 6 9 17 4 12"/></svg>
                                    <span>Productos 100% naturales y orgánicos</span>
                                </li>
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#606c38]"><polyline points="20 6 9 17 4 12"/></svg>
                                    <span>Tratamientos personalizados según tu tipo de piel</span>
                                </li>
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#606c38]"><polyline points="20 6 9 17 4 12"/></svg>
                                    <span>Terapeutas certificados con amplia experiencia</span>
                                </li>
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#606c38]"><polyline points="20 6 9 17 4 12"/></svg>
                                    <span>Ambiente relajante y acogedor</span>
                                </li>
                            </ul>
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
                                Respuestas a las preguntas más comunes sobre nuestros tratamientos faciales y corporales.
                            </p>
                        </div>
                    </div>
                    <div class="mt-12 grid gap-6 md:grid-cols-2 lg:gap-12">
                        <div class="border-[#b0cccb] rounded-lg shadow-sm bg-white">
                            <div class="p-6">
                                <h3 class="mb-2 text-xl font-bold text-[#606c38]">
                                    ¿Cómo debo preparar mi piel antes de un tratamiento?
                                </h3>
                                <p class="text-gray-700">
                                    Recomendamos llegar al tratamiento con la piel limpia y sin maquillaje. Para tratamientos corporales,
                                    es mejor evitar la depilación 24 horas antes. Hidrátate bien y evita la exposición solar intensa los
                                    días previos.
                                </p>
                            </div>
                        </div>
                        <div class="border-[#b0cccb] rounded-lg shadow-sm bg-white">
                            <div class="p-6">
                                <h3 class="mb-2 text-xl font-bold text-[#606c38]">
                                    ¿Con qué frecuencia debo realizar los tratamientos?
                                </h3>
                                <p class="text-gray-700">
                                    La frecuencia ideal depende del tipo de tratamiento y de las necesidades específicas de tu piel. En
                                    general, recomendamos tratamientos faciales cada 4-6 semanas y exfoliaciones corporales cada 2-3
                                    meses. Tu terapeuta te dará recomendaciones personalizadas.
                                </p>
                            </div>
                        </div>
                        <div class="border-[#b0cccb] rounded-lg shadow-sm bg-white">
                            <div class="p-6">
                                <h3 class="mb-2 text-xl font-bold text-[#606c38]">
                                    ¿Qué cuidados debo seguir después de un tratamiento?
                                </h3>
                                <p class="text-gray-700">
                                    Después de un tratamiento, es importante mantener la piel hidratada, evitar la exposición solar
                                    directa, no aplicar productos con alcohol o fragancias fuertes, y beber abundante agua para ayudar a
                                    eliminar toxinas.
                                </p>
                            </div>
                        </div>
                        <div class="border-[#b0cccb] rounded-lg shadow-sm bg-white">
                            <div class="p-6">
                                <h3 class="mb-2 text-xl font-bold text-[#606c38]">
                                    ¿Los tratamientos son adecuados para pieles sensibles?
                                </h3>
                                <p class="text-gray-700">
                                    Sí, tenemos tratamientos específicamente formulados para pieles sensibles. Utilizamos ingredientes
                                    suaves y calmantes como aloe vera, caléndula y manzanilla. Siempre realizamos una consulta previa para
                                    adaptar el tratamiento a tus necesidades específicas.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-[#e2ccc6]/10 py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="flex flex-col items-center justify-center space-y-4 text-center">
                        <div class="space-y-2">
                            <h2 class="text-3xl font-bold tracking-tighter text-[#606c38] sm:text-4xl">Reserva Tu Cita</h2>
                            <p class="max-w-[900px] text-gray-700 md:text-xl">
                                Regálate un momento de bienestar y belleza con nuestros tratamientos naturales.
                            </p>
                        </div>
                        <div class="flex flex-col gap-2 min-[400px]:flex-row">
                            <a href="/contacto.php" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-[#606c38] hover:bg-[#606c38]/90 h-10 px-4 py-2 text-white">
                                Reservar Ahora
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-2 h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                            <a href="/contacto.php" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2 text-[#606c38]">
                                Contactar para Más Información
                            </a>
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

            // --- Lógica para el filtrado de tratamientos ---
            const treatmentTabsList = document.getElementById('treatment-tabs-list');
            const treatmentCards = document.querySelectorAll('.treatment-card'); // Selecciona todas las tarjetas de tratamiento

            if (treatmentTabsList) {
                treatmentTabsList.addEventListener('click', function(event) {
                    const clickedButton = event.target.closest('.tab-button'); // Encuentra el botón de pestaña clicado
                    if (!clickedButton) return; // Si no se hizo clic en un botón de pestaña, salir

                    // Remueve la clase activa de todos los botones
                    document.querySelectorAll('.tab-button').forEach(button => {
                        button.classList.remove('bg-[#606c38]', 'text-white');
                        button.classList.add('data-[state=active]:bg-background', 'data-[state=active]:text-foreground', 'data-[state=active]:shadow-sm');
                    });

                    // Añade la clase activa al botón clicado
                    clickedButton.classList.add('bg-[#606c38]', 'text-white');
                    clickedButton.classList.remove('data-[state=active]:bg-background', 'data-[state=active]:text-foreground', 'data-[state=active]:shadow-sm');

                    const filterCategory = clickedButton.dataset.filter; // Obtiene la categoría a filtrar

                    treatmentCards.forEach(card => {
                        const cardCategory = card.dataset.category;
                        if (filterCategory === 'Todos' || cardCategory === filterCategory) {
                            card.style.display = 'block'; // Muestra la tarjeta
                        } else {
                            card.style.display = 'none'; // Oculta la tarjeta
                        }
                    });
                });

                // Activar la pestaña "Todos" por defecto al cargar la página
                const defaultTab = treatmentTabsList.querySelector('.tab-button[data-filter="Todos"]');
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
                });
            }
        });
    </script>
</body>
</html>
