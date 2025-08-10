<?php
// consejos.php - Página de Consejos de QUIESSERE en HTML/PHP

// --- Datos de Artículos (simulando datos de una base de datos o API) ---
$articles = [
    [
        "id" => 1,
        "title" => "Rutina Diaria para Piel Radiante",
        "excerpt" => "Descubre los pasos esenciales para mantener tu piel saludable y radiante usando productos naturales.",
        "content" => "Una buena rutina de cuidado de la piel es fundamental para mantenerla saludable y radiante. Comienza con una limpieza suave por la mañana y la noche, utilizando jabones naturales que no alteren el pH de tu piel. Sigue con un tónico natural para equilibrar y preparar la piel para los siguientes productos. Aplica un sérum con ingredientes activos según tus necesidades específicas. Hidrata siempre tu piel, incluso si es grasa, con una crema o aceite adecuado para tu tipo de piel. Por último, no olvides la protección solar durante el día, incluso en días nublados. Complementa tu rutina con exfoliaciones suaves 1-2 veces por semana para eliminar células muertas y permitir una mejor absorción de los productos.",
        "image" => "/images/man-skincare.png", // Asegúrate de que esta imagen exista en /images/
        "category" => "Cuidado Facial",
        "date" => "10/04/2023",
        "author" => "Dra. Laura Martínez",
    ],
    [
        "id" => 2,
        "title" => "Beneficios de los Jabones Artesanales",
        "excerpt" => "Conoce por qué los jabones artesanales son mejores para tu piel y para el medio ambiente.",
        "content" => "Los jabones artesanales ofrecen numerosos beneficios frente a los jabones comerciales. Al estar elaborados con ingredientes naturales como aceites vegetales, mantecas y aceites esenciales, respetan el manto ácido de la piel y no eliminan sus aceites naturales. Contienen glicerina natural, un humectante que ayuda a mantener la piel hidratada. Al no contener detergentes sintéticos, conservantes artificiales ni fragancias químicas, son ideales para pieles sensibles o con condiciones como eczema o psoriasis. Además, su producción tiene un menor impacto ambiental: utilizan ingredientes biodegradables, suelen venir en envases mínimos o reciclables, y su proceso de fabricación requiere menos energía y genera menos residuos que la producción industrial.",
        "image" => "/images/woman-soap.png", // Asegúrate de que esta imagen exista en /images/
        "category" => "Productos Naturales",
        "date" => "22/05/2023",
        "author" => "Carlos Rodríguez",
    ],
    [
        "id" => 3,
        "title" => "Protección Solar Natural",
        "excerpt" => "Aprende a proteger tu piel del sol de manera efectiva y natural con nuestros productos.",
        "content" => "La protección solar es esencial durante todo el año, no solo en verano. Los protectores solares naturales utilizan filtros físicos como el óxido de zinc o el dióxido de titanio, que crean una barrera en la superficie de la piel que refleja los rayos UV. A diferencia de los filtros químicos, estos actúan inmediatamente tras su aplicación y suelen ser más seguros para pieles sensibles. Para una protección óptima, aplica generosamente el protector solar 15-30 minutos antes de la exposición y reaplica cada 2 horas o después de nadar o sudar. Complementa la protección con sombreros, gafas de sol y ropa adecuada. Recuerda que incluso los protectores solares naturales deben usarse correctamente para ser efectivos.",
        "image" => "/images/sunscreen-use.png", // Asegúrate de que esta imagen exista en /images/
        "category" => "Protección Solar",
        "date" => "15/06/2023",
        "author" => "Dr. Miguel Sánchez",
    ],
    [
        "id" => 4,
        "title" => "Cómo Elegir el Desodorante Natural Adecuado",
        "excerpt" => "Guía para seleccionar el desodorante natural que mejor se adapte a tus necesidades y estilo de vida.",
        "content" => "Los desodorantes naturales funcionan de manera diferente a los antitranspirantes convencionales. En lugar de bloquear los poros con sales de aluminio, utilizan ingredientes como el bicarbonato de sodio, arcillas, almidones y aceites esenciales para neutralizar el olor y absorber la humedad. Al elegir un desodorante natural, considera tu tipo de piel: si es sensible, busca opciones sin bicarbonato. Ten en cuenta tu nivel de actividad física y elige fórmulas más potentes si haces mucho ejercicio. Puede haber un período de adaptación de 2-4 semanas al cambiar de un antitranspirante convencional a un desodorante natural, durante el cual tu cuerpo elimina toxinas acumuladas. Si experimentas irritación, prueba diferentes fórmulas hasta encontrar la adecuada para ti.",
        "image" => "/images/lip-balm.png", // Asegúrate de que esta imagen exista en /images/
        "category" => "Productos Naturales",
        "date" => "03/07/2023",
        "author" => "Ana López",
    ],
];

