import Image from "next/image"
import Link from "next/link"
import { ArrowRight, Star } from "lucide-react"

import { Button } from "@/components/ui/button"
import { Card, CardContent } from "@/components/ui/card"
import ProductCard from "@/components/product-card"
import TestimonialCard from "@/components/testimonial-card"

export default function Home() {
  const featuredProducts = [
    {
      id: 1,
      name: "QUIESSERE Vellum",
      description:
        "Tu Aroma, Nuestra Base. Un jabón corporal neutro que limpia suavemente, nutriendo la piel sin interferir con tu fragancia personal.",
      price: 120,
      image: "/images/jabonavena.png", // Updated image reference
      rating: 4.8,
      reviews: 124,
      category: "Jabones",
      isPopular: true,
    },
    {
      id: 2,
      name: "QUIESSERE Lūmen Anti-Acné",
      description:
        "Claridad para tu Rostro. Formulado para pieles grasas con tendencia al acné, purifica profundamente y controla el sebo.",
      price: 150,
      image: "/images/jaboncarbon2.png",
      rating: 4.7,
      reviews: 98,
      category: "Jabones",
      isPopular: true,
    },
    {
      id: 3,
      name: "QUIESSERE Sol Sereno",
      description: "Protector solar mineral SPF 30 para uso diario, efectivo y respetuoso con el planeta.",
      price: 180,
      image: "/images/bloqueador1.png", // Updated image reference
      rating: 4.9,
      reviews: 76,
      category: "Protección Solar",
      isPopular: true,
    },
    {
      id: 4,
      name: "QUIESSERE Labios Serenos",
      description: "Bálsamo labial hidratante que repara y nutre intensamente tus labios con ingredientes naturales.",
      price: 90,
      image: "/images/balsamolabios.png", // Updated image reference
      rating: 4.6,
      reviews: 152,
      category: "Bálsamos",
      isPopular: true,
    },
  ]

  return (
    <main className="flex-1">
      {/* Hero Section */}
      <section className="relative bg-[#b0cccb]/30 py-20 md:py-32">
        <div className="container px-4 md:px-6">
          <div className="grid gap-6 lg:grid-cols-2 lg:gap-12 xl:grid-cols-2">
            <div className="flex flex-col justify-center space-y-4">
              <div className="space-y-2">
                <h1 className="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-5xl xl:text-6xl">
                  Una pausa con propósito
                </h1>
                <p className="max-w-[600px] text-gray-700 md:text-xl">
                  Descubre QUIESSERE, donde la tranquilidad (quies en latín) se une al ser (essere en italiano). Nuestra
                  filosofía se centra en el cuidado personal consciente, invitándote a pausar y reconectar con lo
                  esencial.
                </p>
              </div>
              <div className="flex flex-col gap-2 min-[400px]:flex-row">
                <Link href="/productos">
                  <Button className="bg-[#69aba1] hover:bg-[#69aba1]/90">
                    Ver Productos
                    <ArrowRight className="ml-2 h-4 w-4" />
                  </Button>
                </Link>
                <Link href="/tratamientos">
                  <Button variant="outline" className="border-[#69aba1] text-[#69aba1] bg-transparent">
                    Tratamientos Faciales
                  </Button>
                </Link>
              </div>
            </div>
            <div className="flex items-center justify-center">
              <Image
                src="/images/hero-principal.jpg"
                alt="Mujer serena rodeada de plantas naturales representando la filosofía QUIESSERE"
                width={500}
                height={500}
                className="rounded-lg object-cover"
              />
            </div>
          </div>
        </div>
      </section>

      {/* About Section */}
      <section className="bg-white py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="flex flex-col items-center justify-center space-y-4 text-center">
            <div className="space-y-2">
              <h2 className="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">Nuestra Filosofía</h2>
              <p className="max-w-[900px] text-gray-700 md:text-xl">
                No venimos a apresurarte. Venimos a recordarte que ser... también es pausar. Cuidar tu piel no es
                rutina. Es una forma de estar presente. Aquí, lo esencial tiene sentido. La calma tiene forma. El
                cuidado tiene propósito. La belleza de ser en calma.
              </p>
            </div>
          </div>
          <div className="mt-12 grid gap-8 md:grid-cols-3">
            <Card className="border-[#e2ccc6] bg-[#e2ccc6]/10">
              <CardContent className="p-6">
                <div className="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#e2ccc6]">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    strokeWidth="2"
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    className="h-6 w-6 text-white"
                  >
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                  </svg>
                </div>
                <h3 className="text-xl font-bold text-[#69aba1]">100% Natural</h3>
                <p className="text-gray-700">
                  Utilizamos únicamente ingredientes naturales y orgánicos en todas nuestras formulaciones.
                </p>
              </CardContent>
            </Card>
            <Card className="border-[#abb8a8] bg-[#abb8a8]/10">
              <CardContent className="p-6">
                <div className="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#abb8a8]">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    strokeWidth="2"
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    className="h-6 w-6 text-white"
                  >
                    <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z" />
                    <line x1="7" y1="7" x2="7.01" y2="7" />
                  </svg>
                </div>
                <h3 className="text-xl font-bold text-[#69aba1]">Libre de Crueldad</h3>
                <p className="text-gray-700">
                  Nunca probamos nuestros productos en animales y nos comprometemos con prácticas éticas.
                </p>
              </CardContent>
            </Card>
            <Card className="border-[#b0cccb] bg-[#b0cccb]/10">
              <CardContent className="p-6">
                <div className="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#b0cccb]">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    strokeWidth="2"
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    className="h-6 w-6 text-white"
                  >
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                  </svg>
                </div>
                <h3 className="text-xl font-bold text-[#69aba1]">Sostenible</h3>
                <p className="text-gray-700">
                  Nuestros envases son biodegradables o reutilizables, minimizando nuestro impacto ambiental.
                </p>
              </CardContent>
            </Card>
          </div>
        </div>
      </section>

      {/* Popular Products Section */}
      <section className="bg-[#abb8a8]/10 py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="flex flex-col items-center justify-center space-y-4 text-center">
            <div className="space-y-2">
              <h2 className="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">Productos Populares</h2>
              <p className="max-w-[900px] text-gray-700 md:text-xl">
                Descubre nuestros productos más vendidos, elaborados con ingredientes naturales de la más alta calidad.
              </p>
            </div>
          </div>
          <div className="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            {featuredProducts.map((product) => (
              <ProductCard key={product.id} product={product} />
            ))}
          </div>
          <div className="mt-12 flex justify-center">
            <Link href="/productos">
              <Button className="bg-[#69aba1] hover:bg-[#69aba1]/90">
                Ver Todos los Productos
                <ArrowRight className="ml-2 h-4 w-4" />
              </Button>
            </Link>
          </div>
        </div>
      </section>

      {/* Treatments Section */}
      <section className="bg-white py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="grid gap-6 lg:grid-cols-2 lg:gap-12">
            <div className="flex items-center justify-center">
              <Image
                src="/images/womanspa.png"
                alt="Tratamientos faciales naturales"
                width={500}
                height={500}
                className="rounded-lg object-cover"
              />
            </div>
            <div className="flex flex-col justify-center space-y-4">
              <div className="space-y-2">
                <h2 className="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                  Rituales Faciales Naturales
                </h2>
                <p className="max-w-[600px] text-gray-700 md:text-xl">
                  Descubre el poder de la naturaleza para revitalizar y embellecer tu piel. Hemos diseñado una exclusiva
                  colección de rituales faciales inspirados en la sabiduría ancestral, utilizando únicamente
                  ingredientes puros.
                </p>
              </div>
              <ul className="space-y-2">
                <li className="flex items-center">
                  <Star className="mr-2 h-5 w-5 text-[#e2ccc6]" />
                  <span>Ritual Purificante "Esencia Amazónica"</span>
                </li>
                <li className="flex items-center">
                  <Star className="mr-2 h-5 w-5 text-[#e2ccc6]" />
                  <span>Ritual Revitalizante "Elixir del Café y Cacao"</span>
                </li>
                <li className="flex items-center">
                  <Star className="mr-2 h-5 w-5 text-[#e2ccc6]" />
                  <span>Ritual Calmante "Nido de Sábila y Manzanilla"</span>
                </li>
                <li className="flex items-center">
                  <Star className="mr-2 h-5 w-5 text-[#e2ccc6]" />
                  <span>Ritual Antiedad "Juventud de Orquídeas y Pitahaya"</span>
                </li>
                <li className="flex items-center">
                  <Star className="mr-2 h-5 w-5 text-[#e2ccc6]" />
                  <span>Ritual Iluminador "Resplandor Tropical"</span>
                </li>
              </ul>
              <div>
                <Link href="/tratamientos">
                  <Button className="bg-[#69aba1] hover:bg-[#69aba1]/90">
                    Conoce Nuestros Tratamientos
                    <ArrowRight className="ml-2 h-4 w-4" />
                  </Button>
                </Link>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Testimonials Section */}
      <section className="bg-[#e2ccc6]/10 py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="flex flex-col items-center justify-center space-y-4 text-center">
            <div className="space-y-2">
              <h2 className="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                Lo Que Dicen Nuestros Clientes
              </h2>
              <p className="max-w-[900px] text-gray-700 md:text-xl">
                Descubre por qué nuestros clientes aman nuestros productos naturales para el cuidado de la piel.
              </p>
            </div>
          </div>
          <div className="mt-12 grid gap-6 md:grid-cols-3">
            <TestimonialCard
              name="María González"
              testimonial="Los productos han transformado mi piel. El jabón de lavanda es increíble y el desodorante natural funciona mejor que cualquier marca comercial que he probado."
              image="/images/woman1.png"
              rating={5}
            />
            <TestimonialCard
              name="Carlos Rodríguez"
              testimonial="Después de probar el protector solar sólido, no volveré a usar otro. Protege perfectamente y no deja residuos blancos. ¡Totalmente recomendado!"
              image="/images/hombre2.png"
              rating={5}
            />
            <TestimonialCard
              name="Javier Sánchez"
              testimonial="Como hombre, nunca había prestado mucha atención a los productos para el cuidado de la piel, pero estos jabones artesanales me han convertido. Mi piel se siente mucho mejor."
              image="/images/hombre1.png"
              rating={4}
            />
          </div>
          <div className="mt-12 flex justify-center">
            <Link href="/recomendaciones">
              <Button variant="outline" className="border-[#69aba1] text-[#69aba1] bg-transparent">
                Ver Más Testimonios
                <ArrowRight className="ml-2 h-4 w-4" />
              </Button>
            </Link>
          </div>
        </div>
      </section>

      {/* Product Display Section */}
      <section className="bg-white py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="grid gap-6 lg:grid-cols-2 lg:gap-12">
            <div className="flex flex-col justify-center space-y-4">
              <div className="space-y-2">
                <h2 className="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                  Productos Artesanales
                </h2>
                <p className="max-w-[600px] text-gray-700 md:text-xl">
                  En QUIESSERE, cada producto es elaborado a mano en pequeños lotes, asegurando la máxima calidad y
                  atención al detalle. Nuestros jabones, desodorantes y bálsamos están cuidadosamente formulados para
                  nutrir tu piel mientras respetan el medio ambiente.
                </p>
                <p className="max-w-[600px] text-gray-700 md:text-xl">
                  Seleccionamos cuidadosamente cada ingrediente, priorizando su origen natural, sostenibilidad y
                  eficacia. Creemos que la belleza auténtica surge de la conexión con lo esencial.
                </p>
              </div>
              <div>
                <Link href="/productos">
                  <Button className="bg-[#69aba1] hover:bg-[#69aba1]/90">
                    Descubrir Nuestros Productos
                    <ArrowRight className="ml-2 h-4 w-4" />
                  </Button>
                </Link>
              </div>
            </div>
            <div className="flex items-center justify-center">
              <Image
                src="/images/stand2.png"
                alt="Exhibición de productos artesanales QUIESSERE"
                width={500}
                height={500}
                className="rounded-lg object-cover"
              />
            </div>
          </div>
        </div>
      </section>

      {/* Desodorantes Section */}
      <section className="bg-[#abb8a8]/10 py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="grid gap-6 lg:grid-cols-2 lg:gap-12">
            <div className="flex items-center justify-center">
              <div className="grid grid-cols-2 gap-4">
                <Image
                  src="/images/desodorante1.png"
                  alt="Desodorante natural QUIESSERE LIGNUM SÜBLA"
                  width={250}
                  height={300}
                  className="rounded-lg object-cover"
                />
                <Image
                  src="/images/desodorantepink.png"
                  alt="Desodorante natural QUIESSERE LIGNUM SÜBLA con ingredientes naturales"
                  width={250}
                  height={300}
                  className="rounded-lg object-cover"
                />
              </div>
            </div>
            <div className="flex flex-col justify-center space-y-4">
              <div className="space-y-2">
                <h2 className="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                  Desodorantes Naturales
                </h2>
                <p className="max-w-[600px] text-gray-700 md:text-xl">
                  Nuestros desodorantes naturales están formulados con ingredientes puros que neutralizan el olor sin
                  bloquear los poros ni alterar el equilibrio natural de tu piel.
                </p>
                <p className="max-w-[600px] text-gray-700 md:text-xl">
                  Libres de aluminio, parabenos y fragancias sintéticas, nuestros desodorantes ofrecen una protección
                  efectiva mientras cuidan tu salud y el planeta gracias a sus envases biodegradables.
                </p>
              </div>
              <ul className="space-y-2">
                <li className="flex items-center">
                  <Star className="mr-2 h-5 w-5 text-[#e2ccc6]" />
                  <span>Ingredientes 100% naturales</span>
                </li>
                <li className="flex items-center">
                  <Star className="mr-2 h-5 w-5 text-[#e2ccc6]" />
                  <span>Envases biodegradables</span>
                </li>
                <li className="flex items-center">
                  <Star className="mr-2 h-5 w-5 text-[#e2ccc6]" />
                  <span>Sin aluminio ni parabenos</span>
                </li>
                <li className="flex items-center">
                  <Star className="mr-2 h-5 w-5 text-[#e2ccc6]" />
                  <span>Protección duradera</span>
                </li>
              </ul>
              <div>
                <Link href="/productos">
                  <Button className="bg-[#69aba1] hover:bg-[#69aba1]/90">
                    Ver Desodorantes
                    <ArrowRight className="ml-2 h-4 w-4" />
                  </Button>
                </Link>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Artisan Process Section */}
      <section className="bg-white py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="grid gap-6 lg:grid-cols-2 lg:gap-12">
            <div className="flex items-center justify-center">
              <Image
                src="/images/hombretaller.png"
                alt="Proceso artesanal de elaboración de jabones QUIESSERE"
                width={500}
                height={500}
                className="rounded-lg object-cover"
              />
            </div>
            <div className="flex flex-col justify-center space-y-4">
              <div className="space-y-2">
                <h2 className="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">Proceso Artesanal</h2>
                <p className="max-w-[600px] text-gray-700 md:text-xl">
                  Cada producto QUIESSERE nace de un proceso artesanal cuidadoso, donde la tradición se encuentra con la
                  innovación. Nuestro maestro jabonero selecciona personalmente cada ingrediente, asegurando la máxima
                  calidad en cada lote.
                </p>
                <p className="max-w-[600px] text-gray-700 md:text-xl">
                  Utilizamos técnicas de saponificación en frío que preservan las propiedades naturales de los aceites y
                  mantecas, creando productos únicos que nutren tu piel mientras respetan el medio ambiente.
                </p>
              </div>
              <ul className="space-y-2">
                <li className="flex items-center">
                  <Star className="mr-2 h-5 w-5 text-[#e2ccc6]" />
                  <span>Elaboración en pequeños lotes</span>
                </li>
                <li className="flex items-center">
                  <Star className="mr-2 h-5 w-5 text-[#e2ccc6]" />
                  <span>Saponificación en frío tradicional</span>
                </li>
                <li className="flex items-center">
                  <Star className="mr-2 h-5 w-5 text-[#e2ccc6]" />
                  <span>Curado natural de 6 semanas</span>
                </li>
                <li className="flex items-center">
                  <Star className="mr-2 h-5 w-5 text-[#e2ccc6]" />
                  <span>Control de calidad artesanal</span>
                </li>
              </ul>
              <div>
                <Link href="/productos">
                  <Button className="bg-[#69aba1] hover:bg-[#69aba1]/90">
                    Conoce Nuestros Productos
                    <ArrowRight className="ml-2 h-4 w-4" />
                  </Button>
                </Link>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Tips Section Preview */}
      <section className="bg-[#e2ccc6]/10 py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="flex flex-col items-center justify-center space-y-4 text-center">
            <div className="space-y-2">
              <h2 className="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">Consejos de Belleza</h2>
              <p className="max-w-[900px] text-gray-700 md:text-xl">
                Aprende a cuidar tu piel de forma natural con nuestros consejos y recomendaciones.
              </p>
            </div>
          </div>
          <div className="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <Card className="border-[#b0cccb]">
              <CardContent className="p-6">
                <div className="mb-4 h-48 overflow-hidden rounded-md">
                  <Image
                    src="/images/womanfacewash.png"
                    alt="Rutina diaria para piel radiante"
                    width={400}
                    height={300}
                    className="h-full w-full object-cover"
                  />
                </div>
                <h3 className="mb-2 text-xl font-bold text-[#69aba1]">Rutina Diaria para Piel Radiante</h3>
                <p className="text-gray-700">
                  Descubre los pasos esenciales para mantener tu piel saludable y radiante usando productos naturales.
                </p>
                <Link href="/consejos" className="mt-4 inline-flex items-center text-[#69aba1] hover:underline">
                  Leer más
                  <ArrowRight className="ml-1 h-4 w-4" />
                </Link>
              </CardContent>
            </Card>
            <Card className="border-[#b0cccb]">
              <CardContent className="p-6">
                <div className="mb-4 h-48 overflow-hidden rounded-md">
                  <Image
                    src="/images/jaboncalendula.png"
                    alt="Beneficios de los jabones artesanales"
                    width={400}
                    height={300}
                    className="h-full w-full object-cover"
                  />
                </div>
                <h3 className="mb-2 text-xl font-bold text-[#69aba1]">Beneficios de los Jabones Artesanales</h3>
                <p className="text-gray-700">
                  Conoce por qué los jabones artesanales son mejores para tu piel y para el medio ambiente.
                </p>
                <Link href="/consejos" className="mt-4 inline-flex items-center text-[#69aba1] hover:underline">
                  Leer más
                  <ArrowRight className="ml-1 h-4 w-4" />
                </Link>
              </CardContent>
            </Card>
            <Card className="border-[#b0cccb]">
              <CardContent className="p-6">
                <div className="mb-4 h-48 overflow-hidden rounded-md">
                  <Image
                    src="/images/fpsface1.png"
                    alt="Protección solar natural"
                    width={400}
                    height={300}
                    className="h-full w-full object-cover"
                  />
                </div>
                <h3 className="mb-2 text-xl font-bold text-[#69aba1]">Protección Solar Natural</h3>
                <p className="text-gray-700">
                  Aprende a proteger tu piel del sol de manera efectiva y natural con nuestros productos.
                </p>
                <Link href="/consejos" className="mt-4 inline-flex items-center text-[#69aba1] hover:underline">
                  Leer más
                  <ArrowRight className="ml-1 h-4 w-4" />
                </Link>
              </CardContent>
            </Card>
          </div>
        </div>
      </section>

      {/* Newsletter Section */}
      <section className="bg-[#69aba1]/10 py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="flex flex-col items-center justify-center space-y-4 text-center">
            <div className="space-y-2">
              <h2 className="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                Únete a Nuestra Comunidad
              </h2>
              <p className="max-w-[900px] text-gray-700 md:text-xl">
                Suscríbete a nuestro boletín para recibir consejos de belleza, ofertas exclusivas y novedades sobre
                nuestros productos.
              </p>
            </div>
            <div className="w-full max-w-md space-y-2">
              <form className="flex space-x-2">
                <input
                  className="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                  placeholder="Tu correo electrónico"
                  type="email"
                  required
                />
                <Button type="submit" className="bg-[#69aba1] hover:bg-[#69aba1]/90">
                  Suscribirse
                </Button>
              </form>
              <p className="text-xs text-gray-500">
                Al suscribirte, aceptas nuestra política de privacidad. No compartiremos tu información con terceros.
              </p>
            </div>
          </div>
        </div>
      </section>
    </main>
  )
}
