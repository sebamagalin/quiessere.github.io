import Image from "next/image"
import Link from "next/link"
import { ArrowRight, Star } from "lucide-react"

import { Button } from "@/components/ui/button"
import { Card, CardContent } from "@/components/ui/card"

export default function RecomendacionesPage() {
  const testimonials = [
    {
      id: 1,
      name: "María González",
      testimonial:
        "Los productos han transformado mi piel. El jabón de lavanda es increíble y el desodorante natural funciona mejor que cualquier marca comercial que he probado. Después de años buscando productos naturales que realmente funcionen, por fin encontré esta marca y no puedo estar más feliz con los resultados.",
      image: "/images/maria-gonzalez.jpg",
      rating: 5,
      product: "Jabón de Lavanda y Desodorante de Coco",
      date: "15/04/2025",
    },
    {
      id: 2,
      name: "Carlos Rodríguez",
      testimonial:
        "Después de probar el protector solar sólido, no volveré a usar otro. Protege perfectamente y no deja residuos blancos. Lo he usado durante mis vacaciones en la playa y mi piel quedó protegida todo el día. Además, me encanta que sea respetuoso con el medio ambiente y los arrecifes de coral.",
      image: "/images/carlos-rodriguez.jpg",
      rating: 5,
      product: "Protector Solar SPF 30",
      date: "22/06/2025",
    },
    {
      id: 3,
      name: "Laura Martínez",
      testimonial:
        "El tratamiento facial fue una experiencia increíble. Mi piel nunca se había sentido tan suave y radiante. Los productos son simplemente maravillosos. La terapeuta fue muy profesional y me explicó cada paso del tratamiento. Definitivamente volveré para probar más tratamientos.",
      image: "/images/laura-martinez.jpg",
      rating: 4,
      product: "Tratamiento Facial Hidratante",
      date: "10/05/2025",
    },
    {
      id: 4,
      name: "Javier Sánchez",
      testimonial:
        "Como hombre, nunca había prestado mucha atención a los productos para el cuidado de la piel, pero estos jabones artesanales me han convertido. Mi piel se siente mucho mejor y el aroma es muy agradable sin ser abrumador. Ahora toda mi familia los usa.",
      image: "/images/javier-sanchez.jpg",
      rating: 5,
      product: "Jabón de Carbón Activado",
      date: "03/07/2025",
    },
    {
      id: 5,
      name: "Ana López",
      testimonial:
        "El bálsamo labial de miel es el mejor que he probado. Mis labios estaban muy agrietados debido al clima seco y después de solo unos días de uso, están completamente recuperados. Lo llevo siempre en mi bolso y lo recomiendo a todas mis amigas.",
      image: "/images/ana-lopez.jpg",
      rating: 5,
      product: "Bálsamo Labial de Miel",
      date: "18/03/2025",
    },
    {
      id: 6,
      name: "Elena Torres",
      testimonial:
        "La exfoliación corporal dejó mi piel increíblemente suave. Los ingredientes naturales tienen un aroma delicioso y no irritaron mi piel sensible. El ambiente del spa es muy relajante y el personal es amable y profesional. Una experiencia de lujo con productos naturales.",
      image: "/images/elena-torres.jpg",
      rating: 5,
      product: "Exfoliación Corporal",
      date: "29/05/2025",
    },
    {
      id: 7,
      name: "Roberto Gómez",
      testimonial:
        "Compré el kit de regalo para mi esposa y quedó encantada. La calidad de los productos es excepcional y la presentación muy elegante. Definitivamente compraré más productos de esta marca para futuros regalos. El servicio al cliente también fue excelente.",
      image: "/images/roberto-gomez.jpg",
      rating: 4,
      product: "Kit de Regalo",
      date: "12/02/2025",
    },
    {
      id: 8,
      name: "Patricia Hernández",
      testimonial:
        "Sufro de rosácea y muchos productos me irritan la piel, pero estos jabones naturales han sido una bendición. Mi piel está mucho más calmada y las rojeces han disminuido considerablemente. Por fin encontré productos que puedo usar sin preocupaciones.",
      image: "/images/patricia-hernandez.jpg",
      rating: 5,
      product: "Jabón de Caléndula",
      date: "07/04/2025",
    },
    {
      id: 9,
      name: "Miguel Ángel Díaz",
      testimonial:
        "El masaje con aceites esenciales fue una experiencia transformadora. Llegué con mucha tensión en los hombros y salí completamente renovado. Los aceites tienen aromas maravillosos y los efectos relajantes duraron varios días. Muy recomendable.",
      image: "/images/miguel-angel-diaz.jpg",
      rating: 5,
      product: "Masaje Relajante con Aceites Esenciales",
      date: "14/06/2025",
    },
  ]

  return (
    <main className="flex-1">
      <section className="bg-[#abb8a8]/30 py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="flex flex-col items-center justify-center space-y-4 text-center">
            <div className="space-y-2">
              <h1 className="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl md:text-5xl">
                Recomendaciones de Nuestros Clientes
              </h1>
              <p className="max-w-[900px] text-gray-700 md:text-xl">
                Descubre lo que nuestros clientes opinan sobre nuestros productos y tratamientos naturales para el
                cuidado de la piel.
              </p>
            </div>
          </div>
        </div>
      </section>

      <section className="py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            {testimonials.map((testimonial) => (
              <Card key={testimonial.id} className="border-[#e2ccc6]">
                <CardContent className="p-6">
                  <div className="flex items-center space-x-4">
                    <Image
                      src={testimonial.image || "/placeholder.svg"}
                      alt={testimonial.name}
                      width={80}
                      height={80}
                      className="rounded-full object-cover"
                    />
                    <div>
                      <h3 className="font-bold text-[#69aba1]">{testimonial.name}</h3>
                      <div className="flex">
                        {Array.from({ length: 5 }).map((_, i) => (
                          <Star
                            key={i}
                            className={`h-4 w-4 ${i < testimonial.rating ? "fill-current text-yellow-500" : "text-gray-300"}`}
                          />
                        ))}
                      </div>
                    </div>
                  </div>
                  <div className="mt-2 text-sm text-gray-500">
                    <span>Producto: {testimonial.product}</span>
                    <span className="mx-2">•</span>
                    <span>Fecha: {testimonial.date}</span>
                  </div>
                  <p className="mt-4 text-gray-700">{testimonial.testimonial}</p>
                </CardContent>
              </Card>
            ))}
          </div>
        </div>
      </section>

      <section className="bg-[#b0cccb]/10 py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="grid gap-6 lg:grid-cols-2 lg:gap-12">
            <div className="flex flex-col justify-center space-y-4">
              <div className="space-y-2">
                <h2 className="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                  Lo Que Nos Hace Diferentes
                </h2>
                <p className="max-w-[600px] text-gray-700 md:text-xl">
                  Nuestro compromiso con la calidad, la naturaleza y el bienestar de nuestros clientes nos distingue en
                  el mercado de productos para el cuidado personal.
                </p>
              </div>
              <ul className="space-y-2">
                <li className="flex items-center">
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
                    className="mr-2 h-5 w-5 text-[#69aba1]"
                  >
                    <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                    <path d="m9 12 2 2 4-4" />
                  </svg>
                  <span>Productos elaborados a mano en pequeños lotes</span>
                </li>
                <li className="flex items-center">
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
                    className="mr-2 h-5 w-5 text-[#69aba1]"
                  >
                    <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                    <path d="m9 12 2 2 4-4" />
                  </svg>
                  <span>Ingredientes 100% naturales y orgánicos</span>
                </li>
                <li className="flex items-center">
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
                    className="mr-2 h-5 w-5 text-[#69aba1]"
                  >
                    <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                    <path d="m9 12 2 2 4-4" />
                  </svg>
                  <span>Envases biodegradables o reutilizables</span>
                </li>
                <li className="flex items-center">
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
                    className="mr-2 h-5 w-5 text-[#69aba1]"
                  >
                    <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                    <path d="m9 12 2 2 4-4" />
                  </svg>
                  <span>Productos libres de crueldad animal</span>
                </li>
                <li className="flex items-center">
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
                    className="mr-2 h-5 w-5 text-[#69aba1]"
                  >
                    <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                    <path d="m9 12 2 2 4-4" />
                  </svg>
                  <span>Atención personalizada y asesoramiento experto</span>
                </li>
              </ul>
            </div>
            <div className="flex items-center justify-center">
              <Image
                src="/images/stand2.png"
                alt="Productos naturales para el cuidado de la piel"
                width={500}
                height={500}
                className="rounded-lg object-cover"
              />
            </div>
          </div>
        </div>
      </section>

      <section className="py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="flex flex-col items-center justify-center space-y-4 text-center">
            <div className="space-y-2">
              <h2 className="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                Comparte Tu Experiencia
              </h2>
              <p className="max-w-[900px] text-gray-700 md:text-xl">
                Nos encantaría conocer tu opinión sobre nuestros productos y tratamientos. Tu feedback nos ayuda a
                mejorar y a seguir creando productos que ames.
              </p>
            </div>
            <div className="w-full max-w-md space-y-2">
              <Link href="/contacto">
                <Button className="w-full bg-[#69aba1] hover:bg-[#69aba1]/90">
                  Dejar una Reseña
                  <ArrowRight className="ml-2 h-4 w-4" />
                </Button>
              </Link>
            </div>
          </div>
        </div>
      </section>

      <section className="bg-[#e2ccc6]/10 py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="flex flex-col items-center justify-center space-y-4 text-center">
            <div className="space-y-2">
              <h2 className="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                Nuestros Productos Más Valorados
              </h2>
              <p className="max-w-[900px] text-gray-700 md:text-xl">
                Descubre los productos que nuestros clientes aman y que han recibido las mejores reseñas.
              </p>
            </div>
          </div>
          <div className="mt-12 grid gap-6 md:grid-cols-3">
            <Card className="border-[#b0cccb]">
              <CardContent className="p-6">
                <div className="mb-4 flex justify-between">
                  <h3 className="text-xl font-bold text-[#69aba1]">Jabón de Carbón Activado</h3>
                  <div className="flex">
                    {Array.from({ length: 5 }).map((_, i) => (
                      <Star key={i} className="h-4 w-4 fill-current text-yellow-500" />
                    ))}
                  </div>
                </div>
                <div className="mb-4 flex justify-center">
                  <Image
                    src="/images/jaboncarbon2.png"
                    alt="Jabón de Carbón Activado"
                    width={200}
                    height={150}
                    className="rounded-md object-cover"
                  />
                </div>
                <p className="text-gray-700">
                  "Este jabón ha transformado mi rutina de limpieza. Mi piel se siente purificada y el carbón activado
                  ayuda a eliminar impurezas de forma efectiva."
                </p>
                <div className="mt-4 text-right text-sm text-gray-500">- Javier S.</div>
                <div className="mt-4">
                  <Link href="/productos" className="inline-flex items-center text-[#69aba1] hover:underline">
                    Ver Producto
                    <ArrowRight className="ml-1 h-4 w-4" />
                  </Link>
                </div>
              </CardContent>
            </Card>
            <Card className="border-[#b0cccb]">
              <CardContent className="p-6">
                <div className="mb-4 flex justify-between">
                  <h3 className="text-xl font-bold text-[#69aba1]">Desodorante Natural</h3>
                  <div className="flex">
                    {Array.from({ length: 5 }).map((_, i) => (
                      <Star key={i} className="h-4 w-4 fill-current text-yellow-500" />
                    ))}
                  </div>
                </div>
                <div className="mb-4 flex justify-center">
                  <Image
                    src="/images/desodorante1.png"
                    alt="Desodorante Natural QUIESSERE"
                    width={200}
                    height={150}
                    className="rounded-md object-cover"
                  />
                </div>
                <p className="text-gray-700">
                  "Por fin un desodorante natural que realmente funciona. No irrita mi piel sensible y la protección
                  dura todo el día."
                </p>
                <div className="mt-4 text-right text-sm text-gray-500">- María G.</div>
                <div className="mt-4">
                  <Link href="/productos" className="inline-flex items-center text-[#69aba1] hover:underline">
                    Ver Producto
                    <ArrowRight className="ml-1 h-4 w-4" />
                  </Link>
                </div>
              </CardContent>
            </Card>
            <Card className="border-[#b0cccb]">
              <CardContent className="p-6">
                <div className="mb-4 flex justify-between">
                  <h3 className="text-xl font-bold text-[#69aba1]">Jabones Artesanales</h3>
                  <div className="flex">
                    {Array.from({ length: 5 }).map((_, i) => (
                      <Star key={i} className="h-4 w-4 fill-current text-yellow-500" />
                    ))}
                  </div>
                </div>
                <div className="mb-4 flex justify-center">
                  <Image
                    src="/images/jabonesapilados.png"
                    alt="Jabones Artesanales"
                    width={200}
                    height={150}
                    className="rounded-md object-cover"
                  />
                </div>
                <p className="text-gray-700">
                  "La variedad de jabones es increíble y cada uno tiene propiedades únicas. Mi piel nunca se había
                  sentido tan suave y nutrida."
                </p>
                <div className="mt-4 text-right text-sm text-gray-500">- Ana L.</div>
                <div className="mt-4">
                  <Link href="/productos" className="inline-flex items-center text-[#69aba1] hover:underline">
                    Ver Producto
                    <ArrowRight className="ml-1 h-4 w-4" />
                  </Link>
                </div>
              </CardContent>
            </Card>
          </div>
        </div>
      </section>

      <section className="py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="grid gap-6 lg:grid-cols-2 lg:gap-12">
            <div className="flex items-center justify-center">
              <Image
                src="/images/stand1.png"
                alt="Exhibición de productos artesanales"
                width={500}
                height={500}
                className="rounded-lg object-cover"
              />
            </div>
            <div className="flex flex-col justify-center space-y-4">
              <div className="space-y-2">
                <h2 className="text-3xl font-bold tracking-tighter text-[#69aba1] sm:text-4xl">
                  Nuestro Proceso Artesanal
                </h2>
                <p className="max-w-[600px] text-gray-700 md:text-xl">
                  Cada producto QUIESSERE es elaborado a mano con ingredientes cuidadosamente seleccionados. Nuestro
                  proceso artesanal garantiza la máxima calidad y el respeto por el medio ambiente.
                </p>
                <p className="max-w-[600px] text-gray-700 md:text-xl">
                  Utilizamos técnicas tradicionales combinadas con conocimientos modernos para crear productos que no
                  solo cuidan tu piel, sino que también te invitan a una pausa consciente en tu rutina diaria.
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
          </div>
        </div>
      </section>
    </main>
  )
}
