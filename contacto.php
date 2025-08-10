<?php
// contacto.php - Página de Contacto de QUIESSERE en HTML/PHP

// --- Funciones Auxiliares (duplicadas para auto-contención) ---
// Función para renderizar estrellas (no usada directamente aquí, pero incluida por consistencia)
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
    <title>Contacto - QUIESSERE</title>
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
            <section class="bg-[#b0cccb]/30 py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="flex flex-col items-center justify-center space-y-4 text-center">
                        <div class="space-y-2">
                            <h1 class="text-3xl font-bold tracking-tighter text-[#606c38] sm:text-4xl md:text-5xl">Contacto</h1>
                            <p class="max-w-[900px] text-gray-700 md:text-xl">
                                Estamos aquí para ayudarte. Ponte en contacto con nosotros para cualquier consulta, reserva o
                                información adicional.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="grid gap-10 lg:grid-cols-2 lg:gap-16">
                        <div class="rounded-lg border border-[#b0cccb] bg-white p-6 shadow-sm">
                            <div class="mb-6">
                                <h2 class="text-2xl font-bold tracking-tighter text-[#606c38]">Envíanos un Mensaje</h2>
                                <p class="mt-2 text-gray-700">
                                    Completa el formulario y nos pondremos en contacto contigo lo antes posible.
                                </p>
                            </div>
                            <form action="/submit_contact.php" method="POST" class="space-y-4">
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="space-y-2">
                                        <label for="nombre" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Nombre Completo</label>
                                        <input
                                            id="nombre"
                                            name="nombre"
                                            placeholder="Tu nombre"
                                            required
                                            class="flex h-10 w-full rounded-md border border-[#b0cccb] bg-background px-3 py-2 text-base ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#606c38] focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm"
                                        />
                                    </div>
                                    <div class="space-y-2">
                                        <label for="email" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Correo Electrónico</label>
                                        <input
                                            id="email"
                                            name="email"
                                            type="email"
                                            placeholder="tu@email.com"
                                            required
                                            class="flex h-10 w-full rounded-md border border-[#b0cccb] bg-background px-3 py-2 text-base ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#606c38] focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm"
                                        />
                                    </div>
                                </div>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="space-y-2">
                                        <label for="telefono" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Teléfono</label>
                                        <input
                                            id="telefono"
                                            name="telefono"
                                            type="tel"
                                            placeholder="Tu número de teléfono"
                                            class="flex h-10 w-full rounded-md border border-[#b0cccb] bg-background px-3 py-2 text-base ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#606c38] focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm"
                                        />
                                    </div>
                                    <div class="space-y-2">
                                        <label for="asunto" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Asunto</label>
                                        <input
                                            id="asunto"
                                            name="asunto"
                                            placeholder="Asunto de tu mensaje"
                                            required
                                            class="flex h-10 w-full rounded-md border border-[#b0cccb] bg-background px-3 py-2 text-base ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#606c38] focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm"
                                        />
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Tipo de Contacto</label>
                                    <div class="flex flex-col space-y-1 sm:flex-row sm:space-x-4 sm:space-y-0">
                                        <div class="flex items-center space-x-2">
                                            <input type="radio" id="consulta" name="tipoContacto" value="consulta" class="aspect-square h-4 w-4 rounded-full border border-[#b0cccb] text-[#606c38] ring-offset-background focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50" checked />
                                            <label for="consulta" class="font-normal text-sm leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Consulta General</label>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <input type="radio" id="reserva" name="tipoContacto" value="reserva" class="aspect-square h-4 w-4 rounded-full border border-[#b0cccb] text-[#606c38] ring-offset-background focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50" />
                                            <label for="reserva" class="font-normal text-sm leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Reserva de Tratamiento</label>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <input type="radio" id="pedido" name="tipoContacto" value="pedido" class="aspect-square h-4 w-4 rounded-full border border-[#b0cccb] text-[#606c38] ring-offset-background focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50" />
                                            <label for="pedido" class="font-normal text-sm leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Información de Pedido</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <label for="preferencia" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Preferencia de Contacto</label>
                                    <select id="preferencia" name="preferencia" class="flex h-10 w-full items-center justify-between rounded-md border border-[#b0cccb] bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-[#606c38] focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 [&>span]:line-clamp-1">
                                        <option value="">Selecciona tu preferencia</option>
                                        <option value="email">Correo Electrónico</option>
                                        <option value="telefono">Teléfono</option>
                                        <option value="whatsapp">WhatsApp</option>
                                    </select>
                                </div>
                                <div class="space-y-2">
                                    <label for="mensaje" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Mensaje</label>
                                    <textarea
                                        id="mensaje"
                                        name="mensaje"
                                        placeholder="Escribe tu mensaje aquí..."
                                        rows="5"
                                        required
                                        class="flex min-h-[80px] w-full rounded-md border border-[#b0cccb] bg-background px-3 py-2 text-base ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#606c38] focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm"
                                    ></textarea>
                                </div>
                                <button type="submit" class="w-full bg-[#606c38] hover:bg-[#606c38]/90 text-white py-2 px-4 rounded-md transition-colors inline-flex items-center justify-center gap-2">
                                    Enviar Mensaje
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </button>
                            </form>
                        </div>

                        <div class="space-y-8">
                            <div>
                                <h2 class="text-2xl font-bold tracking-tighter text-[#606c38]">Información de Contacto</h2>
                                <p class="mt-2 text-gray-700">
                                    Puedes contactarnos directamente a través de los siguientes medios o visitar nuestra tienda.
                                </p>
                            </div>

                            <div class="grid gap-6">
                                <div class="border-[#e2ccc6] rounded-lg shadow-sm bg-white overflow-hidden">
                                    <div class="relative h-48 w-full">
                                        <img src="/images/product-display.png" alt="Tienda QUIESSERE" class="object-cover w-full h-full" onerror="this.onerror=null;this.src=\'https://placehold.co/600x400/cccccc/333333?text=Imagen\';" />
                                    </div>
                                    <div class="p-6">
                                        <div class="flex items-start space-x-4">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-[#606c38]"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                            <div>
                                                <h3 class="font-bold text-[#606c38]">Dirección</h3>
                                                <p class="text-sm text-gray-700">Calle Principal 123</p>
                                                <p class="text-sm text-gray-700">Ciudad de México, México</p>
                                                <p class="mt-2 text-sm text-gray-700">
                                                    Horario: Lunes a Viernes 10:00 - 19:00, Sábados 10:00 - 14:00
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="grid gap-4 md:grid-cols-2">
                                    <div class="border-[#e2ccc6] rounded-lg shadow-sm bg-white">
                                        <div class="p-6">
                                            <div class="flex items-start space-x-4">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-[#606c38]"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                                <div>
                                                    <h3 class="font-bold text-[#606c38]">Correo Electrónico</h3>
                                                    <p class="text-sm text-gray-700">servicio@quiessere.com</p>
                                                    <p class="mt-1 text-xs text-gray-500">Respondemos en un plazo máximo de 24 horas.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="border-[#e2ccc6] rounded-lg shadow-sm bg-white">
                                        <div class="p-6">
                                            <div class="flex items-start space-x-4">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-[#606c38]"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.63A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                                <div>
                                                    <h3 class="font-bold text-[#606c38]">Teléfono y WhatsApp</h3>
                                                    <p class="text-sm text-gray-700">WhatsApp: 3128287624</p>
                                                    <p class="mt-1 text-xs text-gray-500">Disponible de Lunes a Viernes de 9:00 a 18:00</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="border-[#e2ccc6] rounded-lg shadow-sm bg-white">
                                    <div class="p-6">
                                        <div class="flex items-start space-x-4">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-[#606c38]"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                                            <div>
                                                <h3 class="font-bold text-[#606c38]">Redes Sociales</h3>
                                                <p class="text-sm text-gray-700">Instagram: @quiessere</p>
                                                <p class="text-sm text-gray-700">Sitio Web: quiessere.infinityfreeapp.com</p>
                                                <p class="mt-1 text-xs text-gray-500">
                                                    Síguenos para conocer nuestras novedades y promociones.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
