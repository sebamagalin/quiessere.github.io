import Image from "next/image"
import { Card, CardContent } from "@/components/ui/card"
import { Tabs, TabsContent, TabsList, TabsTrigger } from "@/components/ui/tabs"
import ProductCard from "@/components/product-card"

export default function ProductosPage() {
  const products = [
    // Jabones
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
        "Claridad para tu Rostro. Formulado para pieles grasas con tendencia al acné, purifica profundamente, controla el sebo y minimiza imperfecciones.",
      price: 150,
      image: "/images/jaboncarbon2.png",
      rating: 4.7,
      reviews: 98,
      category: "Jabones",
      isPopular: true,
    },
    {
      id: 3,
      name: "QUIESSERE Lūmen Antiinflamatorio",
      description:
        "Suavidad para tu Piel. Ideal para pieles sensibles e irritadas, calma, desinflama, reduce rojeces y restaura el equilibrio cutáneo.",
      price: 140,
      image: "/images/jaboncalendula.png",
      rating: 4.6,
      reviews: 87,
      category: "Jabones",
    },
    {
      id: 4,
      name: "QUIESSERE Vellum Relajante",
      description:
        "Un Baño de Relax. Sumérgete en una experiencia relajante gracias a sus aromas botánicos. Limpia suavemente, hidrata y alivia tensiones.",
      price: 125,
      image: "/images/mint-soap.png",
      rating: 4.5,
      reviews: 76,
      category: "Jabones",
    },

    // Desodorantes
    {
      id: 5,
      name: "QUIESSERE Aura Serena",
      description: "Desodorante sólido natural para pieles sensibles. Frescura suave para pieles delicadas.",
      price: 150,
      image: "/images/desodorante1.png",
      rating: 4.7,
      reviews: 112,
      category: "Desodorantes",
      isPopular: true,
    },
    {
      id: 6,
      name: "QUIESSERE Escudo Activo",
      description: "Desodorante sólido de protección robusta. Alta eficacia para estilos de vida activos.",
      price: 160,
      image: "/images/desodorantepink.png",
      rating: 4.6,
      reviews: 89,
      category: "Desodorantes",
    },

    // Protección Solar
    {
      id: 7,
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
      id: 8,
      name: "QUIESSERE Defensa Natural",
      description:
        "Protector solar mineral SPF 50+ resistente al agua. Protección extrema para actividades al aire libre.",
      price: 200,
      image: "/images/fpsface1.png", // Updated image reference
      rating: 4.8,
      reviews: 65,
      category: "Protección Solar",
    },

    // Bálsamos
    {
      id: 9,
      name: "QUIESSERE Labios Serenos",
      description: "Bálsamo labial hidratante que repara y nutre intensamente tus labios con ingredientes naturales.",
      price: 90,
      image: "/images/balsamolabios.png", // Updated image reference
      rating: 4.6,
      reviews: 152,
      category: "Bálsamos",
      isPopular: true,
    },
    {
      id: 10,
      name: "QUIESSERE Toque Vital",
      description: "Bálsamo labial con hidratación y un sutil toque de color y frescor para labios saludables.",
      price: 95,
      image: "/images/desodorante2.png",
      rating: 4.5,
      reviews: 134,
      category: "Bálsamos",
    },
  ]

  const categories = ["Todos", "Jabones", "Desodorantes", "Protección Solar", "Bálsamos"]

  return (
    <main className="flex-1">
      <section className="bg-[#b0cccb]/30 py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="flex flex-col items-center justify-center space-y-4 text-center">
            <div className="space-y-2">
              <h1 className="text-3xl font-bold tracking-tighter text-[#606c38] sm:text-4xl md:text-5xl">
                Nuestros Productos
              </h1>
              <p className="max-w-[900px] text-gray-700 md:text-xl">
                Descubre nuestra línea completa de productos artesanales para el cuidado personal, elaborados con
                ingredientes naturales y sostenibles.
              </p>
            </div>
          </div>
        </div>
      </section>

      <section className="py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <Tabs defaultValue="Todos" className="w-full">
            <TabsList className="mb-8 flex w-full flex-wrap justify-start gap-2">
              {categories.map((category) => (
                <TabsTrigger
                  key={category}
                  value={category}
                  className="data-[state=active]:bg-[#606c38] data-[state=active]:text-white"
                >
                  {category}
                </TabsTrigger>
              ))}
            </TabsList>
            {categories.map((category) => (
              <TabsContent key={category} value={category} className="w-full">
                <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                  {products
                    .filter((product) => category === "Todos" || product.category === category)
                    .map((product) => (
                      <ProductCard key={product.id} product={product} />
                    ))}
                </div>
              </TabsContent>
            ))}
          </Tabs>
        </div>
      </section>

      <section className="bg-[#e2ccc6]/10 py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="grid gap-6 lg:grid-cols-2 lg:gap-12">
            <div className="flex flex-col justify-center space-y-4">
              <div className="space-y-2">
                <h2 className="text-3xl font-bold tracking-tighter text-[#606c38] sm:text-4xl">
                  La Esencia de QUIESSERE
                </h2>
                <p className="max-w-[600px] text-gray-700 md:text-xl">
                  En QUIESSERE, valoramos la simplicidad y la presencia en el acto de la limpieza. Nuestros productos
                  son una invitación a reconectar contigo, encontrando calma en la rutina a través de un cuidado
                  consciente. Priorizamos la intención, la calidad y la durabilidad sobre las tendencias.
                </p>
              </div>
              <ul className="space-y-2 text-gray-700">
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
                    className="mr-2 h-5 w-5 text-[#606c38]"
                  >
                    <polyline points="20 6 9 17 4 12" />
                  </svg>
                  <span>Hecho a Mano</span>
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
                    className="mr-2 h-5 w-5 text-[#606c38]"
                  >
                    <polyline points="20 6 9 17 4 12" />
                  </svg>
                  <span>Naturalidad</span>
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
                    className="mr-2 h-5 w-5 text-[#606c38]"
                  >
                    <polyline points="20 6 9 17 4 12" />
                  </svg>
                  <span>Cuidado Consciente de la Piel</span>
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
                    className="mr-2 h-5 w-5 text-[#606c38]"
                  >
                    <polyline points="20 6 9 17 4 12" />
                  </svg>
                  <span>Lujo Accesible</span>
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
                    className="mr-2 h-5 w-5 text-[#606c38]"
                  >
                    <polyline points="20 6 9 17 4 12" />
                  </svg>
                  <span>Sobriedad y Autenticidad</span>
                </li>
              </ul>
            </div>
            <div className="flex items-center justify-center">
              <Image
                src="/images/jabonesapilados.png"
                alt="Variedad de jabones artesanales QUIESSERE"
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
              <h2 className="text-3xl font-bold tracking-tighter text-[#606c38] sm:text-4xl">Preguntas Frecuentes</h2>
              <p className="max-w-[900px] text-gray-700 md:text-xl">
                Respuestas a las preguntas más comunes sobre nuestros productos naturales.
              </p>
            </div>
          </div>
          <div className="mt-12 grid gap-6 md:grid-cols-2 lg:gap-12">
            <Card className="border-[#b0cccb]">
              <CardContent className="p-6">
                <h3 className="mb-2 text-xl font-bold text-[#606c38]">¿Cuánto duran los productos?</h3>
                <p className="text-gray-700">
                  Nuestros productos tienen una vida útil de 6 a 12 meses, dependiendo del tipo de producto. Al ser
                  naturales y no contener conservantes artificiales, recomendamos usarlos dentro de este período para
                  obtener los mejores resultados.
                </p>
              </CardContent>
            </Card>
            <Card className="border-[#b0cccb]">
              <CardContent className="p-6">
                <h3 className="mb-2 text-xl font-bold text-[#606c38]">¿Son aptos para todo tipo de piel?</h3>
                <p className="text-gray-700">
                  Tenemos productos específicos para diferentes tipos de piel. Cada descripción de producto indica para
                  qué tipo de piel es más adecuado. Si tienes dudas, no dudes en contactarnos para una recomendación
                  personalizada.
                </p>
              </CardContent>
            </Card>
            <Card className="border-[#b0cccb]">
              <CardContent className="p-6">
                <h3 className="mb-2 text-xl font-bold text-[#606c38]">¿Cómo debo almacenar los productos?</h3>
                <p className="text-gray-700">
                  Recomendamos almacenar nuestros productos en un lugar fresco y seco, alejados de la luz solar directa.
                  Los jabones deben mantenerse en una jabonera que permita el drenaje para prolongar su vida útil.
                </p>
              </CardContent>
            </Card>
            <Card className="border-[#b0cccb]">
              <CardContent className="p-6">
                <h3 className="mb-2 text-xl font-bold text-[#606c38]">¿Realizan envíos a todo el país?</h3>
                <p className="text-gray-700">
                  Sí, realizamos envíos a todo México. Los pedidos suelen entregarse en un plazo de 3 a 5 días hábiles.
                  Para pedidos internacionales, por favor contáctanos para verificar disponibilidad y costos de envío.
                </p>
              </CardContent>
            </Card>
          </div>
        </div>
      </section>
    </main>
  )
}