$categories = [
    "Todos",
    "Cuidado Facial",
    "Productos Naturales",
    "Protección Solar",
    "Aromaterapia",
    "Cuidado Capilar",
    "Nutrición",
];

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
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consejos y Recomendaciones - QUIESSERE</title>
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
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* --- INICIO DE ESTILOS PARA CHATBOTS (duplicados en cada página) --- */
        .chatbot-container-left {
            position: fixed;
            bottom: 20px;
            left: 20px;
            width: 300px;
            height: 400px;
            z-index: 1000;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease-in-out;
            transform: translateY(100%);
            opacity: 0;
            visibility: hidden;
        }

        .chatbot-container-left.is-open {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
        }

        .chatbot-bubble-left {
            position: fixed;
            bottom: 20px;
            left: 20px;
            width: 60px;
            height: 60px;
            background-color: #606c38;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 1001;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease-in-out;
            font-size: 24px;
            font-weight: bold;
        }

        .chatbot-bubble-left:hover {
            background-color: #4a542c;
            transform: scale(1.05);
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
            <section class="bg-[#69aba1]/10 py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="flex flex-col items-center justify-center space-y-4 text-center">
                        <div class="space-y-2">
                            <h1 class="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl md:text-5xl">
                                Consejos y Recomendaciones
                            </h1>
                            <p class="max-w-[900px] text-gray-700 md:text-xl">
                                Aprende a cuidar tu piel y tu bienestar de forma natural con nuestros consejos, guías y recomendaciones
                                de expertos.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div id="article-tabs-list" class="mb-8 flex w-full flex-wrap justify-start gap-2 rounded-md bg-muted p-1 text-muted-foreground">
                        <?php foreach ($categories as $category): ?>
                            <button class="tab-button inline-flex items-center justify-center whitespace-nowrap rounded-sm px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 <?php echo ($category === 'Todos') ? 'bg-[#69aba1] text-white' : 'data-[state=active]:bg-background data-[state=active]:text-foreground data-[state=active]:shadow-sm'; ?>" data-filter="<?php echo htmlspecialchars($category); ?>">
                                <?php echo htmlspecialchars($category); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    
                    <div id="article-grid" class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        <?php
                        foreach ($articles as $article) {
                            echo '
                            <div class="article-card overflow-hidden border-[#b0cccb] rounded-lg shadow-sm bg-white" data-category="' . htmlspecialchars($article['category']) . '">
                                <div class="relative">
                                    <img
                                        src="' . htmlspecialchars($article['image']) . '"
                                        alt="' . htmlspecialchars($article['title']) . '"
                                        width="500"
                                        height="300"
                                        class="h-[200px] w-full object-cover transition-transform hover:scale-105 rounded-t-lg"
                                        onerror="this.onerror=null;this.src=\'https://placehold.co/500x300/cccccc/333333?text=Artículo\';"
                                    />
                                </div>
                                <div class="p-6">
                                    <div class="mb-2 flex items-center justify-between">
                                        <span class="text-sm text-[#69aba1]">' . htmlspecialchars($article['category']) . '</span>
                                        <span class="text-sm text-gray-500">' . htmlspecialchars($article['date']) . '</span>
                                    </div>
                                    <h3 class="mb-2 text-xl font-bold text-[#69aba1]">' . htmlspecialchars($article['title']) . '</h3>
                                    <p class="mb-4 text-sm text-gray-700 line-clamp-3">' . htmlspecialchars($article['excerpt']) . '</p>
                                    <div class="mt-4 flex items-center justify-between">
                                        <span class="text-sm text-gray-500">Por: ' . htmlspecialchars($article['author']) . '</span>
                                        <a href="/consejo-detalle.php?id=' . htmlspecialchars($article['id']) . '" class="inline-flex items-center text-[#69aba1] hover:underline">
                                            Leer más
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-1 h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                        </a>
                                    </div>
                                </div>
                            </div>';
                        }
                        ?>
                    </div>
                </div>
            </section>

            <section class="bg-[#e2ccc6]/10 py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="grid gap-6 lg:grid-cols-2 lg:gap-12">
                        <div class="flex items-center justify-center">
                            <img
                                src="/images/healthy-breakfast.png"
                                alt="Consejos de alimentación saludable"
                                width="500"
                                height="500"
                                class="rounded-lg object-cover"
                                onerror="this.onerror=null;this.src=\'https://placehold.co/500x500/cccccc/333333?text=Imagen\';"
                            />
                        </div>
                        <div class="flex flex-col justify-center space-y-4">
                            <div class="space-y-2">
                                <h2 class="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                                    Nuestro Compromiso con la Educación
                                </h2>
                                <p class="max-w-[600px] text-gray-700 md:text-xl">
                                    Creemos que un consumidor informado toma mejores decisiones para su salud y bienestar. Por eso, nos
                                    comprometemos a compartir conocimientos sobre ingredientes, procesos y beneficios de los productos
                                    naturales.
                                </p>
                                <p class="max-w-[600px] text-gray-700 md:text-xl">
                                    Todos nuestros artículos son redactados por expertos en dermatología, cosmética natural y bienestar, y
                                    están respaldados por investigaciones científicas actualizadas.
                                </p>
                            </div>
                            <div>
                                <a href="/contacto.php" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-[#69aba1] hover:bg-[#69aba1]/90 h-10 px-4 py-2 text-white">
                                    Solicitar un Tema
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-2 h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </a>
                            </div>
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
                                Respuestas a las dudas más comunes sobre el cuidado natural de la piel y el uso de productos
                                artesanales.
                            </p>
                        </div>
                    </div>
                    <div class="mt-12 grid gap-6 md:grid-cols-2 lg:gap-12">
                        <div class="border-[#b0cccb] rounded-lg shadow-sm bg-white">
                            <div class="p-6">
                                <h3 class="mb-2 text-xl font-bold text-[#606c38]">
                                    ¿Por qué debería cambiar a productos naturales?
                                </h3>
                                <p class="text-gray-700">
                                    Los productos naturales están libres de químicos potencialmente dañinos como parabenos, ftalatos y
                                    sulfatos, que pueden irritar la piel y alterar el sistema hormonal. Además, son más respetuosos con el
                                    medio ambiente tanto en su producción como en su disposición final.
                                </p>
                            </div>
                        </div>
                        <div class="border-[#b0cccb] rounded-lg shadow-sm bg-white">
                            <div class="p-6">
                                <h3 class="mb-2 text-xl font-bold text-[#606c38]">¿Los productos naturales son efectivos?</h3>
                                <p class="text-gray-700">
                                    Sí, los ingredientes naturales han sido utilizados durante siglos por sus propiedades beneficiosas.
                                    Muchos activos naturales como el ácido salicílico del sauce, la vitamina C de los cítricos o los
                                    antioxidantes del té verde tienen eficacia comprobada científicamente.
                                </p>
                            </div>
                        </div>
                        <div class="border-[#b0cccb] rounded-lg shadow-sm bg-white">
                            <div class="p-6">
                                <h3 class="mb-2 text-xl font-bold text-[#606c38]">
                                    ¿Cómo sé qué productos son adecuados para mi tipo de piel?
                                </h3>
                                <p class="text-gray-700">
                                    Para pieles secas, busca ingredientes hidratantes como aceites vegetales, manteca de karité o ácido
                                    hialurónico. Para pieles grasas, ingredientes como arcilla, árbol de té o ácido salicílico. Para
                                    pieles sensibles, caléndula, avena o aloe vera. Si tienes dudas, contáctanos para una recomendación
                                    personalizada.
                                </p>
                            </div>
                        </div>
                        <div class="border-[#b0cccb] rounded-lg shadow-sm bg-white">
                            <div class="p-6">
                                <h3 class="mb-2 text-xl font-bold text-[#606c38]">¿Cuánto tiempo tardaré en ver resultados?</h3>
                                <p class="text-gray-700">
                                    Los resultados varían según el producto y la condición de la piel. Algunos beneficios como la
                                    hidratación son inmediatos, mientras que otros como la reducción de manchas o mejora de la textura
                                    pueden tomar de 4 a 8 semanas, que es el tiempo que tarda la piel en renovarse completamente.
                                </p>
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

            // --- Lógica para el filtrado de artículos ---
            const articleTabsList = document.getElementById('article-tabs-list');
            const articleCards = document.querySelectorAll('.article-card'); // Selecciona todas las tarjetas de artículo

            if (articleTabsList) {
                articleTabsList.addEventListener('click', function(event) {
                    const clickedButton = event.target.closest('.tab-button'); // Encuentra el botón de pestaña clicado
                    if (!clickedButton) return; // Si no se hizo clic en un botón de pestaña, salir

                    // Remueve la clase activa de todos los botones
                    document.querySelectorAll('.tab-button').forEach(button => {
                        button.classList.remove('bg-[#69aba1]', 'text-white'); // Ajusta el color de fondo para esta página
                        button.classList.add('data-[state=active]:bg-background', 'data-[state=active]:text-foreground', 'data-[state=active]:shadow-sm');
                    });

                    // Añade la clase activa al botón clicado
                    clickedButton.classList.add('bg-[#69aba1]', 'text-white'); // Ajusta el color de fondo para esta página
                    clickedButton.classList.remove('data-[state=active]:bg-background', 'data-[state=active]:text-foreground', 'data-[state=active]:shadow-sm');

                    const filterCategory = clickedButton.dataset.filter; // Obtiene la categoría a filtrar

                    articleCards.forEach(card => {
                        const cardCategory = card.dataset.category;
                        if (filterCategory === 'Todos' || cardCategory === filterCategory) {
                            card.style.display = 'block'; // Muestra la tarjeta
                        } else {
                            card.style.display = 'none'; // Oculta la tarjeta
                        }
                    });
                });

                // Activar la pestaña "Todos" por defecto al cargar la página
                const defaultTab = articleTabsList.querySelector('.tab-button[data-filter="Todos"]');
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
