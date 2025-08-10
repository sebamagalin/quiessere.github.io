<?php
// recomendaciones.php - Página de Recomendaciones de QUIESSERE en HTML/PHP

// --- Datos de Testimonios (simulando datos de una base de datos o API) ---
$testimonials = [
    [
        "id" => 1,
        "name" => "María González",
        "testimonial" => "Los productos han transformado mi piel. El jabón de lavanda es increíble y el desodorante natural funciona mejor que cualquier marca comercial que he probado. Después de años buscando productos naturales que realmente funcionen, por fin encontré esta marca y no puedo estar más feliz con los resultados.",
        "image" => "https://i.pinimg.com/736x/7d/81/27/7d81271e2d8f550eb6b118afb49ea299.jpg",
        "rating" => 5,
        "product" => "Jabón de Lavanda y Desodorante de Coco",
        "date" => "15/04/2023",
    ],
    [
        "id" => 2,
        "name" => "Carlos Rodríguez",
        "testimonial" => "Después de probar el protector solar sólido, no volveré a usar otro. Protege perfectamente y no deja residuos blancos. Lo he usado durante mis vacaciones en la playa y mi piel quedó protegida todo el día. Además, me encanta que sea respetuoso con el medio ambiente y los arrecifes de coral.",
        "image" => "https://i.pinimg.com/736x/53/4a/c2/534ac22af2e5cbbf6c01a4b3c74b42dc.jpg",
        "rating" => 5,
        "product" => "Protector Solar SPF 30",
        "date" => "22/06/2023",
    ],
    [
        "id" => 3,
        "name" => "Laura Martínez",
        "testimonial" => "El tratamiento facial fue una experiencia increíble. Mi piel nunca se había sentido tan suave y radiante. Los productos son simplemente maravillosos. La terapeuta fue muy profesional y me explicó cada paso del tratamiento. Definitivamente volveré para probar más tratamientos.",
        "image" => "https://i.pinimg.com/736x/0b/c0/ba/0bc0ba0d78f7c192eafe048ba9242d0c.jpg",
        "rating" => 4,
        "product" => "Tratamiento Facial Hidratante",
        "date" => "10/05/2023",
    ],
    [
        "id" => 4,
        "name" => "Javier Sánchez",
        "testimonial" => "Como hombre, nunca había prestado mucha atención a los productos para el cuidado de la piel, pero estos jabones artesanales me han convertido. Mi piel se siente mucho mejor y el aroma es muy agradable sin ser abrumador. Ahora toda mi familia los usa.",
        "image" => "https://i.pinimg.com/736x/60/12/ef/6012ef01f520039df32f09d8382fe5b3.jpg",
        "rating" => 5,
        "product" => "Jabón de Carbón Activado",
        "date" => "03/07/2023",
    ],
    [
        "id" => 5,
        "name" => "Ana López",
        "testimonial" => "El bálsamo labial de miel es el mejor que he probado. Mis labios estaban muy agrietados debido al clima seco y después de solo unos días de uso, están completamente recuperados. Lo llevo siempre en mi bolso y lo recomiendo a todas mis amigas.",
        "image" => "https://i.pinimg.com/736x/aa/82/1a/aa821a48a1b885cb6bd4aa7d034eb75e.jpg",
        "rating" => 5,
        "product" => "Bálsamo Labial de Miel",
        "date" => "18/03/2023",
    ],
    [
        "id" => 6,
        "name" => "Nathaly Rojas",
        "testimonial" => "La exfoliación corporal dejó mi piel increíblemente suave. Los ingredientes naturales tienen un aroma delicioso y no irritaron mi piel sensible. El ambiente del spa es muy relajante y el personal es amable y profesional. Una experiencia de lujo con productos naturales.",
        "image" => "https://i.pinimg.com/736x/03/35/10/0335101ecdbe52b96758ff2852a6a89b.jpg",
        "rating" => 5,
        "product" => "Exfoliación Corporal",
        "date" => "29/05/2023",
    ],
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
    $html .= '<div class="mt-2 text-sm text-gray-500">';
    $html .= '<span>Producto: ' . htmlspecialchars($testimonial['product']) . '</span>';
    $html .= '<span class="mx-2">•</span>';
    $html .= '<span>Fecha: ' . htmlspecialchars($testimonial['date']) . '</span>';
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
    <title>Recomendaciones - QUIESSERE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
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
                    <img src="/images/logo.png" alt="QUIESSERE Logo" width="150" height="50" class="hidden md:block" />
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
            <section class="bg-[#abb8a8]/30 py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="flex flex-col items-center justify-center space-y-4 text-center">
                        <div class="space-y-2">
                            <h1 class="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl md:text-5xl">
                                Recomendaciones de Nuestros Clientes
                            </h1>
                            <p class="max-w-[900px] text-gray-700 md:text-xl">
                                Descubre lo que nuestros clientes opinan sobre nuestros productos y tratamientos naturales para el
                                cuidado de la piel.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        <?php foreach ($testimonials as $testimonial): ?>
                            <?php echo renderTestimonialCard($testimonial); ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <section class="bg-[#b0cccb]/10 py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="grid gap-6 lg:grid-cols-2 lg:gap-12">
                        <div class="flex flex-col justify-center space-y-4">
                            <div class="space-y-2">
                                <h2 class="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                                    Lo Que Nos Hace Diferentes
                                </h2>
                                <p class="max-w-[600px] text-gray-700 md:text-xl">
                                    Nuestro compromiso con la calidad, la naturaleza y el bienestar de nuestros clientes nos distingue en
                                    el mercado de productos para el cuidado personal.
                                </p>
                            </div>
                            <ul class="space-y-2">
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#69aba1]"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><path d="m9 12 2 2 4-4"/></svg>
                                    <span>Productos elaborados a mano en pequeños lotes</span>
                                </li>
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#69aba1]"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><path d="m9 12 2 2 4-4"/></svg>
                                    <span>Ingredientes 100% naturales y orgánicos</span>
                                </li>
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#69aba1]"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><path d="m9 12 2 2 4-4"/></svg>
                                    <span>Envases biodegradables o reutilizables</span>
                                </li>
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#69aba1]"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><path d="m9 12 2 2 4-4"/></svg>
                                    <span>Productos libres de crueldad animal</span>
                                </li>
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-5 w-5 text-[#69aba1]"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><path d="m9 12 2 2 4-4"/></svg>
                                    <span>Atención personalizada y asesoramiento experto</span>
                                </li>
                            </ul>
                        </div>
                        <div class="flex items-center justify-center">
                            <img
                                src="/images/diferencia-quiessere.png"
                                alt="Productos naturales para el cuidado de la piel"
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
                            <h2 class="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                                Comparte Tu Experiencia
                            </h2>
                            <p class="max-w-[900px] text-gray-700 md:text-xl">
                                Nos encantaría conocer tu opinión sobre nuestros productos y tratamientos. Tu feedback nos ayuda a
                                mejorar y a seguir creando productos que ames.
                            </p>
                        </div>
                        <div class="w-full max-w-md space-y-2">
                            <a href="/contacto.php" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-[#69aba1] hover:bg-[#69aba1]/90 h-10 px-4 py-2 text-white w-full">
                                Dejar una Reseña
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-2 h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-[#e2ccc6]/10 py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="flex flex-col items-center justify-center space-y-4 text-center">
                        <div class="space-y-2">
                            <h2 class="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                                Nuestros Productos Más Valorados
                            </h2>
                            <p class="max-w-[900px] text-gray-700 md:text-xl">
                                Descubre los productos que nuestros clientes aman y que han recibido las mejores reseñas.
                            </p>
                        </div>
                    </div>
                    <div class="mt-12 grid gap-6 md:grid-cols-3">
                        <div class="border-[#b0cccb] rounded-lg shadow-sm bg-white">
                            <div class="p-6">
                                <div class="mb-4 flex justify-between">
                                    <h3 class="text-xl font-bold text-[#69aba1]">Jabón de Carbón Activado</h3>
                                    <div class="flex"><?php echo renderStars(5); ?></div>
                                </div>
                                <div class="mb-4 flex justify-center">
                                    <img src="/images/charcoal-soap.png" alt="Jabón de Carbón Activado" width="200" height="150" class="rounded-md object-cover" onerror="this.onerror=null;this.src=\'https://placehold.co/200x150/cccccc/333333?text=Producto\';" />
                                </div>
                                <p class="text-gray-700">
                                    "Este jabón ha transformado mi rutina de limpieza. Mi piel se siente purificada y el carbón activado
                                    ayuda a eliminar impurezas de forma efectiva."
                                </p>
                                <div class="mt-4 text-right text-sm text-gray-500">- Javier S.</div>
                                <div class="mt-4">
                                    <a href="/productos.php" class="inline-flex items-center text-[#69aba1] hover:underline">
                                        Ver Producto
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-1 h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="border-[#b0cccb] rounded-lg shadow-sm bg-white">
                            <div class="p-6">
                                <div class="mb-4 flex justify-between">
                                    <h3 class="text-xl font-bold text-[#69aba1]">Desodorante Natural</h3>
                                    <div class="flex"><?php echo renderStars(5); ?></div>
                                </div>
                                <div class="mb-4 flex justify-center">
                                    <img src="/images/deodorant-white.png" alt="Desodorante Natural" width="200" height="150" class="rounded-md object-cover" onerror="this.onerror=null;this.src=\'https://placehold.co/200x150/cccccc/333333?text=Producto\';" />
                                </div>
                                <p class="text-gray-700">
                                    "Por fin un desodorante natural que realmente funciona. No irrita mi piel sensible y la protección
                                    dura todo el día."
                                </p>
                                <div class="mt-4 text-right text-sm text-gray-500">- María G.</div>
                                <div class="mt-4">
                                    <a href="/productos.php" class="inline-flex items-center text-[#69aba1] hover:underline">
                                        Ver Producto
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-1 h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="border-[#b0cccb] rounded-lg shadow-sm bg-white">
                            <div class="p-6">
                                <div class="mb-4 flex justify-between">
                                    <h3 class="text-xl font-bold text-[#69aba1]">Jabones Artesanales</h3>
                                    <div class="flex"><?php echo renderStars(5); ?></div>
                                </div>
                                <div class="mb-4 flex justify-center">
                                    <img src="/images/soap-stack.png" alt="Jabones Artesanales" width="200" height="150" class="rounded-md object-cover" onerror="this.onerror=null;this.src=\'https://placehold.co/200x150/cccccc/333333?text=Producto\';" />
                                </div>
                                <p class="text-gray-700">
                                    "La variedad de jabones es increíble y cada uno tiene propiedades únicas. Mi piel nunca se había
                                    sentido tan suave y nutrida."
                                </p>
                                <div class="mt-4 text-right text-sm text-gray-500">- Ana L.</div>
                                <div class="mt-4">
                                    <a href="/productos.php" class="inline-flex items-center text-[#69aba1] hover:underline">
                                        Ver Producto
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-1 h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="grid gap-6 lg:grid-cols-2 lg:gap-12">
                        <div class="flex items-center justify-center">
                            <img
                                src="/images/proceso-artesanal.png"
                                alt="Exhibición de productos artesanales"
                                width="500"
                                height="500"
                                class="rounded-lg object-cover"
                                onerror="this.onerror=null;this.src=\'https://placehold.co/500x500/cccccc/333333?text=Imagen\';"
                            />
                        </div>
                        <div class="flex flex-col justify-center space-y-4">
                            <div class="space-y-2">
                                <h2 class="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                                    Nuestro Proceso Artesanal
                                </h2>
                                <p class="max-w-[600px] text-gray-700 md:text-xl">
                                    Cada producto QUIESSERE es elaborado a mano con ingredientes cuidadosamente seleccionados. Nuestro
                                    proceso artesanal garantiza la máxima calidad y el respeto por el medio ambiente.
                                </p>
                                <p class="max-w-[600px] text-gray-700 md:text-xl">
                                    Utilizamos técnicas tradicionales combinadas con conocimientos modernos para crear productos que no
                                    solo cuidan tu piel, sino que también te invitan a una pausa consciente en tu rutina diaria.
                                </p>
                            </div>
                            <div>
                                <a href="/productos.php" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-[#69aba1] hover:bg-[#69aba1]/90 h-10 px-4 py-2 text-white">
                                    Descubrir Nuestros Productos
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-2 h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </a>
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
                            <img src="/images/logo.png" alt="QUIESSERE Logo" width="150" height="50" />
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.querySelector('header .md\\:hidden button');
            if (mobileMenuButton) {
                mobileMenuButton.addEventListener('click', function() {
                    alert('El menú móvil se abriría aquí. Necesita JavaScript adicional para la interactividad.');
                });
            }
        });
    </script>
</body>
</html>
