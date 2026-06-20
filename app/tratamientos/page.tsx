import Image from "next/image"
import Link from "next/link"
import { ArrowRight, Check } from "lucide-react"

import { Button } from "@/components/ui/button"
import { Card, CardContent, CardFooter } from "@/components/ui/card"
import { Tabs, TabsContent, TabsList, TabsTrigger } from "@/components/ui/tabs"

export default function TratamientosPage() {
  const treatments = [
    {
      id: 1,
      name: 'Ritual Purificante "Esencia Amazónica"',
      description:
        "Inspirado en limpiezas faciales profundas y desintoxicantes. Para pieles mixtas, grasas o con tendencia a imperfecciones que buscan una limpieza profunda y una regulación del sebo.",
      duration: "60 minutos",
      price: 650,
      benefits: [
        "Limpieza profunda de impurezas",
        "Regulación de la producción de sebo",
        "Minimización de poros",
        "Efecto mate y fresco",
      ],
      image: "/images/amazonas.png",
      category: "Facial",
    },
    {
      id: 2,
      name: 'Ritual Revitalizante "Elixir del Café y Cacao"',
      description:
        'Inspirado en tratamientos antioxidantes y revitalizantes. Para pieles opacas, cansadas, con falta de luminosidad o expuestas a factores ambientales que necesitan un "shot" de energía y antioxidantes.',
      duration: "75 minutos",
      price: 850,
      benefits: [
        "Potente acción antioxidante",
        "Estimulación de la microcirculación",
        "Efecto energizante inmediato",
        "Protección contra factores ambientales",
      ],
      image: "/images/cafe.png",
      category: "Facial",
    },
    {
      id: 3,
      name: 'Ritual Calmante "Nido de Sábila y Manzanilla"',
      description:
        "Inspirado en tratamientos para pieles sensibles y calmantes. Para pieles sensibles, irritadas, enrojecidas o con tendencia a la rosácea que requieren un cuidado extra suave y reparador.",
      duration: "60 minutos",
      price: 700,
      benefits: [
        "Reducción de rojeces e inflamación",
        "Fortalecimiento de la barrera cutánea",
        "Alivio inmediato de la irritación",
        "Hidratación suave y no comedogénica",
      ],
      image: "/images/sabila.png",
      category: "Facial",
    },
    {
      id: 4,
      name: 'Ritual Antiedad "Juventud de Orquídeas y Pitahaya"',
      description:
        "Inspirado en tratamientos anti-envejecimiento y reafirmantes. Para pieles maduras o con los primeros signos de envejecimiento que buscan reafirmar, suavizar líneas finas y nutrir profundamente.",
      duration: "75 minutos",
      price: 850,
      benefits: [
        "Efecto lifting natural",
        "Estimulación de colágeno y elastina",
        "Nutrición profunda",
        "Reducción visible de líneas finas",
      ],
      image: "/images/juventud.png",
      category: "Facial",
    },
    {
      id: 5,
      name: 'Ritual Iluminador "Resplandor Tropical"',
      description:
        "Inspirado en tratamientos despigmentantes y de luminosidad. Para pieles con tono desigual, manchas solares leves o que buscan un extra de luminosidad y unificar el tono.",
      duration: "60 minutos",
      price: 750,
      benefits: [
        "Unificación del tono de la piel",
        "Reducción gradual de manchas",
        "Efecto iluminador inmediato",
        "Protección contra la hiperpigmentación",
      ],
      image: "/images/resplandor.png",
      category: "Facial",
    },
    {
      id: 6,
      name: "QUIESSERE Sol Sereno",
      description:
        "Un tratamiento especializado para proteger tu piel de los daños del sol utilizando nuestros productos orgánicos de bloqueador solar.",
      duration: "30 minutos",
      price: 450,
      benefits: [
        "Protección efectiva contra el sol",
        "Hidratación suave",
        "Sin químicos tóxicos",
        "Ideal para todas las pieles",
      ],
      image: "/images/bloqueador1.png",
      category: "Especial",
    },
  ]

  const categories = ["Todos", "Facial", "Corporal", "Especial"]

  return (
    <main className="flex-1">
      <section className="bg-[#e2ccc6]/30 py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="flex flex-col items-center justify-center space-y-4 text-center">
            <div className="space-y-2">
              <h1 className="text-3xl font-bold tracking-tighter text-[#606c38] sm:text-4xl md:text-5xl">
                Tratamientos Faciales y Corporales
              </h1>
              <p className="max-w-[900px] text-gray-700 md:text-xl">
                Descubre nuestros tratamientos de belleza naturales, diseñados para nutrir, revitalizar y embellecer tu
                piel utilizando exclusivamente productos orgánicos.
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
                <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                  {treatments
                    .filter((treatment) => category === "Todos" || treatment.category === category)
                    .map((treatment) => (
                      <Card key={treatment.id} className="overflow-hidden border-[#b0cccb]">
                        <div className="relative">
                          <Image
                            src={treatment.image || "/placeholder.svg"}
                            alt={treatment.name}
                            width={400}
                            height={300}
                            className="h-[200px] w-full object-cover transition-transform hover:scale-105"
                          />
                        </div>
                        <CardContent className="p-6">
                          <div className="mb-2 text-sm text-gray-500">{treatment.duration}</div>
                          <h3 className="mb-2 text-xl font-bold text-[#606c38]">{treatment.name}</h3>
                          <p className="mb-4 text-sm text-gray-700">{treatment.description}</p>
                          <ul className="space-y-1">
                            {treatment.benefits.map((benefit, index) => (
                              <li key={index} className="flex items-start">
                                <Check className="mr-2 h-4 w-4 text-[#606c38]" />
                                <span className="text-sm">{benefit}</span>
                              </li>
                            ))}
                          </ul>
                          <div className="mt-4 text-xl font-bold">${treatment.price} MXN</div>
                        </CardContent>
                        <CardFooter className="p-6 pt-0">
                          <Button className="w-full bg-[#606c38] hover:bg-[#606c38]/90">Reservar Cita</Button>
                        </CardFooter>
                      </Card>
                    ))}
                </div>
              </TabsContent>
            ))}
          </Tabs>
        </div>
      </section>

      <section className="bg-[#abb8a8]/10 py-12 md:py-20">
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
                <h2 className="text-3xl font-bold tracking-tighter text-[#606c38] sm:text-4xl">
                  Nuestra Filosofía de Rituales
                </h2>
                <p className="max-w-[600px] text-gray-700 md:text-xl">
                  En QUIESSERE, creemos que el cuidado personal es una forma de volver a uno mismo. Una piel limpia
                  puede iniciar una mente en calma. Nuestros rituales faciales son una invitación a pausar, a estar
                  presente y a reconectar con lo esencial.
                </p>
                <p className="max-w-[600px] text-gray-700 md:text-xl">
                  Cada ritual está diseñado para atender necesidades específicas, respetando el equilibrio natural de la
                  piel y promoviendo su salud a largo plazo, sin recurrir a químicos agresivos o procedimientos
                  invasivos.
                </p>
              </div>
              <ul className="space-y-2">
                <li className="flex items-center">
                  <Check className="mr-2 h-5 w-5 text-[#606c38]" />
                  <span>Productos 100% naturales y orgánicos</span>
                </li>
                <li className="flex items-center">
                  <Check className="mr-2 h-5 w-5 text-[#606c38]" />
                  <span>Tratamientos personalizados según tu tipo de piel</span>
                </li>
                <li className="flex items-center">
                  <Check className="mr-2 h-5 w-5 text-[#606c38]" />
                  <span>Terapeutas certificados con amplia experiencia</span>
                </li>
                <li className="flex items-center">
                  <Check className="mr-2 h-5 w-5 text-[#606c38]" />
                  <span>Ambiente relajante y acogedor</span>
                </li>
              </ul>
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
                Respuestas a las preguntas más comunes sobre nuestros tratamientos faciales y corporales.
              </p>
            </div>
          </div>
          <div className="mt-12 grid gap-6 md:grid-cols-2 lg:gap-12">
            <Card className="border-[#b0cccb]">
              <CardContent className="p-6">
                <h3 className="mb-2 text-xl font-bold text-[#606c38]">
                  ¿Cómo debo preparar mi piel antes de un tratamiento?
                </h3>
                <p className="text-gray-700">
                  Recomendamos llegar al tratamiento con la piel limpia y sin maquillaje. Para tratamientos corporales,
                  es mejor evitar la depilación 24 horas antes. Hidrátate bien y evita la exposición solar intensa los
                  días previos.
                </p>
              </CardContent>
            </Card>
            <Card className="border-[#b0cccb]">
              <CardContent className="p-6">
                <h3 className="mb-2 text-xl font-bold text-[#606c38]">
                  ¿Con qué frecuencia debo realizar los tratamientos?
                </h3>
                <p className="text-gray-700">
                  La frecuencia ideal depende del tipo de tratamiento y de las necesidades específicas de tu piel. En
                  general, recomendamos tratamientos faciales cada 4-6 semanas y exfoliaciones corporales cada 2-3
                  meses. Tu terapeuta te dará recomendaciones personalizadas.
                </p>
              </CardContent>
            </Card>
            <Card className="border-[#b0cccb]">
              <CardContent className="p-6">
                <h3 className="mb-2 text-xl font-bold text-[#606c38]">
                  ¿Qué cuidados debo seguir después de un tratamiento?
                </h3>
                <p className="text-gray-700">
                  Después de un tratamiento, es importante mantener la piel hidratada, evitar la exposición solar
                  directa, no aplicar productos con alcohol o fragancias fuertes, y beber abundante agua para ayudar a
                  eliminar toxinas.
                </p>
              </CardContent>
            </Card>
            <Card className="border-[#b0cccb]">
              <CardContent className="p-6">
                <h3 className="mb-2 text-xl font-bold text-[#606c38]">
                  ¿Los tratamientos son adecuados para pieles sensibles?
                </h3>
                <p className="text-gray-700">
                  Sí, tenemos tratamientos específicamente formulados para pieles sensibles. Utilizamos ingredientes
                  suaves y calmantes como aloe vera, caléndula y manzanilla. Siempre realizamos una consulta previa para
                  adaptar el tratamiento a tus necesidades específicas.
                </p>
              </CardContent>
            </Card>
          </div>
        </div>
      </section>

      <section className="bg-[#e2ccc6]/10 py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="flex flex-col items-center justify-center space-y-4 text-center">
            <div className="space-y-2">
              <h2 className="text-3xl font-bold tracking-tighter text-[#606c38] sm:text-4xl">Reserva Tu Cita</h2>
              <p className="max-w-[900px] text-gray-700 md:text-xl">
                Regálate un momento de bienestar y belleza con nuestros tratamientos naturales.
              </p>
            </div>
            <div className="flex flex-col gap-2 min-[400px]:flex-row">
              <Link href="/contacto">
                <Button className="bg-[#606c38] hover:bg-[#606c38]/90">
                  Reservar Ahora
                  <ArrowRight className="ml-2 h-4 w-4" />
                </Button>
              </Link>
              <Link href="/contacto">
                <Button variant="outline" className="border-[#606c38] text-[#606c38] bg-transparent">
                  Contactar para Más Información
                </Button>
              </Link>
            </div>
          </div>
        </div>
      </section>
    </main>
  )
}
